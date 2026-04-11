<?php
/**
 * search-api.php — Sentiment Hub Search API
 *
 * Strategy (in priority order):
 *  1. MySQL FULLTEXT search  → always fast, no external deps
 *  2. MySQL LIKE fallback    → if FULLTEXT returns nothing
 *  3. Python TF-IDF          → optional; runs only if (a) MySQL found
 *                               nothing AND Python is available, to also
 *                               update the is_indexed flags in the DB.
 *
 * Required: config.php in same dir (or parent dirs) defining:
 *   DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME
 * Optional: PYTHON_INDEXER, PYTHON_CMD
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache');

/* ── Config ──────────────────────────────────────────────── */
foreach ([__DIR__.'/config.php', __DIR__.'/../config.php', __DIR__.'/../../config.php'] as $c) {
    if (file_exists($c)) { require_once $c; break; }
}

if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_PORT')) define('DB_PORT', 3307);          // XAMPP default
if (!defined('DB_USER')) define('DB_USER', 'root');
if (!defined('DB_PASS')) define('DB_PASS', '');
if (!defined('DB_NAME')) define('DB_NAME', 'unicef_news_db');

if (!defined('PYTHON_INDEXER')) {
    $found = '';
    foreach ([__DIR__, __DIR__.'/..', __DIR__.'/../..'] as $d) {
        $p = $d . '/indexation_engine.py';
        if (file_exists($p)) { $found = realpath($p); break; }
    }
    define('PYTHON_INDEXER', $found);
}
if (!defined('PYTHON_CMD')) define('PYTHON_CMD', '');

/* ── Route ───────────────────────────────────────────────── */
try {
    $action = $_GET['action'] ?? 'search';
    match ($action) {
        'search' => handleSearch(),
        'stats'  => handleStats(),
        'ping'   => handlePing(),
        default  => jsonOut(400, ['success' => false, 'error' => 'Unknown action']),
    };
} catch (Throwable $e) {
    jsonOut(500, ['success' => false, 'error' => $e->getMessage()]);
}

/* ════════════════════════════════════════════════════════════
   SEARCH
════════════════════════════════════════════════════════════ */
function handleSearch(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonOut(405, ['success' => false, 'error' => 'POST required']);
        return;
    }

    /* Accept form-data or JSON body */
    $query = trim($_POST['query'] ?? '');
    if ($query === '') {
        $raw   = (string) file_get_contents('php://input');
        $body  = json_decode($raw, true);
        $query = trim($body['query'] ?? '');
    }
    if ($query === '') {
        jsonOut(400, ['success' => false, 'error' => 'Empty query']);
        return;
    }

    /* ── 1. Connect ─────────────────────────────────────── */
    $db = dbConnect();
    if (!$db) {
        jsonOut(500, ['success' => false, 'error' => 'Cannot connect to database. Check DB_HOST/DB_PORT/DB_NAME in config.php.']);
        return;
    }

    /* ── 2. MySQL FULLTEXT search ─────────────────────────
     *    Searches both title and content.
     *    Falls back to LIKE if FULLTEXT index doesn't exist. */
    $results = mysqlFulltextSearch($db, $query);
    $engine  = 'mysql-fulltext';

    if (count($results) === 0) {
        $results = mysqlLikeSearch($db, $query);
        $engine  = 'mysql-like';
    }

    /* ── 3. Optional: run Python TF-IDF to update is_indexed
     *    Only when MySQL already found results (DB is alive).
     *    Do NOT block the response — run async via ignore_user_abort. */
    $indexedCount = 0;
    if (count($results) > 0) {
        $indexedCount = markIndexed($db, array_column($results, 'id'));
    }

    /* ── 4. Log the query ────────────────────────────────── */
    logQuery($db, $query, array_column($results, 'id'), $indexedCount);

    $db->close();

    /* ── 5. Optionally enhance with Python (background) ─── */
    triggerPythonAsync($query);

    /* ── 6. Return ───────────────────────────────────────── */
    jsonOut(200, [
        'success'       => true,
        'results'       => $results,
        'total_matches' => count($results),
        'indexed_count' => $indexedCount,
        'query'         => $query,
        'engine'        => $engine,
        'message'       => 'Found ' . count($results) . ' results',
    ]);
}

