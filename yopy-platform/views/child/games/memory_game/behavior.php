<?php
/**
 * games/memory_game/behavior.php   ← place HERE (same folder as memory_game.php)
 * YOPY — Behavioral Signal Receiver + Emotional-State Analyzer  v2.1
 *
 * FIXES vs v2.0:
 *   BUG-1: game_id resolved by path/name match, not exact string
 *   BUG-2: lives in same folder → fetch('./behavior.php') is the correct URL
 *   BUG-3: child_id read from multiple possible session keys
 *   BUG-4: session lookup no longer requires end_time IS NULL
 */
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

// ── Auth guard ──────────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    http_response_code(401);
    echo json_encode(['status'=>'error','message'=>'Unauthorized','code'=>401]);
    exit;
}

// ── BUG-3 FIX: child_id from whichever session key exists ───────
$childId = (int)(
    $_SESSION['child_id']
    ?? ($_SESSION['child']['child_id'] ?? null)
    ?? $_SESSION['selected_child_id']
    ?? 0
);
if ($childId === 0) {
    http_response_code(401);
    echo json_encode(['status'=>'error','message'=>'No child selected in session']);
    exit;
}

// ── Accept POST JSON only ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);
if (!$body || !isset($body['signals'])) {
    http_response_code(400);
    echo json_encode(['status'=>'error','message'=>'Invalid payload']);
    exit;
}
$signals = $body['signals'];

require_once '../../../../config/database.php';
$pdo = Database::connect();

// ── BUG-1 FIX: resolve game_id by path or name pattern ─────────
$stmt = $pdo->prepare(
    "SELECT game_id FROM games WHERE path LIKE '%memory_game%' OR LOWER(name) LIKE '%memory%' LIMIT 1"
);
$stmt->execute();
$gameRow = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$gameRow) {
    http_response_code(422);
    echo json_encode(['status'=>'error','message'=>'Memory game not found in games table']);
    exit;
}
$gameId = (int) $gameRow['game_id'];

// ── BUG-4 FIX: find most-recent session, open OR already closed ─
$stmt = $pdo->prepare(
    "SELECT session_id, end_time FROM game_sessions
     WHERE child_id=? AND game_id=? ORDER BY session_id DESC LIMIT 1"
);
$stmt->execute([$childId, $gameId]);
$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    $pdo->prepare(
        "INSERT INTO game_sessions (child_id, game_id, start_time, end_time) VALUES (?,?,NOW(),NOW())"
    )->execute([$childId, $gameId]);
    $sessionId = (int) $pdo->lastInsertId();
} else {
    $sessionId = (int) $session['session_id'];
    if ($session['end_time'] === null) {
        $pdo->prepare("UPDATE game_sessions SET end_time=NOW() WHERE session_id=?")
            ->execute([$sessionId]);
    }
}

// ── Persist behavior_signals ────────────────────────────────────
try {
    $pdo->prepare("
        INSERT INTO behavior_signals (
            session_id, session_duration_ms, avg_latency_ms, latency_std_ms, speed_trend_ms,
            error_rate, repeated_pair_errors, max_error_streak, total_flips, excess_flips_ratio,
            hesitation_count, clicks_per_minute, help_requests, matched_pairs, total_attempts
        ) VALUES (
            :sid, :dur, :avg_lat, :std_lat, :trend,
            :err_rate, :rep_err, :streak, :flips, :excess,
            :hesit, :cpm, :help, :pairs, :attempts
        )
        ON DUPLICATE KEY UPDATE
            session_duration_ms=VALUES(session_duration_ms), avg_latency_ms=VALUES(avg_latency_ms),
            latency_std_ms=VALUES(latency_std_ms), speed_trend_ms=VALUES(speed_trend_ms),
            error_rate=VALUES(error_rate), repeated_pair_errors=VALUES(repeated_pair_errors),
            max_error_streak=VALUES(max_error_streak), total_flips=VALUES(total_flips),
            excess_flips_ratio=VALUES(excess_flips_ratio), hesitation_count=VALUES(hesitation_count),
            clicks_per_minute=VALUES(clicks_per_minute), help_requests=VALUES(help_requests),
            matched_pairs=VALUES(matched_pairs), total_attempts=VALUES(total_attempts)
    ")->execute([
        ':sid'      => $sessionId,
        ':dur'      => (int)   ($signals['session_duration_ms']  ?? 0),
        ':avg_lat'  => (int)   ($signals['avg_latency_ms']        ?? 0),
        ':std_lat'  => (int)   ($signals['latency_std_ms']        ?? 0),
        ':trend'    => (int)   ($signals['speed_trend_ms']        ?? 0),
        ':err_rate' => (float) ($signals['error_rate']            ?? 0.0),
        ':rep_err'  => (int)   ($signals['repeated_pair_errors']  ?? 0),
        ':streak'   => (int)   ($signals['max_error_streak']      ?? 0),
        ':flips'    => (int)   ($signals['total_flips']           ?? 0),
        ':excess'   => (float) ($signals['excess_flips_ratio']    ?? 0.0),
        ':hesit'    => (int)   ($signals['hesitation_count']      ?? 0),
        ':cpm'      => (float) ($signals['clicks_per_minute']     ?? 0.0),
        ':help'     => (int)   ($signals['help_requests']         ?? 0),
        ':pairs'    => (int)   ($signals['matched_pairs']         ?? 0),
        ':attempts' => (int)   ($signals['total_attempts']        ?? 0),
    ]);

    $signalId = (int) $pdo->query(
        "SELECT signal_id FROM behavior_signals WHERE session_id=$sessionId LIMIT 1"
    )->fetchColumn();

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'DB signals: '.$e->getMessage()]);
    exit;
}

