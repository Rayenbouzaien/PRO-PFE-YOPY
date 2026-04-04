<?php
/**
 * controllers/GameController.php
 * YOPY — Game Controller
 *
 * Central HTTP router for all game backend actions.
 * Delegates business logic to GameService / ScoreService / BehaviorAnalyzer.
 *
 * SRS: REQ-13, REQ-14, REQ-15, REQ-18
 * BR : BR-02, BR-05, BR-06, BR-07, BR-08, BR-15, BR-16
 *
 * Usage (from memory_game_backend.php):
 *   require_once '../../controllers/GameController.php';
 *   GameController::dispatch($_GET['action'] ?? '', Database::connect());
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/GameService.php';
require_once __DIR__ . '/../services/ScoreService.php';
require_once __DIR__ . '/../models/ScoreModel.php';
require_once __DIR__ . '/../services/BehaviorAnalyzer.php';

class GameController
{
    /* ─────────────────────────────────────────────────────────────
       Entry point
    ───────────────────────────────────────────────────────────── */

    public static function dispatch(string $action, PDO $pdo): void
    {
        match ($action) {
            'start'    => self::handleStart($pdo),
            'score'    => self::handleScore($pdo),
            'behavior' => self::handleBehavior(),
            default    => self::respond(404, 'error', 'Unknown action'),
        };
    }

    /* ─────────────────────────────────────────────────────────────
       ACTION: start
       Creates a game_session row and initialises the session state.
       BR-08: difficulty locked here, never trusted from client again.
    ───────────────────────────────────────────────────────────── */

    private static function handleStart(PDO $pdo): void
    {
        $input = self::jsonBody();

        $childId = (int) ($_SESSION['child_id'] ?? 0);
        if ($childId === 0) {
            self::respond(403, 'error', 'No child profile in session');
            return;
        }

        // Validate and lock difficulty (BR-08)
        $allowed    = ['easy', 'medium', 'hard'];
        $difficulty = in_array($input['difficulty'] ?? '', $allowed, true)
            ? $input['difficulty']
            : 'easy';

        // Resolve game_id from slug
        $gameSlug = $input['game_slug'] ?? 'memory_game';
        $gameId   = GameService::getIdBySlug($pdo, $gameSlug);
        if (!$gameId) {
            self::respond(500, 'error', 'Game not found in catalogue');
            return;
        }

        // Create session row (state: DÉMARRÉ)
        $sessionId = GameService::createSession($pdo, $childId, $gameId, $difficulty);
        if (!$sessionId) {
            self::respond(500, 'error', 'Could not create game session');
            return;
        }

        // Persist in PHP session — server is the sole authority from here
        $_SESSION['current_game_session']    = $sessionId;
        $_SESSION['current_game_difficulty'] = $difficulty;   // BR-08: immutable
        $_SESSION['current_game_state']      = 'DÉMARRÉ';
        $_SESSION['current_game_id']         = $gameId;

        // Initialise behavior bucket for this game (REQ-01 / BR-15)
        $_SESSION['behavior'][$gameSlug] = [];

        self::respond(201, 'success', 'Session created', [
            'session_id' => $sessionId,
            'difficulty' => $difficulty,
        ]);
    }

    /* ─────────────────────────────────────────────────────────────
       ACTION: score
       Validates + persists score, then triggers BehaviorAnalyzer (BR-16).
    ───────────────────────────────────────────────────────────── */

    private static function handleScore(PDO $pdo): void
    {
        $input = self::jsonBody();

        $childId   = (int) ($_SESSION['child_id'] ?? 0);
        $sessionId = (int) ($input['session_id'] ?? $_SESSION['current_game_session'] ?? 0);
        $points    = (int) ($input['points']          ?? 0);
        $duration  = (int) ($input['completion_time'] ?? 0);

        // ── BR-07: state machine guard ─────────────────────────────
        $state = $_SESSION['current_game_state'] ?? '';
        if (!in_array($state, ['EN_COURS', 'DÉMARRÉ'], true)) {
            self::respond(422, 'error', 'Invalid game state transition (BR-07)');
            return;
        }

        // ── BR-06: validate score range ────────────────────────────
        if ($points < 0 || $points > 10000) {
            self::respond(422, 'error', 'Score out of valid range [0–10000] (BR-06)');
            return;
        }

        // ── BR-06: validate completion time ───────────────────────
        if ($duration < 3) {
            self::respond(422, 'error', 'Completion time below theoretical minimum (BR-06)');
            return;
        }

        // ── BR-08: difficulty from session, not client ─────────────
        $difficulty = $_SESSION['current_game_difficulty'] ?? 'easy';

        // ── BR-02: ownership check ─────────────────────────────────
        if (!GameService::sessionBelongsToChild($pdo, $sessionId, $childId)) {
            self::respond(403, 'error', 'Session ownership mismatch (BR-02)');
            return;
        }

        // ── BR-05: persist score (UNIQUE on session_id) ────────────
        try {
            ScoreModel::save($pdo, $sessionId, $points, $duration);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                self::respond(409, 'error', 'Score already submitted for this session (BR-05)');
            } else {
                self::respond(500, 'error', 'Database error: ' . $e->getMessage());
            }
            return;
        }

        // ── Advance state machine ──────────────────────────────────
        $_SESSION['current_game_state'] = 'RÉSULTAT_STOCKÉ';

        // ── BR-16: BehaviorAnalyzer — end-of-session inference ─────
        $gameSlug = 'memory_game'; // extend: read from session if multi-game
        $signals  = $_SESSION['behavior'][$gameSlug] ?? [];

        $emotionResult = null;
        if (!empty($signals)) {
            try {
                $emotionResult = BehaviorAnalyzer::analyze($pdo, $sessionId, $signals);
            } catch (Throwable $e) {
                // Non-fatal: score is already saved
                error_log('[BehaviorAnalyzer] ' . $e->getMessage());
            }
        }

        // ── BR-15: clear raw signals after analysis ────────────────
        unset($_SESSION['behavior'][$gameSlug]);

        $responseData = [
            'session_id' => $sessionId,
            'points'     => $points,
            'difficulty' => $difficulty,
        ];

        if ($emotionResult) {
            $responseData['emotional_state'] = $emotionResult['state'];
            $responseData['confidence']      = $emotionResult['confidence'];
        }

        self::respond(200, 'success', 'Score saved', $responseData);
    }

    /* ─────────────────────────────────────────────────────────────
       ACTION: behavior
       Merges JS BehaviorCollector signals into $_SESSION.
       BR-15: NEVER written to DB here — only in handleScore via Analyzer.
    ───────────────────────────────────────────────────────────── */

    private static function handleBehavior(): void
    {
        $data = self::jsonBody();

        if (!$data || !isset($data['game_id'], $data['signals'])) {
            self::respond(422, 'error', 'Invalid payload — game_id and signals required');
            return;
        }

        // Sanitise game_id key (NF-S7)
        $gid = preg_replace('/[^a-z0-9_]/', '', strtolower($data['game_id']));

        if (!isset($_SESSION['behavior'])) {
            $_SESSION['behavior'] = [];
        }

        // Merge — BR-15: stays in session, never touches MySQL
        $_SESSION['behavior'][$gid] = array_merge(
            $_SESSION['behavior'][$gid] ?? [],
            (array) $data['signals']
        );

        self::respond(200, 'success', 'Signals stored', [
            'stored' => count((array) $data['signals']),
        ]);
    }

    /* ─────────────────────────────────────────────────────────────
       Helpers
    ───────────────────────────────────────────────────────────── */

    private static function jsonBody(): array
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }

    private static function respond(int $code, string $status, string $message, array $data = []): void
    {
        http_response_code($code);
        echo json_encode([
            'status'  => $status,
            'message' => $message,
            'data'    => $data,
            'code'    => $code,
        ]);
        exit;
    }
}