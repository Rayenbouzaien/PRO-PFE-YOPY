<?php
/**
 * NewsModel — Database access layer for Sentiment Hub
 * All DB operations for search, indexation, and news display.
 */

class NewsModel {
    private $conn;

    public function __construct() {
        try {
            // Constants defined in config.php (DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT)
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }

            $this->conn->set_charset("utf8mb4");

        } catch (Exception $e) {
            throw new Exception("Database Error: " . $e->getMessage());
        }
    }

    /**
     * Get all news ordered by most recent.
     * Only selects columns that are guaranteed to exist.
     * Optional columns (image, source, category) are fetched
     * only if present — the INFORMATION_SCHEMA guard runs once
     * per request and is cached in a static.
     */
    public function getAllNews() {
        try {
            $extra = $this->_extraColumns();
            $sql = "SELECT id, title, content, url, publish_date, is_indexed, created_at"
                 . ($extra ? ", $extra" : "")
                 . " FROM unicef_news ORDER BY created_at DESC";

            $result = $this->conn->query($sql);

            if (!$result) {
                throw new Exception("Query failed: " . $this->conn->error);
            }

            $news = [];
            while ($row = $result->fetch_assoc()) {
                $news[] = $row;
            }
            return $news;

        } catch (Exception $e) {
            error_log("getAllNews error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get only indexed news.
     */
    public function getIndexedNews() {
        try {
            $extra = $this->_extraColumns();
            $sql = "SELECT id, title, content, url, publish_date, is_indexed, indexed_date"
                 . ($extra ? ", $extra" : "")
                 . " FROM unicef_news WHERE is_indexed = TRUE ORDER BY indexed_date DESC";

            $result = $this->conn->query($sql);
            return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

        } catch (Exception $e) {
            error_log("getIndexedNews error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get recent search history.
     * Column is 'searched_at' (matching indexation_engine.py).
     * Falls back to 'search_date' for older installs.
     */
    public function getSearchHistory() {
        try {
            // Detect the actual column name in indexation_log
            $dateCol = 'searched_at';
            $check = $this->conn->query(
                "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'indexation_log'
                   AND COLUMN_NAME = 'searched_at'"
            );
            if (!$check || $check->num_rows === 0) {
                $dateCol = 'search_date'; // legacy fallback
            }

            $result = $this->conn->query(
                "SELECT query_text, matched_docs, indexed_count, $dateCol AS searched_at
                 FROM indexation_log
                 ORDER BY $dateCol DESC
                 LIMIT 50"
            );
            return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

        } catch (Exception $e) {
            error_log("getSearchHistory error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get article counts.
     */
    public function getStats() {
        try {
            $result = ['total' => 0, 'indexed' => 0, 'non_indexed' => 0];

            $res = $this->conn->query("SELECT COUNT(*) AS count FROM unicef_news");
            if ($res) { $result['total'] = (int)$res->fetch_assoc()['count']; }

            $res = $this->conn->query("SELECT COUNT(*) AS count FROM unicef_news WHERE is_indexed = TRUE");
            if ($res) { $result['indexed'] = (int)$res->fetch_assoc()['count']; }

            $result['non_indexed'] = $result['total'] - $result['indexed'];
            return $result;

        } catch (Exception $e) {
            error_log("getStats error: " . $e->getMessage());
            return ['total' => 0, 'indexed' => 0, 'non_indexed' => 0];
        }
    }

    public function testConnection() {
        return $this->conn && $this->conn->ping();
    }

    public function closeConnection() {
        if ($this->conn) { $this->conn->close(); }
    }

    public function __destruct() { $this->closeConnection(); }

    /* ── Private helpers ─────────────────────────────────── */

    /**
     * Returns a comma-separated list of optional columns that
     * actually exist in unicef_news. Cached for this request.
     */
    private function _extraColumns() {
        static $cached = null;
        if ($cached !== null) return $cached;

        $want = ['source', 'category', 'image'];
        $present = [];
        foreach ($want as $col) {
            $r = $this->conn->query(
                "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'unicef_news'
                   AND COLUMN_NAME = '$col'"
            );
            if ($r && $r->num_rows > 0) {
                $present[] = $col;
            }
        }
        $cached = implode(', ', $present);
        return $cached;
    }
}
?>