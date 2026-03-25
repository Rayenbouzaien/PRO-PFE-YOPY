<?php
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MEMORY // NEXUS</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/CustomEase.min.js"></script>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --neon-cyan: #00F5FF;
    --neon-magenta: #FF00CC;
    --neon-gold: #FFD700;
    --neon-green: #39FF14;
    --dark-base: #03050A;
    --dark-panel: #080D1A;
    --dark-card: #0B1220;
    --border-glow: rgba(0,245,255,0.3);
    --text-primary: #E8F4FF;
    --text-dim: #4A6080;
    --font-hud: 'Orbitron', monospace;
    --font-body: 'Exo 2', sans-serif;
}

html, body {
    height: 100%;
    overflow-x: hidden;
}

body {
    font-family: var(--font-body);
    background: var(--dark-base);
    color: var(--text-primary);
    min-height: 100vh;
    cursor: default;
}

/* ───── EPIC BACKGROUND ───── */
#bg-canvas {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
}

.bg-layer {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
}

.bg-grid {
    background-image:
        linear-gradient(rgba(0,245,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,245,255,0.04) 1px, transparent 1px);
    background-size: 60px 60px;
    animation: grid-move 20s linear infinite;
}

@keyframes grid-move {
    from { background-position: 0 0; }
    to   { background-position: 60px 60px; }
}

.bg-radial {
    background:
        radial-gradient(ellipse 80% 50% at 20% 30%, rgba(0,245,255,0.06) 0%, transparent 60%),
        radial-gradient(ellipse 60% 40% at 80% 70%, rgba(255,0,204,0.06) 0%, transparent 60%),
        radial-gradient(ellipse 100% 80% at 50% 100%, rgba(8,13,26,0.95) 0%, transparent 100%);
}

/* ───── SCANLINES ───── */
.scanlines::after {
    content: '';
    position: fixed;
    inset: 0;
    background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(0,0,0,0.15) 2px,
        rgba(0,0,0,0.15) 4px
    );
    pointer-events: none;
    z-index: 1;
}

/* ───── TOPBAR ───── */
.topbar {
    position: relative;
    z-index: 10;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 24px;
    background: linear-gradient(180deg, rgba(8,13,26,0.98) 0%, rgba(8,13,26,0.7) 100%);
    border-bottom: 1px solid rgba(0,245,255,0.2);
    backdrop-filter: blur(20px);
}

.topbar::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--neon-cyan), transparent);
    animation: scan-line 3s ease-in-out infinite;
}

@keyframes scan-line {
    0%,100% { opacity: 0.4; }
    50% { opacity: 1; }
}

.topbar-logo {
    font-family: var(--font-hud);
    font-size: 18px;
    font-weight: 900;
    letter-spacing: 4px;
    color: var(--neon-cyan);
    text-shadow: 0 0 20px rgba(0,245,255,0.8), 0 0 40px rgba(0,245,255,0.4);
}

.topbar-score {
    font-family: var(--font-hud);
    font-size: 20px;
    color: var(--neon-gold);
    text-shadow: 0 0 15px rgba(255,215,0,0.6);
    letter-spacing: 2px;
}

.topbar-player {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: var(--font-hud);
    font-size: 12px;
    letter-spacing: 2px;
    color: var(--text-dim);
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

.player-avatar svg {
    width: 38px;
    height: 38px;
    display: block;
}

.btn-home {
    background: transparent;
    border: 1px solid rgba(0,245,255,0.3);
    color: var(--neon-cyan);
    padding: 8px 14px;
    font-family: var(--font-hud);
    font-size: 11px;
    letter-spacing: 2px;
    cursor: pointer;
    border-radius: 4px;
    transition: all 0.3s;
    text-transform: uppercase;
}

.btn-home:hover {
    background: rgba(0,245,255,0.1);
    box-shadow: 0 0 20px rgba(0,245,255,0.3);
    border-color: var(--neon-cyan);
}

/* ───── SCREENS ───── */
#screen-difficulty {
    position: relative;
    z-index: 5;
    padding: 40px 20px;
    min-height: calc(100vh - 65px);
    display: flex;
    flex-direction: column;
    align-items: center;
}

