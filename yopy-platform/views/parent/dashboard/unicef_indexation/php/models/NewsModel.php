<?php
require_once __DIR__ . '/../../config/config.php';

class NewsModel {
    private $conn;
    private $error_log;
    
    public function __construct() {
        // Enable error reporting
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        
        try {
            // Attempt connection with port from config
            $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
            
            // Check connection
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            // Set charset
            $this->conn->set_charset("utf8");
            
            // Test if database exists and has tables
            $result = $this->conn->query("SHOW TABLES LIKE 'unicef_news'");
            if ($result->num_rows == 0) {
                throw new Exception("Table 'unicef_news' doesn't exist. Please run the SQL schema first.");
            }
            
        } catch (Exception $e) {
            die("Database Error: " . $e->getMessage() . 
                "<br><br>Please ensure:<br>
                1. MySQL is running in XAMPP<br>
                2. Database 'unicef_news_db' exists<br>
                3. Tables are created using schema.sql<br>
                4. Username/password are correct in config.php");
        }
    }
    
    public function extractAndStoreNews($numPosts = 20) {
        // Check if Python script exists
        if (!file_exists(PYTHON_EXTRACTOR)) {
            return "Error: Python extractor script not found at " . PYTHON_EXTRACTOR;
        }
        
        // Execute Python script
        // Use python.exe explicitly for Windows compatibility
        $pythonCmd = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'python.exe' : 'python';
        $command = $pythonCmd . " " . escapeshellarg(PYTHON_EXTRACTOR) . " " . escapeshellarg($numPosts);
        $output = shell_exec($command . " 2>&1");
        
        if ($output === null) {
            return "Error: Failed to execute Python script. Make sure Python is installed and in PATH.";
        }
        
        return $output;
    }
    
    public function getIndexedNews() {
        $sql = "SELECT * FROM unicef_news WHERE is_indexed = TRUE ORDER BY indexed_date DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    public function getNonIndexedNews() {
        $sql = "SELECT * FROM unicef_news WHERE is_indexed = FALSE ORDER BY created_at DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    public function getAllNews() {
        $sql = "SELECT * FROM unicef_news ORDER BY created_at DESC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    public function getSearchHistory() {
        $sql = "SELECT * FROM indexation_log ORDER BY search_date DESC LIMIT 50";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
    
    public function getStats() {
        return [
            'total' => count($this->getAllNews()),
            'indexed' => count($this->getIndexedNews()),
            'non_indexed' => count($this->getNonIndexedNews())
        ];
    }
    
    public function testConnection() {
        return $this->conn->ping();
    }
    
    public function __destruct() {
        if ($this->conn && $this->conn->ping()) {
            $this->conn->close();
        }
    }
}
?>