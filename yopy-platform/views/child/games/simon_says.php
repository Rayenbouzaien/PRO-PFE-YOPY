<?php
// views/child/games/simon_says.php
// YOPY Simon Says Game | Category: Cognitive / Memory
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
    <title>YOPY — Simon Says</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Press+Start+2P&display=swap" rel="stylesheet">
    <style>
        /* ── YOPY Design System — Child Interface ── */
        :root {
            --rose:       #FFB0D0;
            --rose-d:     #e8789e;
            --yellow:     #FFD700;
            --sky:        #4AACFF;
            --mint:       #4ECDC4;
            --violet:     #9D3FFF;
            --bg:         #fff5f8;
            --radius:     14px;
            --shadow:     0 8px 24px rgba(232,120,158,.25);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Particles ── */
        #particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

        /* ── Topbar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 24px;
            background: white;
            box-shadow: 0 2px 12px rgba(255,176,208,.3);
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-logo {
            font-family: 'Fredoka One', cursive; font-size: 26px;
            background: linear-gradient(135deg, var(--violet), #F000F5);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .topbar-score {
            display: flex; align-items: center; gap: 8px;
            font-family: 'Fredoka One', cursive; font-size: 20px; color: var(--violet);
        }
        .topbar-score span { font-size: 13px; color: #aaa; font-family: 'Nunito', sans-serif; }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .topbar-buddy {
            display: flex; align-items: center; gap: 8px;
            font-size: 14px; color: #888;
        }
        .buddy-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--rose); display: flex; align-items: center;
            justify-content: center; font-size: 20px;
            animation: float 3s ease-in-out infinite;
        }
        .btn-back {
            font-family: 'Fredoka One', cursive; font-size: 14px;
            background: white; color: var(--violet);
            border: 2px solid var(--violet); border-radius: 999px;
            padding: 7px 18px; cursor: pointer; text-decoration: none;
            transition: all .2s;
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
            padding: 32px 28px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer;
            border: 3px solid transparent; transition: all .25s; min-width: 160px;
        }
        .diff-card:hover { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon { font-size: 40px; margin-bottom: 10px; }
        .diff-card .diff-name {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            color: var(--rose-d); margin-bottom: 6px;
        }
        .diff-card .diff-info { font-size: 13px; color: #999; }
        .diff-card .diff-badge {
            margin-top: 10px; padding: 4px 12px;
            background: var(--rose); border-radius: 999px;
            font-size: 12px; color: white; font-weight: 700;
        }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 16px 52px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(255,176,208,.6); }

        /* ── Game Screen ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 20px 16px 32px; position: relative; z-index: 1; gap: 20px;
        }

        /* ── HUD ── */
        .hud { display: flex; gap: 16px; flex-wrap: wrap; justify-content: center; }
        .hud-pill {
            background: white; border-radius: 999px;
            padding: 8px 20px; box-shadow: 0 3px 12px rgba(255,176,208,.2);
            font-family: 'Fredoka One', cursive; font-size: 18px; color: var(--violet);
            display: flex; gap: 6px; align-items: center;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 13px; color: #aaa; }

        /* ── Status message ── */
        #status-msg {
            font-family: 'Fredoka One', cursive; font-size: 26px;
            color: var(--rose-d); text-align: center; min-height: 40px;
            transition: opacity .3s;
        }

        /* ── Simon Board ── */
        #simon-board {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 14px;
            width: min(380px, 90vw);
            height: min(380px, 90vw);
        }

        .simon-btn {
            border-radius: 28px;
            border: 5px solid rgba(0,0,0,.15);
            cursor: pointer;
            transition: transform .1s, filter .1s, box-shadow .15s;
            position: relative;
            overflow: hidden;
        }
        .simon-btn::after {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(circle at 35% 35%, rgba(255,255,255,.35), transparent 60%);
            border-radius: inherit;
        }
        .simon-btn:hover { transform: scale(1.03); }
        .simon-btn.disabled { cursor: default; pointer-events: none; }

        #btn-green  { background: #2ecc71; box-shadow: 0 6px 20px rgba(46,204,113,.35); border-radius: 28px 8px 8px 8px; }
        #btn-red    { background: #e74c3c; box-shadow: 0 6px 20px rgba(231,76,60,.35);  border-radius: 8px 28px 8px 8px; }
        #btn-yellow { background: #f1c40f; box-shadow: 0 6px 20px rgba(241,196,15,.35); border-radius: 8px 8px 8px 28px; }
        #btn-blue   { background: #3498db; box-shadow: 0 6px 20px rgba(52,152,219,.35); border-radius: 8px 8px 28px 8px; }

        .simon-btn.lit { filter: brightness(1.7) saturate(1.2); transform: scale(1.05); }
        .simon-btn.pressed { filter: brightness(1.5); transform: scale(0.96); }

        /* ── High Score badge ── */
        #highscore-badge {
            font-family: 'Fredoka One', cursive; font-size: 15px;
            color: #aaa; display: flex; align-items: center; gap: 6px;
        }
        #highscore-badge em { color: var(--yellow); font-style: normal; }

        /* ── Result Overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,240,246,.92); backdrop-filter: blur(8px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 20px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 72px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 46px; color: var(--rose-d); }
        .result-score  { font-family: 'Fredoka One', cursive; font-size: 34px; color: var(--violet); }
        .result-detail { font-size: 15px; color: #999; }
        .result-btns   { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 14px 40px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-menu {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 14px 40px; cursor: pointer; transition: all .2s;
        }
        .btn-menu:hover { background: #fdf5ff; transform: translateY(-3px); }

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
        @keyframes wufff  {
            0%   { clip-path: circle(0% at 50% 50%); opacity:0; }
            100% { clip-path: circle(150% at 50% 50%); opacity:1; }
        }
        .wufff-enter { animation: wufff .5s cubic-bezier(.4,0,.2,1) forwards; }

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
    <div class="topbar-score">
        <span>Score</span>
        <span id="hud-score-top">0</span>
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
    <h1>Simon Says</h1>
    <p>Watch the pattern — repeat it back! 🎨</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Slow flashes<br>More time to think</div>
            <div class="diff-badge">×10 pts/level</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Normal speed<br>Stay focused!</div>
            <div class="diff-badge">×15 pts/level</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Fast flashes<br>Lightning reflexes!</div>
            <div class="diff-badge">×20 pts/level</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game Screen ── -->
<div id="screen-game">
    <div class="hud">
        <div class="hud-pill"><span>Level</span><span id="hud-level">1</span></div>
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="hud-pill"><span>Errors</span><span id="hud-errors">0</span></div>
    </div>

    <div id="highscore-badge">🏆 Best: <em id="hud-highscore">0</em></div>

    <div id="status-msg">Get ready…</div>

    <div id="simon-board">
        <div id="btn-green"  class="simon-btn disabled" data-color="green"></div>
        <div id="btn-red"    class="simon-btn disabled" data-color="red"></div>
        <div id="btn-yellow" class="simon-btn disabled" data-color="yellow"></div>
        <div id="btn-blue"   class="simon-btn disabled" data-color="blue"></div>
    </div>
</div>

<!-- ── Result Overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Great job!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">Play Again</button>
        <button class="btn-menu" onclick="goMenu()">Menu</button>
    </div>
</div>

<div class="submitting-badge" id="submitting-badge">⏳ Saving score…</div>

<!-- ── Shared scripts ── -->
<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<!-- jQuery (used for fade animation on Simon buttons) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
        crossorigin="anonymous"></script>

<script>
// ── PHP session values ──
const GAME_ID    = 'simon_says';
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
    easy:   { flashMs: 800, pauseMs: 300, mult: 10, label: 'Easy'   },
    medium: { flashMs: 550, pauseMs: 250, mult: 15, label: 'Medium' },
    hard:   { flashMs: 350, pauseMs: 200, mult: 20, label: 'Hard'   },
};

// ── Game state ──
let difficulty     = 'easy';
let pattern        = [];       // computer's sequence
let playerIndex    = 0;        // how far the player is through the current sequence
let level          = 1;
let score          = 0;
let errors         = 0;
let highScore      = 0;
let isShowingSeq   = false;    // true while computer is flashing
let serverSessionId = SESSION_ID;
let collector      = null;
let startTimestamp = null;

const COLORS = ['green', 'red', 'yellow', 'blue'];

// ── Sound paths (relative to this file) ──
// Sounds live at: public/sounds/simon_says/{color}.mp3
function playSound(color) {
    try {
        const audio = new Audio(`../../../public/sounds/simon_says/${color}.mp3`);
        audio.play().catch(() => {}); // silently fail if autoplay blocked
    } catch(e) {}
}

// ── High score (PHP session via backend; fall back to sessionStorage) ──
function loadHighScore() {
    try { highScore = parseInt(sessionStorage.getItem('simon_hs') || '0') || 0; } catch(e) {}
    document.getElementById('hud-highscore').textContent = highScore;
}
function saveHighScore(val) {
    if (val > highScore) {
        highScore = val;
        try { sessionStorage.setItem('simon_hs', highScore); } catch(e) {}
        document.getElementById('hud-highscore').textContent = highScore;
    }
}

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start Game ──
async function startGame() {
    if (gameState !== STATE.INIT) return;

    // Call backend to create game session
    try {
        const res = await fetch(`../../../games/simon_says/simon_says_backend.php?action=start`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) { /* offline dev — continue */ }

    gameState = STATE.STARTED;

    // BehaviorCollector
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    // Switch screens
    document.getElementById('screen-difficulty').style.display = 'none';
    const gameScreen = document.getElementById('screen-game');
    gameScreen.style.display = 'flex';
    gameScreen.classList.add('wufff-enter');

    loadHighScore();

    // Reset state
    pattern = []; playerIndex = 0; level = 1; score = 0; errors = 0;
    startTimestamp = Date.now();
    updateHUD();

    gameState = STATE.PLAYING; // BR-07: EN_COURS from first computer flash
    await nextRound();
}