#screen-game {
    position: relative;
    z-index: 5;
    padding: 40px 20px;
    min-height: calc(100vh - 65px);
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* ───── DIFFICULTY SCREEN ───── */
.diff-title {
    font-family: var(--font-hud);
    font-size: clamp(32px, 6vw, 64px);
    font-weight: 900;
    letter-spacing: 8px;
    text-transform: uppercase;
    margin-bottom: 8px;
    background: linear-gradient(135deg, var(--neon-cyan), #fff, var(--neon-magenta));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-align: center;
    filter: drop-shadow(0 0 30px rgba(0,245,255,0.4));
}

.diff-subtitle {
    font-family: var(--font-hud);
    font-size: 12px;
    letter-spacing: 6px;
    color: var(--text-dim);
    margin-bottom: 60px;
    text-align: center;
}

.diff-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    max-width: 780px;
    width: 100%;
    margin-bottom: 50px;
}

.diff-card {
    background: linear-gradient(135deg, rgba(11,18,32,0.9), rgba(8,13,26,0.95));
    border: 1px solid rgba(0,245,255,0.15);
    border-radius: 12px;
    padding: 30px 20px;
    cursor: pointer;
    text-align: center;
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    clip-path: polygon(0 0, calc(100% - 16px) 0, 100% 16px, 100% 100%, 16px 100%, 0 calc(100% - 16px));
}

.diff-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,245,255,0.05), transparent);
    opacity: 0;
    transition: opacity 0.3s;
}

.diff-card:hover::before, .diff-card.selected::before { opacity: 1; }

.diff-card:hover {
    border-color: rgba(0,245,255,0.5);
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 30px rgba(0,245,255,0.15);
}

.diff-card.selected {
    border-color: var(--neon-cyan);
    box-shadow:
        0 0 30px rgba(0,245,255,0.3),
        inset 0 0 30px rgba(0,245,255,0.05),
        0 20px 60px rgba(0,0,0,0.5);
}

.diff-card.selected .diff-icon { filter: drop-shadow(0 0 10px currentColor); }

.diff-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    font-family: var(--font-hud);
    font-size: 9px;
    letter-spacing: 2px;
    padding: 3px 8px;
    border-radius: 2px;
    border: 1px solid currentColor;
}

.diff-badge.easy  { color: var(--neon-green);   border-color: var(--neon-green); }
.diff-badge.medium{ color: var(--neon-gold);    border-color: var(--neon-gold); }
.diff-badge.hard  { color: var(--neon-magenta); border-color: var(--neon-magenta); }

.diff-icon {
    font-size: 48px;
    margin-bottom: 16px;
    display: block;
}

.diff-name {
    font-family: var(--font-hud);
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 3px;
    margin-bottom: 8px;
}

.diff-desc {
    font-size: 12px;
    color: var(--text-dim);
    letter-spacing: 1px;
    line-height: 1.5;
}

.diff-stat {
    margin-top: 16px;
    font-family: var(--font-hud);
    font-size: 11px;
    letter-spacing: 1px;
}

.btn-start {
    position: relative;
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 0;
    font-family: var(--font-hud);
}

.btn-start-inner {
    display: flex;
    align-items: center;
    gap: 16px;
    background: linear-gradient(135deg, rgba(0,245,255,0.15), rgba(0,245,255,0.05));
    border: 1px solid var(--neon-cyan);
    color: var(--neon-cyan);
    padding: 20px 60px;
    font-family: var(--font-hud);
    font-size: 18px;
    font-weight: 700;
    letter-spacing: 6px;
    text-transform: uppercase;
    clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
    transition: all 0.3s;
    box-shadow: 0 0 30px rgba(0,245,255,0.2);
}

.btn-start:hover .btn-start-inner {
    background: linear-gradient(135deg, rgba(0,245,255,0.25), rgba(0,245,255,0.1));
    box-shadow: 0 0 50px rgba(0,245,255,0.4), 0 0 100px rgba(0,245,255,0.2);
    text-shadow: 0 0 20px rgba(0,245,255,0.8);
    transform: scale(1.05);
}

.btn-arrow {
    font-size: 22px;
    animation: pulse-arrow 1.5s ease-in-out infinite;
}

@keyframes pulse-arrow {
    0%,100% { transform: translateX(0); opacity: 0.7; }
    50% { transform: translateX(6px); opacity: 1; }
}

/* ───── GAME SCREEN ───── */
.game-wrapper {
    width: 100%;
    max-width: 800px;
}

/* HUD PANEL */
.hud-panel {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}

