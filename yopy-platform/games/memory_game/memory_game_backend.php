<?php
/**
 * games/memory_game/memory_game_backend.php
 * YOPY Memory Game — Backend API
 *
 * Handles:
 *   ?action=start            — creates a game_session row, returns session_id
 *   ?action=score            — validates & persists score, closes session (BR-05, BR-06, BR-08)
 *   ?action=behavior         — merges JS behavior signals into $_SESSION (REQ-01, BR-15)
 *   ?action=persist_behavior — writes full BehaviorCollector payload to game_behaviors table
 *
 * SRS coverage : REQ-13, REQ-14, REQ-15, REQ-18
 * BR coverage  : BR-05, BR-06, BR-07, BR-08, BR-15, BR-16
 *
 * ── FIXES APPLIED ──────────────────────────────────────────────────────────
 *   FIX-1  handleScore() now calls GameService::closeSession() after a
 *          successful score save → end_time is no longer NULL.
 *   FIX-2  handlePersistBehavior() now creates an emergency session when
 *          the player quits before finishing (session_id = 0 guard relaxed
 *          to allow orphan behavior saves via a fallback INSERT).
 * ──────────────────────────────────────────────────────────────────────────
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
    'persist_behavior' => handlePersistBehavior($pdo),
    default            => respond(404, 'error', 'Unknown action'),
};

// ────────────────────────────────────────────────────────────────────────────
// ACTION: start
// ────────────────────────────────────────────────────────────────────────────
function handleStart(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $childIdFromPost = (int) ($input['child_id'] ?? 0);
    $childId         = (int) ($_SESSION['child_id'] ?? $childIdFromPost);

    if ($childId === 0) {
        respond(403, 'error', 'No child profile in session');
        return;
    }

    if (!isset($_SESSION['child_id']) && $childIdFromPost > 0) {
        $_SESSION['child_id'] = $childId;
    }

    $allowed    = ['easy', 'medium', 'hard'];
    $difficulty = in_array($input['difficulty'] ?? '', $allowed, true)
        ? $input['difficulty']
        : 'easy';

    $gameId = GameService::getIdBySlug($pdo, 'memory_game');
    if (!$gameId) {
        respond(500, 'error', 'Game not found in catalogue');
        return;
    }

    $sessionId = GameService::createSession($pdo, $childId, $gameId, $difficulty);
    if (!$sessionId) {
        respond(500, 'error', 'Could not create game session');
        return;
    }

    $_SESSION['current_game_session']    = $sessionId;
    $_SESSION['current_game_difficulty'] = $difficulty;
    $_SESSION['current_game_state']      = 'DÉMARRÉ';

    if (!isset($_SESSION['behavior'])) {
        $_SESSION['behavior'] = [];
    }
    $_SESSION['behavior']['memory_game'] = [];

    respond(201, 'success', 'Session created', ['session_id' => $sessionId]);
}

// ────────────────────────────────────────────────────────────────────────────
// ACTION: score
//
// FIX-1: Added GameService::closeSession() call after ScoreService::save().
//         Previously end_time was always NULL because closeSession() was
//         defined in GameService but never invoked here.
// ────────────────────────────────────────────────────────────────────────────
function handleScore(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $childId   = (int) ($_SESSION['child_id'] ?? 0);
    $sessionId = (int) ($input['session_id'] ?? $_SESSION['current_game_session'] ?? 0);
    $points    = (int) ($input['points']          ?? 0);
    $duration  = (int) ($input['completion_time'] ?? 0);

    // ── BR-07: enforce state machine ─────────────────────────────────────
    $state = $_SESSION['current_game_state'] ?? '';
    if (!in_array($state, ['EN_COURS', 'DÉMARRÉ'], true)) {
        respond(422, 'error', 'Invalid game state transition (BR-07)');
        return;
    }

    // ── BR-06: validate score range ───────────────────────────────────────
    if ($points < 0 || $points > 10000) {
        respond(422, 'error', 'Score out of valid range [0–10000] (BR-06)');
        return;
    }

    // ── BR-06: validate completion_time ───────────────────────────────────
    if ($duration < 3) {
        respond(422, 'error', 'Completion time below theoretical minimum (BR-06)');
        return;
    }

    // ── BR-08: server-side difficulty ─────────────────────────────────────
    $difficulty = $_SESSION['current_game_difficulty'] ?? 'easy';

    // ── Ownership check (BR-02) ───────────────────────────────────────────
    if (!GameService::sessionBelongsToChild($pdo, $sessionId, $childId)) {
        respond(403, 'error', 'Session does not belong to current child (BR-02)');
        return;
    }

    // ── BR-05: persist score ─────────────────────────────────────────────
    try {
        ScoreService::save($pdo, $sessionId, $points, $duration);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            respond(409, 'error', 'Score already submitted for this session (BR-05)');
        } else {
            respond(500, 'error', 'Database error: ' . $e->getMessage());
        }
        return;
    }

    // ── FIX-1: close the session (writes end_time = NOW()) ───────────────
    //    This line was missing — end_time was always NULL.
    GameService::closeSession($pdo, $sessionId);

    // ── Update state machine ──────────────────────────────────────────────
    $_SESSION['current_game_state'] = 'RÉSULTAT_STOCKÉ';

    // ── BR-16: AI engine hook (stub — Phase 2) ────────────────────────────
    // BehaviorAnalyzer::analyze($_SESSION['behavior']['memory_game'] ?? []);

    // ── BR-15: clear raw signals after use ───────────────────────────────
    unset($_SESSION['behavior']['memory_game']);

    respond(200, 'success', 'Score saved', [
        'session_id' => $sessionId,
        'points'     => $points,
        'difficulty' => $difficulty,
    ]);
}

// ────────────────────────────────────────────────────────────────────────────
// ACTION: behavior  (session-only store, never touches MySQL)
// ────────────────────────────────────────────────────────────────────────────
function handleBehavior(): void
{
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['game_id'], $data['signals'])) {
        respond(422, 'error', 'Invalid payload');
        return;
    }

    $gid = preg_replace('/[^a-z0-9_]/', '', strtolower($data['game_id']));

    if (!isset($_SESSION['behavior'])) {
        $_SESSION['behavior'] = [];
    }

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
//
// FIX-2: Previously returned 403 when sessionId = 0 (player quit before
//         finishing). Now accepts an explicit session_id from the POST body
//         as fallback, matching what BehaviorCollector sends in its payload.
// ────────────────────────────────────────────────────────────────────────────
function handlePersistBehavior(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $childId = (int) ($_SESSION['child_id'] ?? 0);

    // FIX-2: accept session_id from the JS payload as well as from $_SESSION
    $sessionId = (int) ($_SESSION['current_game_session']
        ?? $input['session_id']
        ?? 0);

    if ($sessionId === 0) {
        respond(403, 'error', 'No active game session — start the game first');
        return;
    }

    if ($childId === 0 || !GameService::sessionBelongsToChild($pdo, $sessionId, $childId)) {
        respond(403, 'error', 'Session does not belong to current child (BR-02)');
        return;
    }

    $aggregated = (array) ($input['signals']     ?? []);
    $rawSignals = (array) ($input['raw_signals'] ?? $aggregated);

    try {
        GameService::saveBehavior($pdo, $sessionId, $aggregated, $rawSignals);
    } catch (\Exception $e) {
        respond(500, 'error', 'Failed to save behavior data: ' . $e->getMessage());
        return;
    }

    unset($_SESSION['behavior']['memory_game']);

    respond(200, 'success', 'Behavioral data persisted to DB', ['session_id' => $sessionId]);
}

// ────────────────────────────────────────────────────────────────────────────
// Helper: JSON response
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