<?php
// views/child/games/simon_says.php
// YOPY Simon Says Game | Thème : Ori & Djembe – Forêt mystique et rythmes africains
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    header('Location: ../../../views/auth/login.php'); exit;
}
$nickname  = htmlspecialchars($_SESSION['username']  ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>YOPY — Simon des Esprits • Ori & Djembe</title>

<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Rubik+Glitch&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/CustomEase.min.js"></script>

<style>
    /* Update this to match your new class name */
.buddy-avatar {
    width: 44px;
    height: 44px;
    background: radial-gradient(circle, #4A7C5C, #2A4A3A);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 2px solid var(--spirit-gold);
    box-shadow: 0 0 12px rgba(255,200,100,0.6);
}

/* This ensures the SVG fills the space without being cut off */
.buddy-avatar svg {
    width: 75%;
    height: 75%;
    display: block;
}
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    user-select: none;
}

:root {
    --forest-dark:   #1A3A2A;
    --forest-mid:    #2C5A3E;
    --forest-light:  #4A7C5C;
    --earth:         #8B5A2B;
    --clay:          #C77E3A;
    --spirit-gold:   #FFD966;
    --spirit-green:  #A2D96C;
    --spirit-blue:   #6AB0DE;
    --ember:         #F4A261;
    --bg-gradient:   linear-gradient(145deg, #1E3A2F, #0F2A1F);
    --panel-glass:   rgba(30, 40, 30, 0.65);
    --shadow-soft:   0 20px 35px rgba(0,0,0,0.3);
    --shadow-glow:   0 0 15px rgba(100,200,100,0.4);
    --border-radius: 28px;
}

html, body {
    height: 100%;
    overflow-x: hidden;
}

body {
    font-family: 'Quicksand', sans-serif;
    background: var(--bg-gradient);
    color: #F0F0E0;
    min-height: 100vh;
    position: relative;
    cursor: default;
}

/* ───── FOREST BACKGROUND (animé) ───── */
#forest-canvas {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
}

.bg-mist {
    position: fixed;
    inset: 0;
    background: radial-gradient(ellipse at 30% 40%, rgba(30,50,30,0.4) 0%, transparent 70%);
    z-index: 1;
    pointer-events: none;
    animation: driftMist 12s infinite alternate;
}

@keyframes driftMist {
    0% { opacity: 0.4; transform: translateX(0) scale(1); }
    100% { opacity: 0.8; transform: translateX(3%) scale(1.05); }
}

/* ───── TOPBAR (style bois / lianes) ───── */
.topbar {
    position: relative;
    z-index: 20;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 24px;
    background: linear-gradient(135deg, rgba(30,40,25,0.9), rgba(20,30,18,0.95));
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(210,180,100,0.3);
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}

.topbar-logo {
    font-family: 'Rubik Glitch', cursive;
    font-size: 1.3rem;
    letter-spacing: 2px;
    background: linear-gradient(135deg, #E6C87E, #F4A261);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 0 0 8px rgba(230,200,126,0.4);
}

.topbar-score {
    font-weight: 700;
    font-size: 1.4rem;
    color: var(--spirit-gold);
    text-shadow: 0 0 6px #FFB347;
}

.topbar-player {
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(0,0,0,0.3);
    padding: 4px 16px 4px 12px;
    border-radius: 60px;
    backdrop-filter: blur(4px);
}

.player-avatar {
    width: 44px;
    height: 44px;
    background: radial-gradient(circle, #4A7C5C, #2A4A3A);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 2px solid var(--spirit-gold);
    box-shadow: 0 0 12px rgba(255,200,100,0.6);
}

.player-avatar img {
    width: 70%;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
}

.btn-home {
    background: rgba(0,0,0,0.4);
    border: 1px solid rgba(210,180,100,0.5);
    color: #FFE0A3;
    padding: 8px 18px;
    border-radius: 40px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.85rem;
    backdrop-filter: blur(4px);
}

.btn-home:hover {
    background: rgba(100,150,80,0.4);
    border-color: var(--spirit-gold);
    box-shadow: 0 0 12px rgba(210,180,100,0.5);
}

/* ───── DIFFICULTY SCREEN ───── */
#screen-difficulty {
    position: relative;
    z-index: 10;
    padding: 40px 20px;
    min-height: calc(100vh - 80px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 40px;
}

.diff-title {
    font-family: 'Rubik Glitch', cursive;
    font-size: clamp(2rem, 8vw, 3.5rem);
    text-align: center;
    background: linear-gradient(135deg, #E6C87E, #F4A261, #C77E3A);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    filter: drop-shadow(0 0 12px rgba(210,180,100,0.5));
    letter-spacing: 2px;
}

.diff-subtitle {
    font-size: 0.85rem;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: #C9B37C;
    margin-top: -10px;
}

.diff-grid {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
    justify-content: center;
    max-width: 800px;
}

.diff-card {
    background: rgba(30,45,35,0.8);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(210,180,100,0.3);
    border-radius: 32px;
    padding: 24px 20px;
    width: 190px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.2,0.9,0.4,1.1);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    
}

.diff-card:hover {
    transform: translateY(-8px);
    border-color: var(--spirit-gold);
    background: rgba(50,70,45,0.9);
    box-shadow: 0 18px 30px rgba(0,0,0,0.3), 0 0 20px rgba(210,180,100,0.2);

}

.diff-card.selected {
    border: 2px solid var(--spirit-gold);
    background: linear-gradient(135deg, rgba(70,110,70,0.8), rgba(50,80,45,0.9));
    box-shadow: 0 0 25px rgba(210,180,100,0.5);
}

.diff-icon {
    font-size: 3.2rem;
    margin-bottom: 12px;
    display: block;
}

.diff-name {
    font-weight: 800;
    font-size: 1.4rem;
    margin-bottom: 6px;
}

.diff-desc {
    font-size: 0.75rem;
    opacity: 0.8;
    line-height: 1.3;
}

.diff-badge {
    display: inline-block;
    margin-top: 14px;
    font-size: 0.7rem;
    padding: 4px 12px;
    border-radius: 50px;
    background: rgba(0,0,0,0.3);
    color: var(--spirit-gold);
}

.btn-start {
    background: linear-gradient(135deg, #A67B45, #5E3A1A);
    border: none;
    border-radius: 60px;
    padding: 14px 40px;
    font-weight: bold;
    font-size: 1.3rem;
    color: #FFE6C7;
    font-family: 'Rubik Glitch', cursive;
    letter-spacing: 3px;
    cursor: pointer;
    transition: 0.2s;
    box-shadow: 0 12px 20px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    gap: 12px;
}

.btn-start:hover {
    transform: translateY(-3px);
    filter: brightness(1.1);
    box-shadow: 0 18px 28px rgba(0,0,0,0.4), 0 0 20px rgba(210,180,100,0.5);
}

/* ───── GAME SCREEN ───── */
#screen-game {
    position: relative;
    z-index: 10;
    padding: 20px;
    min-height: calc(100vh - 80px);
    display: flex;
    justify-content: center;
    align-items: center;
    display: none;
}

.game-container {
    max-width: 550px;
    width: 100%;
    background: rgba(20,35,25,0.7);
    backdrop-filter: blur(20px);
    border-radius: 56px;
    padding: 20px 20px 35px;
    border: 1px solid rgba(210,180,100,0.3);
    box-shadow: var(--shadow-soft);
}

/* HUD */
.hud-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.hud-stat {
    background: rgba(0,0,0,0.4);
    border-radius: 60px;
    padding: 8px 18px;
    text-align: center;
    flex: 1;
    backdrop-filter: blur(4px);
    border: 1px solid rgba(210,180,100,0.2);
}

.hud-label {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #C9B37C;
}

.hud-value {
    font-size: 1.8rem;
    font-weight: 800;
    line-height: 1;
    margin-top: 4px;
    color: var(--spirit-gold);
    text-shadow: 0 0 8px #FFB347;
}

/* Progress bar (style liane) */
.progress-bar {
    background: rgba(0,0,0,0.4);
    border-radius: 20px;
    height: 8px;
    margin: 20px 0;
    overflow: hidden;
}

#progress-fill {
    width: 0%;
    height: 100%;
    background: linear-gradient(90deg, #FFD966, #F4A261);
    border-radius: 20px;
    transition: width 0.3s ease;
}

/* Simon board (4 tambours) */
/* Simon board (4 tambours) – couleurs vives et claires */
.simon-board {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    margin: 20px 0;
}

.drum-btn {
    aspect-ratio: 1;
    border-radius: 40px;
    cursor: pointer;
    transition: all 0.08s linear;
    box-shadow: 0 15px 25px rgba(0,0,0,0.4), inset 0 2px 4px rgba(255,255,200,0.4);
    border: 2px solid rgba(255,215,0,0.8);
}

.drum-btn:active {
    transform: scale(0.94);
}

.drum-btn.disabled {
    filter: grayscale(0.5);
    pointer-events: none;
    opacity: 0.7;
}

.drum-btn.lit {
    filter: brightness(1.3) saturate(1.2);
    box-shadow: 0 0 0 6px rgba(255,220,100,0.9), 0 0 0 12px rgba(255,200,100,0.5);
    transform: scale(1.02);
    transition: all 0.05s ease-out;
}

/* Couleurs distinctes et lumineuses */
#btn-green  { background: radial-gradient(circle at 30% 35%, #6feb6f, #2ecc71); }
#btn-red    { background: radial-gradient(circle at 70% 60%, #ff8c6f, #e74c3c); }
#btn-yellow { background: radial-gradient(circle at 40% 20%, #fff08c, #f1c40f); }
#btn-blue   { background: radial-gradient(circle at 60% 70%, #7fd6ff, #3498db); }
/* Message status */
#status-msg {
    text-align: center;
    font-size: 1.2rem;
    font-weight: 600;
    background: rgba(0,0,0,0.5);
    padding: 12px;
    border-radius: 50px;
    margin: 12px 0;
    backdrop-filter: blur(4px);
    letter-spacing: 1px;
    color: #FFE6C7;
}

/* Result overlay */
#result-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 200;
    background: rgba(20,30,20,0.9);
    backdrop-filter: blur(12px);
    justify-content: center;
    align-items: center;
    flex-direction: column;
    gap: 20px;
}

#result-overlay.show {
    display: flex;
}