.hud-stat {
    background: rgba(8,13,26,0.9);
    border: 1px solid rgba(0,245,255,0.15);
    border-radius: 8px;
    padding: 12px 16px;
    text-align: center;
    position: relative;
    overflow: hidden;
    clip-path: polygon(0 0, calc(100% - 8px) 0, 100% 8px, 100% 100%, 8px 100%, 0 calc(100% - 8px));
}

.hud-stat::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--neon-cyan), transparent);
    opacity: 0.5;
}

.hud-label {
    font-family: var(--font-hud);
    font-size: 9px;
    letter-spacing: 3px;
    color: var(--text-dim);
    text-transform: uppercase;
    margin-bottom: 4px;
}

.hud-value {
    font-family: var(--font-hud);
    font-size: 28px;
    font-weight: 700;
    line-height: 1;
}

.hud-value.cyan   { color: var(--neon-cyan);    text-shadow: 0 0 20px rgba(0,245,255,0.6); }
.hud-value.gold   { color: var(--neon-gold);    text-shadow: 0 0 20px rgba(255,215,0,0.6); }
.hud-value.magenta{ color: var(--neon-magenta); text-shadow: 0 0 20px rgba(255,0,204,0.6); }

/* PROGRESS */
.progress-track {
    height: 4px;
    background: rgba(0,245,255,0.1);
    border-radius: 999px;
    margin-bottom: 20px;
    overflow: visible;
    position: relative;
}

#progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, var(--neon-cyan), var(--neon-magenta));
    border-radius: 999px;
    transition: width 0.5s cubic-bezier(0.23,1,0.32,1);
    box-shadow: 0 0 10px var(--neon-cyan), 0 0 20px rgba(0,245,255,0.5);
    position: relative;
}

#progress-fill::after {
    content: '';
    position: absolute;
    right: -4px; top: -3px;
    width: 10px; height: 10px;
    background: #fff;
    border-radius: 50%;
    box-shadow: 0 0 10px var(--neon-cyan);
}

/* GAME GRID */
.game-arena {
    background: rgba(8,13,26,0.8);
    border: 1px solid rgba(0,245,255,0.1);
    border-radius: 16px;
    padding: 24px;
    position: relative;
    backdrop-filter: blur(20px);
    box-shadow: 0 20px 80px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.05);
}

.game-arena::before {
    content: '';
    position: absolute;
    inset: -1px;
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(0,245,255,0.2), transparent, rgba(255,0,204,0.2));
    z-index: -1;
}

#game-grid {
    display: grid;
    gap: 12px;
}

/* ───── CARDS ───── */
.card {
    aspect-ratio: 1;
    perspective: 1200px;
    cursor: pointer;
}

.card-inner {
    width: 100%;
    height: 100%;
    border-radius: 12px;
    transition: transform 0.55s cubic-bezier(0.23, 1, 0.32, 1);
    transform-style: preserve-3d;
    position: relative;
}

.card.flipped .card-inner { transform: rotateY(180deg); }

.card-back, .card-front {
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    backface-visibility: hidden;
    -webkit-backface-visibility: hidden;
}

