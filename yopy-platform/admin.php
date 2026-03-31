<?php
// admin.php  ← ROOT FILE (Quick Test Mode - No Login)

session_start();

// ==================== FORCE TEST MODE ====================
$_SESSION['user_id']      = 1;
$_SESSION['display_name'] = "Test Admin";
$_SESSION['role']         = "admin";
// =======================================================

// Require models + controller
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/models/GameModel.php';
require_once __DIR__ . '/models/DocumentModel.php';
require_once __DIR__ . '/models/NewsSourceModel.php';
require_once __DIR__ . '/controllers/AdminController.php';

$controller = new Controllers\AdminController();

$view = $_GET['view'] ?? 'dashboard';

switch ($view) {
    case 'users':
        $controller->users();
        break;
    default:
        $controller->index();   // Dashboard
}