.result-card {
    background: rgba(40,60,45,0.9);
    border-radius: 60px;
    padding: 40px 30px;
    text-align: center;
    width: 80%;
    max-width: 400px;
    border: 1px solid var(--spirit-gold);
    box-shadow: 0 25px 40px rgba(0,0,0,0.5);
}

.result-badge {
    font-size: 5rem;
}

.result-title {
    font-family: 'Rubik Glitch', cursive;
    font-size: 2rem;
    color: var(--spirit-gold);
    margin: 10px 0;
}

.result-stats {
    display: flex;
    justify-content: space-around;
    margin: 20px 0;
}

.stat {
    text-align: center;
}

.stat-val {
    font-size: 2rem;
    font-weight: 800;
    color: #FFD966;
}

.btn-replay {
    background: #A67B45;
    border: none;
    padding: 12px 28px;
    border-radius: 40px;
    font-weight: bold;
    color: #2E241F;
    cursor: pointer;
    transition: 0.2s;
    margin-top: 10px;
}

.btn-replay:hover {
    background: #C98A4A;
    transform: scale(1.02);
}

/* Combo flash */
#combo-flash {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 4rem;
    font-weight: bold;
    font-family: 'Rubik Glitch', cursive;
    color: #FFD966;
    text-shadow: 0 0 20px #F4A261;
    pointer-events: none;
    z-index: 99;
    opacity: 0;
}