.card-back {
    background: linear-gradient(135deg, #0d1929, #0b1524);
    border: 1px solid rgba(0,245,255,0.15);
    overflow: hidden;
    /* pattern overlay via inset box-shadow instead of ::before so flex still works */
    box-shadow: inset 0 0 0 100vmax rgba(0,245,255,0.01);
}

.card-back .card-question {
    font-family: var(--font-hud);
    font-size: clamp(18px, 3vw, 28px);
    color: rgba(0,245,255,0.4);
    text-shadow: 0 0 15px rgba(0,245,255,0.6);
    z-index: 1;
    position: relative;
}

/* diagonal stripe pattern via pseudo on card-back */
.card-back::before {
    content: '';
    position: absolute;
    inset: 0;
    background: repeating-linear-gradient(
        45deg,
        transparent,
        transparent 8px,
        rgba(0,245,255,0.04) 8px,
        rgba(0,245,255,0.04) 9px
    );
    pointer-events: none;
}

.card-front {
    background: linear-gradient(135deg, #111e35, #0d1929);
    border: 1px solid rgba(0,245,255,0.3);
    transform: rotateY(180deg);
    font-size: clamp(22px, 4vw, 40px);
    box-shadow: inset 0 0 30px rgba(0,245,255,0.05);
}

/* Card hover glow effect */
.card:not(.flipped):hover .card-inner {
    transform: rotateY(8deg) rotateX(-4deg) scale(1.05);
}

.card:not(.flipped):hover .card-back {
    border-color: rgba(0,245,255,0.4);
    box-shadow: 0 10px 30px rgba(0,0,0,0.5), 0 0 20px rgba(0,245,255,0.15);
}

/* MATCHED */
.card.matched .card-front {
    background: linear-gradient(135deg, #0a2a1a, #0d2e1e);
    border-color: var(--neon-green);
    box-shadow: 0 0 25px rgba(57,255,20,0.3), inset 0 0 20px rgba(57,255,20,0.05);
}

/* WRONG */
.card.wrong .card-front {
    border-color: var(--neon-magenta);
    animation: wrong-shake 0.4s cubic-bezier(0.36, 0.07, 0.19, 0.97);
}

@keyframes wrong-shake {
    10%, 90% { transform: rotateY(180deg) translateX(-2px); }
    20%, 80% { transform: rotateY(180deg) translateX(4px); }
    30%, 50%, 70% { transform: rotateY(180deg) translateX(-6px); }
    40%, 60% { transform: rotateY(180deg) translateX(6px); }
}

/* ───── RESULT OVERLAY ───── */
#result-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 100;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    background: rgba(3,5,10,0.85);
    backdrop-filter: blur(20px);
}

#result-overlay.show { display: flex; }

.result-frame {
    background: linear-gradient(135deg, rgba(11,18,32,0.98), rgba(8,13,26,0.99));
    border: 1px solid rgba(0,245,255,0.3);
    border-radius: 20px;
    padding: 50px 60px 50px;
    text-align: center;
    max-width: 480px;
    width: 90%;
    box-shadow: 0 0 80px rgba(0,245,255,0.1), 0 40px 100px rgba(0,0,0,0.8);
    position: relative;
    /* removed clip-path & overflow:hidden — they were clipping the replay button */
}

.result-frame::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--neon-cyan), transparent);
}

.result-badge {
    font-size: 72px;
    margin-bottom: 16px;
    display: block;
    animation: float-badge 3s ease-in-out infinite;
}

@keyframes float-badge {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.result-title {
    font-family: var(--font-hud);
    font-size: 36px;
    font-weight: 900;
    letter-spacing: 6px;
    margin-bottom: 8px;
    background: linear-gradient(135deg, var(--neon-cyan), var(--neon-gold));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.result-sub {
    font-family: var(--font-hud);
    font-size: 11px;
    letter-spacing: 4px;
    color: var(--text-dim);
    margin-bottom: 32px;
}

.result-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 36px;
}

.res-stat {
    background: rgba(0,245,255,0.05);
    border: 1px solid rgba(0,245,255,0.1);
    border-radius: 8px;
    padding: 14px;
}

.res-stat-val {
    font-family: var(--font-hud);
    font-size: 24px;
    font-weight: 700;
    color: var(--neon-cyan);
    text-shadow: 0 0 10px rgba(0,245,255,0.5);
}

.res-stat-label {
    font-size: 10px;
    letter-spacing: 2px;
    color: var(--text-dim);
    margin-top: 4px;
}

.btn-replay {
    background: linear-gradient(135deg, rgba(0,245,255,0.15), rgba(0,245,255,0.05));
    border: 1px solid var(--neon-cyan);
    color: var(--neon-cyan);
    padding: 16px 48px;
    font-family: var(--font-hud);
    font-size: 14px;
    letter-spacing: 4px;
    text-transform: uppercase;
    cursor: pointer;
    border-radius: 6px;
    transition: all 0.3s;
    box-shadow: 0 0 20px rgba(0,245,255,0.15);
}

.btn-replay:hover {
    background: linear-gradient(135deg, rgba(0,245,255,0.25), rgba(0,245,255,0.1));
    box-shadow: 0 0 40px rgba(0,245,255,0.3);
    transform: translateY(-2px);
}

/* ───── PARTICLES ───── */
.particle {
    position: fixed;
    pointer-events: none;
    border-radius: 50%;
    z-index: 200;
}

/* ───── COMBO FLASH ───── */
#combo-flash {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-family: var(--font-hud);
    font-size: 48px;
    font-weight: 900;
    letter-spacing: 8px;
    pointer-events: none;
    z-index: 99;
    opacity: 0;
    color: var(--neon-gold);
    text-shadow: 0 0 30px rgba(255,215,0,0.8), 0 0 60px rgba(255,215,0,0.4);
}

