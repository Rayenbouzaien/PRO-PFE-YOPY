<<<<<<< Updated upstream
<<<<<<< Updated upstream
=======
=======
>>>>>>> Stashed changes
<?php
// views/child/games/memory_game.php
// YOPY Memory Game — Sprint 1 | Category: Cognitive
// SRS: REQ-13, REQ-14, REQ-15, REQ-18 | BR-05, BR-06, BR-07, BR-08
session_start();
<<<<<<< Updated upstream
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    header('Location: ../../../views/auth/login.php'); exit;
}
$nickname  = htmlspecialchars($_SESSION['username']  ?? 'Explorer');
=======
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'child') {
    header('Location: ../../auth/login.php'); exit;
}
$nickname  = htmlspecialchars($_SESSION['nickname']  ?? 'Explorer');
>>>>>>> Stashed changes
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOPY — Memory Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* ── YOPY Design System — Child Interface (Rose palette) ── */
        :root {
            --rose:    #FFB0D0;
            --rose-d:  #e8789e;
            --yellow:  #FFD700;
            --sky:     #4AACFF;
            --mint:    #4ECDC4;
            --violet:  #9D3FFF;
            --bg:      #fff5f8;
            --card-back: linear-gradient(135deg, #FFB0D0 0%, #e8789e 100%);
            --radius:  14px;
            --shadow:  0 8px 24px rgba(232,120,158,.25);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ── Topbar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 24px;
            background: white;
            box-shadow: 0 2px 12px rgba(255,176,208,.3);
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-logo {
            font-family: 'Fredoka One', cursive;
            font-size: 28px;
            background: linear-gradient(135deg, var(--violet), #F000F5);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .topbar-buddy {
            display: flex; align-items: center; gap: 10px;
            font-size: 14px; color: #888;
        }
        .buddy-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--rose); display: flex; align-items: center;
            justify-content: center; font-size: 20px;
            animation: float 3s ease-in-out infinite;
        }
        .topbar-score {
            display: flex; align-items: center; gap: 8px;
            font-family: 'Fredoka One', cursive; font-size: 20px;
            color: var(--violet);
        }
        .topbar-score span { font-size: 14px; color: #888; font-family: 'Nunito', sans-serif; }

        /* ── Canvas particles ── */
        #particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

        /* ── Difficulty selector ── */
        #screen-difficulty {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; min-height: calc(100vh - 70px);
            position: relative; z-index: 1; gap: 24px;
            padding: 20px;
        }
        #screen-difficulty h1 {
            font-family: 'Fredoka One', cursive; font-size: 42px;
            color: var(--rose-d); text-align: center;
        }
        #screen-difficulty p {
            font-size: 16px; color: #888; text-align: center;
        }
        .difficulty-cards {
            display: flex; gap: 20px; flex-wrap: wrap; justify-content: center;
        }
        .diff-card {
            background: white; border-radius: 20px;
            padding: 32px 28px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer;
            border: 3px solid transparent;
            transition: all .25s; min-width: 160px;
        }
        .diff-card:hover { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon { font-size: 40px; margin-bottom: 10px; }
        .diff-card .diff-name {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            color: var(--rose-d); margin-bottom: 6px;
        }
        .diff-card .diff-info { font-size: 13px; color: #999; }
        .diff-card .diff-mult {
            margin-top: 10px; padding: 4px 12px;
            background: var(--rose); border-radius: 999px;
            font-size: 12px; color: white; font-weight: 700;
        }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 16px 52px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(255,176,208,.5);
            transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(255,176,208,.6); }

        /* ── Game screen ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 20px 16px; position: relative; z-index: 1;
        }

        /* ── HUD ── */
        .hud {
            display: flex; gap: 20px; margin-bottom: 20px;
            flex-wrap: wrap; justify-content: center;
        }
        .hud-pill {
            background: white; border-radius: 999px;
            padding: 8px 20px; box-shadow: 0 3px 12px rgba(255,176,208,.2);
            font-family: 'Fredoka One', cursive; font-size: 18px;
            color: var(--violet); display: flex; gap: 6px; align-items: center;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 13px; color: #aaa; }

        /* ── Game grid ── */
        #game-grid {
            display: grid; gap: 10px;
        }

        /* ── Card ── */
        .card {
            perspective: 700px;
            cursor: pointer;
        }
        .card-inner {
            position: relative; width: 100%; height: 100%;
            transform-style: preserve-3d;
            transition: transform .5s cubic-bezier(.175,.885,.32,1.275);
        }
        .card.flipped .card-inner  { transform: rotateY(180deg); }
        .card.matched .card-inner  { transform: rotateY(180deg); }
        .card.matched .card-front  { box-shadow: 0 0 0 3px var(--mint); }

        .card-back, .card-front {
            position: absolute; width: 100%; height: 100%;
            border-radius: var(--radius);
            backface-visibility: hidden;
            display: flex; align-items: center; justify-content: center;
        }
        .card-back {
            background: var(--card-back);
            font-family: 'Fredoka One', cursive;
            font-size: 2em; color: white;
            box-shadow: 0 4px 14px rgba(255,176,208,.4);
        }
        .card-front {
            background: white;
            transform: rotateY(180deg);
            box-shadow: 0 4px 14px rgba(0,0,0,.08);
        }
        .card-front img {
            width: 78%; height: 78%; object-fit: contain;
        }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,240,246,.92); backdrop-filter: blur(8px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 20px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 72px; animation: bounce .6s ease; }
        .result-title  {
            font-family: 'Fredoka One', cursive; font-size: 52px;
            color: var(--rose-d);
        }
        .result-score  {
            font-family: 'Fredoka One', cursive; font-size: 36px;
            color: var(--violet);
        }
        .result-detail { font-size: 16px; color: #999; }
        .result-btns   { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 14px 40px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(255,176,208,.5);
            transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-menu {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 14px 40px; cursor: pointer;
            transition: all .2s;
        }
        .btn-menu:hover { background: #fdf5ff; transform: translateY(-3px); }

        /* ── Submitting indicator ── */
        .submitting-badge {
            display: none; position: fixed; bottom: 20px; right: 20px;
            background: white; border-radius: 12px; padding: 10px 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1); font-size: 14px;
            color: #888; z-index: 300;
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
            .wufff-enter { animation: none; }
            .buddy-avatar { animation: none; }
        }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<!-- Topbar -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-score">
        <span>Score</span>
        <span id="hud-score-top">0</span>
    </div>
    <div class="topbar-buddy">
        <span><?= $nickname ?></span>
        <div class="buddy-avatar" id="buddy-avatar">😊</div>
    </div>
</div>

<!-- ── Difficulty selector ── -->
<div id="screen-difficulty">
    <h1>Memory Game</h1>
    <p>Trouve toutes les paires — choisis ta difficulté !</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Facile</div>
            <div class="diff-info">Grille 4 × 4<br>8 paires</div>
            <div class="diff-mult">×10 pts/paire</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Moyen</div>
            <div class="diff-info">Grille 4 × 6<br>12 paires</div>
            <div class="diff-mult">×15 pts/paire</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Difficile</div>
<<<<<<< Updated upstream
            <div class="diff-info">Grille 6 × 4<br>12 paires</div>
=======
            <div class="diff-info">Grille 6 × 6<br>18 paires</div>
>>>>>>> Stashed changes
            <div class="diff-mult">×20 pts/paire</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Jouer !</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div class="hud">
        <div class="hud-pill"><span>Paires</span><span id="hud-pairs">0</span></div>
        <div class="hud-pill"><span>Erreurs</span><span id="hud-errors">0</span></div>
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="hud-pill"><span>Temps</span><span id="hud-time">00:00</span></div>
    </div>
    <div id="game-grid"></div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Bravo !</div>
    <div class="result-score" id="result-score-display">Score : 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">Rejouer</button>
        <button class="btn-menu" onclick="goMenu()">Menu</button>
    </div>
</div>

<div class="submitting-badge" id="submitting-badge">⏳ Enregistrement du score…</div>

<!-- ── BehaviorCollector & GameEngine (shared) ── -->
<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── Constants from PHP session ──
const GAME_ID    = 'memory_game';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

<<<<<<< Updated upstream
// keep a mutable session id for this run
let activeSessionId = '<?= $sessionId ?>' || '';

=======
>>>>>>> Stashed changes
// ── Buddy emoji map ──
const BUDDY_EMOJIS = {
    joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰'
};
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

<<<<<<< Updated upstream
// ── Animal cards — 14 unique images (one per physical file) ──
const ALL_CARDS = [
    { name:'bee',        img:'bee.png'        },
    { name:'crocodile',  img:'crocodile.png'  },
    { name:'macaw',      img:'macaw.png'      },
    { name:'gorilla',    img:'gorilla.png'    },
    { name:'tiger',      img:'tiger.png'      },
    { name:'monkey',     img:'monkey.png'     },
    { name:'chameleon',  img:'chameleon.png'  },
    { name:'piranha',    img:'piranha.png'    },
    { name:'anaconda',   img:'anaconda.png'   },
    { name:'sloth',      img:'sloth.png'      },
    { name:'cockatoo',   img:'cockatoo.png'   },
    { name:'toucan',     img:'toucan.png'     },
];

// ── Difficulty config (REQ-15) — max 12 pairs = all 12 unique animal images ──
const DIFF_CONFIG = {
    easy:   { cols: 4, rows: 4, pairs: 8,  mult: 10, label: 'Facile'    },
    medium: { cols: 4, rows: 6, pairs: 12, mult: 15, label: 'Moyen'     },
    hard:   { cols: 6, rows: 4, pairs: 12, mult: 20, label: 'Difficile' },
=======
// ── Animal cards (kept from original, paths relative to public/img/games/) ──
const ALL_CARDS = [
    { name:'bee',        img:'bee.png'       },
    { name:'crocodile',  img:'crocodile.png' },
    { name:'macaw',      img:'macaw.png'     },
    { name:'gorilla',    img:'gorilla.png'   },
    { name:'tiger',      img:'tiger.png'     },
    { name:'monkey',     img:'monkey.png'    },
    { name:'chameleon',  img:'chameleon.png' },
    { name:'piranha',    img:'piranha.png'   },
    { name:'anaconda',   img:'anaconda.png'  },
    { name:'sloth',      img:'sloth.png'     },
    { name:'cockatoo',   img:'cockatoo.png'  },
    { name:'toucan',     img:'toucan.png'    },
    { name:'parrot',     img:'macaw.png'     },
    { name:'snake',      img:'anaconda.png'  },
    { name:'bear',       img:'gorilla.png'   },
    { name:'bird',       img:'toucan.png'    },
    { name:'lizard',     img:'chameleon.png' },
    { name:'cat',        img:'tiger.png'     },
];

// ── Difficulty config (REQ-15) ──
const DIFF_CONFIG = {
    easy:   { cols: 4, rows: 4, pairs: 8,  mult: 10, label: 'Facile'   },
    medium: { cols: 4, rows: 6, pairs: 12, mult: 15, label: 'Moyen'    },
    hard:   { cols: 6, rows: 6, pairs: 18, mult: 20, label: 'Difficile' },
>>>>>>> Stashed changes
};

// ── Game state machine (REQ-14, BR-07) ──
const STATE = { INIT:'INITIALISÉ', STARTED:'DÉMARRÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Game variables ──
let difficulty  = 'easy';
let pairs       = 0, errors = 0, score = 0;
let firstCard   = null, lockBoard = false;
let timerInterval = null, elapsed = 0;
let startTimestamp = null;

// ── BehaviorCollector instance ──
let collector = null;

<<<<<<< Updated upstream
// Add this helper near your globals
function createCollector(gameId) {
    if (typeof BehaviorCollector !== 'undefined') {
        return new BehaviorCollector(gameId);
    }

    console.warn('[Memory] BehaviorCollector not loaded, using noop collector');
    return {
        record: () => {},
        flush: async () => {},
        recordReactionTime: () => {},
        recordClick: () => {},
        recordError: () => {},
        recordAttempt: () => {},
        recordDecisionSpeed: () => {},
        recordPattern: () => {}
    };
}

=======
>>>>>>> Stashed changes
// ─────────────────────────────────────────────
// Difficulty selection
// ─────────────────────────────────────────────
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ─────────────────────────────────────────────
// Start Game (REQ-14: INIT → STARTED)
// ─────────────────────────────────────────────
async function startGame() {
    if (gameState !== STATE.INIT) return;

<<<<<<< Updated upstream
    try {
        const url = '../../../games/memory_game/memory_game_backend.php?action=start&debug=1';
        const res = await fetch(url, {
=======
    // Request a session_id from backend
    let serverSessionId = SESSION_ID;
    try {
        const res = await fetch(`../../../games/memory_game/memory_game_backend.php?action=start`, {
>>>>>>> Stashed changes
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
<<<<<<< Updated upstream

        const raw = await res.text();
        console.log('[start] status:', res.status);
        console.log('[start] raw:', raw);

        let data = {};
        try { data = JSON.parse(raw); } catch (_) {}

        if (!res.ok || data.status !== 'success') {
            alert(`Start failed: ${data.message || raw || 'unknown error'}`);
            return;
        }

        activeSessionId = String(data?.data?.session_id ?? data?.session_id ?? '');
        if (!activeSessionId) {
            alert('Start failed: missing session_id');
            return;
        }
    } catch (e) {
        console.error('[start] network error:', e);
        alert('Erreur réseau au démarrage.');
        return;
    }

    gameState = STATE.STARTED;
    collector = createCollector(GAME_ID);

=======
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.session_id;
    } catch (e) { /* offline dev — continue anyway */ }

    gameState = STATE.STARTED;

    // Init BehaviorCollector (REQ-01 — signals in session only)
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    // Switch screen with wufff
>>>>>>> Stashed changes
    const diff = document.getElementById('screen-difficulty');
    const game = document.getElementById('screen-game');
    diff.style.display = 'none';
    game.style.display = 'flex';
    game.classList.add('wufff-enter');

    buildGrid();

    // STARTED → EN_COURS on first card interaction (handled in flipCard)
    gameState = STATE.STARTED;
}

// ─────────────────────────────────────────────
// Build grid
// ─────────────────────────────────────────────
function buildGrid() {
    const cfg   = DIFF_CONFIG[difficulty];
    const pool  = shuffle([...ALL_CARDS]).slice(0, cfg.pairs);
    const deck  = shuffle([...pool, ...pool]);

    const grid = document.getElementById('game-grid');
    grid.innerHTML = '';

    // Card size responsive to grid size
    const cardSz = cfg.cols === 6 ? 90 : 110;
    grid.style.gridTemplateColumns = `repeat(${cfg.cols}, ${cardSz}px)`;

    deck.forEach((item, idx) => {
        const card = document.createElement('div');
        card.className = 'card';
        card.dataset.name = item.name;
        card.style.width  = cardSz + 'px';
        card.style.height = cardSz + 'px';
        card.innerHTML = `
            <div class="card-inner">
                <div class="card-back">?</div>
                <div class="card-front">
<<<<<<< Updated upstream
                    <img src="../../../public/images/GAMES/memory/${item.img}"
=======
                    <img src="../../../public/img/games/memory/${item.img}"
>>>>>>> Stashed changes
                         alt="${item.name}"
                         onerror="this.parentElement.innerHTML='<span style=font-size:2em>${item.name[0].toUpperCase()}</span>'">
                </div>
            </div>`;
        card.addEventListener('click', () => flipCard(card));
        grid.appendChild(card);
    });

    // Reset counters
    pairs = 0; errors = 0; score = 0;
    elapsed = 0; startTimestamp = null;
    updateHUD();
    startTimer();
}

// ─────────────────────────────────────────────
// Timer
// ─────────────────────────────────────────────
function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        elapsed++;
        const m = String(Math.floor(elapsed / 60)).padStart(2, '0');
        const s = String(elapsed % 60).padStart(2, '0');
        document.getElementById('hud-time').textContent = `${m}:${s}`;
    }, 1000);
}

// ─────────────────────────────────────────────
// Flip card logic
// ─────────────────────────────────────────────
function flipCard(card) {
    if (lockBoard || card.classList.contains('flipped') || card.classList.contains('matched')) return;

    // First interaction: STARTED → EN_COURS (BR-07 enforced)
    if (gameState === STATE.STARTED) {
        gameState = STATE.PLAYING;
        startTimestamp = Date.now();
    }
    if (gameState !== STATE.PLAYING) return;

<<<<<<< Updated upstream
    // Record action latency signal (reaction time)
    if (collector && startTimestamp) {
        const reactionTime = Date.now() - startTimestamp;
        collector.recordReactionTime?.(reactionTime);
=======
    // Record action latency signal
    if (collector && startTimestamp) {
        collector.record('action_times', Date.now() - startTimestamp);
>>>>>>> Stashed changes
    }
    startTimestamp = Date.now();

    card.classList.add('flipped');

    if (!firstCard) {
        firstCard = card;
        return;
    }

<<<<<<< Updated upstream
    lockBoard = true;

    // record every pair attempt (2nd card)
    collector?.recordAttempt?.();

=======
    // Second card — check match
    lockBoard = true;

>>>>>>> Stashed changes
    if (firstCard.dataset.name === card.dataset.name) {
        // Match!
        firstCard.classList.add('matched');
        card.classList.add('matched');
        pairs++;
<<<<<<< Updated upstream
        if (collector) {
            collector?.record?.({
                type: 'match',
                value: 1,
                timestamp: Date.now()
            });
        }
=======
        if (collector) collector.record('matches', 1);
>>>>>>> Stashed changes
        updateScore();
        firstCard = null;
        lockBoard  = false;

        // Check win
        const cfg = DIFF_CONFIG[difficulty];
        if (pairs === cfg.pairs) endGame(true);
    } else {
        // No match
        errors++;
<<<<<<< Updated upstream
        collector?.recordError?.();
=======
        if (collector) {
            collector.record('errors', 1);
            collector.record('attempts', 1);
        }
        updateScore();

>>>>>>> Stashed changes
        const [a, b] = [firstCard, card];
        firstCard = null;
        setTimeout(() => {
            a.classList.remove('flipped');
            b.classList.remove('flipped');
            lockBoard = false;
        }, 900);
    }
}

// ─────────────────────────────────────────────
// Score formula (REQ-15): pairs × mult − errors × 5, floor 0
// ─────────────────────────────────────────────
function calcScore() {
    const mult = DIFF_CONFIG[difficulty].mult;
    return Math.max(0, pairs * mult - errors * 5);
}

function updateScore() {
    score = calcScore();
    document.getElementById('hud-pairs').textContent  = pairs;
    document.getElementById('hud-errors').textContent = errors;
    document.getElementById('hud-score').textContent  = score;
    document.getElementById('hud-score-top').textContent = score;
}

function updateHUD() {
    document.getElementById('hud-pairs').textContent  = 0;
    document.getElementById('hud-errors').textContent = 0;
    document.getElementById('hud-score').textContent  = 0;
    document.getElementById('hud-score-top').textContent = 0;
    document.getElementById('hud-time').textContent   = '00:00';
}

// ─────────────────────────────────────────────
// End game (REQ-14: EN_COURS → TERMINÉ → RÉSULTAT_STOCKÉ)
// ─────────────────────────────────────────────
async function endGame(won) {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    clearInterval(timerInterval);

    // Flush behavior signals (REQ-01)
    if (collector) await collector.flush();

    score = calcScore();
    const cfg = DIFF_CONFIG[difficulty];

    // Show result overlay
    const overlay = document.getElementById('result-overlay');
    document.getElementById('result-emoji').textContent        = won ? '🎉' : '⏰';
    document.getElementById('result-title').textContent        = won ? 'Bravo !' : 'Temps écoulé !';
    document.getElementById('result-score-display').textContent = `Score : ${score}`;
    document.getElementById('result-detail').textContent =
        `${pairs} paire${pairs>1?'s':''} trouvée${pairs>1?'s':''} · ${errors} erreur${errors>1?'s':''} · ${formatTime(elapsed)}`;

    overlay.classList.add('show');

    // Submit score to server (REQ-18, BR-05, BR-06)
    await submitScore(score, elapsed);
    gameState = STATE.SAVED;
}

// ─────────────────────────────────────────────
// Submit score (REQ-18) — server validates range & uniqueness
// ─────────────────────────────────────────────
async function submitScore(points, completionTime) {
<<<<<<< Updated upstream
    if (!activeSessionId) {
        console.error('[score] blocked: empty activeSessionId');
        return;
    }

    const payload = {
        session_id: activeSessionId,
        points: Number(points),
        completion_time: Number(completionTime),
        difficulty
    };
    console.log('[score] payload:', payload);

    const res = await fetch('../../../games/memory_game/memory_game_backend.php?action=score', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });

    const data = await res.json();
    console.log('[score] response:', data);

    if (res.status === 409) console.warn('Score already submitted (BR-05)');
    if (res.status === 422) console.warn('Score rejected — invalid (BR-06)');
=======
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        const res = await fetch('../../../games/memory_game/memory_game_backend.php?action=score', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                session_id:      SESSION_ID,
                points:          points,
                completion_time: completionTime,
                difficulty:      difficulty
            })
        });
        if (res.status === 409) console.warn('Score already submitted (BR-05)');
        if (res.status === 422) console.warn('Score rejected — invalid (BR-06)');
    } catch (e) {
        console.warn('Score submission failed (offline?):', e);
    } finally {
        badge.classList.remove('show');
    }
>>>>>>> Stashed changes
}

// ─────────────────────────────────────────────
// Navigation
// ─────────────────────────────────────────────
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    clearInterval(timerInterval);
}

