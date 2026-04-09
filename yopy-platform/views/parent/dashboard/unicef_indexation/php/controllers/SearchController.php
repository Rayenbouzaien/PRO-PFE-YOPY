<?php
require_once __DIR__ . '/../models/NewsModel.php';

class SearchController {
    private $model;
    
    public function __construct() {
        $this->model = new NewsModel();
    }
    
    public function handleRequest() {
        // Check if this is an AJAX request
        if ($this->isAjaxRequest()) {
            $this->handleAjax();
            return;
        }
        
        $action = isset($_GET['action']) ? $_GET['action'] : 'search';
        
        switch($action) {
            case 'search':
                $this->search();
                break;
            case 'extract':
                $this->extractNews();
                break;
            case 'history':
                $this->showHistory();
                break;
            case 'stats':
                $this->showStats();
                break;
            default:
                $this->showSearchForm();
        }
    }
    
    private function isAjaxRequest() {
        return (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
                $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');
    }
    
    private function handleAjax() {
        header('Content-Type: application/json');
        
        $action = isset($_GET['action']) ? $_GET['action'] : null;
        
        switch($action) {
            case 'search':
                $this->ajaxSearch();
                break;
            case 'extract':
                $this->ajaxExtract();
                break;
            case 'stats':
                $this->ajaxStats();
                break;
            default:
                echo json_encode(['error' => 'Invalid action']);
        }
    }
    
    private function ajaxSearch() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
            $query = trim($_POST['query']);
            
            if (empty($query)) {
                echo json_encode(['success' => false, 'error' => 'Empty query']);
                return;
            }
            
            try {
                // Call Python indexation engine
                $pythonScript = PYTHON_INDEXER;
                // Use python.exe explicitly for Windows compatibility
                $pythonCmd = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'python.exe' : 'python';
                $command = $pythonCmd . " " . escapeshellarg($pythonScript) . " " . escapeshellarg($query);
                
                // Only capture stdout, redirect stderr to null
                $output = shell_exec($command . " 2>nul");
                
                if (!$output) {
                    echo json_encode([
                        'success' => false,
                        'error' => 'No output from search engine',
                        'query' => $query
                    ]);
                    return;
                }
                
                // Extract JSON from output (handles case where there's extra text)
                $json = $this->extractJSON($output);
                
                if (!$json) {
                    echo json_encode([
                        'success' => false,
                        'error' => 'Invalid response format from search engine',
                        'query' => $query
                    ]);
                    return;
                }
                
                // Parse JSON output from Python
                $result = json_decode($json, true);
                
                if (json_last_error() !== JSON_ERROR_NONE) {
                    echo json_encode([
                        'success' => false,
                        'error' => 'JSON decode error: ' . json_last_error_msg(),
                        'query' => $query
                    ]);
                    return;
                }
                
                if ($result && isset($result['results'])) {
                    echo json_encode([
                        'success' => true,
                        'results' => $result['results'],
                        'indexed_count' => $result['indexed_count'] ?? 0,
                        'query' => $query,
                        'total_matches' => $result['total_matches'] ?? 0,
                        'message' => "Found " . ($result['total_matches'] ?? 0) . " relevant documents"
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'error' => 'No results found for your query',
                        'query' => $query,
                        'results' => []
                    ]);
                }
            } catch (Exception $e) {
                echo json_encode([
                    'success' => false,
                    'error' => 'Search error: ' . $e->getMessage(),
                    'query' => $query
                ]);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid request']);
        }
    }
    
    /**
     * Extract JSON from mixed output
     * Handles cases where there's non-JSON text before or after the JSON
     */
    private function extractJSON($output) {
        $output = trim($output);
        
        // Find the first { and last }
        $start = strpos($output, '{');
        $end = strrpos($output, '}');
        
        if ($start !== false && $end !== false && $start < $end) {
            return substr($output, $start, $end - $start + 1);
        }
        
        return null;
    }
    
