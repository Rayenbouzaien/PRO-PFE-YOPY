<?php
/**
 * games/memory_game/memory_game_backend.php
 * YOPY Memory Game — Backend API  v2.0
 *
 * Now delegates all routing to GameController, which wires in
 * BehaviorAnalyzer (BR-16) at the end of every session.
 *
 * SRS: REQ-13, REQ-14, REQ-15, REQ-18
 * BR : BR-02, BR-05, BR-06, BR-07, BR-08, BR-15, BR-16
 */

session_start();
header('Content-Type: application/json');

// ── Auth guard ────────────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized', 'code' => 401]);
    exit;
}

require_once '../../../../config/database.php';
require_once '../../../../controllers/GameController.php';

$pdo    = Database::connect();
$action = $_GET['action'] ?? '';

GameController::dispatch($action, $pdo);