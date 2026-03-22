<?php
// views/child/games/whack_a_mole.php
// YOPY Whack-a-Mole | Category: Reaction / Speed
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
    <title>YOPY — Whack-a-Mole</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:   #FFB0D0;
            --rose-d: #e8789e;
            --yellow: #FFD700;
            --sky:    #4AACFF;
            --mint:   #4ECDC4;
            --violet: #9D3FFF;
            --bg:     #fff5f8;
            --shadow: 0 8px 24px rgba(232,120,158,.25);

            --grass:  #4ade80;
            --dirt:   #a16207;
            --hole:   #1c0a00;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background: url('../../../public/images/games/whack_a_mole/mario-bg.jpg') center/cover fixed, var(--bg); min-height: 100vh; overflow-x: hidden; }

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
        .hud-pill.timer-pill { color: #f59e0b; }
        .hud-pill.timer-pill.urgent { color: #ef4444; animation: tick .5s ease infinite alternate; }
        @keyframes tick { from { transform: scale(1); } to { transform: scale(1.12); } }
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
            padding: 20px 16px 40px; position: relative; z-index: 1; gap: 16px;
        }

        /* ── Streak badge ── */
        #streak-badge {
            font-family: 'Fredoka One', cursive; font-size: 15px; color: #f59e0b;
            min-height: 24px; transition: opacity .2s;
        }

        /* ── Board ── */
        #wam-board {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            padding: 24px;
            background: url('../../../public/images/games/whack_a_mole/soil.png') center/cover;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(0,0,0,.18), inset 0 2px 0 rgba(255,255,255,.15);
            border: 3px solid rgba(255,255,255,.25);
            width: min(420px, 95vw);
        }

        /* ── Hole ── */
        .hole {
            position: relative;
            aspect-ratio: 1;
            cursor: pointer;
            user-select: none;
        }

        /* Pipe image as tile */
        .hole-bg {
            position: absolute; inset: 0;
            background: url('../../../public/images/games/whack_a_mole/pipe.png') center/cover no-repeat;
            border-radius: 10px;
        }

        /* Keep opening hidden behind hole-bg — not needed visually with pipe img */
        .hole-opening { display: none; }

        /* Character sits on top of the hole, slides up/down */
        .character {
            position: absolute;
            left: 50%; bottom: 22%;
            transform: translateX(-50%) translateY(120%);
            width: 58%; aspect-ratio: 1;
            display: flex; align-items: center; justify-content: center;
            transition: transform .18s cubic-bezier(.34,1.56,.64,1);
            pointer-events: none;
            z-index: 2;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,.5));
        }
        .character img {
            width: 100%; height: 100%; object-fit: contain;
            user-select: none; -webkit-user-drag: none;
        }
        .hole.up .character   { transform: translateX(-50%) translateY(0%); }
        .hole.whacked .character { transform: translateX(-50%) translateY(-20%) scale(1.3) rotate(-8deg); }

        /* Whack flash ring */
        .hole::after {
            content: '';
            position: absolute; inset: 10%;
            border-radius: 50%;
            background: transparent;
            pointer-events: none;
            z-index: 3;
        }
        .hole.whacked::after {
            background: radial-gradient(circle, rgba(255,215,0,.7) 0%, transparent 70%);
            animation: whack-flash .3s ease forwards;
        }
        @keyframes whack-flash {
            0%   { opacity: 1; transform: scale(.5); }
            100% { opacity: 0; transform: scale(1.8); }
        }

        /* Score pop above the hole */
        .score-pop {
            position: absolute;
            left: 50%; top: 10%;
            transform: translateX(-50%) translateY(0);
            font-family: 'Fredoka One', cursive; font-size: 22px;
            pointer-events: none; z-index: 10;
            animation: pop-up .7s ease forwards;
        }
        .score-pop.positive { color: #fbbf24; text-shadow: 0 2px 6px rgba(0,0,0,.4); }
        .score-pop.negative { color: #f87171; text-shadow: 0 2px 6px rgba(0,0,0,.4); }
        @keyframes pop-up {
            0%   { opacity: 1; transform: translateX(-50%) translateY(0) scale(1); }
            60%  { opacity: 1; transform: translateX(-50%) translateY(-36px) scale(1.2); }
            100% { opacity: 0; transform: translateX(-50%) translateY(-52px) scale(.9); }
        }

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

        /* ── Animations ── */
        @keyframes float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        @keyframes bounce { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes wufff  { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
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
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="hud-pill timer-pill" id="timer-pill"><span>⏱</span><span id="hud-timer">30</span></div>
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
    <h1>Whack-a-Mole!</h1>
    <p>Whack the moles 🐾 — dodge the bombs 💣</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Slow moles<br>45 seconds</div>
            <div class="diff-badge">×1 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Faster moles<br>35 seconds</div>
            <div class="diff-badge">×1.5 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Lightning fast<br>25 seconds</div>
            <div class="diff-badge">×2 pts</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div id="streak-badge"></div>

    <div id="wam-board">
        <!-- 9 holes, built by JS -->
    </div>

    <div class="game-controls">
        <button class="ctrl-btn primary"   onclick="restartRound()">Restart</button>
        <button class="ctrl-btn secondary" onclick="goMenu()">Menu</button>
    </div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Time's up!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">Play Again</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving score…</div>

<!-- ── Audio ── -->
<audio id="snd-hit"      src="../../../public/sounds/whack_a_mole/game-music.mp3" preload="auto"></audio>
<audio id="snd-gameover" src="../../../public/sounds/whack_a_mole/game-over.mp3"  preload="auto"></audio>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── PHP values ──
const GAME_ID    = 'whack_a_mole';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── State machine ──
const STATE = { INIT:'INITIALISÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:   { moleMs: 1400, bombMs: 3000, timeLimit: 45, mult: 1,   label: 'Easy'   },
    medium: { moleMs: 950,  bombMs: 2200, timeLimit: 35, mult: 1.5, label: 'Medium' },
    hard:   { moleMs: 620,  bombMs: 1600, timeLimit: 25, mult: 2,   label: 'Hard'   },
};

// ── Character image paths ──
const IMG_BASE  = '../../../public/images/games/whack_a_mole/';
const MOLE_SRC  = IMG_BASE + 'monty-mole.png';
const BOMB_SRC  = IMG_BASE + 'piranha-plant.png'; // piranha plant acts as the "bomb" / hazard

// ── Game state ──
let difficulty      = 'easy';
let score           = 0;
let hits            = 0;
let misses          = 0;
let streak          = 0;
let bestStreak      = 0;
let timeLeft        = 45;
let timerInterval   = null;
let moleTimeout     = null;
let bombTimeout     = null;
let activeMoleHole  = null;
let activeBombHole  = null;
let serverSessionId = SESSION_ID;
let collector       = null;
let holes           = [];

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Build the 3×3 board ──
function buildBoard() {
    const board = document.getElementById('wam-board');
    board.innerHTML = '';
    holes = [];
    for (let i = 0; i < 9; i++) {
        const hole = document.createElement('div');
        hole.className = 'hole';
        hole.dataset.idx = i;
        hole.innerHTML = `
            <div class="hole-bg"></div>
            <div class="hole-opening"></div>
            <div class="character"></div>`;
        hole.addEventListener('click', onHoleClick);
        board.appendChild(hole);
        holes.push(hole);
    }
}

// ── Start game session ──
async function startGame() {
    if (gameState !== STATE.INIT) return;

    try {
        const res = await fetch(`../../../games/whack_a_mole/whack_a_mole_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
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

    buildBoard();
    resetStats();
    startTimer();
    scheduleMole();
    scheduleBomb();
}

function resetStats() {
    const cfg = DIFF_CONFIG[difficulty];
    score = 0; hits = 0; misses = 0; streak = 0; bestStreak = 0;
    timeLeft = cfg.timeLimit;
    updateHUD();
    setStreak('');
    document.getElementById('timer-pill').classList.remove('urgent');
}

// ── Timer ──
function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        timeLeft--;
        document.getElementById('hud-timer').textContent = timeLeft;
        if (timeLeft <= 10) document.getElementById('timer-pill').classList.add('urgent');
        if (timeLeft <= 0) endGame();
    }, 1000);
}

// ── Pop a mole ──
function scheduleMole() {
    if (gameState !== STATE.PLAYING) return;
    const cfg = DIFF_CONFIG[difficulty];
    // Small random jitter so rhythm isn't predictable
    const delay = cfg.moleMs * (0.7 + Math.random() * 0.6);

    moleTimeout = setTimeout(() => {
        hideMole();
        const idx = getRandomHole([activeBombHole ? parseInt(activeBombHole.dataset.idx) : -1]);
        activeMoleHole = holes[idx];
        showCharacter(activeMoleHole, MOLE_SRC, 'mole');
        // Auto-hide after the mole's display window
        moleTimeout = setTimeout(() => {
            if (activeMoleHole) {
                hideMole();
                misses++;
                scheduleMole();
            }
        }, cfg.moleMs);
    }, delay);
}

// ── Pop a bomb ──
function scheduleBomb() {
    if (gameState !== STATE.PLAYING) return;
    const cfg = DIFF_CONFIG[difficulty];
    const delay = cfg.bombMs * (0.8 + Math.random() * 0.4);

    bombTimeout = setTimeout(() => {
        hideBomb();
        const idx = getRandomHole([activeMoleHole ? parseInt(activeMoleHole.dataset.idx) : -1]);
        activeBombHole = holes[idx];
        showCharacter(activeBombHole, BOMB_SRC, 'bomb');
        bombTimeout = setTimeout(() => {
            if (activeBombHole) { hideBomb(); scheduleBomb(); }
        }, cfg.bombMs);
    }, delay);
}

// ── Show/hide characters ──
function showCharacter(hole, src, type) {
    const ch = hole.querySelector('.character');
    ch.innerHTML = `<img src="${src}" alt="${type}" draggable="false">`;
    hole.dataset.type = type;
    hole.classList.add('up');
}

function hideMole() {
    if (!activeMoleHole) return;
    activeMoleHole.classList.remove('up', 'whacked');
    activeMoleHole.querySelector('.character').innerHTML = '';
    activeMoleHole.dataset.type = '';
    activeMoleHole = null;
}

function hideBomb() {
    if (!activeBombHole) return;
    activeBombHole.classList.remove('up', 'whacked');
    activeBombHole.querySelector('.character').innerHTML = '';
    activeBombHole.dataset.type = '';
    activeBombHole = null;
}

// ── Click handler ──
function onHoleClick(e) {
    if (gameState !== STATE.PLAYING) return;
    const hole = e.currentTarget;
    const type = hole.dataset.type;

    if (type === 'mole') {
        // ✅ Hit a mole
        clearTimeout(moleTimeout);
        const cfg   = DIFF_CONFIG[difficulty];
        streak++;
        bestStreak  = Math.max(bestStreak, streak);
        const bonus  = streak >= 3 ? Math.floor(streak / 3) : 0; // combo bonus
        const pts    = Math.round((10 + bonus * 5) * cfg.mult);
        score       += pts;
        hits++;
        if (collector) collector.record('action_times', Date.now());

        hole.classList.add('whacked');
        playSound('snd-hit');
        showScorePop(hole, `+${pts}`, 'positive');
        setStreak(streak >= 3 ? `🔥 ${streak}× Combo! +${bonus*5} bonus` : '');

        setTimeout(() => { hideMole(); scheduleMole(); }, 220);
        updateHUD();

    } else if (type === 'bomb') {
        // 💥 Hit a bomb — penalty
        clearTimeout(bombTimeout);
        const cfg  = DIFF_CONFIG[difficulty];
        const pen  = Math.round(15 * cfg.mult);
        score      = Math.max(0, score - pen);
        streak     = 0;
        if (collector) collector.record('errors', 1);

        hole.classList.add('whacked');
        hole.querySelector('.character').innerHTML = '<span style="font-size:2em">💥</span>';
        showScorePop(hole, `-${pen}`, 'negative');
        setStreak('');

        setTimeout(() => { hideBomb(); scheduleBomb(); }, 300);
        updateHUD();
    }
    // clicking an empty hole does nothing
}

// ── Floating score pop ──
function showScorePop(hole, text, cls) {
    const pop = document.createElement('div');
    pop.className = `score-pop ${cls}`;
    pop.textContent = text;
    hole.appendChild(pop);
    setTimeout(() => pop.remove(), 700);
}

// ── Sound helper (silently ignores if files missing) ──
function playSound(id, fromStart = true) {
    try {
        const el = document.getElementById(id);
        if (!el) return;
        if (fromStart) { el.pause(); el.currentTime = 0; }
        el.play().catch(() => {});
    } catch(e) {}
}

// ── Helpers ──
function getRandomHole(excludeIdxs = []) {
    const available = Array.from({length:9}, (_,i) => i).filter(i => !excludeIdxs.includes(i));
    return available[Math.floor(Math.random() * available.length)];
}

function setStreak(msg) {
    const el = document.getElementById('streak-badge');
    el.textContent = msg;
}

function updateHUD() {
    document.getElementById('hud-score').textContent = score;
}

// ── Restart within same difficulty ──
function restartRound() {
    if (gameState !== STATE.PLAYING) return;
    clearInterval(timerInterval);
    clearTimeout(moleTimeout);
    clearTimeout(bombTimeout);
    hideMole(); hideBomb();
    buildBoard();
    resetStats();
    startTimer();
    scheduleMole();
    scheduleBomb();
}

// ── End game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;

    clearInterval(timerInterval);
    clearTimeout(moleTimeout);
    clearTimeout(bombTimeout);
    hideMole(); hideBomb();

    if (collector) await collector.flush();
    playSound('snd-gameover');

    const cfg     = DIFF_CONFIG[difficulty];
    const elapsed = cfg.timeLimit;

    let emoji, title;
    if      (score >= 200) { emoji = '🏆'; title = 'Amazing!'; }
    else if (score >= 100) { emoji = '🎉'; title = 'Great job!'; }
    else if (score >=  50) { emoji = '👍'; title = 'Not bad!'; }
    else                   { emoji = '😅'; title = 'Keep trying!'; }

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-title').textContent        = title;
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `${hits} hit${hits!==1?'s':''} · ${bestStreak}× best combo · ${cfg.label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, elapsed);
    gameState = STATE.SAVED;
}

async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        const res = await fetch(`../../../games/whack_a_mole/whack_a_mole_backend.php?action=score`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
        if (res.status === 409) console.warn('BR-05');
        if (res.status === 422) console.warn('BR-06');
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

// ── Navigation ──
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    try { const g = document.getElementById('snd-gameover'); g.pause(); g.currentTime = 0; } catch(e) {}
    document.getElementById('screen-game').style.display       = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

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