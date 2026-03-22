<?php
/**
 * games/simon_says/simon_says_backend.php
 * YOPY Simon Says — Backend API
 *
 * Handles:
 *   ?action=start    — creates a game_session row, returns session_id
 *   ?action=score    — validates & persists score (BR-05, BR-06, BR-08)
 *   ?action=behavior — merges JS behavior signals into $_SESSION (REQ-01, BR-15)
 *
 * SRS coverage : REQ-13, REQ-14, REQ-15, REQ-18
 * BR coverage  : BR-05, BR-06, BR-07, BR-08, BR-15, BR-16
 */

session_start();
header('Content-Type: application/json');

// ── Auth guard (chosen_mode, not role — consistent with project fix) ──────────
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

match ($action) {
    'start'    => handleStart($pdo),
    'score'    => handleScore($pdo),
    'behavior' => handleBehavior(),
    default    => respond(404, 'error', 'Unknown action'),
};

// ────────────────────────────────────────────────────────────────────────────
// ACTION: start
// Creates a game_session. Locks in difficulty (BR-08).
// State: INITIALISÉ → DÉMARRÉ
// ────────────────────────────────────────────────────────────────────────────
function handleStart(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $childId = (int) ($_SESSION['child_id'] ?? 0);
    if ($childId === 0) {
        respond(403, 'error', 'No child profile in session');
        return;
    }

    $allowed    = ['easy', 'medium', 'hard'];
    $difficulty = in_array($input['difficulty'] ?? '', $allowed, true)
        ? $input['difficulty']
        : 'easy';

    // Resolve game_id from slug
    $gameId = GameService::getIdBySlug($pdo, 'simon_says');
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
    $_SESSION['current_game_difficulty'] = $difficulty; // BR-08: immutable
    $_SESSION['current_game_state']      = 'DÉMARRÉ';

    if (!isset($_SESSION['behavior'])) {
        $_SESSION['behavior'] = [];
    }
    $_SESSION['behavior']['simon_says'] = [];

    respond(201, 'success', 'Session created', ['session_id' => $sessionId]);
}

// ────────────────────────────────────────────────────────────────────────────
// ACTION: score
// BR-05: UNIQUE session_id → HTTP 409 on duplicate
// BR-06: invalid points/time → HTTP 422
// BR-07: state machine check
// BR-08: difficulty from session, not client
// ────────────────────────────────────────────────────────────────────────────
function handleScore(PDO $pdo): void
{
    $input = json_decode(file_get_contents('php://input'), true) ?? [];

    $childId   = (int) ($_SESSION['child_id'] ?? 0);
    $sessionId = (int) ($input['session_id'] ?? $_SESSION['current_game_session'] ?? 0);
    $points    = (int) ($input['points']          ?? 0);
    $duration  = (int) ($input['completion_time'] ?? 0);

    // BR-07: enforce state machine
    $state = $_SESSION['current_game_state'] ?? '';
    if (!in_array($state, ['EN_COURS', 'DÉMARRÉ'], true)) {
        respond(422, 'error', 'Invalid game state transition (BR-07)');
        return;
    }

    // BR-06: validate score range
    // Simon Says max theoretical score: 100 levels × 20pts × 100 = very high,
    // but practically cap at 50000 (50 levels × 20 mult × 50 avg level)
    if ($points < 0 || $points > 50000) {
        respond(422, 'error', 'Score out of valid range [0–50000] (BR-06)');
        return;
    }

    // BR-06: completion_time minimum (at least 3 seconds)
    if ($duration < 3) {
        respond(422, 'error', 'Completion time below theoretical minimum (BR-06)');
        return;
    }

    // BR-08: server-side difficulty
    $difficulty = $_SESSION['current_game_difficulty'] ?? 'easy';

    // Ownership check (BR-02)
    if (!GameService::sessionBelongsToChild($pdo, $sessionId, $childId)) {
        respond(403, 'error', 'Session does not belong to current child (BR-02)');
        return;
    }

    // BR-05: persist (UNIQUE on session_id)
    try {
        ScoreService::save($pdo, $sessionId, $points, $duration);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            respond(409, 'error', 'Score already submitted for this session (BR-05)');
        } else {
            respond(500, 'error', 'Database error');
        }
        return;
    }

    $_SESSION['current_game_state'] = 'RÉSULTAT_STOCKÉ';

    // BR-16: AI engine hook (Phase 2 stub)
    // BehaviorAnalyzer::analyze($_SESSION['behavior']['simon_says'] ?? []);

    // BR-15: clear raw signals after use
    unset($_SESSION['behavior']['simon_says']);

    respond(200, 'success', 'Score saved', [
        'session_id' => $sessionId,
        'points'     => $points,
        'difficulty' => $difficulty,
    ]);
}

// ────────────────────────────────────────────────────────────────────────────
// ACTION: behavior
// REQ-01, BR-15: signals NEVER written to database.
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

// ── JSON response helper ─────────────────────────────────────────────────────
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