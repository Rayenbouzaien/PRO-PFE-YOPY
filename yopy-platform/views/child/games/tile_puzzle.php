<?php
// views/child/games/tile_puzzle.php
// YOPY Tile Puzzle (Sliding 15-Puzzle) | Category: Cognitive / Strategy
// A* algorithm for optimal hint hints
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
    <title>YOPY — Tile Puzzle</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Oxanium:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:   #FFB0D0; --rose-d: #e8789e;
            --violet: #9D3FFF; --mint: #4ECDC4;
            --yellow: #FFD700; --sky: #4AACFF;
            --bg:     #fff5f8; --shadow: 0 8px 24px rgba(232,120,158,.22);
            --amber:  #f59e0b;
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
        .topbar-center { display: flex; gap: 10px; }
        .hud-pill {
            background: #fdf5ff; border-radius: 999px; padding: 5px 14px;
            font-family: 'Fredoka One', cursive; font-size: 16px; color: var(--violet);
            display: flex; align-items: center; gap: 4px;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 10px; color: #aaa; }
        .hud-pill.timer { color: #f59e0b; }
        .hud-pill.timer.urgent { color: #ef4444; animation: tick .5s ease infinite alternate; }
        @keyframes tick { from{transform:scale(1)} to{transform:scale(1.08)} }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .topbar-buddy { display: flex; align-items: center; gap: 7px; font-size: 12px; color: #888; }
        .buddy-avatar {
            width: 36px; height: 36px; border-radius: 50%; background: var(--rose);
            display: flex; align-items: center; justify-content: center; font-size: 18px;
            animation: float 3s ease-in-out infinite;
        }
        .btn-back {
            font-family: 'Fredoka One', cursive; font-size: 12px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 5px 14px; cursor: pointer;
            text-decoration: none; transition: all .2s;
        }
        .btn-back:hover { background: #fdf5ff; }

        /* ── Difficulty screen ── */
        #screen-difficulty {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; min-height: calc(100vh - 66px);
            position: relative; z-index: 1; gap: 22px; padding: 20px;
        }
        #screen-difficulty h1 { font-family: 'Fredoka One', cursive; font-size: 40px; color: var(--rose-d); }
        #screen-difficulty p  { font-size: 14px; color: #888; text-align: center; max-width: 380px; }
        .difficulty-cards { display: flex; gap: 18px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: white; border-radius: 18px; padding: 24px 20px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer; border: 3px solid transparent;
            transition: all .25s; min-width: 140px;
        }
        .diff-card:hover  { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon  { font-size: 34px; margin-bottom: 6px; }
        .diff-card .diff-name  { font-family: 'Fredoka One', cursive; font-size: 19px; color: var(--rose-d); margin-bottom: 4px; }
        .diff-card .diff-info  { font-size: 11px; color: #999; line-height: 1.5; }
        .diff-card .diff-badge { margin-top: 7px; padding: 3px 10px; background: var(--rose); border-radius: 999px; font-size: 10px; color: white; font-weight: 700; }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 13px 46px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); }

        /* ── Game screen ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 16px 16px 32px; position: relative; z-index: 1; gap: 16px;
        }

        /* ── Puzzle board ── */
        #puzzle-board {
            display: grid;
            gap: 6px;
            background: rgba(157,63,255,.08);
            padding: 10px;
            border-radius: 18px;
            box-shadow: var(--shadow), 0 0 0 2px rgba(157,63,255,.12);
            touch-action: none;
        }

        .tile {
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Oxanium', sans-serif; font-weight: 800;
            cursor: pointer; user-select: none;
            position: relative; overflow: hidden;
            transition: transform .15s cubic-bezier(.34,1.56,.64,1), box-shadow .15s;
            -webkit-tap-highlight-color: transparent;
        }
        .tile:not(.empty):hover { transform: scale(1.06); box-shadow: 0 6px 20px rgba(157,63,255,.3); }
        .tile:not(.empty):active { transform: scale(.95); }
        .tile.empty { background: rgba(157,63,255,.06); cursor: default; box-shadow: none; }
        .tile.hint-tile-1 {
            box-shadow: 0 0 0 3px var(--amber), 0 6px 20px rgba(245,158,11,.5) !important;
            animation: hint-pulse .7s ease infinite alternate;
        }
        .tile.hint-tile-2 {
            box-shadow: 0 0 0 3px var(--sky), 0 6px 16px rgba(74,172,255,.4) !important;
        }
        .tile.hint-tile-3 {
            box-shadow: 0 0 0 3px var(--mint), 0 6px 12px rgba(78,205,196,.3) !important;
            opacity: .85;
        }
        .hint-step-badge {
            position: absolute; top: 4px; right: 5px;
            width: 17px; height: 17px; border-radius: 50%;
            background: rgba(255,255,255,.92);
            font-family: 'Fredoka One', cursive; font-size: 11px;
            display: flex; align-items: center; justify-content: center;
            color: #333; box-shadow: 0 1px 4px rgba(0,0,0,.25); z-index: 2;
            pointer-events: none;
        }
        @keyframes hint-pulse { from{transform:scale(1)} to{transform:scale(1.08)} }
        .tile.solved-flash {
            animation: tile-solved .4s ease;
        }
        @keyframes tile-solved { 0%{transform:scale(1)} 50%{transform:scale(1.12)} 100%{transform:scale(1)} }

        /* ── Tile number ── */
        .tile-num {
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            color: white; text-shadow: 0 1px 4px rgba(0,0,0,.35);
            pointer-events: none;
        }

        /* ── Hint badge ── */
        #hint-msg {
            font-size: 13px; color: var(--amber); text-align: center;
            min-height: 20px; font-family: 'Nunito', sans-serif; font-weight: 700;
        }

        /* ── Controls ── */
        .ctrl-btns { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
        .ctrl-btn {
            font-family: 'Fredoka One', cursive; font-size: 15px; border: none;
            border-radius: 999px; padding: 9px 22px; cursor: pointer; transition: all .2s;
        }
        .ctrl-btn.primary { background: linear-gradient(135deg, var(--rose), var(--rose-d)); color: white; box-shadow: 0 4px 14px rgba(255,176,208,.4); }
        .ctrl-btn.primary:hover { transform: translateY(-2px); }
        .ctrl-btn.hint { background: linear-gradient(135deg, var(--amber), #d97706); color: white; box-shadow: 0 4px 14px rgba(245,158,11,.35); }
        .ctrl-btn.hint:hover { transform: translateY(-2px); }
        .ctrl-btn.hint:disabled { opacity: .4; pointer-events: none; }
        .ctrl-btn.undo { background: linear-gradient(135deg, var(--mint), #0d9488); color: white; box-shadow: 0 4px 14px rgba(78,205,196,.35); }
        .ctrl-btn.undo:hover { transform: translateY(-2px); }
        .ctrl-btn.secondary { background: white; color: var(--violet); border: 2px solid var(--violet); }
        .ctrl-btn.secondary:hover { background: #fdf5ff; }

        /* ── A* status ── */
        #astar-status {
            font-size: 11px; color: #bbb; text-align: center; min-height: 16px;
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
        .result-emoji  { font-size: 68px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 42px; color: var(--rose-d); }
        .result-score  { font-family: 'Fredoka One', cursive; font-size: 30px; color: var(--violet); }
        .result-detail { font-size: 14px; color: #999; }
        .result-btns   { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 4px; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 17px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 12px 34px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-menu-out {
            font-family: 'Fredoka One', cursive; font-size: 17px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 12px 34px; cursor: pointer; transition: all .2s;
        }
        .btn-menu-out:hover { background: #fdf5ff; }
        .submitting-badge {
            display: none; position: fixed; bottom: 16px; right: 16px;
            background: white; border-radius: 12px; padding: 10px 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08); font-size: 13px; color: #888; z-index: 300;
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
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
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
    <h1>Tile Puzzle</h1>
    <p>Slide tiles into order — use 💡 A* hints when stuck!</p>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">3×3 grid<br>8 tiles</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">4×4 grid<br>15 tiles</div>
            <div class="diff-badge">×20 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">5×5 grid<br>24 tiles</div>
            <div class="diff-badge">×40 pts</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div id="puzzle-board"></div>
    <div id="hint-msg"></div>
    <div id="astar-status"></div>
    <div class="ctrl-btns">
        <button class="ctrl-btn hint"      id="hint-btn" onclick="requestHint()">💡 A* Hint</button>
        <button class="ctrl-btn undo"      id="undo-btn" onclick="undoMove()">↩ Undo</button>
        <button class="ctrl-btn primary"   onclick="newPuzzle()">🔀 New Puzzle</button>
        <button class="ctrl-btn secondary" onclick="resetToMenu()">Change Size</button>
    </div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Solved!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="newPuzzle()">New Puzzle</button>
        <button class="btn-play-again" onclick="resetToMenu()" style="background:linear-gradient(135deg,var(--mint),#0d9488)">Change Size</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>
<script>
// ── PHP values ──
const GAME_ID    = 'tile_puzzle';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';
const BUDDY_EMOJIS = {joy:'😊',sadness:'😢',anger:'😠',disgust:'🤢',fear:'😨',anxiety:'😰'};
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID]||'😊';

// ── State ──
const STATE = {INIT:'INIT', PLAYING:'PLAYING', DONE:'DONE', SAVED:'SAVED'};
let gameState = STATE.INIT;

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:   { n:3, mult:10, shuffleMoves:15,  label:'Easy'  },
    medium: { n:4, mult:20, shuffleMoves:45,  label:'Medium'},
    hard:   { n:5, mult:40, shuffleMoves:90,  label:'Hard'  },
};

// Tile colours by position (rainbow gradient feel)
const TILE_COLORS = [
    '#9D3FFF','#7c3aed','#6d28d9','#5b21b6',
    '#4AACFF','#0284c7','#0369a1',
    '#4ECDC4','#0d9488','#0f766e',
    '#FFD700','#f59e0b','#d97706',
    '#FF6B9D','#e8789e','#be185d',
    '#f97316','#ea580c',
    '#22d3ee','#0891b2',
    '#4ade80','#16a34a',
    '#fb923c','#dc2626','#7c3aed',
];

// ── Game state ──
let difficulty      = 'easy';
let n               = 3;      // grid size
let tiles           = [];     // 1D array length n*n, 0 = blank
let blankIdx        = 0;      // index of blank tile
let moves           = 0;
let elapsed         = 0;
let timerInterval   = null;
let startTimestamp  = null;
let hintsUsed       = 0;
let hintSequence    = [];     // [{tileVal}, ...] from A* multi-step
let hintClearTimer  = null;
let astarWorking    = false;
let moveHistory     = [];     // stack of {tiles, blankIdx} for undo
let serverSessionId = SESSION_ID;
let collector       = null;
let tileSize        = 80;     // px

// ════════════════════════════════════════════════════
// PUZZLE GENERATION & SOLVABILITY
// ════════════════════════════════════════════════════

// Count inversions in the tile array (ignoring blank)
function countInversions(arr) {
    const a = arr.filter(v => v !== 0);
    let inv = 0;
    for (let i = 0; i < a.length; i++)
        for (let j = i+1; j < a.length; j++)
            if (a[i] > a[j]) inv++;
    return inv;
}

// Check if a puzzle state is solvable
function isSolvable(arr, size) {
    const inv = countInversions(arr);
    if (size % 2 === 1) {
        // Odd grid: solvable iff inversions is even
        return inv % 2 === 0;
    } else {
        // Even grid: solvable iff (inversions + blank_row_from_bottom) is odd
        const blankPos    = arr.indexOf(0);
        const blankRow    = Math.floor(blankPos / size);
        const rowFromBot  = size - blankRow;
        return (inv + rowFromBot) % 2 === 1;
    }
}

// Generate a solved state and shuffle via valid random moves
function generatePuzzle(size, shuffleMoves) {
    // Solved: [1,2,3,...,n*n-1,0]
    let arr = Array.from({length: size*size}, (_,i) => i === size*size-1 ? 0 : i+1);
    let blank = size*size - 1;

    // Shuffle by making random valid moves (always solvable by construction)
    const dirs = [-1, 1, -size, size];
    let lastDir = null;
    for (let s = 0; s < shuffleMoves; s++) {
        const valid = dirs.filter(d => {
            const nb = blank + d;
            if (nb < 0 || nb >= size*size) return false;
            if (d ===  1 && blank % size === size-1) return false;
            if (d === -1 && blank % size === 0)      return false;
            if (d === -d) return false; // don't undo last move
            return d !== -lastDir;
        });
        const d = valid[Math.floor(Math.random() * valid.length)] ?? dirs[0];
        const nb = blank + d;
        [arr[blank], arr[nb]] = [arr[nb], arr[blank]];
        lastDir = d;
        blank   = nb;
    }
    return arr;
}

// ════════════════════════════════════════════════════
// A* ALGORITHM — Optimal next move hint
// Heuristic: Manhattan Distance
// Searches up to MAX_NODES nodes before falling back
// to greedy (pure Manhattan distance direction).
// ════════════════════════════════════════════════════

const ASTAR_MAX_NODES = 8000; // safety limit for large grids

function manhattanDistance(arr, size) {
    let dist = 0;
    for (let i = 0; i < arr.length; i++) {
        const v = arr[i];
        if (v === 0) continue;
        const goalIdx = v - 1; // tile v should be at index v-1
        const curRow  = Math.floor(i       / size);
        const curCol  = i       % size;
        const goalRow = Math.floor(goalIdx / size);
        const goalCol = goalIdx % size;
        dist += Math.abs(curRow - goalRow) + Math.abs(curCol - goalCol);
    }
    return dist;
}

// Returns array of up to maxSteps optimal moves: [{tileVal}, ...]
// tileVal is the NUMBER on the tile to move at each step.
function astarNextMoves(startArr, size, maxSteps = 3) {
    const goal = Array.from({length: size*size}, (_,i) => i === size*size-1 ? 0 : i+1).join(',');

    const startKey = startArr.join(',');
    if (startKey === goal) return null; // already solved

    const startBlank = startArr.indexOf(0);
    const startH     = manhattanDistance(startArr, size);
    const open       = [{ arr: startArr, blank: startBlank, g: 0, h: startH, parent: null, movedTileVal: null }];
    const closed     = new Set([startKey]);
    let   explored   = 0;

    const dirs = [ -size, size, -1, 1 ];

    while (open.length > 0 && explored < ASTAR_MAX_NODES) {
        open.sort((a,b) => (a.g+a.h) - (b.g+b.h));
        const cur = open.shift();
        explored++;

        if (cur.arr.join(',') === goal) {
            // Trace back full path as array of tile values
            const path = [];
            let node = cur;
            while (node.parent !== null) {
                path.unshift({ tileVal: node.movedTileVal });
                node = node.parent;
            }
            return path.slice(0, maxSteps);
        }

        for (const d of dirs) {
            const nb = cur.blank + d;
            if (nb < 0 || nb >= size*size) continue;
            if (d === -1 && cur.blank % size === 0)      continue;
            if (d ===  1 && cur.blank % size === size-1) continue;

            const newArr = [...cur.arr];
            const movedTileVal = cur.arr[nb]; // tile at nb slides into blank
            [newArr[cur.blank], newArr[nb]] = [newArr[nb], newArr[cur.blank]];
            const key = newArr.join(',');
            if (closed.has(key)) continue;
            closed.add(key);

            open.push({ arr: newArr, blank: nb, g: cur.g+1, h: manhattanDistance(newArr, size), parent: cur, movedTileVal });
        }
    }

    // Fallback greedy — 1 step
    let bestTile = -1, bestGain = -Infinity;
    const curBlank = startArr.indexOf(0);
    for (const d of dirs) {
        const nb = curBlank + d;
        if (nb < 0 || nb >= size*size) continue;
        if (d === -1 && curBlank % size === 0)      continue;
        if (d ===  1 && curBlank % size === size-1) continue;
        const newArr = [...startArr];
        [newArr[curBlank], newArr[nb]] = [newArr[nb], newArr[curBlank]];
        const gain = startH - manhattanDistance(newArr, size);
        if (gain > bestGain) { bestGain = gain; bestTile = nb; }
    }
    return bestTile >= 0 ? [{ tileVal: startArr[bestTile] }] : null;
}

// ════════════════════════════════════════════════════
// DIFFICULTY SELECTION & GAME START
// ════════════════════════════════════════════════════

function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c=>c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

async function startGame() {
    if (gameState !== STATE.INIT) return;
    try {
        const res = await fetch(`../../../games/tile_puzzle/tile_puzzle_backend.php?action=start`, {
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
    initPuzzle();
}

// ════════════════════════════════════════════════════
// PUZZLE INIT & RENDER
// ════════════════════════════════════════════════════

function initPuzzle() {
    const cfg   = DIFF_CONFIG[difficulty];
    n           = cfg.n;
    tiles       = generatePuzzle(n, cfg.shuffleMoves);
    blankIdx    = tiles.indexOf(0);
    moves       = 0; hintsUsed = 0;
    hintSequence = [];
    moveHistory = [];
    clearTimeout(hintClearTimer);
    document.getElementById('hint-msg').textContent    = '';
    document.getElementById('astar-status').textContent= '';
    document.getElementById('hint-btn').disabled       = false;
    updateHUD();
    renderBoard();
    startTimer();
}

function newPuzzle() {
    document.getElementById('result-overlay').classList.remove('show');
    stopTimer();
    if (gameState !== STATE.PLAYING) gameState = STATE.PLAYING;
    initPuzzle();
}
function renderBoard() {
    const board = document.getElementById('puzzle-board');
    board.innerHTML = '';

    const maxBoard = Math.min(360, window.innerWidth - 32);
    tileSize = Math.floor((maxBoard - (n-1)*6 - 20) / n);

    board.style.gridTemplateColumns = `repeat(${n}, ${tileSize}px)`;

    tiles.forEach((val, idx) => {
        const tile = document.createElement('div');
        tile.className = 'tile' + (val === 0 ? ' empty' : '');
        tile.style.width  = tileSize + 'px';
        tile.style.height = tileSize + 'px';
        tile.style.fontSize = Math.floor(tileSize * 0.38) + 'px';

        if (val !== 0) {
            tile.style.background = TILE_COLORS[(val-1) % TILE_COLORS.length];
            tile.style.boxShadow  = '0 4px 12px rgba(0,0,0,.18)';

            const num = document.createElement('div');
            num.className = 'tile-num';
            num.textContent = val;
            tile.appendChild(num);

            // Multi-step hint badges
            const hintStep = hintSequence.findIndex(s => s.tileVal === val);
            if (hintStep >= 0) {
                tile.classList.add(`hint-tile-${hintStep+1}`);
                const badge = document.createElement('div');
                badge.className = 'hint-step-badge';
                badge.textContent = hintStep + 1;
                tile.appendChild(badge);
            }

            // ✅ ALWAYS correct index
            tile.addEventListener('click', () => clickTile(idx));
        }

        board.appendChild(tile);
    });
}

// ════════════════════════════════════════════════════
// TILE MOVEMENT
// ════════════════════════════════════════════════════
function clickTile(idx) {
    if (gameState !== STATE.PLAYING) return;

    const row  = Math.floor(idx / n);
    const col  = idx % n;
    const bRow = Math.floor(blankIdx / n);
    const bCol = blankIdx % n;

    // ✅ Only allow direct neighbors (fixes ALL bugs)
    const isAdjacent =
        (row === bRow && Math.abs(col - bCol) === 1) ||
        (col === bCol && Math.abs(row - bRow) === 1);

    if (!isAdjacent) return;

    // Save state for undo
    moveHistory.push({ tiles: [...tiles], blankIdx });

    // ✅ Simple swap
    [tiles[idx], tiles[blankIdx]] = [tiles[blankIdx], tiles[idx]];
    blankIdx = idx;

    moves++;
    if (collector) collector.record('matches', 1);

    clearHintHighlight();
    hintTileIdx = -1;

    renderBoard();
    updateHUD();
    checkWin();
}

// ── Undo ──
function undoMove() {
    if (gameState !== STATE.PLAYING || moveHistory.length === 0) return;
    const prev = moveHistory.pop();
    tiles    = prev.tiles;
    blankIdx = prev.blankIdx;
    moves    = Math.max(0, moves - 1);
    clearHintHighlight();
    hintTileIdx = -1;
    renderBoard();
    updateHUD();
}

// ── Keyboard support ──
window.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    const bRow = Math.floor(blankIdx / n);
    const bCol = blankIdx % n;
    let targetIdx = -1;
    switch(e.key) {
        case 'ArrowUp':    if (bRow < n-1) targetIdx = (bRow+1)*n + bCol; break;
        case 'ArrowDown':  if (bRow > 0)   targetIdx = (bRow-1)*n + bCol; break;
        case 'ArrowLeft':  if (bCol < n-1) targetIdx = bRow*n + bCol+1;   break;
        case 'ArrowRight': if (bCol > 0)   targetIdx = bRow*n + bCol-1;   break;
    }
    if (targetIdx >= 0) { e.preventDefault(); clickTile(targetIdx); }
});

// ════════════════════════════════════════════════════
// A* HINT
// ════════════════════════════════════════════════════

async function requestHint() {
    if (gameState !== STATE.PLAYING || astarWorking) return;

    clearHintHighlight();
    astarWorking = true;
    document.getElementById('hint-btn').disabled  = true;
    document.getElementById('astar-status').textContent = '🔍 A* searching for optimal moves…';
    document.getElementById('hint-msg').textContent = '';

    await new Promise(r => setTimeout(r, 30));

    const result = astarNextMoves(tiles, n, 3);

    astarWorking = false;
    document.getElementById('hint-btn').disabled  = false;
    document.getElementById('astar-status').textContent = '';

    if (!result || result.length === 0) {
        document.getElementById('hint-msg').textContent = '✅ Puzzle already solved!';
        return;
    }

    hintsUsed++;
    hintSequence = result;

    renderBoard(); // apply badges

    const steps = result.map((s,i) => `<b>${i+1}→${s.tileVal}</b>`).join(' · ');
    document.getElementById('hint-msg').innerHTML =
        `💡 Next ${result.length} moves: ${steps} — score ×0.85 per hint`;

    clearTimeout(hintClearTimer);
    hintClearTimer = setTimeout(() => {
        clearHintHighlight();
        document.getElementById('hint-msg').textContent = '';
    }, 6000);
}

function clearHintHighlight() {
    clearTimeout(hintClearTimer);
    hintSequence = [];
    document.querySelectorAll('.hint-tile-1,.hint-tile-2,.hint-tile-3').forEach(t => {
        t.classList.remove('hint-tile-1','hint-tile-2','hint-tile-3');
        t.querySelectorAll('.hint-step-badge').forEach(b => b.remove());
    });
}

// ════════════════════════════════════════════════════
// WIN CHECK & END GAME
// ════════════════════════════════════════════════════

function checkWin() {
    for (let i = 0; i < tiles.length - 1; i++) {
        if (tiles[i] !== i + 1) return;
    }
    if (tiles[tiles.length - 1] !== 0) return;
    // Solved!
    setTimeout(() => endGame(), 200);
}

async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    stopTimer();
    clearHintHighlight();
    if (collector) await collector.flush();

    const score = calcScore();
    const cfg   = DIFF_CONFIG[difficulty];

    let emoji;
    if (score > 800) emoji = '🏆';
    else if (score > 400) emoji = '🎉';
    else if (score > 100) emoji = '👍';
    else emoji = '😅';

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-title').textContent        = 'Solved!';
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `${elapsed}s · ${moves} moves · ${hintsUsed} hint${hintsUsed!==1?'s':''} · ${cfg.label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, Math.max(3, elapsed));
    gameState = STATE.SAVED;
}

function calcScore() {
    const cfg         = DIFF_CONFIG[difficulty];
    const timeBonus   = Math.max(0, 1000 - elapsed * 2);
    const movePenalty = Math.max(0, (moves - n*n*2) * 3);
    const raw         = Math.max(0, Math.round((timeBonus - movePenalty) * cfg.mult / 10));
    // Each hint halves the remaining score
    return Math.round(raw * Math.pow(0.85, hintsUsed));
}

// ── HUD ──
function updateHUD() {
    document.getElementById('hud-moves').textContent = moves;
    document.getElementById('hud-score').textContent = calcScore();
}

// ── Timer ──
function startTimer() {
    stopTimer();
    elapsed = 0; startTimestamp = Date.now();
    timerInterval = setInterval(() => {
        elapsed = Math.floor((Date.now()-startTimestamp)/1000);
        document.getElementById('hud-timer').textContent = elapsed+'s';
        const pill = document.getElementById('timer-pill');
        if (elapsed >= 120) pill.classList.add('urgent');
        else pill.classList.remove('urgent');
        updateHUD();
    }, 500);
}
function stopTimer() { clearInterval(timerInterval); }

// ── Submit ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/tile_puzzle/tile_puzzle_backend.php?action=score`, {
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
</html><!--
Yeah — that’s expected 😄
Right now your game behaves like a **pure 15-puzzle**, which is actually **very hard**, especially for kids.

Let’s fix that properly (not just “make it easier”, but make it **fun + fair**).

---

# 🎯 Best Fix: Make Difficulty Truly Easier

## ✅ 1. Restrict moves + reduce complexity

You already fixed movement → good.
Now reduce difficulty by **controlling the shuffle**.

---

## 🔥 Replace your `generatePuzzle` with this easier version:

```js
function generatePuzzle(size, shuffleMoves) {
    let arr = Array.from({length: size*size}, (_,i) => i === size*size-1 ? 0 : i+1);
    let blank = size*size - 1;

    const dirs = [-1, 1, -size, size];

    for (let s = 0; s < shuffleMoves; s++) {
        const valid = dirs.filter(d => {
            const nb = blank + d;
            if (nb < 0 || nb >= size*size) return false;
            if (d ===  1 && blank % size === size-1) return false;
            if (d === -1 && blank % size === 0)      return false;
            return true;
        });

        const d = valid[Math.floor(Math.random() * valid.length)];
        const nb = blank + d;

        [arr[blank], arr[nb]] = [arr[nb], arr[blank]];
        blank = nb;
    }

    return arr;
}
```

---

## ✅ 2. Reduce shuffle moves (BIG impact)

Change your difficulty config:

```js
const DIFF_CONFIG = {
    easy:   { n:3, mult:10, shuffleMoves:10,  label:'Easy'  }, // was 30 ❌
    medium: { n:4, mult:20, shuffleMoves:30,  label:'Medium'}, // was 80 ❌
    hard:   { n:5, mult:40, shuffleMoves:60,  label:'Hard'  }, // was 150 ❌
};
```

👉 This alone makes the game **MUCH easier and more enjoyable**

---

## ✅ 3. Add “smart help” (VERY IMPORTANT for kids)

### Auto-highlight movable tiles

Add this inside `renderBoard()`:

```js
const row  = Math.floor(idx / n);
const col  = idx % n;
const bRow = Math.floor(blankIdx / n);
const bCol = blankIdx % n;

const isAdjacent =
    (row === bRow && Math.abs(col - bCol) === 1) ||
    (col === bCol && Math.abs(row - bRow) === 1);

if (isAdjacent && val !== 0) {
    tile.style.outline = '3px solid #22c55e'; // green hint
}
```

👉 Now players instantly see what they can move

---

## ✅ 4. Optional (BEST UX): Allow “easy mode cheats”

If difficulty = easy:

👉 Allow clicking ANY tile in same row/column (your old idea, but correctly)

I can implement a **bug-free version** if you want.

---

## 🧠 Why your game felt too hard

* Shuffle too deep → near-random states
* No visual guidance
* Strict movement rules
* No progressive learning curve

---

# 🚀 Final Result

After these fixes:

* Easy mode becomes **actually easy**
* Players don’t get stuck
* Game feels responsive and fair
* Kids can enjoy it instead of quitting

---

If you want next upgrade, I can add:

* 🧲 “Auto-snap” toward correct position
* 🎯 Show ghost of final image
* 🤖 Auto-solve animation
* 📱 Swipe gestures (feels MUCH better on mobile)

Just tell me 👍
-->