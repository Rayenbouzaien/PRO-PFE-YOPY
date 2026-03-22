<?php
// views/child/games/tic_tac_toe.php
// YOPY Tic-Tac-Toe — Solo vs Bot | Category: Strategy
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
    <title>YOPY — Tic-Tac-Toe</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ── YOPY Design System ── */
        :root {
            --rose:   #FFB0D0;
            --rose-d: #e8789e;
            --yellow: #FFD700;
            --sky:    #4AACFF;
            --mint:   #4ECDC4;
            --violet: #9D3FFF;
            --bg:     #fff5f8;
            --shadow: 0 8px 24px rgba(232,120,158,.25);

            /* Board colours */
            --cell-bg:    #ffffff;
            --cell-hover: #fdf0f6;
            --x-color:    #9D3FFF;
            --o-color:    #e8789e;
            --win-x:      rgba(157,63,255,.18);
            --win-o:      rgba(232,120,158,.18);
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
        .topbar-center { display: flex; gap: 12px; }
        .score-pill {
            background: #fdf5ff; border-radius: 999px; padding: 6px 16px;
            font-family: 'Fredoka One', cursive; font-size: 16px;
            display: flex; align-items: center; gap: 5px;
        }
        .score-pill span { font-family: 'Nunito', sans-serif; font-size: 11px; color: #aaa; }
        .score-pill.you  { color: var(--violet); }
        .score-pill.tie  { color: #f59e0b; }
        .score-pill.bot  { color: var(--rose-d); }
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
            box-shadow: var(--shadow); cursor: pointer;
            border: 3px solid transparent; transition: all .25s; min-width: 155px;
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
            padding: 24px 16px 40px; position: relative; z-index: 1; gap: 20px;
        }

        /* ── Turn indicator ── */
        #turn-msg {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            color: var(--violet); text-align: center; min-height: 34px;
            transition: opacity .25s;
        }

        /* ── Board ── */
        #ttt-board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            width: min(320px, 88vw);
        }
        .cell {
            aspect-ratio: 1;
            background: var(--cell-bg);
            border-radius: 18px;
            box-shadow: var(--shadow);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s, transform .15s, box-shadow .2s;
            position: relative;
            overflow: hidden;
        }
        .cell:hover:not(.taken) { background: var(--cell-hover); transform: translateY(-3px); box-shadow: 0 12px 28px rgba(232,120,158,.3); }
        .cell.taken { cursor: default; }
        .cell.win-x { background: var(--win-x); animation: pulse-win .5s ease; }
        .cell.win-o { background: var(--win-o); animation: pulse-win .5s ease; }

        /* ── X and O drawn purely in CSS/SVG ── */
        .cell svg { width: 55%; height: 55%; }
        .x-mark { stroke: var(--x-color); stroke-width: 8; stroke-linecap: round; fill: none; }
        .o-mark { stroke: var(--o-color); stroke-width: 8; fill: none; }

        /* Draw animation */
        .x-mark line { stroke-dasharray: 60; stroke-dashoffset: 60; animation: draw-line .28s ease forwards; }
        .x-mark line:nth-child(2) { animation-delay: .12s; }
        .o-mark circle { stroke-dasharray: 200; stroke-dashoffset: 200; animation: draw-circle .35s ease forwards; }
        @keyframes draw-line   { to { stroke-dashoffset: 0; } }
        @keyframes draw-circle { to { stroke-dashoffset: 0; } }

        /* ── Controls ── */
        .game-controls { display: flex; gap: 12px; }
        .ctrl-btn {
            font-family: 'Fredoka One', cursive; font-size: 17px; border: none;
            border-radius: 999px; padding: 10px 28px; cursor: pointer; transition: all .2s;
        }
        .ctrl-btn.primary { background: linear-gradient(135deg, var(--rose), var(--rose-d)); color: white; box-shadow: 0 4px 14px rgba(255,176,208,.4); }
        .ctrl-btn.primary:hover { transform: translateY(-2px); }
        .ctrl-btn.secondary { background: white; color: var(--violet); border: 2px solid var(--violet); }
        .ctrl-btn.secondary:hover { background: #fdf5ff; }

        /* ── Round counter ── */
        #round-badge {
            font-family: 'Fredoka One', cursive; font-size: 14px; color: #bbb;
        }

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

        /* ── Submitting badge ── */
        .submitting-badge {
            display: none; position: fixed; bottom: 20px; right: 20px;
            background: white; border-radius: 12px; padding: 10px 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1); font-size: 14px; color: #888; z-index: 300;
        }
        .submitting-badge.show { display: block; }

        /* ── Animations ── */
        @keyframes float     { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        @keyframes bounce    { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes pulse-win { 0%{transform:scale(1)} 50%{transform:scale(1.07)} 100%{transform:scale(1)} }
        @keyframes wufff     { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
        .wufff-enter { animation: wufff .5s cubic-bezier(.4,0,.2,1) forwards; }
        @media (prefers-reduced-motion: reduce) { .wufff-enter, .buddy-avatar { animation: none; } }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="score-pill you"><span>You</span><span id="score-you">0</span></div>
        <div class="score-pill tie"><span>Tie</span><span id="score-tie">0</span></div>
        <div class="score-pill bot"><span>Bot</span><span id="score-bot">0</span></div>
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
    <h1>Tic-Tac-Toe</h1>
    <p>You're X — can you beat the bot? 🤖</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Bot plays randomly<br>Perfect for warm-up</div>
            <div class="diff-badge">×10 pts/win</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Bot blocks your wins<br>Think ahead!</div>
            <div class="diff-badge">×15 pts/win</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Perfect minimax bot<br>Can you draw?</div>
            <div class="diff-badge">×20 pts/draw</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div id="round-badge">Round <span id="round-num">1</span></div>
    <div id="turn-msg">Your turn!</div>

    <div id="ttt-board">
        <div class="cell" data-idx="0" onclick="playerMove(0)"></div>
        <div class="cell" data-idx="1" onclick="playerMove(1)"></div>
        <div class="cell" data-idx="2" onclick="playerMove(2)"></div>
        <div class="cell" data-idx="3" onclick="playerMove(3)"></div>
        <div class="cell" data-idx="4" onclick="playerMove(4)"></div>
        <div class="cell" data-idx="5" onclick="playerMove(5)"></div>
        <div class="cell" data-idx="6" onclick="playerMove(6)"></div>
        <div class="cell" data-idx="7" onclick="playerMove(7)"></div>
        <div class="cell" data-idx="8" onclick="playerMove(8)"></div>
    </div>

    <div class="game-controls">
        <button class="ctrl-btn primary"   onclick="newRound()">New Round</button>
        <button class="ctrl-btn secondary" onclick="endSession()">Finish</button>
    </div>
</div>

<!-- ── Result overlay (shown at session end) ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Well played!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">Play Again</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>

<div class="submitting-badge" id="submitting-badge">⏳ Saving score…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── PHP values ──
const GAME_ID    = 'tic_tac_toe';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── State machine ──
const STATE = { INIT:'INITIALISÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:   { mult: 10, label: 'Easy',   botDelay: 600 },
    medium: { mult: 15, label: 'Medium', botDelay: 500 },
    hard:   { mult: 20, label: 'Hard',   botDelay: 400 },
};

// ── Win patterns ──
const WIN_LINES = [
    [0,1,2],[3,4,5],[6,7,8], // rows
    [0,3,6],[1,4,7],[2,5,8], // cols
    [0,4,8],[2,4,6],         // diagonals
];

// ── Game state ──
let difficulty      = 'easy';
let board           = Array(9).fill(null); // null | 'X' | 'O'
let playerTurn      = true;   // true = player (X), false = bot (O)
let roundOver       = false;
let round           = 1;
let scoreYou        = 0, scoreBot = 0, scoreTie = 0;
let sessionScore    = 0;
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
        const res = await fetch(`../../../games/tic_tac_toe/tic_tac_toe_backend.php?action=start`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    gameState = STATE.PLAYING;
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    startTimestamp = Date.now();
    resetBoard();
}

// ── Reset board for a new round ──
function resetBoard() {
    board = Array(9).fill(null);
    playerTurn = true;
    roundOver  = false;

    document.querySelectorAll('.cell').forEach(c => {
        c.innerHTML = '';
        c.classList.remove('taken', 'win-x', 'win-o');
        c.style.pointerEvents = '';
    });
    document.getElementById('round-num').textContent = round;
    setTurnMsg('Your turn! ✏️');
}

// ── Player clicks a cell ──
function playerMove(idx) {
    if (!playerTurn || roundOver || gameState !== STATE.PLAYING) return;
    if (board[idx] !== null) return;

    placeSymbol(idx, 'X');
    if (collector && startTimestamp) collector.record('action_times', Date.now() - startTimestamp);
    startTimestamp = Date.now();

    const result = checkResult();
    if (result) { handleRoundEnd(result); return; }

    // Hand to bot
    playerTurn = false;
    setTurnMsg('Bot thinking… 🤖');
    lockBoard();
    setTimeout(() => botMove(), DIFF_CONFIG[difficulty].botDelay);
}

// ── Bot picks a move based on difficulty ──
function botMove() {
    if (roundOver) return;
    const idx = pickBotMove();
    placeSymbol(idx, 'O');

    const result = checkResult();
    if (result) { handleRoundEnd(result); return; }

    playerTurn = true;
    unlockBoard();
    setTurnMsg('Your turn! ✏️');
}

// ── Bot AI ──
function pickBotMove() {
    const empty = board.map((v,i) => v === null ? i : null).filter(v => v !== null);

    if (difficulty === 'easy') {
        // Pure random
        return empty[Math.floor(Math.random() * empty.length)];
    }

    if (difficulty === 'medium') {
        // 1. Win if possible
        const win = findWinningMove('O');
        if (win !== null) return win;
        // 2. Block player's win
        const block = findWinningMove('X');
        if (block !== null) return block;
        // 3. Random
        return empty[Math.floor(Math.random() * empty.length)];
    }

    // Hard: perfect minimax
    return minimax(board, 'O').index;
}

// Check if a symbol can win in one move
function findWinningMove(sym) {
    for (const line of WIN_LINES) {
        const vals = line.map(i => board[i]);
        const symCount  = vals.filter(v => v === sym).length;
        const nullCount = vals.filter(v => v === null).length;
        if (symCount === 2 && nullCount === 1) {
            return line[vals.indexOf(null)];
        }
    }
    return null;
}

// Minimax algorithm
function minimax(b, turn, depth = 0) {
    const winner = getWinner(b);
    if (winner === 'O') return { score:  10 - depth };
    if (winner === 'X') return { score: -10 + depth };
    const empty = b.map((v,i) => v === null ? i : null).filter(v => v !== null);
    if (empty.length === 0) return { score: 0 };

    const moves = [];
    for (const idx of empty) {
        const newBoard = [...b];
        newBoard[idx] = turn;
        const result = minimax(newBoard, turn === 'O' ? 'X' : 'O', depth + 1);
        moves.push({ index: idx, score: result.score });
    }

    if (turn === 'O') {
        const best = moves.reduce((a, m) => m.score > a.score ? m : a);
        return best;
    } else {
        const best = moves.reduce((a, m) => m.score < a.score ? m : a);
        return best;
    }
}

// Get winner from any board array (null if none)
function getWinner(b) {
    for (const [a, c, e] of WIN_LINES) {
        if (b[a] && b[a] === b[c] && b[a] === b[e]) return b[a];
    }
    return null;
}

// ── Place X or O symbol ──
function placeSymbol(idx, sym) {
    board[idx] = sym;
    const cell = document.querySelector(`.cell[data-idx="${idx}"]`);
    cell.classList.add('taken');
    cell.style.pointerEvents = 'none';
    cell.innerHTML = sym === 'X' ? svgX() : svgO();
}

function svgX() {
    return `<svg viewBox="0 0 60 60">
        <g class="x-mark">
            <line x1="12" y1="12" x2="48" y2="48"/>
            <line x1="48" y1="12" x2="12" y2="48"/>
        </g>
    </svg>`;
}
function svgO() {
    return `<svg viewBox="0 0 60 60">
        <g class="o-mark">
            <circle cx="30" cy="30" r="19"/>
        </g>
    </svg>`;
}

// ── Check board result ──
function checkResult() {
    for (const line of WIN_LINES) {
        const [a, b2, c] = line;
        if (board[a] && board[a] === board[b2] && board[a] === c) { /* never */ }
        if (board[a] && board[a] === board[b2] && board[b2] === board[c]) {
            return { winner: board[a], line };
        }
    }
    if (board.every(v => v !== null)) return { winner: null, line: null }; // tie
    return null; // game continues
}

// ── Handle end of a round ──
function handleRoundEnd(result) {
    roundOver = true;
    lockBoard();

    if (result.winner === 'X') {
        highlightWin(result.line, 'x');
        scoreYou++;
        const cfg = DIFF_CONFIG[difficulty];
        sessionScore += cfg.mult;
        if (collector) collector.record('matches', 1);
        setTurnMsg('You win! 🎉');
    } else if (result.winner === 'O') {
        highlightWin(result.line, 'o');
        scoreBot++;
        if (collector) collector.record('errors', 1);
        setTurnMsg('Bot wins! 🤖');
    } else {
        // Tie on Hard gives partial points
        if (difficulty === 'hard') sessionScore += Math.floor(DIFF_CONFIG.hard.mult / 2);
        scoreTie++;
        setTurnMsg("It's a tie! 🤝");
    }

    updateScoreBoard();
    round++;
}

// ── New round (within same session) ──
function newRound() {
    if (gameState !== STATE.PLAYING) return;
    resetBoard();
}

// ── Finish session and show final result ──
async function endSession() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    if (collector) await collector.flush();

    const elapsed = Math.max(3, Math.floor((Date.now() - startTimestamp) / 1000));

    let emoji, title;
    if (scoreYou > scoreBot) { emoji = '🎉'; title = 'You Win!'; }
    else if (scoreBot > scoreYou) { emoji = '😅'; title = 'Bot Wins!'; }
    else { emoji = '🤝'; title = 'All Square!'; }

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-title').textContent        = title;
    document.getElementById('result-score-display').textContent = `Score: ${sessionScore}`;
    document.getElementById('result-detail').textContent =
        `You ${scoreYou} – ${scoreBot} Bot · ${scoreTie} tie${scoreTie !== 1 ? 's' : ''} · ${DIFF_CONFIG[difficulty].label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(sessionScore, elapsed);
    gameState = STATE.SAVED;
}

// ── Submit to backend ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        const res = await fetch(`../../../games/tic_tac_toe/tic_tac_toe_backend.php?action=score`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                session_id:      serverSessionId,
                points,
                completion_time: completionTime,
                difficulty,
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
    document.getElementById('screen-game').style.display       = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    round = 1; scoreYou = 0; scoreBot = 0; scoreTie = 0; sessionScore = 0;
    updateScoreBoard();
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Helpers ──
function setTurnMsg(msg) {
    const el = document.getElementById('turn-msg');
    el.style.opacity = 0;
    setTimeout(() => { el.textContent = msg; el.style.opacity = 1; }, 150);
}
function lockBoard()   { document.querySelectorAll('.cell:not(.taken)').forEach(c => c.style.pointerEvents = 'none'); }
function unlockBoard() { document.querySelectorAll('.cell:not(.taken)').forEach(c => c.style.pointerEvents = ''); }
function highlightWin(line, sym) {
    line.forEach(i => document.querySelector(`.cell[data-idx="${i}"]`).classList.add(`win-${sym}`));
}
function updateScoreBoard() {
    document.getElementById('score-you').textContent = scoreYou;
    document.getElementById('score-bot').textContent = scoreBot;
    document.getElementById('score-tie').textContent = scoreTie;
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
            ctx.fillStyle=p.c+'55'; ctx.fill();
            p.x+=p.vx; p.y+=p.vy;
            if(p.x<0||p.x>canvas.width)  p.vx*=-1;
            if(p.y<0||p.y>canvas.height) p.vy*=-1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>