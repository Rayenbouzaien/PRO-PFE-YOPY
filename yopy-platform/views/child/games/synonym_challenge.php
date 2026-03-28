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
    <title>YOPY — Akashic Synonym Quest | Victorian Archive</title>
    <!-- Google Fonts: Victorian & Academic Style -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700;900&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <!-- GSAP Core -->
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
            background: #1e1a14;
            font-family: 'Cormorant Garamond', 'Playfair Display', serif;
            position: relative;
            overflow-x: hidden;
            color: #e9e2d0;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('https://www.transparenttextures.com/patterns/aged-paper.png');
            background-repeat: repeat;
            opacity: 0.25;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 20%, rgba(80, 60, 40, 0.4), rgba(20, 15, 10, 0.85));
            pointer-events: none;
            z-index: 0;
        }

        .victorian-wrapper {
            position: relative;
            z-index: 2;
            max-width: 1300px;
            margin: 0 auto;
            padding: 1rem 1.5rem 2rem;
        }

.player-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid var(--neon-cyan);
    background: linear-gradient(135deg, #1a2a4a, #0d1f3c);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0,245,255,0.4);
    flex-shrink: 0;
}
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(25, 20, 16, 0.7);
            backdrop-filter: blur(8px);
            border-radius: 60px;
            border: 1px solid rgba(212, 175, 55, 0.5);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4), inset 0 1px 0 rgba(255, 215, 120, 0.2);
            padding: 8px 20px;
            margin-bottom: 30px;
            font-family: 'Cinzel', serif;
        }

        .topbar-logo {
            font-family: 'Cinzel', serif;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #e9c891, #c9a53b);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            letter-spacing: 2px;
        }

        .topbar-center {
            display: flex;
            gap: 18px;
        }

        .hud-pill {
            background: #2a241e;
            border: 1px solid #d4af37;
            border-radius: 40px;
            padding: 6px 18px;
            font-family: 'Cinzel', monospace;
            font-size: 18px;
            font-weight: 600;
            color: #f3deba;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: inset 0 0 4px rgba(0,0,0,0.5), 0 2px 6px rgba(0,0,0,0.3);
            backdrop-filter: blur(4px);
        }

        .hud-pill.timer.urgent { color: #ffaa66; text-shadow: 0 0 6px #ff7b2c; animation: pulse-gold 0.6s infinite alternate; }

        @keyframes pulse-gold {
            0% { text-shadow: 0 0 2px #ffb347; border-color: #d4af37; }
            100% { text-shadow: 0 0 12px #ffaa33; border-color: #f5cb5c; }
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-buddy {
            background: #1f1913;
            padding: 4px 12px 4px 8px;
            border-radius: 60px;
            border: 1px solid #b48c3c;
            font-family: 'Playfair Display', serif;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .buddy-avatar {
            width: 40px;
            height: 40px;
            background: radial-gradient(circle at 30% 30%, #dbb45c, #8b6946);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 2px 8px gold;
            border: 1px solid #f3cf7a;
        }

        .btn-back {
            background: rgba(0,0,0,0.5);
            border: 1px solid #c9aa4b;
            border-radius: 40px;
            padding: 6px 18px;
            color: #e6d5b3;
            font-family: 'Cinzel', serif;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
            backdrop-filter: blur(4px);
            cursor: pointer;
        }

        .btn-back:hover {
            background: #b49450;
            color: #1e1a14;
            border-color: #f5e2b0;
            box-shadow: 0 0 10px rgba(212,175,55,0.6);
        }

        #screen-difficulty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 70vh;
            gap: 28px;
            position: relative;
            z-index: 5;
        }

        #screen-difficulty h1 {
            font-family: 'Cinzel', serif;
            font-size: 56px;
            background: linear-gradient(135deg, #f7e5b5, #dbb45c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 2px 5px rgba(0,0,0,0.5);
            letter-spacing: 3px;
        }

        .akashic-sub {
            font-family: 'Cormorant Garamond', serif;
            font-size: 18px;
            color: #cdba88;
            font-style: italic;
            border-bottom: 1px dashed #b48c3c;
            padding-bottom: 6px;
        }

        .difficulty-cards {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px 0;
        }

        .diff-card {
            background: #2a231cee;
            backdrop-filter: blur(4px);
            border: 2px solid #b4914b;
            border-radius: 28px;
            padding: 28px 24px;
            text-align: center;
            min-width: 170px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 8px 8px 16px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
        }

        .diff-card.selected {
            border-color: #f5cb5c;
            background: #3c2c1ee0;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.5);
            transform: scale(1.02);
        }

        .diff-icon { font-size: 44px; filter: drop-shadow(2px 2px 0px #5a3e1f); }
        .diff-name { font-family: 'Cinzel', serif; font-size: 28px; font-weight: 700; color: #f3da9b; margin: 12px 0 6px; }
        .diff-info { font-size: 14px; color: #cbbd91; font-family: 'Cormorant Garamond', serif; }
        .diff-badge { background: #2d241b; border: 1px solid #e5bf6b; border-radius: 40px; padding: 4px 12px; display: inline-block; margin-top: 12px; font-weight: bold; color: #ffdfa5; }

        .btn-start {
            background: linear-gradient(145deg, #a77f3a, #6b4e24);
            border: 2px solid #f5cf87;
            border-radius: 60px;
            padding: 14px 48px;
            font-family: 'Cinzel', serif;
            font-size: 24px;
            font-weight: bold;
            color: #ffefcf;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
            transition: all 0.2s;
        }

        .btn-start:hover {
            transform: translateY(-5px);
            background: linear-gradient(145deg, #c6973e, #8b5a2a);
            box-shadow: 0 15px 25px rgba(0,0,0,0.5);
            letter-spacing: 2px;
        }

        #screen-game {
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            position: relative;
            z-index: 5;
        }

        .game-box {
            background: #201b15e0;
            backdrop-filter: blur(12px);
            border-radius: 48px;
            border: 1px solid #e5be6b;
            padding: 35px 20px 40px;
            width: 94%;
            max-width: 560px;
            text-align: center;
            box-shadow: 0 20px 35px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,215,0,0.3);
            position: relative;
        }

        .header {
            font-family: 'Cinzel', serif;
            font-size: 32px;
            color: #f3dcb2;
            text-shadow: 2px 2px 0px #5e3a1f;
            letter-spacing: 3px;
            border-bottom: 2px solid #d4af37;
            display: inline-block;
            padding-bottom: 8px;
        }

        .target-word {
            font-family: 'Cinzel', serif;
            font-size: 68px;
            font-weight: 800;
            color: #ffda99;
            text-shadow: 4px 4px 0 #7a582c;
            margin: 20px 0;
            letter-spacing: 6px;
            word-break: break-word;
        }

        input {
            background: #2a241e;
            border: 2px solid #c9aa4b;
            border-radius: 60px;
            padding: 14px 24px;
            font-size: 24px;
            width: 80%;
            text-align: center;
            font-family: 'Cormorant Garamond', serif;
            font-weight: bold;
            color: #faf0cf;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #fad46c;
            box-shadow: 0 0 12px rgba(255,215,0,0.6);
            background: #352c22;
        }

        #msg {
            font-size: 22px;
            font-weight: bold;
            min-height: 54px;
            font-family: 'Playfair Display', serif;
            letter-spacing: 1px;
        }

        .action-buttons {
            display: flex;
            gap: 18px;
            justify-content: center;
            margin: 16px 0;
        }

        button {
            background: #2c241c;
            border: 1.5px solid #daae5c;
            border-radius: 50px;
            padding: 10px 26px;
            font-family: 'Cinzel', serif;
            font-weight: 600;
            font-size: 18px;
            color: #fbebc0;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 8px black;
        }

        button:hover {
            background: #ad8b49;
            color: #1f1b14;
            border-color: #ffeaac;
            transform: scale(1.02);
        }

        #hint-box {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: center;
        }

        .hint-option {
            background: #2f281fe6;
            border: 2px solid #b4924a;
            border-radius: 48px;
            padding: 8px 22px;
            font-size: 18px;
            font-weight: bold;
            font-family: 'Cormorant Garamond', serif;
            cursor: pointer;
            transition: 0.2s;
            color: #ffe2af;
            backdrop-filter: blur(4px);
        }

        .hint-option:hover {
            background: #dbb253;
            color: #2a1f12;
            border-color: #f5e2a0;
            transform: translateY(-3px);
        }

        #result-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 12, 8, 0.92);
            backdrop-filter: blur(12px);
            z-index: 200;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            font-family: 'Cinzel', serif;
        }

        #result-overlay.show {
            display: flex;
            animation: fadeGlow 0.6s;
        }

        @keyframes fadeGlow {
            0% { opacity: 0; backdrop-filter: blur(0); }
            100% { opacity: 1; backdrop-filter: blur(12px); }
        }

        .result-emoji { font-size: 72px; filter: drop-shadow(0 0 6px gold); }
        .result-title { font-size: 48px; color: #efcf86; }
        .result-score { font-size: 56px; font-weight: 900; color: #fbe49b; text-shadow: 2px 2px 0 #6b4c25; }
        .result-detail { font-size: 20px; color: #cdba88; font-style: italic; }

        .result-btns {
            display: flex;
            gap: 20px;
            margin-top: 18px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-play-again, .btn-menu-out {
            padding: 12px 34px;
            font-family: 'Cinzel', serif;
            font-size: 18px;
            border-radius: 48px;
            border: none;
            cursor: pointer;
        }

        .btn-play-again { background: #b5873a; color: #1f170e; border: 1px solid #f3cf6a; }
        .btn-menu-out { background: #2a221b; border: 1px solid #dbb263; color: #f8e3b0; }

        .submitting-badge {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #211d17cc;
            backdrop-filter: blur(8px);
            border-radius: 40px;
            padding: 8px 20px;
            color: #f1d782;
            font-family: monospace;
            font-size: 14px;
            z-index: 300;
            border-left: 4px solid gold;
            display: none;
        }

        .dust-particle {
            position: fixed;
            pointer-events: none;
            background: radial-gradient(circle, rgba(255,215,120,0.3), transparent);
            border-radius: 50%;
            z-index: 1;
        }

        @media (max-width: 680px) {
            .topbar-center { gap: 8px; }
            .hud-pill { padding: 4px 12px; font-size: 14px; }
            .target-word { font-size: 44px; }
            .header { font-size: 24px; }
        }
    </style>
</head>
<body>

<div class="victorian-wrapper">
    <div class="topbar" id="topbar">
        <div class="topbar-logo">📜 AKASHIC RECORDS</div>
        <div class="topbar-center">
            <div class="hud-pill timer" id="timer-pill"><span>⏳</span><span id="hud-timer">60</span>s</div>
            <div class="hud-pill"><span>🏆</span><span id="hud-score">0</span></div>
            <div class="hud-pill"><span>📖</span><span id="hud-level">Initiate</span></div>
        </div>
        <div class="topbar-right">
             <div class="topbar-player">
            <div class="player-avatar" id="buddy-avatar"></div>
            <span><?= $nickname ?></span>
            <a href="../game-menu/menu.php" class="btn-back">⌂ Grimoire</a>
        </div>
            
        </div>
    </div>

    <!-- Difficulty selection -->
    <div id="screen-difficulty">
        <h1>⚜️ SYNONYM QUEST ⚜️</h1>
        <div class="akashic-sub">“Whisper the forgotten synonyms of the Akashic Codex”</div>
        <div class="difficulty-cards">
            <div class="diff-card selected" data-diff="easy" id="diffEasy">
                <div class="diff-icon">🌿</div>
                <div class="diff-name">Initiate</div>
                <div class="diff-info">Common words<br>8 synonyms each</div>
                <div class="diff-badge">×10 essence</div>
            </div>
            <div class="diff-card" data-diff="medium" id="diffMed">
                <div class="diff-icon">⚜️</div>
                <div class="diff-name">Adept</div>
                <div class="diff-info">Arcane words</div>
                <div class="diff-badge">×20 essence</div>
            </div>
            <div class="diff-card" data-diff="hard" id="diffHard">
                <div class="diff-icon">📜</div>
                <div class="diff-name">Magus</div>
                <div class="diff-info">Ancient lexicon</div>
                <div class="diff-badge">×40 essence</div>
            </div>
        </div>
        <button class="btn-start" id="startBtn">✨ Unlock Grimoire ✨</button>
    </div>

    <!-- Game screen -->
    <div id="screen-game">
        <div class="game-box">
            <div class="header">✧ THE CHRONICLE ✧</div>
            <p style="font-size: 19px; color:#cdbc8d; margin: 5px 0;">INSCRIBE A SYNONYM FOR</p>
            <div id="word" class="target-word">...</div>
            <input id="input" autocomplete="off" placeholder="✍️ ancient synonym...">
            <div id="msg"></div>
            <div class="action-buttons">
                <button id="hintBtn" onclick="showHint();">💠 HINT (-2s)</button>
                <button id="skipBtn" onclick="skipWord();">⏳ SKIP (-3s)</button>
            </div>
            <div id="hint-box"></div>
        </div>
    </div>
</div>

<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🏆</div>
    <div class="result-title" id="result-title">Chronicle sealed</div>
    <div class="result-word">Total Akashic Points</div>
    <div class="result-score" id="result-score-display">0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" id="restartBtn">📖 Rewrite Fate</button>
        <button class="btn-play-again" id="changePathBtn" style="background:#5f4a28;">⚜️ Change Path</button>
        <button class="btn-menu-out" id="exitArchiveBtn">🏛️ Exit Archive</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Quill scribing...</div>

<script>
    // ---- MOCK DATA & STANDALONE FRONTEND ----
    const MOCK_SESSION = "akashic_mock_" + Date.now();
    let gameOverShown = false;
    let currentDifficulty = 'easy';
    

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
    
    // Difficulty selection UI
    function selectDiff(el, diff) {
        document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        currentDifficulty = diff;
        gsap.to(el, { scale: 1.02, duration: 0.2, yoyo: true, repeat: 1, ease: "power1" });
    }
    document.getElementById('diffEasy').onclick = () => selectDiff(document.getElementById('diffEasy'), 'easy');
    document.getElementById('diffMed').onclick = () => selectDiff(document.getElementById('diffMed'), 'medium');
    document.getElementById('diffHard').onclick = () => selectDiff(document.getElementById('diffHard'), 'hard');
    
    // ---- THE GAME CLASS (pure frontend) ----
    class SynonymGame {
        constructor() {
            // Synonym vaults (full victorian lexicon)
            this.database = {
                easy: { 
                    happy:['joyful','glad','cheerful'], brave:['bold','fearless'], fast:['quick','rapid','speedy'], 
                    strong:['powerful','tough'], smart:['clever','bright'], cold:['chilly','cool'], bright:['shiny','light'], 
                    small:['tiny','little'], angry:['mad','upset'], quiet:['silent','calm'], big:['large','huge'], 
                    sad:['unhappy','gloomy'], hot:['warm','burning'], loud:['noisy','rowdy'], good:['nice','great'] 
                },
                medium: { 
                    happy:['delighted','content'], brave:['courageous','valiant'], fast:['swift','speedy'], 
                    strong:['robust','solid'], smart:['intelligent','wise'], cold:['freezing','icy'], bright:['brilliant','vivid'], 
                    small:['compact','miniature'], angry:['furious','annoyed'], quiet:['peaceful','still'], big:['enormous','massive'], 
                    sad:['melancholy','sorrowful'], hot:['scorching','sweltering'], loud:['deafening','thunderous'], good:['excellent','superb'] 
                },
                hard: { 
                    happy:['elated','ecstatic'], brave:['heroic','dauntless'], fast:['fleet','hasty'], 
                    strong:['sturdy','resilient'], smart:['perceptive','insightful'], cold:['frigid','glacial'], bright:['radiant','luminous'], 
                    small:['diminutive','petite'], angry:['irate','enraged'], quiet:['tranquil','serene'], big:['colossal','gigantic'], 
                    sad:['despondent','heartbroken'], hot:['blazing','torrid'], loud:['booming','ear-splitting'], good:['outstanding','phenomenal'] 
                }
            };
            this.synonymsMap = new Map();
            this.remainingKeys = [];
            this.score = 0;
            this.time = 60;
            this.streak = 0;
            this.multiplier = 1;
            this.difficulty = 'easy';
            this.currentWord = '';
            this.highScore = parseInt(localStorage.getItem('yopySynonymHighScore') || '0');
            this.timerInterval = null;
        }
        
        normalize(w) { return w.trim().toLowerCase(); }
        
        loadWords() {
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
        
        init() {
            this.loadWords();
            this.start();
        }
        
        start() {
            document.getElementById('input').disabled = false;
            document.getElementById('input').value = '';
            this.nextWord();
            if (this.timerInterval) clearInterval(this.timerInterval);
            this.timerInterval = setInterval(() => {
                this.time--;
                document.getElementById('hud-timer').textContent = this.time;
                if (this.time <= 0) {
                    clearInterval(this.timerInterval);
                    this.endGame();
                }
                if(this.time <= 10) document.getElementById('timer-pill').classList.add('urgent');
                else document.getElementById('timer-pill').classList.remove('urgent');
            }, 1000);
        }
        
        nextWord() {
            if (this.remainingKeys.length === 0) this.loadWords();
            const idx = Math.floor(Math.random() * this.remainingKeys.length);
            this.currentWord = this.remainingKeys.splice(idx, 1)[0];
            const wordEl = document.getElementById('word');
            gsap.killTweensOf(wordEl);
            gsap.fromTo(wordEl, { scale: 0.6, rotationY: -30, opacity: 0 }, { scale: 1, rotationY: 0, opacity: 1, duration: 0.5, ease: "backOut" });
            wordEl.textContent = this.currentWord;
            document.getElementById('hint-box').innerHTML = '';
            document.getElementById('msg').textContent = '';
        }
        
        checkAnswer(val) {
            const inputClean = this.normalize(val);
            const synonymsList = this.synonymsMap.get(this.currentWord);
            if (synonymsList && synonymsList.includes(inputClean)) {
                this.streak++;
                this.multiplier = 1 + Math.floor(this.streak / 3);
                const gain = 10 * this.multiplier;
                this.score += gain;
                this.time = Math.min(this.time + 3, 99);
                document.getElementById('hud-score').textContent = this.score;
                this.displayMessage(`✔ +${gain} (x${this.multiplier})`, '#b6d7a8');
                this.etherealSparkles();
                this.checkLevelUp();
                gsap.to('#hud-score', { scale: 1.3, duration: 0.2, yoyo: true, repeat: 1, ease: "power1" });
                this.nextWord();
            } else {
                this.streak = 0;
                this.multiplier = 1;
                this.displayMessage("✖ Not recorded in the Akasha", '#e6b87e');
            }
        }
        
        checkLevelUp() {
            let changed = false;
            if (this.score > 120 && this.difficulty === 'easy') { this.difficulty = 'medium'; changed = true; }
            else if (this.score > 280 && this.difficulty === 'medium') { this.difficulty = 'hard'; changed = true; }
            if (changed) {
                this.loadWords();
                let levelName = this.difficulty === 'easy' ? 'Initiate' : (this.difficulty === 'medium' ? 'Adept' : 'Magus');
                document.getElementById('hud-level').textContent = levelName;
                this.displayMessage(`🌟 LEVEL UP! ${levelName}`, '#f5cb5c');
                gsap.to('#hud-level', { scale: 1.4, duration: 0.3, yoyo: true, repeat: 1 });
            }
        }
        
        showHint() {
            const box = document.getElementById('hint-box');
            const list = this.synonymsMap.get(this.currentWord);
            if (!list || list.length === 0) return;
            const correct = list[Math.floor(Math.random() * list.length)];
            let pool = [];
            this.synonymsMap.forEach((arr, key) => { if (key !== this.currentWord) pool.push(...arr); });
            pool = [...new Set(pool)];
            pool.sort(() => Math.random() - 0.5);
            let options = [correct];
            for (let w of pool) { if (options.length >= 4) break; if (!options.includes(w)) options.push(w); }
            options.sort(() => Math.random() - 0.5);
            box.innerHTML = '';
            options.forEach(opt => {
                let div = document.createElement('div');
                div.className = 'hint-option';
                div.textContent = opt;
                div.onclick = () => {
                    if (opt === correct) { 
                        this.displayMessage("✔ Oracle's guidance!", '#b9f6ca'); 
                        this.checkAnswer(opt); 
                    } else { 
                        this.displayMessage("✖ False whisper (−2s)", '#ffb77c'); 
                        this.time = Math.max(0, this.time - 2); 
                    }
                    box.innerHTML = '';
                };
                box.appendChild(div);
            });
            this.time = Math.max(0, this.time - 2);
        }
        
        skipWord() {
            this.displayMessage("⏭ Skip through the void (−3s)", '#ebc88b');
            this.time = Math.max(0, this.time - 3);
            this.nextWord();
        }
        
        displayMessage(txt, color) {
            const m = document.getElementById('msg');
            m.textContent = txt;
            m.style.color = color;
            gsap.fromTo(m, { scale: 0.8, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3 });
        }
        
        etherealSparkles() {
            for (let i=0;i<16;i++) {
                let spark = document.createElement('div');
                spark.textContent = ['✨','📜','⚜️','🔮','📖'][Math.floor(Math.random()*5)];
                spark.style.cssText = `position:fixed; left:${Math.random()*100}vw; top:-20px; font-size:28px; pointer-events:none; z-index:9999; transition: all 2s ease-out;`;
                document.body.appendChild(spark);
                gsap.to(spark, { y: window.innerHeight+100, x: (Math.random() - 0.5)*200, rotate: Math.random()*360, opacity: 0, duration: 2, ease: "power2.out", onComplete: () => spark.remove() });
            }
        }
        
        endGame() {
            if (gameOverShown) return;
            gameOverShown = true;
            if(this.timerInterval) clearInterval(this.timerInterval);
            const modal = document.getElementById('result-overlay');
            document.getElementById('result-emoji').textContent = this.score > 600 ? '🏆📜' : '📖⚜️';
            document.getElementById('result-title').textContent = 'Chronicle Concluded';
            document.getElementById('result-score-display').textContent = this.score;
            let diffLabel = this.difficulty === 'easy' ? 'INITIATE' : (this.difficulty === 'medium' ? 'ADEPT' : 'MAGUS');
            document.getElementById('result-detail').textContent = `${diffLabel} • ${this.score} Akashic points`;
            modal.classList.add('show');
            if (this.score > this.highScore) { 
                localStorage.setItem('yopySynonymHighScore', this.score);
                this.highScore = this.score;
            }
            this.mockScoreSave();
        }
        
        async mockScoreSave() {
            const badge = document.getElementById('submitting-badge');
            badge.style.display = 'block';
            await new Promise(r => setTimeout(r, 300));
            badge.style.display = 'none';
        }
    }
    
    let activeGame = null;
    
    function startGameFlow() {
        const diffScreen = document.getElementById('screen-difficulty');
        const gameScreen = document.getElementById('screen-game');
        gsap.to(diffScreen, { opacity: 0, duration: 0.5, ease: "power2.in", onComplete: () => {
            diffScreen.style.display = 'none';
            gameScreen.style.display = 'flex';
            gsap.fromTo(gameScreen, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, ease: "backOut" });
            activeGame = new SynonymGame();
            activeGame.difficulty = currentDifficulty;
            activeGame.init();
            gsap.fromTo(".game-box", { scale: 0.95, rotateY: -10 }, { scale: 1, rotateY: 0, duration: 0.6, ease: "elastic.out(1,0.5)" });
            document.getElementById('input').focus();
        }});
    }
    
    function resetToMenu() {
        if (activeGame && activeGame.timerInterval) clearInterval(activeGame.timerInterval);
        document.getElementById('result-overlay').classList.remove('show');
        document.getElementById('screen-game').style.display = 'none';
        document.getElementById('screen-difficulty').style.display = 'flex';
        gameOverShown = false;
        if (activeGame) activeGame = null;
        gsap.fromTo('#screen-difficulty', { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.6 });
    }
    
    function restartGame() { location.reload(); }
    function exitToArchive() { resetToMenu(); }
    
    // Event bindings
    document.getElementById('startBtn').addEventListener('click', startGameFlow);
    // Removed erroneous grimoireExitBtn listener because the element does not exist.
    document.getElementById('restartBtn').addEventListener('click', restartGame);
    document.getElementById('changePathBtn').addEventListener('click', resetToMenu);
    document.getElementById('exitArchiveBtn').addEventListener('click', resetToMenu);
    
    // Game action listeners (delegated, but activeGame exists)
    document.getElementById('input').addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && activeGame) {
            activeGame.checkAnswer(e.target.value);
            e.target.value = '';
        }
    });
    document.getElementById('hintBtn').onclick = () => { if (activeGame) activeGame.showHint(); };
    document.getElementById('skipBtn').onclick = () => { if (activeGame) activeGame.skipWord(); };
    
    // Ambient dust particles
    for(let i=0;i<35;i++) {
        let dust = document.createElement('div');
        dust.classList.add('dust-particle');
        dust.style.width = Math.random()*6+2+'px';
        dust.style.height = dust.style.width;
        dust.style.left = Math.random()*100+'%';
        dust.style.top = Math.random()*100+'%';
        dust.style.opacity = Math.random()*0.3;
        document.body.appendChild(dust);
        gsap.to(dust, { y: 'random(-30, 30)', x: 'random(-20, 20)', duration: 'random(4, 12)', repeat: -1, yoyo: true, ease: "sine.inOut" });
    }
    
    gsap.fromTo(".topbar", { y: -80, opacity: 0 }, { y: 0, opacity: 1, duration: 1, ease: "bounce.out", delay: 0.2 });
    gsap.fromTo(".difficulty-cards .diff-card", { scale: 0.9, opacity: 0, stagger: 0.1 }, { scale: 1, opacity: 1, duration: 0.7, ease: "backOut" });
</script>
</body>
</html>