<?php
session_start();
header('Content-Type: application/json');

// Mock Database connection (placeholder)
$action = $_GET['action'] ?? '';

switch($action) {
    case 'start':
        $_SESSION['current_game_session'] = uniqid('session_');
        echo json_encode(['status' => 'success', 'session_id' => $_SESSION['current_game_session']]);
        break;

    case 'score':
        $data = json_decode(file_get_contents('php://input'), true);
        $points = (int)($data['points'] ?? 0);
        
        // Basic validation 
        if ($points >= 0 && $points <= 10000) {
            // Save to database logic would go here
            echo json_encode(['status' => 'success', 'message' => 'Score saved']);
        } else {
            http_response_code(422);
            echo json_encode(['status' => 'error', 'message' => 'Invalid score range']);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Action not found']);
}