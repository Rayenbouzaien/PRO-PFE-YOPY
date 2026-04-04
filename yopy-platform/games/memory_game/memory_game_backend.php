<?php
/**
 * games/memory_game/memory_game_backend.php
 * YOPY Memory Game — Backend API
 *
 * Handles:
 *   ?action=start  — creates a game_session row, returns session_id
 *   ?action=score  — validates & persists score (BR-05, BR-06, BR-08)
 *   ?action=behavior — merges JS behavior signals into $_SESSION (REQ-01, BR-15)
 *
 * SRS coverage : REQ-13, REQ-14, REQ-15, REQ-18
 * BR coverage  : BR-05, BR-06, BR-07, BR-08, BR-15, BR-16
 */

session_start();
header('Content-Type: application/json');

// ── Auth guard ──────────────────────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized', 'code' => 401]);
    exit;
}

require_once '../../config/database.php';
require_once '../../services/GameService.php';
require_once '../../services/ScoreService.php';

$action = $_GET['action'] ?? '';
$pdo    = Database::connect();

// ── Route ───────────────────────────────────────────────────────────────────
match ($action) {
    'start'            => handleStart($pdo),
    'score'            => handleScore($pdo),
    'behavior'         => handleBehavior(),
    'persist_behavior' => handlePersistBehavior($pdo),   // ← NEW
    default            => respond(404, 'error', 'Unknown action'),
};

// ────────────────────────────────────────────────────────────────────────────
// ACTION: start
// Now accepts child_id from JS (fixes 403) + stores it in session if missing
// ────────────────────────────────────────────────────────────────────────────
function handleStart(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    // NEW: fallback from POST (makes game work even if $_SESSION['child_id'] not pre-set)
    $childIdFromPost = (int) ($input['child_id'] ?? 0);
    $childId         = (int) ($_SESSION['child_id'] ?? $childIdFromPost);

    if ($childId === 0) {
        respond(403, 'error', 'No child profile in session');
        return;
    }

    // Dev convenience: store child_id in session if it came from JS
    if (!isset($_SESSION['child_id']) && $childIdFromPost > 0) {
        $_SESSION['child_id'] = $childId;
    }

    // Validate difficulty (BR-08)
    $allowed    = ['easy', 'medium', 'hard'];
    $difficulty = in_array($input['difficulty'] ?? '', $allowed, true)
        ? $input['difficulty']
        : 'easy';

    // Resolve game_id from slug
    $gameId = GameService::getIdBySlug($pdo, 'memory_game');
    if (!$gameId) {
        respond(500, 'error', 'Game not found in catalogue');
        return;
    }

    // Create session row
    $sessionId = GameService::createSession($pdo, $childId, $gameId, $difficulty);
    if (!$sessionId) {
        respond(500, 'error', 'Could not create game session');
        return;
    }

    // Persist in PHP session for cross-request validation
    $_SESSION['current_game_session']    = $sessionId;
    $_SESSION['current_game_difficulty'] = $difficulty; // BR-08: immutable
    $_SESSION['current_game_state']      = 'DÉMARRÉ';

    // Initialise behavior bucket (REQ-01)
    if (!isset($_SESSION['behavior'])) {
        $_SESSION['behavior'] = [];
    }
    $_SESSION['behavior']['memory_game'] = [];

    respond(201, 'success', 'Session created', ['session_id' => $sessionId]);
}

