<?php
// views/child/games/word_scramble.php
// YOPY Word Scramble | Category: Language / Cognitive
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
    <title>YOPY — Word Scramble</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Oxanium:wght@600;800&display=swap" rel="stylesheet">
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
            --success: #10b981;
            --danger:  #ef4444;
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
        .hud-pill span  { font-family: 'Nunito', sans-serif; font-size: 11px; color: #aaa; }
        .hud-pill.timer { color: #f59e0b; }
        .hud-pill.timer.urgent { color: var(--danger); animation: tick .5s ease infinite alternate; }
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
        #screen-difficulty p  { font-size: 15px; color: #888; text-align: center; max-width: 420px; }
        .difficulty-cards { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: white; border-radius: 20px; padding: 28px 24px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer; border: 3px solid transparent;
            transition: all .25s; min-width: 155px;
        }
        .diff-card:hover  { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon  { font-size: 38px; margin-bottom: 8px; }
        .diff-card .diff-name  { font-family: 'Fredoka One', cursive; font-size: 21px; color: var(--rose-d); margin-bottom: 5px; }
        .diff-card .diff-info  { font-size: 12px; color: #999; line-height: 1.6; }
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

        /* ── Round badge ── */
        #round-badge { font-family: 'Fredoka One', cursive; font-size: 14px; color: #bbb; }

        /* ── Scrambled letters display ── */
        #scramble-area {
            display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;
        }
        .scramble-tile {
            width: 56px; height: 64px;
            background: white; border-radius: 14px;
            box-shadow: 0 4px 14px rgba(157,63,255,.18), 0 0 0 2px rgba(157,63,255,.12);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Oxanium', sans-serif; font-size: 28px; font-weight: 800;
            color: var(--violet);
            cursor: pointer; user-select: none;
            transition: transform .15s, box-shadow .15s, background .15s;
            animation: tileIn .4s cubic-bezier(.34,1.56,.64,1) both;
        }
        .scramble-tile:hover  { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(157,63,255,.28); }
        .scramble-tile:active { transform: scale(.94); }
        .scramble-tile.used   { background: #f0e8ff; color: #c9b4f5; cursor: default; box-shadow: none; }
        @keyframes tileIn { from{opacity:0;transform:translateY(20px) scale(.8)} to{opacity:1;transform:translateY(0) scale(1)} }

        /* ── Answer boxes ── */
        #answer-area {
            display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;
        }
        .answer-box {
            width: 56px; height: 64px;
            background: white; border-radius: 14px;
            border: 2.5px dashed rgba(157,63,255,.3);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Oxanium', sans-serif; font-size: 28px; font-weight: 800;
            color: #333;
            cursor: pointer; user-select: none;
            transition: border-color .2s, background .2s, transform .15s;
        }
        .answer-box:empty { cursor: default; }
        .answer-box:not(:empty):hover { border-color: var(--rose); background: #fff5f8; transform: translateY(-2px); }
        .answer-box.correct { background: rgba(16,185,129,.12); border-color: var(--success); color: #065f46; animation: popIn .4s ease; }
        .answer-box.wrong   { background: rgba(239,68,68,.1);  border-color: var(--danger);  color: var(--danger);  animation: shake .4s ease; }
        @keyframes popIn { 0%{transform:scale(1)} 50%{transform:scale(1.15)} 100%{transform:scale(1)} }
        @keyframes shake { 0%,100%{transform:translateX(0)} 20%{transform:translateX(-6px)} 60%{transform:translateX(6px)} }

        /* ── Feedback message ── */
        #feedback-msg {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            min-height: 30px; text-align: center; transition: opacity .2s;
        }
        #feedback-msg.correct { color: var(--success); }
        #feedback-msg.wrong   { color: var(--danger); }

        /* ── Hint word (shown after wrong) ── */
        #hint-reveal {
            font-family: 'Oxanium', sans-serif; font-size: 18px; font-weight: 800;
            letter-spacing: 3px; color: #aaa; min-height: 24px; text-align: center;
        }

        /* ── Controls ── */
        .game-controls { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; }
        .ctrl-btn {
            font-family: 'Fredoka One', cursive; font-size: 17px; border: none;
            border-radius: 999px; padding: 10px 28px; cursor: pointer; transition: all .2s;
        }
        .ctrl-btn.primary   { background: linear-gradient(135deg, var(--rose), var(--rose-d)); color: white; box-shadow: 0 4px 14px rgba(255,176,208,.4); }
        .ctrl-btn.primary:hover   { transform: translateY(-2px); }
        .ctrl-btn.secondary { background: white; color: var(--violet); border: 2px solid var(--violet); }
        .ctrl-btn.secondary:hover { background: #fdf5ff; }
        .ctrl-btn.warning   { background: white; color: #f59e0b; border: 2px solid #f59e0b; }
        .ctrl-btn.warning:hover   { background: #fffbeb; }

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

        @media (max-width: 400px) {
            .scramble-tile, .answer-box { width: 46px; height: 54px; font-size: 22px; }
        }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="hud-pill timer" id="timer-pill"><span>⏱</span><span id="hud-timer">60</span></div>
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
    <h1>Word Scramble</h1>
    <p>Unscramble the letters to form the correct word before time runs out! 🔤</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">3-letter words<br>60 seconds</div>
            <div class="diff-badge">×10 pts/word</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">4-letter words<br>75 seconds</div>
            <div class="diff-badge">×15 pts/word</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">5-letter words<br>90 seconds</div>
            <div class="diff-badge">×20 pts/word</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div id="round-badge">Word <span id="word-num">1</span></div>

    <div id="scramble-area"></div>
    <div id="answer-area"></div>

    <div id="feedback-msg"></div>
    <div id="hint-reveal"></div>

    <div class="game-controls">
        <button class="ctrl-btn warning"   onclick="useHint()">💡 Hint</button>
        <button class="ctrl-btn secondary" onclick="skipWord()">Skip →</button>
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

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── PHP values ──
const GAME_ID    = 'word_scramble';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── Word banks ──
const WORDS = {
    easy: ["cat","dog","sun","hat","map","cup","bag","pen","red","hot","big","fun","run","hop","fly","cry","eat","sit","tap","leg","arm","eye","ear","lip","toe","rib","fox","owl","ant","bee","mud","wet","dry","raw","sad","mad","old","new","few","low","ice","air","sea","sky","day","nap","dip","zip","rub","jog"],
    medium: ["cake","bird","fish","frog","lamp","book","door","tree","leaf","star","moon","wind","rain","snow","fire","rock","sand","wave","boat","ship","jump","swim","walk","sing","play","draw","read","grow","skip","spin","blue","pink","gold","dark","tall","warm","cool","soft","hard","fast","glad","kind","calm","neat","tidy","busy","lazy","wise","lion","bear","wolf","duck","swan","worm","crab","toad","deer","goat","drum","bell","horn","harp","tune","song","note","beat","poem","tale","milk","corn","bean","rice","plum","pear","lime","mint","salt","herb"],
    hard:  ["smile","laugh","dance","climb","dream","build","think","write","speak","share","brave","quick","happy","sunny","rainy","windy","snowy","foggy","tiger","zebra","horse","shark","eagle","robin","finch","crane","snail","gecko","apple","grape","lemon","mango","melon","peach","guava","olive","onion","brush","chair","table","bench","shelf","clock","phone","light","plant","stone","ocean","river","beach","cliff","plain","field","grove","swamp","marsh","trail","green","brown","white","black","cream","coral","amber","lilac","kneel","twist","swing","float","drift","glide","march","stomp","proud","sweet","crisp","vivid","shiny","fuzzy","bumpy","steep","quiet","grand"]
};

// ── State machine ──
const STATE = { INIT:'INITIALISÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:   { timeLimit: 60, mult: 10, label: 'Easy'   },
    medium: { timeLimit: 75, mult: 15, label: 'Medium' },
    hard:   { timeLimit: 90, mult: 20, label: 'Hard'   },
};

// ── Game state ──
let difficulty      = 'easy';
let wordPool        = [];
let usedIndices     = new Set();
let currentWord     = '';
let scrambledWord   = '';
let answerLetters   = [];   // letters placed in answer boxes
let tileMapping     = [];   // tracks which scramble tile maps to which answer position
let wordsSolved     = 0;
let wordsSkipped    = 0;
let hintsUsed       = 0;
let score           = 0;
let timeLeft        = 60;
let timerInterval   = null;
let serverSessionId = SESSION_ID;
let collector       = null;
let hintRevealed    = false;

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
        const res = await fetch(`../../../games/word_scramble/word_scramble_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    gameState = STATE.PLAYING;
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : { record:()=>{}, flush: async()=>{} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    const cfg = DIFF_CONFIG[difficulty];
    timeLeft = cfg.timeLimit;
    wordPool = shuffle([...WORDS[difficulty]]);
    usedIndices.clear();
    wordsSolved = wordsSkipped = hintsUsed = score = 0;
    updateHUD();
    startTimer();
    nextWord();
}

// ── Timer ──
function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        timeLeft--;
        document.getElementById('hud-timer').textContent = timeLeft;
        const pill = document.getElementById('timer-pill');
        if (timeLeft <= 10) pill.classList.add('urgent');
        else pill.classList.remove('urgent');
        if (timeLeft <= 0) endGame();
    }, 1000);
}

// ── Pick next word ──
function nextWord() {
    hintRevealed = false;
    document.getElementById('hint-reveal').textContent = '';
    setFeedback('', '');

    // Pick a word not yet used
    const pool = WORDS[difficulty];
    const available = pool.filter((_, i) => !usedIndices.has(i));
    if (available.length === 0) { endGame(); return; }

    const idx = pool.indexOf(available[Math.floor(Math.random() * available.length)]);
    usedIndices.add(idx);
    currentWord = pool[idx].toUpperCase();

    // Scramble ensuring result != original
    scrambledWord = scramble(currentWord);

    answerLetters = Array(currentWord.length).fill(null);
    tileMapping   = Array(currentWord.length).fill(-1);

    document.getElementById('word-num').textContent = wordsSolved + wordsSkipped + 1;
    buildTiles();
    buildAnswerBoxes();
}

// ── Scramble ──
function scramble(word) {
    const arr = word.split('');
    let result;
    let attempts = 0;
    do {
        result = shuffle([...arr]).join('');
        attempts++;
    } while (result === word && attempts < 50);
    return result;
}

// ── Build scramble tiles ──
function buildTiles() {
    const area = document.getElementById('scramble-area');
    area.innerHTML = '';
    scrambledWord.split('').forEach((letter, idx) => {
        const tile = document.createElement('div');
        tile.className = 'scramble-tile';
        tile.textContent = letter;
        tile.dataset.idx = idx;
        tile.style.animationDelay = (idx * 0.06) + 's';
        tile.addEventListener('click', () => pickTile(tile, idx));
        area.appendChild(tile);
    });
}

// ── Build answer boxes ──
function buildAnswerBoxes() {
    const area = document.getElementById('answer-area');
    area.innerHTML = '';
    for (let i = 0; i < currentWord.length; i++) {
        const box = document.createElement('div');
        box.className = 'answer-box';
        box.dataset.pos = i;
        box.addEventListener('click', () => removeFromAnswer(i));
        area.appendChild(box);
    }
}

// ── Click a scramble tile → place in answer ──
function pickTile(tile, tileIdx) {
    if (tile.classList.contains('used')) return;
    if (gameState !== STATE.PLAYING) return;

    // Find first empty answer position
    const pos = answerLetters.indexOf(null);
    if (pos === -1) return;

    tile.classList.add('used');
    answerLetters[pos] = scrambledWord[tileIdx];
    tileMapping[pos]   = tileIdx;

    const box = document.querySelector(`.answer-box[data-pos="${pos}"]`);
    box.textContent = scrambledWord[tileIdx];

    // Auto-check when all positions filled
    if (!answerLetters.includes(null)) {
        setTimeout(checkAnswer, 150);
    }
}

// ── Click answer box → return tile ──
function removeFromAnswer(pos) {
    if (answerLetters[pos] === null) return;
    if (gameState !== STATE.PLAYING) return;

    const tileIdx = tileMapping[pos];
    // Un-use the tile
    const tile = document.querySelector(`.scramble-tile[data-idx="${tileIdx}"]`);
    if (tile) tile.classList.remove('used');

    answerLetters[pos] = null;
    tileMapping[pos]   = -1;

    const box = document.querySelector(`.answer-box[data-pos="${pos}"]`);
    box.textContent = '';
    box.classList.remove('correct', 'wrong');
}

// ── Check answer ──
function checkAnswer() {
    const attempt = answerLetters.join('');
    const boxes   = document.querySelectorAll('.answer-box');

    if (attempt === currentWord) {
        // ✅ Correct
        const cfg   = DIFF_CONFIG[difficulty];
        const bonus = hintRevealed ? 0 : cfg.mult;     // no points if hint was used
        score += bonus;
        wordsSolved++;
        updateHUD();
        if (collector) collector.record('matches', 1);

        boxes.forEach(b => b.classList.add('correct'));
        setFeedback(hintRevealed ? '✅ Correct!' : `✅ +${bonus} pts!`, 'correct');

        setTimeout(() => nextWord(), 900);
    } else {
        // ❌ Wrong — shake and reset
        boxes.forEach(b => { b.classList.remove('correct'); b.classList.add('wrong'); });
        setFeedback('❌ Try again!', 'wrong');
        if (collector) collector.record('errors', 1);

        setTimeout(() => {
            boxes.forEach(b => b.classList.remove('wrong'));
            // Reset all answer boxes but keep tiles unlocked for retry
            answerLetters = Array(currentWord.length).fill(null);
            tileMapping   = Array(currentWord.length).fill(-1);
            boxes.forEach(b => { b.textContent = ''; });
            document.querySelectorAll('.scramble-tile').forEach(t => t.classList.remove('used'));
            setFeedback('', '');
        }, 700);
    }
}

// ── Hint: reveal one letter in the correct position ──
function useHint() {
    if (gameState !== STATE.PLAYING) return;
    hintRevealed = true;
    hintsUsed++;
    if (collector) collector.record('hints', 1);

    // Show the full word dimly
    document.getElementById('hint-reveal').textContent = currentWord;
    setFeedback('💡 Hint revealed — no points this round', 'wrong');
}

// ── Skip word ──
function skipWord() {
    if (gameState !== STATE.PLAYING) return;
    wordsSkipped++;
    if (collector) collector.record('errors', 1);
    setFeedback(`Word was: ${currentWord}`, 'wrong');
    setTimeout(() => nextWord(), 1200);
}

// ── Feedback message ──
function setFeedback(msg, cls) {
    const el = document.getElementById('feedback-msg');
    el.textContent = msg;
    el.className   = 'correct wrong'.split(' ').includes(cls) ? cls : '';
    el.style.opacity = msg ? '1' : '0';
}

// ── HUD ──
function updateHUD() {
    document.getElementById('hud-score').textContent = score;
}

// ── End game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    clearInterval(timerInterval);
    if (collector) await collector.flush();

    const cfg = DIFF_CONFIG[difficulty];
    let emoji, title;
    if      (wordsSolved >= 10) { emoji = '🏆'; title = 'Word Wizard!'; }
    else if (wordsSolved >= 6)  { emoji = '🎉'; title = 'Great job!'; }
    else if (wordsSolved >= 3)  { emoji = '👍'; title = 'Good effort!'; }
    else                        { emoji = '😅'; title = 'Keep practising!'; }

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-title').textContent        = title;
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `${wordsSolved} solved · ${wordsSkipped} skipped · ${hintsUsed} hint${hintsUsed!==1?'s':''} · ${cfg.label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, cfg.timeLimit);
    gameState = STATE.SAVED;
}

// ── Submit ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/word_scramble/word_scramble_backend.php?action=score`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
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
    document.getElementById('timer-pill').classList.remove('urgent');
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Fisher-Yates shuffle ──
function shuffle(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}

// ── Keyboard support ──
document.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    if (e.key === 'Backspace') {
        // Remove last placed letter
        for (let i = currentWord.length - 1; i >= 0; i--) {
            if (answerLetters[i] !== null) { removeFromAnswer(i); break; }
        }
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