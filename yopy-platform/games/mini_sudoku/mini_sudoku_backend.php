<?php
session_start();
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

switch($action) {
    case 'save_progress':
        $data = json_decode(file_get_contents('php://input'), true);
        // Logic to save grid state to database
        echo json_encode(['status' => 'success']);
        break;

    default:
        echo json_encode(['status' => 'active', 'message' => 'Sudoku engine online']);
}