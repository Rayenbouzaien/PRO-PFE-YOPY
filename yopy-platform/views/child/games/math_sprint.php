<?php
// views/child/games/math_sprint.php
// YOPY Math Sprint | Category: Cognitive / Math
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
    <title>YOPY — Math Sprint</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Oxanium:wght@600;800&family=PT+Mono&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:    #FFB0D0;
            --rose-d:  #e8789e;
            --yellow:  #FFD700;
            --violet:  #9D3FFF;
            --mint:    #4ECDC4;
            --sky:     #4AACFF;
            --bg:      #fff5f8;
            --shadow:  0 8px 24px rgba(232,120,158,.25);
            --success: #0f9e02;
            --danger:  #d61717;
            --select:  #4AACFF;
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
        .hud-pill.timer-pill { color: #f59e0b; }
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
        #screen-difficulty p  { font-size: 16px; color: #888; text-align: center; }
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
        .diff-card .diff-info  { font-size: 12px; color: #999; line-height: 1.6; }
        .diff-card .diff-badge { margin-top: 8px; padding: 4px 12px; background: var(--rose); border-radius: 999px; font-size: 11px; color: white; font-weight: 700; }
        .diff-card .best-time  { margin-top: 8px; font-size: 12px; color: #aaa; }
        .diff-card .best-time span { color: var(--violet); font-weight: 800; }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 15px 50px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); }

        /* ── Countdown screen ── */
        #screen-countdown {
            display: none; flex-direction: column; align-items: center;
            justify-content: center; min-height: calc(100vh - 70px);
            position: relative; z-index: 1;
        }
        #countdown-num {
            font-family: 'Oxanium', sans-serif; font-size: 140px; font-weight: 800;
            color: var(--violet); line-height: 1;
            animation: pulse-num .9s ease infinite alternate;
        }
        @keyframes pulse-num { from{transform:scale(1)} to{transform:scale(1.08)} }
        #countdown-label { font-size: 18px; color: #aaa; margin-top: 12px; }

        /* ── Game screen ── */
        #screen-game {
            display: none; flex-direction: column;
            min-height: calc(100vh - 70px);
            position: relative; z-index: 1;
        }

        /* Progress bar */
        #progress-bar-wrap { height: 6px; background: #f0e8ff; flex-shrink: 0; }
        #progress-bar      { height: 100%; background: var(--violet); width: 0; transition: width .3s ease; }

        /* Equation scroll area — fills viewport minus topbar (approx 70px) and btn-row (72px) */
        #eq-scroll {
            height: calc(100vh - 70px - 72px - 6px); /* topbar + btn-row + progress-bar */
            overflow-y: scroll; scroll-behavior: auto;
            scrollbar-width: none; position: relative;
        }
        #eq-scroll::-webkit-scrollbar { display: none; }

        .eq-spacer-top    { height: 50vh; } /* centres item[0] under the band on start */
        .eq-spacer-bottom { height: 160px; }

        /* Highlight band - the currently active equation */
        #eq-highlight {
            position: fixed; left: 0; right: 0;
            height: 80px; background: var(--select);
            z-index: 2; pointer-events: none;
            opacity: .18;
            transition: top .15s;
        }

        .eq-item {
            height: 80px; display: flex; align-items: center; justify-content: center;
            font-family: 'Oxanium', sans-serif; font-size: clamp(22px, 4vw, 32px);
            font-weight: 600; color: #222; position: relative; z-index: 3;
            transition: opacity .25s;
        }
        .eq-item.done { opacity: .35; }
        .eq-item.correct-flash { color: var(--success); }
        .eq-item.wrong-flash   { color: var(--danger); }

        /* Right / Wrong buttons — fixed to bottom so always visible regardless of layout */
        #btn-row {
            display: flex; gap: 0;
            background: #111;
            position: fixed; bottom: 0; left: 0; right: 0;
            z-index: 50;
        }
        .judge-btn {
            flex: 1; height: 72px; border: none; cursor: pointer;
            font-family: 'Oxanium', sans-serif; font-size: 24px; font-weight: 800;
            color: white; letter-spacing: 1px; transition: filter .15s, transform .1s;
            -webkit-tap-highlight-color: transparent;
        }
        .judge-btn:active { filter: brightness(1.25); transform: scale(.97); }
        #btn-wrong { background: var(--danger); }
        #btn-right { background: var(--success); }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,240,246,.94); backdrop-filter: blur(10px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 14px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 64px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 38px; color: var(--rose-d); }
        .result-time   { font-family: 'Oxanium', sans-serif; font-size: 72px; font-weight: 800; color: var(--success); line-height: 1; }
        .result-breakdown { font-size: 15px; color: #888; display: flex; flex-direction: column; gap: 4px; }
        .result-breakdown .penalty { color: var(--danger); }
        .result-btns   { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; margin-top: 6px; }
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
        <div class="hud-pill timer-pill"><span>⏱</span><span id="hud-timer">0.0s</span></div>
        <div class="hud-pill"><span>Q</span><span id="hud-progress">0/0</span></div>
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
    <h1>Math Sprint</h1>
    <p>True or False? Judge every equation as fast as you can! ⚡</p>

    <div style="background:white;border-radius:16px;padding:16px 24px;box-shadow:var(--shadow);max-width:480px;width:90%;font-size:14px;color:#555;line-height:1.7;text-align:left;">
        <div style="font-family:'Fredoka One',cursive;font-size:16px;color:var(--violet);margin-bottom:10px;">📖 How to play</div>
        <div style="display:flex;flex-direction:column;gap:8px;">
            <div>👀 A multiplication equation scrolls into the centre of the screen.</div>
            <div>✅ Tap <b style="color:var(--success)">✓ Right</b> if the equation is correct — e.g. <code style="background:#f0e8ff;padding:2px 6px;border-radius:4px;">3 × 4 = 12</code></div>
            <div>❌ Tap <b style="color:var(--danger)">✗ Wrong</b> if it's incorrect — e.g. <code style="background:#f0e8ff;padding:2px 6px;border-radius:4px;">3 × 4 = 13</code></div>
            <div>⏱ Your time is measured — each wrong answer adds a <b>+0.5s</b> penalty.</div>
            <div>⌨️ Keyboard: <b>→ Enter</b> = Right &nbsp;|&nbsp; <b>← Space</b> = Wrong</div>
        </div>
    </div>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">10 questions<br>Tables 1–5</div>
            <div class="diff-badge">×1 pts</div>
            <div class="best-time">Best: <span id="best-easy">—</span></div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">25 questions<br>Tables 1–9</div>
            <div class="diff-badge">×2 pts</div>
            <div class="best-time">Best: <span id="best-medium">—</span></div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">50 questions<br>Tables 1–12</div>
            <div class="diff-badge">×3 pts</div>
            <div class="best-time">Best: <span id="best-hard">—</span></div>
        </div>
    </div>

    <button class="btn-start" onclick="startCountdown()">Start!</button>
</div>

<!-- ── Countdown ── -->
<div id="screen-countdown">
    <div id="countdown-num">3</div>
    <div id="countdown-label">Get ready…</div>
</div>

<!-- ── Game ── -->
<div id="screen-game">
    <div id="progress-bar-wrap"><div id="progress-bar"></div></div>
    <div id="eq-highlight"></div>
    <div id="eq-scroll">
        <div class="eq-spacer-top"></div>
        <div id="eq-list"></div>
        <div class="eq-spacer-bottom"></div>
    </div>
    <div id="btn-row">
        <button class="judge-btn" id="btn-wrong" onclick="judge(false)">✗ Wrong</button>
        <button class="judge-btn" id="btn-right" onclick="judge(true)">✓ Right</button>
    </div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Done!</div>
    <div class="result-time" id="result-time">0.0s</div>
    <div class="result-breakdown">
        <div>Base time: <span id="res-base">0.0s</span></div>
        <div class="penalty">Penalty: +<span id="res-penalty">0.0s</span></div>
    </div>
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
const GAME_ID    = 'math_sprint';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── State ──
const STATE = { INIT:'INITIALISÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:   { questions: 10, maxFactor: 5,  mult: 1, label: 'Easy'   },
    medium: { questions: 25, maxFactor: 9,  mult: 2, label: 'Medium' },
    hard:   { questions: 50, maxFactor: 12, mult: 3, label: 'Hard'   },
};

// ── Game state ──
let difficulty      = 'easy';
let equations       = [];      // [{display, correct}]
let playerGuesses   = [];      // true/false per question
let currentIdx      = 0;
let timerInterval   = null;
let timePlayed      = 0;
let penaltyTime     = 0;
let serverSessionId = SESSION_ID;
let collector       = null;

// ── Best scores (sessionStorage) ──
const BEST_KEY = { easy:'ms_best_easy', medium:'ms_best_medium', hard:'ms_best_hard' };
function loadBest() {
    ['easy','medium','hard'].forEach(d => {
        try {
            const v = sessionStorage.getItem(BEST_KEY[d]);
            document.getElementById(`best-${d}`).textContent = v ? v + 's' : '—';
        } catch(e) {}
    });
}
function saveBest(diff, time) {
    try {
        const k = BEST_KEY[diff];
        const cur = parseFloat(sessionStorage.getItem(k) || '9999');
        if (time < cur) {
            sessionStorage.setItem(k, time.toFixed(1));
            document.getElementById(`best-${diff}`).textContent = time.toFixed(1) + 's';
        }
    } catch(e) {}
}

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Equation generator ──
function getRandomInt(max) { return Math.floor(Math.random() * max) + 1; }

function generateEquations() {
    const cfg  = DIFF_CONFIG[difficulty];
    const q    = cfg.questions;
    const maxF = cfg.maxFactor;
    const correctCount = getRandomInt(q - 1); // at least 1 wrong
    const wrongCount   = q - correctCount;
    const arr  = [];

    for (let i = 0; i < correctCount; i++) {
        const a = getRandomInt(maxF), b = getRandomInt(maxF);
        arr.push({ display: `${a} × ${b} = ${a * b}`, correct: true });
    }
    for (let i = 0; i < wrongCount; i++) {
        const a = getRandomInt(maxF), b = getRandomInt(maxF);
        const real = a * b;
        // Three wrong-answer formats
        const wrongs = [
            `${a} × ${b + 1} = ${real}`,
            `${a} × ${b} = ${real - 1}`,
            `${a + 1} × ${b} = ${real}`,
        ];
        arr.push({ display: wrongs[getRandomInt(3) - 1], correct: false });
    }

    // Fisher-Yates shuffle
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}

// ── Build equation DOM ──
function buildEqList() {
    const list = document.getElementById('eq-list');
    list.innerHTML = '';
    equations.forEach((eq, idx) => {
        const el = document.createElement('div');
        el.className = 'eq-item';
        el.id = `eq-${idx}`;
        el.textContent = eq.display;
        list.appendChild(el);
    });
}

// ── Position the highlight band ── 
function positionHighlight() {
    // Just centre the highlight band vertically in the scroll area
    const topbar    = document.querySelector('.topbar').getBoundingClientRect().bottom;
    const progH     = document.getElementById('progress-bar-wrap').offsetHeight;
    const btnH      = document.getElementById('btn-row').offsetHeight;
    const available = window.innerHeight - topbar - progH - btnH;
    const bandTop   = topbar + progH + (available / 2) - 40;
    document.getElementById('eq-highlight').style.top = bandTop + 'px';
}

// ── Start countdown then game ──
async function startCountdown() {
    // Call backend to register session
    try {
        const res = await fetch(`../../../games/math_sprint/math_sprint_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    // Switch to countdown screen
    document.getElementById('screen-difficulty').style.display = 'none';
    const cd = document.getElementById('screen-countdown');
    cd.style.display = 'flex';
    cd.classList.add('wufff-enter');

    // Build equations during countdown
    equations     = generateEquations();
    playerGuesses = [];
    currentIdx    = 0;
    timePlayed    = 0;
    penaltyTime   = 0;
    buildEqList();

    // 3-2-1-GO
    let count = 3;
    document.getElementById('countdown-num').textContent = count;
    document.getElementById('countdown-label').textContent = 'Get ready…';

    await new Promise(resolve => {
        const interval = setInterval(() => {
            count--;
            if (count === 0) {
                document.getElementById('countdown-num').textContent = 'GO!';
                document.getElementById('countdown-label').textContent = '';
            } else if (count < 0) {
                clearInterval(interval);
                resolve();
            } else {
                document.getElementById('countdown-num').textContent = count;
            }
        }, 1000);
    });

    showGameScreen();
}

function showGameScreen() {
    document.getElementById('screen-countdown').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    gameState = STATE.PLAYING;
    updateProgress();

    // Wait one frame for the browser to lay out before measuring or scrolling
    requestAnimationFrame(() => {
        positionHighlight();
        // Scroll item[0] into the centre of the scroll container
        const first = document.getElementById('eq-0');
        if (first) first.scrollIntoView({ behavior: 'auto', block: 'center' });
    });

    // Start timer
    timerInterval = setInterval(() => {
        timePlayed += 0.1;
        document.getElementById('hud-timer').textContent = timePlayed.toFixed(1) + 's';
    }, 100);
}

// ── Judge a question ──
function judge(guessedCorrect) {
    if (gameState !== STATE.PLAYING) return;
    if (currentIdx >= equations.length) return;

    const eq  = equations[currentIdx];
    const hit = (guessedCorrect === eq.correct);

    // Visual flash
    const el = document.getElementById(`eq-${currentIdx}`);
    el.classList.add(hit ? 'correct-flash' : 'wrong-flash');
    setTimeout(() => el.classList.add('done'), 200);

    playerGuesses.push(guessedCorrect);
    if (collector) collector.record(hit ? 'matches' : 'errors', 1);

    currentIdx++;
    updateProgress();

    // scrollIntoView centres the target item in the scroll container — 
    // the browser knows exactly where it is, no manual offset maths needed.
    const nextEl = document.getElementById(`eq-${currentIdx}`);
    if (nextEl) nextEl.scrollIntoView({ behavior: 'smooth', block: 'center' });

    if (currentIdx >= equations.length) {
        setTimeout(() => endGame(), 300);
    }
}

// ── Progress ──
function updateProgress() {
    const cfg = DIFF_CONFIG[difficulty];
    document.getElementById('hud-progress').textContent = `${currentIdx}/${cfg.questions}`;
    document.getElementById('progress-bar').style.width = `${(currentIdx / cfg.questions) * 100}%`;
}

// ── End game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    clearInterval(timerInterval);

    if (collector) await collector.flush();

    // Calculate penalties
    equations.forEach((eq, idx) => {
        if (playerGuesses[idx] !== eq.correct) penaltyTime += 0.5;
    });

    const finalTime = timePlayed + penaltyTime;
    saveBest(difficulty, finalTime);

    // Score = max(0, 1000 - finalTime×10) × mult
    const cfg   = DIFF_CONFIG[difficulty];
    const score = Math.max(0, Math.round((1000 - finalTime * 10) * cfg.mult));

    // Show result
    let emoji, title;
    if      (finalTime < 20)  { emoji = '🏆'; title = 'Lightning fast!'; }
    else if (finalTime < 40)  { emoji = '🎉'; title = 'Great sprint!'; }
    else if (finalTime < 70)  { emoji = '👍'; title = 'Good effort!'; }
    else                      { emoji = '😅'; title = 'Keep practising!'; }

    document.getElementById('result-emoji').textContent = emoji;
    document.getElementById('result-title').textContent = title;
    document.getElementById('result-time').textContent  = finalTime.toFixed(1) + 's';
    document.getElementById('res-base').textContent     = timePlayed.toFixed(1) + 's';
    document.getElementById('res-penalty').textContent  = penaltyTime.toFixed(1) + 's';
    document.getElementById('result-overlay').classList.add('show');

    const elapsed = Math.max(3, Math.round(timePlayed));
    await submitScore(score, elapsed);
    gameState = STATE.SAVED;
}

// ── Submit ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/math_sprint/math_sprint_backend.php?action=score`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

// ── Navigation ──
function playAgain() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    loadBest();
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Keyboard support — Space/ArrowLeft=Wrong, Enter/ArrowRight=Right ──
document.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    if (e.key === 'ArrowRight' || e.key === 'Enter') { e.preventDefault(); judge(true); }
    if (e.key === 'ArrowLeft'  || e.key === ' ')     { e.preventDefault(); judge(false); }
});

// ── Init ──
loadBest();
window.addEventListener('resize', () => {
    if (gameState === STATE.PLAYING) {
        requestAnimationFrame(() => {
            positionHighlight();
            const el = document.getElementById(`eq-${currentIdx}`);
            if (el) el.scrollIntoView({ behavior: 'auto', block: 'center' });
        });
    }
});

// ── Particle canvas ──
(function particles() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 40; i++) pts.push({
        px: Math.random()*c.width, py: Math.random()*c.height,
        r: Math.random()*3+1, vx:(Math.random()-.5)*.4, vy:(Math.random()-.5)*.4,
        col: COLORS[Math.floor(Math.random()*COLORS.length)],
    });
    function draw() {
        x.clearRect(0,0,c.width,c.height);
        pts.forEach(p => {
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