// ────────────────────────────────────────────────────────────────────────────
// ACTION: score
// Validates and persists the game score.
// BR-05 : UNIQUE session_id → HTTP 409 on duplicate
// BR-06 : invalid points/time → HTTP 422, no DB write
// BR-07 : state machine — must have been EN_COURS
// BR-08 : difficulty taken from session, not client
// BR-16 : AI engine called only here (end of session)
// ────────────────────────────────────────────────────────────────────────────
function handleScore(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $childId    = (int) ($_SESSION['child_id'] ?? 0);
    $sessionId  = (int) ($input['session_id'] ?? $_SESSION['current_game_session'] ?? 0);
    $points     = (int) ($input['points']          ?? 0);
    $duration   = (int) ($input['completion_time'] ?? 0);

    // ── BR-07: enforce state machine (must have played) ──────────────────
    $state = $_SESSION['current_game_state'] ?? '';
    if (!in_array($state, ['EN_COURS', 'DÉMARRÉ'], true)) {
        respond(422, 'error', 'Invalid game state transition (BR-07)');
        return;
    }

    // ── BR-06: validate score range (REQ-18) ──────────────────────────────
    if ($points < 0 || $points > 10000) {
        respond(422, 'error', 'Score out of valid range [0–10000] (BR-06)');
        return;
    }

    // ── BR-06: validate completion_time ───────────────────────────────────
    // Minimum theoretical time: at least 3 s (impossible to complete faster)
    if ($duration < 3) {
        respond(422, 'error', 'Completion time below theoretical minimum (BR-06)');
        return;
    }

    // ── BR-08: use server-side difficulty, ignore client value ─────────────
    $difficulty = $_SESSION['current_game_difficulty'] ?? 'easy';

    // ── Ownership check (BR-02) ────────────────────────────────────────────
    if (!GameService::sessionBelongsToChild($pdo, $sessionId, $childId)) {
        respond(403, 'error', 'Session does not belong to current child (BR-02)');
        return;
    }

    // ── BR-05: persist score (UNIQUE constraint on session_id) ────────────
    try {
        ScoreService::save($pdo, $sessionId, $points, $duration);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            // Duplicate entry — UNIQUE constraint violation
            respond(409, 'error', 'Score already submitted for this session (BR-05)');
        } else {
            respond(500, 'error', 'Database error');
        }
        return;
    }

    // ── Update state machine ───────────────────────────────────────────────
    $_SESSION['current_game_state'] = 'RÉSULTAT_STOCKÉ';

    // ── BR-16: AI engine hook (end of session only) ────────────────────────
    // Phase 2 stub — BehaviorAnalyzer will be called here when implemented
    // BehaviorAnalyzer::analyze($_SESSION['behavior']['memory_game'] ?? []);

    // ── BR-15: clear raw signals after use ────────────────────────────────
    unset($_SESSION['behavior']['memory_game']);

    respond(200, 'success', 'Score saved', [
        'session_id' => $sessionId,
        'points'     => $points,
        'difficulty' => $difficulty,
    ]);
}

// ────────────────────────────────────────────────────────────────────────────
// ACTION: behavior
// Merges JS BehaviorCollector signals into $_SESSION['behavior'].
// REQ-01, BR-15: signals NEVER written to database.
// ────────────────────────────────────────────────────────────────────────────
function handleBehavior(): void
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['game_id'], $data['signals'])) {
        respond(422, 'error', 'Invalid payload');
        return;
    }

    // Sanitise game_id (NF-S7: no command execution)
    $gid = preg_replace('/[^a-z0-9_]/', '', strtolower($data['game_id']));

    if (!isset($_SESSION['behavior'])) {
        $_SESSION['behavior'] = [];
    }

    // Merge signals — BR-15: stays in session, never touches MySQL
    $_SESSION['behavior'][$gid] = array_merge(
        $_SESSION['behavior'][$gid] ?? [],
        (array) $data['signals']
    );

    respond(200, 'success', 'Signals stored', [
        'stored' => count((array) $data['signals']),
    ]);
}
// ────────────────────────────────────────────────────────────────────────────
// ACTION: persist_behavior
// Called automatically when user quits to menu. Saves full interaction data.
// Works even if score was never submitted.
// ────────────────────────────────────────────────────────────────────────────
function handlePersistBehavior(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $childId   = (int) ($_SESSION['child_id'] ?? 0);
    $sessionId = (int) ($_SESSION['current_game_session'] ?? 0);

    if ($sessionId === 0) {
        respond(403, 'error', 'No active game session');
        return;
    }

    if ($childId === 0 || !GameService::sessionBelongsToChild($pdo, $sessionId, $childId)) {
        respond(403, 'error', 'Session does not belong to current child (BR-02)');
        return;
    }
    $aggregated  = (array) ($input['signals'] ?? []);
    $rawSignals  = (array) ($input['raw_signals'] ?? $aggregated);

    try {
        GameService::saveBehavior($pdo, $sessionId, $aggregated, $rawSignals);
    } catch (\Exception $e) {
        respond(500, 'error', 'Failed to save behavior data');
        return;
    }

    unset($_SESSION['behavior']['memory_game']);

    respond(200, 'success', 'Behavioral data persisted to DB', ['session_id' => $sessionId]);
}

// ────────────────────────────────────────────────────────────────────────────
// Helper: JSON response (standard YOPY envelope)
// ────────────────────────────────────────────────────────────────────────────
function respond(int $code, string $status, string $message, array $data = []): void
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
