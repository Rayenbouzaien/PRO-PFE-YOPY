<?php
/**
 * NJAREB Configuration - Search & Indexation System
 * Self-contained configuration for the njareb folder
 */

// Database configuration for XAMPP
define('DB_HOST', 'localhost');
define('DB_PORT', 3307);        // Changed from default 3306 to 3307
define('DB_USER', 'root');      // Default XAMPP username
define('DB_PASS', '');          // Default XAMPP password (empty)
define('DB_NAME', 'unicef_news_db');

// Python script paths (parent folder)
define('PYTHON_INDEXER', dirname(__DIR__) . '/python/indexation_engine.py');

// Application configuration
define('SITE_NAME', 'UNICEF News Indexation - Sentiment Hub');

// API Response defaults
define('DEFAULT_RESULTS_LIMIT', 10);
?>
