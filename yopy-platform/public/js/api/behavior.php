<?php
/**
 * api/behavior.php
 * Shared behavior collection endpoint for all games
 * 
 * Routes all game behavior signals to PHP session storage
 * REQ-01, BR-15: signals stored in session only (never in database)
 */

session_start();
header('Content-Type: application/json');

// Auth guard
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['game_id'], $data['signals'])) {
    http_response_code(422);
    echo json_encode(['status' => 'error', 'message' => 'Invalid payload']);
    exit;
}

// Sanitize game_id
$gameId = preg_replace('/[^a-z0-9_]/', '', strtolower($data['game_id']));

// Initialize behavior bucket
if (!isset($_SESSION['behavior'])) {
    $_SESSION['behavior'] = [];
}

// Merge signals (BR-15: session only, never database)
$_SESSION['behavior'][$gameId] = array_merge(
    $_SESSION['behavior'][$gameId] ?? [],
    (array) $data['signals']
);

// Also store raw_data if provided
if (isset($data['raw_data'])) {
    $_SESSION['behavior'][$gameId . '_raw'] = $data['raw_data'];
}

http_response_code(200);
echo json_encode([
    'status' => 'success',
    'message' => 'Behavior stored',
    'data' => [
        'game_id' => $gameId,
        'signals_stored' => count((array) $data['signals']),
    ]
]);
