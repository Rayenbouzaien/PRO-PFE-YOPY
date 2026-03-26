<?php
// views/child/games/tic_tac_toe.php
// YOPY Tic-Tac-Toe — Solo vs Bot | Category: Strategy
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
    <title>Ink Wash Tic-Tac-Toe</title>
    <link href="https://fonts.googleapis.com/css2?family=Ma+Shan+Zheng&family=ZCOOL+XiaoWei&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            user-select: none;
        }

        body {
            min-height: 100vh;
            background-color: #e9dfce;
            background-image: repeating-linear-gradient(45deg, rgba(130, 90, 50, 0.05) 0px, rgba(130, 90, 50, 0.05) 2px, transparent 2px, transparent 8px);
            font-family: 'ZCOOL XiaoWei', 'Playfair Display', serif;
            overflow-x: hidden;
            position: relative;
        }

        #ink-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.55;
        }

        .wrapper {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            backdrop-filter: blur(1px);
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 32px;
            background: rgba(235, 222, 198, 0.75);
            backdrop-filter: blur(12px);
            border-bottom: 2px solid #b87c4f;
            box-shadow: 0 6px 14px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .logo {
            font-family: 'Ma Shan Zheng', cursive;
            font-size: 32px;
            color: #5a3a28;
            letter-spacing: 4px;
        }

        .score-set {
            display: flex;
            gap: 28px;
            background: rgba(170, 135, 85, 0.2);
            padding: 5px 28px;
            border-radius: 60px;
            backdrop-filter: blur(4px);
            border: 1px solid #c7a56b;
        }

        .score-block {
            text-align: center;
            position: relative;
        }

        .score-label {
            font-family: 'Ma Shan Zheng', cursive;
            font-size: 14px;
            color: #a62c2b;
            background: rgba(166, 44, 43, 0.1);
            padding: 2px 8px;
            border-radius: 2px;
            display: inline-block;
            margin-bottom: 4px;
            letter-spacing: 2px;
        }

        .score-val {
            font-size: 28px;
            font-weight: 700;
            color: #3f2a1a;
            line-height: 1;
            font-family: 'Playfair Display', serif;
        }

        .buddy {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #efe3cf;
            padding: 5px 20px 5px 12px;
            border-radius: 60px;
            border: 1px solid #cfa468;
        }

        .avatar {
            width: 44px;
            height: 44px;
            background: #dbbc8c;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            border: 1px solid #a56f3a;
        }

        .menu-ink {
            background: none;
            border: 1.5px solid #8b5a2b;
            padding: 6px 20px;
            border-radius: 40px;
            font-weight: 600;
            font-family: 'ZCOOL XiaoWei', serif;
            color: #5a3a28;
            cursor: pointer;
            transition: 0.2s;
        }

        .menu-ink:hover { background: #c8aa7a; transform: scale(0.96); }

        .diff-panel {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 85px);
            padding: 40px 20px;
            text-align: center;
        }

        .ink-title {
            font-family: 'Ma Shan Zheng', cursive;
            font-size: 80px;
            color: #5d3a1f;
            text-shadow: 3px 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 12px;
        }

        .ink-sub {
            font-size: 18px;
            color: #7a583a;
            border-bottom: 1px dashed #c0a16b;
            display: inline-block;
            margin-bottom: 40px;
            letter-spacing: 2px;
        }

        .cards {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
            margin: 30px 0 50px;
        }

        .card {
            background: rgba(248, 239, 216, 0.8);
            backdrop-filter: blur(6px);
            border-radius: 48px;
            padding: 28px 24px;
            width: 210px;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid #cfaa72;
        }

        .card.selected {
            background: #f3e5cf;
            border: 2px solid #b2582c;
            transform: translateY(-8px);
            box-shadow: 0 20px 28px rgba(0,0,0,0.2);
        }

        .diff-icon { font-size: 48px; }
        .diff-name { font-size: 28px; font-weight: 700; color: #6d3f1c; font-family: 'Ma Shan Zheng', cursive; }
        .diff-points { background: #b77d48; color: #fff1df; border-radius: 30px; font-size: 12px; padding: 4px 12px; margin-top: 12px; display: inline-block; }

        .start-btn {
            background: transparent;
            border: 2px solid #5a3a28;
            font-family: 'Ma Shan Zheng', cursive;
            font-size: 28px;
            padding: 12px 56px;
            border-radius: 60px;
            color: #5a3a28;
            cursor: pointer;
            transition: 0.2s;
        }

        .start-btn:hover {
            background: #5a3a28;
            color: #fef3df;
        }

        .game-container {
            display: none;
            flex-direction: column;
            align-items: center;
            padding: 20px 16px 50px;
        }

        .round-badge {
            font-family: 'Ma Shan Zheng', cursive;
            font-size: 18px;
            background: rgba(185, 145, 85, 0.4);
            padding: 6px 24px;
            border-radius: 60px;
            backdrop-filter: blur(4px);
            margin-bottom: 8px;
        }

        .turn-text {
            font-family: 'Ma Shan Zheng', cursive;
            font-size: 32px;
            font-weight: 700;
            color: #875d34;
            margin: 12px 0;
        }

        .board-wrapper {
            position: relative;
            width: min(500px, 85vw);
            height: min(500px, 85vw);
            margin: 20px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 20px 30px rgba(0,0,0,0.2), inset 0 0 0 1px rgba(0,0,0,0.05);
        }

        .board-svg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 5;
        }

        .board-svg line, .board-svg rect {
            stroke: #000000;
            stroke-linecap: round;
            fill: none !important;
        }

        .board-svg line {
            stroke-width: 6;
        }

        .board-svg rect {
            stroke-width: 6;
        }

        .win-line-svg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 10;
        }

        .grid-cells {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(3, 1fr);
            z-index: 2;
        }

        .cell {
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            background: transparent;
        }

        .cell.taken { cursor: default; }

        .cell svg {
            width: 60%;
            height: 60%;
            filter: drop-shadow(1px 1px 1px rgba(0,0,0,0.1));
        }

        .win-glow-x { background: radial-gradient(circle, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.02) 80%); }
        .win-glow-o { background: radial-gradient(circle, rgba(0,0,0,0.08) 0%, rgba(0,0,0,0.02) 80%); }

        .control-group {
            display: flex;
            gap: 24px;
            margin-top: 32px;
        }

        .ink-btn {
            background: transparent;
            border: 2px solid #5a3a28;
            font-family: 'Ma Shan Zheng', cursive;
            font-size: 20px;
            padding: 8px 36px;
            border-radius: 48px;
            cursor: pointer;
            transition: 0.2s;
            color: #5a3a28;
        }

        .ink-btn:hover {
            background: #5a3a28;
            color: #fef3df;
        }

        .result-overlay, .round-result-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30, 22, 14, 0.85);
            backdrop-filter: blur(12px);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }

        .result-card {
            background: #fef7ea;
            border-radius: 48px;
            padding: 36px 48px;
            text-align: center;
            border: 2px solid #c28f56;
            box-shadow: 0 30px 40px rgba(0,0,0,0.5);
            font-family: 'ZCOOL XiaoWei', serif;
        }

        .result-emoji { font-size: 70px; }
        .result-title { font-size: 42px; font-weight: 800; color: #794d28; font-family: 'Ma Shan Zheng', cursive; }
        .submitting {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #2c241c;
            color: #efdfbf;
            padding: 6px 18px;
            border-radius: 40px;
            font-size: 13px;
            display: none;
            z-index: 300;
        }

        @keyframes fadeRise {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-enter { animation: fadeRise 0.5s ease-out; }
    </style>
</head>
<body>

<canvas id="ink-canvas"></canvas>
<div class="wrapper">
    <div class="topbar">
        <div class="logo">Ink Game · Tic-Tac-Toe</div>
        <div class="score-set">
            <div class="score-block"><div class="score-label">You</div><div class="score-val" id="score-you">0</div></div>
            <div class="score-block"><div class="score-label">Tie</div><div class="score-val" id="score-tie">0</div></div>
            <div class="score-block"><div class="score-label">AI</div><div class="score-val" id="score-bot">0</div></div>
        </div>
        <div class="topbar-right">
           <div class="buddy">
               <div class="avatar" id="buddy-avatar"></div> <span style="color:#5e3c20;" id="nickname"></span>
               <button class="menu-ink" onclick="goMenu()">⛩ Menu</button>
           </div>
        </div>
    </div>

    <!-- difficulty screen -->
    <div id="diff-screen" class="diff-panel">
        <div class="ink-title">Well of Possibilities</div>
        <div class="ink-sub">· Ink & Strategy ·</div>
        <div class="cards">
            <div class="card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
                <div class="diff-icon">🍃</div>
                <div class="diff-name">Easy</div>
                <div class="diff-points">Spirit ×10</div>
            </div>
            <div class="card" data-diff="medium" onclick="selectDiff(this,'medium')">
                <div class="diff-icon">🌊</div>
                <div class="diff-name">Medium</div>
                <div class="diff-points">Wisdom ×15</div>
            </div>
            <div class="card" data-diff="hard" onclick="selectDiff(this,'hard')">
                <div class="diff-icon">⛰️</div>
                <div class="diff-name">Hard</div>
                <div class="diff-points">Mastery ×20</div>
            </div>
        </div>
        <button class="start-btn" onclick="startGame()">Enter</button>
    </div>

    <!-- game screen -->
    <div id="game-screen" class="game-container">
        <div class="round-badge">Round <span id="round-num">1</span></div>
        <div id="turn-message" class="turn-text">Your Turn</div>
        <div class="board-wrapper">
            <svg class="board-svg" viewBox="0 0 300 300" preserveAspectRatio="none">
                <defs>
                    <filter id="ink-bleed" x="-20%" y="-20%" width="140%" height="140%">
                        <feTurbulence baseFrequency="0.025" numOctaves="2" result="noise"/>
                        <feDisplacementMap in="SourceGraphic" in2="noise" scale="4" xChannelSelector="R" yChannelSelector="G"/>
                        <feGaussianBlur stdDeviation="0.5"/>
                    </filter>
                </defs>
                <g filter="url(#ink-bleed)">
                    <rect x="12" y="12" width="276" height="276" />
                    <line x1="104" y1="12" x2="104" y2="288" />
                    <line x1="196" y1="12" x2="196" y2="288" />
                    <line x1="12" y1="104" x2="288" y2="104" />
                    <line x1="12" y1="196" x2="288" y2="196" />
                </g>
            </svg>
            <svg id="win-line-svg" class="win-line-svg" viewBox="0 0 300 300" preserveAspectRatio="none"></svg>
            <div class="grid-cells" id="ttt-grid">
                <div class="cell" data-idx="0"></div><div class="cell" data-idx="1"></div><div class="cell" data-idx="2"></div>
                <div class="cell" data-idx="3"></div><div class="cell" data-idx="4"></div><div class="cell" data-idx="5"></div>
                <div class="cell" data-idx="6"></div><div class="cell" data-idx="7"></div><div class="cell" data-idx="8"></div>
            </div>
        </div>
        <div class="control-group">
            <button class="ink-btn" onclick="newRound()">🖌 New Round</button>
            <button class="ink-btn" onclick="endSession()">📜 Finish</button>
        </div>
    </div>

    <!-- Session End Overlay -->
    <div id="result-overlay" class="result-overlay">
        <div class="result-card">
            <div class="result-emoji" id="result-emoji">🏮</div>
            <div class="result-title" id="result-title">Artful Outcome</div>
            <div class="result-score" style="font-size:32px; margin:12px;" id="result-score">Score: 0</div>
            <div id="result-detail" style="margin-bottom:20px; color:#6f4a28;"></div>
            <div style="display:flex; gap:16px; justify-content:center;">
                <button class="ink-btn" style="background:#b2703c; color:white; border:none;" onclick="resetToMenu()">Play Again</button>
                <button class="ink-btn" onclick="goMenu()">Exit</button>
            </div>
        </div>
    </div>

    <!-- Round End Overlay (popup) -->
    <div id="round-result-overlay" class="round-result-overlay">
        <div class="result-card">
            <div class="result-emoji" id="round-result-emoji">🏮</div>
            <div class="result-title" id="round-result-title">Round Complete</div>
            <div id="round-result-message" style="font-size:24px; margin:12px; color:#5a3a28;"></div>
            <div style="display:flex; gap:16px; justify-content:center; margin-top:20px;">
                <button class="ink-btn" onclick="playAnotherRound()">🖌 Play Again</button>
                <button class="ink-btn" onclick="changeDifficultyFromRound()">🎚️ Change Difficulty</button>
                <button class="ink-btn" onclick="goMenu()">🏠 Menu</button>
            </div>
        </div>
    </div>

    <div class="submitting" id="submitting-badge">⏳ Saving...</div>
</div>

<!-- ink texture filters -->
<svg width="0" height="0" style="position:absolute">
    <filter id="flying-white" x="-0.2" y="-0.2" width="1.4" height="1.4">
        <feTurbulence baseFrequency="0.045" numOctaves="2" result="noise"/>
        <feDisplacementMap in="SourceGraphic" in2="noise" scale="4" xChannelSelector="R" yChannelSelector="G"/>
    </filter>
    <filter id="wet-ink">
        <feGaussianBlur stdDeviation="0.8"/>
        <feComposite in="SourceGraphic" operator="over"/>
    </filter>
    <filter id="dry-brush">
        <feTurbulence baseFrequency="0.08" numOctaves="1" result="noise"/>
        <feComposite in="SourceGraphic" in2="noise" operator="in"/>
    </filter>
</svg>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>
<script>
    // PHP injected data
    const GAME_ID = 'tic_tac_toe';
    const SESSION_ID = '<?= $sessionId ?>';
    const BUDDY_ID = '<?= $buddyId ?>';
    const NICK = '<?= $nickname ?>';
    document.getElementById('nickname').innerText = NICK;
    
/* ─── BUDDY SVGs (unchanged) ─── */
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

const BUDDY_META = {
    joy:     { color: '#FBBF24', rgb: '251,191,36'  },
    sadness: { color: '#60A5FA', rgb: '96,165,250'  },
    anger:   { color: '#F87171', rgb: '248,113,113' },
    disgust: { color: '#4ADE80', rgb: '74,222,128'  },
    fear:    { color: '#C084FC', rgb: '192,132,252' },
    anxiety: { color: '#FB923C', rgb: '251,146,60'  }
};

function initBuddyAvatar() {
    let buddy = null;
    try {
        const raw = sessionStorage.getItem('chosen_character');
        if (raw) buddy = JSON.parse(raw);
    } catch(e) {}
    const id = (buddy && BIG[buddy.id]) ? buddy.id
             : (BIG['<?= $buddyId ?>']  ? '<?= $buddyId ?>'
             : 'joy');
    const avatarEl = document.getElementById('buddy-avatar');
    if (avatarEl) avatarEl.innerHTML = BIG[id];
    const meta = BUDDY_META[id] || BUDDY_META.joy;
    const style = document.getElementById('buddy-avatar').style;
    style.borderColor = meta.color;
    style.boxShadow   = `0 0 18px rgba(${meta.rgb}, 0.55), 0 0 6px rgba(${meta.rgb}, 0.3)`;
}
initBuddyAvatar();

    // Game state
    const STATE = { INIT:0, PLAYING:1, DONE:2 };
    let gameState = STATE.INIT;
    const DIFF_CONFIG = { easy:{ mult:10, botDelay:500 }, medium:{ mult:15, botDelay:480 }, hard:{ mult:20, botDelay:420 } };
    let difficulty = 'easy';
    let board = Array(9).fill(null);
    let playerTurn = true;
    let roundOver = false;
    let round = 1;
    let scoreYou = 0, scoreBot = 0, scoreTie = 0;
    let sessionScore = 0;
    let serverSessionId = SESSION_ID;
    let collector = null;
    let startTimestamp = null;
    const WIN_LINES = [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];

    const WIN_LINE_COORDS = {
        '0,1,2': {x1:35, y1:50, x2:265, y2:50},
        '3,4,5': {x1:35, y1:150, x2:265, y2:150},
        '6,7,8': {x1:35, y1:250, x2:265, y2:250},
        '0,3,6': {x1:50, y1:35, x2:50, y2:265},
        '1,4,7': {x1:150, y1:35, x2:150, y2:265},
        '2,5,8': {x1:250, y1:35, x2:250, y2:265},
        '0,4,8': {x1:50, y1:50, x2:250, y2:250},
        '2,4,6': {x1:250, y1:50, x2:50, y2:250}
    };

    let moveCount = 0;
    let winLineSvg = null;

    function getXBrushSVG(styleType) {
        let filterId = "";
        let strokeWidth = 10;
        if(styleType === 'flying') { filterId = 'url(#flying-white)'; strokeWidth = 9.5; }
        else if(styleType === 'dry') { filterId = 'url(#dry-brush)'; strokeWidth = 11; }
        else { filterId = 'url(#wet-ink)'; strokeWidth = 9.5; }
        return `<svg viewBox="0 0 60 60"><g filter="${filterId}"><path d="M14 14 L46 46 M46 14 L14 46" stroke="#000000" stroke-width="${strokeWidth}" stroke-linecap="round" fill="none"/></g></svg>`;
    }

    function getOBrushSVG(styleType) {
        let filterId = "";
        let strokeWidth = 10;
        if(styleType === 'wet') { filterId = 'url(#wet-ink)'; strokeWidth = 11; }
        else if(styleType === 'dry') { filterId = 'url(#dry-brush)'; strokeWidth = 9; }
        else { filterId = 'url(#flying-white)'; strokeWidth = 10; }
        return `<svg viewBox="0 0 60 60"><g filter="${filterId}"><circle cx="30" cy="30" r="18" stroke="#000000" stroke-width="${strokeWidth}" fill="none"/></g></svg>`;
    }

    function placeSymbol(idx, sym) {
        board[idx] = sym;
        const cell = document.querySelector(`.cell[data-idx="${idx}"]`);
        cell.classList.add('taken');
        cell.style.pointerEvents = 'none';
        moveCount++;
        let variant;
        if(sym === 'X') {
            variant = 'flying';
            cell.innerHTML = getXBrushSVG(variant);
        } else {
            variant = 'wet';
            cell.innerHTML = getOBrushSVG(variant);
        }
        gsap.fromTo(cell, { scale:0.5, opacity:0, rotation:-3 }, { scale:1, opacity:1, rotation:0, duration:0.45, ease:"backOut(0.7)" });
    }

    function findWinningMove(sym) {
        for(let line of WIN_LINES) {
            const vals = line.map(i => board[i]);
            if(vals.filter(v=>v===sym).length===2 && vals.filter(v=>v===null).length===1)
                return line[vals.indexOf(null)];
        }
        return null;
    }
    function getWinner(b) {
        for(let [a,c,e] of WIN_LINES) if(b[a] && b[a]===b[c] && b[a]===b[e]) return b[a];
        return null;
    }
    function minimax(b, turn, depth=0) {
        let w = getWinner(b);
        if(w==='O') return {score:10-depth};
        if(w==='X') return {score:-10+depth};
        let empty = b.reduce((arr,val,i)=> val===null ? [...arr,i] : arr, []);
        if(empty.length===0) return {score:0};
        let moves = [];
        for(let idx of empty) {
            let nb = [...b]; nb[idx]=turn;
            let res = minimax(nb, turn==='O'?'X':'O', depth+1);
            moves.push({index:idx, score:res.score});
        }
        if(turn==='O') return moves.reduce((a,m)=> m.score>a.score ? m : a);
        else return moves.reduce((a,m)=> m.score<a.score ? m : a);
    }
    function pickBotMove() {
        let empty = board.map((v,i)=> v===null ? i : null).filter(v=>v!==null);
        if(difficulty==='easy') return empty[Math.floor(Math.random()*empty.length)];
        if(difficulty==='medium') {
            let win = findWinningMove('O'); if(win!==null) return win;
            let block = findWinningMove('X'); if(block!==null) return block;
            return empty[Math.floor(Math.random()*empty.length)];
        }
        let best = minimax(board,'O');
        return best.index;
    }

    function checkResult() {
        for(let line of WIN_LINES) {
            let [a,b,c] = line;
            if(board[a] && board[a]===board[b] && board[b]===board[c]) return {winner:board[a], line};
        }
        if(board.every(v=>v!==null)) return {winner:null, line:null};
        return null;
    }

    function highlightWin(line, sym) {
        if(!line) return;
        let cls = sym==='X' ? 'win-glow-x' : 'win-glow-o';
        line.forEach(i => {
            let cell = document.querySelector(`.cell[data-idx="${i}"]`);
            cell.classList.add(cls);
            gsap.fromTo(cell, {duration:0.5, filter:"brightness(0.98)"}, {filter:"brightness(1)", repeat:1, yoyo:true});
        });

        if(winLineSvg) {
            winLineSvg.innerHTML = '';
            const key = line.join(',');
            const coords = WIN_LINE_COORDS[key];
            if(coords) {
                const ns = "http://www.w3.org/2000/svg";
                const lineEl = document.createElementNS(ns, "line");
                lineEl.setAttribute("x1", coords.x1);
                lineEl.setAttribute("y1", coords.y1);
                lineEl.setAttribute("x2", coords.x2);
                lineEl.setAttribute("y2", coords.y2);
                lineEl.setAttribute("stroke", "#1f1a14");
                lineEl.setAttribute("stroke-width", "14");
                lineEl.setAttribute("stroke-linecap", "round");
                lineEl.setAttribute("opacity", "0.9");
                winLineSvg.appendChild(lineEl);
                const dx = coords.x2 - coords.x1;
                const dy = coords.y2 - coords.y1;
                const length = Math.sqrt(dx*dx + dy*dy);
                lineEl.setAttribute("stroke-dasharray", length);
                lineEl.setAttribute("stroke-dashoffset", length);
                gsap.to(lineEl, { duration:0.75, strokeDashoffset:0, ease:"power2.inOut" });
            }
        }
    }

    // New: show round result popup
    function showRoundResultPopup(result) {
        const overlay = document.getElementById('round-result-overlay');
        const emojiEl = document.getElementById('round-result-emoji');
        const titleEl = document.getElementById('round-result-title');
        const msgEl = document.getElementById('round-result-message');
        
        if (result.winner === 'X') {
            emojiEl.innerHTML = '🏆';
            titleEl.innerText = 'Victory!';
            msgEl.innerText = 'You won this round. Play again?';
        } else if (result.winner === 'O') {
            emojiEl.innerHTML = '🍂';
            titleEl.innerText = 'Defeat';
            msgEl.innerText = 'AI wins this round. Try again?';
        } else {
            emojiEl.innerHTML = '☯️';
            titleEl.innerText = 'Tie';
            msgEl.innerText = 'A balanced round. Another game?';
        }
        overlay.style.display = 'flex';
        gsap.fromTo(overlay, {opacity:0}, {opacity:1, duration:0.3});
    }

    // New: function to start another round (same difficulty)
    function playAnotherRound() {
        document.getElementById('round-result-overlay').style.display = 'none';
        newRound();
    }

    // New: function to go back to difficulty selection (reset game)
    function changeDifficultyFromRound() {
        document.getElementById('round-result-overlay').style.display = 'none';
        resetToMenu();
    }

    async function handleRoundEnd(result) {
        roundOver = true;
        lockBoard(true);
        if(result.winner === 'X') {
            highlightWin(result.line,'X');
            scoreYou++;
            sessionScore += DIFF_CONFIG[difficulty].mult;
            if(collector) collector.record('matches',1);
            setTurnMsg('✨ Brilliant! You win ✨');
        } else if(result.winner === 'O') {
            highlightWin(result.line,'O');
            scoreBot++;
            if(collector) collector.record('errors',1);
            setTurnMsg('🍂 The AI wins...');
        } else {
            if(difficulty === 'hard') sessionScore += Math.floor(DIFF_CONFIG.hard.mult/2);
            scoreTie++;
            setTurnMsg('🤝 Tie · Balanced mind');
        }
        updateScores();
        round++;
        
        // Show the round result popup instead of automatically starting next round
        showRoundResultPopup(result);
    }

    function lockBoard(lock) { document.querySelectorAll('.cell:not(.taken)').forEach(c=> c.style.pointerEvents = lock ? 'none' : ''); }
    function unlockBoard() { lockBoard(false); }
    function setTurnMsg(msg) {
        let el = document.getElementById('turn-message');
        gsap.to(el, {duration:0.2, opacity:0, onComplete:()=>{ el.innerText=msg; gsap.to(el,{duration:0.3, opacity:1}); }});
    }
    function updateScores() {
        document.getElementById('score-you').innerText = scoreYou;
        document.getElementById('score-bot').innerText = scoreBot;
        document.getElementById('score-tie').innerText = scoreTie;
    }

    async function botMoveAsync() {
        if(roundOver) return;
        let idx = pickBotMove();
        placeSymbol(idx,'O');
        let res = checkResult();
        if(res) { await handleRoundEnd(res); return; }
        playerTurn = true;
        unlockBoard();
        setTurnMsg('✍️ Your move');
    }

    async function playerMove(idx) {
        if(!playerTurn || roundOver || gameState!==STATE.PLAYING || board[idx]!==null) return;
        placeSymbol(idx,'X');
        if(collector && startTimestamp) collector.record('action_times', Date.now() - startTimestamp);
        startTimestamp = Date.now();
        let result = checkResult();
        if(result) { await handleRoundEnd(result); return; }
        playerTurn = false;
        lockBoard(true);
        setTurnMsg('🍃 AI thinking...');
        setTimeout(()=> botMoveAsync(), DIFF_CONFIG[difficulty].botDelay);
    }

    async function newRound() {
        if(gameState !== STATE.PLAYING) return;
        roundOver = false;
        board = Array(9).fill(null);
        playerTurn = true;
        moveCount = 0;
        document.querySelectorAll('.cell').forEach(c => {
            c.innerHTML = '';
            c.classList.remove('taken','win-glow-x','win-glow-o');
            c.style.pointerEvents = '';
        });
        if(winLineSvg) winLineSvg.innerHTML = '';
        document.getElementById('round-num').innerText = round;
        setTurnMsg('✍️ Your move');
        unlockBoard();
        gsap.fromTo('.board-wrapper', {scale:0.98, opacity:0.9}, {scale:1, opacity:1, duration:0.6, ease:"elastic.out(1,0.4)"});
        // Ensure any round result overlay is hidden
        document.getElementById('round-result-overlay').style.display = 'none';
    }

    async function startGame() {
        if(gameState !== STATE.INIT) return;
        try {
            let res = await fetch(`../../../games/tic_tac_toe/tic_tac_toe_backend.php?action=start`, {
                method:'POST', headers:{'Content-Type':'application/json'}, body:JSON.stringify({difficulty})
            });
            let data = await res.json();
            if(data.status==='success') serverSessionId = data.data.session_id;
        } catch(e) {}
        gameState = STATE.PLAYING;
        collector = (typeof BehaviorCollector !== 'undefined') ? new BehaviorCollector(GAME_ID) : { record:()=>{}, flush:async()=>{} };
        document.getElementById('diff-screen').style.display = 'none';
        let gameDiv = document.getElementById('game-screen');
        gameDiv.style.display = 'flex';
        gameDiv.classList.add('fade-enter');
        startTimestamp = Date.now();
        moveCount = 0;
        await newRound();
        gsap.fromTo('.board-wrapper', {y:30, opacity:0}, {y:0, opacity:1, duration:0.9, ease:"power2.out"});
    }

    async function endSession() {
        if(gameState !== STATE.PLAYING) return;
        gameState = STATE.DONE;
        if(collector) await collector.flush();
        let elapsed = Math.max(3, Math.floor((Date.now() - startTimestamp)/1000));
        let emoji, title;
        if(scoreYou > scoreBot) { emoji = '🏆 Victory'; title = 'Masterful Stroke'; }
        else if(scoreBot > scoreYou) { emoji = '🍂 Reflection'; title = 'Quiet Insight'; }
        else { emoji = '☯️ Harmony'; title = 'Balanced Spirit'; }
        document.getElementById('result-emoji').innerHTML = emoji;
        document.getElementById('result-title').innerText = title;
        document.getElementById('result-score').innerHTML = `Score: ${sessionScore}`;
        let diffName = difficulty==='easy'?'Easy':(difficulty==='medium'?'Medium':'Hard');
        document.getElementById('result-detail').innerHTML = `You ${scoreYou} : ${scoreBot} AI · Ties ${scoreTie} · ${diffName}`;
        document.getElementById('result-overlay').style.display = 'flex';
        await submitScore(sessionScore, elapsed);
        // Hide round result popup if visible
        document.getElementById('round-result-overlay').style.display = 'none';
    }

    async function submitScore(points, completionTime) {
        let badge = document.getElementById('submitting-badge');
        badge.style.display = 'block';
        try {
            await fetch(`../../../games/tic_tac_toe/tic_tac_toe_backend.php?action=score`, {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify({ session_id:serverSessionId, points, completion_time:completionTime, difficulty })
            });
        } catch(e) { console.warn(e); }
        finally { badge.style.display = 'none'; }
    }

    function resetToMenu() {
        document.getElementById('result-overlay').style.display = 'none';
        document.getElementById('round-result-overlay').style.display = 'none';
        document.getElementById('game-screen').style.display = 'none';
        document.getElementById('diff-screen').style.display = 'flex';
        gameState = STATE.INIT;
        round = 1; scoreYou = 0; scoreBot = 0; scoreTie = 0; sessionScore = 0;
        updateScores();
        gsap.fromTo('.diff-panel', {opacity:0}, {opacity:1, duration:0.5});
    }
    function goMenu() { window.location.href = '../game-menu/menu.php'; }

    function selectDiff(el, diff) {
        document.querySelectorAll('.card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        difficulty = diff;
    }

    document.querySelectorAll('.cell').forEach(cell => {
        let idx = parseInt(cell.getAttribute('data-idx'));
        cell.onclick = () => playerMove(idx);
    });

    winLineSvg = document.getElementById('win-line-svg');

    (function inkParticles() {
        const canvas = document.getElementById('ink-canvas');
        if(!canvas) return;
        const ctx = canvas.getContext('2d');
        let particles = [];
        function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
        resize(); window.addEventListener('resize', resize);
        for(let i=0;i<70;i++) particles.push({ x:Math.random()*canvas.width, y:Math.random()*canvas.height, r:Math.random()*4+1.5, alpha:Math.random()*0.3+0.1, vx:(Math.random()-0.5)*0.2, vy:(Math.random()-0.5)*0.1 });
        function draw() {
            if(!ctx) return;
            ctx.clearRect(0,0,canvas.width,canvas.height);
            particles.forEach(p=>{
                ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
                ctx.fillStyle = `rgba(70, 45, 28, ${p.alpha})`;
                ctx.fill();
                p.x += p.vx; p.y += p.vy;
                if(p.x<0) p.x=canvas.width; if(p.x>canvas.width) p.x=0;
                if(p.y<0) p.y=canvas.height; if(p.y>canvas.height) p.y=0;
            });
            requestAnimationFrame(draw);
        }
        if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
    })();

    gsap.fromTo('.topbar', {y:-40, opacity:0}, {y:0, opacity:1, duration:0.7, ease:"backOut(0.6)"});
</script>
</body>
</html>