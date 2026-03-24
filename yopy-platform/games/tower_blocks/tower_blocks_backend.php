<?php 
// games/{game_id}/{game_id}_backend.php 
// Handles: session/start | session/score | session/behavior 
session_start(); 
header('Content-Type: application/json'); require_once '../../config/database.php'; 
require_once '../../services/GameService.php'; 
require_once '../../services/ScoreService.php'; 
 
$action = $_GET['action'] ?? ''; 
$pdo    = Database::connect(); 
 
match($action) { 
  'start' => handleStart($pdo), 
  'score' => handleScore($pdo), 
  default => http_response_code(404) 
}; 
 
// ── START : crée une game_session en BD ────────────────────────────── 
function handleStart(PDO $pdo): void { 
  $childId  = (int)($_SESSION['child_id'] ?? 0); 
  $gameId   = GameService::getIdBySlug($pdo, '{game_id}'); 
  $difficulty = $_POST['difficulty'] ?? 'easy'; 
 
  // Validation (BR-08 : difficulté figée en cours de jeu) 
  $sessionId = GameService::createSession($pdo, $childId, $gameId, $difficulty); 
  $_SESSION['current_game_session'] = $sessionId; 
  echo json_encode(['status'=>'success','session_id'=>$sessionId]); 
} 
 
// ── SCORE : valide et persiste le score ────────────────────────────── 
function handleScore(PDO $pdo): void { 
  $data       = json_decode(file_get_contents('php://input'), true); 
  $sessionId  = (int)($data['session_id'] ?? 0); 
  $points     = (int)($data['points'] ?? 0); 
  $duration   = (int)($data['completion_time'] ?? 0); 
 
  // BR-06 : rejet si hors plage 
  if ($points < 0 || $points > 10000) { 
    http_response_code(422); 
    echo json_encode(['status'=>'error','message'=>'Score out of range']); 
    return; 
  } 
  // BR-05 : unique par session 
  ScoreService::save($pdo, $sessionId, $points, $duration); 
  echo json_encode(['status'=>'success']); 
}