/* Particles */
.particle {
    position: fixed;
    pointer-events: none;
    border-radius: 50%;
    z-index: 200;
}

@media (max-width: 550px) {
    .diff-card { width: 150px; padding: 16px; }
    .drum-btn { border-radius: 30px; }
    .game-container { padding: 16px; }
}
</style>
</head>
<body>

<canvas id="forest-canvas"></canvas>
<div class="bg-mist"></div>

<!-- TOPBAR -->
<div class="topbar">
    <button class="btn-home" onclick="goMenu()">← RETOUR</button>
    <div class="topbar-logo">✦ ESPRIT DJEMBE ✦</div>
    <div class="topbar-player">
         <div class="buddy-avatar" id="buddy-avatar"></div>
        <span><?= $nickname ?></span>
        <div class="topbar-score">★ <span id="hud-score-top">0</span></div>
    </div>
</div>

<!-- DIFFICULTY SCREEN -->
<div id="screen-difficulty">
    <div>
        <h1 class="diff-title">SIMON DES ESPRITS</h1>
        <p class="diff-subtitle">ÉCOUTE LA FORÊT • RÉPÈTE LE RYTHME</p>
    </div>

    <div class="diff-grid">
        <div onclick="selectDiff(this,'easy')" class="diff-card selected" data-diff="easy">
            <div class="diff-icon">🍃</div>
            <div class="diff-name">DOUX</div>
            <div class="diff-desc">Rythme lent<br>Esprits calmes</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div onclick="selectDiff(this,'medium')" class="diff-card" data-diff="medium">
            <div class="diff-icon">🌿</div>
            <div class="diff-name">FORÊT</div>
            <div class="diff-desc">Cadence normale<br>Éveil de la mémoire</div>
            <div class="diff-badge">×15 pts</div>
        </div>
        <div onclick="selectDiff(this,'hard')" class="diff-card" data-diff="hard">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">DJEMBE</div>
            <div class="diff-desc">Rythme intense<br>Esprit du feu</div>
            <div class="diff-badge">×20 pts</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">
        <span>▶ COMMENCER</span>
    </button>
