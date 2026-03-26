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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>IMO Sprint — Underground Examination</title>
    <!-- Fonts: 3B1B style elegant + Kaiji brutalist -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,800;14..32,900&family=Crimson+Pro:ital,wght@0,400;0,600;0,700;1,400&family=Fira+Code:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- GSAP Core -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            user-select: none; /* Kaiji immersion */
        }

        body {
            background: #0B0D14;
            font-family: 'Inter', sans-serif;
            color: #E8EDFF;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* --- 3B1B MATH BLUEPRINT BACKGROUND --- */
        .math-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }
        .bg-grid {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(116, 192, 227, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(116, 192, 227, 0.12) 1px, transparent 1px);
            background-size: 48px 48px;
            animation: driftGrid 90s linear infinite;
        }
        @keyframes driftGrid {
            0% { background-position: 0 0; }
            100% { background-position: 480px 480px; }
        }
        .bg-symbols {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 1600" opacity="0.2"><text x="40" y="100" font-family="monospace" font-size="28" fill="%23D4AF37">∫</text><text x="380" y="340" font-family="monospace" font-size="34" fill="%238CC043">∑</text><text x="620" y="720" font-family="monospace" font-size="42" fill="%2374C0E3">π</text><text x="120" y="950" font-family="monospace" font-size="30" fill="%23D4AF37">∞</text><text x="540" y="1280" font-family="monospace" font-size="36" fill="%238CC043">∇</text><text x="280" y="1520" font-family="monospace" font-size="40" fill="%23F9D71C">∂</text></svg>');
            background-repeat: repeat;
            background-size: 340px;
            mix-blend-mode: overlay;
            animation: floatSymbols 140s linear infinite;
        }
        @keyframes floatSymbols {
            0% { transform: translateY(0px) translateX(0px); }
            100% { transform: translateY(-200px) translateX(50px); }
        }

        /* --- MAIN LAYER --- */
        .game-container {
            position: relative;
            z-index: 10;
            backdrop-filter: blur(2px);
        }

        /* TOPBAR — IMO GOLD PRESTIGE */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 40px;
            background: rgba(8, 10, 18, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.4);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            font-family: 'Fira Code', monospace;
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 3px;
            color: #D4AF37;
            text-transform: uppercase;
        }
        .hud-group {
            display: flex;
            gap: 32px;
        }
        .hud-pill {
            font-family: 'Fira Code', monospace;
            background: rgba(0,0,0,0.6);
            padding: 6px 20px;
            border-radius: 48px;
            border-left: 3px solid #D4AF37;
            font-weight: 500;
            font-size: 1.15rem;
        }
        .buddy-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .buddy-avatar {
            width: 44px;
            height: 44px;
            background: radial-gradient(circle, #2A2C3A, #0A0C14);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            border: 1px solid #D4AF37;
            box-shadow: 0 0 12px rgba(212,175,55,0.3);
        }
        .btn-exit {
            background: transparent;
            border: 1px solid #D4AF37;
            color: #D4AF37;
            padding: 6px 20px;
            border-radius: 60px;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-exit:hover {
            background: #D4AF37;
            color: #0B0D14;
        }

        /* --- DIFFICULTY SCREEN (UNDERGROUND TIERS) --- */
        #screen-difficulty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 90px);
            text-align: center;
            padding: 2rem;
        }
        .zawa-tag {
            font-family: 'Fira Code', monospace;
            color: #FF3E3E;
            letter-spacing: 6px;
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 16px;
            text-shadow: 0 0 10px #FF3E3E;
        }
        .hero-title {
            font-family: 'Crimson Pro', serif;
            font-size: 4.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #FFFFFF, #D4AF37, #74C0E3);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -2px;
        }
        .difficulty-cards {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
            justify-content: center;
            margin: 56px 0 48px;
        }
        .diff-card {
            width: 260px;
            padding: 36px 20px;
            background: rgba(20, 24, 38, 0.7);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        .diff-card.selected {
            border: 2px solid #D4AF37;
            background: rgba(212, 175, 55, 0.1);
            box-shadow: 0 0 28px rgba(212,175,55,0.3);
            transform: translateY(-8px);
        }
        .diff-icon { font-size: 52px; margin-bottom: 18px; }
        .diff-name { font-family: 'Crimson Pro', serif; font-size: 2rem; font-weight: 700; color: #FFE9B6; }
        .diff-stats { font-size: 0.85rem; opacity: 0.7; margin: 12px 0; }
        .multiplier-badge { color: #D4AF37; font-family: 'Fira Code'; font-weight: 600; }
        .best-time { margin-top: 15px; font-size: 0.75rem; }
        .best-time span { color: #D4AF37; font-weight: bold; }
        .btn-commence {
            background: transparent;
            border: 2px solid #D4AF37;
            color: #D4AF37;
            font-size: 1.2rem;
            font-weight: 800;
            padding: 14px 60px;
            border-radius: 60px;
            cursor: pointer;
            transition: 0.25s;
            font-family: 'Inter', sans-serif;
            letter-spacing: 4px;
        }
        .btn-commence:hover {
            background: #D4AF37;
            color: #0B0D14;
            transform: scale(1.02);
        }

        /* --- COUNTDOWN (GSAP THEATRICS) --- */
        #screen-countdown {
            display: none;
            align-items: center;
            justify-content: center;
            height: 80vh;
            flex-direction: column;
        }
        .countdown-number {
            font-family: 'Fira Code', monospace;
            font-size: 140px;
            font-weight: 800;
            background: linear-gradient(45deg, #D4AF37, #FFAA33);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* --- GAME ARENA: IMO FOCUS RING --- */
        #screen-game {
            display: none;
            flex-direction: column;
            height: calc(100vh - 84px);
        }
        .progress-imo {
            height: 4px;
            background: #2A2E3F;
            width: 100%;
        }
        .progress-fill {
            height: 4px;
            background: linear-gradient(90deg, #D4AF37, #8CC043);
            width: 0%;
            transition: width 0.2s ease;
        }
        .equation-stage {
            flex: 1;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .equation-scroll {
            height: 100%;
            overflow-y: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .equation-scroll::-webkit-scrollbar { display: none; }
        .eq-spacer { height: 40vh; flex-shrink: 0; }
        .eq-item {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Crimson Pro', serif;
            font-size: 3.2rem;
            font-weight: 500;
            color: rgba(255,255,240,0.35);
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
            letter-spacing: 2px;
        }
        .eq-item.active {
            color: #F9F6E0;
            text-shadow: 0 0 20px #D4AF37, 0 0 8px rgba(116,192,227,0.6);
            font-size: 3.8rem;
            font-weight: 700;
            transform: scale(1.02);
        }
        .focus-ring {
            position: absolute;
            left: 10%;
            width: 80%;
            height: 130px;
            top: 50%;
            transform: translateY(-50%);
            border-left: 3px solid #D4AF37;
            border-right: 3px solid #D4AF37;
            border-radius: 20px;
            pointer-events: none;
            box-shadow: 0 0 40px rgba(212,175,55,0.5);
            z-index: 5;
            background: radial-gradient(ellipse at center, rgba(212,175,55,0.08) 0%, transparent 80%);
        }
        /* action buttons */
        .action-bar {
            display: flex;
            height: 100px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        .judge-action {
            flex: 1;
            border: none;
            font-family: 'Inter', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.07s linear;
            background: #12141E;
            letter-spacing: 6px;
        }
        .judge-false {
            color: #FF4D4D;
            border-top: 5px solid #FF4D4D;
        }
        .judge-true {
            color: #8CC043;
            border-top: 5px solid #8CC043;
        }
        .judge-action:active { filter: brightness(1.2); transform: scale(0.97); }

        /* --- ZAWA EFFECT CONTAINER --- */
        #zawa-layer {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 200;
        }
        .zawa-burst {
            position: absolute;
            font-family: 'Fira Code', monospace;
            font-weight: 900;
            color: #FF3E3E;
            text-shadow: 0 0 15px #FF0000, 0 0 30px rgba(255,0,0,0.7);
            white-space: nowrap;
            font-size: 42px;
        }

        /* RESULT OVERLAY — MEDAL CEREMONY */
        #result-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.95);
            backdrop-filter: blur(24px);
            z-index: 300;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 24px;
            text-align: center;
        }
        .medal-icon { font-size: 90px; filter: drop-shadow(0 0 18px gold); }
        .final-title { font-family: 'Crimson Pro', serif; font-size: 48px; font-weight: 700; color: #D4AF37; }
        .final-time-number { font-family: 'Fira Code'; font-size: 80px; font-weight: 800; color: #FFF; }
        .penalty-line { font-family: monospace; font-size: 20px; color: #FF7777; }
        .result-buttons { display: flex; gap: 24px; margin-top: 20px; }
        .btn-rematch, .btn-return { background: transparent; border: 2px solid #D4AF37; padding: 12px 36px; border-radius: 48px; color: #D4AF37; font-weight: bold; cursor: pointer; transition: 0.2s; font-size: 18px; }

        .submitting-badge {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #000000aa;
            backdrop-filter: blur(8px);
            padding: 8px 18px;
            border-radius: 40px;
            display: none;
            z-index: 400;
            font-family: monospace;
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
    translate: -35px -5px;
}
    </style>
</head>
<body>

<div class="math-canvas">
    <div class="bg-grid"></div>
    <div class="bg-symbols"></div>
</div>
<div id="zawa-layer"></div>

<div class="game-container">
    <div class="topbar">
        <div class="logo">⚛ IMO · UNDERGROUND SPRINT</div>
        <div class="hud-group">
            <div class="hud-pill">⏱ <span id="hud-timer">0.00</span>s</div>
            <div class="hud-pill">🎯 <span id="hud-progress">0/0</span></div>
        </div>
        <div class="buddy-area">
            <div class="topbar-player">
            <div class="player-avatar" id="buddy-avatar"></div>
            <span><?= $nickname ?></span>
             <a href="../game-menu/menu.php" class="btn-exit">← ESCAPE</a>
        </div>
           
        </div>
    </div>

    <!-- DIFFICULTY SELECTION -->
    <div id="screen-difficulty">
        <div class="zawa-tag">【 ZAWA ZAWA 】</div>
        <div class="hero-title">MATHEMATICAL DUEL</div>
        <div class="difficulty-cards" id="difficulty-cards">
            <div class="diff-card" data-diff="easy">
                <div class="diff-icon">🌱</div>
                <div class="diff-name">ROOKIE</div>
                <div class="diff-stats">10 questions · Tables 1–5</div>
                <div class="multiplier-badge">×1.0 PRESTIGE</div>
                <div class="best-time">🏆 BEST: <span id="best-easy">—</span>s</div>
            </div>
            <div class="diff-card" data-diff="medium">
                <div class="diff-icon">⚔️</div>
                <div class="diff-name">SCHOLAR</div>
                <div class="diff-stats">25 questions · Tables 1–9</div>
                <div class="multiplier-badge">×2.0 PRESTIGE</div>
                <div class="best-time">🏆 BEST: <span id="best-medium">—</span>s</div>
            </div>
            <div class="diff-card" data-diff="hard">
                <div class="diff-icon">💎</div>
                <div class="diff-name">GRANDMASTER</div>
                <div class="diff-stats">50 questions · Tables 1–12</div>
                <div class="multiplier-badge">×3.0 PRESTIGE</div>
                <div class="best-time">🏆 BEST: <span id="best-hard">—</span>s</div>
            </div>
        </div>
        <button class="btn-commence" id="start-game-btn">ENTER THE ARENA</button>
    </div>

    <!-- COUNTDOWN -->
    <div id="screen-countdown">
        <div class="countdown-number" id="countdown-number">3</div>
        <div style="font-family: monospace; letter-spacing: 6px;">EXAMINATION STARTS IN</div>
    </div>

    <!-- GAME SCREEN -->
    <div id="screen-game">
        <div class="progress-imo"><div class="progress-fill" id="progress-fill"></div></div>
        <div class="equation-stage">
            <div class="focus-ring"></div>
            <div class="equation-scroll" id="equation-scroll">
                <div class="eq-spacer"></div>
                <div id="eq-list-container"></div>
                <div class="eq-spacer"></div>
            </div>
        </div>
        <div class="action-bar">
            <button class="judge-action judge-false" id="btn-wrong" onclick="judge(false)">✗ FALSE</button>
            <button class="judge-action judge-true" id="btn-right" onclick="judge(true)">✓ TRUE</button>
        </div>
    </div>

    <!-- RESULT OVERLAY -->
    <div id="result-overlay">
        <div class="medal-icon" id="result-emoji">🏅</div>
        <div class="final-title" id="result-title">MEDAL WORTHY</div>
        <div class="final-time-number" id="result-time">0.00s</div>
        <div class="penalty-line">⚡ PENALTY: +<span id="res-penalty">0.0</span>s</div>
        <div class="result-buttons">
            <button class="btn-rematch" onclick="resetToMenu()">REMATCH</button>
            <button class="btn-return" onclick="goMenu()">MENU</button>
        </div>
    </div>
    <div class="submitting-badge" id="submitting-badge">⏳ SUBMITTING SCORE...</div>
</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
    // ---- PHP VARIABLES ----
    const GAME_ID    = 'math_sprint';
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
    // ---- GLOBAL STATE ----
    let gameState = 'INIT'; // INIT, PLAYING, DONE
    let difficulty = 'easy';
    let equations = [];          // {display, correct}
    let playerGuesses = [];
    let currentIdx = 0;
    let timerInterval = null;
    let timePlayed = 0;
    let penaltyTime = 0;
    let serverSessionId = SESSION_ID;
    let collector = null;

    const DIFF_CONFIG = {
        easy:   { questions: 10, maxFactor: 5,  mult: 1 },
        medium: { questions: 25, maxFactor: 9,  mult: 2 },
        hard:   { questions: 50, maxFactor: 12, mult: 3 }
    };

    // BEST SCORES (sessionStorage)
    const BEST_KEYS = { easy:'ms_best_easy', medium:'ms_best_medium', hard:'ms_best_hard' };
    function loadBestTimes() {
        ['easy','medium','hard'].forEach(d => {
            let val = sessionStorage.getItem(BEST_KEYS[d]);
            document.getElementById(`best-${d}`).innerText = val ? val : '—';
        });
    }
    function updateBestTime(diff, finalTimeSec) {
        let key = BEST_KEYS[diff];
        let currentBest = parseFloat(sessionStorage.getItem(key));
        if (!currentBest || finalTimeSec < currentBest) {
            sessionStorage.setItem(key, finalTimeSec.toFixed(1));
            document.getElementById(`best-${diff}`).innerText = finalTimeSec.toFixed(1);
            gsap.to(`#best-${diff}`, {scale:1.3, duration:0.2, yoyo:true, repeat:1});
        }
    }

    // ---- EQUATION GENERATOR (ORIGINAL LOGIC) ----
    function getRandomInt(max) { return Math.floor(Math.random() * max) + 1; }
    function generateEquations() {
        const cfg = DIFF_CONFIG[difficulty];
        const q = cfg.questions;
        const maxF = cfg.maxFactor;
        const correctCount = getRandomInt(q - 1);
        const wrongCount = q - correctCount;
        let arr = [];
        for (let i = 0; i < correctCount; i++) {
            const a = getRandomInt(maxF), b = getRandomInt(maxF);
            arr.push({ display: `${a} × ${b} = ${a * b}`, correct: true });
        }
        for (let i = 0; i < wrongCount; i++) {
            const a = getRandomInt(maxF), b = getRandomInt(maxF);
            const real = a * b;
            const wrongs = [
                `${a} × ${b + 1} = ${real}`,
                `${a} × ${b} = ${real - 1}`,
                `${a + 1} × ${b} = ${real}`,
            ];
            arr.push({ display: wrongs[getRandomInt(3) - 1], correct: false });
        }
        for (let i = arr.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [arr[i], arr[j]] = [arr[j], arr[i]];
        }
        return arr;
    }

    // Render equation list
    function renderEquations() {
        const container = document.getElementById('eq-list-container');
        container.innerHTML = '';
        equations.forEach((eq, idx) => {
            const div = document.createElement('div');
            div.className = 'eq-item';
            div.id = `eq-${idx}`;
            div.innerText = eq.display;
            container.appendChild(div);
        });
    }

    function updateActiveHighlight() {
        document.querySelectorAll('.eq-item').forEach(el => el.classList.remove('active'));
        const active = document.getElementById(`eq-${currentIdx}`);
        if (active) {
            active.classList.add('active');
            // smooth scroll into center
            active.scrollIntoView({ behavior: 'smooth', block: 'center' });
            gsap.to('.focus-ring', { scale: 1.02, duration: 0.3, yoyo: true, repeat: 1, ease: "power1.out" });
        }
    }

    function updateProgressUI() {
        const total = equations.length;
        document.getElementById('hud-progress').innerText = `${currentIdx}/${total}`;
        const percent = (currentIdx / total) * 100;
        gsap.to('#progress-fill', { width: `${percent}%`, duration: 0.2 });
    }

    // ZAWA EFFECT (Kaiji tension)
    function triggerZawa(intensity = 1) {
        const container = document.getElementById('zawa-layer');
        for (let i = 0; i < intensity; i++) {
            const zawa = document.createElement('div');
            zawa.className = 'zawa-burst';
            zawa.innerText = Math.random() > 0.6 ? 'ZAWA' : 'ZAWA ZAWA...';
            zawa.style.left = `${15 + Math.random() * 70}vw`;
            zawa.style.top = `${30 + Math.random() * 50}vh`;
            zawa.style.fontSize = `${38 + Math.random() * 40}px`;
            container.appendChild(zawa);
            gsap.fromTo(zawa, { opacity: 0, scale: 0.2, rotation: -30 }, {
                opacity: 1, scale: 1.6, rotation: 20, duration: 0.5, ease: "back.out(1.2)",
                onComplete: () => {
                    gsap.to(zawa, { opacity: 0, y: -120, duration: 0.8, onComplete: () => zawa.remove() });
                }
            });
        }
        // screen shake
        if (intensity > 2) {
            gsap.to('.game-container', { x: 8, duration: 0.05, repeat: 8, yoyo: true, ease: "power1.inOut" });
        }
    }

    // JUDGE CORE
    function judge(guessedCorrect) {
        if (gameState !== 'PLAYING' || currentIdx >= equations.length) return;
        const eq = equations[currentIdx];
        const isHit = (guessedCorrect === eq.correct);
        
        // Visual flash
        const currentEqDiv = document.getElementById(`eq-${currentIdx}`);
        if (isHit) {
            gsap.to(currentEqDiv, { color: "#8CC043", duration: 0.12, yoyo: true, repeat: 1 });
        } else {
            gsap.to(currentEqDiv, { color: "#FF4D4D", duration: 0.1, yoyo: true, repeat: 2 });
            penaltyTime += 0.5;
            triggerZawa(3);
            // Kaiji tension: red flash background
            gsap.to('body', { backgroundColor: '#3a0a0a', duration: 0.1, yoyo: true, repeat: 2, onComplete: () => document.body.style.backgroundColor = '' });
        }
        playerGuesses.push(guessedCorrect);
        if (collector) collector.record(isHit ? 'matches' : 'errors', 1);
        
        currentIdx++;
        updateProgressUI();
        
        if (currentIdx >= equations.length) {
            endGame();
        } else {
            updateActiveHighlight();
        }
    }

    // Timer
    function startTimer() {
        if (timerInterval) clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            if (gameState === 'PLAYING') {
                timePlayed += 0.1;
                document.getElementById('hud-timer').innerText = timePlayed.toFixed(2);
            }
        }, 100);
    }

    // End of match
    async function endGame() {
        if (gameState !== 'PLAYING') return;
        gameState = 'DONE';
        clearInterval(timerInterval);
        if (collector) await collector.flush();
        
        // compute penalties already applied
        const finalTime = timePlayed + penaltyTime;
        updateBestTime(difficulty, finalTime);
        const cfg = DIFF_CONFIG[difficulty];
        let rawScore = Math.max(0, (1000 - finalTime * 10) * cfg.mult);
        const finalScore = Math.round(rawScore);
        
        // Show result overlay
        let medalEmoji = finalTime < 20 ? '🏆' : (finalTime < 40 ? '🥈' : '🥉');
        let titleText = finalTime < 20 ? 'GOLD MEDALIST' : (finalTime < 40 ? 'SILVER TACTICIAN' : 'BRONZE CHALLENGER');
        document.getElementById('result-emoji').innerText = medalEmoji;
        document.getElementById('result-title').innerText = titleText;
        document.getElementById('result-time').innerText = finalTime.toFixed(2) + 's';
        document.getElementById('res-penalty').innerText = penaltyTime.toFixed(1);
        document.getElementById('result-overlay').style.display = 'flex';
        gsap.from('#result-overlay', { opacity: 0, scale: 0.9, duration: 0.6, ease: "back.out" });
        
        // submit score
        const elapsedSec = Math.max(3, Math.round(timePlayed));
        await submitScore(finalScore, elapsedSec);
        gameState = 'SAVED';
    }
    
    async function submitScore(points, completionTime) {
        const badge = document.getElementById('submitting-badge');
        badge.style.display = 'block';
        try {
            await fetch(`../../../games/math_sprint/math_sprint_backend.php?action=score`, {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
            });
        } catch(e) { console.warn(e); }
        finally { badge.style.display = 'none'; }
    }

    // ---- COUNTDOWN SEQUENCE ----
    async function startCountdown() {
        try {
            const res = await fetch(`../../../games/math_sprint/math_sprint_backend.php?action=start`, {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ difficulty })
            });
            const data = await res.json();
            if (data.status === 'success') serverSessionId = data.data.session_id;
        } catch(e) {}
        collector = (typeof BehaviorCollector !== 'undefined') ? new BehaviorCollector(GAME_ID) : { record: () => {}, flush: async () => {} };
        
        equations = generateEquations();
        playerGuesses = [];
        currentIdx = 0;
        timePlayed = 0;
        penaltyTime = 0;
        renderEquations();
        
        // hide difficulty, show countdown
        document.getElementById('screen-difficulty').style.display = 'none';
        const cdDiv = document.getElementById('screen-countdown');
        cdDiv.style.display = 'flex';
        
        let count = 3;
        const cdNum = document.getElementById('countdown-number');
        cdNum.innerText = count;
        await new Promise(resolve => {
            const interval = setInterval(() => {
                count--;
                if (count === 0) {
                    cdNum.innerText = 'GO!';
                    gsap.to(cdNum, { scale: 1.4, duration: 0.2, yoyo: true, repeat: 1 });
                } else if (count < 0) {
                    clearInterval(interval);
                    resolve();
                } else {
                    cdNum.innerText = count;
                    gsap.fromTo(cdNum, { scale: 0.6 }, { scale: 1, duration: 0.3, ease: "back.out" });
                }
            }, 1000);
        });
        
        // launch game
        document.getElementById('screen-countdown').style.display = 'none';
        const gameScreen = document.getElementById('screen-game');
        gameScreen.style.display = 'flex';
        gameState = 'PLAYING';
        updateProgressUI();
        requestAnimationFrame(() => {
            updateActiveHighlight();
            gsap.from('.focus-ring', { opacity: 0, scaleX: 0.8, duration: 0.5, ease: "elastic.out(1,0.5)" });
        });
        startTimer();
    }

    // Difficulty selection & init
    function selectDifficulty(selectedDiff) {
        difficulty = selectedDiff;
        document.querySelectorAll('.diff-card').forEach(card => card.classList.remove('selected'));
        document.querySelector(`.diff-card[data-diff="${selectedDiff}"]`).classList.add('selected');
    }
    document.querySelectorAll('.diff-card').forEach(card => {
        card.addEventListener('click', () => selectDifficulty(card.getAttribute('data-diff')));
    });
    document.getElementById('start-game-btn').addEventListener('click', startCountdown);

    function resetToMenu() {
        document.getElementById('result-overlay').style.display = 'none';
        document.getElementById('screen-game').style.display = 'none';
        document.getElementById('screen-difficulty').style.display = 'flex';
        gameState = 'INIT';
        if (timerInterval) clearInterval(timerInterval);
        loadBestTimes();
    }
    function goMenu() { window.location.href = '../game-menu/menu.php'; }

    // keyboard support
    document.addEventListener('keydown', (e) => {
        if (gameState !== 'PLAYING') return;
        if (e.key === 'ArrowRight' || e.key === 'Enter') { e.preventDefault(); judge(true); }
        if (e.key === 'ArrowLeft' || e.key === ' ') { e.preventDefault(); judge(false); }
    });

    // floating math symbols (3B1B style) during gameplay
    setInterval(() => {
        if (gameState === 'PLAYING') {
            const symbol = document.createElement('div');
            symbol.innerText = ['∫', '∑', 'π', '∞', '∇', 'Δ', '∂', 'ℝ', 'ℂ'][Math.floor(Math.random() * 9)];
            symbol.style.position = 'fixed';
            symbol.style.left = Math.random() * 90 + 'vw';
            symbol.style.bottom = '-30px';
            symbol.style.fontSize = 28 + Math.random() * 38 + 'px';
            symbol.style.color = `rgba(212, 175, 55, 0.25)`;
            symbol.style.pointerEvents = 'none';
            symbol.style.zIndex = '1';
            document.body.appendChild(symbol);
            gsap.to(symbol, { y: -window.innerHeight - 100, duration: 8 + Math.random() * 10, ease: "none", onComplete: () => symbol.remove() });
        }
    }, 1400);

    loadBestTimes();
    // default select easy
    document.querySelector('.diff-card[data-diff="easy"]').classList.add('selected');
</script>
</body>
</html>