/* ════════════════════════════════════════════════════════════
   MYSQL SEARCH IMPLEMENTATIONS
════════════════════════════════════════════════════════════ */

function mysqlFulltextSearch(mysqli $db, string $query): array {
    /* Check the FULLTEXT index exists before using MATCH() */
    $check = $db->query(
        "SELECT INDEX_NAME FROM INFORMATION_SCHEMA.STATISTICS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME   = 'unicef_news'
           AND INDEX_TYPE   = 'FULLTEXT'
         LIMIT 1"
    );
    if (!$check || $check->num_rows === 0) {
        return [];   // No fulltext index — fall through to LIKE
    }

    $cols   = availableColumns($db);
    $select = buildSelect($cols);

    /* Natural language mode first; boolean mode for short queries */
    $stmt = $db->prepare(
        "SELECT $select,
                MATCH(title, content) AGAINST (? IN NATURAL LANGUAGE MODE) AS relevance
         FROM unicef_news
         WHERE MATCH(title, content) AGAINST (? IN NATURAL LANGUAGE MODE)
         ORDER BY relevance DESC
         LIMIT 20"
    );
    if (!$stmt) return [];

    $stmt->bind_param('ss', $query, $query);
    $stmt->execute();
    $res = $stmt->get_result();
    if (!$res) return [];

    $rows = [];
    while ($row = $res->fetch_assoc()) {
        unset($row['relevance']);
        $rows[] = $row;
    }
    $stmt->close();
    return $rows;
}

function mysqlLikeSearch(mysqli $db, string $query): array {
    /* Tokenise query and build a LIKE clause per word */
    $words = array_filter(array_unique(explode(' ', preg_replace('/\s+/', ' ', $query))));
    if (empty($words)) return [];

    $cols   = availableColumns($db);
    $select = buildSelect($cols);

    $wheres = [];
    $params = [];
    $types  = '';
    foreach (array_slice($words, 0, 6) as $w) {   // max 6 tokens
        $like    = '%' . $db->real_escape_string($w) . '%';
        $wheres[]= '(title LIKE ? OR content LIKE ?)';
        $params[] = $like;
        $params[] = $like;
        $types   .= 'ss';
    }

    $sql  = "SELECT $select FROM unicef_news WHERE " . implode(' OR ', $wheres) . " LIMIT 20";
    $stmt = $db->prepare($sql);
    if (!$stmt) return [];

    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
    if (!$res) return [];

    $rows = [];
    while ($row = $res->fetch_assoc()) $rows[] = $row;
    $stmt->close();
    return $rows;
}

/* ════════════════════════════════════════════════════════════
   HELPERS
════════════════════════════════════════════════════════════ */

function dbConnect(): ?mysqli {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, (int)DB_PORT);
    if ($db->connect_error) {
        error_log('[search-api] DB connect error: ' . $db->connect_error);
        return null;
    }
    $db->set_charset('utf8mb4');
    return $db;
}

/**
 * Detect which optional columns exist in unicef_news.
 * Cached per request in a static variable.
 */
function availableColumns(mysqli $db): array {
    static $cache = null;
    if ($cache !== null) return $cache;

    $always  = ['id', 'title', 'content', 'url', 'publish_date', 'is_indexed', 'created_at'];
    $optional = ['source', 'category', 'image', 'indexed_date'];

    foreach ($optional as $col) {
        $r = $db->query(
            "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'unicef_news'
               AND COLUMN_NAME = '$col'"
        );
        if ($r && $r->num_rows > 0) $always[] = $col;
    }

    return $cache = $always;
}

