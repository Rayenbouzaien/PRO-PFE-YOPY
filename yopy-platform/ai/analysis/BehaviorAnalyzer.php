<?php
/**
 * services/BehaviorAnalyzer.php
 * YOPY — Behavioural Signal Analyser
 *
 * Reads aggregated signals from BehaviorCollector.js,
 * scores seven emotional-state dimensions using weighted heuristics,
 * persists results to behavior_signals + emotional_states tables,
 * and returns the dominant state label.
 *
 * SRS: REQ-01, REQ-13, BR-15, BR-16
 *
 * States:
 *   calm        – steady pace, low errors, no pressure signs
 *   focused     – fast, accurate, consistent latency
 *   confident   – fast + very accurate + low hesitation
 *   impulsive   – very fast but high error rate
 *   frustrated  – high errors, repeated same mistakes, slowing down
 *   anxious     – high latency variance, many hesitations, erratic
 *   fatigued    – decelerating speed, increasing errors late
 */

class BehaviorAnalyzer
{
    /* ── Thresholds (tuned for children 6-12, memory game) ───────── */
    private const T = [
        // Latency
        'fast_latency'       =>  600,   // ms — very quick flip
        'slow_latency'       => 2000,   // ms — considered slow
        'high_variance'      =>  800,   // ms std-dev threshold

        // Accuracy
        'low_error_rate'     =>  0.20,
        'high_error_rate'    =>  0.55,
        'repeated_pair_warn' =>  2,     // same wrong pair > this many times

        // Movement
        'high_excess_ratio'  =>  0.50,  // 50 % more flips than optimal

        // Engagement
        'hesitation_warn'    =>  3,     // 3+ hesitations → disengaged/anxious
        'help_warn'          =>  2,     // 2+ help presses

        // Speed trend (positive = slowing down)
        'decel_warn'         =>  400,   // ms increase from first to second half
    ];

    /* ── Dimension weights: each signal contributes [0..1] evidence ─ */
    // Format: [ signal_key, direction, weight ]
    // direction: '+' means HIGH value pushes score up; '-' means LOW value does
    private const DIMENSIONS = [
        'calm' => [
            ['error_rate',           '-', 2.0],
            ['avg_latency_ms',       '+', 0.5],   // slightly slower = calmer
            ['latency_std_ms',       '-', 1.5],   // low variance = calm
            ['hesitation_count',     '-', 1.0],
            ['repeated_pair_errors', '-', 1.0],
        ],
        'focused' => [
            ['error_rate',           '-', 2.5],
            ['avg_latency_ms',       '-', 1.5],   // fast
            ['latency_std_ms',       '-', 1.5],   // consistent
            ['excess_flips_ratio',   '-', 1.0],
        ],
        'confident' => [
            ['error_rate',           '-', 3.0],
            ['avg_latency_ms',       '-', 2.0],
            ['hesitation_count',     '-', 1.5],
            ['help_requests',        '-', 1.0],
            ['repeated_pair_errors', '-', 1.5],
        ],
        'impulsive' => [
            ['clicks_per_minute',    '+', 2.5],   // very fast clicks
            ['error_rate',           '+', 2.5],
            ['latency_std_ms',       '+', 1.0],
            ['excess_flips_ratio',   '+', 1.5],
        ],
        'frustrated' => [
            ['error_rate',           '+', 2.5],
            ['repeated_pair_errors', '+', 3.0],   // strongest signal
            ['max_error_streak',     '+', 2.0],
            ['speed_trend_ms',       '+', 1.5],   // slowing down after errors
            ['help_requests',        '+', 1.0],
        ],
        'anxious' => [
            ['hesitation_count',     '+', 3.0],
            ['latency_std_ms',       '+', 2.5],
            ['help_requests',        '+', 1.5],
            ['avg_latency_ms',       '+', 1.0],
        ],
        'fatigued' => [
            ['speed_trend_ms',       '+', 3.0],   // clear deceleration
            ['session_duration_ms',  '+', 1.5],   // long session
            ['error_rate',           '+', 1.5],   // errors creeping up
            ['hesitation_count',     '+', 1.5],
        ],
    ];

    /* ─────────────────────────────────────────────────────────────
       PUBLIC: analyse + persist
    ───────────────────────────────────────────────────────────── */

