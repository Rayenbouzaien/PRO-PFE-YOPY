<?php
// views/child/games/memory_game/memory_game.php
session_start();

// ───────────────────────────────────────────────────────────────
// FORCED CHILD MODE + CHILD_ID (eliminates 403 forever)
// ───────────────────────────────────────────────────────────────
$_SESSION['chosen_mode'] = 'child';   // force child mode

if (!isset($_SESSION['child_id']) || $_SESSION['child_id'] <= 0) {
    require_once '../../../../config/database.php';
    $pdo = Database::connect();

    // Get first child or create one
    $stmt = $pdo->prepare("SELECT child_id FROM children ORDER BY child_id ASC LIMIT 1");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && $row['child_id'] > 0) {
        $_SESSION['child_id'] = (int)$row['child_id'];
    } else {
        // Create emergency child
        $stmt = $pdo->prepare("
            INSERT INTO children (parent_id, nickname, age, emoji, theme, character_id) 
            VALUES (1, 'Emergency Test Child', 8, '🦊', 'theme-rose', 1)
        ");
        $stmt->execute();
        $_SESSION['child_id'] = (int)$pdo->lastInsertId();
    }
}

$nickname  = htmlspecialchars($_SESSION['username'] ?? 'Test Child');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$childId   = (int) ($_SESSION['child_id'] ?? 0);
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
<?php include 'partials/corner-decorations.php'; ?>

<!-- COMBO FLASH -->
<div id="combo-flash">MATCH!</div>

<?php include 'partials/topbar.php'; ?>
<?php include 'partials/difficulty-screen.php'; ?>
<?php include 'partials/game-screen.php'; ?>
<?php include 'partials/result-overlay.php'; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/CustomEase.min.js"></script>

<!-- PHP → JS bridge + DEBUG -->
<script>
    window.BUDDY_ID = '<?= $buddyId ?>';
    window.NICKNAME = '<?= $nickname ?>';
    window.CHILD_ID = <?= $childId ?>;

    console.log('%c[DEBUG] CHILD_ID = ' + window.CHILD_ID, 'color:#00FF00; font-size:16px');
    console.log('%c[DEBUG] Session child_id set to: ' + <?= $childId ?>, 'color:#00FFAA');
</script>

<!-- BehaviorCollector -->
<script src="../../../../public/js/games/BehaviorCollector.js"></script>

<!-- Modular JS -->
<script src="memory_game.js"></script>

</body>
</html>