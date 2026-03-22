<?php
// views/child/games/sudoku.php
// YOPY Sudoku Game | Category: Logic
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
    <title>YOPY — Sudoku</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ── YOPY Design System — Child Interface ── */
        :root {
            --rose:    #FFB0D0;
            --rose-d:  #e8789e;
            --yellow:  #FFD700;
            --sky:     #4AACFF;
            --mint:    #4ECDC4;
            --violet:  #9D3FFF;
            --bg:      #fff5f8;
            --shadow:  0 8px 24px rgba(232,120,158,.25);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); min-height: 100vh; overflow-x: hidden; }

        /* ── Particles ── */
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
        .topbar-center {
            display: flex; align-items: center; gap: 16px;
        }
        .hud-pill {
            background: #fdf5ff; border-radius: 999px;
            padding: 6px 18px;
            font-family: 'Fredoka One', cursive; font-size: 17px; color: var(--violet);
            display: flex; gap: 5px; align-items: center;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 12px; color: #aaa; }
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

        /* ── Difficulty Screen ── */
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
            background: white; border-radius: 20px;
            padding: 28px 24px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer;
            border: 3px solid transparent; transition: all .25s; min-width: 155px;
        }
        .diff-card:hover { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon { font-size: 38px; margin-bottom: 8px; }
        .diff-card .diff-name { font-family: 'Fredoka One', cursive; font-size: 21px; color: var(--rose-d); margin-bottom: 5px; }
        .diff-card .diff-info { font-size: 12px; color: #999; }
        .diff-card .diff-badge { margin-top: 8px; padding: 4px 12px; background: var(--rose); border-radius: 999px; font-size: 11px; color: white; font-weight: 700; }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 15px 50px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); }

        /* ── Game Screen ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 24px 16px 40px; position: relative; z-index: 1; gap: 18px;
        }

        /* ── Sudoku Board ── */
        #sudoku-wrap {
            background: white; border-radius: 20px;
            padding: 18px; box-shadow: var(--shadow);
        }
        #sudoku-board {
            display: grid;
            grid-template-columns: repeat(9, 1fr);
            border: 3px solid #333;
            border-radius: 4px;
            overflow: hidden;
        }
        .cell {
            width: 42px; height: 42px;
            position: relative;
        }
        /* 3×3 box borders */
        .cell { border-right: 1px solid #ccc; border-bottom: 1px solid #ccc; }
        .cell.box-right  { border-right: 2.5px solid #333; }
        .cell.box-bottom { border-bottom: 2.5px solid #333; }
        .cell:last-child { border-right: none; }

        .cell input {
            width: 100%; height: 100%;
            border: none; outline: none;
            text-align: center;
            font-size: 18px; font-weight: 700;
            font-family: 'Nunito', sans-serif;
            background: transparent;
            color: #333;
            cursor: text;
            transition: background .15s;
            -moz-appearance: textfield;
        }
        .cell input::-webkit-outer-spin-button,
        .cell input::-webkit-inner-spin-button { -webkit-appearance: none; }

        .cell input:focus { background: rgba(157,63,255,.1); }
        .cell input[readonly] { color: #222; font-weight: 800; cursor: default; background: #f8f4ff; }
        .cell input.error     { background: rgba(232,120,158,.2); color: var(--rose-d); }
        .cell input.tentative { background: rgba(251,191,36,.15);  color: #92610a; }
        .cell input.solved    { background: rgba(78,205,196,.15);  color: #0e7a74; }

        /* ── Controls row ── */
        .game-controls { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; }
        .ctrl-btn {
            font-family: 'Fredoka One', cursive; font-size: 17px;
            border: none; border-radius: 999px;
            padding: 10px 28px; cursor: pointer; transition: all .2s;
        }
        .ctrl-btn.primary {
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; box-shadow: 0 4px 14px rgba(255,176,208,.4);
        }
        .ctrl-btn.primary:hover { transform: translateY(-2px); }
        .ctrl-btn.secondary {
            background: white; color: var(--violet); border: 2px solid var(--violet);
        }
        .ctrl-btn.secondary:hover { background: #fdf5ff; }
        .ctrl-btn.warning {
            background: white; color: #f59e0b; border: 2px solid #f59e0b;
        }
        .ctrl-btn.warning:hover { background: #fffbeb; }
        .ctrl-btn:disabled { opacity: .4; pointer-events: none; }

        /* ── Errors badge ── */
        #error-badge {
            font-family: 'Fredoka One', cursive; font-size: 15px;
            color: var(--rose-d); display: flex; align-items: center; gap: 6px;
        }

        /* ── AI Hint bubble ── */
        #hint-bubble {
            display: none;
            max-width: 340px; width: 90%;
            background: white; border-radius: 16px;
            padding: 14px 18px;
            box-shadow: 0 6px 24px rgba(157,63,255,.18);
            border-left: 4px solid var(--violet);
            font-size: 14px; color: #555; line-height: 1.55;
            position: relative;
            animation: slideDown .3s ease;
        }
        #hint-bubble.show { display: block; }
        #hint-bubble strong { color: var(--violet); font-size: 15px; }
        #hint-bubble .hint-technique {
            display: inline-block; margin-bottom: 6px;
            font-family: 'Fredoka One', cursive; font-size: 13px;
            color: white; background: var(--violet);
            border-radius: 999px; padding: 2px 10px;
        }
        #hint-bubble .hint-close {
            position: absolute; top: 10px; right: 14px;
            cursor: pointer; font-size: 16px; color: #bbb;
            line-height: 1;
        }
        #hint-bubble .hint-close:hover { color: var(--rose-d); }
        .cell input.hint-highlight {
            background: rgba(157,63,255,.15) !important;
            outline: 2px solid var(--violet);
            animation: hint-pulse .7s ease infinite alternate;
        }
        /* ── Completed group flash + lock overlay ── */
        .cell.group-complete input {
            background: rgba(78,205,196,.28) !important;
            color: #0a6b64 !important;
            transition: background .35s ease;
        }
        /* lock icon shown in the corner of each completed cell */
        .cell.group-complete::after {
            content: '✓';
            position: absolute;
            top: 2px; right: 3px;
            font-size: 8px;
            color: #4ECDC4;
            font-weight: 900;
            pointer-events: none;
            opacity: 0;
            animation: lock-in .4s ease forwards;
        }
        @keyframes lock-in {
            0%   { opacity: 0; transform: scale(0) rotate(-20deg); }
            60%  { opacity: 1; transform: scale(1.3) rotate(5deg); }
            100% { opacity: 1; transform: scale(1) rotate(0deg); }
        }
        /* flash sweep on the whole group */
        @keyframes group-flash {
            0%   { box-shadow: inset 0 0 0 0 rgba(78,205,196,0); }
            40%  { box-shadow: inset 0 0 0 3px rgba(78,205,196,.7); }
            100% { box-shadow: inset 0 0 0 1px rgba(78,205,196,.25); }
        }
        .cell.group-complete {
            animation: group-flash .55s ease forwards;
        }
        /* stagger the flash across cells in the group */
        .cell.group-complete.flash-delay-1 { animation-delay: .04s; }
        .cell.group-complete.flash-delay-2 { animation-delay: .08s; }
        .cell.group-complete.flash-delay-3 { animation-delay: .12s; }
        .cell.group-complete.flash-delay-4 { animation-delay: .16s; }
        .cell.group-complete.flash-delay-5 { animation-delay: .20s; }
        .cell.group-complete.flash-delay-6 { animation-delay: .24s; }
        .cell.group-complete.flash-delay-7 { animation-delay: .28s; }
        .cell.group-complete.flash-delay-8 { animation-delay: .32s; }

        @keyframes slideDown { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
        @keyframes hint-pulse { from{background:rgba(157,63,255,.08)!important} to{background:rgba(157,63,255,.25)!important} }

        /* ── Result Overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,240,246,.92); backdrop-filter: blur(8px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 18px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 72px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 44px; color: var(--rose-d); }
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

        /* ── Submitting badge ── */
        .submitting-badge {
            display: none; position: fixed; bottom: 20px; right: 20px;
            background: white; border-radius: 12px; padding: 10px 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1); font-size: 14px; color: #888; z-index: 300;
        }
        .submitting-badge.show { display: block; }

        /* ── Animations ── */
        @keyframes float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        @keyframes bounce { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes wufff  { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
        .wufff-enter { animation: wufff .5s cubic-bezier(.4,0,.2,1) forwards; }

        @media (max-width: 480px) {
            .cell { width: 36px; height: 36px; }
            .cell input { font-size: 15px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .wufff-enter, .buddy-avatar { animation: none; }
        }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill"><span>⏱</span><span id="hud-timer">00:00</span></div>
        <div class="hud-pill"><span>Score</span><span id="hud-score-top">0</span></div>
    </div>
    <div class="topbar-right">
        <div class="topbar-buddy">
            <span><?= $nickname ?></span>
            <div class="buddy-avatar" id="buddy-avatar">😊</div>
        </div>
        <a href="../game-menu/menu.php" class="btn-back">← Menu</a>
    </div>
</div>

<!-- ── Difficulty Selector ── -->
<div id="screen-difficulty">
    <h1>Sudoku</h1>
    <p>Fill every row, column and 3×3 box with digits 1–9 🧩</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">More clues<br>Relaxed pace</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Fewer clues<br>Think carefully</div>
            <div class="diff-badge">×15 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Minimal clues<br>Expert logic!</div>
            <div class="diff-badge">×20 pts</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game Screen ── -->
<div id="screen-game">

    <div id="error-badge">❌ Mistakes: <span id="mistake-count">0</span> / <span id="mistake-max">3</span></div>

    <div id="sudoku-wrap">
        <div id="sudoku-board"></div>
    </div>

    <div class="game-controls">
        <button class="ctrl-btn primary"   id="btn-new-puzzle" onclick="newPuzzle()">New Puzzle</button>
        <button class="ctrl-btn warning"   id="btn-hint"       onclick="useHint()">🤖 AI Hint</button>
        <button class="ctrl-btn secondary" id="btn-solve"      onclick="autoSolve()">Solve</button>
    </div>

    <div id="hint-bubble">
        <span class="hint-close" onclick="dismissHint()">✕</span>
        <div class="hint-technique" id="hint-technique-label"></div><br>
        <span id="hint-text"></span>
    </div>
</div>

<!-- ── Result Overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Solved!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">Play Again</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>

<div class="submitting-badge" id="submitting-badge">⏳ Saving score…</div>

<!-- ── Shared scripts ── -->
<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── PHP session values ──
const GAME_ID    = 'sudoku';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

// ── Buddy avatar ──
const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── State machine (BR-07) ──
const STATE = { INIT:'INITIALISÉ', STARTED:'DÉMARRÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:   { mult: 10, label: 'Easy',   maxMistakes: 5 },
    medium: { mult: 15, label: 'Medium', maxMistakes: 4 },
    hard:   { mult: 20, label: 'Hard',   maxMistakes: 3 },
};

// ── Puzzle bank — all 18 verified, unique-solution puzzles ──
const PUZZLES = {
    easy: [
        '083007060910002748207100000190000030652800070004001500501046007840709300729000006',
        '940168050750230069200000000510700306307490500824356000000800100090013000070009602',
        '700205916008106700100034020806050201005007000204018503000940002092000157000002609',
        '090800500640172039700090000020000080800009643500704002100008076978201304250000108',
        '067813900302040018050709064905080020600000005000306100006008003500104800800567091',
        '095241063008396400040807000050018237000430080600970041002063090400009050000000308',
    ],
    medium: [
        '006800002980600300003095000007049506050000000094000087065000871100004000000780050',
        '003040016070000000200000008004650020050021000000000300902160007007230590015470800',
        '000005000010000030000762050080620010603190000000004000100937680067000004390806700',
        '105490600670030000090700200000500081509080400013900500200000090050000814000609000',
        '000490200090100704240003000810000500000000900900005003620900300479030015003061000',
        '000201000000070000823040000000007000948002600675830120000000210400018759050000800',
    ],
    hard: [
        '601008003027000009000000604200804000003000060059000020000000001590070000070086000',
        '004000000000950140000003000030084020127000800008009500400107060900500300000000008',
        '035000102960300500010500000100000004000670000690020005000800000050000007400000680',
        '050000003300000620000070008400095000003600050000020901600400000080000017970100000',
        '709000000000000805100906000000003000002059700900084013600700000000090308800000020',
        '030200014500300000070009800000000607010074002000060050000400000761020000203001000',
    ],
};

// ── Game state ──
let difficulty     = 'easy';
let currentPuzzle  = '';
let solution       = [];   // solved board [row][col]
let mistakes       = 0;
let hintsUsed      = 0;
let elapsed        = 0;
let timerInterval  = null;
let gameStartTime  = null;
let serverSessionId = SESSION_ID;
let collector      = null;
let autoSolved     = false;

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start Game ──
async function startGame() {
    if (gameState !== STATE.INIT) return;

    try {
        const res = await fetch(`../../../games/sudoku_pro/sudoku_pro_backend.php?action=start`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    gameState = STATE.STARTED;

    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    loadPuzzle();
    gameState = STATE.PLAYING;
}

// ── Load a random puzzle ──
function loadPuzzle() {
    const pool = PUZZLES[difficulty];
    currentPuzzle = pool[Math.floor(Math.random() * pool.length)];
    mistakes = 0; hintsUsed = 0; autoSolved = false;
    dismissHint();
    resetCompletedGroups();
    document.getElementById('mistake-count').textContent = '0';
    document.getElementById('mistake-max').textContent   = DIFF_CONFIG[difficulty].maxMistakes;

    // Solve it to build the solution array
    const board = puzzleStringToBoard(currentPuzzle);
    solution = JSON.parse(JSON.stringify(board)); // deep copy
    solveSudoku(solution);

    buildBoard(board);
    startTimer();
}

// ── New puzzle (same difficulty) ──
function newPuzzle() {
    stopTimer();
    loadPuzzle();
    gameState = STATE.PLAYING;
    document.getElementById('hud-score-top').textContent = '0';
}

// ── Build the DOM board ──
function buildBoard(board) {
    const el = document.getElementById('sudoku-board');
    el.innerHTML = '';
    for (let r = 0; r < 9; r++) {
        for (let c = 0; c < 9; c++) {
            const cell = document.createElement('div');
            cell.classList.add('cell');
            // 3×3 box separators
            if (c === 2 || c === 5) cell.classList.add('box-right');
            if (r === 2 || r === 5) cell.classList.add('box-bottom');

            const inp = document.createElement('input');
            inp.type = 'text';
            inp.maxLength = 1;
            inp.dataset.row = r;
            inp.dataset.col = c;

            const val = board[r][c];
            if (val !== 0) {
                inp.value    = val;
                inp.readOnly = true;
            } else {
                inp.addEventListener('input', onCellInput);
                inp.addEventListener('keydown', onCellKeydown);
            }
            cell.appendChild(inp);
            el.appendChild(cell);
        }
    }
}

// ── Rule-based conflict checker ──
// Returns true if placing `num` at (r,c) violates any Sudoku rule
// against currently filled cells on the board (ignores the solution).
function hasConflict(num, r, c) {
    const inputs = document.querySelectorAll('#sudoku-board input');
    for (let i = 0; i < 9; i++) {
        // Check row
        const rowInp = inputs[r * 9 + i];
        if (i !== c && parseInt(rowInp.value) === num) return true;
        // Check column
        const colInp = inputs[i * 9 + c];
        if (i !== r && parseInt(colInp.value) === num) return true;
    }
    // Check 3×3 box
    const br = Math.floor(r / 3) * 3;
    const bc = Math.floor(c / 3) * 3;
    for (let i = br; i < br + 3; i++) {
        for (let j = bc; j < bc + 3; j++) {
            if (i === r && j === c) continue;
            if (parseInt(inputs[i * 9 + j].value) === num) return true;
        }
    }
    return false;
}

// Re-evaluate ALL non-readonly cells after any change.
// Three states: error (rule conflict), tentative (no conflict but wrong), solved (correct).
function revalidateBoard() {
    const inputs = document.querySelectorAll('#sudoku-board input');
    inputs.forEach(inp => {
        if (inp.readOnly) return;
        const val = inp.value;
        if (!val) {
            inp.classList.remove('error', 'tentative');
            return;
        }
        const num = parseInt(val);
        const r   = parseInt(inp.dataset.row);
        const c   = parseInt(inp.dataset.col);
        if (hasConflict(num, r, c)) {
            inp.classList.add('error');
            inp.classList.remove('tentative');
        } else if (num !== solution[r][c]) {
            inp.classList.add('tentative');
            inp.classList.remove('error');
        } else {
            inp.classList.remove('error', 'tentative');
        }
    });
}

// ── Cell input handler ──
function onCellInput(e) {
    if (gameState !== STATE.PLAYING) return;
    const inp = e.target;
    const r   = parseInt(inp.dataset.row);
    const c   = parseInt(inp.dataset.col);
    const val = inp.value.replace(/[^1-9]/g, '');

    inp.value = val;

    if (!val) {
        // Cell cleared — reset all states, revalidate neighbours
        inp.classList.remove('error', 'tentative');
        inp.dataset.wrong = '';
        revalidateBoard();
        return;
    }

    const num = parseInt(val);

    if (hasConflict(num, r, c)) {
        // Rule violation: duplicate in row / column / box
        // Count ONE mistake per cell (not per keystroke on the same cell).
        if (!inp.dataset.wrong) {
            inp.dataset.wrong = '1';
            mistakes++;
            document.getElementById('mistake-count').textContent = mistakes;
            if (collector) collector.record('errors', 1);
            const cfg = DIFF_CONFIG[difficulty];
            if (mistakes >= cfg.maxMistakes) {
                setTimeout(() => endGame(false), 300);
                return;
            }
        }
        inp.classList.add('error');
    } else {
        // No rule conflict — check solution for three-state feedback
        if (num === solution[r][c]) {
            // Correct answer: lock and mark solved
            inp.classList.remove('error', 'tentative');
            inp.dataset.wrong = '';
            inp.readOnly = true;
            checkCompletedGroups();
        } else {
            // No conflict but wrong answer — tentative (amber), keep editable.
            // Tentative entries are NOT counted as mistakes; only rule
            // violations (duplicates in row/col/box) count as mistakes.
            inp.classList.add('tentative');
            inp.classList.remove('error');
            inp.dataset.wrong = ''; // never flag tentative as "wrong" for mistake counting
        }
        revalidateBoard();
        checkWin();
    }
}

// ── Arrow-key navigation between cells ──
function onCellKeydown(e) {
    const inp = e.target;
    const r   = parseInt(inp.dataset.row);
    const c   = parseInt(inp.dataset.col);
    const dirs = { ArrowUp:[-1,0], ArrowDown:[1,0], ArrowLeft:[0,-1], ArrowRight:[0,1] };
    if (!dirs[e.key]) return;
    e.preventDefault();
    const [dr, dc] = dirs[e.key];
    const nr = r + dr, nc = c + dc;
    if (nr >= 0 && nr < 9 && nc >= 0 && nc < 9) {
        const next = document.querySelector(`input[data-row="${nr}"][data-col="${nc}"]`);
        if (next && !next.readOnly) next.focus();
    }
}

// ════════════════════════════════════════════════════════════
// AI HINT ENGINE
// Applies classic Sudoku solving techniques in order of
// simplicity, exactly as a human solver would reason.
// Returns { r, c, value, technique, message } or null.
// ════════════════════════════════════════════════════════════

// Build a 9×9 array of current board values from the DOM
function getBoardState() {
    const board = Array.from({length:9}, () => Array(9).fill(0));
    document.querySelectorAll('#sudoku-board input').forEach(inp => {
        const v = parseInt(inp.value);
        if (v >= 1 && v <= 9) {
            board[parseInt(inp.dataset.row)][parseInt(inp.dataset.col)] = v;
        }
    });
    return board;
}

// All valid candidates for an empty cell given board state
function getCandidates(board, r, c) {
    if (board[r][c] !== 0) return [];
    const used = new Set();
    for (let i = 0; i < 9; i++) {
        used.add(board[r][i]);
        used.add(board[i][c]);
    }
    const br = Math.floor(r/3)*3, bc = Math.floor(c/3)*3;
    for (let i = br; i < br+3; i++)
        for (let j = bc; j < bc+3; j++)
            used.add(board[i][j]);
    const cands = [];
    for (let n = 1; n <= 9; n++) if (!used.has(n)) cands.push(n);
    return cands;
}

function findAIHint() {
    const board = getBoardState();

    // ── Technique 1: Naked Single ──────────────────────────────
    // A cell where elimination leaves exactly one candidate.
    for (let r = 0; r < 9; r++) {
        for (let c = 0; c < 9; c++) {
            if (board[r][c] !== 0) continue;
            const cands = getCandidates(board, r, c);
            if (cands.length === 1) {
                return {
                    r, c, value: cands[0],
                    technique: 'Naked Single',
                    message: `Row ${r+1}, column ${c+1}: every other digit (1–9) is already present in this cell's row, column, or box — so <strong>${cands[0]}</strong> is the only possibility.`
                };
            }
        }
    }

    // ── Technique 2: Hidden Single in a row ────────────────────
    // A digit that can only be placed in one cell within a row.
    for (let r = 0; r < 9; r++) {
        for (let n = 1; n <= 9; n++) {
            const cols = [];
            for (let c = 0; c < 9; c++) {
                if (board[r][c] === 0 && getCandidates(board, r, c).includes(n)) cols.push(c);
            }
            if (cols.length === 1) {
                const c = cols[0];
                return {
                    r, c, value: n,
                    technique: 'Hidden Single (row)',
                    message: `In row ${r+1}, the digit <strong>${n}</strong> can only fit in column ${c+1} — all other empty cells in this row are blocked by their column or box.`
                };
            }
        }
    }

    // ── Technique 3: Hidden Single in a column ─────────────────
    for (let c = 0; c < 9; c++) {
        for (let n = 1; n <= 9; n++) {
            const rows = [];
            for (let r = 0; r < 9; r++) {
                if (board[r][c] === 0 && getCandidates(board, r, c).includes(n)) rows.push(r);
            }
            if (rows.length === 1) {
                const r = rows[0];
                return {
                    r, c, value: n,
                    technique: 'Hidden Single (column)',
                    message: `In column ${c+1}, the digit <strong>${n}</strong> can only fit in row ${r+1} — all other empty cells in this column are blocked by their row or box.`
                };
            }
        }
    }

    // ── Technique 4: Hidden Single in a 3×3 box ────────────────
    for (let br = 0; br < 3; br++) {
        for (let bc = 0; bc < 3; bc++) {
            for (let n = 1; n <= 9; n++) {
                const positions = [];
                for (let i = br*3; i < br*3+3; i++)
                    for (let j = bc*3; j < bc*3+3; j++)
                        if (board[i][j] === 0 && getCandidates(board, i, j).includes(n))
                            positions.push([i, j]);
                if (positions.length === 1) {
                    const [r, c] = positions[0];
                    return {
                        r, c, value: n,
                        technique: 'Hidden Single (box)',
                        message: `In the 3×3 box at rows ${br*3+1}–${br*3+3} / columns ${bc*3+1}–${bc*3+3}, <strong>${n}</strong> can only go in row ${r+1}, column ${c+1}.`
                    };
                }
            }
        }
    }

    // ── Fallback: Forced (solution-based) ──────────────────────
    // Board requires advanced techniques — pick the cell with
    // fewest candidates and reveal the solution value.
    let bestR = -1, bestC = -1, bestCount = 10;
    for (let r = 0; r < 9; r++) {
        for (let c = 0; c < 9; c++) {
            if (board[r][c] !== 0) continue;
            const cands = getCandidates(board, r, c);
            if (cands.length > 0 && cands.length < bestCount) {
                bestCount = cands.length; bestR = r; bestC = c;
            }
        }
    }
    if (bestR === -1) return null; // board complete
    return {
        r: bestR, c: bestC, value: solution[bestR][bestC],
        technique: 'Advanced Deduction',
        message: `This puzzle needs a more advanced technique here. The cell at row ${bestR+1}, column ${bestC+1} has ${bestCount} candidates — the answer is <strong>${solution[bestR][bestC]}</strong>.`
    };
}

// ── useHint: runs AI engine, shows bubble, fills cell ──
function useHint() {
    if (gameState !== STATE.PLAYING) return;

    dismissHint(); // clear any previous hint highlight

    const hint = findAIHint();
    if (!hint) return;

    // Highlight the target cell
    const inp = document.querySelector(`input[data-row="${hint.r}"][data-col="${hint.c}"]`);
    if (!inp || inp.readOnly) return;

    inp.classList.add('hint-highlight');
    inp.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

    // Show the AI reasoning bubble
    document.getElementById('hint-technique-label').textContent = hint.technique;
    document.getElementById('hint-text').innerHTML = hint.message;
    document.getElementById('hint-bubble').classList.add('show');

    // Fill the cell after a short delay so the player sees the highlight first
    setTimeout(() => {
        inp.classList.remove('hint-highlight');
        inp.value    = hint.value;
        inp.readOnly = true;
        inp.classList.add('solved');
        inp.classList.remove('error');
        inp.dataset.wrong = '';
        hintsUsed++;
        if (collector) collector.record('hints', 1);
        revalidateBoard();
        checkCompletedGroups();
        checkWin();
    }, 900);
}

function dismissHint() {
    document.getElementById('hint-bubble').classList.remove('show');
    document.querySelectorAll('.hint-highlight').forEach(el => el.classList.remove('hint-highlight'));
}

// ── Auto-solve (fills entire board, no score) ──
function autoSolve() {
    if (gameState !== STATE.PLAYING) return;
    autoSolved = true;
    document.querySelectorAll('#sudoku-board input').forEach(inp => {
        if (!inp.readOnly) {
            const r = parseInt(inp.dataset.row);
            const c = parseInt(inp.dataset.col);
            inp.value    = solution[r][c];
            inp.readOnly = true;
            inp.classList.add('solved');
            inp.classList.remove('error');
        }
    });
    stopTimer();
    gameState = STATE.DONE;
    // Auto-solve scores 0 — show result without saving
    setTimeout(() => {
        document.getElementById('result-emoji').textContent         = '🤖';
        document.getElementById('result-title').textContent         = 'Auto-Solved!';
        document.getElementById('result-score-display').textContent  = 'Score: 0';
        document.getElementById('result-detail').textContent         = 'Next time try it yourself! 💪';
        document.getElementById('result-overlay').classList.add('show');
    }, 400);
}

// ── Completed-group tracker ──────────────────────────────────────────────
// Tracks which rows/cols/boxes are already celebrated so we don't re-flash.
const completedGroups = { rows: new Set(), cols: new Set(), boxes: new Set() };

// Get the DOM cell element at (r,c)
function getCell(r, c) {
    return document.querySelector(`#sudoku-board input[data-row="${r}"][data-col="${c}"]`)?.parentElement;
}

// Check if a group (row, col, or box) is fully correct, then flash it.
function checkCompletedGroups() {
    // ── Rows ──
    for (let r = 0; r < 9; r++) {
        if (completedGroups.rows.has(r)) continue;
        const correct = Array.from({length:9}, (_,c) => {
            const inp = document.querySelector(`input[data-row="${r}"][data-col="${c}"]`);
            return inp && parseInt(inp.value) === solution[r][c];
        }).every(Boolean);
        if (correct) {
            completedGroups.rows.add(r);
            flashGroup(Array.from({length:9}, (_,c) => [r,c]));
        }
    }
    // ── Columns ──
    for (let c = 0; c < 9; c++) {
        if (completedGroups.cols.has(c)) continue;
        const correct = Array.from({length:9}, (_,r) => {
            const inp = document.querySelector(`input[data-row="${r}"][data-col="${c}"]`);
            return inp && parseInt(inp.value) === solution[r][c];
        }).every(Boolean);
        if (correct) {
            completedGroups.cols.add(c);
            flashGroup(Array.from({length:9}, (_,r) => [r,c]));
        }
    }
    // ── 3×3 boxes ──
    for (let br = 0; br < 3; br++) {
        for (let bc = 0; bc < 3; bc++) {
            const key = br * 3 + bc;
            if (completedGroups.boxes.has(key)) continue;
            const cells = [];
            for (let i = br*3; i < br*3+3; i++)
                for (let j = bc*3; j < bc*3+3; j++)
                    cells.push([i,j]);
            const correct = cells.every(([r,c]) => {
                const inp = document.querySelector(`input[data-row="${r}"][data-col="${c}"]`);
                return inp && parseInt(inp.value) === solution[r][c];
            });
            if (correct) {
                completedGroups.boxes.add(key);
                flashGroup(cells);
            }
        }
    }
}

// Animate and mark a completed group of cells
function flashGroup(cells) {
    cells.forEach(([r,c], idx) => {
        const cell = getCell(r, c);
        if (!cell) return;
        // Remove then re-add so animation replays even if already added by another group
        cell.classList.remove('group-complete');
        // Remove all delay classes
        for (let d = 0; d <= 8; d++) cell.classList.remove(`flash-delay-${d}`);
        // Force reflow so re-adding the class triggers animation
        void cell.offsetWidth;
        cell.classList.add('group-complete');
        if (idx > 0) cell.classList.add(`flash-delay-${Math.min(idx, 8)}`);
    });
}

// Reset group tracking on new puzzle
function resetCompletedGroups() {
    completedGroups.rows.clear();
    completedGroups.cols.clear();
    completedGroups.boxes.clear();
    document.querySelectorAll('.cell.group-complete').forEach(c => {
        c.classList.remove('group-complete');
        for (let d = 0; d <= 8; d++) c.classList.remove(`flash-delay-${d}`);
    });
}

// ── Check win: every cell has the correct solution value ──
// Since correct entries are immediately locked readOnly, win is when
// no editable empty cells remain AND no tentative/error cells exist.
function checkWin() {
    const inputs = Array.from(document.querySelectorAll('#sudoku-board input'));
    const won = inputs.every(inp => {
        const r = parseInt(inp.dataset.row);
        const c = parseInt(inp.dataset.col);
        return parseInt(inp.value) === solution[r][c];
    });
    if (won) endGame(true);
}

// ── Score formula: base × mult − time penalty − hints × 20 ──
function calcScore() {
    const cfg  = DIFF_CONFIG[difficulty];
    const base = 1000;
    const timePenalty  = Math.floor(elapsed / 10);    // −1pt per 10s
    const hintPenalty  = hintsUsed * 20;
    const errorPenalty = mistakes * 15;
    return Math.max(0, (base - timePenalty - hintPenalty - errorPenalty) * cfg.mult / 10);
}

// ── End Game ──
async function endGame(won) {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    stopTimer();

    if (collector) await collector.flush();

    const score = won ? Math.round(calcScore()) : 0;
    const cfg   = DIFF_CONFIG[difficulty];

    document.getElementById('hud-score-top').textContent = score;
    document.getElementById('result-emoji').textContent         = won ? '🎉' : '😅';
    document.getElementById('result-title').textContent         = won ? 'Solved!' : 'Game Over!';
    document.getElementById('result-score-display').textContent  = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        won
        ? `${formatTime(elapsed)} · ${mistakes} mistake${mistakes !== 1 ? 's' : ''} · ${hintsUsed} hint${hintsUsed !== 1 ? 's' : ''} · ${cfg.label}`
        : `Too many mistakes (${mistakes}) · ${cfg.label}`;

    document.getElementById('result-overlay').classList.add('show');

    if (won) {
        await submitScore(score, Math.max(3, elapsed));
        gameState = STATE.SAVED;
    }
}

// ── Submit score ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        const res = await fetch(`../../../games/sudoku_pro/sudoku_pro_backend.php?action=score`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                session_id:      serverSessionId,
                points:          points,
                completion_time: completionTime,
                difficulty:      difficulty,
            })
        });
        if (res.status === 409) console.warn('Score already submitted (BR-05)');
        if (res.status === 422) console.warn('Score rejected (BR-06)');
    } catch(e) { console.warn('Score submission failed:', e); }
    finally { badge.classList.remove('show'); }
}

// ── Navigation ──
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display   = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    dismissHint();
    stopTimer(); elapsed = 0;
    document.getElementById('hud-timer').textContent     = '00:00';
    document.getElementById('hud-score-top').textContent = '0';
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Timer ──
function startTimer() {
    stopTimer();
    elapsed = 0;
    gameStartTime = Date.now();
    timerInterval = setInterval(() => {
        elapsed++;
        document.getElementById('hud-timer').textContent = formatTime(elapsed);
    }, 1000);
}
function stopTimer() { clearInterval(timerInterval); }
function formatTime(s) {
    return `${String(Math.floor(s/60)).padStart(2,'0')}:${String(s%60).padStart(2,'0')}`;
}

// ── Sudoku helpers ──
function puzzleStringToBoard(str) {
    const board = [];
    for (let r = 0; r < 9; r++) {
        board.push([]);
        for (let c = 0; c < 9; c++) {
            board[r].push(parseInt(str[r * 9 + c]));
        }
    }
    return board;
}

function solveSudoku(board) {
    const findEmpty = () => {
        for (let r = 0; r < 9; r++)
            for (let c = 0; c < 9; c++)
                if (board[r][c] === 0) return [r, c];
        return null;
    };
    const isValid = (num, r, c) => {
        for (let i = 0; i < 9; i++) {
            if (board[r][i] === num && i !== c) return false;
            if (board[i][c] === num && i !== r) return false;
        }
        const br = Math.floor(r/3)*3, bc = Math.floor(c/3)*3;
        for (let i = br; i < br+3; i++)
            for (let j = bc; j < bc+3; j++)
                if (board[i][j] === num && !(i===r && j===c)) return false;
        return true;
    };
    const solver = () => {
        const pos = findEmpty();
        if (!pos) return true;
        const [r, c] = pos;
        for (let num = 1; num <= 9; num++) {
            if (isValid(num, r, c)) {
                board[r][c] = num;
                if (solver()) return true;
                board[r][c] = 0;
            }
        }
        return false;
    };
    return solver();
}

// ── Particle canvas ──
(function particles() {
    const canvas = document.getElementById('particles');
    const ctx    = canvas.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];
    function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 45; i++) pts.push({
        x: Math.random()*window.innerWidth, y: Math.random()*window.innerHeight,
        r: Math.random()*3+1, vx:(Math.random()-.5)*.4, vy:(Math.random()-.5)*.4,
        c: COLORS[Math.floor(Math.random()*COLORS.length)],
    });
    function draw() {
        ctx.clearRect(0,0,canvas.width,canvas.height);
        pts.forEach(p => {
            ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
            ctx.fillStyle = p.c+'55'; ctx.fill();
            p.x+=p.vx; p.y+=p.vy;
            if(p.x<0||p.x>canvas.width) p.vx*=-1;
            if(p.y<0||p.y>canvas.height) p.vy*=-1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>