    /**
     * Main entry point — called from memory_game_backend.php handleScore().
     *
     * @param PDO   $pdo       DB connection
     * @param int   $sessionId game_sessions.session_id
     * @param array $signals   aggregated payload from BehaviorCollector.js
     *
     * @return array  ['state'=>string, 'confidence'=>float, 'scores'=>array]
     */
    public static function analyze(PDO $pdo, int $sessionId, array $signals): array
    {
        // 1. Normalise all signals into [0..1] space
        $norm = self::normalise($signals);

        // 2. Score every emotional dimension
        $scores = self::scoreDimensions($norm);

        // 3. Pick dominant state
        arsort($scores);
        $dominant   = array_key_first($scores);
        $topScore   = $scores[$dominant];
        $confidence = self::softmaxConfidence($scores, $dominant);

        // 4. Persist signals + inference
        $signalId = self::persistSignals($pdo, $sessionId, $signals);
        self::persistState($pdo, $sessionId, $signalId, $dominant, $confidence, $scores);

        return [
            'state'      => $dominant,
            'confidence' => round($confidence, 4),
            'scores'     => array_map(fn($v) => round($v, 4), $scores),
        ];
    }

    /* ─────────────────────────────────────────────────────────────
       PRIVATE: normalisation
    ───────────────────────────────────────────────────────────── */

    /**
     * Maps raw signal values to [0..1] using per-signal min/max ranges.
     * Values outside the range are clamped.
     */
    private static function normalise(array $s): array
    {
        $T = self::T;
        return [
            // Latency: range [200ms .. 4000ms]
            'avg_latency_ms'       => self::clamp($s['avg_latency_ms']      ?? 0, 200,  4000),
            'latency_std_ms'       => self::clamp($s['latency_std_ms']      ?? 0, 0,    2000),
            'speed_trend_ms'       => self::clamp($s['speed_trend_ms']      ?? 0, -1000, 2000),

            // Accuracy: already [0..1]
            'error_rate'           => self::clamp($s['error_rate']          ?? 0, 0,    1),
            'repeated_pair_errors' => self::clamp($s['repeated_pair_errors']?? 0, 0,    10) / 10,
            'max_error_streak'     => self::clamp($s['max_error_streak']    ?? 0, 0,    10) / 10,

            // Movement
            'excess_flips_ratio'   => self::clamp($s['excess_flips_ratio']  ?? 0, 0,    3) / 3,

            // Engagement
            'hesitation_count'     => self::clamp($s['hesitation_count']    ?? 0, 0,    10) / 10,
            'clicks_per_minute'    => self::clamp($s['clicks_per_minute']   ?? 0, 0,    120) / 120,
            'help_requests'        => self::clamp($s['help_requests']       ?? 0, 0,    5) / 5,

            // Duration: range [30s .. 900s] → normalised
            'session_duration_ms'  => self::clamp($s['session_duration_ms'] ?? 0, 30000, 900000),
        ];
    }

    /** Maps a raw value linearly to [0..1] and clamps. */
    private static function clamp(float $val, float $min, float $max): float
    {
        return ($val - $min) / max($max - $min, 1);
    }

    /* ─────────────────────────────────────────────────────────────
       PRIVATE: scoring
    ───────────────────────────────────────────────────────────── */

    private static function scoreDimensions(array $norm): array
    {
        $scores = [];

        foreach (self::DIMENSIONS as $state => $rules) {
            $totalWeight = array_sum(array_column($rules, 2));
            $weighted    = 0.0;

            foreach ($rules as [$signal, $direction, $weight]) {
                $v = $norm[$signal] ?? 0.5;
                // '+' means high value supports this state; '-' means low does
                $evidence = ($direction === '+') ? $v : (1.0 - $v);
                $weighted += $evidence * $weight;
            }

            $scores[$state] = $totalWeight > 0 ? $weighted / $totalWeight : 0.0;
        }

        return $scores;
    }

    /**
     * Softmax-like confidence: how far ahead is the dominant state?
     * Returns value in [0..1].
     */
    private static function softmaxConfidence(array $scores, string $dominant): float
    {
        $exp = array_map('exp', $scores);
        $sum = array_sum($exp);
        return $sum > 0 ? $exp[$dominant] / $sum : 0.0;
    }

    /* ─────────────────────────────────────────────────────────────
       PRIVATE: persistence
    ───────────────────────────────────────────────────────────── */

