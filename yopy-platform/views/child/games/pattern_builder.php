<?php
session_start();
// Dev Bypass
$nickname = $_SESSION['nickname'] ?? 'Explorer';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>YOPY — Pattern Builder</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../../../public/css/game.css">
  <style>
    #gameStage {
      background: radial-gradient(circle at center, #1b2735 0%, #090a0f 100%);
      height: 60vh;
      border-radius: 24px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      border: 2px solid rgba(255, 255, 255, 0.1);
      position: relative;
    }
    .sequence-container { display: flex; gap: 20px; margin-bottom: 50px; min-height: 80px; }
    .choice-container { 
        display: flex; gap: 15px; 
        background: rgba(255, 255, 255, 0.1); 
        padding: 20px; border-radius: 50px; 
        min-height: 100px; min-width: 300px;
        justify-content: center;
    }
    
    .slot { width: 70px; height: 70px; border-radius: 50%; border: 2px dashed rgba(255, 255, 255, 0.3); display: flex; justify-content: center; align-items: center; }
    .orb { 
        width: 60px; height: 60px; border-radius: 50%; cursor: pointer; 
        transition: transform 0.2s; 
        /* Ensure they are visible even if GSAP fails */
        opacity: 1 !important; transform: scale(1) !important;
    }
    
    .color-joy { background: #ffd700; box-shadow: 0 0 20px #ffd700; }
    .color-sadness { background: #00d2ff; box-shadow: 0 0 20px #00d2ff; }
    .color-anger { background: #ff4b2b; box-shadow: 0 0 20px #ff4b2b; }
    .color-fear { background: #a4508b; box-shadow: 0 0 20px #a4508b; }
    
    .hidden-answer { background: rgba(255,255,255,0.1); border: 2px solid #fff; font-size: 2rem; color: #fff; }
  </style>
</head>
<body class="bg-dark text-white">

  <?php include '../../../views/layouts/topbar_child.php'; ?>

   <div class="container py-5 text-center">
    <h2>Pattern Builder</h2>
    <p>Memorize the pattern and rebuild it, <?php echo $nickname; ?>!</p>

  <div class="container py-5 text-center">
    <h2>Pattern Builder</h2>
    <div id="gameStage">
        <div class="sequence-container" id="sequenceDisplay"></div>
        <div class="choice-container" id="choicePalette"></div>
    </div>
    <div class="mt-4">
      <button id="nextBtn" class="btn btn-primary btn-lg">Generate New Pattern</button>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="../../../public/js/games/pattern_builder.js"></script>
</body>
</html>