/* ───── CORNER DECORATIONS ───── */
.corner-deco {
    position: fixed;
    z-index: 2;
    pointer-events: none;
    opacity: 0.4;
}

.corner-deco.tl { top: 80px; left: 0; }
.corner-deco.tr { top: 80px; right: 0; transform: scaleX(-1); }
.corner-deco.bl { bottom: 0; left: 0; transform: scaleY(-1); }
.corner-deco.br { bottom: 0; right: 0; transform: scale(-1); }

/* ───── RESPONSIVE ───── */
@media (max-width: 600px) {
    .diff-grid { grid-template-columns: 1fr; }
    .topbar-logo { font-size: 14px; letter-spacing: 2px; }
    .hud-value { font-size: 22px; }
    .game-arena { padding: 14px; }
    #game-grid { gap: 8px; }
    .result-stats { grid-template-columns: repeat(3,1fr); }
    .result-frame { padding: 30px 24px; }
}
</style>
</head>
<body class="scanlines">

<!-- BACKGROUND LAYERS -->
<div class="bg-layer bg-grid"></div>
<div class="bg-layer bg-radial"></div>
<canvas id="bg-canvas"></canvas>

<!-- CORNER DECORATIONS -->
<svg class="corner-deco tl" width="120" height="120" viewBox="0 0 120 120">
    <polyline points="0,120 0,0 120,0" fill="none" stroke="#00F5FF" stroke-width="1" opacity="0.6"/>
    <polyline points="20,120 20,20 120,20" fill="none" stroke="#00F5FF" stroke-width="0.5" opacity="0.3"/>
    <circle cx="0" cy="0" r="4" fill="#00F5FF"/>
</svg>
<svg class="corner-deco tr" width="120" height="120" viewBox="0 0 120 120">
    <polyline points="0,120 0,0 120,0" fill="none" stroke="#FF00CC" stroke-width="1" opacity="0.6"/>
    <polyline points="20,120 20,20 120,20" fill="none" stroke="#FF00CC" stroke-width="0.5" opacity="0.3"/>
    <circle cx="0" cy="0" r="4" fill="#FF00CC"/>
</svg>

<!-- COMBO FLASH -->
<div id="combo-flash">MATCH!</div>

<!-- TOPBAR -->
<div class="topbar">
    <button class="btn-home" onclick="goMenu()">◀ MENU</button>
    <div class="topbar-logo">MEMORY // NEXUS</div>
    <div style="display:flex;align-items:center;gap:16px;">
        <div class="topbar-score">★ <span id="hud-score-top">0</span></div>
        <div class="topbar-player">
            <div class="player-avatar" id="buddy-avatar"></div>
            <span><?= $nickname ?></span>
        </div>
    </div>
</div>

<!-- DIFFICULTY SCREEN -->
<div id="screen-difficulty">
    <h1 class="diff-title">MEMORY</h1>
    <p class="diff-subtitle">◈ SELECT DIFFICULTY PROTOCOL ◈</p>

    <div class="diff-grid">
        <div onclick="selectDiff(this,'easy')" class="diff-card selected" data-diff="easy">
            <span class="diff-badge easy">RECRUIT</span>
            <span class="diff-icon">🌐</span>
            <div class="diff-name" style="color:var(--neon-green)">EASY</div>
            <div class="diff-desc">Basic neural pattern<br>recognition training</div>
            <div class="diff-stat" style="color:var(--neon-green)">4×4 · 8 PAIRS</div>
        </div>

        <div onclick="selectDiff(this,'medium')" class="diff-card" data-diff="medium">
            <span class="diff-badge medium">AGENT</span>
            <span class="diff-icon">⚡</span>
            <div class="diff-name" style="color:var(--neon-gold)">MEDIUM</div>
            <div class="diff-desc">Advanced cognitive<br>synchronization matrix</div>
            <div class="diff-stat" style="color:var(--neon-gold)">4×5 · 10 PAIRS</div>
        </div>

        <div onclick="selectDiff(this,'hard')" class="diff-card" data-diff="hard">
            <span class="diff-badge hard">NEXUS</span>
            <span class="diff-icon">💀</span>
            <div class="diff-name" style="color:var(--neon-magenta)">HARD</div>
            <div class="diff-desc">Maximum cortex<br>override sequence</div>
            <div class="diff-stat" style="color:var(--neon-magenta)">6×4 · 12 PAIRS</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">
        <div class="btn-start-inner">
            INITIALIZE <span class="btn-arrow">▶</span>
        </div>
    </button>
