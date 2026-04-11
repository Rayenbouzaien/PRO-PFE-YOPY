<?php
/**
 * config.php — Sentiment Hub database configuration
 * Place this file in the same directory as search-api.php and NewsModel.php.
 * ──────────────────────────────────────────────────────────────
 * XAMPP defaults:  host=localhost  port=3306 (or 3307 on some installs)
 *                  user=root       pass=      (empty)
 * ──────────────────────────────────────────────────────────────
 */

/* ── Database ──────────────────────────────────────────── */
define('DB_HOST', 'localhost');
define('DB_PORT', 3307);          // Change to 3306 if XAMPP uses standard port
define('DB_USER', 'root');
define('DB_PASS', '');            // Empty for XAMPP default
define('DB_NAME', 'unicef_news_db');

/* ── Python indexation engine (optional) ───────────────── */
// Absolute path to indexation_engine.py
// Leave empty to disable Python TF-IDF (MySQL search still works).
define('PYTHON_INDEXER', __DIR__ . '/indexation_engine.py');

// Python executable to use. Leave empty for auto-detect.
// Examples: 'python3', 'python', 'C:/Python311/python.exe'
define('PYTHON_CMD', '');