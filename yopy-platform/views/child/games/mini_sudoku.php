<?php
session_start();
$nickname = $_SESSION['nickname'] ?? 'Explorer';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>YOPY — Mini Sudoku</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../../public/css/game.css">
  <style>
    #gameStage {
      background: radial-gradient(circle at center, #1b2735 0%, #090a0f 100%);
      height: 65vh;
      border-radius: 24px;
      display: flex;
      justify-content: center;
      align-items: center;
      border: 2px solid rgba(255, 255, 255, 0.1);
    }
    .sudoku-grid {
      display: grid;
      grid-template-columns: repeat(4, 70px);
      grid-template-rows: repeat(4, 70px);
      gap: 5px;
      background: rgba(255, 255, 255, 0.1);
      padding: 10px;
      border-radius: 15px;
    }
    .cell {
      width: 70px;
      height: 70px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 1.5rem;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.2s;
    }
    .cell:hover { background: rgba(255, 255, 255, 0.15); }
    .cell.fixed { color: #00d2ff; cursor: default; background: rgba(0, 210, 255, 0.1); }
    .cell.selected { border: 2px solid #ffd700; box-shadow: 0 0 15px #ffd700; }
    
    .num-pad {
      display: flex;
      gap: 10px;
      margin-top: 20px;
      justify-content: center;
    }
    .num-btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      border: 1px solid #ffd700;
      background: transparent;
      color: #ffd700;
      font-weight: bold;
      transition: 0.3s;
    }
    .num-btn:hover { background: #ffd700; color: #000; }
  </style>
</head>
<body class="bg-dark text-white">

  <?php include '../../../views/layouts/topbar_child.php'; ?>

  <div class="container py-5 text-center">
    <h2>Mini Sudoku</h2>
    <p>Fill the grid so every row, column, and 2x2 square has numbers 1-4!</p>

    <div id="gameStage">
        <div id="sudokuGrid" class="sudoku-grid"></div>
    </div>

    <div class="num-pad" id="numPad">
        <button class="num-btn" data-val="1">1</button>
        <button class="num-btn" data-val="2">2</button>
        <button class="num-btn" data-val="3">3</button>
        <button class="num-btn" data-val="4">4</button>
        <button class="num-btn" data-val="0">X</button>
    </div>

    <div class="mt-4">
      <button id="checkBtn" class="btn btn-primary btn-lg">Verify Solution</button>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="../../../public/js/games/mini_sudoku.js"></script>
</body>
</html>