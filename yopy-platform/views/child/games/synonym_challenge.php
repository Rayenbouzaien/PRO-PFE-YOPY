<?php
// views/child/games/synonym_quest.php
// YOPY Synonym Quest | Category: Language / Word
// SRS: REQ-13, REQ-14, REQ-15, REQ-18 | BR-05, BR-06, BR-07, BR-08
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    header('Location: ../../../views/auth/login.php');
    exit;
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
    <title>YOPY — Synonym Quest</title>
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

        /* Topbar (identical to all other games) */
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

        /* Difficulty screen */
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

        /* Game screen */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 16px 16px 32px; position: relative; z-index: 1; gap: 14px;
        }
        .game-box {
            background: white; padding: 35px 25px; border-radius: 30px;
            box-shadow: var(--shadow); border: 6px solid #FF6B9D;
            max-width: 420px; width: 92%; text-align: center;
        }
        .header { font-family: 'Fredoka One'; font-size: 28px; color: var(--violet); margin-bottom: 8px; }
        .target-word {
            font-size: 56px; font-family: 'Fredoka One'; color: #FF6B9D;
            text-shadow: 3px 3px 0 var(--violet); margin: 15px 0;
            transition: transform .4s cubic-bezier(0.68,-0.55,0.27,1.55);
        }
        input {
            padding: 14px; font-size: 21px; width: 260px; margin: 12px 0;
            border: 4px solid var(--sky); border-radius: 18px; text-align: center;
            outline: none; font-family: 'Nunito';
        }
        input:focus { border-color: #FF6B9D; box-shadow: 0 0 0 6px rgba(255,107,157,.2); }
        #msg { height: 32px; margin: 12px 0; font-size: 24px; font-weight: 700; }
        button {
            padding: 12px 22px; border: none; border-radius: 999px;
            background: linear-gradient(var(--sky), #3a8fe0); color: white;
            font-size: 17px; font-weight: 700; cursor: pointer; margin: 6px;
        }
        #hint-box {
            margin-top: 15px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;
        }
        .hint-option {
            padding: 12px 20px; background: #fff3e6; border: 3px solid var(--violet);
            border-radius: 18px; font-size: 17px; font-weight: 700; cursor: pointer;
        }
        .hint-option:hover { transform: scale(1.08); background: #ffe0b3; }

        /* Result overlay (identical to other games) */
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
        .result-word   { font-family: 'Fredoka One', cursive; font-size: 22px; color: var(--violet); }
        .result-score  { font-family: 'Fredoka One', cursive; font-size: 30px; color: var(--violet); }
        .result-detail { font-size: 14px; color: #999; }
        .result-btns   { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 8px; }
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
    </style>
</head>
<body>
<canvas id="particles"></canvas>

<!-- Topbar -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill timer" id="timer-pill"><span>⏱</span><span id="hud-timer">60</span>s</div>
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="hud-pill"><span>Level</span><span id="hud-level">Easy</span></div>
    </div>
    <div class="topbar-right">
        <div class="topbar-buddy">
            <span><?= $nickname ?></span>
            <div class="buddy-avatar" id="buddy-avatar">😊</div>
        </div>
        <a href="../game-menu/menu.php" class="btn-back">← Menu</a>
    </div>
</div>

<!-- Difficulty selector -->
<div id="screen-difficulty">
    <h1>Synonym Quest</h1>
    <p>Find as many synonyms as you can before time runs out!</p>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Simple words<br>8 synonyms each</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Trickier words</div>
            <div class="diff-badge">×20 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Advanced words</div>
            <div class="diff-badge">×40 pts</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- Game screen -->
<div id="screen-game">
    <div class="game-box">
        <div class="header">SYNONYM QUEST</div>
        <p style="font-size:19px;color:#666;margin:8px 0;">TYPE A SYNONYM FOR</p>
        <div id="word" class="target-word">...</div>
        <input id="input" autocomplete="off" placeholder="your synonym...">
        <p id="msg"></p>
        <div style="display:flex;gap:12px;justify-content:center;margin:10px 0;">
            <button onclick="G.showHint()">💡 Hint (-2s)</button>
            <button onclick="G.skipWord()">⏭ Skip (-3s)</button>
        </div>
        <div id="hint-box"></div>
    </div>
</div>

<!-- Result overlay -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Great job!</div>
    <div class="result-word" id="result-word">Final score</div>
    <div class="result-score" id="result-score-display">0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="restartGame()">Play Again 🌟</button>
        <button class="btn-play-again" onclick="resetToMenu()" style="background:linear-gradient(var(--mint),#0d9488)">Change Level</button>
        <button class="btn-menu-out" onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// PHP values
const GAME_ID    = 'synonym_quest';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';
const BUDDY_EMOJIS = {joy:'😊',sadness:'😢',anger:'😠',disgust:'🤢',fear:'😨',anxiety:'😰'};
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

let difficulty = 'easy';
let serverSessionId = SESSION_ID;
let collector = null;
let gameOverShown = false;

// Difficulty selection
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// Start game
async function startGame() {
    try {
        const res = await fetch(`../../../games/synonym_quest/synonym_quest_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const d = await res.json();
        if (d.status === 'success') serverSessionId = d.data.session_id;
    } catch(e) {}

    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : { record: ()=>{}, flush: async()=>{} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    G.difficulty = difficulty;
    G.init();
}

// FULL Game class with working hint & skip
class Game {
    constructor(){
        this.database = {
            easy: {
                happy:['joyful','glad','cheerful'],
                brave:['bold','fearless'],
                fast:['quick','rapid','speedy'],
                strong:['powerful','tough'],
                smart:['clever','bright'],
                cold:['chilly','cool'],
                bright:['shiny','light'],
                small:['tiny','little'],
                angry:['mad','upset'],
                quiet:['silent','calm'],
                big:['large','huge'],
                sad:['unhappy','gloomy'],
                hot:['warm','burning'],
                loud:['noisy','rowdy'],
                good:['nice','great']
            },
            medium: {
                happy:['delighted','content'],
                brave:['courageous','valiant'],
                fast:['swift','speedy'],
                strong:['robust','solid'],
                smart:['intelligent','wise'],
                cold:['freezing','icy'],
                bright:['brilliant','vivid'],
                small:['compact','miniature'],
                angry:['furious','annoyed'],
                quiet:['peaceful','still'],
                big:['enormous','massive'],
                sad:['melancholy','sorrowful'],
                hot:['scorching','sweltering'],
                loud:['deafening','thunderous'],
                good:['excellent','superb']
            },
            hard: {
                happy:['elated','ecstatic'],
                brave:['heroic','dauntless'],
                fast:['fleet','hasty'],
                strong:['sturdy','resilient'],
                smart:['perceptive','insightful'],
                cold:['frigid','glacial'],
                bright:['radiant','luminous'],
                small:['diminutive','petite'],
                angry:['irate','enraged'],
                quiet:['tranquil','serene'],
                big:['colossal','gigantic'],
                sad:['despondent','heartbroken'],
                hot:['blazing','torrid'],
                loud:['booming','ear-splitting'],
                good:['outstanding','phenomenal']
            }
        };

        this.synonymsMap = new Map();
        this.remainingKeys = [];
        this.score = 0;
        this.time = 60;
        this.streak = 0;
        this.multiplier = 1;
        this.difficulty = 'easy';
        this.current = '';
        this.highScore = parseInt(localStorage.getItem('yopySynonymHighScore') || '0');
    }

    normalize(w){ return w.toLowerCase().trim(); }

    loadWords(){
        this.synonymsMap.clear();
        this.remainingKeys = [];
        const tier = this.database[this.difficulty];
        Object.keys(tier).forEach(word => {
            const upper = word.toUpperCase();
            this.synonymsMap.set(upper, tier[word]);
            this.remainingKeys.push(upper);
        });
        this.remainingKeys.sort(() => Math.random() - 0.5);
    }

    init(){
        this.loadWords();
        this.start();
    }

    start(){
        document.getElementById('input').disabled = false;
        this.next();
        this.timer();
    }

    next(){
        if (this.remainingKeys.length === 0) this.loadWords();
        const idx = Math.floor(Math.random() * this.remainingKeys.length);
        this.current = this.remainingKeys.splice(idx, 1)[0];
        const wordEl = document.getElementById('word');
        wordEl.style.transform = 'scale(0.3) rotate(-15deg)';
        setTimeout(() => {
            wordEl.style.transition = 'transform 0.5s cubic-bezier(0.68,-0.55,0.27,1.55)';
            wordEl.style.transform = 'scale(1) rotate(0deg)';
            wordEl.textContent = this.current;
        }, 10);
        document.getElementById('hint-box').innerHTML = '';
        document.getElementById('msg').textContent = '';
    }

    check(val){
        const input = this.normalize(val);
        const list = this.synonymsMap.get(this.current);
        if (list && list.includes(input)) {
            this.streak++;
            this.multiplier = 1 + Math.floor(this.streak / 3);
            const gain = 10 * this.multiplier;
            this.score += gain;
            this.time = Math.min(this.time + 3, 99);
            document.getElementById('hud-score').textContent = this.score;
            this.msg(`✔ +${gain} (x${this.multiplier})`, '#22C55E');
            this.createConfetti();
            this.checkLevelUp();
            this.next();
        } else {
            this.streak = 0;
            this.multiplier = 1;
            this.msg("✖ Not quite!", '#EF4444');
        }
    }

    checkLevelUp(){
        let changed = false;
        if (this.score > 120 && this.difficulty === 'easy') { this.difficulty = 'medium'; changed = true; }
        else if (this.score > 280 && this.difficulty === 'medium') { this.difficulty = 'hard'; changed = true; }
        if (changed) {
            this.loadWords();
            document.getElementById('hud-level').textContent = this.difficulty.charAt(0).toUpperCase() + this.difficulty.slice(1);
            this.msg(`🌟 LEVEL UP!`, '#F59E0B');
        }
    }

    // FIXED: Full working hint function
    showHint(){
        const box = document.getElementById('hint-box');
        const list = this.synonymsMap.get(this.current);
        if (!list) return;

        const correct = list[Math.floor(Math.random() * list.length)];

        let pool = [];
        this.synonymsMap.forEach((arr, key) => {
            if (key !== this.current) pool.push(...arr);
        });
        pool = [...new Set(pool)];
        pool.sort(() => Math.random() - 0.5);

        let options = [correct];
        for (let w of pool) {
            if (options.length >= 4) break;
            if (!options.includes(w)) options.push(w);
        }
        options.sort(() => Math.random() - 0.5);

        box.innerHTML = '';
        options.forEach(opt => {
            let div = document.createElement('div');
            div.className = 'hint-option';
            div.textContent = opt;
            div.onclick = () => {
                if (opt === correct) {
                    this.msg("✔ Nice hint!", '#22C55E');
                    this.check(opt);
                } else {
                    this.msg("✖ Wrong hint (−2s)", '#EF4444');
                    this.time = Math.max(0, this.time - 2);
                }
                box.innerHTML = '';
            };
            box.appendChild(div);
        });

        this.time = Math.max(0, this.time - 2);
    }

    // FIXED: Full working skip function
    skipWord(){
        this.msg("⏭ Skipped (−3s)", '#F59E0B');
        this.time = Math.max(0, this.time - 3);
        this.next();
    }

    msg(t,c){
        const m = document.getElementById('msg');
        m.textContent = t;
        m.style.color = c;
        m.style.animation = 'none';
        void m.offsetWidth;
        m.style.animation = 'bounce 0.6s';
    }

    createConfetti(){
        for (let i = 0; i < 18; i++) {
            const conf = document.createElement('div');
            conf.textContent = ['🎉','⭐','🌟','🦄','✨'][Math.floor(Math.random()*5)];
            conf.style.cssText = `position:fixed; left:${Math.random()*100}vw; top:-30px; font-size:${24+Math.random()*32}px; z-index:9999; pointer-events:none; transition:transform 2.2s cubic-bezier(.25,.1,.25,1), opacity 2.2s;`;
            document.body.appendChild(conf);
            setTimeout(() => {
                const rot = Math.random() * 800 - 400;
                const xDrift = (Math.random() - 0.5) * 180;
                conf.style.transform = `translate(${xDrift}px, ${window.innerHeight + 120}px) rotate(${rot}deg)`;
                conf.style.opacity = '0';
            }, 30);
            setTimeout(() => conf.remove(), 2800);
        }
    }

    timer(){
        const interval = setInterval(() => {
            this.time--;
            document.getElementById('hud-timer').textContent = this.time;
            if (this.time <= 0) {
                clearInterval(interval);
                this.endGame();
            }
        }, 1000);
    }

    endGame(){
        if (gameOverShown) return;
        gameOverShown = true;
        const modal = document.getElementById('result-overlay');
        document.getElementById('result-emoji').textContent = this.score > 600 ? '🏆' : '🎉';
        document.getElementById('result-title').textContent = 'Game Over!';
        document.getElementById('result-score-display').textContent = this.score;
        document.getElementById('result-detail').textContent = `${this.difficulty.toUpperCase()} • ${this.score} points`;
        modal.classList.add('show');

        if (this.score > this.highScore) {
            this.highScore = this.score;
            localStorage.setItem('yopySynonymHighScore', this.highScore);
        }
        this.submitScore(this.score, 60 - this.time);
    }

    async submitScore(points, completionTime) {
        const badge = document.getElementById('submitting-badge');
        badge.classList.add('show');
        try {
            await fetch(`../../../games/synonym_quest/synonym_quest_backend.php?action=score`, {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty: this.difficulty })
            });
        } catch(e) {}
        finally { badge.classList.remove('show'); }
    }
}

const G = new Game();

// Input handler
document.getElementById('input').addEventListener('keydown', e => {
    if (e.key === 'Enter') {
        G.check(e.target.value);
        e.target.value = '';
    }
});

function restartGame() { location.reload(); }
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameOverShown = false;
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// Particles
(function particles() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 40; i++) pts.push({ px: Math.random()*c.width, py: Math.random()*c.height, r: Math.random()*3+1, vx: (Math.random()-.5)*.4, vy: (Math.random()-.5)*.4, col: COLORS[Math.floor(Math.random()*COLORS.length)] });
    function draw() {
        x.clearRect(0, 0, c.width, c.height);
        pts.forEach(p => {
            x.beginPath(); x.arc(p.px, p.py, p.r, 0, Math.PI*2);
            x.fillStyle = p.col + '55'; x.fill();
            p.px += p.vx; p.py += p.vy;
            if (p.px < 0 || p.px > c.width) p.vx *= -1;
            if (p.py < 0 || p.py > c.height) p.vy *= -1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>