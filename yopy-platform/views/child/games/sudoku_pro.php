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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>YOPY — Sudoku // No Game No Life // HOYOLAB // MATRIX</title>
    <!-- Google Fonts & GSAP -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;800;900&family=Poppins:wght@300;400;600;700;800&family=Press+Start+2P&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            user-select: none; /* smooth UI, but inputs remain selectable */
        }

        body {
            font-family: 'Poppins', 'Orbitron', sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at 20% 30%, #0a0f1a, #03050b);
            overflow-x: hidden;
            color: #e0eaff;
            position: relative;
        }

        /* ===== MATRIX RAIN CANVAS (background) ===== */
        #matrix-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.32;
            filter: blur(0.4px);
        }

        /* ===== ANIME / HOYOLAB GLOW & GEOMETRIC OVERLAY ===== */
        .anime-overlay {
            position: fixed;
            inset: 0;
            background: repeating-linear-gradient(45deg, rgba(255, 68, 204, 0.05) 0px, rgba(255, 68, 204, 0.05) 2px, transparent 2px, transparent 8px),
                        repeating-linear-gradient(135deg, rgba(0, 255, 255, 0.04) 0px, rgba(0, 255, 255, 0.04) 1px, transparent 1px, transparent 12px);
            pointer-events: none;
            z-index: 1;
        }

        /* floating particles (No Game No Life sparkling) */
        .floating-sparkle {
            position: fixed;
            background: radial-gradient(circle, #ff44cc, #ffaa44);
            border-radius: 50%;
            filter: blur(3px);
            opacity: 0.3;
            pointer-events: none;
            z-index: 1;
            animation: floatGlow 12s infinite alternate;
        }

        @keyframes floatGlow {
            0% { transform: translate(0, 0) scale(1); opacity: 0.2; }
            100% { transform: translate(30px, -40px) scale(1.5); opacity: 0.5; }
        }

        /* ===== TOPBAR (HOYOLAB GLASS) ===== */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 28px;
            background: rgba(5, 10, 20, 0.65);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0 8px 20px rgba(0,0,0,0.5), 0 0 12px rgba(0, 255, 255, 0.2);
        }
        .topbar-logo {
            font-family: 'Press Start 2P', monospace;
            font-size: 1.7rem;
            background: linear-gradient(135deg, #ff44cc, #00e0ff, #aaff33);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 6px #00ffff88;
            letter-spacing: 2px;
        }
        .topbar-center {
            display: flex;
            gap: 20px;
        }
        .hud-pill {
            background: rgba(0, 20, 30, 0.7);
            border: 1px solid #0ff;
            border-radius: 40px;
            padding: 6px 18px;
            font-family: 'Orbitron', monospace;
            font-weight: 800;
            font-size: 1.2rem;
            backdrop-filter: blur(4px);
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .hud-pill span:first-child { font-size: 1rem; color: #0ff; text-shadow: 0 0 2px cyan; }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .buddy-avatar {
            width: 44px;
            height: 44px;
            background: linear-gradient(145deg, #ff44cc, #aa22ff);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            box-shadow: 0 0 12px #ff44cc;
            transition: all 0.3s ease;
        }
        .btn-back {
            font-family: 'Orbitron', monospace;
            background: transparent;
            border: 1.5px solid #0ff;
            color: #0ff;
            padding: 8px 20px;
            border-radius: 40px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.2s;
            backdrop-filter: blur(5px);
        }
        .btn-back:hover {
            background: #0ff;
            color: #000;
            box-shadow: 0 0 18px cyan;
            transform: scale(0.96);
        }

        /* ===== DIFFICULTY SCREEN ===== */
        #screen-difficulty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 80px);
            position: relative;
            z-index: 12;
            gap: 32px;
            padding: 30px 20px;
            text-align: center;
        }
        #screen-difficulty h1 {
            font-family: 'Press Start 2P', monospace;
            font-size: 3rem;
            background: linear-gradient(135deg, #ff44cc, #ffcc44, #0ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 18px magenta;
            letter-spacing: 2px;
        }
        .subtitle {
            font-size: 1rem;
            color: #aaddff;
            background: rgba(0,0,0,0.5);
            padding: 6px 18px;
            border-radius: 40px;
            backdrop-filter: blur(5px);
        }
        .difficulty-cards {
            display: flex;
            gap: 28px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .diff-card {
            background: rgba(10, 20, 35, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 24px 22px;
            text-align: center;
            cursor: pointer;
            border: 1px solid rgba(0, 255, 255, 0.5);
            transition: 0.25s;
            min-width: 170px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
        }
        .diff-card.selected {
            border: 2px solid #ff44cc;
            box-shadow: 0 0 28px #ff44cc, inset 0 0 8px #ff44cc;
            background: rgba(255, 68, 204, 0.2);
        }
        .diff-icon { font-size: 3rem; filter: drop-shadow(0 0 5px cyan); }
        .diff-name {
            font-family: 'Orbitron', monospace;
            font-weight: 800;
            font-size: 1.7rem;
            background: linear-gradient(145deg, #ffcc44, #0ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .diff-badge {
            margin-top: 12px;
            background: #00aaff30;
            border-radius: 60px;
            padding: 5px 12px;
            font-size: 0.75rem;
            font-weight: bold;
            border: 1px solid #0ff;
            display: inline-block;
        }
        .btn-start {
            font-family: 'Press Start 2P', monospace;
            background: linear-gradient(95deg, #ff44cc, #aa22ff);
            border: none;
            padding: 16px 48px;
            font-size: 1.4rem;
            border-radius: 60px;
            color: white;
            cursor: pointer;
            box-shadow: 0 0 20px #ff44cc;
            transition: 0.2s;
        }
        .btn-start:hover {
            transform: translateY(-4px);
            box-shadow: 0 0 34px #ff66ee;
        }

        /* ===== GAME SCREEN (Neon Matrix Sudoku) ===== */
        #screen-game {
            display: none;
            flex-direction: column;
            align-items: center;
            padding: 20px 16px 40px;
            z-index: 12;
            position: relative;
            gap: 18px;
        }
        #error-badge {
            font-family: 'Orbitron', monospace;
            font-weight: bold;
            background: #000000aa;
            backdrop-filter: blur(8px);
            padding: 8px 24px;
            border-radius: 40px;
            border-left: 4px solid #ff3366;
            font-size: 1rem;
        }
        #sudoku-wrap {
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(4px);
            border-radius: 32px;
            padding: 18px;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.4), inset 0 0 6px rgba(0,255,255,0.3);
            border: 1px solid #0ff;
        }
        #sudoku-board {
            display: grid;
            grid-template-columns: repeat(9, 1fr);
            background: #03070f;
            border: 2px solid #0ff;
            border-radius: 8px;
            overflow: hidden;
        }
        .cell {
            width: 50px;
            height: 50px;
            position: relative;
            border-right: 1px solid #2c6a8a;
            border-bottom: 1px solid #2c6a8a;
        }
        .cell.box-right { border-right: 2.5px solid #0ff; }
        .cell.box-bottom { border-bottom: 2.5px solid #0ff; }
        .cell input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            text-align: center;
            font-family: 'Orbitron', monospace;
            font-size: 1.4rem;
            font-weight: 700;
            background: #0b1018;
            color: #0fefef;
            transition: 0.12s linear;
            cursor: text;
        }
        .cell input:focus {
            background: #1a2538;
            box-shadow: inset 0 0 0 2px cyan;
            color: #fff;
        }
        .cell input[readonly] {
            background: #0a0f1a;
            color: #c0f0ff;
            font-weight: 800;
            text-shadow: 0 0 2px #0ff;
        }
        .cell input.error {
            background: #ff336630;
            color: #ff8899;
            box-shadow: inset 0 0 0 1px #ff3366;
        }
        .cell input.tentative {
            background: #ffaa3330;
            color: #ffcc66;
        }
        .cell input.solved {
            background: #44ffaa20;
            color: #88ffcc;
            text-shadow: 0 0 2px #0f0;
        }
        .game-controls {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .ctrl-btn {
            font-family: 'Orbitron', monospace;
            font-weight: bold;
            border: none;
            border-radius: 60px;
            padding: 10px 28px;
            font-size: 1rem;
            cursor: pointer;
            background: rgba(0, 20, 35, 0.8);
            backdrop-filter: blur(6px);
            border: 1px solid cyan;
            color: cyan;
            transition: 0.2s;
        }
        .ctrl-btn.primary {
            background: linear-gradient(115deg, #ff44cc, #aa22ff);
            border: none;
            color: white;
            box-shadow: 0 0 12px #ff44aa;
        }
        .ctrl-btn.warning {
            border-color: #ffaa44;
            color: #ffaa44;
        }
        .ctrl-btn:hover {
            transform: translateY(-3px);
            filter: brightness(1.2);
            box-shadow: 0 6px 16px rgba(0,255,255,0.3);
        }
        #hint-bubble {
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(12px);
            border-left: 5px solid #0ff;
            border-radius: 20px;
            padding: 14px 20px;
            font-size: 0.85rem;
            color: #ccf;
            max-width: 380px;
            font-family: 'Poppins', monospace;
            box-shadow: 0 0 28px #0ff4;
        }
        .cell input.hint-highlight {
            background: #aa44ff60 !important;
            outline: 2px solid cyan;
            animation: glitchPulse 0.8s infinite alternate;
        }
        @keyframes glitchPulse {
            0% { box-shadow: 0 0 0 0 cyan; }
            100% { box-shadow: 0 0 0 4px rgba(0,255,255,0.5); }
        }
        /* group-complete celebration */
        .cell.group-complete input {
            background: #44ffaa40 !important;
            color: #ccffdd !important;
            text-shadow: 0 0 4px #0f0;
        }
        .cell.group-complete::after {
            content: '✓';
            position: absolute;
            top: 2px;
            right: 3px;
            font-size: 12px;
            color: #0ff;
            font-weight: bold;
            opacity: 0;
            animation: lockGlow 0.5s forwards;
        }
        @keyframes lockGlow {
            0% { opacity: 0; transform: scale(0); }
            100% { opacity: 1; transform: scale(1.2); }
        }
        /* result overlay */
        #result-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(16px);
            z-index: 200;
            align-items: center;
            justify-content: center;
            text-align: center;
            flex-direction: column;
            gap: 20px;
            border: 2px solid cyan;
            box-shadow: inset 0 0 60px #0ff2;
        }
        #result-overlay.show {
            display: flex;
        }
        .result-emoji { font-size: 80px; filter: drop-shadow(0 0 12px gold);}
        .result-title { font-family: 'Press Start 2P', cursive; font-size: 2rem; color: #ff44cc; text-shadow: 0 0 8px #0ff; }
        .result-score { font-size: 2rem; font-family: 'Orbitron'; color: #0ff; }
        .result-btns { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; }
        .btn-play-again, .btn-menu-out {
            font-family: 'Orbitron', monospace;
            padding: 12px 34px;
            border-radius: 60px;
            background: linear-gradient(135deg, #ff44cc, #8f44ff);
            border: none;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-menu-out { background: #222; border: 1px solid cyan; color: cyan; }
        @media (max-width: 520px) {
            .cell { width: 38px; height: 38px; }
            .cell input { font-size: 1rem; }
            .topbar-logo { font-size: 1.2rem; }
            .hud-pill { font-size: 0.8rem; padding: 2px 12px; }
        }
        .submitting-badge {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: black;
            padding: 6px 18px;
            border-radius: 40px;
            font-family: monospace;
            border-left: 4px solid cyan;
            z-index: 300;
            display: none;
        }
        .submitting-badge.show {
            display: block;
        }
    </style>
</head>
<body>
<canvas id="matrix-canvas"></canvas>
<div class="anime-overlay"></div>
<div id="floating-sparkles"></div>

<div class="topbar">
    <div class="topbar-logo">◢ YOPY // ΣUDOKU</div>
    <div class="topbar-center">
        <div class="hud-pill"><span>⏣</span><span id="hud-timer">00:00</span></div>
        <div class="hud-pill"><span>⚡SCORE</span><span id="hud-score-top">0</span></div>
    </div>
    <div class="topbar-right">
    <div class="buddy-avatar" id="buddy-avatar"></div>
    <span><?= $nickname ?></span>
    <a href="../game-menu/menu.php" class="btn-back">⌂ EXIT</a>
</div>
</div>

<!-- DIFFICULTY -->
<div id="screen-difficulty">
    <h1>✦ NO GAME NO LIFE ✦</h1>
    <div class="subtitle">〄 // MATRIX GRID //  〄</div>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">EASY</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">⚡</div>
            <div class="diff-name">MEDIUM</div>
            <div class="diff-badge">×15 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💠</div>
            <div class="diff-name">HARD</div>
            <div class="diff-badge">×20 pts</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">▶ ENTER THE GRID ◀</button>
</div>

<!-- GAME SCREEN -->
<div id="screen-game">
    <div id="error-badge">❌ MISTAKES: <span id="mistake-count">0</span> / <span id="mistake-max">3</span></div>
    <div id="sudoku-wrap"><div id="sudoku-board"></div></div>
    <div class="game-controls">
        <button class="ctrl-btn primary" id="btn-new-puzzle" onclick="newPuzzle()">🌀 NEW PUZZLE</button>
        <button class="ctrl-btn warning" id="btn-hint" onclick="useHint()">🤖 AI HINT</button>
        <button class="ctrl-btn secondary" id="btn-solve" onclick="autoSolve()">◉ SOLVE</button>
    </div>
    <div id="hint-bubble"><span class="hint-close" onclick="dismissHint()">✕</span><div class="hint-technique" id="hint-technique-label"></div><span id="hint-text"></span></div>
</div>
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🏆</div>
    <div class="result-title" id="result-title">SOLVED!</div>
    <div class="result-score" id="result-score-display">SCORE: 0</div>
    <div class="result-btns"><button class="btn-play-again" onclick="resetToMenu()">PLAY AGAIN</button><button class="btn-menu-out" onclick="goMenu()">MENU</button></div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ SAVING SCORE...</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
    // ---- PHP SESSION ----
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


    // ---- 1. CONSTANTS & PHP DATA ----
    // We bring the PHP variables into JS first
    const PHP_SESSION_ID = "<?= $sessionId ?>"; 
    const GAME_ID = 13; // Set this to your specific Game ID (e.g., REQ-13)

    const DIFF_CONFIG = {
        easy:   { flashMs: 750, pauseMs: 350, mult: 10, label: 'easy', maxMistakes: 5 },
        medium: { flashMs: 550, pauseMs: 280, mult: 15, label: 'medium', maxMistakes: 4 },
        hard:   { flashMs: 380, pauseMs: 220, mult: 20, label: 'hard', maxMistakes: 3 }
    };

    const PUZZLES = {
        easy: ['083007060910002748207100000190000030652800070004001500501046007840709300729000006','940168050750230069200000000510700306307490500824356000000800100090013000070009602','700205916008106700100034020806050201005007000204018503000940002092000157000002609'],
        medium: ['006800002980600300003095000007049506050000000094000087065000871100004000000780050','003040016070000000200000008004650020050021000000000300902160007007230590015470800','000005000010000030000762050080620010603190000000004000100937680067000004390806700'],
        hard: ['601008003027000009000000604200804000003000060059000020000000001590070000070086000','004000000000950140000003000030084020127000800008009500400107060900500300000000008','035000102960300500010500000100000004000670000690020005000800000050000007400000680']
    };

    // ---- 2. MUTABLE GLOBALS (Declared at the top to avoid initialization errors) ----
    let difficulty      = 'easy';
    let currentPuzzle   = '';
    let solution        = [];
    let mistakes        = 0;
    let hintsUsed       = 0;
    let elapsed         = 0;
    let timerInterval   = null;
    let gameEnded       = false;
    let serverSessionId = PHP_SESSION_ID;
    let collector       = null;
    let gameState       = 'INIT'; // Initialized here so functions can see it
    
    const completedGroups = { rows: new Set(), cols: new Set(), boxes: new Set() };

    // ---- 3. FUNCTIONS ----
    function selectDiff(el, diff) { 
        document.querySelectorAll('.diff-card').forEach(c=>c.classList.remove('selected')); 
        el.classList.add('selected'); 
        difficulty = diff; 
    }
    
    async function startGame() {
        if(gameState !== 'INIT') return;
        // ... (rest of your existing startGame function)
        try { 
            const res = await fetch(`../../../games/sudoku_pro/sudoku_pro_backend.php?action=start`, { method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({difficulty}) }); 
            const d=await res.json(); 
            if(d.status==='success') serverSessionId=d.data.session_id; 
        } catch(e){}
        gameState='STARTED';
        collector = (typeof BehaviorCollector !== 'undefined') ? new BehaviorCollector(GAME_ID) : { record:()=>{}, flush:async()=>{} };
        gsap.to('#screen-difficulty', { duration:0.5, opacity:0, scale:0.9, onComplete:()=>{ 
            document.getElementById('screen-difficulty').style.display='none'; 
            document.getElementById('screen-game').style.display='flex'; 
            gsap.fromTo('#screen-game',{opacity:0,y:40},{duration:0.7,opacity:1,y:0, ease:"backOut"}); 
        } });
        loadPuzzle();
        gameState = 'PLAYING';
        gameEnded = false;
    }
    
    function loadPuzzle() {
        const pool = PUZZLES[difficulty];
        currentPuzzle = pool[Math.floor(Math.random() * pool.length)];
        mistakes=0; hintsUsed=0; autoSolved=false;
        dismissHint(); resetCompletedGroups();
        document.getElementById('mistake-count').textContent='0'; 
        document.getElementById('mistake-max').textContent=DIFF_CONFIG[difficulty].maxMistakes;
        let board = puzzleStringToBoard(currentPuzzle);
        solution = JSON.parse(JSON.stringify(board));
        solveSudoku(solution);
        buildBoard(board);
        startTimer();
        gsap.fromTo('#sudoku-wrap', {scale:0.95, opacity:0}, {duration:0.6, scale:1, opacity:1, ease:"elastic.out(1,0.5)"});
    }
    
    function buildBoard(board) {
        const el = document.getElementById('sudoku-board'); el.innerHTML='';
        for(let r=0;r<9;r++) for(let c=0;c<9;c++) {
            const cell=document.createElement('div'); cell.classList.add('cell');
            if(c===2||c===5) cell.classList.add('box-right'); if(r===2||r===5) cell.classList.add('box-bottom');
            const inp=document.createElement('input'); inp.type='text'; inp.maxLength=1; inp.dataset.row=r; inp.dataset.col=c;
            const val=board[r][c];
            if(val!==0){ inp.value=val; inp.readOnly=true; }
            else { inp.addEventListener('input',onCellInput); inp.addEventListener('keydown',onCellKeydown); }
            cell.appendChild(inp); el.appendChild(cell);
        }
    }
    
    function getBoardState() { let b=Array(9).fill().map(()=>Array(9).fill(0)); document.querySelectorAll('#sudoku-board input').forEach(inp=>{ let v=parseInt(inp.value); if(v>=1&&v<=9) b[parseInt(inp.dataset.row)][parseInt(inp.dataset.col)]=v; }); return b; }
    
    function hasConflict(num,r,c) {
        const inputs = document.querySelectorAll('#sudoku-board input');
        for(let i=0;i<9;i++){ if(i!==c && parseInt(inputs[r*9+i].value)===num) return true; if(i!==r && parseInt(inputs[i*9+c].value)===num) return true; }
        const br=Math.floor(r/3)*3, bc=Math.floor(c/3)*3;
        for(let i=br;i<br+3;i++) for(let j=bc;j<bc+3;j++) if((i!==r||j!==c) && parseInt(inputs[i*9+j].value)===num) return true;
        return false;
    }
    
    function revalidateBoard() { 
        document.querySelectorAll('#sudoku-board input').forEach(inp=>{ 
            if(inp.readOnly) return; 
            let v=inp.value; 
            if(!v){ inp.classList.remove('error','tentative'); return; } 
            let num=parseInt(v), r=parseInt(inp.dataset.row), c=parseInt(inp.dataset.col); 
            if(hasConflict(num,r,c)){ inp.classList.add('error'); inp.classList.remove('tentative'); } 
            else if(num!==solution[r][c]){ inp.classList.add('tentative'); inp.classList.remove('error'); } 
            else { inp.classList.remove('error','tentative'); } 
        }); 
    }
    
    // Lock all editable cells (makes them read-only)
    function lockBoard() {
        document.querySelectorAll('#sudoku-board input').forEach(inp => {
            if (!inp.readOnly) {
                inp.readOnly = true;
                inp.classList.remove('error', 'tentative');
            }
        });
    }
    
    function onCellInput(e) {
        // Immediately block if game is over or mistakes already at max
        if(gameState !== 'PLAYING') return;
        const maxMistakes = DIFF_CONFIG[difficulty].maxMistakes;
        if (mistakes >= maxMistakes && !gameEnded) {
            endGame(false);
            return;
        }
        
        let inp=e.target, r=parseInt(inp.dataset.row), c=parseInt(inp.dataset.col);
        let val=inp.value.replace(/[^1-9]/g,''); inp.value=val;
        if(!val){
            inp.classList.remove('error','tentative'); inp.dataset.wrong=''; 
            revalidateBoard(); 
            return;
        }
        let num=parseInt(val);
        // Check for rule conflict (duplicate in row/col/box)
        if(hasConflict(num, r, c)){
            if(!inp.dataset.wrong){ 
                inp.dataset.wrong='1'; 
                mistakes++; 
                document.getElementById('mistake-count').textContent=mistakes; 
                collector?.record('errors',1); 
                // Check after increment
                if(mistakes >= maxMistakes){
                    endGame(false);
                    return;
                }
            }
            inp.classList.add('error');
        } else {
            // No rule conflict
            if(num === solution[r][c]){
                // Correct answer: lock it
                inp.classList.remove('error','tentative');
                inp.dataset.wrong='';
                inp.readOnly = true;
                checkCompletedGroups();
                checkWin();
            } else {
                // Wrong but no conflict → tentative (amber)
                inp.classList.add('tentative');
                inp.classList.remove('error');
                inp.dataset.wrong='';
                revalidateBoard();
                checkWin();   // still need to check if this was the last cell (but it's wrong, so won't win)
            }
        }
    }
    
    function onCellKeydown(e) { 
        const dirs={ArrowUp:[-1,0],ArrowDown:[1,0],ArrowLeft:[0,-1],ArrowRight:[0,1]}; 
        if(!dirs[e.key]) return; 
        e.preventDefault(); 
        let r=parseInt(e.target.dataset.row), c=parseInt(e.target.dataset.col), [dr,dc]=dirs[e.key]; 
        let nr=r+dr, nc=c+dc; 
        if(nr>=0&&nr<9&&nc>=0&&nc<9){ 
            let next=document.querySelector(`input[data-row="${nr}"][data-col="${nc}"]`); 
            if(next && !next.readOnly) next.focus(); 
        } 
    }
    
    function getCandidates(board,r,c){ 
        if(board[r][c]!==0) return []; 
        let used=new Set(); 
        for(let i=0;i<9;i++){ used.add(board[r][i]); used.add(board[i][c]); } 
        let br=Math.floor(r/3)*3,bc=Math.floor(c/3)*3; 
        for(let i=br;i<br+3;i++)for(let j=bc;j<bc+3;j++) used.add(board[i][j]); 
        let cands=[]; 
        for(let n=1;n<=9;n++) if(!used.has(n)) cands.push(n); 
        return cands; 
    }
    
    function findAIHint() {
        let board=getBoardState();
        // Naked Single
        for(let r=0;r<9;r++) for(let c=0;c<9;c++) if(board[r][c]===0){ let cands=getCandidates(board,r,c); if(cands.length===1) return {r,c,value:cands[0],technique:'Naked Single',message:`Only ${cands[0]} fits here.`}; }
        // Hidden Single (row)
        for(let r=0;r<9;r++) for(let n=1;n<=9;n++){ let cols=[]; for(let c=0;c<9;c++) if(board[r][c]===0 && getCandidates(board,r,c).includes(n)) cols.push(c); if(cols.length===1) return {r,c:cols[0],value:n,technique:'Hidden Single (row)',message:`Digit ${n} must be in column ${cols[0]+1}.`}; }
        // Hidden Single (col)
        for(let c=0;c<9;c++) for(let n=1;n<=9;n++){ let rows=[]; for(let r=0;r<9;r++) if(board[r][c]===0 && getCandidates(board,r,c).includes(n)) rows.push(r); if(rows.length===1) return {r:rows[0],c,value:n,technique:'Hidden Single (col)',message:`Digit ${n} belongs to row ${rows[0]+1}.`}; }
        // Hidden Single (box)
        for(let br=0;br<3;br++) for(let bc=0;bc<3;bc++) for(let n=1;n<=9;n++){ let pos=[]; for(let i=br*3;i<br*3+3;i++) for(let j=bc*3;j<bc*3+3;j++) if(board[i][j]===0 && getCandidates(board,i,j).includes(n)) pos.push([i,j]); if(pos.length===1) return {r:pos[0][0],c:pos[0][1],value:n,technique:'Hidden Single (box)',message:`Only cell (${pos[0][0]+1},${pos[0][1]+1}) can hold ${n}.`}; }
        // Fallback
        let bestR=-1,bestC=-1,best=10; for(let r=0;r<9;r++) for(let c=0;c<9;c++) if(board[r][c]===0){ let l=getCandidates(board,r,c).length; if(l<best){ best=l; bestR=r; bestC=c; } } 
        if(bestR!==-1) return {r:bestR,c:bestC,value:solution[bestR][bestC],technique:'Advanced Logic',message:`Best deduction: put ${solution[bestR][bestC]}.`}; 
        return null;
    }
    
    function useHint(){ 
        if(gameState!=='PLAYING') return; 
        // also check mistakes limit before giving hint
        if(mistakes >= DIFF_CONFIG[difficulty].maxMistakes) return;
        dismissHint(); 
        let hint=findAIHint(); 
        if(!hint) return; 
        let inp=document.querySelector(`input[data-row="${hint.r}"][data-col="${hint.c}"]`); 
        if(!inp||inp.readOnly) return; 
        inp.classList.add('hint-highlight'); 
        inp.scrollIntoView({behavior:'smooth',block:'center'}); 
        document.getElementById('hint-technique-label').innerHTML=hint.technique; 
        document.getElementById('hint-text').innerHTML=hint.message; 
        document.getElementById('hint-bubble').classList.add('show'); 
        gsap.fromTo('#hint-bubble',{opacity:0,y:10},{duration:0.4,opacity:1,y:0}); 
        setTimeout(()=>{ 
            inp.classList.remove('hint-highlight'); 
            inp.value=hint.value; 
            inp.readOnly=true; 
            inp.classList.add('solved'); 
            inp.classList.remove('error'); 
            hintsUsed++; 
            collector?.record('hints',1); 
            revalidateBoard(); 
            checkCompletedGroups(); 
            checkWin(); 
        },800); 
    }
    
    function dismissHint(){ document.getElementById('hint-bubble').classList.remove('show'); document.querySelectorAll('.hint-highlight').forEach(el=>el.classList.remove('hint-highlight')); }
    
    function autoSolve(){ 
        if(gameState!=='PLAYING') return; 
        autoSolved=true; 
        document.querySelectorAll('#sudoku-board input').forEach(inp=>{ 
            if(!inp.readOnly){ 
                let r=parseInt(inp.dataset.row),c=parseInt(inp.dataset.col); 
                inp.value=solution[r][c]; 
                inp.readOnly=true; 
                inp.classList.add('solved'); 
            } 
        }); 
        stopTimer(); 
        gameState='DONE'; 
        gsap.to('#sudoku-wrap',{duration:0.3,scale:1.02,repeat:2,yoyo:true}); 
        setTimeout(()=>{ 
            document.getElementById('result-emoji').textContent='🤖'; 
            document.getElementById('result-title').textContent='AUTO-SOLVED'; 
            document.getElementById('result-score-display').textContent='Score: 0'; 
            document.getElementById('result-overlay').classList.add('show'); 
        },400); 
    }
    
    function getCell(r,c){ return document.querySelector(`#sudoku-board input[data-row="${r}"][data-col="${c}"]`)?.parentElement; }
    function flashGroup(cells){ cells.forEach(([r,c],idx)=>{ let cell=getCell(r,c); if(cell){ cell.classList.remove('group-complete'); void cell.offsetWidth; cell.classList.add('group-complete'); if(idx>0) cell.classList.add(`flash-delay-${Math.min(idx,8)}`); } }); }
    
    function checkCompletedGroups(){
        for(let r=0;r<9;r++) if(!completedGroups.rows.has(r)){ let correct=true; for(let c=0;c<9;c++){ let inp=document.querySelector(`input[data-row="${r}"][data-col="${c}"]`); if(!inp||parseInt(inp.value)!==solution[r][c]){correct=false;break;} } if(correct){ completedGroups.rows.add(r); flashGroup(Array.from({length:9},(_,c)=>[r,c])); } }
        for(let c=0;c<9;c++) if(!completedGroups.cols.has(c)){ let correct=true; for(let r=0;r<9;r++){ let inp=document.querySelector(`input[data-row="${r}"][data-col="${c}"]`); if(!inp||parseInt(inp.value)!==solution[r][c]){correct=false;break;} } if(correct){ completedGroups.cols.add(c); flashGroup(Array.from({length:9},(_,r)=>[r,c])); } }
        for(let br=0;br<3;br++) for(let bc=0;bc<3;bc++){ let key=br*3+bc; if(!completedGroups.boxes.has(key)){ let cells=[]; for(let i=br*3;i<br*3+3;i++) for(let j=bc*3;j<bc*3+3;j++) cells.push([i,j]); let correct=cells.every(([r,c])=>{ let inp=document.querySelector(`input[data-row="${r}"][data-col="${c}"]`); return inp&&parseInt(inp.value)===solution[r][c]; }); if(correct){ completedGroups.boxes.add(key); flashGroup(cells); } } }
    }
    
    function resetCompletedGroups(){ completedGroups.rows.clear(); completedGroups.cols.clear(); completedGroups.boxes.clear(); document.querySelectorAll('.cell.group-complete').forEach(c=>c.classList.remove('group-complete')); }
    
    function checkWin(){ 
        if(gameState !== 'PLAYING') return;
        let all = true;
        const inputs = document.querySelectorAll('#sudoku-board input');
        for(let inp of inputs){
            let r = parseInt(inp.dataset.row), c = parseInt(inp.dataset.col);
            if(parseInt(inp.value) !== solution[r][c]){ all = false; break; }
        }
        if(all) endGame(true);
    }
    
    function calcScore(){ 
        let cfg=DIFF_CONFIG[difficulty]; 
        let base=1000; 
        let penalty=Math.floor(elapsed/10)+(hintsUsed*20)+(mistakes*15); 
        return Math.max(0,Math.round((base-penalty)*cfg.mult/10)); 
    }
    
    async function endGame(won){ 
        if(gameEnded) return;
        gameEnded = true;
        if(gameState !== 'PLAYING') return;
        gameState = 'DONE';
        stopTimer(); 
        if(collector) await collector.flush(); 
        let score=won?calcScore():0; 
        let cfg=DIFF_CONFIG[difficulty]; 
        document.getElementById('hud-score-top').textContent=score; 
        if(won){
            document.getElementById('result-emoji').textContent='🏆'; 
            document.getElementById('result-title').textContent='SOLVED!';
        } else {
            document.getElementById('result-emoji').textContent='💀'; 
            document.getElementById('result-title').textContent='YOU LOSE';
        }
        document.getElementById('result-score-display').textContent=`SCORE: ${score}`; 
        document.getElementById('result-overlay').classList.add('show'); 
        // Lock the board to prevent any further input
        lockBoard();
        if(won) await submitScore(score,Math.max(3,elapsed)); 
    }
    
    async function submitScore(points,completionTime){ 
        let badge=document.getElementById('submitting-badge'); 
        badge.classList.add('show'); 
        try{ 
            await fetch(`../../../games/sudoku_pro/sudoku_pro_backend.php?action=score`,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({session_id:serverSessionId,points,completion_time:completionTime,difficulty})}); 
        }catch(e){} 
        finally{ badge.classList.remove('show'); } 
    }
    
    function resetToMenu(){ 
        document.getElementById('result-overlay').classList.remove('show'); 
        document.getElementById('screen-game').style.display='none'; 
        document.getElementById('screen-difficulty').style.display='flex'; 
        gameState='INIT'; 
        gameEnded=false;
        stopTimer(); elapsed=0; 
        document.getElementById('hud-timer').textContent='00:00'; 
        document.getElementById('hud-score-top').textContent='0'; 
        gsap.fromTo('#screen-difficulty',{opacity:0,scale:0.95},{duration:0.5,opacity:1,scale:1}); 
    }
    function goMenu(){ window.location.href='../game-menu/menu.php'; }
    
    function startTimer(){ stopTimer(); elapsed=0; timerInterval=setInterval(()=>{ elapsed++; document.getElementById('hud-timer').textContent=formatTime(elapsed); },1000); }
    function stopTimer(){ if(timerInterval) clearInterval(timerInterval); }
    function formatTime(s){ return `${Math.floor(s/60).toString().padStart(2,'0')}:${(s%60).toString().padStart(2,'0')}`; }
    function puzzleStringToBoard(str){ let b=[]; for(let i=0;i<9;i++){ b.push([]); for(let j=0;j<9;j++) b[i].push(parseInt(str[i*9+j])); } return b; }
    function solveSudoku(board){ 
        let findEmpty=()=>{ for(let i=0;i<9;i++)for(let j=0;j<9;j++)if(board[i][j]===0)return[i,j]; return null; }; 
        let isValid=(num,r,c)=>{ 
            for(let i=0;i<9;i++){ if(board[r][i]===num&&i!==c)return false; if(board[i][c]===num&&i!==r)return false; } 
            let br=Math.floor(r/3)*3,bc=Math.floor(c/3)*3; 
            for(let i=br;i<br+3;i++)for(let j=bc;j<bc+3;j++)if(board[i][j]===num&&!(i===r&&j===c))return false; 
            return true; 
        }; 
        let solver=()=>{ let pos=findEmpty(); if(!pos)return true; let[r,c]=pos; for(let n=1;n<=9;n++){ if(isValid(n,r,c)){ board[r][c]=n; if(solver())return true; board[r][c]=0; } } return false; }; 
        return solver(); 
    }
    function newPuzzle(){ 
        if(gameState !== 'PLAYING' && gameState !== 'DONE') return;
        stopTimer(); 
        loadPuzzle(); 
        gameState='PLAYING'; 
        gameEnded=false;
        document.getElementById('hud-score-top').textContent='0'; 
        gsap.fromTo('#sudoku-board',{scale:0.98},{duration:0.3,scale:1}); 
    }

    // Matrix rain canvas
    const canvas = document.getElementById('matrix-canvas');
    const ctx = canvas.getContext('2d');
    let chars = "01アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン";
    let fontSize = 16, columns, drops = [];
    function resizeMatrix(){ canvas.width = window.innerWidth; canvas.height = window.innerHeight; columns = Math.floor(canvas.width/fontSize); drops = Array(columns).fill(1); }
    function drawMatrix(){ ctx.fillStyle = 'rgba(0, 3, 8, 0.05)'; ctx.fillRect(0,0,canvas.width,canvas.height); ctx.fillStyle = '#0f8'; ctx.font = `${fontSize}px 'Monaco', monospace`; for(let i=0;i<drops.length;i++){ let text = chars[Math.floor(Math.random()*chars.length)]; ctx.fillText(text, i*fontSize, drops[i]*fontSize); if(drops[i]*fontSize > canvas.height && Math.random() > 0.975) drops[i]=0; drops[i]++; } }
    window.addEventListener('resize',()=>{ resizeMatrix(); }); resizeMatrix(); setInterval(drawMatrix, 55);
    // floating sparkles
    for(let i=0;i<28;i++){ let span=document.createElement('div'); span.classList.add('floating-sparkle'); let size=Math.random()*6+3; span.style.width=size+'px'; span.style.height=size+'px'; span.style.left=Math.random()*100+'%'; span.style.top=Math.random()*100+'%'; span.style.animationDelay=Math.random()*10+'s'; span.style.animationDuration=Math.random()*15+10+'s'; document.body.appendChild(span); }
    gsap.fromTo('.diff-card',{y:40,opacity:0},{duration:0.8,stagger:0.1,y:0,opacity:1,ease:"backOut"});
</script>
</body>
</html>