// ── Next round: add one colour to pattern, then play sequence ──
async function nextRound() {
    playerIndex = 0;
    const cfg = DIFF_CONFIG[difficulty];
    pattern.push(COLORS[Math.floor(Math.random() * 4)]);

    setStatus(`Level ${level} — watch! 👀`);
    disableBtns();
    isShowingSeq = true;

    // Small pause before sequence starts
    await sleep(600);

    for (const color of pattern) {
        await flashBtn(color, cfg.flashMs, cfg.pauseMs);
    }

    isShowingSeq = false;
    enableBtns();
    setStatus(`Your turn! 🎯 (${pattern.length} step${pattern.length > 1 ? 's' : ''})`);
}

// ── Flash a button (computer animation) ──
function flashBtn(color, flashMs, pauseMs) {
    return new Promise(resolve => {
        playSound(color);
        const el = document.getElementById(`btn-${color}`);
        el.classList.add('lit');
        setTimeout(() => {
            el.classList.remove('lit');
            setTimeout(resolve, pauseMs);
        }, flashMs);
    });
}

// ── Player clicks a button ──
function onPlayerClick(color) {
    if (isShowingSeq || gameState !== STATE.PLAYING) return;

    // Visual feedback
    const el = document.getElementById(`btn-${color}`);
    el.classList.add('pressed');
    setTimeout(() => el.classList.remove('pressed'), 200);
    playSound(color);

    // Record behavior signal
    if (collector && startTimestamp) {
        collector.record('action_times', Date.now() - startTimestamp);
        startTimestamp = Date.now();
    }

    if (color === pattern[playerIndex]) {
        // ✅ Correct
        playerIndex++;
        if (playerIndex === pattern.length) {
            // Completed this level
            const cfg = DIFF_CONFIG[difficulty];
            score += level * cfg.mult;
            level++;
            saveHighScore(score);
            updateHUD();
            setStatus(`Nice! 🎉`);
            if (collector) collector.record('matches', 1);
            disableBtns();
            setTimeout(() => nextRound(), 800);
        }
    } else {
        // ❌ Wrong
        errors++;
        if (collector) { collector.record('errors', 1); collector.record('attempts', 1); }
        playSound('wrong');
        updateHUD();
        endGame();
    }
}

