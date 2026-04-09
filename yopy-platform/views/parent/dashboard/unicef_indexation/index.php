<?php
/**
 * UNICEF News Indexation System - Main Entry Point
 * MVC Architecture with Python Integration
 * 
 * This application:
 * 1. Extracts news from UNICEF using Python
 * 2. Stores them in MySQL database
 * 3. Implements TF-IDF search and indexation
 * 4. Tracks indexed documents and search history
 */

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Load configuration
    $config_file = __DIR__ . '/config/config.php';
    if (!file_exists($config_file)) {
        throw new Exception("Configuration file not found: $config_file");
    }
    require_once $config_file;

    // Load controller
    $controller_file = __DIR__ . '/php/controllers/SearchController.php';
    if (!file_exists($controller_file)) {
        throw new Exception("Controller file not found: $controller_file");
    }
    require_once $controller_file;

    // Route the request
    $controller = new SearchController();
    $controller->handleRequest();
    
} catch (Exception $e) {
    // Display error page
    echo "<!DOCTYPE html>";
    echo "<html><head><title>UNICEF Indexation System - Error</title>";
    echo "<style>body { font-family: Arial; margin: 40px; color: #333; }";
    echo ".error { background: #fee; border: 1px solid #fcc; padding: 20px; border-radius: 5px; }";
    echo ".error h1 { color: #c00; } </style></head><body>";
    echo "<div class='error'>";
    echo "<h1>❌ Application Error</h1>";
    echo "<p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . "</p>";
    echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
    echo "<hr>";
    echo "<p><small>If you see this, check that:</small></p>";
    echo "<ul>";
    echo "<li>Configuration file exists at: config/config.php</li>";
    echo "<li>Controller file exists at: php/controllers/SearchController.php</li>";
    echo "<li>All required directories are present</li>";
    echo "</ul>";
    echo "</div></body></html>";
}
?>