    private static function persistSignals(PDO $pdo, int $sessionId, array $s): int
    {
        $stmt = $pdo->prepare('
            INSERT INTO behavior_signals
                (session_id, session_duration_ms, avg_latency_ms, latency_std_ms,
                 speed_trend_ms, error_rate, repeated_pair_errors, max_error_streak,
                 total_flips, excess_flips_ratio, hesitation_count,
                 clicks_per_minute, help_requests, matched_pairs, total_attempts)
            VALUES
                (:sid, :dur, :lat, :std,
                 :trend, :err, :rep, :streak,
                 :flips, :excess, :hes,
                 :cpm, :help, :matched, :attempts)
            ON DUPLICATE KEY UPDATE
                session_duration_ms  = VALUES(session_duration_ms),
                avg_latency_ms       = VALUES(avg_latency_ms),
                latency_std_ms       = VALUES(latency_std_ms),
                speed_trend_ms       = VALUES(speed_trend_ms),
                error_rate           = VALUES(error_rate),
                repeated_pair_errors = VALUES(repeated_pair_errors),
                max_error_streak     = VALUES(max_error_streak),
                total_flips          = VALUES(total_flips),
                excess_flips_ratio   = VALUES(excess_flips_ratio),
                hesitation_count     = VALUES(hesitation_count),
                clicks_per_minute    = VALUES(clicks_per_minute),
                help_requests        = VALUES(help_requests),
                matched_pairs        = VALUES(matched_pairs),
                total_attempts       = VALUES(total_attempts)
        ');

        $stmt->execute([
            ':sid'      => $sessionId,
            ':dur'      => (int) ($s['session_duration_ms']  ?? 0),
            ':lat'      => (int) ($s['avg_latency_ms']        ?? 0),
            ':std'      => (int) ($s['latency_std_ms']        ?? 0),
            ':trend'    => (int) ($s['speed_trend_ms']        ?? 0),
            ':err'      => (float)($s['error_rate']           ?? 0),
            ':rep'      => (int) ($s['repeated_pair_errors']  ?? 0),
            ':streak'   => (int) ($s['max_error_streak']      ?? 0),
            ':flips'    => (int) ($s['total_flips']           ?? 0),
            ':excess'   => (float)($s['excess_flips_ratio']   ?? 0),
            ':hes'      => (int) ($s['hesitation_count']      ?? 0),
            ':cpm'      => (float)($s['clicks_per_minute']    ?? 0),
            ':help'     => (int) ($s['help_requests']         ?? 0),
            ':matched'  => (int) ($s['matched_pairs']         ?? 0),
            ':attempts' => (int) ($s['total_attempts']        ?? 0),
        ]);

        // Return the signal_id (existing or just inserted)
        return (int) $pdo->query(
            "SELECT signal_id FROM behavior_signals WHERE session_id = $sessionId"
        )->fetchColumn();
    }

    private static function persistState(
        PDO    $pdo,
        int    $sessionId,
        int    $signalId,
        string $state,
        float  $confidence,
        array  $scores
    ): void {
        $note = self::buildNote($state, $confidence);

        $stmt = $pdo->prepare('
            INSERT INTO emotional_states
                (session_id, signal_id, dominant_state, confidence, dimension_scores, summary_note)
            VALUES
                (:sid, :sgid, :state, :conf, :scores, :note)
            ON DUPLICATE KEY UPDATE
                signal_id        = VALUES(signal_id),
                dominant_state   = VALUES(dominant_state),
                confidence       = VALUES(confidence),
                dimension_scores = VALUES(dimension_scores),
                summary_note     = VALUES(summary_note)
        ');

        $stmt->execute([
            ':sid'    => $sessionId,
            ':sgid'   => $signalId,
            ':state'  => $state,
            ':conf'   => $confidence,
            ':scores' => json_encode($scores),
            ':note'   => $note,
        ]);
    }

    /* ─────────────────────────────────────────────────────────────
       PRIVATE: human-readable summary for parent dashboard
    ───────────────────────────────────────────────────────────── */

    private static function buildNote(string $state, float $confidence): string
    {
        $pct   = round($confidence * 100);
        $notes = [
            'calm'       => "Your child played in a relaxed, unhurried way ({$pct}% confidence).",
            'focused'    => "Your child showed strong focus with consistent, accurate moves ({$pct}%).",
            'confident'  => "Your child was fast, accurate, and needed no hints — very confident ({$pct}%).",
            'impulsive'  => "Your child clicked quickly but made many mistakes — may have been over-excited ({$pct}%).",
            'frustrated' => "Your child repeated the same errors and slowed down — possible frustration ({$pct}%).",
            'anxious'    => "Your child hesitated often and played erratically — possible anxiety ({$pct}%).",
            'fatigued'   => "Your child's pace and accuracy dropped over time — they may have been tired ({$pct}%).",
        ];
        return $notes[$state] ?? "State: $state (confidence {$pct}%).";
    }
}