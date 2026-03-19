<?php
session_start();

$nickname = $_SESSION['nickname'] ?? 'Guest Explorer';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>YOPY — Memory Matrix</title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../../public/css/game.css">

  <style>
    #gameStage {
      background: radial-gradient(circle, #1a1a2e 0%, #16213e 100%);
      height: 60vh;
      border-radius: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    .grid {
      display: grid;
      gap: 10px;
    }

    .orb {
      width: 60px;
      height: 60px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      cursor: pointer;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* MESSAGE */
    .message {
      font-weight: 600;
      min-height: 24px;
    }
    .message.success { color: #00ff88; }
    .message.error   { color: #ff4d4d; }
    .message.info    { color: #4da6ff; }

    /* TIMER */
    .timer {
      font-size: 20px;
      font-weight: bold;
      color: #ffd700;
    }
    .timer.low {
      color: #ff4444;
      animation: pulse 0.5s infinite;
    }

    @keyframes pulse {
      0% { opacity: 1; }
      50% { opacity: 0.5; }
      100% { opacity: 1; }
    }
  </style>
</head>

<body class="bg-dark text-white">

<?php include '../../../views/layouts/topbar_child.php'; ?>

<div class="container py-5 text-center">
  <h2>Memory Matrix</h2>
  <p>Watch the pattern and repeat it, <?php echo $nickname; ?>!</p>

  <div id="gameStage">
    <div id="matrixGrid" class="grid"></div>
  </div>

  <div id="gameHUD" class="mt-4">

    <div id="gameMessage" class="message mb-2"></div>
    <div id="timerDisplay" class="timer mb-2"></div>

    <h3>Score: <span id="scoreDisplay">0</span></h3>

    <button id="startBtn" class="btn btn-primary btn-lg mt-3">
      Start Level
    </button>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="../../../public/js/games/memory_matrix.js"></script>

</body>
</html>