<?php
// views/child/games/maze_runner.php
// YOPY Maze Runner | Category: Strategy / Cognitive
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
    <title>YOPY — Maze Runner</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:   #FFB0D0; --rose-d: #e8789e;
            --violet: #9D3FFF; --mint: #4ECDC4;
            --yellow: #FFD700; --sky: #4AACFF;
            --bg:     #fff5f8; --shadow: 0 8px 24px rgba(232,120,158,.22);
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
        .hud-pill.timer { color: #f59e0b; }
        .hud-pill.timer.urgent { color: #ef4444; animation: tick .5s ease infinite alternate; }
        @keyframes tick { from{transform:scale(1)} to{transform:scale(1.1)} }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-buddy { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #888; }
        .buddy-avatar {
            width: 38px; height: 38px; border-radius: 50%; background: var(--rose);
            display: flex; align-items: center; justify-content: center; font-size: 20px;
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
        #screen-difficulty h1 { font-family: 'Fredoka One', cursive; font-size: 42px; color: var(--rose-d); }
        #screen-difficulty p  { font-size: 15px; color: #888; text-align: center; }
        .difficulty-cards { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: white; border-radius: 20px; padding: 28px 24px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer; border: 3px solid transparent;
            transition: all .25s; min-width: 150px;
        }
        .diff-card:hover  { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon  { font-size: 36px; margin-bottom: 8px; }
        .diff-card .diff-name  { font-family: 'Fredoka One', cursive; font-size: 20px; color: var(--rose-d); margin-bottom: 4px; }
        .diff-card .diff-info  { font-size: 11px; color: #999; line-height: 1.5; }
        .diff-card .diff-badge { margin-top: 8px; padding: 3px 10px; background: var(--rose); border-radius: 999px; font-size: 11px; color: white; font-weight: 700; }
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
            padding: 16px 16px 32px; position: relative; z-index: 1; gap: 16px;
        }

        /* ── Canvas wrapper ── */
        #maze-wrap {
            border-radius: 16px; overflow: hidden;
            box-shadow: var(--shadow), 0 0 0 3px rgba(157,63,255,.15);
            line-height: 0; position: relative;
        }
        #maze-canvas { display: block; touch-action: none; }

        /* ── Victory flash overlay on canvas ── */
        #win-flash {
            position: absolute; inset: 0; border-radius: 16px;
            background: rgba(78,205,196,.35);
            display: none; pointer-events: none;
            animation: winFlash .6s ease forwards;
        }
        @keyframes winFlash { 0%{opacity:0} 40%{opacity:1} 100%{opacity:0} }

        /* ── D-pad ── */
        #dpad {
            display: grid;
            grid-template-columns: repeat(3, 56px);
            grid-template-rows: repeat(2, 56px);
            gap: 5px;
        }
        .dpad-btn {
            width: 56px; height: 56px; border-radius: 14px;
            background: white; border: 2px solid rgba(157,63,255,.2);
            box-shadow: 0 4px 10px rgba(157,63,255,.12);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; cursor: pointer; user-select: none;
            -webkit-tap-highlight-color: transparent;
            transition: background .1s, transform .1s;
        }
        .dpad-btn:active { background: #fdf5ff; transform: scale(.92); }
        .dpad-empty { visibility: hidden; pointer-events: none; }

        /* ── Buttons ── */
        .ctrl-btn {
            font-family: 'Fredoka One', cursive; font-size: 16px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 10px 28px; cursor: pointer;
            box-shadow: 0 4px 14px rgba(255,176,208,.4); transition: all .2s;
        }
        .ctrl-btn:hover { transform: translateY(-2px); }
        .ctrl-btn.hint-btn {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 4px 14px rgba(245,158,11,.35);
        }
        .ctrl-btn.hint-btn.active {
            background: linear-gradient(135deg, #6b7280, #4b5563);
            box-shadow: none;
        }
        .ctrl-btns { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
        #hint-cost {
            font-size: 12px; color: #f59e0b; text-align: center;
            min-height: 18px; font-family: 'Nunito', sans-serif;
        }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,240,246,.93); backdrop-filter: blur(10px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 16px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 72px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 44px; color: var(--rose-d); }
        .result-score  { font-family: 'Fredoka One', cursive; font-size: 32px; color: var(--violet); }
        .result-detail { font-size: 15px; color: #999; }
        .result-btns   { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; margin-top: 4px; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 18px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 12px 36px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-new-maze {
            font-family: 'Fredoka One', cursive; font-size: 18px;
            background: white; color: var(--mint); border: 2px solid var(--mint);
            border-radius: 999px; padding: 12px 36px; cursor: pointer; transition: all .2s;
        }
        .btn-new-maze:hover { background: #f0fdfb; }
        .btn-menu-out {
            font-family: 'Fredoka One', cursive; font-size: 18px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 12px 36px; cursor: pointer; transition: all .2s;
        }
        .btn-menu-out:hover { background: #fdf5ff; }
        .submitting-badge {
            display: none; position: fixed; bottom: 16px; right: 16px;
            background: white; border-radius: 12px; padding: 10px 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08); font-size: 14px; color: #888; z-index: 300;
        }
        .submitting-badge.show { display: block; }

        @keyframes float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        @keyframes bounce { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes wufff  { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
        .wufff-enter { animation: wufff .45s cubic-bezier(.4,0,.2,1) forwards; }
        @media (prefers-reduced-motion: reduce) { .wufff-enter, .buddy-avatar { animation: none; } }
    </style>
</head>
<body>
<canvas id="particles"></canvas>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill timer" id="timer-pill"><span>⏱</span><span id="hud-timer">0s</span></div>
        <div class="hud-pill"><span>Moves</span><span id="hud-moves">0</span></div>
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
    <h1>Maze Runner</h1>
    <p>Find your way from 🔑 to 🏠 — faster = more points!</p>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">10×10 grid<br>Spacious paths</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">15×15 grid<br>Tighter turns</div>
            <div class="diff-badge">×20 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">25×25 grid<br>Dense maze</div>
            <div class="diff-badge">×40 pts</div>
        </div>
        <div class="diff-card" data-diff="extreme" onclick="selectDiff(this,'extreme')">
            <div class="diff-icon">💀</div>
            <div class="diff-name">Extreme</div>
            <div class="diff-info">38×38 grid<br>Expert only!</div>
            <div class="diff-badge">×80 pts</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div id="maze-wrap">
        <canvas id="maze-canvas"></canvas>
        <div id="win-flash"></div>
    </div>
    <div id="dpad">
        <div class="dpad-btn dpad-empty"></div>
        <div class="dpad-btn" onclick="move('n')">▲</div>
        <div class="dpad-btn dpad-empty"></div>
        <div class="dpad-btn" onclick="move('w')">◀</div>
        <div class="dpad-btn" onclick="move('s')">▼</div>
        <div class="dpad-btn" onclick="move('e')">▶</div>
    </div>
    <div class="ctrl-btns">
        <button class="ctrl-btn" onclick="newMaze()">🔀 New Maze</button>
        <button class="ctrl-btn hint-btn" id="hint-btn" onclick="toggleHint()">💡 Hint</button>
    </div>
    <div id="hint-cost"></div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">You escaped!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-new-maze"   onclick="newMaze()">New Maze</button>
        <button class="btn-play-again" onclick="resetToMenu()">Change Difficulty</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>
<script>
// ── PHP values ──
const GAME_ID    = 'maze_runner';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';
const BUDDY_EMOJIS = {joy:'😊',sadness:'😢',anger:'😠',disgust:'🤢',fear:'😨',anxiety:'😰'};
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID]||'😊';

// ── State machine ──
const STATE = {INIT:'INIT', PLAYING:'PLAYING', DONE:'DONE', SAVED:'SAVED'};
let gameState = STATE.INIT;

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:    { size: 10, mult: 10, timeBonus: 300, label: 'Easy'    },
    medium:  { size: 15, mult: 20, timeBonus: 500, label: 'Medium'  },
    hard:    { size: 25, mult: 40, timeBonus: 900, label: 'Hard'    },
    extreme: { size: 38, mult: 80, timeBonus:1800, label: 'Extreme' },
};

// ── Canvas ──
const canvas = document.getElementById('maze-canvas');
const ctx    = canvas.getContext('2d');

// Size canvas to fit screen (square, max 480px)
const MAX_SIZE = Math.min(480, window.innerWidth - 32, window.innerHeight - 200);
canvas.width   = MAX_SIZE;
canvas.height  = MAX_SIZE;

// ── Game state ──
let difficulty  = 'easy';
let mazeGrid    = [];      // [y][x] = {n,s,e,w}
let gridSize    = 10;
let cellSize    = 40;
let playerPos   = {x:0, y:0};
let endPos      = {x:0, y:0};
let moves       = 0;
let elapsed     = 0;
let timerInterval  = null;
let startTimestamp = null;
let serverSessionId = SESSION_ID;
let collector   = null;
let hintPath    = null;   // BFS solution path array or null
let hintShown   = false;  // whether hint overlay is currently visible
let hintUsed    = false;  // whether hint was used this maze (affects score)

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c=>c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start session ──
async function startGame() {
    if (gameState !== STATE.INIT) return;
    try {
        const res = await fetch(`../../../games/maze_runner/maze_runner_backend.php?action=start`, {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({difficulty})
        });
        const d = await res.json();
        if (d.status==='success') serverSessionId = d.data.session_id;
    } catch(e) {}

    collector = (typeof BehaviorCollector!=='undefined')
        ? new BehaviorCollector(GAME_ID) : {record:()=>{},flush:async()=>{}};

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    gameState = STATE.PLAYING;
    buildAndDrawMaze();
    startTimer();
}

// ════════════════════════════════════════════════════
// MAZE GENERATOR — Wilson's Algorithm
// Produces a Uniform Spanning Tree: every possible
// perfect maze is equally likely. No directional bias.
// Method: loop-erased random walks until all cells
// are connected.
// ════════════════════════════════════════════════════
function buildMaze(size) {
    const delta = {n:{y:-1,x:0,op:'s'}, s:{y:1,x:0,op:'n'}, e:{y:0,x:1,op:'w'}, w:{y:0,x:-1,op:'e'}};
    const DIRS  = ['n','s','e','w'];

    // Grid: walls default closed (false = wall present)
    const grid = Array.from({length:size}, () =>
        Array.from({length:size}, () => ({n:false,s:false,e:false,w:false,inMaze:false}))
    );

    const key   = (x,y) => y*size+x;
    const inBounds = (x,y) => x>=0 && x<size && y>=0 && y<size;

    // Seed: add cell (0,0) to the maze
    grid[0][0].inMaze = true;
    let remaining = size*size - 1;

    // Pick an unvisited starting cell for each random walk
    // We iterate through cells in random order for speed
    const allCells = [];
    for (let y=0;y<size;y++) for(let x=0;x<size;x++) if(!(x===0&&y===0)) allCells.push({x,y});
    // Shuffle once so we don't always start walks from the same region
    for(let i=allCells.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[allCells[i],allCells[j]]=[allCells[j],allCells[i]];}

    for (const start of allCells) {
        if (grid[start.y][start.x].inMaze) continue; // already part of maze

        // Loop-erased random walk from start until we hit a maze cell
        const walk = [{x:start.x, y:start.y}];
        const walkDir = new Map(); // key(x,y) -> direction taken LEAVING that cell

        let cur = {x:start.x, y:start.y};
        while (!grid[cur.y][cur.x].inMaze) {
            // Pick a random neighbour
            const d = DIRS[Math.floor(Math.random()*4)];
            const nx = cur.x + delta[d].x;
            const ny = cur.y + delta[d].y;
            if (!inBounds(nx,ny)) continue; // off edge — try again

            walkDir.set(key(cur.x,cur.y), d);

            if (walk.length > 0 && key(nx,ny) !== key(cur.x,cur.y)) {
                // Loop erasure: if we revisit a cell in the walk, erase the loop
                const revisitIdx = walk.findIndex(c => c.x===nx && c.y===ny);
                if (revisitIdx !== -1) {
                    walk.length = revisitIdx + 1; // truncate
                }
            }
            cur = {x:nx, y:ny};
            if (!walk.find(c=>c.x===cur.x&&c.y===cur.y)) walk.push({...cur});
        }

        // Carve the walk into the maze
        for (let i=0;i<walk.length-1;i++) {
            const from = walk[i];
            const d    = walkDir.get(key(from.x,from.y));
            if (!d) continue;
            const to   = {x:from.x+delta[d].x, y:from.y+delta[d].y};
            if (!inBounds(to.x,to.y)) continue;
            grid[from.y][from.x][d]          = true; // open wall from→to
            grid[to.y][to.x][delta[d].op]    = true; // open wall to→from
            grid[to.y][to.x].inMaze          = true;
            remaining--;
        }
        // Mark start cell as in-maze
        grid[walk[0].y][walk[0].x].inMaze = true;
    }

    return grid;
}

// ════════════════════════════════════════════════════
// MAZE SOLVER — Breadth-First Search (BFS)
// Finds the guaranteed shortest path from playerPos
// to endPos through the carved maze passages.
// Returns the path as an array of {x,y} cells,
// or null if unreachable (should never happen in a
// perfect maze).
// ════════════════════════════════════════════════════
function solveMazeBFS(fromPos, toPos) {
    const delta = {n:{y:-1,x:0}, s:{y:1,x:0}, e:{y:0,x:1}, w:{y:0,x:-1}};
    const key   = (x,y) => y*gridSize+x;
    const visited = new Set();
    const parent  = new Map(); // key -> {x,y} parent cell
    const queue   = [{x:fromPos.x, y:fromPos.y}];
    visited.add(key(fromPos.x, fromPos.y));

    while (queue.length > 0) {
        const cur = queue.shift();
        if (cur.x===toPos.x && cur.y===toPos.y) {
            // Reconstruct path
            const path = [];
            let c = cur;
            while (c) {
                path.unshift(c);
                c = parent.get(key(c.x,c.y));
            }
            return path;
        }
        const cell = mazeGrid[cur.y][cur.x];
        for (const d of ['n','s','e','w']) {
            if (!cell[d]) continue; // wall
            const nx = cur.x + delta[d].x;
            const ny = cur.y + delta[d].y;
            const nk = key(nx,ny);
            if (!visited.has(nk)) {
                visited.add(nk);
                parent.set(nk, cur);
                queue.push({x:nx,y:ny});
            }
        }
    }
    return null; // unreachable
}

function buildAndDrawMaze() {
    const cfg  = DIFF_CONFIG[difficulty];
    gridSize   = cfg.size;
    cellSize   = Math.floor(canvas.width / gridSize);
    mazeGrid   = buildMaze(gridSize);

    // Start = top-left, End = bottom-right (or randomised corners)
    const corners = [
        [{x:0,y:0},         {x:gridSize-1, y:gridSize-1}],
        [{x:gridSize-1,y:0},{x:0,          y:gridSize-1}],
        [{x:0,y:gridSize-1},{x:gridSize-1, y:0}],
        [{x:gridSize-1,y:gridSize-1},{x:0, y:0}],
    ];
    const pair  = corners[Math.floor(Math.random()*corners.length)];
    playerPos   = {...pair[0]};
    endPos      = {...pair[1]};
    moves       = 0;
    hintPath    = null;
    hintShown   = false;
    hintUsed    = false;
    document.getElementById('hint-btn').classList.remove('active');
    document.getElementById('hint-btn').textContent = '💡 Hint';
    document.getElementById('hint-cost').textContent = '';
    updateHUD();
    draw();
}

function newMaze() {
    document.getElementById('result-overlay').classList.remove('show');
    stopTimer();
    moves   = 0;
    elapsed = 0;
    updateHUD();
    document.getElementById('timer-pill').classList.remove('urgent');
    buildAndDrawMaze();
    if (gameState !== STATE.PLAYING) gameState = STATE.PLAYING;
    startTimer();
}

// ── Draw ──
function draw() {
    const C = cellSize;
    ctx.fillStyle = '#f8f0ff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Walls
    ctx.strokeStyle = '#7c3aed';
    ctx.lineWidth   = Math.max(1.5, C / 12);
    ctx.lineCap     = 'round';

    for (let y = 0; y < gridSize; y++) {
        for (let x = 0; x < gridSize; x++) {
            const cell = mazeGrid[y][x];
            const px   = x * C, py = y * C;
            if (!cell.n) { ctx.beginPath(); ctx.moveTo(px,   py);   ctx.lineTo(px+C, py);   ctx.stroke(); }
            if (!cell.s) { ctx.beginPath(); ctx.moveTo(px,   py+C); ctx.lineTo(px+C, py+C); ctx.stroke(); }
            if (!cell.w) { ctx.beginPath(); ctx.moveTo(px,   py);   ctx.lineTo(px,   py+C); ctx.stroke(); }
            if (!cell.e) { ctx.beginPath(); ctx.moveTo(px+C, py);   ctx.lineTo(px+C, py+C); ctx.stroke(); }
        }
    }

    // End cell highlight
    ctx.fillStyle = 'rgba(78,205,196,.25)';
    ctx.fillRect(endPos.x*C+1, endPos.y*C+1, C-2, C-2);

    // Path trail (very faint)
    // ── Solution path overlay (BFS hint) ──
    if (hintShown && hintPath) {
        // Draw path from current player pos segment onward
        const playerKey = playerPos.y * gridSize + playerPos.x;
        let inPath = false;
        ctx.fillStyle = 'rgba(245,158,11,.22)';
        for (const cell of hintPath) {
            if (cell.x===playerPos.x && cell.y===playerPos.y) inPath = true;
            if (!inPath) continue;
            if (cell.x===endPos.x && cell.y===endPos.y) break;
            ctx.beginPath();
            ctx.arc(cell.x*C + C/2, cell.y*C + C/2, Math.max(3, C*0.18), 0, Math.PI*2);
            ctx.fill();
        }
        // Draw direction arrows along path
        ctx.strokeStyle = 'rgba(245,158,11,.55)';
        ctx.lineWidth   = Math.max(1.5, C*0.1);
        ctx.setLineDash([Math.max(3,C*0.15), Math.max(3,C*0.15)]);
        ctx.beginPath();
        let started = false;
        for (const cell of hintPath) {
            if (cell.x===playerPos.x && cell.y===playerPos.y) started = true;
            if (!started) continue;
            const px2 = cell.x*C + C/2, py2 = cell.y*C + C/2;
            if (!started) ctx.moveTo(px2,py2);
            else started ? ctx.lineTo(px2,py2) : ctx.moveTo(px2,py2);
        }
        ctx.stroke();
        ctx.setLineDash([]);
    }

    // End emoji 🏠 — draw at full opacity with a white glow behind it
    const eFontSize = Math.max(12, Math.floor(C * 0.82));
    ctx.font        = `${eFontSize}px serif`;
    ctx.textAlign   = 'center';
    ctx.textBaseline= 'middle';

    // Bright backing circle so emoji pops against any wall colour
    ctx.globalAlpha = 0.9;
    ctx.fillStyle   = 'rgba(255,255,255,0.85)';
    ctx.beginPath();
    ctx.arc(endPos.x*C + C/2, endPos.y*C + C/2, C*0.44, 0, Math.PI*2);
    ctx.fill();
    ctx.globalAlpha = 1;
    ctx.fillText('🏠', endPos.x*C + C/2, endPos.y*C + C/2);

    // Player emoji 🔑
    ctx.globalAlpha = 0.9;
    ctx.fillStyle   = 'rgba(255,255,255,0.85)';
    ctx.beginPath();
    ctx.arc(playerPos.x*C + C/2, playerPos.y*C + C/2, C*0.44, 0, Math.PI*2);
    ctx.fill();
    ctx.globalAlpha = 1;
    ctx.fillText('🔑', playerPos.x*C + C/2, playerPos.y*C + C/2);
}

// ── Toggle hint ──
function toggleHint() {
    if (gameState !== STATE.PLAYING) return;

    if (hintShown) {
        // Hide hint
        hintShown = false;
        document.getElementById('hint-btn').classList.remove('active');
        document.getElementById('hint-btn').textContent = '💡 Hint';
        document.getElementById('hint-cost').textContent = '';
        draw();
        return;
    }

    // Compute BFS solution if not yet done
    if (!hintPath) {
        hintPath = solveMazeBFS(playerPos, endPos);
    } else {
        // Recompute from current player position
        hintPath = solveMazeBFS(playerPos, endPos);
    }

    if (!hintPath) return; // shouldn't happen in perfect maze

    hintShown = true;
    hintUsed  = true;
    document.getElementById('hint-btn').classList.add('active');
    document.getElementById('hint-btn').textContent = '🙈 Hide';
    document.getElementById('hint-cost').textContent = '⚠️ Hint used — score ×0.3';
    draw();
}

// ── Move ──
function move(dir) {
    if (gameState !== STATE.PLAYING) return;
    const cell = mazeGrid[playerPos.y][playerPos.x];
    if (!cell[dir]) return; // wall

    const delta = {n:{y:-1,x:0}, s:{y:1,x:0}, e:{y:0,x:1}, w:{y:0,x:-1}};
    playerPos.x += delta[dir].x;
    playerPos.y += delta[dir].y;
    moves++;
    updateHUD();
    if (collector) collector.record('action_times', Date.now());

    // Re-compute BFS from new position if hint is active
    if (hintShown) hintPath = solveMazeBFS(playerPos, endPos);
    draw();

    if (playerPos.x===endPos.x && playerPos.y===endPos.y) {
        setTimeout(()=>endGame(), 200);
        // Flash
        const flash = document.getElementById('win-flash');
        flash.style.display = 'block';
        setTimeout(()=>{ flash.style.display='none'; }, 700);
    }
}

// ── Keyboard ──
window.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    const map = {ArrowUp:'n', ArrowDown:'s', ArrowLeft:'w', ArrowRight:'e',
                 w:'n', s:'s', a:'w', d:'e', W:'n', S:'s', A:'w', D:'e'};
    if (map[e.key]) { e.preventDefault(); move(map[e.key]); }
});

// ── Touch swipe ──
let tx=0, ty=0;
canvas.addEventListener('touchstart', e => { tx=e.touches[0].clientX; ty=e.touches[0].clientY; e.preventDefault(); }, {passive:false});
canvas.addEventListener('touchend', e => {
    if (gameState!==STATE.PLAYING) return;
    const dx = e.changedTouches[0].clientX - tx;
    const dy = e.changedTouches[0].clientY - ty;
    if (Math.abs(dx) < 10 && Math.abs(dy) < 10) return;
    if (Math.abs(dx) > Math.abs(dy)) { move(dx>0?'e':'w'); } else { move(dy>0?'s':'n'); }
    e.preventDefault();
}, {passive:false});

// ── Timer ──
function startTimer() {
    stopTimer();
    elapsed = 0;
    startTimestamp = Date.now();
    timerInterval = setInterval(()=>{
        elapsed = Math.floor((Date.now()-startTimestamp)/1000);
        document.getElementById('hud-timer').textContent = elapsed+'s';
        if (elapsed >= 60) document.getElementById('timer-pill').classList.add('urgent');
    }, 500);
}
function stopTimer() { clearInterval(timerInterval); }

// ── HUD ──
function updateHUD() {
    document.getElementById('hud-moves').textContent = moves;
}

// ── Score ──
function calcScore() {
    const cfg   = DIFF_CONFIG[difficulty];
    const bonus = Math.max(0, cfg.timeBonus - elapsed * 3);
    const movePenalty = Math.max(0, (moves - gridSize * 2) * 2);
    const raw = Math.max(0, Math.round((bonus - movePenalty) * cfg.mult / 10));
    // Hint penalty: using the solver reduces score to 30%
    return hintUsed ? Math.round(raw * 0.3) : raw;
}

// ── End game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    stopTimer();
    if (collector) await collector.flush();

    const score = calcScore();
    const cfg   = DIFF_CONFIG[difficulty];

    let emoji, title;
    if      (elapsed < 30)  { emoji='🏆'; title='Lightning Fast!'; }
    else if (elapsed < 60)  { emoji='🎉'; title='You escaped!'; }
    else if (elapsed < 120) { emoji='👍'; title='Made it!'; }
    else                    { emoji='😅'; title='Finally free!'; }

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-title').textContent        = title;
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `${elapsed}s · ${moves} move${moves!==1?'s':''} · ${cfg.label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, Math.max(3, elapsed));
    gameState = STATE.SAVED;
}

// ── Submit ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/maze_runner/maze_runner_backend.php?action=score`, {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({session_id:serverSessionId, points, completion_time:completionTime, difficulty})
        });
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

// ── Navigation ──
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display       = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    stopTimer();
    document.getElementById('timer-pill').classList.remove('urgent');
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Particle canvas ──
(function particles() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];
    function resize() { c.width=window.innerWidth; c.height=window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i=0;i<40;i++) pts.push({
        px:Math.random()*c.width, py:Math.random()*c.height,
        r:Math.random()*3+1, vx:(Math.random()-.5)*.4, vy:(Math.random()-.5)*.4,
        col:COLORS[Math.floor(Math.random()*COLORS.length)],
    });
    function draw() {
        x.clearRect(0,0,c.width,c.height);
        pts.forEach(p=>{
            x.beginPath(); x.arc(p.px,p.py,p.r,0,Math.PI*2);
            x.fillStyle=p.col+'55'; x.fill();
            p.px+=p.vx; p.py+=p.vy;
            if(p.px<0||p.px>c.width)  p.vx*=-1;
            if(p.py<0||p.py>c.height) p.vy*=-1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>