</div>

<!-- GAME SCREEN -->
<div id="screen-game" style="display:none;">
    <div class="game-wrapper">

        <div class="hud-panel">
            <div class="hud-stat">
                <div class="hud-label">PAIRS FOUND</div>
                <div class="hud-value cyan" id="hud-pairs">0</div>
            </div>
            <div class="hud-stat">
                <div class="hud-label">ELAPSED</div>
                <div class="hud-value gold" id="hud-time">00:00</div>
            </div>
            <div class="hud-stat">
                <div class="hud-label">ERRORS</div>
                <div class="hud-value magenta" id="hud-errors">0</div>
            </div>
        </div>

        <div class="progress-track">
            <div id="progress-fill"></div>
        </div>

        <div class="game-arena">
            <div id="game-grid"></div>
        </div>

    </div>
</div>

<!-- RESULT OVERLAY -->
<div id="result-overlay">
    <div class="result-frame" id="result-frame">
        <span class="result-badge" id="result-badge">🏆</span>
        <div class="result-title" id="result-title">MISSION COMPLETE</div>
        <div class="result-sub" id="result-sub">◈ ALL PATTERNS SYNCHRONIZED ◈</div>
        <div class="result-stats">
            <div class="res-stat">
                <div class="res-stat-val" id="res-pairs">0</div>
                <div class="res-stat-label">PAIRS</div>
            </div>
            <div class="res-stat">
                <div class="res-stat-val" id="res-time">0s</div>
                <div class="res-stat-label">TIME</div>
            </div>
            <div class="res-stat">
                <div class="res-stat-val" id="res-errors">0</div>
                <div class="res-stat-label">ERRORS</div>
            </div>
        </div>
        <button class="btn-replay" onclick="location.reload()">⟳ RETRY MISSION</button>
    </div>
</div>

<script>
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
const ALL_CARDS = ['🐶','🐱','🐭','🐹','🦊','🐻','🐼','🐸','🐵','🐔','🐧','🐦'];
const DIFF = {
    easy:   { cols: 4, rows: 4, pairs: 8 },
    medium: { cols: 5, rows: 4, pairs: 10 },
    hard:   { cols: 6, rows: 4, pairs: 12 }
};

let difficulty = 'easy';
let first = null, lock = false;
let pairs = 0, errors = 0, time = 0;
let timer = null;

/* ─── BACKGROUND PARTICLES ─── */
const canvas = document.getElementById('bg-canvas');
const ctx = canvas.getContext('2d');
let particles = [];

function resizeCanvas() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

function spawnParticle() {
    particles.push({
        x: Math.random() * canvas.width,
        y: canvas.height + 10,
        vx: (Math.random() - 0.5) * 0.5,
        vy: -(Math.random() * 0.8 + 0.3),
        size: Math.random() * 2 + 0.5,
        alpha: Math.random() * 0.5 + 0.1,
        color: Math.random() > 0.5 ? '#00F5FF' : '#FF00CC'
    });
}

function animateBg() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    if (Math.random() < 0.3) spawnParticle();
    particles = particles.filter(p => p.y > -10 && p.alpha > 0.01);
    particles.forEach(p => {
        p.x += p.vx; p.y += p.vy; p.alpha -= 0.003;
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
        ctx.fillStyle = p.color + Math.floor(p.alpha * 255).toString(16).padStart(2,'0');
        ctx.fill();
    });
    requestAnimationFrame(animateBg);
}
animateBg();

/* ─── GSAP INTRO ─── */
gsap.from('.topbar', { y: -80, autoAlpha: 0, duration: 0.8, ease: 'power4.out', clearProps: 'all' });
gsap.from('.diff-title', { y: 60, autoAlpha: 0, duration: 1, delay: 0.2, ease: 'power4.out', clearProps: 'all' });
gsap.from('.diff-subtitle', { y: 30, autoAlpha: 0, duration: 0.8, delay: 0.4, ease: 'power3.out', clearProps: 'all' });
gsap.from('.diff-card', {
    y: 50, autoAlpha: 0, duration: 0.7, delay: 0.5,
    stagger: 0.12, ease: 'power3.out', clearProps: 'all'
});
gsap.from('.btn-start', { y: 30, autoAlpha: 0, duration: 0.7, delay: 0.9, ease: 'power3.out', clearProps: 'all' });