// ── End Game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    disableBtns();
    saveHighScore(score);

    if (collector) await collector.flush();

    const cfg = DIFF_CONFIG[difficulty];
    const elapsed = Math.floor((Date.now() - (startTimestamp || Date.now())) / 1000);

    // Show result overlay
    document.getElementById('result-emoji').textContent        = level > 3 ? '🎉' : '😅';
    document.getElementById('result-title').textContent        = level > 3 ? 'Amazing!' : 'Game Over!';
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `Reached level ${level - 1} · ${errors} error${errors !== 1 ? 's' : ''} · ${cfg.label}`;
    document.getElementById('result-overlay').classList.add('show');

    // Submit to backend
    await submitScore(score, Math.max(3, elapsed));
    gameState = STATE.SAVED;
}

// ── Submit score to backend ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        const res = await fetch(`../../../games/simon_says/simon_says_backend.php?action=score`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                session_id:      serverSessionId,
                points:          points,
                completion_time: completionTime,
                difficulty:      difficulty
            })
        });
        if (res.status === 409) console.warn('Score already submitted (BR-05)');
        if (res.status === 422) console.warn('Score rejected — invalid (BR-06)');
    } catch(e) { console.warn('Score submission failed:', e); }
    finally { badge.classList.remove('show'); }
}

