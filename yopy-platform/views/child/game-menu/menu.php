<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YOPY — GAME SELECT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&family=Black+Han+Sans&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <style>
    :root {
      --neon-red: #FF4655;
      --neon-cyan: #00F5FF;
      --neon-yellow: #FFE000;
      --neon-green: #39FF14;
      --neon-purple: #BF5FFF;
      --neon-orange: #FF6B00;
      --dark-base: #0A0A0F;
      --dark-mid: #0F0F1A;
      --dark-panel: #13131F;
      --border-glow: rgba(255,70,85,.4);
      --font-display: 'Orbitron', monospace;
      --font-body: 'Rajdhani', sans-serif;
      --font-mono: 'Share Tech Mono', monospace;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    html, body {
      width: 100%; height: 100%; overflow: hidden;
      background: var(--dark-base);
      font-family: var(--font-body);
      color: #fff;
      cursor: crosshair;
    }

    /* ═══ SCANLINES OVERLAY ═══ */
    body::before {
      content: '';
      position: fixed; inset: 0; z-index: 9999;
      pointer-events: none;
      background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(0,0,0,.07) 2px,
        rgba(0,0,0,.07) 4px
      );
    }

    /* ═══ VIGNETTE ═══ */
    body::after {
      content: '';
      position: fixed; inset: 0; z-index: 9998; pointer-events: none;
      background: radial-gradient(ellipse 85% 85% at 50% 50%, transparent 50%, rgba(0,0,0,.7) 100%);
    }

    /* ═══ ANIMATED GRID BACKGROUND ═══ */
    #bgGrid {
      position: fixed; inset: 0; z-index: 0; pointer-events: none;
      overflow: hidden;
    }

    #bgGrid canvas { position: absolute; inset: 0; width: 100%; height: 100%; }

    .bg-glitch-stripe {
      position: absolute;
      left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, transparent, var(--neon-cyan), var(--neon-red), transparent);
      opacity: 0;
      pointer-events: none;
    }

    /* ═══ TOPBAR ═══ */
    .topbar {
      position: fixed; top: 0; left: 0; right: 0;
      z-index: 500;
      height: 56px;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 24px;
      background: rgba(10,10,15,.9);
      border-bottom: 1px solid var(--neon-red);
      box-shadow: 0 0 30px rgba(255,70,85,.2);
    }

    .topbar::after {
      content: '';
      position: absolute; bottom: -3px; left: 0; right: 0; height: 1px;
      background: linear-gradient(90deg, transparent, var(--neon-red), var(--neon-cyan), transparent);
      animation: scanH 3s linear infinite;
    }

    @keyframes scanH {
      0% { transform: scaleX(0) translateX(-100%); opacity: 0; }
      20% { opacity: 1; }
      80% { opacity: 1; }
      100% { transform: scaleX(1) translateX(100%); opacity: 0; }
    }

    .tb-logo {
      font-family: var(--font-display);
      font-size: 20px;
      font-weight: 900;
      letter-spacing: 4px;
      color: var(--neon-red);
      text-shadow: 0 0 20px var(--neon-red), 0 0 40px rgba(255,70,85,.3);
      position: relative;
    }

    .tb-logo::before {
      content: 'YOPY';
      position: absolute; inset: 0;
      color: var(--neon-cyan);
      text-shadow: 0 0 10px var(--neon-cyan);
      clip-path: polygon(0 0, 100% 0, 100% 40%, 0 40%);
      animation: glitchLogo 4s ease-in-out infinite;
      opacity: 0;
    }

    @keyframes glitchLogo {
      0%,90%,100% { opacity: 0; transform: translate(0); }
      92% { opacity: .8; transform: translate(-3px, 1px); }
      94% { opacity: .6; transform: translate(3px, -1px); }
      96% { opacity: .9; transform: translate(-1px, 2px); }
      98% { opacity: 0; }
    }

    .tb-mid {
      display: flex; align-items: center; gap: 16px;
      font-family: var(--font-mono);
      font-size: 12px;
      color: rgba(255,255,255,.5);
      letter-spacing: 2px;
    }

    .tb-buddy-chip {
      display: flex; align-items: center; gap: 8px;
      padding: 4px 12px;
      border: 1px solid rgba(0,245,255,.3);
      background: rgba(0,245,255,.05);
      clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
      font-size: 11px;
      color: var(--neon-cyan);
      letter-spacing: 1px;
    }

    .tb-right {
      display: flex; align-items: center; gap: 12px;
    }

    .tb-score {
      font-family: var(--font-mono);
      font-size: 13px;
      color: var(--neon-yellow);
      text-shadow: 0 0 10px var(--neon-yellow);
      padding: 4px 12px;
      border: 1px solid rgba(255,224,0,.3);
      background: rgba(255,224,0,.05);
      clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
    }

    .tb-back {
      font-family: var(--font-mono);
      font-size: 11px;
      color: rgba(255,255,255,.5);
      border: 1px solid rgba(255,255,255,.15);
      padding: 5px 14px;
      background: rgba(255,255,255,.04);
      clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
      text-decoration: none;
      letter-spacing: 1px;
      transition: all .2s;
    }

    .tb-back:hover {
      border-color: var(--neon-red);
      color: var(--neon-red);
      background: rgba(255,70,85,.08);
      text-shadow: 0 0 10px var(--neon-red);
    }

    /* ═══ MAIN LAYOUT ═══ */
    #main {
      position: fixed; top: 56px; left: 0; right: 0; bottom: 0;
      display: flex; z-index: 1; overflow: hidden;
    }

    /* ═══ BUDDY PANEL ═══ */
    #buddyPanel {
      width: 260px; flex-shrink: 0;
      display: flex; flex-direction: column; align-items: center;
      padding: 20px 16px;
      position: relative; overflow: hidden;
      border-right: 1px solid rgba(255,70,85,.2);
      background: linear-gradient(180deg, rgba(10,10,15,0) 0%, rgba(255,70,85,.04) 100%);
    }

    #buddyPanel::before {
      content: '';
      position: absolute; top: 0; left: 0; width: 2px; height: 100%;
      background: linear-gradient(180deg, transparent, var(--neon-red), var(--neon-cyan), transparent);
      animation: borderFlow 3s linear infinite;
    }

    @keyframes borderFlow {
      0% { transform: translateY(-100%); }
      100% { transform: translateY(100%); }
    }

    .buddy-label {
      font-family: var(--font-mono);
      font-size: 9px;
      letter-spacing: 3px;
      color: var(--neon-red);
      text-transform: uppercase;
      margin-bottom: 4px;
      text-shadow: 0 0 10px var(--neon-red);
    }

    .buddy-name {
      font-family: var(--font-display);
      font-size: 18px;
      font-weight: 900;
      letter-spacing: 2px;
      color: #fff;
      text-align: center;
      margin-bottom: 14px;
      text-shadow: 0 0 20px rgba(var(--buddy-rgb,255,70,85),.6);
    }

    /* Buddy face frame */
    .buddy-frame {
      position: relative;
      width: 150px; height: 150px;
      flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
    }

    .buddy-frame::before {
      content: '';
      position: absolute; inset: 0;
      border: 2px solid var(--neon-red);
      clip-path: polygon(15px 0%, 100% 0%, 100% calc(100% - 15px), calc(100% - 15px) 100%, 0% 100%, 0% 15px);
      box-shadow: 0 0 20px rgba(255,70,85,.3), inset 0 0 20px rgba(255,70,85,.05);
      animation: framePulse 2s ease-in-out infinite alternate;
    }

    @keyframes framePulse {
      from { box-shadow: 0 0 15px rgba(255,70,85,.3), inset 0 0 15px rgba(255,70,85,.05); }
      to   { box-shadow: 0 0 35px rgba(255,70,85,.6), inset 0 0 25px rgba(255,70,85,.1); }
    }

    .buddy-frame::after {
      content: '';
      position: absolute;
      top: -4px; left: -4px; right: -4px; bottom: -4px;
      border: 1px solid rgba(0,245,255,.2);
      clip-path: polygon(20px 0%, 100% 0%, 100% calc(100% - 20px), calc(100% - 20px) 100%, 0% 100%, 0% 20px);
    }

    .buddy-face-inner {
      width: 120px; height: 120px;
      display: flex; align-items: center; justify-content: center;
      animation: buddyFloat 3s ease-in-out infinite;
    }

    .buddy-face-inner svg { width: 100%; height: auto; overflow: visible; }

    @keyframes buddyFloat {
      0%,100% { transform: translateY(0) rotate(-1deg); }
      50%      { transform: translateY(-10px) rotate(1deg); }
    }

    /* Corner accents */
    .corner {
      position: absolute;
      width: 12px; height: 12px;
    }
    .corner-tl { top: -1px; left: -1px; border-top: 3px solid var(--neon-cyan); border-left: 3px solid var(--neon-cyan); }
    .corner-tr { top: -1px; right: -1px; border-top: 3px solid var(--neon-cyan); border-right: 3px solid var(--neon-cyan); }
    .corner-bl { bottom: -1px; left: -1px; border-bottom: 3px solid var(--neon-cyan); border-left: 3px solid var(--neon-cyan); }
    .corner-br { bottom: -1px; right: -1px; border-bottom: 3px solid var(--neon-cyan); border-right: 3px solid var(--neon-cyan); }

    /* Speech box - valorant style */
    .speech-box {
      width: 100%;
      margin-top: 14px;
      padding: 10px 14px;
      background: rgba(0,0,0,.5);
      border: 1px solid rgba(0,245,255,.2);
      border-left: 3px solid var(--neon-cyan);
      position: relative;
      clip-path: polygon(0 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%);
    }

    .speech-box::before {
      content: '//';
      font-family: var(--font-mono);
      font-size: 10px;
      color: var(--neon-cyan);
      margin-right: 6px;
      opacity: .6;
    }

    .speech-text {
      font-family: var(--font-mono);
      font-size: 10.5px;
      line-height: 1.6;
      color: rgba(255,255,255,.7);
      display: inline;
    }

    /* Stats */
    .buddy-stats { width: 100%; margin-top: 16px; display: flex; flex-direction: column; gap: 6px; }

    .stat-row {
      display: flex; justify-content: space-between; align-items: center;
      padding: 6px 10px;
      background: rgba(255,255,255,.03);
      border: 1px solid rgba(255,255,255,.06);
      clip-path: polygon(4px 0%, 100% 0%, calc(100% - 4px) 100%, 0% 100%);
    }

    .stat-lbl {
      font-family: var(--font-mono);
      font-size: 9px;
      letter-spacing: 2px;
      color: rgba(255,255,255,.35);
      text-transform: uppercase;
    }

    .stat-val {
      font-family: var(--font-display);
      font-size: 14px;
      font-weight: 700;
      color: var(--neon-cyan);
      text-shadow: 0 0 10px var(--neon-cyan);
    }

    .change-btn {
      margin-top: auto;
      width: 100%;
      font-family: var(--font-mono);
      font-size: 11px;
      letter-spacing: 2px;
      padding: 10px;
      background: transparent;
      border: 1px solid rgba(255,70,85,.3);
      color: rgba(255,70,85,.7);
      cursor: pointer;
      text-decoration: none;
      display: flex; align-items: center; justify-content: center; gap: 6px;
      clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
      transition: all .25s;
      text-transform: uppercase;
    }

    .change-btn:hover {
      background: rgba(255,70,85,.1);
      border-color: var(--neon-red);
      color: var(--neon-red);
      text-shadow: 0 0 10px var(--neon-red);
      box-shadow: 0 0 20px rgba(255,70,85,.2);
    }

    /* ═══ GAMES AREA ═══ */
    #gamesArea {
      flex: 1;
      padding: 20px 24px;
      display: flex; flex-direction: column;
      overflow: hidden;
    }

    .games-header {
      display: flex; align-items: flex-end; justify-content: space-between;
      margin-bottom: 20px; flex-shrink: 0;
    }

    .games-title-wrap {}

    .games-eyebrow {
      font-family: var(--font-mono);
      font-size: 9px;
      letter-spacing: 4px;
      color: var(--neon-red);
      text-transform: uppercase;
      margin-bottom: 4px;
      display: flex; align-items: center; gap: 8px;
    }

    .games-eyebrow::before {
      content: '';
      width: 20px; height: 1px;
      background: var(--neon-red);
      box-shadow: 0 0 8px var(--neon-red);
    }

    .games-title {
      font-family: var(--font-display);
      font-size: clamp(22px, 2.4vw, 34px);
      font-weight: 900;
      letter-spacing: 3px;
      color: #fff;
      text-transform: uppercase;
      text-shadow: 0 0 30px rgba(255,255,255,.2);
      line-height: 1;
      position: relative;
    }

    .games-title .glitch-layer {
      position: absolute; top: 0; left: 0;
      color: var(--neon-cyan);
      clip-path: polygon(0 20%, 100% 20%, 100% 50%, 0 50%);
      animation: titleGlitch 5s ease-in-out infinite;
      pointer-events: none;
      opacity: 0;
    }

    @keyframes titleGlitch {
      0%,85%,100% { opacity: 0; transform: translate(0); }
      87% { opacity: .7; transform: translate(-4px, 0); }
      89% { opacity: .5; transform: translate(4px, 0); }
      91% { opacity: 0; }
    }

    .stars-badge {
      display: flex; align-items: center; gap: 8px;
      font-family: var(--font-mono);
      font-size: 13px;
      color: var(--neon-yellow);
      padding: 6px 16px;
      border: 1px solid rgba(255,224,0,.25);
      background: rgba(255,224,0,.05);
      clip-path: polygon(10px 0%, 100% 0%, calc(100% - 10px) 100%, 0% 100%);
      text-shadow: 0 0 12px var(--neon-yellow);
    }

    /* ═══ CARDS GRID ═══ */
    #cardsGrid {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      overflow-y: auto;
      padding-right: 8px;
      padding-bottom: 20px;
      min-height: 0;
    }

    #cardsGrid::-webkit-scrollbar { width: 4px; }
    #cardsGrid::-webkit-scrollbar-track { background: rgba(255,255,255,.03); }
    #cardsGrid::-webkit-scrollbar-thumb {
      background: linear-gradient(180deg, var(--neon-red), var(--neon-cyan));
      border-radius: 4px;
    }

    /* ═══ GAME CARD ═══ */
    .game-card {
      position: relative;
      border: 1px solid rgba(255,255,255,.08);
      background: var(--dark-panel);
      cursor: crosshair;
      overflow: hidden;
      display: flex; flex-direction: column;
      opacity: 0;
      clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 20px, 100% 100%, 20px 100%, 0 calc(100% - 20px));
      transition:
        transform .3s cubic-bezier(.25,.46,.45,.94),
        box-shadow .3s ease,
        border-color .3s ease;
      will-change: transform;
    }

    /* Card color accent border */
    .game-card::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: var(--gc, #FF4655);
      box-shadow: 0 0 20px var(--gc, #FF4655);
      z-index: 6;
      opacity: .8;
    }

    /* Corner cut accent */
    .game-card::after {
      content: '';
      position: absolute; bottom: 0; left: 0;
      width: 20px; height: 20px;
      border-top: 1px solid rgba(255,255,255,.1);
      background: var(--dark-base);
      clip-path: polygon(0 0, 100% 100%, 0 100%);
      z-index: 6;
    }

    .game-card:hover {
      border-color: var(--gc, #FF4655);
      box-shadow: 0 0 30px rgba(var(--gc-rgb,255,70,85),.25), 0 20px 40px rgba(0,0,0,.6), inset 0 0 30px rgba(var(--gc-rgb,255,70,85),.04);
      transform: translateY(-6px) scale(1.02);
    }

    .game-card:hover .card-icon-svg {
      animation: iconFight .4s ease-in-out infinite alternate;
    }

    @keyframes iconFight {
      from { transform: translateY(0) scale(1) rotate(-3deg); }
      to   { transform: translateY(-6px) scale(1.08) rotate(3deg); }
    }

    /* Card header bar */
    .card-header-bar {
      position: relative; z-index: 5;
      display: flex; justify-content: space-between; align-items: center;
      padding: 10px 14px 6px;
    }

    .card-badge {
      font-family: var(--font-mono);
      font-size: 8px;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: var(--gc, #FF4655);
      display: flex; align-items: center; gap: 5px;
      text-shadow: 0 0 8px var(--gc, #FF4655);
    }

    .badge-bar {
      width: 20px; height: 1px;
      background: var(--gc, #FF4655);
      box-shadow: 0 0 4px var(--gc);
    }

    .card-stars {
      font-size: 10px;
      letter-spacing: 2px;
      color: var(--neon-yellow);
      text-shadow: 0 0 8px var(--neon-yellow);
    }

    /* Card background */
    .card-bg {
      position: absolute; inset: 0; z-index: 0;
      background: var(--card-bg);
      transition: transform .5s ease;
    }

    .game-card:hover .card-bg { transform: scale(1.05); }

    /* Animated grid pattern */
    .card-grid-overlay {
      position: absolute; inset: 0; z-index: 1;
      pointer-events: none;
      opacity: .07;
      background-image:
        linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px);
      background-size: 20px 20px;
      transition: opacity .3s;
    }

    .game-card:hover .card-grid-overlay { opacity: .12; }

    /* Scanline sweep on hover */
    .card-scan {
      position: absolute; left: 0; right: 0; height: 60px; z-index: 2;
      background: linear-gradient(180deg, transparent, rgba(var(--gc-rgb,255,70,85),.08), transparent);
      transform: translateY(-100%);
      pointer-events: none;
      transition: none;
    }

    .game-card:hover .card-scan {
      animation: cardScanAnim 1.5s linear infinite;
    }

    @keyframes cardScanAnim {
      from { transform: translateY(-100%); }
      to   { transform: translateY(400px); }
    }

    /* Icon */
    .card-icon-area {
      position: relative; z-index: 3;
      flex: 1;
      display: flex; align-items: center; justify-content: center;
      padding: 10px 16px 6px;
    }

    .card-icon-svg {
      width: min(110px, 70%);
      height: auto;
      filter: drop-shadow(0 8px 20px rgba(0,0,0,.5));
      animation: iconIdle 4s ease-in-out infinite;
    }

    @keyframes iconIdle {
      0%,100% { transform: translateY(0) rotate(-2deg); }
      50%      { transform: translateY(-8px) rotate(2deg); }
    }

    /* Card body */
    .card-body {
      position: relative; z-index: 5;
      padding: 10px 14px 14px;
      background: linear-gradient(to top, rgba(0,0,0,.8) 0%, transparent 100%);
    }

    .mini-prog {
      height: 2px; margin-bottom: 8px;
      background: rgba(255,255,255,.08);
      position: relative; overflow: visible;
    }

    .mini-prog-fill {
      height: 100%;
      background: var(--gc, #FF4655);
      box-shadow: 0 0 8px var(--gc);
      width: 0%;
      transition: width 1.4s cubic-bezier(.4,0,.2,1);
      position: relative;
    }

    .mini-prog-fill::after {
      content: '';
      position: absolute; right: 0; top: -3px;
      width: 6px; height: 6px;
      border-radius: 50%;
      background: var(--gc);
      box-shadow: 0 0 8px var(--gc);
    }

    .skill-pills { display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 8px; }

    .spill {
      font-family: var(--font-mono);
      font-size: 8px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      padding: 2px 7px;
      background: rgba(255,255,255,.04);
      border: 1px solid rgba(255,255,255,.08);
      color: rgba(255,255,255,.4);
      clip-path: polygon(3px 0%, 100% 0%, calc(100% - 3px) 100%, 0% 100%);
    }

    .card-game-name {
      font-family: var(--font-display);
      font-size: clamp(14px, 1.4vw, 18px);
      font-weight: 700;
      letter-spacing: 2px;
      color: #fff;
      text-transform: uppercase;
      line-height: 1;
      margin-bottom: 4px;
      text-shadow: 0 0 20px rgba(255,255,255,.2);
    }

    .card-game-desc {
      font-family: var(--font-body);
      font-size: 11px;
      font-weight: 500;
      color: rgba(255,255,255,.45);
      line-height: 1.4;
      margin-bottom: 10px;
    }

    .play-btn {
      width: 100%;
      font-family: var(--font-mono);
      font-size: 11px;
      letter-spacing: 3px;
      text-transform: uppercase;
      color: var(--gc, #FF4655);
      border: 1px solid var(--gc, #FF4655);
      background: rgba(var(--gc-rgb,255,70,85),.08);
      padding: 9px 12px;
      cursor: crosshair;
      clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
      transform: translateY(5px);
      opacity: 0;
      transition:
        transform .3s cubic-bezier(.34,1.56,.64,1),
        opacity .25s ease,
        background .2s ease,
        box-shadow .2s ease;
      text-shadow: 0 0 8px var(--gc);
    }

    .game-card:hover .play-btn {
      transform: translateY(0);
      opacity: 1;
    }

    .play-btn:hover {
      background: rgba(var(--gc-rgb,255,70,85),.2) !important;
      box-shadow: 0 0 20px rgba(var(--gc-rgb,255,70,85),.3);
    }

    /* ═══ LOADING OVERLAY ═══ */
    #portal {
      position: fixed; inset: 0; z-index: 9990;
      pointer-events: none;
      background: var(--dark-base);
      display: flex; align-items: center; justify-content: center;
      opacity: 0;
    }

    .portal-text {
      font-family: var(--font-display);
      font-size: 14px;
      letter-spacing: 8px;
      color: var(--neon-red);
      text-shadow: 0 0 20px var(--neon-red);
      opacity: 0;
    }

    /* ═══ NUMBER TICKER (mario party style) ═══ */
    @keyframes tickerBounce {
      0%   { transform: scale(1); }
      50%  { transform: scale(1.4); }
      100% { transform: scale(1); }
    }

    .stat-val.bounced { animation: tickerBounce .3s ease; }

    /* ═══ BLINK / BREATHING CSS (reused from original) ═══ */
    @keyframes blink {
      0%,92%,100% { transform: scaleY(1); }
      95%          { transform: scaleY(.05); }
    }
    .eb  { transform-origin: center; animation: blink 4s ease-in-out infinite; }
    .eb2 { animation-delay: -1.6s; }

    @keyframes breathe {
      0%,100% { transform: scaleX(1); }
      50%      { transform: scaleX(1.03); }
    }
    .breathe { transform-origin: 50% 80%; animation: breathe 3s ease-in-out infinite; }

    @keyframes headShake {
      0%,100% { transform: rotate(0); }
      20%     { transform: rotate(-3deg); }
      40%     { transform: rotate(3deg); }
      60%     { transform: rotate(-2deg); }
      80%     { transform: rotate(2deg); }
    }

    @keyframes tremor {
      0%,100% { transform: translate(-3px,-2px) rotate(-1deg); }
      50%      { transform: translate(3px,2px) rotate(1deg); }
    }

    /* ═══ RESPONSIVE ═══ */
    @media (max-width: 1100px) { #cardsGrid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 768px) {
      #cardsGrid { grid-template-columns: 1fr; }
      #main { flex-direction: column; }
      #buddyPanel { width: 100%; border-right: none; border-bottom: 1px solid rgba(255,70,85,.2); flex-direction: row; padding: 12px 16px; gap: 12px; }
    }

    /* ═══ DIGIT RAIN (matrix side strip) ═══ */
    .digit-rain {
      position: absolute; top: 0; width: 16px;
      font-family: var(--font-mono);
      font-size: 9px;
      color: var(--neon-cyan);
      opacity: .15;
      pointer-events: none; z-index: 0;
      writing-mode: vertical-lr;
      letter-spacing: 4px;
      overflow: hidden;
      white-space: nowrap;
    }

    .digit-rain-left  { left: 4px; animation: rainFall 6s linear infinite; }
    .digit-rain-right { right: 4px; animation: rainFall 8s linear infinite .5s; }

    @keyframes rainFall {
      from { transform: translateY(-100%); }
      to   { transform: translateY(100%); }
    }/* --- FIX 1: Allow scrolling on mobile/small screens --- */
html, body {
  width: 100%;
  height: 100%;
  /* Change overflow to auto to allow scrolling if content overflows */
  overflow-y: auto; 
  background: var(--dark-base);
  font-family: var(--font-body);
  color: #fff;
  cursor: crosshair;
}

#main {
  /* Change from fixed to relative to allow natural page flow */
  position: relative; 
  top: 56px;
  display: flex;
  z-index: 1;
  min-height: calc(100vh - 56px);
}

/* --- FIX 2: Ensure the grid can grow --- */
#cardsGrid {
  flex: 1;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  /* Ensure it doesn't clip content */
  overflow: visible; 
  padding: 20px;
}

/* --- FIX 3: Mobile Specific Adjustments --- */
@media (max-width: 768px) {
  #main {
    flex-direction: column;
    overflow: visible;
  }
  
  #buddyPanel {
    width: 100%;
    position: relative; /* Not fixed */
    flex-direction: column;
    height: auto;
  }

  /* Make play buttons always visible on mobile since there is no hover */
  .play-btn {
    opacity: 1 !important;
    transform: translateY(0) !important;
    margin-top: 10px;
  }

  /* Adjust grid for small screens */
  #cardsGrid {
    grid-template-columns: 1fr; 
    padding-bottom: 80px; /* Space at the bottom */
  }
}
  </style>
</head>
<body>

<!-- BACKGROUND GRID CANVAS -->
<div id="bgGrid">
  <canvas id="gridCanvas"></canvas>
  <div class="bg-glitch-stripe" id="glitchStripe"></div>
</div>

<!-- PORTAL TRANSITION -->
<div id="portal">
  <div class="portal-text" id="portalText">LOADING...</div>
</div>

<!-- ═══ TOPBAR ═══ -->
<div class="topbar">
  <span class="tb-logo">YOPY</span>
  <div class="tb-mid">
    <div class="tb-buddy-chip">
      <span id="tbBuddyEmoji">◈</span>
      <span id="tbBuddyLabel">LOADING...</span>
    </div>
  </div>
  <div class="tb-right">
    <div class="tb-score">⬡ <span id="totalScore">0</span> PTS</div>
    <a href="../character-selection/choose-character.php" class="tb-back">← BACK</a>
  </div>
</div>

<!-- ═══ MAIN ═══ -->
<div id="main">

  <!-- BUDDY PANEL -->
  <div id="buddyPanel">
    <div class="digit-rain digit-rain-left">01110101001101010110</div>
    <div class="digit-rain digit-rain-right">10011010111001101001</div>

    <p class="buddy-label">▸ ACTIVE AGENT</p>
    <p class="buddy-name" id="bName">—</p>

    <div class="buddy-frame">
      <div class="corner corner-tl"></div>
      <div class="corner corner-tr"></div>
      <div class="corner corner-bl"></div>
      <div class="corner corner-br"></div>
      <div class="buddy-face-inner" id="buddyFaceWrap"></div>
    </div>

    <div class="speech-box">
      <span class="speech-text" id="bubbleText">Pick a game and let's go!</span>
    </div>

    <div class="buddy-stats">
      <div class="stat-row">
        <span class="stat-lbl">// PLAYED</span>
        <span class="stat-val" id="statPlayed">0</span>
      </div>
      <div class="stat-row">
        <span class="stat-lbl">// BEST</span>
        <span class="stat-val" id="statBest">—</span>
      </div>
      <div class="stat-row">
        <span class="stat-lbl">// STREAK</span>
        <span class="stat-val" id="statStreak">0</span>
      </div>
    </div>

    <a href="../character-selection/choose-character.php" class="change-btn">
      ↺ SWAP AGENT
    </a>
  </div>

  <!-- GAMES AREA -->
  <div id="gamesArea">
    <div class="games-header">
      <div class="games-title-wrap">
        <div class="games-eyebrow">SELECT MISSION</div>
        <div class="games-title">
          CHOOSE GAME
          <span class="glitch-layer" aria-hidden="true">CHOOSE GAME</span>
        </div>
      </div>
      <div class="stars-badge">★ <span id="starsCount">0</span> STARS EARNED</div>
    </div>

    <div id="cardsGrid">

      <!-- MEMORY MATCH -->
      <div class="game-card" style="--gc:#818CF8;--gc-rgb:129,140,248;--card-bg:linear-gradient(145deg,#0e0d2a,#1a1760)">
        <div class="card-bg"></div>
        <div class="card-grid-overlay"></div>
        <div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>MEMORY</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="10" y="40" width="60" height="80" rx="12" fill="#312e81" stroke="#818CF8" stroke-width="2.5" transform="rotate(-8,40,80)"/>
            <rect x="90" y="40" width="60" height="80" rx="12" fill="#312e81" stroke="#818CF8" stroke-width="2.5" transform="rotate(8,120,80)"/>
            <rect x="50" y="30" width="60" height="80" rx="12" fill="#4338CA" stroke="#818CF8" stroke-width="2.5"/>
            <g transform="translate(80,70)">
              <path d="M0-18 Q14-18 18-8 Q24-2 20 8 Q24 16 16 22 Q8 28 0 24 Q-8 28-16 22 Q-24 16-20 8 Q-24-2-18-8 Q-14-18 0-18Z" fill="#818CF8"/>
              <path d="M0-18 L0 24" stroke="#3730A3" stroke-width="2" fill="none"/>
              <path d="M-20 8 Q-8 2 0 8 Q8 2 20 8" stroke="#3730A3" stroke-width="2" fill="none"/>
              <circle cx="0" cy="-18" r="3.5" fill="#C7D2FE"/>
            </g>
            <text x="12" y="32" font-size="16" opacity=".7">✦</text>
            <text x="128" y="36" font-size="14" opacity=".6">⚡</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
          <div class="skill-pills">
            <span class="spill">🧠 MEMORY</span><span class="spill">⚡ PATTERN</span><span class="spill">👁 FOCUS</span>
          </div>
          <p class="card-game-name">Memory Match</p>
          <p class="card-game-desc">Flip cards and find matching pairs. Train your brain 🧠</p>
          <button class="play-btn" onclick="launchGame('../games/memory_game.php','#4338CA','129,140,248')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- SIMON SAYS -->
      <div class="game-card" style="--gc:#4ADE80;--gc-rgb:74,222,128;--card-bg:linear-gradient(145deg,#020f07,#0d2e17)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>SEQUENCE</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <circle cx="80" cy="80" r="65" fill="none" stroke="#166534" stroke-width="14" opacity="0.7"/>
            <path d="M80 15 A65 65 0 0 1 145 80 Z" fill="#e74c3c"/>
            <path d="M80 80 L145 80 A65 65 0 0 1 80 145 Z" fill="#f1c40f"/>
            <path d="M80 80 L80 145 A65 65 0 0 1 15 80 Z" fill="#2ecc71"/>
            <path d="M80 80 L15 80 A65 65 0 0 1 80 15 Z" fill="#3498db"/>
            <circle cx="80" cy="80" r="23" fill="#052e16"/>
            <circle cx="80" cy="80" r="13" fill="#166534"/>
            <circle cx="80" cy="80" r="38" fill="none" stroke="#fff" stroke-width="3" opacity="0.4"/>
            <circle cx="80" cy="80" r="48" fill="none" stroke="#fff" stroke-width="2.5" opacity="0.25"/>
            <text x="22" y="28" font-size="19" opacity="0.9">🎵</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="50"></div></div>
          <div class="skill-pills"><span class="spill">🎲 SEQUENCE</span><span class="spill">⚡ REACTION</span></div>
          <p class="card-game-name">Simon Says</p>
          <p class="card-game-desc">Watch the colour pattern and repeat it back 🌈</p>
          <button class="play-btn" onclick="launchGame('../games/simon_says.php','#166534','74,222,128')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- SUDOKU -->
      <div class="game-card" style="--gc:#38BDF8;--gc-rgb:56,189,248;--card-bg:linear-gradient(145deg,#020812,#071a30)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>LOGIC</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="18" y="18" width="124" height="124" rx="10" fill="#0c2a4a" stroke="#38BDF8" stroke-width="2.5"/>
            <line x1="59" y1="18" x2="59" y2="142" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <line x1="101" y1="18" x2="101" y2="142" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <line x1="18" y1="59" x2="142" y2="59" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <line x1="18" y1="101" x2="142" y2="101" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <text x="31" y="50" font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">5</text>
            <text x="72" y="50" font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">3</text>
            <text x="113" y="50" font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">8</text>
            <text x="31" y="91" font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">1</text>
            <text x="72" y="91" font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">7</text>
            <text x="113" y="91" font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">2</text>
            <text x="31" y="133" font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">4</text>
            <text x="72" y="133" font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">9</text>
            <text x="113" y="133" font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">6</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="40"></div></div>
          <div class="skill-pills"><span class="spill">🧠 LOGIC</span><span class="spill">⚡ DEDUCTION</span></div>
          <p class="card-game-name">Sudoku</p>
          <p class="card-game-desc">Fill the grid — every row, column and box 1-9 🧩</p>
          <button class="play-btn" onclick="launchGame('../games/sudoku_pro.php','#0c4a6e','56,189,248')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- TIC-TAC-TOE -->
      <div class="game-card" style="--gc:#F472B6;--gc-rgb:244,114,182;--card-bg:linear-gradient(145deg,#180310,#3b0a28)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>STRATEGY</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <line x1="53" y1="20" x2="53" y2="140" stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
            <line x1="107" y1="20" x2="107" y2="140" stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
            <line x1="20" y1="53" x2="140" y2="53" stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
            <line x1="20" y1="107" x2="140" y2="107" stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
            <line x1="28" y1="28" x2="46" y2="46" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
            <line x1="46" y1="28" x2="28" y2="46" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
            <circle cx="80" cy="37" r="12" fill="none" stroke="#F472B6" stroke-width="5"/>
            <line x1="64" y1="64" x2="96" y2="96" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
            <line x1="96" y1="64" x2="64" y2="96" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
            <circle cx="124" cy="80" r="12" fill="none" stroke="#F472B6" stroke-width="5"/>
            <circle cx="37" cy="124" r="12" fill="none" stroke="#F472B6" stroke-width="5"/>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="55"></div></div>
          <div class="skill-pills"><span class="spill">⚡ STRATEGY</span><span class="spill">🧠 PLANNING</span></div>
          <p class="card-game-name">Tic-Tac-Toe</p>
          <p class="card-game-desc">Beat the bot — 3 in a row wins! ✖️⭕</p>
          <button class="play-btn" onclick="launchGame('../games/tic_tac_toe.php','#831843','244,114,182')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- WHACK A MOLE -->
      <div class="game-card" style="--gc:#4ade80;--gc-rgb:74,222,128;--card-bg:linear-gradient(145deg,#031208,#0d2e10)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>REACTION</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="10" y="105" width="140" height="45" rx="8" fill="#15803d"/>
            <ellipse cx="40" cy="108" rx="20" ry="8" fill="#1c0a00"/>
            <ellipse cx="80" cy="108" rx="20" ry="8" fill="#1c0a00"/>
            <ellipse cx="120" cy="108" rx="20" ry="8" fill="#1c0a00"/>
            <ellipse cx="80" cy="100" rx="16" ry="18" fill="#a16207"/>
            <ellipse cx="80" cy="93" rx="12" ry="13" fill="#c2843a"/>
            <circle cx="75" cy="90" r="3" fill="white"/>
            <circle cx="85" cy="90" r="3" fill="white"/>
            <circle cx="76" cy="90" r="1.5" fill="#1c0a00"/>
            <circle cx="86" cy="90" r="1.5" fill="#1c0a00"/>
            <ellipse cx="80" cy="95" rx="4" ry="2.5" fill="#7c2d12"/>
            <rect x="108" y="55" width="8" height="30" rx="3" fill="#92400e" transform="rotate(30 112 70)"/>
            <rect x="100" y="48" width="22" height="16" rx="5" fill="#4ade80" transform="rotate(30 111 56)"/>
            <text x="12" y="30" font-size="16" opacity=".8">✦</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="70"></div></div>
          <div class="skill-pills"><span class="spill">⚡ REACTION</span><span class="spill">🎯 PRECISION</span></div>
          <p class="card-game-name">Whack-A-Mole</p>
          <p class="card-game-desc">Whack the moles, dodge the bombs! 🐭</p>
          <button class="play-btn" onclick="launchGame('../games/whack_a_mole.php','#166534','74,222,128')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- SNAKE RETRO -->
      <div class="game-card" style="--gc:#FF4655;--gc-rgb:255,70,85;--card-bg:linear-gradient(145deg,#030408,#0a0d1a)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>RETRO</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="15" y="15" width="130" height="130" rx="8" fill="#000814" stroke="#001d3d" stroke-width="1.5"/>
            <rect x="30" y="75" width="18" height="18" rx="5" fill="#c1121f" opacity=".7"/>
            <rect x="52" y="75" width="18" height="18" rx="5" fill="#c1121f" opacity=".8"/>
            <rect x="74" y="75" width="18" height="18" rx="5" fill="#c1121f" opacity=".9"/>
            <rect x="74" y="53" width="18" height="18" rx="5" fill="#c1121f" opacity=".9"/>
            <defs><linearGradient id="headG" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#780000"/><stop offset="100%" stop-color="#c1121f"/></linearGradient></defs>
            <rect x="74" y="31" width="18" height="18" rx="5" fill="url(#headG)"/>
            <circle cx="79" cy="36" r="2" fill="#ffc300"/>
            <circle cx="87" cy="36" r="2" fill="#ffc300"/>
            <rect x="108" y="53" width="18" height="18" rx="5" fill="#ee9b00" stroke="#e76f51" stroke-width="1.5"/>
            <text x="120" y="30" font-size="14" opacity=".8">✦</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="60"></div></div>
          <div class="skill-pills"><span class="spill">⚡ REACTION</span><span class="spill">🧠 PLANNING</span></div>
          <p class="card-game-name">Snake Retro</p>
          <p class="card-game-desc">Eat, grow, survive — classic arcade fun! 🐍</p>
          <button class="play-btn" onclick="launchGame('../games/snake_retro.php','#780000','255,70,85')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- MATH SPRINT -->
      <div class="game-card" style="--gc:#4AACFF;--gc-rgb:74,172,255;--card-bg:linear-gradient(145deg,#020810,#071530)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>MATH</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="18" y="18" width="124" height="124" rx="10" fill="#030e1f" stroke="#4AACFF" stroke-width="2"/>
            <rect x="18" y="68" width="124" height="24" fill="#4AACFF" opacity=".2" rx="2"/>
            <text x="30" y="44" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".4">3 × 7 = 21</text>
            <text x="30" y="62" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".6">5 × 6 = 30</text>
            <text x="30" y="84" font-family="monospace" font-size="13" fill="#4AACFF" font-weight="bold">4 × 8 = 32</text>
            <text x="30" y="104" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".5">9 × 3 = 28</text>
            <text x="30" y="122" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".3">2 × 7 = 14</text>
            <rect x="18" y="132" width="58" height="10" rx="3" fill="#d61717" opacity=".7"/>
            <rect x="84" y="132" width="58" height="10" rx="3" fill="#0f9e02" opacity=".7"/>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
          <div class="skill-pills"><span class="spill">🧠 MATH</span><span class="spill">⚡ SPEED</span></div>
          <p class="card-game-name">Math Sprint</p>
          <p class="card-game-desc">True or False? Race the clock on multiplication! 💡</p>
          <button class="play-btn" onclick="launchGame('../games/math_sprint.php','#1e40af','74,172,255')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- WORD SCRAMBLE -->
      <div class="game-card" style="--gc:#f59e0b;--gc-rgb:245,158,11;--card-bg:linear-gradient(145deg,#150a02,#3a1503)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>LANGUAGE</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="12" y="40" width="38" height="44" rx="10" fill="#f59e0b" opacity=".9"/>
            <text x="31" y="70" font-family="monospace" font-size="28" font-weight="bold" fill="white" text-anchor="middle">S</text>
            <rect x="58" y="40" width="38" height="44" rx="10" fill="#f59e0b" opacity=".7"/>
            <text x="77" y="70" font-family="monospace" font-size="28" font-weight="bold" fill="white" text-anchor="middle">R</text>
            <rect x="104" y="40" width="38" height="44" rx="10" fill="#f59e0b" opacity=".85"/>
            <text x="123" y="70" font-family="monospace" font-size="28" font-weight="bold" fill="white" text-anchor="middle">A</text>
            <rect x="12" y="96" width="38" height="44" rx="10" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-dasharray="6 4"/>
            <text x="31" y="126" font-family="monospace" font-size="28" font-weight="bold" fill="#f59e0b" text-anchor="middle" opacity=".8">A</text>
            <rect x="58" y="96" width="38" height="44" rx="10" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-dasharray="6 4"/>
            <text x="77" y="126" font-family="monospace" font-size="28" font-weight="bold" fill="#f59e0b" text-anchor="middle" opacity=".6">R</text>
            <rect x="104" y="96" width="38" height="44" rx="10" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-dasharray="6 4"/>
            <text x="123" y="126" font-family="monospace" font-size="28" font-weight="bold" fill="#f59e0b" text-anchor="middle" opacity=".7">S</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="60"></div></div>
          <div class="skill-pills"><span class="spill">📚 LANGUAGE</span><span class="spill">⚡ SPEED</span></div>
          <p class="card-game-name">Word Scramble</p>
          <p class="card-game-desc">Unscramble the letters before time runs out! 🔔</p>
          <button class="play-btn" onclick="launchGame('../games/word_scramble.php','#78350f','245,158,11')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- TETRIS -->
      <div class="game-card" style="--gc:#a855f7;--gc-rgb:168,85,247;--card-bg:linear-gradient(145deg,#08021a,#180830)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>CLASSIC</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="35" y="12" width="90" height="136" rx="4" fill="#0d0d1a" stroke="#a855f7" stroke-width="2"/>
            <rect x="40" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
            <rect x="58" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
            <rect x="76" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
            <rect x="94" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
            <rect x="58" y="36" width="16" height="16" rx="2" fill="#a855f7"/>
            <rect x="40" y="54" width="16" height="16" rx="2" fill="#a855f7"/>
            <rect x="58" y="54" width="16" height="16" rx="2" fill="#a855f7"/>
            <rect x="76" y="54" width="16" height="16" rx="2" fill="#a855f7"/>
            <rect x="94" y="36" width="16" height="16" rx="2" fill="#fb923c"/>
            <rect x="94" y="54" width="16" height="16" rx="2" fill="#fb923c"/>
            <rect x="94" y="72" width="16" height="16" rx="2" fill="#fb923c"/>
            <rect x="76" y="72" width="16" height="16" rx="2" fill="#fb923c"/>
            <rect x="40" y="108" width="80" height="16" rx="2" fill="#facc15" opacity=".5"/>
            <rect x="40" y="126" width="80" height="16" rx="2" fill="#4ade80" opacity=".6"/>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="70"></div></div>
          <div class="skill-pills"><span class="spill">🧠 STRATEGY</span><span class="spill">⚡ REACTION</span></div>
          <p class="card-game-name">Tetris</p>
          <p class="card-game-desc">Stack blocks, clear lines, level up! 🟦</p>
          <button class="play-btn" onclick="launchGame('../games/tetris_block.php','#3b0764','168,85,247')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- MAZE RUNNER -->
      <div class="game-card" style="--gc:#4ECDC4;--gc-rgb:78,205,196;--card-bg:linear-gradient(145deg,#011210,#071e1c)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>NAVIGATION</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="15" y="15" width="130" height="130" rx="6" fill="#021a18" stroke="#4ECDC4" stroke-width="2"/>
            <line x1="45" y1="15" x2="45" y2="75" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
            <line x1="75" y1="55" x2="75" y2="145" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
            <line x1="105" y1="15" x2="105" y2="85" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
            <line x1="15" y1="55" x2="75" y2="55" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
            <line x1="45" y1="85" x2="105" y2="85" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
            <line x1="75" y1="115" x2="145" y2="115" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
            <text x="22" y="40" font-size="20">🔑</text>
            <text x="118" y="140" font-size="20">🏠</text>
            <circle cx="30" cy="68" r="3" fill="#4ECDC4" opacity=".7"/>
            <circle cx="58" cy="100" r="3" fill="#4ECDC4" opacity=".7"/>
            <circle cx="88" cy="128" r="3" fill="#4ECDC4" opacity=".7"/>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
          <div class="skill-pills"><span class="spill">🧠 STRATEGY</span><span class="spill">⚡ SPEED</span></div>
          <p class="card-game-name">Maze Runner</p>
          <p class="card-game-desc">Navigate from 🔑 to 🏠 — fastest wins! 😆</p>
          <button class="play-btn" onclick="launchGame('../games/maze_runner.php','#0e4d49','78,205,196')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- TILE PUZZLE -->
      <div class="game-card" style="--gc:#9D3FFF;--gc-rgb:157,63,255;--card-bg:linear-gradient(145deg,#080115,#150830)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>COGNITIVE</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="15" y="15" width="38" height="38" rx="8" fill="#9D3FFF"/>
            <text x="34" y="40" font-family="Arial" font-weight="800" font-size="20" fill="white" text-anchor="middle">1</text>
            <rect x="61" y="15" width="38" height="38" rx="8" fill="#7c3aed"/>
            <text x="80" y="40" font-family="Arial" font-weight="800" font-size="20" fill="white" text-anchor="middle">2</text>
            <rect x="107" y="15" width="38" height="38" rx="8" fill="#6d28d9"/>
            <text x="126" y="40" font-family="Arial" font-weight="800" font-size="20" fill="white" text-anchor="middle">3</text>
            <rect x="15" y="61" width="38" height="38" rx="8" fill="#4AACFF"/>
            <text x="34" y="86" font-family="Arial" font-weight="800" font-size="20" fill="white" text-anchor="middle">4</text>
            <rect x="61" y="61" width="38" height="38" rx="8" fill="#4ECDC4"/>
            <text x="80" y="86" font-family="Arial" font-weight="800" font-size="20" fill="white" text-anchor="middle">5</text>
            <rect x="107" y="61" width="38" height="38" rx="8" fill="#FFD700"/>
            <text x="126" y="86" font-family="Arial" font-weight="800" font-size="20" fill="#333" text-anchor="middle">6</text>
            <rect x="15" y="107" width="38" height="38" rx="8" fill="#f97316"/>
            <text x="34" y="132" font-family="Arial" font-weight="800" font-size="20" fill="white" text-anchor="middle">7</text>
            <rect x="61" y="107" width="38" height="38" rx="8" fill="#f59e0b"/>
            <text x="80" y="132" font-family="Arial" font-weight="800" font-size="20" fill="white" text-anchor="middle">8</text>
            <rect x="107" y="107" width="38" height="38" rx="8" fill="rgba(157,63,255,.1)" stroke="#9D3FFF" stroke-width="2" stroke-dasharray="5 3"/>
            <text x="126" y="132" font-family="Arial" font-size="20" fill="#9D3FFF" text-anchor="middle" opacity=".6">→</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="60"></div></div>
          <div class="skill-pills"><span class="spill">🧠 COGNITIVE</span><span class="spill">⚡ STRATEGY</span></div>
          <p class="card-game-name">Tile Puzzle</p>
          <p class="card-game-desc">Slide tiles to solve — A* hints when stuck! 🧩</p>
          <button class="play-btn" onclick="launchGame('../games/tile_puzzle.php','#3b0764','157,63,255')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- HANGMAN QUEST -->
      <div class="game-card" style="--gc:#FF8FBC;--gc-rgb:255,143,188;--card-bg:linear-gradient(145deg,#180510,#3a0820)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>WORD</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <line x1="30" y1="135" x2="100" y2="135" stroke="#4a0e2d" stroke-width="8" stroke-linecap="round"/>
            <line x1="65" y1="135" x2="65" y2="30" stroke="#4a0e2d" stroke-width="8" stroke-linecap="round"/>
            <line x1="61" y1="30" x2="115" y2="30" stroke="#4a0e2d" stroke-width="8" stroke-linecap="round"/>
            <line x1="110" y1="30" x2="110" y2="45" stroke="#4a0e2d" stroke-width="4" stroke-linecap="round"/>
            <circle cx="110" cy="58" r="11" fill="none" stroke="#FF8FBC" stroke-width="4.5"/>
            <line x1="110" y1="69" x2="110" y2="95" stroke="#FF8FBC" stroke-width="4.5" stroke-linecap="round"/>
            <line x1="110" y1="76" x2="95" y2="86" stroke="#FF8FBC" stroke-width="4.5" stroke-linecap="round"/>
            <line x1="110" y1="76" x2="125" y2="86" stroke="#FF8FBC" stroke-width="4.5" stroke-linecap="round"/>
            <line x1="110" y1="95" x2="98" y2="112" stroke="#FF8FBC" stroke-width="4.5" stroke-linecap="round"/>
            <line x1="110" y1="95" x2="122" y2="112" stroke="#FF8FBC" stroke-width="4.5" stroke-linecap="round"/>
            <line x1="25" y1="100" x2="45" y2="100" stroke="#FF8FBC" stroke-width="4" stroke-linecap="round"/>
            <text x="27" y="93" font-family="monospace" font-size="24" font-weight="bold" fill="#FF8FBC">Y</text>
            <line x1="53" y1="100" x2="73" y2="100" stroke="#FF8FBC" stroke-width="4" stroke-linecap="round" opacity=".3"/>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="45"></div></div>
          <div class="skill-pills"><span class="spill">📚 VOCAB</span><span class="spill">⚡ LOGIC</span></div>
          <p class="card-game-name">Hangman Quest</p>
          <p class="card-game-desc">Guess the word letter by letter — use hints! 💬</p>
          <button class="play-btn" onclick="launchGame('../games/hangman_quest.php','#831843','255,143,188')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- SYNONYM CHALLENGE -->
      <div class="game-card" style="--gc:#4AACFF;--gc-rgb:74,172,255;--card-bg:linear-gradient(145deg,#06101e,#0d2040)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>ENGLISH</div>
          <div class="card-stars">★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 48 Q22 35 38 35 L88 35 Q98 35 98 48 L98 70 Q98 80 83 80 L35 80 Q22 80 22 70Z" fill="#4AACFF"/>
            <text x="60" y="55" font-size="16" fill="#fff" text-anchor="middle" font-weight="700">HAPPY</text>
            <path d="M62 85 Q62 98 78 98 L128 98 Q138 98 138 85 L138 63 Q138 53 123 53 L70 53 Q62 53 62 63Z" fill="#9D3FFF"/>
            <text x="100" y="73" font-size="16" fill="#fff" text-anchor="middle" font-weight="700">JOYFUL</text>
            <line x1="93" y1="61" x2="107" y2="61" stroke="#fff" stroke-width="5"/>
            <path d="M105 57 L112 61 L105 65" fill="#fff"/>
            <path d="M122 115 L132 125 L150 105" fill="none" stroke="#4ade80" stroke-width="7" stroke-linecap="round"/>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
          <div class="skill-pills"><span class="spill">✍️ WRITING</span><span class="spill">📖 WORDS</span></div>
          <p class="card-game-name">Synonym Challenge</p>
          <p class="card-game-desc">Match the meanings! High-speed vocabulary training.</p>
          <button class="play-btn" onclick="launchGame('../games/synonym_challenge.php','#1e3a8a','74,172,255')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- TOWER BLOCKS -->
      <div class="game-card" style="--gc:#FBBF24;--gc-rgb:251,191,36;--card-bg:linear-gradient(145deg,#100a01,#2a1e03)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>ARCADE</div>
          <div class="card-stars">★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="42" y="118" width="76" height="17" rx="4" fill="#4AACFF"/>
            <rect x="47" y="101" width="66" height="17" rx="4" fill="#1e3a8a"/>
            <rect x="45" y="84" width="70" height="17" rx="4" fill="#4AACFF"/>
            <rect x="50" y="67" width="60" height="17" rx="4" fill="#1e3a8a"/>
            <rect x="44" y="50" width="72" height="17" rx="4" fill="#4AACFF"/>
            <rect x="53" y="32" width="54" height="17" rx="4" fill="#FBBF24"/>
            <line x1="50" y1="39" x2="38" y2="39" stroke="#fff" stroke-width="4" opacity="0.8"/>
            <line x1="110" y1="39" x2="122" y2="39" stroke="#fff" stroke-width="4" opacity="0.8"/>
            <text x="125" y="68" font-size="24" opacity="0.95">🏗️</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
          <div class="skill-pills"><span class="spill">⚡ TIMING</span><span class="spill">🎯 PRECISION</span></div>
          <p class="card-game-name">Tower Blocks</p>
          <p class="card-game-desc">Stack blocks as high as you can! Click at the right moment.</p>
          <button class="play-btn" onclick="launchGame('../games/tower_blocks.php','#78350f','251,191,36')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- IMAGE PUZZLE -->
      <div class="game-card" style="--gc:#d946ef;--gc-rgb:217,70,239;--card-bg:linear-gradient(145deg,#150520,#300a45)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>PUZZLE</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="25" y="25" width="110" height="110" rx="8" fill="#1e1b4b" stroke="#d946ef" stroke-width="7"/>
            <path d="M 28 28 L 80 28 L 80 40 A 10 10 0 0 0 100 40 L 100 28 L 132 28 L 132 80 L 120 80 A 10 10 0 0 0 120 100 L 132 100 L 132 132 L 80 132 L 80 120 A 10 10 0 0 1 60 120 L 60 132 L 28 132 Z" fill="#701a75" opacity="0.7"/>
            <circle cx="60" cy="55" r="16" fill="#facc15"/>
            <path d="M 28 132 L 65 80 L 95 115 L 125 90 L 132 100 L 132 132 Z" fill="#38bdf8"/>
            <g transform="translate(85, 85)">
              <path d="M 0 0 L 40 0 L 40 12 A 10 10 0 0 1 60 12 L 60 0 L 90 0 L 90 40 L 78 40 A 10 10 0 0 1 78 60 L 90 60 L 90 90 L 40 90 L 40 78 A 10 10 0 0 0 20 78 L 20 90 L 0 90 Z" fill="#d946ef" transform="scale(0.45)"/>
            </g>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="45"></div></div>
          <div class="skill-pills"><span class="spill">🧩 PUZZLE</span><span class="spill">👁 VISION</span></div>
          <p class="card-game-name">Image Puzzle</p>
          <p class="card-game-desc">Rebuild the scattered image pieces! 🖼️</p>
          <button class="play-btn" onclick="launchGame('../games/image_puzzle.php','#701a75','217,70,239')">▶ ENGAGE</button>
        </div>
      </div>

      <!-- SPELLING BEE -->
      <div class="game-card" style="--gc:#f59e0b;--gc-rgb:245,158,11;--card-bg:linear-gradient(145deg,#130a01,#3a1d02)">
        <div class="card-bg"></div><div class="card-grid-overlay"></div><div class="card-scan"></div>
        <div class="card-header-bar">
          <div class="card-badge"><div class="badge-bar"></div>LANGUAGE</div>
          <div class="card-stars">★★★</div>
        </div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="15" y="15" width="130" height="130" rx="10" fill="#1c1003"/>
            <ellipse cx="80" cy="72" rx="28" ry="20" fill="#f59e0b"/>
            <rect x="60" y="65" width="12" height="14" rx="3" fill="#1c1003" opacity=".7"/>
            <rect x="76" y="65" width="12" height="14" rx="3" fill="#1c1003" opacity=".7"/>
            <circle cx="80" cy="52" r="14" fill="#f59e0b"/>
            <circle cx="75" cy="49" r="3" fill="#1c1003"/>
            <circle cx="85" cy="49" r="3" fill="#1c1003"/>
            <line x1="75" y1="39" x2="68" y2="30" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
            <circle cx="67" cy="29" r="3" fill="#f59e0b"/>
            <line x1="85" y1="39" x2="92" y2="30" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
            <circle cx="93" cy="29" r="3" fill="#f59e0b"/>
            <ellipse cx="58" cy="58" rx="16" ry="9" fill="white" opacity=".5" transform="rotate(-20 58 58)"/>
            <ellipse cx="102" cy="58" rx="16" ry="9" fill="white" opacity=".5" transform="rotate(20 102 58)"/>
            <rect x="30" y="108" width="100" height="18" rx="6" fill="none" stroke="#f59e0b" stroke-width="2"/>
            <text x="43" y="122" font-family="monospace" font-size="12" fill="#f59e0b" opacity=".7">b-e-e-h-i-v-e</text>
          </svg>
        </div>
        <div class="card-body">
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="55"></div></div>
          <div class="skill-pills"><span class="spill">📚 SPELLING</span><span class="spill">👂 LISTENING</span></div>
          <p class="card-game-name">Spelling Bee</p>
          <p class="card-game-desc">Hear the word, spell it right! 📢</p>
          <button class="play-btn" onclick="launchGame('../games/spelling_bee.php','#78350f','245,158,11')">▶ ENGAGE</button>
        </div>
      </div>

    </div><!-- /cardsGrid -->
  </div><!-- /gamesArea -->
</div><!-- /main -->

<!-- ═══ BUDDY SVGs + LOGIC ═══ -->
<script>
const BUDDY_SVGS = {
  joy: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="60" cy="22" rx="30" ry="16" fill="#38BDF8"/>
<polygon points="48,14 55,0 63,16" fill="#38BDF8"/>
<polygon points="60,11 68,0 75,14" fill="#60CAFF"/>
<polygon points="36,18 41,5 50,18" fill="#29A8E0"/>
<ellipse cx="60" cy="78" rx="40" ry="44" fill="#FDE68A"/>
<ellipse cx="28" cy="88" rx="13" ry="8" fill="rgba(251,146,60,.32)"/>
<ellipse cx="92" cy="88" rx="13" ry="8" fill="rgba(251,146,60,.32)"/>
<ellipse cx="44" cy="72" rx="13" ry="14" fill="white" class="eb"/>
<circle cx="44" cy="74" r="8" fill="#38BDF8" class="eb"/>
<circle cx="44" cy="74" r="4.5" fill="#1E3A5F" class="eb"/>
<circle cx="46" cy="71" r="2" fill="white" class="eb"/>
<ellipse cx="76" cy="72" rx="13" ry="14" fill="white" class="eb eb2"/>
<circle cx="76" cy="74" r="8" fill="#38BDF8" class="eb eb2"/>
<circle cx="76" cy="74" r="4.5" fill="#1E3A5F" class="eb eb2"/>
<circle cx="78" cy="71" r="2" fill="white" class="eb eb2"/>
<path d="M36 96 Q60 118 84 96" stroke="#B45309" stroke-width="4" fill="none" stroke-linecap="round"/>
<rect x="50" y="96" width="9" height="8" rx="2.5" fill="white"/>
<rect x="61" y="96" width="9" height="8" rx="2.5" fill="white"/>
</g></svg>`,
  sadness: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="60" cy="32" rx="36" ry="28" fill="#2563EB"/>
<ellipse cx="34" cy="50" rx="12" ry="22" fill="#1D4ED8"/>
<ellipse cx="60" cy="82" rx="35" ry="40" fill="#93C5FD"/>
<ellipse cx="44" cy="76" rx="10" ry="12" fill="white" class="eb"/>
<circle cx="44" cy="78" r="7" fill="#2563EB" class="eb"/>
<circle cx="44" cy="78" r="4" fill="#1E3A8A" class="eb"/>
<circle cx="46" cy="75" r="2" fill="white" class="eb"/>
<ellipse cx="76" cy="76" rx="10" ry="12" fill="white" class="eb eb2"/>
<circle cx="76" cy="78" r="7" fill="#2563EB" class="eb eb2"/>
<circle cx="76" cy="78" r="4" fill="#1E3A8A" class="eb eb2"/>
<circle cx="78" cy="75" r="2" fill="white" class="eb eb2"/>
<path d="M42 102 Q60 94 78 102" stroke="#1D4ED8" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<ellipse cx="40" cy="116" rx="3.5" ry="6" fill="#BFDBFE" opacity=".9"/>
<circle cx="40" cy="111" r="3.5" fill="#BFDBFE" opacity=".9"/>
</g></svg>`,
  anger: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg">
<g style="animation:headShake 1.8s ease-in-out infinite">
<path d="M52 30 Q46 14 56 8 Q58 20 60 16 Q62 8 66 12 Q64 22 68 18 Q72 8 78 14 Q74 26 68 28Z" fill="#FB923C"/>
<rect x="18" y="34" width="84" height="78" rx="14" fill="#DC2626"/>
<polygon points="22,52 50,66 50,71 22,55" fill="#7F1D1D"/>
<polygon points="98,52 70,66 70,71 98,55" fill="#7F1D1D"/>
<ellipse cx="42" cy="74" rx="13" ry="11" fill="white" class="eb"/>
<circle cx="42" cy="74" r="7" fill="#7F1D1D" class="eb"/>
<circle cx="44" cy="71" r="3" fill="white" class="eb"/>
<ellipse cx="78" cy="74" rx="13" ry="11" fill="white" class="eb eb2"/>
<circle cx="78" cy="74" r="7" fill="#7F1D1D" class="eb eb2"/>
<circle cx="80" cy="71" r="3" fill="white" class="eb eb2"/>
<rect x="32" y="94" width="56" height="14" rx="6" fill="#7F1D1D"/>
<rect x="34" y="94" width="9" height="14" fill="white"/>
<rect x="45" y="94" width="9" height="14" fill="white"/>
<rect x="56" y="94" width="9" height="14" fill="white"/>
<rect x="67" y="94" width="8" height="14" fill="white"/>
</g></svg>`,
  disgust: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g class="breathe">
<ellipse cx="60" cy="24" rx="36" ry="22" fill="#15803D"/>
<ellipse cx="38" cy="42" rx="12" ry="22" fill="#166534"/>
<ellipse cx="82" cy="42" rx="12" ry="22" fill="#166534"/>
<ellipse cx="60" cy="80" rx="37" ry="42" fill="#4ADE80"/>
<ellipse cx="44" cy="70" rx="14" ry="12" fill="white" class="eb"/>
<circle cx="44" cy="70" r="8" fill="#15803D" class="eb"/>
<circle cx="44" cy="70" r="4.5" fill="#052e16" class="eb"/>
<ellipse cx="76" cy="70" rx="14" ry="12" fill="white" class="eb eb2"/>
<circle cx="76" cy="70" r="8" fill="#15803D" class="eb eb2"/>
<circle cx="76" cy="70" r="4.5" fill="#052e16" class="eb eb2"/>
<path d="M40 96 Q52 90 60 92 Q68 90 80 96" stroke="#14532D" stroke-width="3.5" fill="none" stroke-linecap="round"/>
</g></svg>`,
  fear: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg">
<g style="animation:tremor .3s ease-in-out infinite alternate">
<ellipse cx="60" cy="82" rx="32" ry="48" fill="#D8B4FE"/>
<ellipse cx="44" cy="70" rx="17" ry="20" fill="white" class="eb"/>
<circle cx="44" cy="72" r="11" fill="#7E22CE" class="eb"/>
<circle cx="44" cy="72" r="6" fill="#1A0533" class="eb"/>
<circle cx="47" cy="68" r="3.5" fill="white" class="eb"/>
<ellipse cx="76" cy="70" rx="17" ry="20" fill="white" class="eb eb2"/>
<circle cx="76" cy="72" r="11" fill="#7E22CE" class="eb eb2"/>
<circle cx="76" cy="72" r="6" fill="#1A0533" class="eb eb2"/>
<circle cx="79" cy="68" r="3.5" fill="white" class="eb eb2"/>
<ellipse cx="60" cy="108" rx="12" ry="10" fill="#4C1D95"/>
</g></svg>`,
  anxiety: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g class="breathe">
<ellipse cx="60" cy="26" rx="38" ry="22" fill="#EA580C"/>
<ellipse cx="60" cy="84" rx="38" ry="46" fill="#FDBA74"/>
<circle cx="44" cy="78" r="13" fill="white" class="eb"/>
<circle cx="44" cy="78" r="2" fill="#431407" class="eb"/>
<circle cx="47" cy="73" r="2.5" fill="white" class="eb"/>
<circle cx="76" cy="78" r="13" fill="white" class="eb eb2"/>
<circle cx="76" cy="78" r="2" fill="#431407" class="eb eb2"/>
<circle cx="79" cy="73" r="2.5" fill="white" class="eb eb2"/>
<path d="M36 106 Q48 114 60 106 Q72 114 84 106" stroke="#92400E" stroke-width="3.5" fill="none" stroke-linecap="round"/>
</g></svg>`
};

const BUDDY_META = {
  joy:     { color:'#FFE000', rgb:'255,224,0', bubble:'AGENT READY. PICK YOUR MISSION, SOLDIER! ★', emoji:'★' },
  sadness: { color:'#60A5FA', rgb:'96,165,250', bubble:'It\'s okay if it\'s hard. Just try your best... 💧', emoji:'💧' },
  anger:   { color:'#FF4655', rgb:'255,70,85', bubble:'LET\'S CRUSH IT. FULL AGGRESSION. NOW. 🔥', emoji:'🔥' },
  disgust: { color:'#4ADE80', rgb:'74,222,128', bubble:'Only top-tier scores. Don\'t embarrass me. 😒', emoji:'⬡' },
  fear:    { color:'#C084FC', rgb:'192,132,252', bubble:'Y-you can do it... I\'ll be watching... 👁️', emoji:'👁' },
  anxiety: { color:'#FB923C', rgb:'251,146,60', bubble:'DID YOU CHECK THE RULES?! CHECK AGAIN. GO! ⚡', emoji:'⚡' }
};

function initBuddy() {
  let buddy = null;
  try { const raw = sessionStorage.getItem('chosen_character'); if (raw) buddy = JSON.parse(raw); } catch(e){}
  if (!buddy || !BUDDY_SVGS[buddy.id]) buddy = { id: 'joy', name: 'JOY' };

  const meta = BUDDY_META[buddy.id];

  document.getElementById('tbBuddyEmoji').textContent = meta.emoji;
  document.getElementById('tbBuddyLabel').textContent = buddy.name.toUpperCase() + ' ONLINE';
  document.getElementById('bName').textContent = buddy.name.toUpperCase();
  document.getElementById('bubbleText').textContent = meta.bubble;
  document.getElementById('buddyFaceWrap').innerHTML = BUDDY_SVGS[buddy.id];

  const played = parseInt(sessionStorage.getItem('gamesPlayed')||'0');
  const best   = sessionStorage.getItem('bestScore')||'—';
  const streak = parseInt(sessionStorage.getItem('streak')||'0');
  document.getElementById('statPlayed').textContent = played;
  document.getElementById('statBest').textContent = best;
  document.getElementById('statStreak').textContent = streak;
  document.getElementById('totalScore').textContent = sessionStorage.getItem('totalScore')||'0';
  document.getElementById('starsCount').textContent = sessionStorage.getItem('starsCount')||'0';
}

/* ═══ ANIMATED CYBERPUNK GRID CANVAS ═══ */
const canvas = document.getElementById('gridCanvas');
const ctx    = canvas.getContext('2d');
let W, H;

function resizeCanvas() {
  W = canvas.width  = window.innerWidth;
  H = canvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

const NODES = Array.from({length: 60}, () => ({
  x: Math.random() * window.innerWidth,
  y: Math.random() * window.innerHeight,
  vx: (Math.random() - .5) * .4,
  vy: (Math.random() - .5) * .4,
  r: Math.random() * 1.5 + .5,
  color: Math.random() > .5 ? '#FF4655' : '#00F5FF'
}));

let frame = 0;
(function animate() {
  requestAnimationFrame(animate);
  ctx.clearRect(0,0,W,H);
  frame++;

  // Moving grid
  const offset = (frame * .3) % 60;
  ctx.strokeStyle = 'rgba(0,245,255,0.03)';
  ctx.lineWidth = 1;
  for (let x = offset; x < W; x += 60) {
    ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.stroke();
  }
  for (let y = offset; y < H; y += 60) {
    ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke();
  }

  // Diagonal neon accents
  ctx.strokeStyle = 'rgba(255,70,85,0.04)';
  for (let i = -H; i < W; i += 120) {
    ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i + H, H); ctx.stroke();
  }

  // Particles + connections
  NODES.forEach(n => {
    n.x += n.vx; n.y += n.vy;
    if (n.x < 0) n.x = W; if (n.x > W) n.x = 0;
    if (n.y < 0) n.y = H; if (n.y > H) n.y = 0;
    ctx.beginPath();
    ctx.arc(n.x, n.y, n.r, 0, Math.PI*2);
    ctx.fillStyle = n.color;
    ctx.globalAlpha = .4;
    ctx.fill();
    ctx.globalAlpha = 1;
  });

  // Connect nearby nodes
  for (let i = 0; i < NODES.length; i++) {
    for (let j = i+1; j < NODES.length; j++) {
      const dx = NODES[i].x - NODES[j].x;
      const dy = NODES[i].y - NODES[j].y;
      const dist = Math.sqrt(dx*dx+dy*dy);
      if (dist < 120) {
        const alpha = (1 - dist/120) * .06;
        ctx.beginPath();
        ctx.moveTo(NODES[i].x, NODES[i].y);
        ctx.lineTo(NODES[j].x, NODES[j].y);
        ctx.strokeStyle = `rgba(0,245,255,${alpha})`;
        ctx.lineWidth = .5;
        ctx.stroke();
      }
    }
  }

  // Occasional horizontal glitch line
  if (frame % 180 < 3) {
    const y = Math.random() * H;
    ctx.fillStyle = `rgba(255,70,85,${.04 + Math.random()*.06})`;
    ctx.fillRect(0, y, W, 1 + Math.random()*2);
  }
})();

/* ═══ GSAP ANIMATIONS ═══ */
gsap.registerPlugin(ScrollTrigger);

// Topbar entrance
gsap.from('.topbar', { y: -60, opacity: 0, duration: .6, ease: 'power3.out' });

// Buddy panel entrance
gsap.from('#buddyPanel', { x: -60, opacity: 0, duration: .8, delay: .2, ease: 'power3.out' });

// Title entrance
gsap.from('.games-eyebrow', { x: 30, opacity: 0, duration: .5, delay: .4, ease: 'power2.out' });
gsap.from('.games-title', { x: 40, opacity: 0, duration: .6, delay: .5, ease: 'power3.out' });
gsap.from('.stars-badge', { x: 30, opacity: 0, duration: .5, delay: .6, ease: 'power2.out' });

// Staggered card entrance with GSAP
gsap.fromTo('.game-card',
  { y: 50, opacity: 0, scale: .95, rotateY: -5 },
  {
    y: 0, opacity: 1, scale: 1, rotateY: 0,
    duration: .55,
    stagger: .06,
    delay: .7,
    ease: 'back.out(1.4)'
  }
);

// Buddy face float amplified by GSAP
gsap.to('.buddy-face-inner', {
  y: -8, rotation: 2,
  duration: 2.2,
  repeat: -1,
  yoyo: true,
  ease: 'sine.inOut'
});

// Progress bars animate in
setTimeout(() => {
  document.querySelectorAll('.mini-prog-fill').forEach(el => {
    const target = parseInt(el.dataset.fill || '0');
    gsap.to(el, { width: target + '%', duration: 1.4, ease: 'power2.out', delay: Math.random() * .4 });
  });
}, 900);

// Card hover — GSAP magnetic effect
document.querySelectorAll('.game-card').forEach(card => {
  card.addEventListener('mousemove', e => {
    const rect = card.getBoundingClientRect();
    const cx = rect.left + rect.width/2;
    const cy = rect.top + rect.height/2;
    const dx = (e.clientX - cx) / rect.width * 10;
    const dy = (e.clientY - cy) / rect.height * 10;
    gsap.to(card, { rotateX: -dy, rotateY: dx, duration: .2, ease: 'power1.out', transformPerspective: 800 });
  });
  card.addEventListener('mouseleave', () => {
    gsap.to(card, { rotateX: 0, rotateY: 0, duration: .5, ease: 'elastic.out(1,.5)' });
  });
});

// Occasional glitch stripe
const glitchStripe = document.getElementById('glitchStripe');
setInterval(() => {
  if (Math.random() > .7) {
    const y = Math.random() * window.innerHeight;
    glitchStripe.style.top = y + 'px';
    gsap.fromTo(glitchStripe, { opacity: 0, scaleX: 0 }, { opacity: .6, scaleX: 1, duration: .08, yoyo: true, repeat: 3, ease: 'none', onComplete: () => { glitchStripe.style.opacity = 0; } });
  }
}, 1200);

/* ═══ LAUNCH GAME ═══ */
function launchGame(href, color, rgb) {
  const portal = document.getElementById('portal');
  const text   = document.getElementById('portalText');

  // Dramatic GSAP portal
  gsap.timeline()
    .to(portal, { opacity: 1, duration: .1, onStart: () => { portal.style.pointerEvents = 'all'; } })
    .to(text, { opacity: 1, duration: .2 })
    .to('.game-card', { scale: .9, opacity: 0, stagger: .02, duration: .3, ease: 'power2.in' }, '-=.1')
    .to('#buddyPanel', { x: -100, opacity: 0, duration: .3, ease: 'power2.in' }, '-=.3')
    .to('.topbar', { y: -60, opacity: 0, duration: .2 }, '-=.2')
    .add(() => {
      // Glitch effect
      gsap.to(portal, { x: gsap.utils.random(-6,6), repeat: 5, yoyo: true, duration: .04, ease: 'none' });
    })
    .add(() => { window.location.href = href; }, '+=.5');
}

/* ═══ INIT ═══ */
initBuddy();
</script>
</body>
</html>