/* ─── DIFFICULTY SELECT ─── */
function selectDiff(el, d) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = d;
    gsap.from(el, { scale: 0.95, duration: 0.3, ease: 'back.out(2)' });
}

/* ─── START GAME ─── */
function startGame() {
    const tl = gsap.timeline();
    tl.to('#screen-difficulty', {
        autoAlpha: 0, y: -40, duration: 0.5, ease: 'power3.in',
        onComplete: () => {
            document.getElementById('screen-difficulty').style.display = 'none';
            const gameScreen = document.getElementById('screen-game');
            gameScreen.style.display = 'flex';
            gsap.set(gameScreen, { autoAlpha: 1, y: 0 });
            buildGrid();
            timer = setInterval(() => { time++; updateTime(); }, 1000);
        }
    });
}

/* ─── BUILD GRID ─── */
function buildGrid() {
    const cfg = DIFF[difficulty];
    const grid = document.getElementById('game-grid');
    grid.style.gridTemplateColumns = `repeat(${cfg.cols}, 1fr)`;

    let cards = [...ALL_CARDS].slice(0, cfg.pairs);
    cards = [...cards, ...cards].sort(() => Math.random() - 0.5);

    grid.innerHTML = '';
    cards.forEach((c, i) => {
        const el = document.createElement('div');
        el.className = 'card';
        el.innerHTML = `
            <div class="card-inner">
                <div class="card-back"><span class="card-question">?</span></div>
                <div class="card-front">${c}</div>
            </div>`;
        el.onclick = () => flip(el, c);
        grid.appendChild(el);
    });

    /* stagger entrance */
    gsap.from('.game-wrapper', { opacity: 0, duration: 0.5, ease: 'power2.out' });
    gsap.from('.card', {
        scale: 0, opacity: 0, duration: 0.5,
        stagger: { amount: 0.6, from: 'random' },
        ease: 'back.out(1.5)',
        delay: 0.2
    });
}

/* ─── FLIP ─── */
function flip(card, val) {
    if (lock || card.classList.contains('flipped') || card.classList.contains('matched')) return;
    card.classList.add('flipped');

    if (!first) {
        first = { card, val };
        return;
    }

    if (first.val === val) {
        /* MATCH */
        card.classList.add('matched');
        first.card.classList.add('matched');
        pairs++;

        gsap.from([card, first.card], {
            scale: 1.15, duration: 0.4,
            ease: 'back.out(2)', stagger: 0.05
        });

        flashCombo();
        spawnMatchParticles(card);
        updateHUD();
        updateProgress();
        first = null;

    } else {
        /* WRONG */
        errors++;
        card.classList.add('wrong');
        first.card.classList.add('wrong');
        lock = true;

        gsap.to([card, first.card], {
            x: [-6, 6, -4, 4, 0],
            duration: 0.4,
            ease: 'none',
            keyframes: true,
            onComplete: () => {
                const prev = first;
                setTimeout(() => {
                    card.classList.remove('flipped', 'wrong');
                    prev.card.classList.remove('flipped', 'wrong');
                    first = null;
                    lock = false;
                }, 300);
            }
        });

        updateHUD();
    }
}

function flashCombo() {
    gsap.fromTo('#combo-flash',
        { opacity: 0, scale: 0.5, y: 20 },
        { opacity: 1, scale: 1, y: 0, duration: 0.25, ease: 'back.out(2)',
          onComplete: () => gsap.to('#combo-flash', { opacity: 0, y: -30, delay: 0.4, duration: 0.4 }) }
    );
}

