<?php
// views/child/games/maze_runner.php
// YOPY — Minotaur's Labyrinth (Wilson's Maze + BFS Hint + Auto‑Hide Timer)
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>YOPY — Minotaur's Labyrinth</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Creepster&family=UnifrakturCook:wght@700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dungeon-bg: #1a0f08;
            --stone: #3c2f2f;
            --torch: #ff6200;
            --blood: #8b0000;
            --gold: #d4af37;
            --shadow: 0 10px 30px rgba(139,0,0,.6);
            --dpad-size: clamp(48px, 15vw, 70px);
            --btn-font: clamp(14px, 4vw, 18px);
        }
        * { box-sizing: border-box; margin:0; padding:0; }
        body {
            font-family: 'Nunito', sans-serif;
            background: var(--dungeon-bg);
            color: #ddd;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: 
                linear-gradient(rgba(26,15,8,.85), rgba(26,15,8,.85)),
                url('https://picsum.photos/id/1015/1920/1080') center/cover no-repeat;
            z-index: -2;
            filter: brightness(0.75) contrast(1.2);
        }
        .torch-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 20% 30%, rgba(255,98,0,.15), transparent 60%),
                        radial-gradient(circle at 80% 70%, rgba(255,98,0,.12), transparent 60%);
            pointer-events: none;
            z-index: -1;
            animation: torchFlicker 1.8s infinite alternate ease-in-out;
        }
        @keyframes torchFlicker {
            0% { opacity: 0.75; }
            100% { opacity: 1; }
        }
        /* ===== TOPBAR ===== */
        .topbar {
            background: rgba(60, 47, 47, 0.95);
            border-bottom: 4px solid var(--gold);
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(4px);
            box-shadow: var(--shadow);
        }

        .topbar-logo {
            font-family: 'Creepster', cursive;
            font-size: clamp(18px, 5vw, 28px);
            color: var(--torch);
            text-shadow: 0 0 15px #ff0000, 2px 2px 0 #000;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .topbar-center {
            display: flex;
            gap: 8px;
            flex-shrink: 1;
            min-width: 0;
        }

        .hud-pill {
            background: rgba(28, 20, 15, 0.9);
            border: 2px solid var(--gold);
            border-radius: 8px;
            padding: 5px 10px;
            font-family: 'Fredoka One', cursive;
            color: var(--gold);
            font-size: clamp(11px, 3.5vw, 14px);
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .timer.urgent {
            color: #ff3333;
            animation: pulse 0.6s infinite alternate;
        }

        @keyframes pulse {
            from { text-shadow: 0 0 10px #ff3333; }
            to { text-shadow: 0 0 25px #ff3333; }
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .topbar-player {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .player-name {
            font-size: 0.9rem;
            font-weight: bold;
            color: #ffdd88;
            text-shadow: 0 1px 2px black;
        }

        .btn-back {
            font-family: 'Creepster', cursive;
            font-size: 1.2rem;
            font-weight: bold;
            text-decoration: none;
            color: var(--gold);
            background: rgba(0, 0, 0, 0.5);
            border-radius: 30px;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            border: 1px solid var(--gold);
            line-height: 1;
        }

        .btn-back:hover {
            background: rgba(212, 175, 55, 0.2);
            transform: scale(1.05);
        }

        /* Mobile adjustments */
        @media (max-width: 600px) {
            .topbar {
                padding: 6px 10px;
                gap: 6px;
            }
            .topbar-logo {
                font-size: 16px;
                letter-spacing: 0;
            }
            .hud-pill {
                padding: 4px 8px;
                font-size: 10px;
            }
            .topbar-center {
                gap: 4px;
            }
            .player-name {
                display: none; /* hide nickname on mobile */
            }
            .btn-back {
                width: 32px;
                height: 32px;
                font-size: 1rem;
            }
            .player-avatar {
                width: 36px;
                height: 36px;
            }
        }

        @media (max-width: 480px) {
            .topbar-logo {
                font-size: 14px;
            }
            .hud-pill {
                padding: 3px 6px;
                font-size: 9px;
            }
            .btn-back {
                width: 28px;
                height: 28px;
                font-size: 0.9rem;
            }
        }

        #screen-difficulty {
            position: relative;
            min-height: calc(100vh - 70px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 30px;
            padding: 20px;
            background: radial-gradient(circle at center, rgba(139,0,0,.2), transparent);
        }
        #screen-difficulty h1 {
            font-family: 'UnifrakturCook', cursive;
            font-size: clamp(32px, 8vw, 58px);
            color: var(--torch);
            text-shadow: 0 0 20px #ff4500, 4px 4px 0 #000;
            letter-spacing: 4px;
            text-align: center;
        }
        .difficulty-cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .diff-card {
            background: linear-gradient(#2c1f1f, #1a1212);
            border: 5px solid #664422;
            border-image: linear-gradient(#d4af37, #8b5a2b) 1;
            width: 160px;
            padding: 20px 12px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(0,0,0,.7);
            transition: all .3s;
            cursor: pointer;
        }
        @media (max-width: 480px) {
            .diff-card { width: 140px; padding: 16px 8px; }
            .diff-card .diff-icon { font-size: 36px; }
            .diff-name { font-size: 16px; }
        }
        .diff-card:hover, .diff-card.selected {
            transform: scale(1.08) rotate(2deg);
            border-color: var(--torch);
            box-shadow: 0 0 30px var(--torch);
        }
        .diff-card .diff-icon { font-size: 48px; }
        .diff-name { font-family: 'Creepster', cursive; color: #ffcc66; margin: 10px 0; }
        .diff-info { font-size: 12px; color: #aaa; }
        .diff-badge { margin-top: 8px; font-size: 11px; color: #ffaa55; }
        .btn-start {
            font-family: 'Creepster', cursive;
            font-size: clamp(20px, 6vw, 28px);
            background: linear-gradient(#8b0000, #4a0000);
            color: #ffdd88;
            border: 6px solid var(--gold);
            padding: 12px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 0 #330000;
            cursor: pointer;
            transition: transform 0.05s linear;
        }
        .btn-start:active { transform: translateY(6px); box-shadow: 0 4px 0 #330000; }
        #screen-game {
            display: none;
            flex-direction: column;
            align-items: center;
            padding: 16px;
            gap: 16px;
        }
        #maze-wrap {
            position: relative;
            border: 8px solid #664422;
            border-image: linear-gradient(#d4af37, #664422) 1;
            box-shadow: 0 0 40px rgba(255,98,0,.6), inset 0 0 30px rgba(0,0,0,.8);
            border-radius: 8px;
            overflow: hidden;
            line-height: 0;
            width: fit-content;
            margin: 0 auto;
        }
        #maze-canvas { 
            display: block; 
            touch-action: none;
            width: 100%;
            height: auto;
        }
        #win-flash {
            position: absolute;
            inset: 0;
            background: rgba(255,140,0,.4);
            display: none;
            pointer-events: none;
            animation: winFlash 0.6s ease forwards;
        }
        @keyframes winFlash { 0%{opacity:0} 40%{opacity:1} 100%{opacity:0} }
        #dpad {
            display: grid;
            grid-template-columns: repeat(3, var(--dpad-size));
            gap: 8px;
            margin-top: 10px;
        }
        .dpad-btn {
            width: var(--dpad-size);
            height: var(--dpad-size);
            background: linear-gradient(#3c2f2f, #1a1212);
            border: 6px solid var(--gold);
            border-radius: 12px;
            color: var(--torch);
            font-size: calc(var(--dpad-size) * 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 0 #330000;
            cursor: pointer;
            transition: transform 0.05s linear;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .dpad-btn:active { transform: translateY(6px); box-shadow: 0 2px 0 #330000; }
        .dpad-empty { visibility: hidden; pointer-events: none; }
        .ctrl-btn {
            font-family: 'Creepster', cursive;
            background: linear-gradient(#8b0000, #4a0000);
            color: #ffdd88;
            border: 5px solid var(--gold);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: var(--btn-font);
            box-shadow: 0 8px 0 #330000;
            cursor: pointer;
            transition: transform 0.05s linear;
            white-space: nowrap;
        }
        @media (max-width: 480px) {
            .ctrl-btn { padding: 8px 16px; white-space: normal; }
        }
        .ctrl-btn:active { transform: translateY(5px); box-shadow: 0 3px 0 #330000; }
        .ctrl-btn.hint-btn.active { background: linear-gradient(#ffaa00, #cc8800); color: #2c1f1f; }
        .ctrl-btns { display: flex; gap: 15px; flex-wrap: wrap; justify-content: center; }
        #hint-cost {
            font-size: 12px;
            color: #ffaa55;
            text-align: center;
            min-height: 24px;
        }
        #result-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(26,15,8,.96);
            z-index: 300;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            text-align: center;
            padding: 24px;
        }
        #result-overlay.show {
            display: flex;
        }
        .result-emoji { font-size: clamp(48px, 15vw, 90px); filter: drop-shadow(0 0 20px #ff4500); }
        .result-title {
            font-family: 'UnifrakturCook', cursive;
            font-size: clamp(28px, 8vw, 52px);
            color: var(--torch);
            text-shadow: 0 0 25px #ff0000;
        }
        .result-score { font-family: 'Fredoka One', cursive; font-size: clamp(24px, 6vw, 36px); color: var(--gold); }
        .result-detail { color: #aaa; max-width: 300px; font-size: clamp(12px, 4vw, 15px); }
        .result-btns { display: flex; gap: 15px; flex-wrap: wrap; justify-content: center; margin-top: 20px; }
        .submitting-badge {
            display: none;
            position: fixed;
            bottom: 16px;
            right: 16px;
            background: rgba(0,0,0,0.8);
            border: 2px solid var(--gold);
            border-radius: 12px;
            padding: 8px 18px;
            font-size: 14px;
            color: #ffdd88;
            z-index: 400;
        }
        .submitting-badge.show { display: block; }
        .player-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a2a4a, #0d1f3c);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0, 245, 255, 0.4);
            flex-shrink: 0;
            border: 2px solid var(--gold); /* fallback, overridden by JS */
        }
    </style>
</head>
<body>
<div class="torch-overlay"></div>

<!-- Topbar -->
<div class="topbar">
    <div class="topbar-logo">MINOTAUR'S LABYRINTH</div>
    <div class="topbar-center">
        <div class="hud-pill timer" id="timer-pill">
            <span>⏱</span><span id="hud-timer">0s</span>
        </div>
        <div class="hud-pill">
            Moves: <span id="hud-moves">0</span>
        </div>
    </div>
    <div class="topbar-right">
        <div class="topbar-player">
            <div class="player-avatar" id="buddy-avatar"></div>
            <span class="player-name"><?= $nickname ?></span>
        </div>
        <a href="../game-menu/menu.php" class="btn-back" aria-label="Exit">✕</a>
    </div>
</div>

<!-- Difficulty Screen -->
<div id="screen-difficulty">
    <h1>ENTER THE LABYRINTH</h1>
    <p style="color:#ffcc99; max-width:420px; text-align:center; font-size:clamp(14px, 4vw, 18px);">Beware the Minotaur... Reach the exit before he finds you!</p>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Novice Paths</div>
            <div class="diff-info">10×10 • Safe for mortals</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Warrior's Trial</div>
            <div class="diff-info">15×15 • Twisting corridors</div>
            <div class="diff-badge">×20 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💀</div>
            <div class="diff-name">Minotaur's Domain</div>
            <div class="diff-info">25×25 • Deadly turns</div>
            <div class="diff-badge">×40 pts</div>
        </div>
        <div class="diff-card" data-diff="extreme" onclick="selectDiff(this,'extreme')">
            <div class="diff-icon">🐂</div>
            <div class="diff-name">Legendary Horror</div>
            <div class="diff-info">38×38 • Only the brave survive</div>
            <div class="diff-badge">×80 pts</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">DESCEND INTO THE MAZE</button>
</div>

<!-- Game Screen -->
<div id="screen-game">
    <div id="maze-wrap">
        <canvas id="maze-canvas"></canvas>
        <div id="win-flash"></div>
    </div>

    <div id="dpad">
        <div class="dpad-empty"></div>
        <div class="dpad-btn" onclick="move('n')">▲</div>
        <div class="dpad-empty"></div>
        <div class="dpad-btn" onclick="move('w')">◀</div>
        <div class="dpad-btn" onclick="move('s')">▼</div>
        <div class="dpad-btn" onclick="move('e')">▶</div>
    </div>

    <div class="ctrl-btns">
        <button class="ctrl-btn" onclick="newMaze()">NEW LABYRINTH</button>
        <button class="ctrl-btn hint-btn" id="hint-btn" onclick="toggleHint()">🏮 TORCHLIGHT HINT</button>
    </div>
    <div id="hint-cost"></div>
</div>

<!-- Result Overlay -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🏆</div>
    <div class="result-title" id="result-title">YOU ESCAPED THE MINOTAUR!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="ctrl-btn" onclick="newMaze()">ANOTHER MAZE</button>
        <button class="ctrl-btn" onclick="resetToMenu()">CHANGE DIFFICULTY</button>
        <button class="ctrl-btn" onclick="goMenu()">RETURN TO SURFACE</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving...</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>
<script>
// ─────────────────────────────────────────────────────────────────
// GAME CONSTANTS & STATE (DECLARED AT THE TOP)
// ─────────────────────────────────────────────────────────────────
const GAME_ID    = 'maze_runner';
const SESSION_ID = '<?= $sessionId ?>';

/* ─── BUDDY SVGs ─── */
const BIG = {
joy:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="30" rx="46" ry="24" fill="#38BDF8"/>
<polygon points="70,20 80,2 93,22" fill="#38BDF8"/>
<polygon points="90,16 102,0 112,20" fill="#60CAFF"/>
<polygon points="50,26 58,6 72,26" fill="#29A8E0"/>
<polygon points="110,22 118,4 130,26" fill="#60CAFF"/>
<ellipse cx="90" cy="120" rx="62" ry="66" fill="#FDE68A"/>
<ellipse cx="40" cy="134" rx="20" ry="12" fill="rgba(251,146,60,.3)"/>
<ellipse cx="140" cy="134" rx="20" ry="12" fill="rgba(251,146,60,.3)"/>
<ellipse cx="66" cy="112" rx="20" ry="22" fill="white"/>
<circle cx="66" cy="115" r="13" fill="#38BDF8"/>
<circle cx="66" cy="115" r="7.5" fill="#1E3A5F"/>
<circle cx="70" cy="110" r="3.5" fill="white"/>
<ellipse cx="114" cy="112" rx="20" ry="22" fill="white"/>
<circle cx="114" cy="115" r="13" fill="#38BDF8"/>
<circle cx="114" cy="115" r="7.5" fill="#1E3A5F"/>
<circle cx="118" cy="110" r="3.5" fill="white"/>
<path d="M52 148 Q90 180 128 148" stroke="#B45309" stroke-width="6" fill="none" stroke-linecap="round"/>
<rect x="74" y="148" width="13" height="12" rx="3.5" fill="white"/>
<rect x="90" y="148" width="13" height="12" rx="3.5" fill="white"/>
<rect x="106" y="148" width="10" height="12" rx="3.5" fill="white"/>
</g></svg>`,
sadness:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="46" rx="54" ry="38" fill="#2563EB"/>
<ellipse cx="50" cy="72" rx="18" ry="32" fill="#1D4ED8"/>
<ellipse cx="90" cy="126" rx="52" ry="60" fill="#93C5FD"/>
<ellipse cx="66" cy="118" rx="15" ry="18" fill="white"/>
<circle cx="66" cy="121" r="11" fill="#2563EB"/>
<circle cx="66" cy="121" r="6" fill="#1E3A8A"/>
<circle cx="70" cy="116" r="3" fill="white"/>
<ellipse cx="114" cy="118" rx="15" ry="18" fill="white"/>
<circle cx="114" cy="121" r="11" fill="#2563EB"/>
<circle cx="114" cy="121" r="6" fill="#1E3A8A"/>
<circle cx="118" cy="116" r="3" fill="white"/>
<path d="M60 156 Q90 144 120 156" stroke="#1D4ED8" stroke-width="5" fill="none" stroke-linecap="round"/>
</g></svg>`,
anger:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<rect x="20" y="52" width="140" height="120" rx="20" fill="#DC2626"/>
<ellipse cx="60" cy="114" rx="20" ry="16" fill="white"/>
<circle cx="60" cy="114" r="11" fill="#7F1D1D"/>
<circle cx="63" cy="110" r="5" fill="white"/>
<ellipse cx="120" cy="114" rx="20" ry="16" fill="white"/>
<circle cx="120" cy="114" r="11" fill="#7F1D1D"/>
<circle cx="123" cy="110" r="5" fill="white"/>
<rect x="46" y="144" width="88" height="22" rx="10" fill="#7F1D1D"/>
<rect x="48" y="144" width="14" height="22" fill="white"/>
<rect x="64" y="144" width="14" height="22" fill="white"/>
<rect x="80" y="144" width="14" height="22" fill="white"/>
<rect x="96" y="144" width="14" height="22" fill="white"/>
</g></svg>`,
disgust:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="34" rx="54" ry="30" fill="#15803D"/>
<ellipse cx="90" cy="120" rx="56" ry="62" fill="#4ADE80"/>
<ellipse cx="64" cy="108" rx="22" ry="18" fill="white"/>
<circle cx="64" cy="108" r="13" fill="#15803D"/>
<circle cx="64" cy="108" r="7" fill="#052e16"/>
<circle cx="68" cy="103" r="4" fill="white"/>
<ellipse cx="116" cy="108" rx="22" ry="18" fill="white"/>
<circle cx="116" cy="108" r="13" fill="#15803D"/>
<circle cx="116" cy="108" r="7" fill="#052e16"/>
<circle cx="120" cy="103" r="4" fill="white"/>
<path d="M56 148 Q74 138 90 142 Q106 138 124 148" stroke="#14532D" stroke-width="5" fill="none" stroke-linecap="round"/>
</g></svg>`,
fear:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="126" rx="48" ry="72" fill="#D8B4FE"/>
<ellipse cx="60" cy="106" rx="26" ry="30" fill="white"/>
<circle cx="60" cy="110" r="18" fill="#7E22CE"/>
<circle cx="60" cy="110" r="9" fill="#1A0533"/>
<circle cx="65" cy="103" r="5.5" fill="white"/>
<ellipse cx="120" cy="106" rx="26" ry="30" fill="white"/>
<circle cx="120" cy="110" r="18" fill="#7E22CE"/>
<circle cx="120" cy="110" r="9" fill="#1A0533"/>
<circle cx="125" cy="103" r="5.5" fill="white"/>
<ellipse cx="90" cy="164" rx="18" ry="14" fill="#4C1D95"/>
<ellipse cx="90" cy="162" rx="12" ry="10" fill="#1A0533"/>
</g></svg>`,
anxiety:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="38" rx="58" ry="32" fill="#EA580C"/>
<ellipse cx="90" cy="128" rx="58" ry="70" fill="#FDBA74"/>
<circle cx="64" cy="118" r="20" fill="white"/>
<circle cx="64" cy="118" r="11" fill="#431407"/>
<circle cx="68" cy="112" r="3.5" fill="white"/>
<circle cx="116" cy="118" r="20" fill="white"/>
<circle cx="116" cy="118" r="11" fill="#431407"/>
<circle cx="120" cy="112" r="3.5" fill="white"/>
<path d="M48 156 Q68 166 90 156 Q112 166 132 156" stroke="#92400E" stroke-width="5" fill="none" stroke-linecap="round"/>
</g></svg>`
};

/* ─── BUDDY META (mirrors menu.php BUDDY_META) ─── */
const BUDDY_META = {
    joy:     { color: '#FBBF24', rgb: '251,191,36'  },
    sadness: { color: '#60A5FA', rgb: '96,165,250'  },
    anger:   { color: '#F87171', rgb: '248,113,113' },
    disgust: { color: '#4ADE80', rgb: '74,222,128'  },
    fear:    { color: '#C084FC', rgb: '192,132,252' },
    anxiety: { color: '#FB923C', rgb: '251,146,60'  }
};

/* ─── INJECT BUDDY AVATAR — read from sessionStorage like menu.php ─── */
function initBuddyAvatar() {
    let buddy = null;
    try {
        const raw = sessionStorage.getItem('chosen_character');
        if (raw) buddy = JSON.parse(raw);
    } catch(e) {}

    /* fallback to PHP session value, then to joy */
    const id = (buddy && BIG[buddy.id]) ? buddy.id
             : (BIG['<?= $buddyId ?>']  ? '<?= $buddyId ?>'
             : 'joy');

    const avatarEl = document.getElementById('buddy-avatar');
    if (avatarEl) avatarEl.innerHTML = BIG[id];

    /* apply buddy accent color to avatar ring */
    const meta = BUDDY_META[id] || BUDDY_META.joy;
    const style = document.getElementById('buddy-avatar').style;
    style.borderColor = meta.color;
    style.boxShadow   = `0 0 18px rgba(${meta.rgb}, 0.55), 0 0 6px rgba(${meta.rgb}, 0.3)`;
}
initBuddyAvatar();

const STATE = { INIT: 'INIT', PLAYING: 'PLAYING', DONE: 'DONE', SAVED: 'SAVED' };
let gameState = STATE.INIT;

// Difficulty config
const DIFF_CONFIG = {
    easy:    { size: 10, mult: 10, timeBonus: 300, label: 'Novice' },
    medium:  { size: 15, mult: 20, timeBonus: 500, label: 'Warrior' },
    hard:    { size: 25, mult: 40, timeBonus: 900, label: 'Minotaur' },
    extreme: { size: 38, mult: 80, timeBonus: 1800, label: 'Legendary' },
};

// Canvas and drawing globals
const canvas = document.getElementById('maze-canvas');
const ctx    = canvas.getContext('2d');
let MAX_SIZE = Math.min(480, window.innerWidth - 32, window.innerHeight - 200);

// Game state variables
let difficulty  = 'easy';
let mazeGrid    = [];
let gridSize    = 10;
let cellSize    = 40;
let playerPos   = { x: 0, y: 0 };
let endPos      = { x: 0, y: 0 };
let moves       = 0;
let elapsed     = 0;
let timerInterval = null;
let startTimestamp = null;
let serverSessionId = SESSION_ID;
let collector   = null;
let hintPath    = null;
let hintShown   = false;
let hintUsed    = false;
let hintTimeoutId = null;
const HINT_DURATION_MS = 5000;

// ─────────────────────────────────────────────────────────────────
// CANVAS RESIZE HANDLER
// ─────────────────────────────────────────────────────────────────
function updateCanvasSize() {
    MAX_SIZE = Math.min(480, window.innerWidth - 32, window.innerHeight - 200);
    canvas.width = MAX_SIZE;
    canvas.height = MAX_SIZE;
    if (mazeGrid && mazeGrid.length) {
        cellSize = Math.floor(canvas.width / gridSize);
        draw();
    }
}
updateCanvasSize();
window.addEventListener('resize', () => {
    updateCanvasSize();
    if (mazeGrid && mazeGrid.length && gameState === STATE.PLAYING) {
        cellSize = Math.floor(canvas.width / gridSize);
        draw();
    }
});

// ─────────────────────────────────────────────────────────────────
// MAZE GENERATION — Wilson's algorithm (Uniform Spanning Tree)
// ─────────────────────────────────────────────────────────────────
function buildMaze(size) {
    const delta = {
        n: { y: -1, x: 0, op: 's' },
        s: { y: 1,  x: 0, op: 'n' },
        e: { y: 0,  x: 1, op: 'w' },
        w: { y: 0,  x: -1, op: 'e' }
    };
    const DIRS = ['n', 's', 'e', 'w'];

    const grid = Array.from({ length: size }, () =>
        Array.from({ length: size }, () => ({ n: false, s: false, e: false, w: false, inMaze: false }))
    );

    const key = (x, y) => y * size + x;
    const inBounds = (x, y) => x >= 0 && x < size && y >= 0 && y < size;

    // seed
    grid[0][0].inMaze = true;

    const allCells = [];
    for (let y = 0; y < size; y++)
        for (let x = 0; x < size; x++)
            if (!(x === 0 && y === 0)) allCells.push({ x, y });
    for (let i = allCells.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [allCells[i], allCells[j]] = [allCells[j], allCells[i]];
    }

    for (const start of allCells) {
        if (grid[start.y][start.x].inMaze) continue;

        const walk = [{ x: start.x, y: start.y }];
        const walkDir = new Map();
        let cur = { x: start.x, y: start.y };

        while (!grid[cur.y][cur.x].inMaze) {
            const d = DIRS[Math.floor(Math.random() * 4)];
            const nx = cur.x + delta[d].x;
            const ny = cur.y + delta[d].y;
            if (!inBounds(nx, ny)) continue;

            walkDir.set(key(cur.x, cur.y), d);

            const revisitIdx = walk.findIndex(c => c.x === nx && c.y === ny);
            if (revisitIdx !== -1) {
                walk.length = revisitIdx + 1;
            }
            cur = { x: nx, y: ny };
            if (!walk.find(c => c.x === cur.x && c.y === cur.y)) walk.push({ ...cur });
        }

        for (let i = 0; i < walk.length - 1; i++) {
            const from = walk[i];
            const d = walkDir.get(key(from.x, from.y));
            if (!d) continue;
            const to = { x: from.x + delta[d].x, y: from.y + delta[d].y };
            if (!inBounds(to.x, to.y)) continue;
            grid[from.y][from.x][d] = true;
            grid[to.y][to.x][delta[d].op] = true;
            grid[to.y][to.x].inMaze = true;
        }
        grid[walk[0].y][walk[0].x].inMaze = true;
    }
    return grid;
}

// ─────────────────────────────────────────────────────────────────
// BFS SOLVER — returns shortest path array of {x,y}
// ─────────────────────────────────────────────────────────────────
function solveMazeBFS(fromPos, toPos) {
    const delta = { n: { y: -1, x: 0 }, s: { y: 1, x: 0 }, e: { y: 0, x: 1 }, w: { y: 0, x: -1 } };
    const key = (x, y) => y * gridSize + x;
    const visited = new Set();
    const parent = new Map();
    const queue = [{ x: fromPos.x, y: fromPos.y }];
    visited.add(key(fromPos.x, fromPos.y));

    while (queue.length) {
        const cur = queue.shift();
        if (cur.x === toPos.x && cur.y === toPos.y) {
            const path = [];
            let c = cur;
            while (c) {
                path.unshift(c);
                c = parent.get(key(c.x, c.y));
            }
            return path;
        }
        const cell = mazeGrid[cur.y][cur.x];
        for (const d of ['n', 's', 'e', 'w']) {
            if (!cell[d]) continue;
            const nx = cur.x + delta[d].x;
            const ny = cur.y + delta[d].y;
            const nk = key(nx, ny);
            if (!visited.has(nk)) {
                visited.add(nk);
                parent.set(nk, cur);
                queue.push({ x: nx, y: ny });
            }
        }
    }
    return null;
}

// ─────────────────────────────────────────────────────────────────
// MAZE INITIALISATION & DRAW
// ─────────────────────────────────────────────────────────────────
function buildAndDrawMaze() {
    const cfg = DIFF_CONFIG[difficulty];
    gridSize = cfg.size;
    cellSize = Math.floor(canvas.width / gridSize);
    mazeGrid = buildMaze(gridSize);

    const corners = [
        [{ x: 0, y: 0 }, { x: gridSize - 1, y: gridSize - 1 }],
        [{ x: gridSize - 1, y: 0 }, { x: 0, y: gridSize - 1 }],
        [{ x: 0, y: gridSize - 1 }, { x: gridSize - 1, y: 0 }],
        [{ x: gridSize - 1, y: gridSize - 1 }, { x: 0, y: 0 }],
    ];
    const pair = corners[Math.floor(Math.random() * corners.length)];
    playerPos = { ...pair[0] };
    endPos = { ...pair[1] };
    moves = 0;

    if (hintTimeoutId) {
        clearTimeout(hintTimeoutId);
        hintTimeoutId = null;
    }
    hintPath = null;
    hintShown = false;
    hintUsed = false;
    document.getElementById('hint-btn').classList.remove('active');
    document.getElementById('hint-btn').textContent = '🏮 TORCHLIGHT HINT';
    document.getElementById('hint-cost').textContent = '';
    updateHUD();
    draw();

    gsap.from("#maze-canvas", {
        opacity: 0,
        scale: 0.85,
        duration: 0.9,
        ease: "power2.out"
    });
}

function draw() {
    const C = cellSize;
    ctx.fillStyle = '#2a1a12';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.strokeStyle = '#ab8e5c';
    ctx.lineWidth = Math.max(1.5, C / 12);
    ctx.lineCap = 'round';

    for (let y = 0; y < gridSize; y++) {
        for (let x = 0; x < gridSize; x++) {
            const cell = mazeGrid[y][x];
            const px = x * C, py = y * C;
            if (!cell.n) { ctx.beginPath(); ctx.moveTo(px, py); ctx.lineTo(px + C, py); ctx.stroke(); }
            if (!cell.s) { ctx.beginPath(); ctx.moveTo(px, py + C); ctx.lineTo(px + C, py + C); ctx.stroke(); }
            if (!cell.w) { ctx.beginPath(); ctx.moveTo(px, py); ctx.lineTo(px, py + C); ctx.stroke(); }
            if (!cell.e) { ctx.beginPath(); ctx.moveTo(px + C, py); ctx.lineTo(px + C, py + C); ctx.stroke(); }
        }
    }

    ctx.fillStyle = 'rgba(212,175,55,.25)';
    ctx.fillRect(endPos.x * C + 1, endPos.y * C + 1, C - 2, C - 2);

    if (hintShown && hintPath) {
        ctx.fillStyle = 'rgba(255,98,0,.35)';
        let inPath = false;
        for (const cell of hintPath) {
            if (cell.x === playerPos.x && cell.y === playerPos.y) inPath = true;
            if (!inPath) continue;
            if (cell.x === endPos.x && cell.y === endPos.y) break;
            ctx.beginPath();
            ctx.arc(cell.x * C + C / 2, cell.y * C + C / 2, Math.max(4, C * 0.18), 0, Math.PI * 2);
            ctx.fill();
        }
        ctx.strokeStyle = 'rgba(255,98,0,.8)';
        ctx.lineWidth = Math.max(2, C * 0.1);
        ctx.setLineDash([Math.max(4, C * 0.15), Math.max(5, C * 0.15)]);
        ctx.beginPath();
        let started = false;
        for (const cell of hintPath) {
            if (cell.x === playerPos.x && cell.y === playerPos.y) started = true;
            if (!started) continue;
            const cx = cell.x * C + C / 2, cy = cell.y * C + C / 2;
            if (!started) ctx.moveTo(cx, cy);
            else ctx.lineTo(cx, cy);
        }
        ctx.stroke();
        ctx.setLineDash([]);
    }

    const eFont = Math.max(12, Math.floor(C * 0.8));
    ctx.font = `${eFont}px serif`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillStyle = 'rgba(0,0,0,0.5)';
    ctx.fillRect(endPos.x * C + C / 2 - C * 0.3, endPos.y * C + C / 2 - C * 0.3, C * 0.6, C * 0.6);
    ctx.fillStyle = '#ffdd88';
    ctx.fillText('🏛️', endPos.x * C + C / 2, endPos.y * C + C / 2);

    ctx.fillStyle = 'rgba(0,0,0,0.5)';
    ctx.fillRect(playerPos.x * C + C / 2 - C * 0.3, playerPos.y * C + C / 2 - C * 0.3, C * 0.6, C * 0.6);
    ctx.fillStyle = '#ffaa66';
    ctx.fillText('🗝️', playerPos.x * C + C / 2, playerPos.y * C + C / 2);
}

// ─────────────────────────────────────────────────────────────────
// MOVEMENT & GAME LOGIC
// ─────────────────────────────────────────────────────────────────
function move(dir) {
    if (gameState !== STATE.PLAYING) return;
    const cell = mazeGrid[playerPos.y][playerPos.x];
    if (!cell[dir]) return;

    const delta = { n: { y: -1, x: 0 }, s: { y: 1, x: 0 }, e: { y: 0, x: 1 }, w: { y: 0, x: -1 } };
    playerPos.x += delta[dir].x;
    playerPos.y += delta[dir].y;
    moves++;
    updateHUD();
    if (collector) collector.record('action_times', Date.now());

    if (hintShown) hintPath = solveMazeBFS(playerPos, endPos);
    draw();

    if (playerPos.x === endPos.x && playerPos.y === endPos.y) {
        setTimeout(() => endGame(), 200);
        const flash = document.getElementById('win-flash');
        flash.style.display = 'block';
        setTimeout(() => { flash.style.display = 'none'; }, 700);
    }
}

function updateHUD() {
    document.getElementById('hud-moves').textContent = moves;
}

function startTimer() {
    stopTimer();
    elapsed = 0;
    startTimestamp = Date.now();
    timerInterval = setInterval(() => {
        elapsed = Math.floor((Date.now() - startTimestamp) / 1000);
        document.getElementById('hud-timer').textContent = elapsed + 's';
        if (elapsed >= 60) document.getElementById('timer-pill').classList.add('urgent');
    }, 500);
}
function stopTimer() { clearInterval(timerInterval); }

function calcScore() {
    const cfg = DIFF_CONFIG[difficulty];
    const bonus = Math.max(0, cfg.timeBonus - elapsed * 3);
    const movePenalty = Math.max(0, (moves - gridSize * 2) * 2);
    const raw = Math.max(0, Math.round((bonus - movePenalty) * cfg.mult / 10));
    return hintUsed ? Math.round(raw * 0.3) : raw;
}

// ─────────────────────────────────────────────────────────────────
// HINT SYSTEM (BFS overlay with auto‑hide timer)
// ─────────────────────────────────────────────────────────────────
function toggleHint() {
    if (gameState !== STATE.PLAYING) return;

    if (hintTimeoutId) {
        clearTimeout(hintTimeoutId);
        hintTimeoutId = null;
    }

    if (hintShown) {
        hintShown = false;
        document.getElementById('hint-btn').classList.remove('active');
        document.getElementById('hint-btn').textContent = '🏮 TORCHLIGHT HINT';
        draw();
        gsap.to("#hint-btn", { backgroundColor: "#8b0000", duration: 0.3 });
    } else {
        hintPath = solveMazeBFS(playerPos, endPos);
        if (!hintPath) return;

        hintShown = true;
        hintUsed = true;
        document.getElementById('hint-btn').classList.add('active');
        document.getElementById('hint-btn').textContent = '🙈 HIDE PATH';
        document.getElementById('hint-cost').textContent = '⚠️ Torchlight reveals the path — Score ×0.3 ⚠️';
        draw();
        gsap.to("#hint-btn", { backgroundColor: "#ffaa00", duration: 0.4 });

        hintTimeoutId = setTimeout(() => {
            if (hintShown) {
                hintShown = false;
                document.getElementById('hint-btn').classList.remove('active');
                document.getElementById('hint-btn').textContent = '🏮 TORCHLIGHT HINT';
                draw();
                gsap.to("#hint-btn", { backgroundColor: "#8b0000", duration: 0.3 });
                hintTimeoutId = null;
            }
        }, HINT_DURATION_MS);
    }
}

// ─────────────────────────────────────────────────────────────────
// GAME FLOW & BACKEND
// ─────────────────────────────────────────────────────────────────
async function startGame() {
    if (gameState !== STATE.INIT) return;

    gsap.to("#screen-difficulty", {
        opacity: 0,
        y: -80,
        duration: 0.8,
        ease: "power2.in",
        onComplete: () => {
            document.getElementById('screen-difficulty').style.display = 'none';
        }
    });

    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.style.opacity = 0;
    gsap.to(gs, { opacity: 1, duration: 1.2, ease: "power3.out" });
    gsap.to(".torch-overlay", { opacity: 0.95, duration: 0.6, repeat: 3, yoyo: true });

    try {
        const res = await fetch(`../../../games/maze_runner/maze_runner_backend.php?action=start`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const d = await res.json();
        if (d.status === 'success') serverSessionId = d.data.session_id;
    } catch (e) { /* silent */ }

    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : { record: () => {}, flush: async () => {} };

    gameState = STATE.PLAYING;
    buildAndDrawMaze();
    startTimer();
}

async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    stopTimer();
    if (collector) await collector.flush();

    if (hintTimeoutId) {
        clearTimeout(hintTimeoutId);
        hintTimeoutId = null;
    }

    const score = calcScore();
    const cfg = DIFF_CONFIG[difficulty];
    let emoji, title;
    if (elapsed < 30) { emoji = '🏆'; title = 'MINOTAUR SLAYER!'; }
    else if (elapsed < 60) { emoji = '🎉'; title = 'You escaped the Labyrinth!'; }
    else if (elapsed < 120) { emoji = '👍'; title = 'Made it!'; }
    else { emoji = '😅'; title = 'Finally free...'; }

    document.getElementById('result-emoji').textContent = emoji;
    document.getElementById('result-title').textContent = title;
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `${elapsed}s · ${moves} move${moves !== 1 ? 's' : ''} · ${cfg.label}`;

    const overlay = document.getElementById('result-overlay');
    overlay.classList.add('show');
    overlay.style.opacity = 0;
    gsap.to(overlay, { opacity: 1, duration: 1.2, ease: "power2.out" });
    gsap.fromTo("#result-emoji",
        { scale: 0.2, rotation: -30 },
        { scale: 1.1, rotation: 0, duration: 1.4, ease: "elastic.out(1,0.5)" }
    );

    await submitScore(score, Math.max(3, elapsed));
    gameState = STATE.SAVED;
}

async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/maze_runner/maze_runner_backend.php?action=score`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch (e) { }
    finally { badge.classList.remove('show'); }
}

function newMaze() {
    const overlay = document.getElementById('result-overlay');
    overlay.classList.remove('show');
    overlay.style.display = '';
    
    stopTimer();
    moves = 0;
    elapsed = 0;
    updateHUD();
    document.getElementById('timer-pill').classList.remove('urgent');
    buildAndDrawMaze();
    if (gameState !== STATE.PLAYING) gameState = STATE.PLAYING;
    startTimer();
}

function resetToMenu() {
    if (hintTimeoutId) {
        clearTimeout(hintTimeoutId);
        hintTimeoutId = null;
    }

    gsap.killTweensOf("#screen-difficulty");
    gsap.killTweensOf("#screen-game");

    const overlay = document.getElementById('result-overlay');
    overlay.classList.remove('show');
    overlay.style.display = '';
    overlay.style.opacity = '';

    const gameScreen = document.getElementById('screen-game');
    gameScreen.style.display = 'none';
    gameScreen.style.opacity = '';
    gameScreen.style.transform = '';
    gameScreen.style.visibility = '';

    const diffScreen = document.getElementById('screen-difficulty');
    diffScreen.style.display = 'flex';
    diffScreen.style.opacity = '';
    diffScreen.style.transform = '';
    diffScreen.style.visibility = '';

    gameState = STATE.INIT;
    stopTimer();
    document.getElementById('timer-pill').classList.remove('urgent');

    if (!document.querySelector('.diff-card.selected')) {
        const easyCard = document.querySelector('.diff-card[data-diff="easy"]');
        if (easyCard) easyCard.classList.add('selected');
    }
}

function goMenu() { window.location.href = '../game-menu/menu.php'; }

function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// Keyboard controls
window.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    const map = { ArrowUp: 'n', ArrowDown: 's', ArrowLeft: 'w', ArrowRight: 'e', w: 'n', s: 's', a: 'w', d: 'e' };
    if (map[e.key]) { e.preventDefault(); move(map[e.key]); }
});

// Touch swipe
let touchStartX = 0, touchStartY = 0;
canvas.addEventListener('touchstart', e => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
    e.preventDefault();
}, { passive: false });
canvas.addEventListener('touchend', e => {
    if (gameState !== STATE.PLAYING) return;
    const dx = e.changedTouches[0].clientX - touchStartX;
    const dy = e.changedTouches[0].clientY - touchStartY;
    if (Math.abs(dx) < 10 && Math.abs(dy) < 10) return;
    if (Math.abs(dx) > Math.abs(dy)) move(dx > 0 ? 'e' : 'w');
    else move(dy > 0 ? 's' : 'n');
    e.preventDefault();
}, { passive: false });

// GSAP press feedback for all interactive buttons
document.querySelectorAll('.ctrl-btn, .dpad-btn, .btn-start').forEach(btn => {
    btn.addEventListener('mousedown', () => gsap.to(btn, { scale: 0.92, duration: 0.1 }));
    btn.addEventListener('mouseup', () => gsap.to(btn, { scale: 1, duration: 0.2 }));
});
</script>
</body>
</html>