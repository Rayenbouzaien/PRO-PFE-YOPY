
<?php
// views/child/games/memory_game/memory_game.php
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    header('Location: ../../../views/auth/login.php');
    exit;
}

$nickname  = htmlspecialchars($_SESSION['username'] ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include 'partials/header.php'; ?>
</head>
<body class="scanlines">

<!-- BACKGROUND LAYERS -->
<div class="bg-layer bg-grid"></div>
<div class="bg-layer bg-radial"></div>
<canvas id="bg-canvas"></canvas>

<!-- CORNER DECORATIONS -->
<?php include 'partials/corner-decorations.php'; ?>   <!-- optional small file or keep inline -->

<!-- COMBO FLASH -->
<div id="combo-flash">MATCH!</div>

<?php include 'partials/topbar.php'; ?>
<?php include 'partials/difficulty-screen.php'; ?>
<?php include 'partials/game-screen.php'; ?>
<?php include 'partials/result-overlay.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/CustomEase.min.js"></script>

<!-- PHP → JS bridge -->
<script>
    window.BUDDY_ID = '<?= $buddyId ?>';
    window.NICKNAME = '<?= $nickname ?>';
</script>

<!-- Modular JS -->

<script src="memory_game.js"></script>

</body>
</html>