function spawnMatchParticles(card) {
    const rect = card.getBoundingClientRect();
    const cx = rect.left + rect.width / 2;
    const cy = rect.top + rect.height / 2;
    const colors = ['#00F5FF','#FFD700','#39FF14','#FF00CC'];

    for (let i = 0; i < 18; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        const size = Math.random() * 8 + 4;
        p.style.cssText = `
            width:${size}px; height:${size}px;
            left:${cx}px; top:${cy}px;
            background:${colors[Math.floor(Math.random()*colors.length)]};
            box-shadow: 0 0 6px currentColor;
        `;
        document.body.appendChild(p);

        const angle = (i / 18) * Math.PI * 2 + Math.random() * 0.5;
        const dist = 60 + Math.random() * 80;
        gsap.to(p, {
            x: Math.cos(angle) * dist,
            y: Math.sin(angle) * dist,
            opacity: 0,
            scale: 0,
            duration: 0.8 + Math.random() * 0.4,
            ease: 'power2.out',
            onComplete: () => p.remove()
        });
    }
}

/* ─── HUD ─── */
function updateHUD() {
    const pEl = document.getElementById('hud-pairs');
    const eEl = document.getElementById('hud-errors');
    pEl.textContent = pairs;
    eEl.textContent = errors;
    gsap.from(pEl, { scale: 1.4, duration: 0.3, ease: 'back.out(2)' });
    gsap.from(eEl, { scale: 1.4, duration: 0.3, ease: 'back.out(2)' });
}

function updateTime() {
    const m = String(Math.floor(time / 60)).padStart(2, '0');
    const s = String(time % 60).padStart(2, '0');
    document.getElementById('hud-time').textContent = `${m}:${s}`;
}

function updateProgress() {
    const total = DIFF[difficulty].pairs;
    document.getElementById('progress-fill').style.width = (pairs / total * 100) + '%';

    if (pairs === total) {
        clearInterval(timer);
        setTimeout(showResult, 800);
    }
}

function showResult() {
    document.getElementById('res-pairs').textContent = pairs;
    document.getElementById('res-time').textContent = `${time}s`;
    document.getElementById('res-errors').textContent = errors;

    const overlay = document.getElementById('result-overlay');
    overlay.classList.add('show');

    /* Reset any lingering GSAP state before animating in */
    gsap.set(['#result-frame', '.result-badge', '.result-title', '.result-sub', '.res-stat', '.btn-replay'],
        { clearProps: 'all' });

    const tl = gsap.timeline();
    tl.from('#result-frame',   { scale: 0.6, autoAlpha: 0, duration: 0.7, ease: 'back.out(2)' })
      .from('.result-badge',   { y: -40, autoAlpha: 0, duration: 0.45, ease: 'bounce.out' }, '-=0.3')
      .from('.result-title',   { y: 20, autoAlpha: 0, duration: 0.4, ease: 'power3.out' }, '-=0.2')
      .from('.result-sub',     { y: 15, autoAlpha: 0, duration: 0.35, ease: 'power3.out' }, '-=0.2')
      .from('.res-stat',       { y: 20, autoAlpha: 0, duration: 0.35, stagger: 0.08, ease: 'power3.out' }, '-=0.1')
      .from('.btn-replay',     { y: 20, autoAlpha: 0, duration: 0.4, ease: 'back.out(1.5)' }, '-=0.1')
      .call(() => gsap.set('.btn-replay', { clearProps: 'all' })); /* guarantee fully visible */

    /* Fireworks */
    for (let i = 0; i < 5; i++) {
        setTimeout(() => {
            spawnFirework(Math.random() * window.innerWidth, Math.random() * window.innerHeight * 0.5);
        }, i * 250);
    }
}

function spawnFirework(x, y) {
    const colors = ['#00F5FF','#FFD700','#FF00CC','#39FF14','#ffffff'];
    for (let i = 0; i < 30; i++) {
        const p = document.createElement('div');
        p.className = 'particle';
        const size = Math.random() * 6 + 2;
        p.style.cssText = `
            width:${size}px; height:${size}px;
            left:${x}px; top:${y}px;
            background:${colors[Math.floor(Math.random()*colors.length)]};
        `;
        document.body.appendChild(p);
        const angle = Math.random() * Math.PI * 2;
        const dist = 80 + Math.random() * 120;
        gsap.to(p, {
            x: Math.cos(angle) * dist,
            y: Math.sin(angle) * dist + 60,
            opacity: 0,
            scale: 0,
            duration: 1 + Math.random() * 0.5,
            ease: 'power2.out',
            onComplete: () => p.remove()
        });
    }
}

function goMenu() {
    window.location.href = '../game-menu/menu.php';
}
</script>
</body>
</html>