// ── Navigation ──
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    pattern = []; playerIndex = 0; level = 1; score = 0; errors = 0;
    updateHUD();
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Helpers ──
function sleep(ms) { return new Promise(r => setTimeout(r, ms)); }

function setStatus(msg) {
    const el = document.getElementById('status-msg');
    el.style.opacity = 0;
    setTimeout(() => { el.textContent = msg; el.style.opacity = 1; }, 150);
}

function updateHUD() {
    document.getElementById('hud-level').textContent     = level;
    document.getElementById('hud-score').textContent     = score;
    document.getElementById('hud-score-top').textContent = score;
    document.getElementById('hud-errors').textContent    = errors;
}

function disableBtns() {
    document.querySelectorAll('.simon-btn').forEach(b => b.classList.add('disabled'));
}
function enableBtns() {
    document.querySelectorAll('.simon-btn').forEach(b => b.classList.remove('disabled'));
}

// ── Particle canvas (UX-07) ──
(function particles() {
    const canvas = document.getElementById('particles');
    const ctx    = canvas.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];

    function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);

    for (let i = 0; i < 50; i++) {
        pts.push({
            x: Math.random() * window.innerWidth, y: Math.random() * window.innerHeight,
            r: Math.random() * 3 + 1, vx: (Math.random() - .5) * .4, vy: (Math.random() - .5) * .4,
            c: COLORS[Math.floor(Math.random() * COLORS.length)],
        });
    }

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        pts.forEach(p => {
            ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.c + '55'; ctx.fill();
            p.x += p.vx; p.y += p.vy;
            if (p.x < 0 || p.x > canvas.width)  p.vx *= -1;
            if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();

// ── Attach Simon button listeners ONCE — prevents stacked listeners on replay ──
document.querySelectorAll('.simon-btn').forEach(btn => {
    btn.addEventListener('click', () => onPlayerClick(btn.dataset.color));
});
</script>
</body>
</html>