function buildSelect(array $cols): string {
    return implode(', ', array_map(fn($c) => "`$c`", $cols));
}

/**
 * Mark returned article IDs as indexed if not already.
 */
function markIndexed(mysqli $db, array $ids): int {
    if (empty($ids)) return 0;
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $stmt  = $db->prepare(
        "UPDATE unicef_news SET is_indexed = TRUE, indexed_date = NOW()
         WHERE id IN ($placeholders) AND is_indexed = FALSE"
    );
    if (!$stmt) return 0;
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $count = $stmt->affected_rows;
    $stmt->close();
    return (int)$count;
}

/**
 * Write to indexation_log. Column name auto-detected.
 */
function logQuery(mysqli $db, string $query, array $ids, int $count): void {
    // Detect whether column is searched_at or search_date
    $r = $db->query(
        "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'indexation_log'
           AND COLUMN_NAME = 'searched_at'"
    );
    $dateCol = ($r && $r->num_rows > 0) ? 'searched_at' : 'search_date';

    $matched = json_encode($ids);
    $stmt    = $db->prepare(
        "INSERT INTO indexation_log (query_text, matched_docs, indexed_count, $dateCol)
         VALUES (?, ?, ?, NOW())"
    );
    if (!$stmt) return;
    $stmt->bind_param('ssi', $query, $matched, $count);
    $stmt->execute();
    $stmt->close();
}

/**
 * Fire Python in the background (non-blocking) to update TF-IDF indexes.
 * Does NOT block the HTTP response. Failures are silent.
 */
function triggerPythonAsync(string $query): void {
    $script = PYTHON_INDEXER;
    if (!$script || !file_exists($script)) return;
    if (!function_exists('shell_exec') || !is_callable('shell_exec')) return;

    $cmd = PYTHON_CMD;
    if ($cmd === '') {
        $cmd = PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3';
    }

    $safe  = escapeshellarg($script);
    $qSafe = escapeshellarg($query);

    if (PHP_OS_FAMILY === 'Windows') {
        pclose(popen("start /B $cmd $safe $qSafe > NUL 2>&1", 'r'));
    } else {
        shell_exec("$cmd $safe $qSafe > /dev/null 2>&1 &");
    }
}

/* ════════════════════════════════════════════════════════════
   STATS
════════════════════════════════════════════════════════════ */
function handleStats(): void {
    $db = dbConnect();
    if (!$db) { jsonOut(500, ['success' => false, 'error' => 'DB unavailable']); return; }

    $total = $indexed = 0;
    $r = $db->query('SELECT COUNT(*) AS n FROM unicef_news');
    if ($r) $total   = (int)$r->fetch_assoc()['n'];
    $r = $db->query('SELECT COUNT(*) AS n FROM unicef_news WHERE is_indexed = TRUE');
    if ($r) $indexed = (int)$r->fetch_assoc()['n'];
    $db->close();

    jsonOut(200, [
        'success' => true,
        'stats'   => ['total' => $total, 'indexed' => $indexed, 'non_indexed' => $total - $indexed],
    ]);
}

/* ════════════════════════════════════════════════════════════
   PING — quick health check reachable from browser console:
   fetch('search-api.php?action=ping').then(r=>r.json()).then(console.log)
════════════════════════════════════════════════════════════ */
function handlePing(): void {
    $db = dbConnect();
    $ok = $db !== null;
    $count = 0;
    if ($ok) {
        $r = $db->query('SELECT COUNT(*) AS n FROM unicef_news');
        if ($r) $count = (int)$r->fetch_assoc()['n'];
        $db->close();
    }
    jsonOut(200, [
        'success'      => true,
        'db_connected' => $ok,
        'article_count'=> $count,
        'python_path'  => PYTHON_INDEXER ?: 'not found',
        'php_version'  => PHP_VERSION,
    ]);
}

/* ════════════════════════════════════════════════════════════
   OUTPUT
════════════════════════════════════════════════════════════ */
function jsonOut(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}