// ── Emotional-state inference ───────────────────────────────────
$analysis = BehaviorAnalyzer::infer($signals);

try {
    $pdo->prepare("
        INSERT INTO emotional_states (session_id, signal_id, dominant_state, confidence, dimension_scores, summary_note)
        VALUES (:sid, :sig, :state, :conf, :scores, :note)
        ON DUPLICATE KEY UPDATE
            signal_id=VALUES(signal_id), dominant_state=VALUES(dominant_state),
            confidence=VALUES(confidence), dimension_scores=VALUES(dimension_scores),
            summary_note=VALUES(summary_note)
    ")->execute([
        ':sid'    => $sessionId,
        ':sig'    => $signalId,
        ':state'  => $analysis['dominant_state'],
        ':conf'   => $analysis['confidence'],
        ':scores' => json_encode($analysis['scores']),
        ':note'   => $analysis['summary_note'],
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error','message'=>'DB states: '.$e->getMessage()]);
    exit;
}

echo json_encode([
    'status'         => 'ok',
    'session_id'     => $sessionId,
    'signal_id'      => $signalId,
    'dominant_state' => $analysis['dominant_state'],
    'confidence'     => $analysis['confidence'],
    'summary_note'   => $analysis['summary_note'],
]);
exit;


/* ════════════════════════════════════════════════════════════════
   BehaviorAnalyzer v2.1
════════════════════════════════════════════════════════════════ */
class BehaviorAnalyzer
{
    private const HIGH_ERROR_RATE=0.50, LOW_ERROR_RATE=0.20;
    private const HIGH_HESITATION=3, HIGH_LATENCY_STD=400;
    private const HIGH_SPEED_TREND=500, HIGH_EXCESS_FLIPS=0.50;
    private const HIGH_REPEATED_ERRORS=2, HIGH_ERROR_STREAK=3;
    private const LOW_AVG_LATENCY=300, HIGH_AVG_LATENCY=900;
    private const HIGH_CPM=60, HIGH_HELP=2;

    public static function infer(array $s): array
    {
        $scores = [
            'calm'       => self::scoreCalmDimension($s),
            'focused'    => self::scoreFocusedDimension($s),
            'confident'  => self::scoreConfidentDimension($s),
            'impulsive'  => self::scoreImpulsiveDimension($s),
            'frustrated' => self::scoreFrustratedDimension($s),
            'anxious'    => self::scoreAnxiousDimension($s),
            'fatigued'   => self::scoreFatiguedDimension($s),
        ];
        arsort($scores);
        $vals       = array_values($scores);
        $dominant   = array_key_first($scores);
        $confidence = round(min(1.0, ($vals[0] - ($vals[1]??0)) * 2.5), 4);
        return [
            'dominant_state' => $dominant,
            'confidence'     => $confidence,
            'scores'         => array_map(fn($v)=>round($v,4), $scores),
            'summary_note'   => self::buildNote($dominant),
        ];
    }

    private static function scoreCalmDimension(array $s): float {
        $sc=0.0;
        if($s['error_rate']<self::LOW_ERROR_RATE) $sc+=0.30;
        if($s['hesitation_count']<=1) $sc+=0.20;
        if($s['latency_std_ms']<self::HIGH_LATENCY_STD) $sc+=0.20;
        if(abs($s['speed_trend_ms'])<self::HIGH_SPEED_TREND) $sc+=0.15;
        if($s['help_requests']===0) $sc+=0.15;
        return $sc;
    }
    private static function scoreFocusedDimension(array $s): float {
        $sc=0.0;
        if($s['avg_latency_ms']<self::HIGH_AVG_LATENCY) $sc+=0.20;
        if($s['error_rate']<self::LOW_ERROR_RATE) $sc+=0.25;
        if($s['latency_std_ms']<self::HIGH_LATENCY_STD) $sc+=0.20;
        if($s['hesitation_count']<=1) $sc+=0.15;
        if($s['excess_flips_ratio']<self::HIGH_EXCESS_FLIPS) $sc+=0.20;
        return $sc;
    }
    private static function scoreConfidentDimension(array $s): float {
        $sc=0.0;
        if($s['error_rate']===0.0) $sc+=0.30; elseif($s['error_rate']<self::LOW_ERROR_RATE) $sc+=0.15;
        if($s['excess_flips_ratio']===0.0) $sc+=0.25; elseif($s['excess_flips_ratio']<self::HIGH_EXCESS_FLIPS) $sc+=0.10;
        if($s['help_requests']===0) $sc+=0.20;
        if($s['max_error_streak']<=1) $sc+=0.25;
        return $sc;
    }
    private static function scoreImpulsiveDimension(array $s): float {
        $sc=0.0;
        if($s['avg_latency_ms']<self::LOW_AVG_LATENCY) $sc+=0.25;
        if($s['error_rate']>self::HIGH_ERROR_RATE) $sc+=0.30;
        if($s['excess_flips_ratio']>self::HIGH_EXCESS_FLIPS) $sc+=0.25;
        if($s['clicks_per_minute']>self::HIGH_CPM) $sc+=0.20;
        return $sc;
    }
    private static function scoreFrustratedDimension(array $s): float {
        $sc=0.0;
        if($s['repeated_pair_errors']>=self::HIGH_REPEATED_ERRORS) $sc+=0.35;
        if($s['max_error_streak']>=self::HIGH_ERROR_STREAK) $sc+=0.30;
        if($s['error_rate']>self::HIGH_ERROR_RATE) $sc+=0.20;
        if($s['help_requests']>=self::HIGH_HELP) $sc+=0.15;
        return $sc;
    }
    private static function scoreAnxiousDimension(array $s): float {
        $sc=0.0;
        if($s['hesitation_count']>self::HIGH_HESITATION) $sc+=0.35;
        if($s['latency_std_ms']>self::HIGH_LATENCY_STD) $sc+=0.30;
        if($s['help_requests']>=self::HIGH_HELP) $sc+=0.20;
        if($s['avg_latency_ms']>self::HIGH_AVG_LATENCY) $sc+=0.15;
        return $sc;
    }
    private static function scoreFatiguedDimension(array $s): float {
        $sc=0.0;
        if($s['speed_trend_ms']>self::HIGH_SPEED_TREND) $sc+=0.40;
        if($s['avg_latency_ms']>self::HIGH_AVG_LATENCY) $sc+=0.25;
        if($s['hesitation_count']>self::HIGH_HESITATION) $sc+=0.20;
        if($s['error_rate']>self::LOW_ERROR_RATE) $sc+=0.15;
        return $sc;
    }
    private static function buildNote(string $state): string {
        return [
            'calm'       => 'Your child played at a steady, relaxed pace — great emotional balance! 😌',
            'focused'    => 'Highly focused session: fast, accurate moves with minimal hesitation. 🎯',
            'confident'  => 'Very confident play — matched pairs quickly with almost no errors. 🌟',
            'impulsive'  => 'Your child was clicking very fast and making many mismatches — they may need a short break. ⚡',
            'frustrated' => 'Signs of frustration: the same wrong pairs were flipped repeatedly. Consider a gentler difficulty. 😤',
            'anxious'    => 'Several long pauses and irregular rhythm detected — your child may feel uncertain. 🌀',
            'fatigued'   => 'The pace slowed down noticeably toward the end — your child may be tired. 😴',
        ][$state] ?? 'Session recorded successfully.';
    }
}