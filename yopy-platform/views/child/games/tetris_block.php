<?php
// views/child/games/tetris.php
// YOPY Tetris | Category: Strategy / Reaction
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>YOPY — Tetris</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Oxanium:wght@600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:   #FFB0D0; --rose-d: #e8789e;
            --violet: #9D3FFF; --bg: #0d0d1a;
            --shadow: 0 8px 24px rgba(157,63,255,.25);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); min-height: 100vh; overflow-x: hidden; color: white; }

        /* ── Topbar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 20px; background: rgba(13,13,26,.9);
            box-shadow: 0 2px 16px rgba(157,63,255,.2);
            position: sticky; top: 0; z-index: 100;
            backdrop-filter: blur(12px);
        }
        .topbar-logo {
            font-family: 'Fredoka One', cursive; font-size: 24px;
            background: linear-gradient(135deg, var(--violet), #F000F5);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .topbar-center { display: flex; gap: 10px; }
        .hud-pill {
            background: rgba(157,63,255,.15); border: 1px solid rgba(157,63,255,.3);
            border-radius: 999px; padding: 5px 14px;
            font-family: 'Oxanium', sans-serif; font-size: 15px; color: #c4b5fd;
            display: flex; align-items: center; gap: 5px;
        }
        .hud-pill span { font-size: 10px; color: #6b7280; }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .topbar-buddy { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #6b7280; }
        .buddy-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(157,63,255,.2); border: 1.5px solid rgba(157,63,255,.4);
            display: flex; align-items: center; justify-content: center; font-size: 18px;
            animation: float 3s ease-in-out infinite;
        }
        .btn-back {
            font-family: 'Fredoka One', cursive; font-size: 12px;
            background: rgba(157,63,255,.15); color: #c4b5fd;
            border: 1.5px solid rgba(157,63,255,.35);
            border-radius: 999px; padding: 5px 14px; cursor: pointer;
            text-decoration: none; transition: all .2s;
        }
        .btn-back:hover { background: rgba(157,63,255,.3); }

        /* ── Difficulty screen ── */
        #screen-difficulty {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; min-height: calc(100vh - 64px);
            gap: 24px; padding: 20px;
        }
        #screen-difficulty h1 {
            font-family: 'Fredoka One', cursive; font-size: 42px;
            background: linear-gradient(135deg, #c4b5fd, #f9a8d4);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        #screen-difficulty p { font-size: 15px; color: #6b7280; text-align: center; }
        .difficulty-cards { display: flex; gap: 18px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: rgba(255,255,255,.04); border-radius: 18px; padding: 26px 22px;
            text-align: center; border: 2px solid rgba(255,255,255,.08);
            cursor: pointer; transition: all .25s; min-width: 148px;
        }
        .diff-card:hover  { border-color: rgba(157,63,255,.5); background: rgba(157,63,255,.08); transform: translateY(-4px); }
        .diff-card.selected { border-color: var(--violet); background: rgba(157,63,255,.14); }
        .diff-card .diff-icon  { font-size: 36px; margin-bottom: 8px; }
        .diff-card .diff-name  { font-family: 'Fredoka One', cursive; font-size: 20px; color: #c4b5fd; margin-bottom: 4px; }
        .diff-card .diff-info  { font-size: 11px; color: #6b7280; line-height: 1.5; }
        .diff-card .diff-badge { margin-top: 8px; padding: 3px 10px; background: rgba(157,63,255,.3); border-radius: 999px; font-size: 10px; color: #c4b5fd; font-weight: 700; }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            background: linear-gradient(135deg, var(--violet), #7c3aed);
            color: white; border: none; border-radius: 999px;
            padding: 14px 48px; cursor: pointer;
            box-shadow: 0 6px 24px rgba(157,63,255,.45); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(157,63,255,.55); }

        /* ── Game screen ── */
        #screen-game {
            display: none; flex-direction: row; justify-content: center; align-items: flex-start;
            gap: 16px; padding: 16px; min-height: calc(100vh - 64px);
        }

        /* ── Board canvas ── */
        #board-wrap {
            position: relative;
            border: 2px solid rgba(157,63,255,.4);
            border-radius: 8px;
            box-shadow: 0 0 32px rgba(157,63,255,.2);
            line-height: 0;
        }
        #tetris-canvas { display: block; border-radius: 6px; }

        /* ── Overlay on board for pause / game-over message ── */
        #board-overlay {
            position: absolute; inset: 0; border-radius: 6px;
            background: rgba(13,13,26,.85); backdrop-filter: blur(4px);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 10px;
        }
        #board-overlay.hidden { display: none; }
        .overlay-title { font-family: 'Oxanium', sans-serif; font-size: 26px; font-weight: 800; color: #c4b5fd; text-align: center; }
        .overlay-sub   { font-size: 13px; color: #6b7280; text-align: center; }
        .overlay-btn {
            font-family: 'Fredoka One', cursive; font-size: 16px;
            background: linear-gradient(135deg, var(--violet), #7c3aed);
            color: white; border: none; border-radius: 999px;
            padding: 10px 28px; cursor: pointer; margin-top: 6px;
            transition: all .2s;
        }
        .overlay-btn:hover { transform: translateY(-2px); }

        /* ── Side panel ── */
        #side-panel {
            display: flex; flex-direction: column; gap: 12px;
            min-width: 120px;
        }
        .panel-box {
            background: rgba(255,255,255,.04); border: 1.5px solid rgba(255,255,255,.08);
            border-radius: 12px; padding: 12px 14px;
        }
        .panel-label { font-size: 10px; color: #6b7280; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 4px; }
        .panel-value { font-family: 'Oxanium', sans-serif; font-size: 22px; font-weight: 800; color: #c4b5fd; }
        #next-canvas { display: block; margin: 0 auto; }
        .ctrl-hint   { font-size: 10px; color: #4b5563; line-height: 1.8; }

        /* ── Mobile D-pad ── */
        #dpad {
            display: none; grid-template-columns: repeat(3,52px);
            grid-template-rows: repeat(2,52px); gap: 4px; margin-top: 8px;
        }
        @media (pointer: coarse) { #dpad { display: grid; } }
        .dpad-btn {
            width: 52px; height: 52px; border-radius: 12px;
            background: rgba(157,63,255,.12); border: 1.5px solid rgba(157,63,255,.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; cursor: pointer; user-select: none;
            -webkit-tap-highlight-color: transparent; transition: background .1s;
        }
        .dpad-btn:active { background: rgba(157,63,255,.35); }
        .dpad-empty { visibility: hidden; pointer-events: none; }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(13,13,26,.94); backdrop-filter: blur(12px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 16px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 68px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 42px; color: #c4b5fd; }
        .result-score  { font-family: 'Oxanium', sans-serif; font-size: 52px; font-weight: 800; color: var(--violet); line-height: 1; }
        .result-detail { font-size: 14px; color: #6b7280; }
        .result-btns   { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 6px; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 18px;
            background: linear-gradient(135deg, var(--violet), #7c3aed);
            color: white; border: none; border-radius: 999px;
            padding: 12px 36px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(157,63,255,.4); transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-menu-out {
            font-family: 'Fredoka One', cursive; font-size: 18px;
            background: transparent; color: #c4b5fd;
            border: 2px solid rgba(157,63,255,.4);
            border-radius: 999px; padding: 12px 36px; cursor: pointer; transition: all .2s;
        }
        .btn-menu-out:hover { background: rgba(157,63,255,.12); }

        .submitting-badge {
            display: none; position: fixed; bottom: 16px; right: 16px;
            background: rgba(255,255,255,.08); border-radius: 10px; padding: 8px 14px;
            font-size: 13px; color: #9ca3af; z-index: 300; border: 1px solid rgba(255,255,255,.1);
        }
        .submitting-badge.show { display: block; }

        @keyframes float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-5px)} }
        @keyframes bounce { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes wufff  { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
        .wufff-enter { animation: wufff .45s cubic-bezier(.4,0,.2,1) forwards; }
        @media (prefers-reduced-motion: reduce) { .wufff-enter, .buddy-avatar { animation: none; } }
    </style>
</head>
<body>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="hud-pill"><span>Lv</span><span id="hud-level">1</span></div>
        <div class="hud-pill"><span>Lines</span><span id="hud-lines">0</span></div>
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
    <h1>Tetris</h1>
    <p>Clear lines, score points, level up! 🧱</p>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Slow start<br>Relaxed pace</div>
            <div class="diff-badge">×1 score</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Normal speed<br>Classic feel</div>
            <div class="diff-badge">×1.5 score</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Fast from start<br>Intense!</div>
            <div class="diff-badge">×2 score</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div id="board-wrap">
        <canvas id="tetris-canvas"></canvas>
        <div id="board-overlay">
            <div class="overlay-title" id="overlay-title">TETRIS</div>
            <div class="overlay-sub"   id="overlay-sub">Press any key or tap to begin</div>
            <button class="overlay-btn" onclick="resumeGame()" id="overlay-btn">▶ Start</button>
        </div>
    </div>

    <div id="side-panel">
        <div class="panel-box">
            <div class="panel-label">Next</div>
            <canvas id="next-canvas" width="80" height="80"></canvas>
        </div>
        <div class="panel-box">
            <div class="panel-label">Score</div>
            <div class="panel-value" id="panel-score">0</div>
        </div>
        <div class="panel-box">
            <div class="panel-label">Level</div>
            <div class="panel-value" id="panel-level">1</div>
        </div>
        <div class="panel-box">
            <div class="panel-label">Lines</div>
            <div class="panel-value" id="panel-lines">0</div>
        </div>
        <div class="panel-box ctrl-hint">
            ← → Move<br>
            ↑ Rotate<br>
            ↓ Soft drop<br>
            Space Hard drop<br>
            P Pause
        </div>

        <!-- Mobile D-pad -->
        <div id="dpad">
            <div class="dpad-btn dpad-empty"></div>
            <div class="dpad-btn" onclick="dpadAction('up')">▲</div>
            <div class="dpad-btn dpad-empty"></div>
            <div class="dpad-btn" onclick="dpadAction('left')">◀</div>
            <div class="dpad-btn" onclick="dpadAction('down')">▼</div>
            <div class="dpad-btn" onclick="dpadAction('right')">▶</div>
        </div>
        <button class="dpad-btn" style="width:100%;border-radius:12px;font-family:'Fredoka One',cursive;font-size:14px;" onclick="dpadAction('space')">⬇ Drop</button>
    </div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎮</div>
    <div class="result-title">Game Over!</div>
    <div class="result-score" id="result-score-display">0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="playAgain()">Play Again</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── PHP values ──
const GAME_ID    = 'tetris';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';
const BUDDY_EMOJIS = {joy:'😊',sadness:'😢',anger:'😠',disgust:'🤢',fear:'😨',anxiety:'😰'};
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID]||'😊';

// ── Constants ──
const COLS = 10, ROWS = 20;
const BLOCK = 28; // px per cell on board canvas
const NEXT_BLOCK = 20;

// Tetromino shapes & colours
const PIECES = {
    I: { shape:[[1,1,1,1]], color:'#22d3ee' },
    O: { shape:[[1,1],[1,1]], color:'#facc15' },
    T: { shape:[[0,1,0],[1,1,1]], color:'#a855f7' },
    S: { shape:[[0,1,1],[1,1,0]], color:'#4ade80' },
    Z: { shape:[[1,1,0],[0,1,1]], color:'#f87171' },
    J: { shape:[[1,0,0],[1,1,1]], color:'#60a5fa' },
    L: { shape:[[0,0,1],[1,1,1]], color:'#fb923c' },
};
const PIECE_KEYS = Object.keys(PIECES);

// Scoring (original Tetris): 1=40, 2=100, 3=300, 4=1200 × level
const LINE_SCORES = [0, 40, 100, 300, 1200];

// Speed in ms per drop tick
const DIFF_CONFIG = {
    easy:   { startInterval: 700, mult: 1,   label: 'Easy'   },
    medium: { startInterval: 500, mult: 1.5, label: 'Medium' },
    hard:   { startInterval: 300, mult: 2,   label: 'Hard'   },
};

// ── Canvas setup ──
const canvas     = document.getElementById('tetris-canvas');
const ctx        = canvas.getContext('2d');
canvas.width     = COLS * BLOCK;
canvas.height    = ROWS * BLOCK;
const nextCanvas = document.getElementById('next-canvas');
const nCtx       = nextCanvas.getContext('2d');

// ── State machine ──
const STATE = {INIT:'INIT', READY:'READY', PLAYING:'PLAYING', PAUSED:'PAUSED', OVER:'OVER', SAVED:'SAVED'};
let gameState = STATE.INIT;

// ── Game vars ──
let difficulty      = 'easy';
let board           = [];
let boardColors     = [];
let current         = null;
let nextPiece       = null;
let score           = 0;
let lines           = 0;
let level           = 1;
let dropInterval    = 700;
let dropTimer       = null;
let serverSessionId = SESSION_ID;
let collector       = null;
let startTimestamp  = null;

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start game session ──
async function startGame() {
    if (gameState !== STATE.INIT) return;
    try {
        const res = await fetch(`../../../games/tetris_block/tetris_block_backend.php?action=start`, {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({ difficulty })
        });
        const d = await res.json();
        if (d.status === 'success') serverSessionId = d.data.session_id;
    } catch(e) {}

    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : {record:()=>{},flush:async()=>{}};

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    const cfg = DIFF_CONFIG[difficulty];
    dropInterval = cfg.startInterval;

    initBoard();
    nextPiece = spawnPiece();
    spawnCurrent();
    drawBoard();
    drawNext();

    gameState = STATE.READY;
    showOverlay('TETRIS', 'Press any key or tap ▶ to begin', '▶ Start');
}

function resumeGame() {
    if (gameState !== STATE.READY && gameState !== STATE.PAUSED) return;
    hideOverlay();
    gameState = STATE.PLAYING;
    startTimestamp = Date.now();
    scheduleDrop();
}

// ── Board init ──
function initBoard() {
    board       = Array.from({length: ROWS}, () => Array(COLS).fill(0));
    boardColors = Array.from({length: ROWS}, () => Array(COLS).fill(null));
    score = lines = 0; level = 1;
    updateHUD();
}

// ── Spawn ──
function spawnPiece() {
    const key = PIECE_KEYS[Math.floor(Math.random() * PIECE_KEYS.length)];
    return { key, shape: PIECES[key].shape, color: PIECES[key].color };
}

function spawnCurrent() {
    current = {
        ...nextPiece,
        shape: nextPiece.shape.map(r => [...r]),
        x: Math.floor(COLS / 2) - Math.floor(nextPiece.shape[0].length / 2),
        y: 0,
    };
    nextPiece = spawnPiece();
    drawNext();
}

// ── Draw board ──
function drawBoard() {
    // Background
    ctx.fillStyle = '#0a0a15';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Grid lines
    ctx.strokeStyle = 'rgba(255,255,255,.04)';
    ctx.lineWidth = .5;
    for (let r = 0; r <= ROWS; r++) { ctx.beginPath(); ctx.moveTo(0, r*BLOCK); ctx.lineTo(canvas.width, r*BLOCK); ctx.stroke(); }
    for (let c = 0; c <= COLS; c++) { ctx.beginPath(); ctx.moveTo(c*BLOCK, 0); ctx.lineTo(c*BLOCK, canvas.height); ctx.stroke(); }

    // Locked blocks
    for (let r = 0; r < ROWS; r++) {
        for (let c = 0; c < COLS; c++) {
            if (board[r][c]) drawBlock(ctx, c, r, boardColors[r][c], BLOCK);
        }
    }

    // Ghost piece
    if (current && gameState === STATE.PLAYING) {
        const ghost = getGhostY();
        ctx.globalAlpha = 0.2;
        for (let r = 0; r < current.shape.length; r++) {
            for (let c = 0; c < current.shape[r].length; c++) {
                if (current.shape[r][c]) drawBlock(ctx, current.x + c, ghost + r, current.color, BLOCK);
            }
        }
        ctx.globalAlpha = 1;
    }

    // Current piece
    if (current) {
        for (let r = 0; r < current.shape.length; r++) {
            for (let c = 0; c < current.shape[r].length; c++) {
                if (current.shape[r][c]) drawBlock(ctx, current.x + c, current.y + r, current.color, BLOCK);
            }
        }
    }
}

function drawBlock(ctx2, cx, cy, color, size) {
    const x = cx * size, y = cy * size;
    ctx2.fillStyle = color;
    ctx2.fillRect(x+1, y+1, size-2, size-2);
    // Highlight
    ctx2.fillStyle = 'rgba(255,255,255,.25)';
    ctx2.fillRect(x+2, y+2, size-4, 4);
    ctx2.fillRect(x+2, y+2, 4, size-4);
    // Shadow
    ctx2.fillStyle = 'rgba(0,0,0,.3)';
    ctx2.fillRect(x+1, y+size-3, size-2, 2);
    ctx2.fillRect(x+size-3, y+1, 2, size-2);
}

// ── Draw next ──
function drawNext() {
    nCtx.fillStyle = '#0a0a15';
    nCtx.fillRect(0, 0, nextCanvas.width, nextCanvas.height);
    if (!nextPiece) return;
    const sh = nextPiece.shape;
    const offX = Math.floor((4 - sh[0].length) / 2);
    const offY = Math.floor((4 - sh.length) / 2);
    for (let r = 0; r < sh.length; r++) {
        for (let c = 0; c < sh[r].length; c++) {
            if (sh[r][c]) drawBlock(nCtx, offX + c, offY + r, nextPiece.color, NEXT_BLOCK);
        }
    }
}

// ── Ghost piece ──
function getGhostY() {
    let gy = current.y;
    while (!collides(current.x, gy + 1, current.shape)) gy++;
    return gy;
}

// ── Collision ──
function collides(nx, ny, shape) {
    for (let r = 0; r < shape.length; r++) {
        for (let c = 0; c < shape[r].length; c++) {
            if (!shape[r][c]) continue;
            const x = nx + c, y = ny + r;
            if (x < 0 || x >= COLS || y >= ROWS) return true;
            if (y >= 0 && board[y][x]) return true;
        }
    }
    return false;
}

// ── Movement ──
function moveLeft()  { if (!collides(current.x-1, current.y, current.shape)) current.x--; drawBoard(); }
function moveRight() { if (!collides(current.x+1, current.y, current.shape)) current.x++; drawBoard(); }

function softDrop() {
    if (!collides(current.x, current.y+1, current.shape)) {
        current.y++;
        score += 1;
        updateHUD();
    } else {
        lock();
    }
    drawBoard();
}

function hardDrop() {
    let dropped = 0;
    while (!collides(current.x, current.y+1, current.shape)) { current.y++; dropped++; }
    score += dropped * 2;
    updateHUD();
    lock();
    drawBoard();
}

function rotate() {
    const rotated = current.shape[0].map((_, c) => current.shape.map(r => r[c]).reverse());
    // Wall kick: try center, left, right
    for (const kick of [0, -1, 1, -2, 2]) {
        if (!collides(current.x + kick, current.y, rotated)) {
            current.shape = rotated;
            current.x += kick;
            drawBoard();
            return;
        }
    }
}

// ── Lock piece ──
function lock() {
    clearInterval(dropTimer);
    for (let r = 0; r < current.shape.length; r++) {
        for (let c = 0; c < current.shape[r].length; c++) {
            if (!current.shape[r][c]) continue;
            const y = current.y + r, x = current.x + c;
            if (y < 0) { endGame(); return; }
            board[y][x]       = 1;
            boardColors[y][x] = current.color;
        }
    }
    if (collector) collector.record('matches', 1);
    clearLines();
    spawnCurrent();
    if (collides(current.x, current.y, current.shape)) { endGame(); return; }
    scheduleDrop();
}

// ── Clear lines ──
function clearLines() {
    let cleared = 0;
    for (let r = ROWS - 1; r >= 0; ) {
        if (board[r].every(c => c === 1)) {
            board.splice(r, 1);
            boardColors.splice(r, 1);
            board.unshift(Array(COLS).fill(0));
            boardColors.unshift(Array(COLS).fill(null));
            cleared++;
        } else {
            r--;
        }
    }
    if (cleared > 0) {
        const cfg = DIFF_CONFIG[difficulty];
        score += Math.round(LINE_SCORES[cleared] * level * cfg.mult);
        lines += cleared;
        level  = Math.floor(lines / 10) + 1;
        dropInterval = Math.max(80, DIFF_CONFIG[difficulty].startInterval - (level - 1) * 35);
        updateHUD();
        if (collector) collector.record('action_times', cleared);
    }
}

// ── Drop timer ──
function scheduleDrop() {
    clearInterval(dropTimer);
    dropTimer = setInterval(() => {
        if (gameState !== STATE.PLAYING) return;
        if (!collides(current.x, current.y + 1, current.shape)) {
            current.y++;
            drawBoard();
        } else {
            lock();
        }
    }, dropInterval);
}

// ── HUD ──
function updateHUD() {
    ['hud-score','panel-score'].forEach(id => document.getElementById(id).textContent = score);
    ['hud-level','panel-level'].forEach(id => document.getElementById(id).textContent = level);
    ['hud-lines','panel-lines'].forEach(id => document.getElementById(id).textContent = lines);
}

// ── Overlay helpers ──
function showOverlay(title, sub, btnText) {
    document.getElementById('overlay-title').textContent = title;
    document.getElementById('overlay-sub').textContent   = sub;
    document.getElementById('overlay-btn').textContent   = btnText;
    document.getElementById('board-overlay').classList.remove('hidden');
}
function hideOverlay() { document.getElementById('board-overlay').classList.add('hidden'); }

// ── Pause ──
function pauseGame() {
    if (gameState !== STATE.PLAYING) return;
    clearInterval(dropTimer);
    gameState = STATE.PAUSED;
    showOverlay('PAUSED', '', '▶ Resume');
}

// ── End game ──
async function endGame() {
    if (gameState === STATE.OVER || gameState === STATE.SAVED) return;
    gameState = STATE.OVER;
    clearInterval(dropTimer);
    drawBoard();
    if (collector) await collector.flush();

    const elapsed = startTimestamp ? Math.max(3, Math.floor((Date.now()-startTimestamp)/1000)) : 3;
    let emoji;
    if      (score >= 10000) emoji = '🏆';
    else if (score >= 3000)  emoji = '🎉';
    else if (score >= 500)   emoji = '👍';
    else                     emoji = '🎮';

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-score-display').textContent = score.toLocaleString();
    document.getElementById('result-detail').textContent =
        `${lines} line${lines!==1?'s':''} cleared · Level ${level} · ${DIFF_CONFIG[difficulty].label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, elapsed);
    gameState = STATE.SAVED;
}

// ── Submit ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/tetris_block/tetris_block_backend.php?action=score`, {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

// ── Navigation ──
function playAgain() {
    document.getElementById('result-overlay').classList.remove('show');
    gameState = STATE.INIT;
    clearInterval(dropTimer);
    initBoard();
    nextPiece = spawnPiece();
    spawnCurrent();
    drawBoard(); drawNext();
    gameState = STATE.READY;
    showOverlay('TETRIS','Press any key or tap ▶ to begin','▶ Start');
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Keyboard input ──
document.addEventListener('keydown', e => {
    if (gameState === STATE.READY || gameState === STATE.PAUSED) {
        if (!['Tab','F5'].includes(e.key)) resumeGame();
        return;
    }
    if (gameState !== STATE.PLAYING) return;
    switch(e.key) {
        case 'ArrowLeft':  e.preventDefault(); moveLeft();  break;
        case 'ArrowRight': e.preventDefault(); moveRight(); break;
        case 'ArrowDown':  e.preventDefault(); softDrop();  break;
        case 'ArrowUp':    e.preventDefault(); rotate();    break;
        case ' ':          e.preventDefault(); hardDrop();  break;
        case 'p': case 'P': pauseGame(); break;
    }
});

// ── Mobile D-pad ──
function dpadAction(dir) {
    if (gameState === STATE.READY || gameState === STATE.PAUSED) { resumeGame(); return; }
    if (gameState !== STATE.PLAYING) return;
    switch(dir) {
        case 'left':  moveLeft();  break;
        case 'right': moveRight(); break;
        case 'down':  softDrop();  break;
        case 'up':    rotate();    break;
        case 'space': hardDrop();  break;
    }
}

// ── Touch swipe ──
let touchStartX = 0, touchStartY = 0, touchStartTime = 0;
canvas.addEventListener('touchstart', e => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
    touchStartTime = Date.now();
    e.preventDefault();
}, {passive: false});

canvas.addEventListener('touchend', e => {
    if (gameState === STATE.READY || gameState === STATE.PAUSED) { resumeGame(); return; }
    if (gameState !== STATE.PLAYING) return;
    const dx = e.changedTouches[0].clientX - touchStartX;
    const dy = e.changedTouches[0].clientY - touchStartY;
    const dt = Date.now() - touchStartTime;
    const absDx = Math.abs(dx), absDy = Math.abs(dy);

    if (absDx < 10 && absDy < 10 && dt < 200) { rotate(); return; } // tap = rotate
    if (absDx > absDy) {
        if (dx > 20) moveRight(); else moveLeft();
    } else {
        if (dy > 20 && dy > absDx) hardDrop();
        else if (dy < -20) rotate();
    }
    e.preventDefault();
}, {passive: false});
</script>
</body>
</html>