</div>

<!-- GAME SCREEN -->
<div id="screen-game">
    <div class="game-container">
        <div class="hud-row">
            <div class="hud-stat"><div class="hud-label">NIVEAU</div><div class="hud-value" id="hud-level">1</div></div>
            <div class="hud-stat"><div class="hud-label">SCORE</div><div class="hud-value" id="hud-score">0</div></div>
            <div class="hud-stat"><div class="hud-label">ERREURS</div><div class="hud-value" id="hud-errors">0</div></div>
        </div>

        <div class="progress-bar"><div id="progress-fill"></div></div>

        <div id="status-msg">🌿 Préparez-vous... 🌿</div>

        <div class="simon-board">
            <div id="btn-green"  class="drum-btn disabled" data-color="green"></div>
            <div id="btn-red"    class="drum-btn disabled" data-color="red"></div>
            <div id="btn-yellow" class="drum-btn disabled" data-color="yellow"></div>
            <div id="btn-blue"   class="drum-btn disabled" data-color="blue"></div>
        </div>

        <div id="highscore-badge" style="text-align:center; margin-top:12px;">🏆 RECORD: <span id="hud-highscore">0</span></div>
    </div>
</div>

<!-- RESULT OVERLAY -->
<div id="result-overlay">
    <div class="result-card">
        <div class="result-badge" id="result-badge">✨</div>
        <div class="result-title" id="result-title">MÉMORISATION RÉUSSIE</div>
        <div class="result-stats">
            <div class="stat"><div class="stat-val" id="res-score">0</div><div>Score</div></div>
            <div class="stat"><div class="stat-val" id="res-level">0</div><div>Niveau</div></div>
            <div class="stat"><div class="stat-val" id="res-errors">0</div><div>Erreurs</div></div>
        </div>
        <button class="btn-replay" onclick="resetToMenu()">🔄 REJOUER</button>
    </div>
</div>

<div id="combo-flash">✦ ESPRIT ✦</div>

<script>
// ----- PHP SESSION DATA -----
let gameState = 'INIT'; 
let difficulty = 'easy';
let pattern = [];
let playerIndex = 0;
let level = 1;
let score = 0;
let errors = 0;
let highScore = 0;
let isShowingSeq = false;
let startTimestamp = null;
let collector = null;

// 2. Then declare constants and PHP-injected variables
const SESSION_ID = '<?php echo $sessionId; ?>'; 
let serverSessionId = SESSION_ID;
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

// ----- STATE -----

// 1. Declare State FIRST


// ... rest of your code (initBuddyAvatar, etc.)

const COLORS = ['green', 'red', 'yellow', 'blue'];

const DIFF_CONFIG = {
    easy:   { flashMs: 750, pauseMs: 350, mult: 10, label: 'Douce' },
    medium: { flashMs: 550, pauseMs: 280, mult: 15, label: 'Forêt' },
    hard:   { flashMs: 380, pauseMs: 220, mult: 20, label: 'Djembe' }
};

// ----- Web Audio (tambours / djembe) -----
let audioCtx;
function initAudio() {
    if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
}

function playDrum(freq, duration, type = 'sine', volume = 0.4, attack=0.01, decay=0.2) {
    initAudio();
    const now = audioCtx.currentTime;
    const osc = audioCtx.createOscillator();
    const gain = audioCtx.createGain();
    osc.type = type;
    osc.frequency.value = freq;
    gain.gain.value = volume;
    gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
    osc.connect(gain).connect(audioCtx.destination);
    osc.start();
    osc.stop(now + duration);
}

