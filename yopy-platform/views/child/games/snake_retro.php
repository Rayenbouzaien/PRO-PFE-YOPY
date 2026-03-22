<?php
// views/child/games/snake_retro.php
// YOPY Snake Retro | Category: Reaction / Strategy
// SRS: REQ-13, REQ-14, REQ-15, REQ-18 | BR-05, BR-06, BR-07, BR-08
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    header('Location: ../../../views/auth/login.php'); exit;
}
$nickname  = htmlspecialchars($_SESSION['username']  ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOPY — Snake Retro</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Rubik:wght@800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:   #FFB0D0;
            --rose-d: #e8789e;
            --yellow: #FFD700;
            --violet: #9D3FFF;
            --bg:     #fff5f8;
            --shadow: 0 8px 24px rgba(232,120,158,.25);

            /* retro palette */
            --retro-bg:    #000814;
            --retro-grid:  #001d3d;
            --retro-head1: #780000;
            --retro-head2: #c1121f;
            --retro-body:  #c1121f;
            --retro-food1: #ee9b00;
            --retro-food2: #e9d8a6;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); min-height: 100vh; overflow-x: hidden; }

        #particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

        /* ── Topbar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 24px; background: white;
            box-shadow: 0 2px 12px rgba(255,176,208,.3);
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-logo {
            font-family: 'Fredoka One', cursive; font-size: 26px;
            background: linear-gradient(135deg, var(--violet), #F000F5);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .topbar-center { display: flex; gap: 12px; }
        .hud-pill {
            background: #fdf5ff; border-radius: 999px; padding: 6px 16px;
            font-family: 'Fredoka One', cursive; font-size: 17px; color: var(--violet);
            display: flex; align-items: center; gap: 5px;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 11px; color: #aaa; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-buddy { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #888; }
        .buddy-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--rose); display: flex; align-items: center;
            justify-content: center; font-size: 20px;
            animation: float 3s ease-in-out infinite;
        }
        .btn-back {
            font-family: 'Fredoka One', cursive; font-size: 13px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 6px 16px; cursor: pointer;
            text-decoration: none; transition: all .2s;
        }
        .btn-back:hover { background: #fdf5ff; }

        /* ── Difficulty screen ── */
        #screen-difficulty {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; min-height: calc(100vh - 70px);
            position: relative; z-index: 1; gap: 24px; padding: 20px;
        }
        #screen-difficulty h1 {
            font-family: 'Fredoka One', cursive; font-size: 42px;
            color: var(--rose-d); text-align: center;
        }
        #screen-difficulty p { font-size: 16px; color: #888; text-align: center; }
        .difficulty-cards { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: white; border-radius: 20px; padding: 28px 24px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer; border: 3px solid transparent;
            transition: all .25s; min-width: 155px;
        }
        .diff-card:hover { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon  { font-size: 38px; margin-bottom: 8px; }
        .diff-card .diff-name  { font-family: 'Fredoka One', cursive; font-size: 21px; color: var(--rose-d); margin-bottom: 5px; }
        .diff-card .diff-info  { font-size: 12px; color: #999; line-height: 1.5; }
        .diff-card .diff-badge { margin-top: 8px; padding: 4px 12px; background: var(--rose); border-radius: 999px; font-size: 11px; color: white; font-weight: 700; }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 15px 50px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); }

        /* ── Game screen ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 16px 16px 32px; position: relative; z-index: 1; gap: 14px;
        }

        /* ── Retro board wrapper ── */
        #board-wrap {
            background: var(--retro-bg);
            border-radius: 16px;
            padding: 12px;
            box-shadow: 0 0 0 3px #ffc300, 0 12px 40px rgba(0,0,0,.5);
            position: relative;
        }

        /* ── Overlay shown before game starts / paused ── */
        #board-overlay {
            position: absolute; inset: 12px;
            background: rgba(0,8,20,.82);
            border-radius: 8px;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 10px;
            z-index: 10;
            transition: opacity .3s;
        }
        #board-overlay.hidden { display: none; }
        #board-overlay .overlay-title {
            font-family: 'Rubik', sans-serif; font-size: 28px; color: #ffc300;
            text-align: center;
        }
        #board-overlay .overlay-sub {
            font-size: 14px; color: rgba(255,255,255,.6); text-align: center;
        }
        #board-overlay .overlay-hint {
            font-size: 13px; color: rgba(255,199,0,.7);
            margin-top: 6px; text-align: center;
        }

        /* ── Canvas board ── */
        #board {
            display: block;
            width:  min(80vmin, 440px);
            height: min(80vmin, 440px);
            image-rendering: pixelated;
            border-radius: 6px;
        }

        /* ── Score strip under board ── */
        #score-strip {
            display: flex; gap: 16px; align-items: center;
            font-family: 'Rubik', sans-serif;
        }
        .score-box {
            background: var(--retro-bg);
            color: #ffc300; font-size: 14px; letter-spacing: 1px;
            padding: 6px 18px; border-radius: 8px;
            border: 1.5px solid #ffc30044;
        }

        /* ── Mobile D-pad ── */
        #dpad {
            display: none;
            grid-template-columns: repeat(3, 56px);
            grid-template-rows: repeat(3, 56px);
            gap: 4px;
            margin-top: 4px;
        }
        @media (pointer: coarse) { #dpad { display: grid; } }
        .dpad-btn {
            width: 56px; height: 56px; border-radius: 12px;
            background: rgba(255,199,0,.12);
            border: 2px solid rgba(255,199,0,.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; cursor: pointer; user-select: none;
            transition: background .1s, transform .1s;
            -webkit-tap-highlight-color: transparent;
        }
        .dpad-btn:active { background: rgba(255,199,0,.35); transform: scale(.92); }
        .dpad-btn.empty  { visibility: hidden; pointer-events: none; }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,240,246,.92); backdrop-filter: blur(8px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 18px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 72px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 46px; color: var(--rose-d); }
        .result-score  { font-family: 'Fredoka One', cursive; font-size: 32px; color: var(--violet); }
        .result-detail { font-size: 15px; color: #999; }
        .result-btns   { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 19px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 13px 38px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-menu-out {
            font-family: 'Fredoka One', cursive; font-size: 19px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 13px 38px; cursor: pointer; transition: all .2s;
        }
        .btn-menu-out:hover { background: #fdf5ff; }

        .submitting-badge {
            display: none; position: fixed; bottom: 20px; right: 20px;
            background: white; border-radius: 12px; padding: 10px 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1); font-size: 14px; color: #888; z-index: 300;
        }
        .submitting-badge.show { display: block; }

        @keyframes float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        @keyframes bounce { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes wufff  { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
        .wufff-enter { animation: wufff .5s cubic-bezier(.4,0,.2,1) forwards; }
        @media (prefers-reduced-motion: reduce) { .wufff-enter, .buddy-avatar { animation: none; } }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<!-- ── Sounds ── -->
<audio id="snd-food"     src="../../../public/sounds/snake_retro/food.mp3"     preload="auto"></audio>
<audio id="snd-gameover" src="../../../public/sounds/snake_retro/gameover.mp3" preload="auto"></audio>
<audio id="snd-move"     src="../../../public/sounds/snake_retro/move.mp3"     preload="auto"></audio>
<audio id="snd-music"    src="../../../public/sounds/snake_retro/music.mp3"    preload="auto" loop></audio>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="hud-pill"><span>Best</span><span id="hud-best">0</span></div>
    </div>
    <div class="topbar-right">
        <div class="topbar-buddy">
            <span><?= $nickname ?></span>
            <div class="buddy-avatar" id="buddy-avatar">😊</div>
        </div>
        <a href="../game-menu/menu.php" class="btn-back">← Menu</a>
    </div>
</div>

<!-- ── Difficulty selector ── -->
<div id="screen-difficulty">
    <h1>Snake Retro</h1>
    <p>Eat the food, dodge yourself 🐍</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Speed 5<br>Chill pace</div>
            <div class="diff-badge">×1 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Speed 10<br>Stay sharp!</div>
            <div class="diff-badge">×2 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Speed 17<br>Lightning fast!</div>
            <div class="diff-badge">×3 pts</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div id="board-wrap">
        <canvas id="board"></canvas>

        <!-- Start / pause overlay -->
        <div id="board-overlay">
            <div class="overlay-title" id="overlay-title">Ready?</div>
            <div class="overlay-sub"  id="overlay-sub">Press any arrow to begin</div>
            <div class="overlay-hint" id="overlay-hint">↑ ↓ ← →  or use the D-pad</div>
        </div>
    </div>

    <div id="score-strip">
        <div class="score-box">SCORE &nbsp;<span id="strip-score">0</span></div>
        <div class="score-box">BEST &nbsp;<span id="strip-best">0</span></div>
    </div>

    <!-- Mobile D-pad -->
    <div id="dpad">
        <div class="dpad-btn empty"></div>
        <div class="dpad-btn" id="dpad-up"    ontouchstart="dpadPress('up')"   onclick="dpadPress('up')">▲</div>
        <div class="dpad-btn empty"></div>
        <div class="dpad-btn" id="dpad-left"  ontouchstart="dpadPress('left')" onclick="dpadPress('left')">◀</div>
        <div class="dpad-btn empty"></div>
        <div class="dpad-btn" id="dpad-right" ontouchstart="dpadPress('right')"onclick="dpadPress('right')">▶</div>
        <div class="dpad-btn empty"></div>
        <div class="dpad-btn" id="dpad-down"  ontouchstart="dpadPress('down')" onclick="dpadPress('down')">▼</div>
        <div class="dpad-btn empty"></div>
    </div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🐍</div>
    <div class="result-title" id="result-title">Game Over!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="playAgain()">Play Again</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving score…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── PHP values ──
const GAME_ID    = 'snake_retro';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── State machine ──
const STATE = { INIT:'INITIALISÉ', WAITING:'EN_ATTENTE', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Difficulty config (speed = frames per second equivalent) ──
const DIFF_CONFIG = {
    easy:   { speed: 5,  mult: 1, label: 'Easy'   },
    medium: { speed: 8,  mult: 2, label: 'Medium'  },
    hard:   { speed: 12, mult: 3, label: 'Hard'    },
};

// ── Grid ──
const GRID = 18;  // 18×18 cells matching original

// ── Canvas setup ──
const canvas  = document.getElementById('board');
const ctx     = canvas.getContext('2d');
const CELL_PX = Math.floor(Math.min(window.innerWidth * 0.8, 440) / GRID);
canvas.width  = CELL_PX * GRID;
canvas.height = CELL_PX * GRID;

// ── Game state ──
let difficulty      = 'easy';
let inputDir        = { x: 0, y: 0 };
let nextDir         = { x: 0, y: 0 };  // buffered input
let directionLocked = false;             // fix 4: one direction change per tick
let snakeArr        = [{ x: 9, y: 9 }];
let food            = { x: 4, y: 4 };
let score           = 0;
let bestScore       = 0;
let lastPaintTime   = 0;
let rafId           = null;
let serverSessionId = SESSION_ID;
let collector       = null;
let gameStarted     = false;  // true once first arrow pressed
let elapsed         = 0;
let startTimestamp  = null;

// ── Load best score from sessionStorage ──
function loadBest() {
    try { bestScore = parseInt(sessionStorage.getItem('snake_best') || '0') || 0; } catch(e) {}
    updateBestDisplay();
}
function saveBest() {
    if (score > bestScore) {
        bestScore = score;
        try { sessionStorage.setItem('snake_best', bestScore); } catch(e) {}
        updateBestDisplay();
    }
}
function updateBestDisplay() {
    document.getElementById('hud-best').textContent    = bestScore;
    document.getElementById('strip-best').textContent  = bestScore;
}

// ── Sound helper ──
function playSound(id, restart = true) {
    try {
        const el = document.getElementById(id);
        if (!el) return;
        if (restart) { el.pause(); el.currentTime = 0; }
        el.play().catch(() => {});
    } catch(e) {}
}
function stopSound(id) {
    try { const el = document.getElementById(id); el.pause(); el.currentTime = 0; } catch(e) {}
}

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start session ──
async function startGame() {
    if (gameState !== STATE.INIT) return;

    try {
        const res = await fetch(`../../../games/snake_retro/snake_retro_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    gameState = STATE.WAITING;
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    loadBest();
    resetBoard();
    drawFrame();   // draw initial state
    playSound('snd-music', false);  // start background music

    // Start the rAF loop (it won't move until first key pressed)
    rafId = requestAnimationFrame(gameLoop);
}

// ── Reset snake + food ──
function resetBoard() {
    snakeArr   = [{ x: 9, y: 9 }];
    // Fix 3: reset adaptive speed to base for selected difficulty
    DIFF_CONFIG[difficulty].speed = ({ easy:5, medium:8, hard:12 })[difficulty];
    inputDir   = { x: 0, y: 0 };
    nextDir    = { x: 0, y: 0 };
    food       = randomFood();
    score      = 0;
    gameStarted = false;
    startTimestamp = null;
    elapsed    = 0;
    accumulator    = 0;
    lastPaintTime  = 0;  // reset so first-keypress performance.now() sync is clean
    updateScoreDisplay();
    showOverlay('Ready?', 'Press any arrow to begin', '↑ ↓ ← →  or use the D-pad');
}

// ── Game loop ──
let accumulator = 0;

function gameLoop(ctime) {
    rafId = requestAnimationFrame(gameLoop);
    if (gameState !== STATE.WAITING && gameState !== STATE.PLAYING) return;
    if (!gameStarted) { drawFrame(); return; }

    // Fix 2: fixed-timestep accumulator for deterministic, device-independent speed
    const delta = (ctime - lastPaintTime) / 1000;
    lastPaintTime = ctime;
    accumulator += delta;

    const step = 1 / DIFF_CONFIG[difficulty].speed;
    while (accumulator >= step) {
        tick();
        accumulator -= step;
        // Stop ticking if game ended mid-accumulator burst
        if (gameState !== STATE.PLAYING) break;
    }

    drawFrame();
}

// ── One game tick ──
function tick() {
    // Fix 4: unlock direction for this tick
    directionLocked = false;

    // Fix 1: compute new head BEFORE moving, then collide-check with new position
    inputDir = { ...nextDir };
    const newHead = {
        x: snakeArr[0].x + inputDir.x,
        y: snakeArr[0].y + inputDir.y,
    };

    if (isCollide(newHead)) {
        handleGameOver();
        return;
    }

    // Move snake: prepend new head (canonical unshift approach, no index loop needed)
    snakeArr.unshift(newHead);

    // Eat food
    if (newHead.x === food.x && newHead.y === food.y) {
        const cfg = DIFF_CONFIG[difficulty];
        score += cfg.mult;
        updateScoreDisplay();
        saveBest();
        playSound('snd-food');
        if (collector) collector.record('matches', 1);

        // Fix 3: adaptive speed — increase every 5 points (capped at 30)
        if (score % 5 === 0) {
            cfg.speed = Math.min(cfg.speed + 0.5, 30);
        }

        food = randomFood(); // grow: no pop, tail stays
    } else {
        snakeArr.pop(); // normal move: remove tail
    }
}

// ── Collision — Fix 1: checks new head position before it moves ──
function isCollide(head) {
    // Wall
    if (head.x < 1 || head.x > GRID || head.y < 1 || head.y > GRID) return true;
    // Self — ignore last tail segment (it will move away this tick)
    for (let i = 0; i < snakeArr.length - 1; i++) {
        if (snakeArr[i].x === head.x && snakeArr[i].y === head.y) return true;
    }
    return false;
}

// ── Draw ──
function drawFrame() {
    const C = CELL_PX;

    // Background — dark retro grid
    ctx.fillStyle = '#000814';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Subtle grid lines
    ctx.strokeStyle = 'rgba(0,29,61,.8)';
    ctx.lineWidth = .5;
    for (let i = 0; i <= GRID; i++) {
        ctx.beginPath(); ctx.moveTo(i * C, 0); ctx.lineTo(i * C, canvas.height); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(0, i * C); ctx.lineTo(canvas.width, i * C); ctx.stroke();
    }

    // Food
    const fx = (food.x - 1) * C, fy = (food.y - 1) * C;
    const foodGrad = ctx.createLinearGradient(fx, fy, fx + C, fy + C);
    foodGrad.addColorStop(0, '#ee9b00');
    foodGrad.addColorStop(1, '#e9d8a6');
    ctx.fillStyle = foodGrad;
    roundRect(ctx, fx + 2, fy + 2, C - 4, C - 4, 6);
    ctx.fill();
    ctx.strokeStyle = '#e76f51';
    ctx.lineWidth = 1.5;
    roundRect(ctx, fx + 2, fy + 2, C - 4, C - 4, 6);
    ctx.stroke();

    // Snake
    snakeArr.forEach((seg, idx) => {
        const sx = (seg.x - 1) * C, sy = (seg.y - 1) * C;
        if (idx === 0) {
            // Head — gradient + slightly larger
            const grad = ctx.createLinearGradient(sx, sy, sx + C, sy + C);
            grad.addColorStop(0, '#780000');
            grad.addColorStop(1, '#c1121f');
            ctx.fillStyle = grad;
            roundRect(ctx, sx + 1, sy + 1, C - 2, C - 2, 7);
            ctx.fill();
            // Eyes
            const eyeR = Math.max(2, C * 0.1);
            ctx.fillStyle = '#ffc300';
            if (inputDir.x === 1 || inputDir.x === 0) {
                // facing right or idle
                ctx.beginPath(); ctx.arc(sx + C * 0.7, sy + C * 0.3, eyeR, 0, Math.PI * 2); ctx.fill();
                ctx.beginPath(); ctx.arc(sx + C * 0.7, sy + C * 0.7, eyeR, 0, Math.PI * 2); ctx.fill();
            } else if (inputDir.x === -1) {
                ctx.beginPath(); ctx.arc(sx + C * 0.3, sy + C * 0.3, eyeR, 0, Math.PI * 2); ctx.fill();
                ctx.beginPath(); ctx.arc(sx + C * 0.3, sy + C * 0.7, eyeR, 0, Math.PI * 2); ctx.fill();
            } else if (inputDir.y === -1) {
                ctx.beginPath(); ctx.arc(sx + C * 0.3, sy + C * 0.3, eyeR, 0, Math.PI * 2); ctx.fill();
                ctx.beginPath(); ctx.arc(sx + C * 0.7, sy + C * 0.3, eyeR, 0, Math.PI * 2); ctx.fill();
            } else {
                ctx.beginPath(); ctx.arc(sx + C * 0.3, sy + C * 0.7, eyeR, 0, Math.PI * 2); ctx.fill();
                ctx.beginPath(); ctx.arc(sx + C * 0.7, sy + C * 0.7, eyeR, 0, Math.PI * 2); ctx.fill();
            }
        } else {
            // Body
            const alpha = Math.max(0.4, 1 - idx * 0.04);
            ctx.fillStyle = `rgba(193,18,31,${alpha})`;
            roundRect(ctx, sx + 2, sy + 2, C - 4, C - 4, 10);
            ctx.fill();
        }
    });
}

// ── Rounded rect helper ──
function roundRect(ctx, x, y, w, h, r) {
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.lineTo(x + w - r, y);
    ctx.quadraticCurveTo(x + w, y, x + w, y + r);
    ctx.lineTo(x + w, y + h - r);
    ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
    ctx.lineTo(x + r, y + h);
    ctx.quadraticCurveTo(x, y + h, x, y + h - r);
    ctx.lineTo(x, y + r);
    ctx.quadraticCurveTo(x, y, x + r, y);
    ctx.closePath();
}

// ── Random food — Fix 6: enumerate free cells to avoid infinite loop ──
function randomFood() {
    const free = [];
    for (let x = 1; x <= GRID; x++) {
        for (let y = 1; y <= GRID; y++) {
            if (!snakeArr.some(s => s.x === x && s.y === y)) free.push({ x, y });
        }
    }
    if (free.length === 0) return { x: -1, y: -1 }; // board full — win state
    return free[Math.floor(Math.random() * free.length)];
}

// ── Overlay helpers ──
function showOverlay(title, sub, hint = '') {
    const ov = document.getElementById('board-overlay');
    ov.classList.remove('hidden');
    document.getElementById('overlay-title').textContent = title;
    document.getElementById('overlay-sub').textContent   = sub;
    document.getElementById('overlay-hint').textContent  = hint;
}
function hideOverlay() {
    document.getElementById('board-overlay').classList.add('hidden');
}

// ── Input — keyboard ──
window.addEventListener('keydown', e => {
    if (gameState !== STATE.WAITING && gameState !== STATE.PLAYING) return;
    let moved = true;

    switch (e.key) {
        case 'ArrowUp':    if (inputDir.y !== 1)  nextDir = { x: 0,  y: -1 }; break;
        case 'ArrowDown':  if (inputDir.y !== -1) nextDir = { x: 0,  y:  1 }; break;
        case 'ArrowLeft':  if (inputDir.x !== 1)  nextDir = { x: -1, y:  0 }; break;
        case 'ArrowRight': if (inputDir.x !== -1) nextDir = { x:  1, y:  0 }; break;
        default: moved = false;
    }

    if (moved && !directionLocked) {
        directionLocked = true;
        e.preventDefault();
        if (!gameStarted) {
            gameStarted    = true;
            startTimestamp = Date.now();
            gameState      = STATE.PLAYING;
            // Reset timing so the accumulator doesn't burst-fire on first tick
            lastPaintTime  = performance.now();
            accumulator    = 0;
            hideOverlay();
        }
        playSound('snd-move');
    }
});

// ── Input — mobile D-pad ──
function dpadPress(dir) {
    if (gameState !== STATE.WAITING && gameState !== STATE.PLAYING) return;
    let moved = true;
    switch (dir) {
        case 'up':    if (inputDir.y !== 1)  nextDir = { x: 0,  y: -1 }; break;
        case 'down':  if (inputDir.y !== -1) nextDir = { x: 0,  y:  1 }; break;
        case 'left':  if (inputDir.x !== 1)  nextDir = { x: -1, y:  0 }; break;
        case 'right': if (inputDir.x !== -1) nextDir = { x:  1, y:  0 }; break;
        default: moved = false;
    }
    if (moved && !directionLocked) {
        directionLocked = true;
        if (!gameStarted) {
            gameStarted    = true;
            startTimestamp = Date.now();
            gameState      = STATE.PLAYING;
            lastPaintTime  = performance.now();
            accumulator    = 0;
            hideOverlay();
        }
        playSound('snd-move');
    }
}

// ── Game over ──
async function handleGameOver() {
    if (gameState === STATE.DONE || gameState === STATE.SAVED) return; // Fix 5: guard re-entry
    gameState = STATE.DONE;
    cancelAnimationFrame(rafId);
    stopSound('snd-music');
    playSound('snd-gameover');
    saveBest();

    elapsed = startTimestamp ? Math.max(3, Math.floor((Date.now() - startTimestamp) / 1000)) : 3;
    if (collector) await collector.flush();

    const cfg    = DIFF_CONFIG[difficulty];
    const length = snakeArr.length;
    let emoji, title;
    if      (score >= 30) { emoji = '🏆'; title = 'Incredible!'; }
    else if (score >= 15) { emoji = '🎉'; title = 'Great run!'; }
    else if (score >=  5) { emoji = '👍'; title = 'Nice!'; }
    else                  { emoji = '🐍'; title = 'Game Over!'; }

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-title').textContent        = title;
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `Length: ${length} · Best: ${bestScore} · ${cfg.label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, elapsed);
    // Only mark SAVED if the player hasn't already started a new game.
    // Without this guard, the async await above can complete AFTER playAgain()
    // has already set STATE.PLAYING, silently killing the new game loop.
    if (gameState === STATE.DONE) gameState = STATE.SAVED;
}

// ── Submit ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/snake_retro/snake_retro_backend.php?action=score`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

// ── Play again (same difficulty) ──
function playAgain() {
    document.getElementById('result-overlay').classList.remove('show');
    // Cancel any lingering RAF from the previous game before starting fresh
    if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
    gameState = STATE.WAITING;
    resetBoard();   // also resets lastPaintTime=0 and accumulator=0
    drawFrame();
    playSound('snd-music', false);
    rafId = requestAnimationFrame(gameLoop);
}

function goMenu() { window.location.href = '../game-menu/menu.php'; }

function updateScoreDisplay() {
    document.getElementById('hud-score').textContent   = score;
    document.getElementById('strip-score').textContent = score;
}

// ── Particle canvas ──
(function particles() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 45; i++) pts.push({
        x: Math.random()*c.width, y: Math.random()*c.height,
        r: Math.random()*3+1, vx:(Math.random()-.5)*.4, vy:(Math.random()-.5)*.4,
        col: COLORS[Math.floor(Math.random()*COLORS.length)],
    });
    function draw() {
        x.clearRect(0,0,c.width,c.height);
        pts.forEach(p => {
            x.beginPath(); x.arc(p.x,p.y,p.r,0,Math.PI*2);
            x.fillStyle=p.col+'55'; x.fill();
            p.x+=p.vx; p.y+=p.vy;
            if(p.x<0||p.x>c.width)  p.vx*=-1;
            if(p.y<0||p.y>c.height) p.vy*=-1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>