function goMenu() {
    window.location.href = '../game-menu/menu.php';
}

// ─────────────────────────────────────────────
// Utilities
// ─────────────────────────────────────────────
function shuffle(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}

function formatTime(s) {
    const m = Math.floor(s / 60), sec = s % 60;
    return `${String(m).padStart(2,'0')}:${String(sec).padStart(2,'0')}`;
}

// ─────────────────────────────────────────────
// Particle canvas (UX-07)
// ─────────────────────────────────────────────
(function particles() {
    const canvas = document.getElementById('particles');
    const ctx    = canvas.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];

    function resize() {
        canvas.width  = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    for (let i = 0; i < 50; i++) {
        pts.push({
            x: Math.random() * window.innerWidth,
            y: Math.random() * window.innerHeight,
            r: Math.random() * 3 + 1,
            vx: (Math.random() - .5) * .4,
            vy: (Math.random() - .5) * .4,
            c: COLORS[Math.floor(Math.random() * COLORS.length)],
        });
    }

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        pts.forEach(p => {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
            ctx.fillStyle = p.c + '55';
            ctx.fill();
            p.x += p.vx; p.y += p.vy;
            if (p.x < 0 || p.x > canvas.width)  p.vx *= -1;
            if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
        });
        requestAnimationFrame(draw);
    }

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>
<<<<<<< Updated upstream
>>>>>>> Stashed changes
=======
>>>>>>> Stashed changes