    private function ajaxExtract() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $numPosts = isset($_POST['num_posts']) ? intval($_POST['num_posts']) : 20;
            $output = $this->model->extractAndStoreNews($numPosts);
            
            echo json_encode([
                'success' => true,
                'message' => 'News extraction completed',
                'output' => $output
            ]);
        } else {
            echo json_encode(['error' => 'Invalid request']);
        }
    }
    
    private function ajaxStats() {
        $stats = $this->model->getStats();
        echo json_encode([
            'success' => true,
            'stats' => $stats
        ]);
    }
    
    private function search() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
            $query = trim($_POST['query']);
            
            if (empty($query)) {
                $this->showSearchForm();
                return;
            }
            
            try {
                // Call Python indexation engine
                $pythonScript = PYTHON_INDEXER;
                // Use python.exe explicitly for Windows compatibility
                $pythonCmd = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'python.exe' : 'python';
                $command = $pythonCmd . " " . escapeshellarg($pythonScript) . " " . escapeshellarg($query);
                
                // Only capture stdout, redirect stderr to null
                $output = shell_exec($command . " 2>nul");
                
                if (!$output) {
                    $data = [
                        'results' => [],
                        'error' => 'No output from search engine',
                        'query' => $query
                    ];
                    $this->renderView('search_results', $data);
                    return;
                }
                
                // Extract JSON from output
                $json = $this->extractJSON($output);
                
                if (!$json) {
                    $data = [
                        'results' => [],
                        'error' => 'Invalid response format from search engine',
                        'query' => $query
                    ];
                    $this->renderView('search_results', $data);
                    return;
                }
                
                // Parse JSON output from Python
                $result = json_decode($json, true);
                
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $data = [
                        'results' => [],
                        'error' => 'JSON parsing error: ' . json_last_error_msg(),
                        'query' => $query
                    ];
                    $this->renderView('search_results', $data);
                    return;
                }
                
                if ($result && isset($result['results'])) {
                    $data = [
                        'results' => $result['results'],
                        'indexed_count' => $result['indexed_count'] ?? 0,
                        'query' => $query,
                        'total_matches' => $result['total_matches'] ?? 0,
                        'message' => "Found {$result['total_matches']} relevant documents. Indexed {$result['indexed_count']} new documents."
                    ];
                } else {
                    $data = [
                        'results' => [],
                        'error' => 'No results found for your query',
                        'query' => $query
                    ];
                }
                
                $this->renderView('search_results', $data);
            } catch (Exception $e) {
                $data = [
                    'results' => [],
                    'error' => 'Search error: ' . $e->getMessage(),
                    'query' => $query
                ];
                $this->renderView('search_results', $data);
            }
        } else {
            $this->showSearchForm();
        }
    }
    
    private function extractNews() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['extract'])) {
            $numPosts = isset($_POST['num_posts']) ? intval($_POST['num_posts']) : 20;
            $output = $this->model->extractAndStoreNews($numPosts);
            $data = [
                'message' => "News extraction completed!",
                'output' => nl2br(htmlspecialchars($output))
            ];
            $this->renderView('extraction_result', $data);
        } else {
            $this->showExtractionForm();
        }
    }
    
    private function showHistory() {
        $history = $this->model->getSearchHistory();
        $data = ['history' => $history];
        $this->renderView('search_history', $data);
    }
    
    private function showStats() {
        $stats = $this->model->getStats();
        $this->renderView('stats', $stats);
    }
    
    private function showSearchForm() {
        $stats = $this->model->getStats();
        $this->renderView('search_form', $stats);
    }
    
    private function showExtractionForm() {
        $this->renderView('extract_form', []);
    }
    
    private function renderView($view, $data) {
        extract($data);
        include __DIR__ . "/../views/{$view}.php";
    }
}

// Handle the request
$controller = new SearchController();
$controller->handleRequest();
?>