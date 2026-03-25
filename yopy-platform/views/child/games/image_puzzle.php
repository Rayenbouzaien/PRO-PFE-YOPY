<?php
// views/child/games/image_puzzle.php
// YOPY Image Puzzle — Sprint 7 | Category: Puzzle
// SRS: REQ-13, REQ-14, REQ-17, REQ-18 | BR-05, BR-06, BR-07, BR-08
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../auth/login.php'); exit;
}
$nickname  = htmlspecialchars($_SESSION['username'] ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOPY — Image Puzzle</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* (le CSS reste inchangé) */
        :root {
            --rose:   #FFB0D0;
            --rose-d: #e8789e;
            --yellow: #FFD700;
            --sky:    #4AACFF;
            --mint:   #4ECDC4;
            --violet: #9D3FFF;
            --bg:     #fff5f8;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { width: 100%; height: 100%; overflow: hidden; font-family: 'Nunito', sans-serif; background: var(--bg); }

        /* ── Topbar ── */
        .topbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 200;
            height: 54px; display: flex; align-items: center;
            justify-content: space-between; padding: 0 22px;
            background: white; box-shadow: 0 2px 12px rgba(255,176,208,.3);
        }
        .tb-logo {
            font-family: 'Fredoka One', cursive; font-size: 26px;
            background: linear-gradient(135deg, var(--violet), #F000F5);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .tb-score {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            color: var(--violet); display: flex; align-items: center; gap: 6px;
        }
        .tb-score span { font-family: 'Nunito', sans-serif; font-size: 13px; color: #aaa; }
        .tb-buddy {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: #888;
        }
        .buddy-av {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--rose); display: flex; align-items: center;
            justify-content: center; font-size: 20px;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-5px)} }

        /* ── Canvas particles ── */
        #particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

        /* ── Difficulty screen ── */
        #screen-diff {
            position: fixed; top: 54px; inset-inline: 0; bottom: 0;
            z-index: 10; display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 28px; padding: 20px;
        }
        #screen-diff h1 {
            font-family: 'Fredoka One', cursive; font-size: 40px;
            color: var(--rose-d); text-align: center;
        }
        #screen-diff p { font-size: 15px; color: #999; text-align: center; }
        .diff-cards { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: white; border-radius: 20px; padding: 28px 24px;
            text-align: center; cursor: pointer;
            box-shadow: 0 6px 22px rgba(255,176,208,.25);
            border: 3px solid transparent; transition: all .25s; min-width: 150px;
        }
        .diff-card:hover { transform: translateY(-6px); border-color: var(--rose); }
        .diff-icon  { font-size: 36px; margin-bottom: 10px; }
        .diff-name  { font-family: 'Fredoka One', cursive; font-size: 22px; color: var(--rose-d); margin-bottom: 6px; }
        .diff-info  { font-size: 12px; color: #bbb; line-height: 1.6; }
        .diff-grid  { margin-top: 8px; padding: 4px 12px; background: var(--rose);
                      border-radius: 999px; font-size: 11px; font-weight: 700; color: white; display: inline-block; }

        /* ── Game screen ── */
        #screen-game {
            position: fixed; top: 54px; inset-inline: 0; bottom: 0;
            z-index: 10; display: none; flex-direction: column;
            align-items: center; justify-content: center; gap: 14px; padding: 16px;
        }
        .hud {
            display: flex; gap: 16px; flex-wrap: wrap; justify-content: center; flex-shrink: 0;
        }
        .hud-pill {
            background: white; border-radius: 999px; padding: 7px 18px;
            box-shadow: 0 3px 12px rgba(255,176,208,.2);
            font-family: 'Fredoka One', cursive; font-size: 17px; color: var(--violet);
            display: flex; align-items: center; gap: 5px;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 12px; color: #bbb; }

        /* ── Puzzle container ── */
        #puzzle-wrap {
            position: relative; flex-shrink: 0;
            border-radius: 16px; overflow: hidden;
            box-shadow: 0 10px 40px rgba(255,176,208,.4);
        }
        #fifteen { display: block; }
        .slot {
            border-radius: 10px !important;
            border: 2px solid rgba(255,176,208,.4) !important;
            cursor: pointer !important;
            transition-property: left, top !important;
        }
        .slot:hover { filter: brightness(1.08); }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0; z-index: 300;
            background: rgba(255,240,246,.92); backdrop-filter: blur(10px);
            flex-direction: column; align-items: center; justify-content: center;
            gap: 18px; text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .res-emoji { font-size: 70px; animation: pop .5s cubic-bezier(.34,1.56,.64,1); }
        .res-title { font-family: 'Fredoka One', cursive; font-size: 48px; color: var(--rose-d); }
        .res-score { font-family: 'Fredoka One', cursive; font-size: 34px; color: var(--violet); }
        .res-detail { font-size: 15px; color: #999; }
        .res-btns { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; margin-top: 6px; }
        .btn-play {
            font-family: 'Fredoka One', cursive; font-size: 20px; border: none;
            border-radius: 999px; padding: 13px 38px; cursor: pointer;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; box-shadow: 0 6px 18px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-play:hover { transform: translateY(-3px); }
        .btn-menu {
            font-family: 'Fredoka One', cursive; font-size: 20px; border: 2px solid var(--violet);
            border-radius: 999px; padding: 13px 38px; cursor: pointer;
            background: white; color: var(--violet); transition: all .2s;
        }
        .btn-menu:hover { background: #fdf5ff; transform: translateY(-3px); }

        /* ── Saving badge ── */
        .saving { display: none; position: fixed; bottom: 16px; right: 16px; z-index: 400;
                  background: white; border-radius: 12px; padding: 8px 16px;
                  box-shadow: 0 4px 16px rgba(0,0,0,.08); font-size: 13px; color: #888; }
        .saving.show { display: block; }

        @keyframes pop { 0%{transform:scale(.4)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }

        @media (prefers-reduced-motion: reduce) {
            .buddy-av { animation: none; }
            .slot { transition: none !important; }
        }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<!-- Topbar -->
<div class="topbar">
    <div class="tb-logo">YOPY</div>
    <div class="tb-score"><span>Score</span><span id="tb-score">0</span></div>
    <div class="tb-buddy">
        <span><?= $nickname ?></span>
        <div class="buddy-av" id="buddy-av">😊</div>
    </div>
</div>

<!-- Difficulty selector -->
<div id="screen-diff">
    <h1>Tile Puzzle</h1>
    <p>Réassemble l'image — choisis ta difficulté !</p>
    <div class="diff-cards">
        <div class="diff-card" onclick="startGame('easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Facile</div>
            <div class="diff-info">Grille 3 × 4<br>12 pièces</div>
            <div class="diff-grid">100 mouvements mélange</div>
        </div>
        <div class="diff-card" onclick="startGame('medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Moyen</div>
            <div class="diff-info">Grille 4 × 5<br>20 pièces</div>
            <div class="diff-grid">250 mouvements mélange</div>
        </div>
        <div class="diff-card" onclick="startGame('hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Difficile</div>
            <div class="diff-info">Grille 5 × 6<br>30 pièces</div>
            <div class="diff-grid">500 mouvements mélange</div>
        </div>
    </div>
</div>

<!-- Game screen -->
<div id="screen-game">
    <div class="hud">
        <div class="hud-pill"><span>Mouvements</span><span id="hud-moves">0</span></div>
        <div class="hud-pill"><span>Score</span><span id="hud-score">1000</span></div>
        <div class="hud-pill"><span>Temps</span><span id="hud-time">00:00</span></div>
    </div>
    <div id="puzzle-wrap">
        <div id="fifteen"></div>
    </div>
</div>

<!-- Result overlay -->
<div id="result-overlay">
    <div class="res-emoji">🎉</div>
    <div class="res-title">Bravo !</div>
    <div class="res-score" id="res-score">Score : 0</div>
    <div class="res-detail" id="res-detail"></div>
    <div class="res-btns">
        <button class="btn-play" onclick="resetToMenu()">Rejouer</button>
        <button class="btn-menu" onclick="goMenu()">Menu</button>
    </div>
</div>

<div class="saving" id="saving">⏳ Enregistrement…</div>

<!-- ========== CORRECTION : setup est défini AVANT le chargement de fifteen_puzzle.js ========== -->
<script>
    <!-- Initialisation précoce avec une configuration par défaut valide -->


    window.setup = {
        puzzle_fifteen: {
            diff: 100,
            size: [360, 480],
            grid: [3, 4],
            fill: false,
            number: false,
            art: { url: '../../../public/images/GAMES/image_puzzle/art1.png', ratio: false },
            keyBoard: true,
            gamePad: false,
            time: 0.12,
            style: 'border-radius:10px;cursor:pointer;background-color:rgba(255,176,208,0.15);display:grid;align-items:center;justify-items:center;font-family:Fredoka One,cursive;color:#fff;font-size:22px;'
        }
    };
</script>
<script src="../../../public/js/games/fifteen_puzzle.js"></script>
<script src="../../../public/js/games/BehaviorCollector.js"></script>


<script>
// ── Session constants ──────────────────────────────────────────────
const GAME_ID    = 'image_puzzle';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

// ── Buddy emoji ────────────────────────────────────────────────────
const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-av').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── Image pool — add more images here, engine picks one randomly ──
const IMAGE_POOL = [
    '../../../public/images/GAMES/image_puzzle/art1.png',
    '../../../public/images/GAMES/image_puzzle/art2.jpg',
    '../../../public/images/GAMES/image_puzzle/art3.jpg',
];

// ── Difficulty config ──────────────────────────────────────────────
const DIFF_CONFIG = {
    easy:   { grid: [3, 4], diff: 100, size: [360, 480], time: 0.12, label: 'Facile'    },
    medium: { grid: [4, 5], diff: 250, size: [400, 500], time: 0.10, label: 'Moyen'     },
    hard:   { grid: [5, 6], diff: 500, size: [400, 480], time: 0.08, label: 'Difficile' },
};

// ── State machine (REQ-14, BR-07) ─────────────────────────────────
const STATE = { INIT:'INITIALISÉ', STARTED:'DÉMARRÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Game vars ──────────────────────────────────────────────────────
let difficulty   = 'easy';
let moveCount    = 0;
let elapsed      = 0;
let timerInterval = null;
let collector    = null;

// ─────────────────────────────────────────────────────────────────
// Start game
// ─────────────────────────────────────────────────────────────────
async function startGame(diff) {
    difficulty = diff;
    gameState  = STATE.STARTED;

    // Init BehaviorCollector
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    // Register session with backend
    try {
        await fetch(`../../../games/image_puzzle/image_puzzle_backend.php?action=start`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
    } catch (e) { /* offline dev */ }

    // Switch screens
    document.getElementById('screen-diff').style.display = 'none';
    document.getElementById('screen-game').style.display = 'flex';

    buildPuzzle(diff);
}

// ─────────────────────────────────────────────────────────────────
// Build puzzle — configure engine from difficulty
// ─────────────────────────────────────────────────────────────────
function buildPuzzle(diff) {
    const cfg = DIFF_CONFIG[diff];

    // Pick a random image from pool
    const img = IMAGE_POOL[Math.floor(Math.random() * IMAGE_POOL.length)];

    // Configure the engine (setup.puzzle_fifteen est utilisé par fifteen_puzzle.js)
    window.setup.puzzle_fifteen = {
        diff:   cfg.diff,
        size:   [...cfg.size],
        grid:   [...cfg.grid],
        fill:   false,
        number: false,
        art: { url: img, ratio: false },
        keyBoard: true,
        gamePad:  false,
        time:     cfg.time,
        style:    'border-radius:10px;cursor:pointer;'
                + 'background-color:rgba(255,176,208,0.15);'
                + 'display:grid;align-items:center;justify-items:center;'
                + 'font-family:Fredoka One,cursive;color:#fff;font-size:22px;',
    };

    // Nettoyer le conteneur
    const container = document.getElementById('fifteen');
    container.innerHTML = '';

    // Redimensionner l'enveloppe
    const wrap = document.getElementById('puzzle-wrap');
    wrap.style.width  = cfg.size[0] + 'px';
    wrap.style.height = cfg.size[1] + 'px';

    // Réinitialiser les variables globales utilisées par fifteen_puzzle.js
    window.p        = window.setup.puzzle_fifteen;
    window.freeslot = [];
    window.size     = [];
    window.m        = [];
    window.f        = container;
    window.o        = undefined;

    // Appeler la fonction de création du puzzle (définie dans fifteen_puzzle.js)
    ceation_slots();

    // Remplacer la détection de victoire par notre propre version
    patchWinDetection();

    // Démarrer le suivi
    moveCount      = 0;
    elapsed        = 0;
    gameState      = STATE.PLAYING;
    updateHUD();
    startTimer();
}

// ─────────────────────────────────────────────────────────────────
// Patch win detection (remplace l'alert('win') du script original)
// ─────────────────────────────────────────────────────────────────
function patchWinDetection() {
    window.check_slots = function () {
        let check = 1;
        const pg = window.p;
        for (let y = 0; y <= pg.grid[1]; y++) {
            for (let x = 0; x <= pg.grid[0]; x++) {
                if (window.m[y][x] === 0 || check === window.m[y][x]) { check++; }
                else { break; }
            }
        }
        moveCount++;
        updateHUD();
        if (typeof collector !== 'undefined') collector.record('move_count', moveCount);
        if (check === window.o) {
            setTimeout(onWin, pg.time ? pg.time * 1000 : 0);
        }
    };
}

// ─────────────────────────────────────────────────────────────────
// Timer
// ─────────────────────────────────────────────────────────────────
function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        elapsed++;
        const m = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const s = String(elapsed % 60).padStart(2, '0');
        document.getElementById('hud-time').textContent = `${m}:${s}`;
    }, 1000);
}

// ─────────────────────────────────────────────────────────────────
// Score formula (REQ-17): 1000 − (moves × 5), floor 100
// ─────────────────────────────────────────────────────────────────
function calcScore() {
    return Math.max(100, 1000 - moveCount * 5);
}

function updateHUD() {
    const score = calcScore();
    document.getElementById('hud-moves').textContent = moveCount;
    document.getElementById('hud-score').textContent = score;
    document.getElementById('tb-score').textContent  = score;
}

// ─────────────────────────────────────────────────────────────────
// Win handler
// ─────────────────────────────────────────────────────────────────
async function onWin() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    clearInterval(timerInterval);

    if (collector) {
        collector.record('completion_rate', 1);
        collector.record('session_duration', elapsed);
        await collector.flush();
    }

    const score = calcScore();
    document.getElementById('res-score').textContent  = `Score : ${score}`;
    document.getElementById('res-detail').textContent =
        `${moveCount} mouvement${moveCount > 1 ? 's' : ''} · ${formatTime(elapsed)}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, Math.max(3, elapsed));
}

// ─────────────────────────────────────────────────────────────────
// Submit score (REQ-18, BR-05, BR-06)
// ─────────────────────────────────────────────────────────────────
async function submitScore(points, duration) {
    const badge = document.getElementById('saving');
    badge.classList.add('show');
    try {
        const res = await fetch('../../../games/image_puzzle/image_puzzle_backend.php?action=score', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                session_id:      SESSION_ID,
                points:          points,
                completion_time: duration,
                difficulty:      difficulty,
            })
        });
        if (res.status === 200) gameState = STATE.SAVED;
        if (res.status === 409) console.warn('Score already submitted (BR-05)');
        if (res.status === 422) console.warn('Score rejected (BR-06)');
    } catch (e) {
        console.warn('Score submission failed:', e);
    } finally {
        badge.classList.remove('show');
    }
}

// ─────────────────────────────────────────────────────────────────
// Navigation
// ─────────────────────────────────────────────────────────────────
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display   = 'none';
    document.getElementById('screen-diff').style.display   = 'flex';
    clearInterval(timerInterval);
    gameState = STATE.INIT;
    moveCount = 0;
}

function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ─────────────────────────────────────────────────────────────────
// Utilities
// ─────────────────────────────────────────────────────────────────
function formatTime(s) {
    return `${String(Math.floor(s/60)).padStart(2,'0')}:${String(s%60).padStart(2,'0')}`;
}

// ─────────────────────────────────────────────────────────────────
// Particle canvas (UX-07)
// ─────────────────────────────────────────────────────────────────
(function particles() {
    const cvs = document.getElementById('particles');
    const ctx  = cvs.getContext('2d');
    const COLS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    const pts  = Array.from({ length: 50 }, () => ({
        x: Math.random() * innerWidth, y: Math.random() * innerHeight,
        r: Math.random() * 2.5 + 1,
        vx: (Math.random() - .5) * .4, vy: (Math.random() - .5) * .4,
        c: COLS[Math.floor(Math.random() * COLS.length)],
    }));
    function resize() { cvs.width = innerWidth; cvs.height = innerHeight; }
    resize(); window.addEventListener('resize', resize);
    function draw() {
        ctx.clearRect(0, 0, cvs.width, cvs.height);
        pts.forEach(p => {
            ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.c + '55'; ctx.fill();
            p.x += p.vx; p.y += p.vy;
            if (p.x < 0 || p.x > cvs.width)  p.vx *= -1;
            if (p.y < 0 || p.y > cvs.height) p.vy *= -1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>