// Sons spécifiques djembe
function playDjembeLow() {
    playDrum(120, 0.45, 'triangle', 0.6, 0.01, 0.3);
}
function playDjembeHigh() {
    playDrum(280, 0.3, 'sine', 0.5, 0.005, 0.2);
}
function playCorrectSound() {
    playDjembeHigh();
    setTimeout(() => playDjembeLow(), 120);
}
function playWrongSound() {
    playDrum(80, 0.6, 'sawtooth', 0.4);
}
function playLevelUpSound() {
    playDjembeHigh();
    setTimeout(() => playDjembeLow(), 80);
    setTimeout(() => playDjembeHigh(), 180);
}
function playGameStartSound() {
    playDjembeLow();
    setTimeout(() => playDjembeHigh(), 150);
    setTimeout(() => playDjembeLow(), 280);
}
function playButtonSound(color) {
    let freq = 0;
    switch(color) {
        case 'green':  freq = 160; break;
        case 'red':    freq = 220; break;
        case 'yellow': freq = 280; break;
        case 'blue':   freq = 340; break;
        default: freq = 200;
    }
    playDrum(freq, 0.3, 'sine', 0.5);
}

// ----- HIGH SCORE -----
function loadHighScore() {
    try { highScore = parseInt(sessionStorage.getItem('simon_hs') || '0'); } catch(e) {}
    document.getElementById('hud-highscore').textContent = highScore;
}
function saveHighScore(val) {
    if (val > highScore) {
        highScore = val;
        try { sessionStorage.setItem('simon_hs', highScore); } catch(e) {}
        document.getElementById('hud-highscore').textContent = highScore;
    }
}

// ----- DIFFICULTY SELECTION -----
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ----- START GAME -----
async function startGame() {
    if (gameState !== 'INIT') return;

    // Backend session (optionnel)
    try {
        const res = await fetch(`../../../games/simon_says/simon_says_backend.php?action=start`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    gameState = 'PLAYING';

    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID)
        : { record: () => {}, flush: async () => {} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gameScreen = document.getElementById('screen-game');
    gameScreen.style.display = 'flex';
    gsap.from(gameScreen, { opacity: 0, y: 30, duration: 0.5, ease: 'power2.out' });

    loadHighScore();

    pattern = [];
    playerIndex = 0;
    level = 1;
    score = 0;
    errors = 0;
    startTimestamp = Date.now();
    updateHUD();

    playGameStartSound();

    await nextRound();
}

// ----- NEXT ROUND -----
async function nextRound() {
    playerIndex = 0;
    const cfg = DIFF_CONFIG[difficulty];
    pattern.push(COLORS[Math.floor(Math.random() * 4)]);

    setStatus(`🌱 Niveau ${level} — Écoute la forêt... 🌱`);
    disableBtns();
    isShowingSeq = true;

    await sleep(500);

    if (level > 1) {
        playLevelUpSound();
        await sleep(100);
    }

    for (const color of pattern) {
        await flashBtn(color, cfg.flashMs, cfg.pauseMs);
    }

    isShowingSeq = false;
    enableBtns();
    setStatus(`🎵 À toi de jouer ! Répète le rythme 🎵`);
}

function flashBtn(color, flashMs, pauseMs) {
    return new Promise(resolve => {
        playButtonSound(color);
        const el = document.getElementById(`btn-${color}`);
        el.classList.add('lit');
        setTimeout(() => {
            el.classList.remove('lit');
            setTimeout(resolve, pauseMs);
        }, flashMs);
    });
}

// ----- PLAYER CLICK -----
function onPlayerClick(color) {
    if (isShowingSeq || gameState !== 'PLAYING') return;

    const el = document.getElementById(`btn-${color}`);
    el.classList.add('pressed');
    setTimeout(() => el.classList.remove('pressed'), 150);
    playButtonSound(color);

    if (collector && startTimestamp) {
        collector.record('action_times', Date.now() - startTimestamp);
        startTimestamp = Date.now();
    }

    if (color === pattern[playerIndex]) {
        playerIndex++;
        if (playerIndex === pattern.length) {
            const cfg = DIFF_CONFIG[difficulty];
            score += level * cfg.mult;
            level++;
            saveHighScore(score);
            updateHUD();
            setStatus(`✨ Parfait ! +${level-1 * cfg.mult} points ✨`);
            if (collector) collector.record('matches', 1);

            playCorrectSound();
            flashCombo();

            disableBtns();
            setTimeout(() => nextRound(), 800);
        }
    } else {
        errors++;
        if (collector) { collector.record('errors', 1); collector.record('attempts', 1); }
        playWrongSound();
        updateHUD();
        endGame();
    }
}

function flashCombo() {
    gsap.fromTo('#combo-flash',
        { opacity: 0, scale: 0.5, y: 30 },
        { opacity: 1, scale: 1, y: 0, duration: 0.3, ease: 'back.out(2)',
          onComplete: () => gsap.to('#combo-flash', { opacity: 0, y: -50, delay: 0.4, duration: 0.4 }) }
    );
}

// ----- END GAME -----
async function endGame() {
    if (gameState !== 'PLAYING') return;
    gameState = 'DONE';
    disableBtns();
    saveHighScore(score);

    if (collector) await collector.flush();

    document.getElementById('res-score').textContent = score;
    document.getElementById('res-level').textContent = level-1;
    document.getElementById('res-errors').textContent = errors;
    document.getElementById('result-badge').innerHTML = level > 4 ? '🏆🌿' : '✨🌱';
    document.getElementById('result-title').innerHTML = level > 4 ? 'MAÎTRE DE LA FORÊT' : 'ESPRIT ÉVEILLÉ';

    document.getElementById('result-overlay').classList.add('show');
    gsap.from('.result-card', { scale: 0.8, opacity: 0, duration: 0.5, ease: 'back.out(2)' });

    await submitScore(score, Math.floor((Date.now() - startTimestamp)/1000));
}

async function submitScore(points, completionTime) {
    try {
        await fetch(`../../../games/simon_says/simon_says_backend.php?action=score`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                session_id:      serverSessionId,
                points:          points,
                completion_time: completionTime,
                difficulty:      difficulty
            })
        });
    } catch(e) {}
}

