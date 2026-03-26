<?php
// views/child/games/hangman_quest.php
// YOPY Hangman Quest | Shadow Monarch Edition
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
    <title>YOPY — Shadow Word Quest</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=UnifrakturCook:wght@700&family=Cinzel:wght@400;700;900&family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        /* -------------------- RESET & DARK THEME -------------------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #03000c;
            min-height: 100vh;
            color: #f0eef7;
            overflow-x: hidden;
            position: relative;
        }

        /* Mystical Background Overlay */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.pexels.com/photos/956981/mist-forest-foggy-fog-956981.jpeg?auto=compress&cs=tinysrgb&w=1600') center/cover no-repeat fixed;
            filter: brightness(0.3) saturate(0.8) contrast(1.2);
            z-index: -2;
        }
        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 40%, rgba(20, 5, 40, 0.8), rgba(0, 0, 0, 0.95));
            z-index: -1;
        }

        /* Particle Canvas */
        #particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
        }

        /* ---------- Top Bar (Shadow System HUD) ---------- */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 28px;
            background: rgba(8, 4, 20, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 2px solid #c084fc;
            box-shadow: 0 0 20px rgba(192, 132, 252, 0.3);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-logo {
            font-family: 'UnifrakturCook', cursive;
            font-size: 28px;
            background: linear-gradient(135deg, #e9d5ff, #a855f7);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 8px rgba(168, 85, 247, 0.6);
        }

        .topbar-center {
            display: flex;
            gap: 18px;
        }

        .hud-pill {
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(4px);
            border-radius: 40px;
            padding: 6px 20px;
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 15px;
            color: #c084fc;
            border: 1px solid #a855f7;
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: 1px;
        }

        .hud-pill.timer.urgent {
            color: #f97316;
            border-color: #f97316;
            animation: pulse 0.8s infinite alternate;
        }

        @keyframes pulse {
            from { text-shadow: 0 0 2px #f97316; }
            to { text-shadow: 0 0 12px #f97316; }
        }

        .buddy-avatar {
            width: 42px;
            height: 42px;
            background: radial-gradient(circle at 30% 30%, #2d1b4e, #140c24);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            border: 1px solid #c084fc;
            box-shadow: 0 0 15px rgba(192, 132, 252, 0.4);
            transition: transform 0.3s;
        }

        .btn-back {
            font-family: 'Cinzel', serif;
            background: transparent;
            border: 1px solid #a855f7;
            padding: 6px 18px;
            border-radius: 40px;
            color: #c084fc;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-back:hover {
            background: rgba(168, 85, 247, 0.2);
            box-shadow: 0 0 12px #a855f7;
        }

        /* ---------- Difficulty Screen (The Calling) ---------- */
        #screen-difficulty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 70px);
            position: relative;
            z-index: 2;
            gap: 32px;
            padding: 30px 20px;
        }

        #screen-difficulty h1 {
            font-family: 'UnifrakturCook', cursive;
            font-size: 52px;
            background: linear-gradient(135deg, #f0eef7, #a855f7);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 20px #a855f7;
            letter-spacing: 4px;
        }

        .difficulty-cards {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .diff-card {
            background: rgba(8, 4, 20, 0.75);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 28px 20px;
            width: 180px;
            text-align: center;
            border: 1px solid #4c1d95;
            transition: all 0.4s;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .diff-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(192, 132, 252, 0.2), transparent);
            transition: left 0.6s;
        }
        .diff-card:hover::before {
            left: 100%;
        }

        .diff-card.selected {
            border: 2px solid #c084fc;
            box-shadow: 0 0 30px rgba(192, 132, 252, 0.5);
            transform: translateY(-8px);
        }

        .diff-icon {
            font-size: 46px;
            filter: drop-shadow(0 0 6px #a855f7);
        }

        .diff-name {
            font-family: 'Cinzel', serif;
            font-size: 24px;
            font-weight: 800;
            color: #e9d5ff;
            margin: 8px 0;
        }

        .diff-info {
            font-size: 12px;
            color: #aaa9c0;
        }

        .btn-start {
            font-family: 'Cinzel', serif;
            font-size: 24px;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            border: none;
            padding: 14px 48px;
            border-radius: 60px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }
        .btn-start:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(168, 85, 247, 0.5);
        }

        /* ---------- Game Screen ---------- */
        #screen-game {
            display: none;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .hangman-wrap {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 20px;
            border: 1px solid #a855f7;
            box-shadow: 0 0 30px rgba(168, 85, 247, 0.4);
        }

        #hangman-img {
            width: 160px;
            height: 160px;
            filter: drop-shadow(0 0 12px #a855f7);
        }

        .lives-hearts {
            display: flex;
            gap: 8px;
            font-size: 24px;
            margin-top: 8px;
        }

        .hint-box {
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            border-radius: 20px;
            padding: 16px 24px;
            border-left: 6px solid #c084fc;
            width: 100%;
            max-width: 480px;
            text-align: center;
        }

        .hint-label {
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #c084fc;
            font-weight: 700;
        }

        .hint-text {
            font-size: 16px;
            font-weight: 600;
            margin-top: 6px;
        }

        .category-badge {
            display: inline-block;
            background: rgba(192, 132, 252, 0.2);
            border-radius: 40px;
            padding: 4px 18px;
            font-size: 12px;
            font-weight: 800;
            margin-top: 10px;
            color: #e9d5ff;
        }

        /* Word Display */
        #word-display {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: center;
            margin: 10px 0;
        }

        .letter-slot {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .letter-char {
            font-family: 'Fredoka One', cursive;
            font-size: 36px;
            min-width: 44px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f0eef7;
            text-shadow: 0 0 6px #a855f7;
        }

        .letter-char.revealed {
            animation: runicReveal 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @keyframes runicReveal {
            0% { transform: scale(0) rotate(-10deg); opacity: 0; color: #c084fc; }
            100% { transform: scale(1) rotate(0deg); opacity: 1; }
        }

        .letter-char.hint-reveal {
            color: #facc15;
            text-shadow: 0 0 10px #facc15;
        }

        .letter-line {
            width: 36px;
            height: 3px;
            background: #a855f7;
            border-radius: 3px;
        }
        .letter-line.filled { background: #c084fc; box-shadow: 0 0 5px #c084fc; }
        .letter-line.hint-filled { background: #facc15; }

        #hint-msg {
            font-size: 13px;
            color: #facc15;
            font-weight: 700;
            min-height: 28px;
            text-align: center;
        }

        /* Keyboard */
        #keyboard {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            max-width: 500px;
        }

        .key-btn {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 18px;
            width: 48px;
            height: 48px;
            border: none;
            border-radius: 12px;
            background: rgba(0, 0, 0, 0.7);
            color: #c084fc;
            border: 1px solid #a855f7;
            cursor: pointer;
            transition: all 0.2s;
        }
        .key-btn:hover:not(:disabled) {
            background: #a855f7;
            color: black;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.4);
        }
        .key-btn.correct {
            background: #15803d;
            border-color: #4ade80;
            color: white;
        }
        .key-btn.wrong {
            background: #991b1b;
            border-color: #ef4444;
        }
        .key-btn.hinted {
            background: #ca8a04;
            border-color: #facc15;
            color: black;
        }

        /* Buttons */
        .ctrl-btns {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 8px;
        }
        .ctrl-btn {
            font-family: 'Cinzel', serif;
            font-size: 16px;
            padding: 10px 28px;
            border: none;
            border-radius: 60px;
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 700;
        }
        .ctrl-btn.primary {
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            color: white;
        }
        .ctrl-btn.hint-btn {
            background: linear-gradient(135deg, #ca8a04, #eab308);
            color: #0a0a0a;
        }
        .ctrl-btn.secondary {
            background: transparent;
            border: 1px solid #a855f7;
            color: #c084fc;
        }
        .ctrl-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
        }

        /* Result Overlay */
        #result-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(12px);
            z-index: 200;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        #result-overlay.show { display: flex; }
        .result-emoji { font-size: 80px; filter: drop-shadow(0 0 20px #c084fc); }
        .result-title { font-family: 'UnifrakturCook', cursive; font-size: 48px; color: #e9d5ff; }
        .result-word { font-family: 'Cinzel', serif; font-size: 32px; color: #facc15; margin: 10px 0; }
        .result-score { font-size: 28px; color: #c084fc; }
        .submitting-badge {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #0a0a1a;
            border-left: 4px solid #c084fc;
            padding: 10px 20px;
            border-radius: 12px;
            font-family: monospace;
            color: #c084fc;
        }
    </style>
</head>
<body>
<canvas id="particles"></canvas>

<div class="topbar">
    <div class="topbar-logo">✦ SHADOW WORD ✦</div>
    <div class="topbar-center">
        <div class="hud-pill timer" id="timer-pill"><span>⏳</span><span id="hud-timer">0s</span></div>
        <div class="hud-pill lives"><span>❤️</span><span id="hud-lives">6</span></div>
        <div class="hud-pill"><span>⚔️</span><span id="hud-score">0</span></div>
    </div>
    <div class="topbar-right" style="display: flex; align-items: center; gap: 15px;">
        <div class="topbar-buddy" style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 14px;"><?= $nickname ?></span>
            <div class="buddy-avatar" id="buddy-avatar">😊</div>
        </div>
        <a href="../game-menu/menu.php" class="btn-back">← Exit</a>
    </div>
</div>

<div id="screen-difficulty">
    <h1>Hangman Quest</h1>
    <p style="max-width: 500px;">Unveil the forgotten words. Each mistake darkens the abyss.</p>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌙</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Short words<br>8 lives</div>
            <div class="diff-badge" style="margin-top: 8px; background: #a855f7; border-radius: 20px; padding: 2px 12px;">×10</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Any length<br>6 lives</div>
            <div class="diff-badge" style="margin-top: 8px; background: #a855f7;">×20</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💀</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Long words<br>5 lives</div>
            <div class="diff-badge" style="margin-top: 8px; background: #a855f7;">×40</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">Enter the Abyss</button>
</div>

<div id="screen-game">
    <div class="hangman-wrap">
        <img id="hangman-img" src="../../../public/images/GAMES/hangman_quest/hangman-0.svg" draggable="false" alt="Hangman">
        <div class="lives-hearts" id="lives-hearts"></div>
    </div>
    <div class="hint-box">
        <div class="hint-label">✦ Whisper from the Void ✦</div>
        <div class="hint-text" id="hint-text">—</div>
        <div class="category-badge" id="category-badge">Category</div>
    </div>
    <div id="word-display"></div>
    <div id="hint-msg"></div>
    <div id="keyboard"></div>
    <div class="ctrl-btns">
        <button class="ctrl-btn hint-btn" id="hint-btn" onclick="useHint()">🔮 Reveal Rune</button>
        <button class="ctrl-btn primary"  onclick="newWord()">🌀 New Word</button>
        <button class="ctrl-btn secondary" onclick="resetToMenu()">Change Level</button>
    </div>
</div>

<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🏆</div>
    <div class="result-title" id="result-title">Victory</div>
    <div class="result-word" id="result-word"></div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div style="display: flex; gap: 20px; margin-top: 15px;">
        <button class="ctrl-btn primary" onclick="newWord()">Next Word</button>
        <button class="ctrl-btn secondary" onclick="resetToMenu()">Change Difficulty</button>
        <button class="ctrl-btn secondary" onclick="goMenu()">Exit to Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving progress...</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>
<script>
// Keep your existing PHP variables, wordList, DIFF_CONFIG, and game logic completely intact
// I'll embed the full working script with added GSAP animations

const GAME_ID    = 'hangman_quest';
const SESSION_ID = '<?= $sessionId ?>';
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


// Word list (same as before)
const wordList = [
    { word: 'guitar', hint: 'A musical instrument with strings.', category: 'Music' },
    { word: 'oxygen', hint: 'A colorless, odorless gas essential for life.', category: 'Science' },
    { word: 'mountain', hint: 'A large natural elevation of the Earth\'s surface.', category: 'Nature' },
    { word: 'painting', hint: 'An art form using colors on a surface.', category: 'Art' },
    { word: 'astronomy', hint: 'The scientific study of celestial objects.', category: 'Science' },
    { word: 'football', hint: 'A popular sport played with a round ball.', category: 'Sports' },
    { word: 'chocolate', hint: 'A sweet treat made from cocoa beans.', category: 'Food' },
    { word: 'butterfly', hint: 'An insect with colorful wings.', category: 'Nature' },
    { word: 'history', hint: 'The study of past events and human civilization.', category: 'Education' },
    { word: 'pizza', hint: 'A savory dish with a round, flattened base and toppings.', category: 'Food' },
    { word: 'jazz', hint: 'A genre of music known for improvisation.', category: 'Music' },
    { word: 'camera', hint: 'A device used to capture images or videos.', category: 'Tech' },
    { word: 'diamond', hint: 'A precious gemstone known for its brilliance.', category: 'Gems' },
    { word: 'adventure', hint: 'An exciting or daring experience.', category: 'Life' },
    { word: 'science', hint: 'The systematic study of the natural world.', category: 'Education' },
    { word: 'bicycle', hint: 'A human-powered vehicle with two wheels.', category: 'Transport' },
    { word: 'sunset', hint: 'The daily disappearance of the sun below the horizon.', category: 'Nature' },
    { word: 'coffee', hint: 'A popular caffeinated beverage from roasted beans.', category: 'Food' },
    { word: 'dance', hint: 'A rhythmic movement of the body, often to music.', category: 'Art' },
    { word: 'galaxy', hint: 'A vast system of stars held together by gravity.', category: 'Space' },
    { word: 'orchestra', hint: 'A large ensemble of musicians.', category: 'Music' },
    { word: 'volcano', hint: 'A mountain that can eject lava and ash.', category: 'Nature' },
    { word: 'novel', hint: 'A long work of fiction with a complex plot.', category: 'Books' },
    { word: 'sculpture', hint: 'A three-dimensional art form.', category: 'Art' },
    { word: 'symphony', hint: 'A long musical composition for a full orchestra.', category: 'Music' },
    { word: 'ballet', hint: 'A classical dance form with precise, graceful movements.', category: 'Art' },
    { word: 'astronaut', hint: 'A person trained to travel and work in space.', category: 'Space' },
    { word: 'waterfall', hint: 'A cascade of water falling from a height.', category: 'Nature' },
    { word: 'technology', hint: 'The application of scientific knowledge for practical use.', category: 'Tech' },
    { word: 'rainbow', hint: 'A colorful arc caused by light refraction in rain.', category: 'Nature' },
    { word: 'universe', hint: 'All existing matter, space, and time as a whole.', category: 'Space' },
    { word: 'piano', hint: 'A keyboard instrument where keys strike strings.', category: 'Music' },
    { word: 'vacation', hint: 'A period of time for rest and relaxation.', category: 'Life' },
    { word: 'theater', hint: 'A place where plays or movies are performed.', category: 'Art' },
    { word: 'language', hint: 'A system of communication using words.', category: 'Education' },
    { word: 'desert', hint: 'A barren land with little precipitation.', category: 'Nature' },
    { word: 'sunflower', hint: 'A tall plant with a large yellow flower head.', category: 'Nature' },
    { word: 'fantasy', hint: 'Imaginative fiction with magic and supernatural elements.', category: 'Books' },
    { word: 'telescope', hint: 'An optical instrument used to view distant objects in space.', category: 'Space' },
    { word: 'illusion', hint: 'A false perception or deceptive appearance.', category: 'Mind' },
    { word: 'moonlight', hint: 'The gentle light that comes from the moon at night.', category: 'Space' },
    { word: 'nostalgia', hint: 'A sentimental longing for the past.', category: 'Emotion' },
    { word: 'brilliant', hint: 'Exceptionally clever, talented, or impressive.', category: 'Mind' },
    { word: 'curiosity', hint: 'A strong desire to know or learn something.', category: 'Emotion' },
    { word: 'shadow', hint: 'A dark shape produced by blocking light.', category: 'Nature' },
    { word: 'mystery', hint: 'Something that is difficult or impossible to explain.', category: 'Mind' },
    { word: 'crystal', hint: 'A transparent mineral with a regular geometric shape.', category: 'Gems' },
    { word: 'voyage', hint: 'A long journey, especially by sea or in space.', category: 'Transport' },
    { word: 'breeze', hint: 'A gentle, refreshing wind.', category: 'Nature' },
    { word: 'jungle', hint: 'A dense tropical forest teeming with wildlife.', category: 'Nature' },
];

const DIFF_CONFIG = {
    easy:   { maxLen: 7,   maxWrong: 8, mult: 10, label: 'Easy'   },
    medium: { maxLen: 999, maxWrong: 6, mult: 20, label: 'Medium' },
    hard:   { maxLen: 999, minLen: 8,  maxWrong: 5, mult: 40, label: 'Hard' },
};

const STATE = { INIT:'INIT', PLAYING:'PLAYING', DONE:'DONE', SAVED:'SAVED' };
let gameState      = STATE.INIT;
let difficulty     = 'easy';
let currentWord    = '';
let currentHint    = '';
let currentCategory= '';
let guessedLetters = new Set();
let wrongCount     = 0;
let maxWrong       = 6;
let hintsUsed      = 0;
let elapsed        = 0;
let timerInterval  = null;
let startTimestamp = null;
let serverSessionId= SESSION_ID;
let collector      = null;

function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
    gsap.to(el, { scale: 0.95, duration: 0.1, yoyo: true, repeat: 1 });
}

async function startGame() {
    if (gameState !== STATE.INIT) return;
    try {
        const res = await fetch(`../../../games/hangman_quest/hangman_quest_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const d = await res.json();
        if (d.status === 'success') serverSessionId = d.data.session_id;
    } catch(e) {}
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : { record: ()=>{}, flush: async()=>{} };
    // Animate out difficulty
    gsap.to("#screen-difficulty", { opacity: 0, y: 30, duration: 0.6, onComplete: () => {
        document.getElementById('screen-difficulty').style.display = 'none';
        const gsScreen = document.getElementById('screen-game');
        gsScreen.style.display = 'flex';
        gsap.fromTo(gsScreen, { opacity: 0, scale: 0.95 }, { opacity: 1, scale: 1, duration: 0.8, ease: "back.out(0.5)" });
        gsap.from(".hangman-wrap", { scale: 0.8, opacity: 0, duration: 0.5, delay: 0.2 });
        gsap.from("#word-display .letter-slot", { opacity: 0, y: 20, stagger: 0.03, duration: 0.4, delay: 0.3 });
    }});
    gameState = STATE.PLAYING;
    pickWord();
}

function pickWord() {
    const cfg = DIFF_CONFIG[difficulty];
    let pool = wordList.filter(w => w.word.length <= (cfg.maxLen || 999));
    if (cfg.minLen) pool = pool.filter(w => w.word.length >= cfg.minLen);
    if (pool.length === 0) pool = wordList;
    const entry = pool[Math.floor(Math.random() * pool.length)];
    currentWord     = entry.word;
    currentHint     = entry.hint;
    currentCategory = entry.category;
    guessedLetters = new Set();
    wrongCount  = 0;
    hintsUsed   = 0;
    maxWrong    = cfg.maxWrong;
    document.getElementById('hint-text').textContent    = currentHint;
    document.getElementById('category-badge').textContent = currentCategory;
    document.getElementById('hint-msg').textContent     = '';
    document.getElementById('hint-btn').disabled        = false;
    updateHangman();
    updateLivesHearts();
    renderWordDisplay();
    buildKeyboard();
    startTimer();
    updateHUD();
}

function newWord() {
    document.getElementById('result-overlay').classList.remove('show');
    stopTimer();
    if (gameState !== STATE.PLAYING) gameState = STATE.PLAYING;
    pickWord();
    gsap.fromTo("#word-display", { scale: 0.95, opacity: 0.5 }, { scale: 1, opacity: 1, duration: 0.3 });
}

function renderWordDisplay() {
    const wd = document.getElementById('word-display');
    wd.innerHTML = '';
    [...currentWord].forEach(ch => {
        const slot = document.createElement('div');
        slot.className = 'letter-slot';
        const charEl = document.createElement('div');
        charEl.className = 'letter-char';
        const lineEl = document.createElement('div');
        lineEl.className = 'letter-line';
        slot.appendChild(charEl);
        slot.appendChild(lineEl);
        wd.appendChild(slot);
    });
    revealGuessed();
}

function revealGuessed() {
    const slots = document.querySelectorAll('#word-display .letter-slot');
    [...currentWord].forEach((ch, i) => {
        const charEl = slots[i].querySelector('.letter-char');
        const lineEl = slots[i].querySelector('.letter-line');
        if (guessedLetters.has(ch)) {
            charEl.textContent = ch.toUpperCase();
            lineEl.classList.add('filled');
        } else {
            charEl.textContent = '';
            lineEl.classList.remove('filled');
        }
    });
}

function animateReveal(letter, isHint = false) {
    const slots = document.querySelectorAll('#word-display .letter-slot');
    [...currentWord].forEach((ch, i) => {
        if (ch === letter) {
            const charEl = slots[i].querySelector('.letter-char');
            const lineEl = slots[i].querySelector('.letter-line');
            charEl.textContent = ch.toUpperCase();
            charEl.classList.add('revealed');
            if (isHint) { charEl.classList.add('hint-reveal'); lineEl.classList.add('hint-filled'); }
            else { lineEl.classList.add('filled'); }
            gsap.fromTo(charEl, { scale: 0, rotationY: 90 }, { scale: 1, rotationY: 0, duration: 0.3, ease: "back.out" });
            setTimeout(() => charEl.classList.remove('revealed'), 400);
        }
    });
}

function buildKeyboard() {
    const kb = document.getElementById('keyboard');
    kb.innerHTML = '';
    for (let i = 97; i <= 122; i++) {
        const ch = String.fromCharCode(i);
        const btn = document.createElement('button');
        btn.className = 'key-btn';
        btn.textContent = ch.toUpperCase();
        btn.id = `key-${ch}`;
        btn.addEventListener('click', () => guessLetter(ch));
        kb.appendChild(btn);
    }
}

function guessLetter(letter) {
    if (gameState !== STATE.PLAYING) return;
    if (guessedLetters.has(letter)) return;
    guessedLetters.add(letter);
    const btn = document.getElementById(`key-${letter}`);
    if (currentWord.includes(letter)) {
        btn.classList.add('correct');
        animateReveal(letter);
        playSound('../../../public/sounds/hangman_quest/green.mp3');
        if (collector) collector.record('matches', 1);
        gsap.to(btn, { scale: 1.15, duration: 0.1, yoyo: true, repeat: 1 });
    } else {
        wrongCount++;
        btn.classList.add('wrong');
        updateHangman();
        updateLivesHearts();
        playSound('../../../public/sounds/hangman_quest/wrong.mp3');
        gsap.to("#hangman-img", { x: 3, duration: 0.05, yoyo: true, repeat: 5 });
    }
    btn.disabled = true;
    updateHUD();
    checkEndGame();
}

function useHint() {
    if (gameState !== STATE.PLAYING) return;
    const unrevealed = [...new Set([...currentWord])].filter(ch => !guessedLetters.has(ch));
    if (unrevealed.length === 0) return;
    const letter = unrevealed[Math.floor(Math.random() * unrevealed.length)];
    guessedLetters.add(letter);
    hintsUsed++;
    const btn = document.getElementById(`key-${letter}`);
    if (btn) { btn.classList.add('hinted'); btn.disabled = true; }
    animateReveal(letter, true);
    playSound('../../../public/sounds/hangman_quest/green.mp3');
    updateHUD();
    document.getElementById('hint-msg').textContent = `✨ Rune revealed: "${letter.toUpperCase()}" — Score x0.80`;
    setTimeout(() => document.getElementById('hint-msg').textContent = '', 4000);
    checkEndGame();
}

function updateHangman() {
    const maxImageIndex = 6;
    let imageIndex = Math.round((wrongCount / maxWrong) * maxImageIndex);
    if (imageIndex > maxImageIndex) imageIndex = maxImageIndex;
    if (imageIndex < 0) imageIndex = 0;
    document.getElementById('hangman-img').src = `../../../public/images/GAMES/hangman_quest/hangman-${imageIndex}.svg`;
}

function updateLivesHearts() {
    const el = document.getElementById('lives-hearts');
    const remaining = maxWrong - wrongCount;
    el.innerHTML = '';
    for (let i = 0; i < maxWrong; i++) {
        const heart = document.createElement('span');
        heart.textContent = i < remaining ? '❤️' : '🖤';
        el.appendChild(heart);
    }
    document.getElementById('hud-lives').textContent = remaining;
}

function checkEndGame() {
    const allRevealed = [...currentWord].every(ch => guessedLetters.has(ch));
    if (allRevealed) { setTimeout(() => endGame(true), 250); return; }
    if (wrongCount >= maxWrong) { setTimeout(() => endGame(false), 250); }
}

async function endGame(isVictory) {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    stopTimer();
    if (collector) await collector.flush();
    const score = isVictory ? calcScore() : 0;
    let emoji = isVictory ? (score > 800 ? '🏆' : '✨') : '💀';
    document.getElementById('result-emoji').textContent = emoji;
    document.getElementById('result-title').textContent = isVictory ? 'Shadow Monarch\'s Favor' : 'The Abyss Claims...';
    document.getElementById('result-word').textContent = `The word was: ${currentWord.toUpperCase()}`;
    document.getElementById('result-score-display').textContent = `Souls: ${score}`;
    document.getElementById('result-detail').textContent = `${elapsed}s · ${wrongCount} errors · ${hintsUsed} runes · ${DIFF_CONFIG[difficulty].label}`;
    document.getElementById('result-overlay').classList.add('show');
    gsap.fromTo("#result-overlay > *", { y: 40, opacity: 0 }, { y: 0, opacity: 1, stagger: 0.1, duration: 0.6, ease: "power3.out" });
    playSound(isVictory ? '../../../public/sounds/hangman_quest/green.mp3' : '../../../public/sounds/hangman_quest/wrong.mp3');
    await submitScore(score, Math.max(3, elapsed));
    gameState = STATE.SAVED;
}

function calcScore() {
    const cfg = DIFF_CONFIG[difficulty];
    const timeBonus = Math.max(0, 1000 - elapsed * 2);
    const wrongPen = wrongCount * 60;
    const raw = Math.max(0, Math.round((timeBonus - wrongPen) * cfg.mult / 10));
    return Math.round(raw * Math.pow(0.80, hintsUsed));
}

function updateHUD() {
    document.getElementById('hud-score').textContent = gameState === STATE.PLAYING ? calcScore() : 0;
}

function startTimer() {
    stopTimer();
    elapsed = 0; startTimestamp = Date.now();
    timerInterval = setInterval(() => {
        elapsed = Math.floor((Date.now() - startTimestamp) / 1000);
        document.getElementById('hud-timer').textContent = elapsed + 's';
        const pill = document.getElementById('timer-pill');
        if (elapsed >= 90) pill.classList.add('urgent');
        else pill.classList.remove('urgent');
        updateHUD();
    }, 500);
}
function stopTimer() { clearInterval(timerInterval); }

async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/hangman_quest/hangman_quest_backend.php?action=score`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    stopTimer();
    gsap.fromTo("#screen-difficulty", { opacity: 0 }, { opacity: 1, duration: 0.5 });
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }
function playSound(name) { try { const audio = new Audio(name); audio.volume = 0.3; audio.play(); } catch(e) {} }

window.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    const letter = e.key.toLowerCase();
    if (letter >= 'a' && letter <= 'z' && letter.length === 1) {
        e.preventDefault();
        guessLetter(letter);
    }
});

// Enhanced particle system with purple/gold hues
(function particles() {
    const c = document.getElementById('particles');
    const ctx = c.getContext('2d');
    let pts = [];
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 80; i++) {
        pts.push({
            x: Math.random()*c.width,
            y: Math.random()*c.height,
            r: Math.random()*3+1,
            vx: (Math.random()-0.5)*0.3,
            vy: (Math.random()-0.5)*0.3,
            col: `hsl(${Math.random() > 0.6 ? 270 : 45}, 80%, 60%)`
        });
    }
    function draw() {
        ctx.clearRect(0, 0, c.width, c.height);
        pts.forEach(p => {
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
            ctx.fillStyle = p.col + '66';
            ctx.fill();
            p.x += p.vx; p.y += p.vy;
            if (p.x < 0 || p.x > c.width) p.vx *= -1;
            if (p.y < 0 || p.y > c.height) p.vy *= -1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();

// Entrance animations for difficulty screen
gsap.from(".diff-card", { duration: 0.6, opacity: 0, y: 50, stagger: 0.1, ease: "back.out(0.6)" });
gsap.from("#screen-difficulty h1", { duration: 0.8, scale: 0.8, opacity: 0, delay: 0.2 });
</script>
</body>
</html>