// ----- NAVIGATION -----
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = 'INIT';
    pattern = [];
    playerIndex = 0;
    level = 1;
    score = 0;
    errors = 0;
    updateHUD();
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ----- HELPERS -----
function sleep(ms) { return new Promise(r => setTimeout(r, ms)); }
function setStatus(msg) {
    const el = document.getElementById('status-msg');
    el.style.opacity = 0;
    setTimeout(() => { el.textContent = msg; el.style.opacity = 1; }, 120);
}
function updateHUD() {
    document.getElementById('hud-level').textContent = level;
    document.getElementById('hud-score').textContent = score;
    document.getElementById('hud-score-top').textContent = score;
    document.getElementById('hud-errors').textContent = errors;
    const totalPairs = pattern.length;
    const progress = (playerIndex / totalPairs) * 100;
    document.getElementById('progress-fill').style.width = (isShowingSeq ? 0 : progress) + '%';
}
function disableBtns() {
    document.querySelectorAll('.drum-btn').forEach(b => b.classList.add('disabled'));
}
function enableBtns() {
    document.querySelectorAll('.drum-btn').forEach(b => b.classList.remove('disabled'));
}

// ----- BACKGROUND FOREST (canvas avec particules et lueurs) -----
const canvas = document.getElementById('forest-canvas');
const ctx = canvas.getContext('2d');
let particles = [];

function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

function spawnLeaf() {
    particles.push({
        x: Math.random() * canvas.width,
        y: canvas.height + 5,
        size: Math.random() * 4 + 2,
        vx: (Math.random() - 0.5) * 0.3,
        vy: -(Math.random() * 1.2 + 0.6),
        alpha: Math.random() * 0.5 + 0.2,
        color: `hsla(${80 + Math.random() * 40}, 70%, 55%, 0.6)`
    });
}

function drawForest() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    // silhouettes d'arbres
    ctx.fillStyle = '#1A3A2A';
    for (let i = 0; i < 12; i++) {
        ctx.beginPath();
        ctx.rect( (i * 120 + Math.sin(Date.now() * 0.0005 + i) * 20) % (canvas.width+200) -100, canvas.height-80, 30, 80 );
        ctx.fill();
    }
    // particules
    if (Math.random() < 0.2) spawnLeaf();
    particles = particles.filter(p => p.y > -20 && p.alpha > 0.02);
    particles.forEach(p => {
        p.x += p.vx;
        p.y += p.vy;
        p.alpha -= 0.002;
        ctx.fillStyle = p.color;
        ctx.beginPath();
        ctx.rect(p.x, p.y, p.size, p.size*1.5);
        ctx.fill();
    });
    requestAnimationFrame(drawForest);
}
drawForest();



// ----- ATTACH EVENT LISTENERS -----
document.querySelectorAll('.drum-btn').forEach(btn => {
    btn.addEventListener('click', () => onPlayerClick(btn.dataset.color));
});

// Petite animation d'entrée pour les cartes de difficulté
gsap.from('.diff-card', {
    y: 40,
    opacity: 0.9,
    duration: 1.3,
    stagger: 0.1,
    ease: 'back.out(2.3)',
    delay: 0.3
});
</script>
</body>
</html>