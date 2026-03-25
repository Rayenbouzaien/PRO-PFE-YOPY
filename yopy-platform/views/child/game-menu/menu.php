<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YOPY &mdash; Game Menu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Nunito:wght@600;700;800;900&family=Baloo+2:wght@700;800&display=swap" rel="stylesheet">
  <style>
    /* ═══════════════════════════════════════════
   RESET + BASE
═══════════════════════════════════════════ */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    html,
    body {
      width: 100%;
      height: 100%;
      overflow: hidden
    }

    body {
      font-family: 'Nunito', sans-serif;
      background: #09051E;
      color: #fff;
      cursor: default;
    }

    /* ═══════════════════════════════════════════
   BACKGROUND LAYERS
═══════════════════════════════════════════ */
    #bgLayer {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      transition: background 1s ease;
      background:
        radial-gradient(ellipse 70% 55% at 20% 0%, rgba(110, 50, 220, .22) 0%, transparent 55%),
        radial-gradient(ellipse 55% 45% at 85% 15%, rgba(50, 140, 255, .15) 0%, transparent 50%),
        radial-gradient(ellipse 60% 55% at 50% 100%, rgba(180, 60, 150, .14) 0%, transparent 55%),
        linear-gradient(155deg, #09051E 0%, #0D0830 50%, #080E24 100%);
    }

    /* dot grid */
    #bgLayer::after {
      content: '';
      position: absolute;
      inset: 0;
      pointer-events: none;
      background-image: radial-gradient(rgba(255, 255, 255, .06) 1px, transparent 1px);
      background-size: 30px 30px;
    }

    #particleCanvas {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none
    }

    /* ═══════════════════════════════════════════
   TOP BAR
═══════════════════════════════════════════ */
    .topbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 200;
      height: 58px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      background: rgba(9, 5, 30, .75);
      backdrop-filter: blur(24px);
      border-bottom: 1px solid rgba(180, 120, 255, .12);
    }

    .tb-logo {
      font-family: 'Lilita One', cursive;
      font-size: 22px;
      letter-spacing: 1px;
      background: linear-gradient(130deg, #C084FC, #F472B6, #FB923C);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .tb-mid {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: 'Baloo 2', cursive;
      font-size: 15px;
      font-weight: 800;
      color: rgba(255, 255, 255, .65);
    }

    .tb-buddy-mini {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      border: 2px solid var(--buddy-color, #C084FC);
      box-shadow: 0 0 10px rgba(var(--buddy-rgb, 192, 132, 252), .4);
    }

    .tb-right {
      display: flex;
      align-items: center;
      gap: 12px
    }

    .tb-score-pill {
      font-size: 12px;
      font-weight: 800;
      padding: 5px 14px;
      border-radius: 100px;
      background: rgba(251, 191, 36, .1);
      border: 1.5px solid rgba(251, 191, 36, .25);
      color: #FBBF24;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .tb-back {
      font-size: 11px;
      font-weight: 700;
      padding: 6px 14px;
      border-radius: 100px;
      background: rgba(255, 255, 255, .06);
      border: 1px solid rgba(255, 255, 255, .12);
      color: rgba(255, 255, 255, .5);
      cursor: pointer;
      text-decoration: none;
      transition: background .2s, color .2s;
    }

    .tb-back:hover {
      background: rgba(255, 255, 255, .12);
      color: #fff
    }

    /* ═══════════════════════════════════════════
   MAIN LAYOUT
═══════════════════════════════════════════ */
    #main {
      position: fixed;
      top: 58px;
      left: 0;
      right: 0;
      bottom: 0;
      display: flex;
      z-index: 1;
      overflow: hidden;
    }

    /* ═══════════════════════════════════════════
   LEFT — BUDDY PANEL (24%)
═══════════════════════════════════════════ */
    #buddyPanel {
      width: 24%;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 24px 16px 24px;
      position: relative;
      overflow: hidden;
      border-right: 1px solid rgba(255, 255, 255, .05);
    }

    #buddyBg {
      position: absolute;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      transition: background 1s ease;
    }

    #buddyOrb {
      position: absolute;
      width: 260px;
      height: 260px;
      border-radius: 50%;
      bottom: -60px;
      left: 50%;
      transform: translateX(-50%);
      filter: blur(80px);
      opacity: 0;
      transition: background 1s ease, opacity .8s ease;
      pointer-events: none;
      z-index: 0;
    }

    /* greeting */
    .buddy-greeting {
      position: relative;
      z-index: 2;
      font-family: 'Baloo 2', cursive;
      font-size: 13px;
      font-weight: 700;
      color: rgba(255, 255, 255, .5);
      letter-spacing: .3px;
      margin-bottom: 2px;
      text-align: center;
    }

    .buddy-name {
      position: relative;
      z-index: 2;
      font-family: 'Lilita One', cursive;
      font-size: 22px;
      color: #fff;
      text-align: center;
      margin-bottom: 14px;
      text-shadow: 0 0 20px rgba(var(--buddy-rgb, 192, 132, 252), .5);
    }

    /* buddy face */
    #buddyFaceWrap {
      position: relative;
      z-index: 2;
      width: min(160px, 80%);
      aspect-ratio: 1;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      filter: drop-shadow(0 12px 32px rgba(var(--buddy-rgb, 192, 132, 252), .45));
      animation: buddyFloat 3.5s ease-in-out infinite;
    }

    #buddyFaceWrap svg {
      width: 100%;
      height: auto;
      overflow: visible
    }

    @keyframes buddyFloat {

      0%,
      100% {
        transform: translateY(0) rotate(-2deg)
      }

      50% {
        transform: translateY(-14px) rotate(2deg)
      }
    }

    /* speech bubble */
    .speech-bubble {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, .08);
      border: 1.5px solid rgba(255, 255, 255, .14);
      border-radius: 18px 18px 18px 4px;
      padding: 12px 16px;
      margin-top: 14px;
      backdrop-filter: blur(12px);
      max-width: 95%;
    }

    .speech-bubble::before {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 16px;
      border-left: 10px solid transparent;
      border-right: 10px solid transparent;
      border-top: 10px solid rgba(255, 255, 255, .14);
    }

    .bubble-text {
      font-size: 12.5px;
      font-weight: 700;
      color: rgba(255, 255, 255, .8);
      line-height: 1.6;
      text-align: left;
    }

    /* stats row */
    .buddy-stats {
      position: relative;
      z-index: 2;
      width: 100%;
      margin-top: 18px;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .stat-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(255, 255, 255, .04);
      border: 1px solid rgba(255, 255, 255, .07);
      border-radius: 12px;
      padding: 8px 14px;
    }

    .stat-lbl {
      font-size: 11px;
      font-weight: 700;
      color: rgba(255, 255, 255, .45);
      letter-spacing: 1px;
      text-transform: uppercase
    }

    .stat-val {
      font-family: 'Lilita One', cursive;
      font-size: 16px;
      color: var(--buddy-color, #C084FC)
    }

    /* change buddy btn */
    .change-btn {
      position: relative;
      z-index: 2;
      margin-top: auto;
      width: 100%;
      font-family: 'Baloo 2', cursive;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .5px;
      padding: 10px;
      border-radius: 100px;
      background: rgba(255, 255, 255, .06);
      border: 1.5px solid rgba(255, 255, 255, .12);
      color: rgba(255, 255, 255, .5);
      cursor: pointer;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      transition: background .25s, border-color .25s, color .25s;
    }

    .change-btn:hover {
      background: rgba(255, 255, 255, .12);
      border-color: rgba(255, 255, 255, .25);
      color: #fff;
    }

    /* ═══════════════════════════════════════════
   DIVIDER
═══════════════════════════════════════════ */
    .vdiv {
      width: 1px;
      flex-shrink: 0;
      background: linear-gradient(to bottom, transparent, rgba(180, 120, 255, .2) 30%, rgba(255, 160, 100, .2) 70%, transparent);
    }

    /* ═══════════════════════════════════════════
   RIGHT — GAMES AREA (76%)
═══════════════════════════════════════════ */
    #gamesArea {
      flex: 1;
      padding: 28px 32px;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .games-header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      margin-bottom: 26px;
      flex-shrink: 0;
    }

    .games-title {
      font-family: 'Lilita One', cursive;
      font-size: clamp(26px, 2.8vw, 38px);
      background: linear-gradient(120deg, #E0C8FF, #fff, #FFD9A8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1;
    }

    .games-title span {
      display: block;
      font-size: clamp(12px, 1.1vw, 14px);
      font-family: 'Nunito', sans-serif;
      font-weight: 700;
      color: rgba(255, 255, 255, .4);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 4px;
      -webkit-text-fill-color: rgba(255, 255, 255, .4)
    }

    .total-stars {
      display: flex;
      align-items: center;
      gap: 6px;
      font-family: 'Baloo 2', cursive;
      font-size: 14px;
      font-weight: 700;
      color: #FBBF24;
    }

    /* ═══════════════════════════════════════════
   GAME CARDS GRID
═══════════════════════════════════════════ */
    /* ═══════════════════════════════════════════
   GAME CARDS GRID
═══════════════════════════════════════════ */
    #cardsGrid {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      grid-auto-rows: max-content;
      /* Let the cards be as tall as they need to be */
      gap: 22px;
      overflow-y: auto;
      min-height: 0;
      /* THE FIX: Forces the scrollbar to appear inside the container */
      padding-bottom: 40px;
      padding-right: 10px;
    }

    /* Custom Scrollbar Styling */
    #cardsGrid::-webkit-scrollbar {
      width: 8px;
    }

    #cardsGrid::-webkit-scrollbar-track {
      background: rgba(255, 255, 255, 0.04);
      border-radius: 100px;
    }

    #cardsGrid::-webkit-scrollbar-thumb {
      background: linear-gradient(to bottom, #EBB6CB, #E0C8FF);
      border-radius: 100px;
    }

    /* ── GAME CARD ── */
    .game-card {
      min-height: 320px;
      /* Prevents the button from being clipped */
      border-radius: 28px;
      position: relative;
      overflow: hidden;
      cursor: pointer;
      border: 2px solid rgba(255, 255, 255, 0.08);
      display: flex;
      flex-direction: column;
      opacity: 0;
      transform: translateY(36px) scale(0.97);
      animation: gcIn 0.6s cubic-bezier(0.34, 1.4, 0.64, 1) forwards;
      transition: transform 0.38s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.38s ease, border-color 0.3s ease;
    }

    .game-card:nth-child(1) {
      animation-delay: .08s
    }

    .game-card:nth-child(2) {
      animation-delay: .18s
    }

    .game-card:nth-child(3) {
      animation-delay: .28s
    }

    @keyframes gcIn {
      to {
        opacity: 1;
        transform: translateY(0) scale(1)
      }
    }

    .game-card:hover {
      transform: translateY(-10px) scale(1.02) rotate(-.5deg);
      box-shadow: 0 30px 60px rgba(0, 0, 0, .55), 0 0 0 1px var(--gc);
      border-color: var(--gc);
    }

    .game-card:hover .card-shine {
      opacity: 1
    }

    .game-card:hover .play-btn {
      transform: translateY(0);
      opacity: 1
    }

    .game-card:hover .card-pattern {
      transform: scale(1.08) rotate(4deg)
    }

    /* pattern bg */
    .card-bg-solid {
      position: absolute;
      inset: 0;
      z-index: 0;
      background: var(--card-bg);
      transition: transform .5s ease;
    }

    .card-pattern {
      position: absolute;
      inset: -10%;
      z-index: 1;
      pointer-events: none;
      opacity: .22;
      transition: transform .5s ease, opacity .4s ease;
    }

    .game-card:hover .card-pattern {
      opacity: .35
    }

    /* shine sweep */
    .card-shine {
      position: absolute;
      inset: 0;
      z-index: 2;
      pointer-events: none;
      background: linear-gradient(125deg, transparent 30%, rgba(255, 255, 255, .07) 50%, transparent 70%);
      opacity: 0;
      transition: opacity .35s ease;
    }

    /* top badge */
    .card-badge {
      position: absolute;
      top: 16px;
      left: 16px;
      z-index: 5;
      display: flex;
      align-items: center;
      gap: 6px;
      background: rgba(0, 0, 0, .35);
      backdrop-filter: blur(8px);
      border: 1px solid rgba(255, 255, 255, .12);
      border-radius: 100px;
      padding: 5px 12px;
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(255, 255, 255, .7);
    }

    .badge-dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--gc);
      box-shadow: 0 0 6px var(--gc)
    }

    /* stars row */
    .card-stars {
      position: absolute;
      top: 16px;
      right: 16px;
      z-index: 5;
      display: flex;
      gap: 3px;
      font-size: 13px;
    }

    /* giant icon area */
    .card-icon-area {
      position: relative;
      z-index: 3;
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 16px 8px;
    }

    .card-icon-svg {
      width: min(130px, 75%);
      height: auto;
      filter: drop-shadow(0 12px 28px rgba(0, 0, 0, .4));
      animation: iconIdle 4s ease-in-out infinite;
      transition: transform .35s ease;
    }

    .game-card:hover .card-icon-svg {
      animation: iconHover .5s ease-in-out infinite alternate;
    }

    @keyframes iconIdle {

      0%,
      100% {
        transform: translateY(0) rotate(-3deg)
      }

      50% {
        transform: translateY(-10px) rotate(3deg)
      }
    }

    @keyframes iconHover {
      0% {
        transform: translateY(0) scale(1) rotate(-5deg)
      }

      100% {
        transform: translateY(-8px) scale(1.06) rotate(5deg)
      }
    }

    /* card footer */
    .card-foot {
      position: relative;
      z-index: 3;
      padding: 16px 20px 20px;
      background: linear-gradient(to top, rgba(0, 0, 0, .55) 0%, transparent 100%);
    }

    .card-game-name {
      font-family: 'Lilita One', cursive;
      font-size: clamp(20px, 1.8vw, 26px);
      color: #fff;
      line-height: 1;
      margin-bottom: 4px;
      text-shadow: 0 2px 12px rgba(0, 0, 0, .5);
    }

    .card-game-desc {
      font-size: 11.5px;
      font-weight: 700;
      color: rgba(255, 255, 255, .55);
      line-height: 1.45;
      margin-bottom: 14px;
    }

    /* skill pills */
    .skill-pills {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
      margin-bottom: 14px
    }

    .spill {
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 1px;
      text-transform: uppercase;
      padding: 3px 10px;
      border-radius: 100px;
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .12);
      color: rgba(255, 255, 255, .6);
    }

    /* play button */
    .play-btn {
      width: 100%;
      font-family: 'Lilita One', cursive;
      font-size: 16px;
      letter-spacing: .5px;
      color: #fff;
      border: none;
      cursor: pointer;
      border-radius: 100px;
      padding: 12px;
      background: linear-gradient(135deg, var(--gc-dark, #6b21a8), var(--gc, #C084FC));
      box-shadow: 0 6px 20px rgba(0, 0, 0, .35);
      transform: translateY(8px);
      opacity: 0;
      transition: transform .3s cubic-bezier(.34, 1.56, .64, 1), opacity .25s ease, box-shadow .25s ease;
    }

    .play-btn:hover {
      box-shadow: 0 10px 30px rgba(0, 0, 0, .5) !important;
      filter: brightness(1.1)
    }

    /* mini stat bar */
    .mini-prog {
      height: 4px;
      border-radius: 4px;
      background: rgba(255, 255, 255, .1);
      margin-bottom: 12px;
      overflow: hidden;
    }

    .mini-prog-fill {
      height: 100%;
      border-radius: 4px;
      background: linear-gradient(90deg, var(--gc-dark, #6b21a8), var(--gc, #C084FC));
      transition: width 1.2s cubic-bezier(.4, 0, .2, 1);
      width: 0%;
    }

    /* ═══════════════════════════════════════════
   PORTAL
═══════════════════════════════════════════ */
    #portal {
      position: fixed;
      inset: 0;
      z-index: 999;
      pointer-events: none;
      clip-path: circle(0% at 50% 50%);
    }

    /* ═══════════════════════════════════════════
   EYE BLINK
═══════════════════════════════════════════ */
    @keyframes blink {

      0%,
      92%,
      100% {
        transform: scaleY(1)
      }

      95% {
        transform: scaleY(.05)
      }
    }

    .eb {
      transform-origin: center;
      animation: blink 4s ease-in-out infinite
    }

    .eb2 {
      animation-delay: -1.6s
    }

    @keyframes breathe {

      0%,
      100% {
        transform: scaleX(1)
      }

      50% {
        transform: scaleX(1.03)
      }
    }

    .breathe {
      transform-origin: 50% 80%;
      animation: breathe 3s ease-in-out infinite
    }

    @keyframes headShake {

      0%,
      100% {
        transform: rotate(0)
      }

      20% {
        transform: rotate(-3deg)
      }

      40% {
        transform: rotate(3deg)
      }

      60% {
        transform: rotate(-2deg)
      }

      80% {
        transform: rotate(2deg)
      }
    }

    @keyframes tremor {

      0%,
      100% {
        transform: translate(-3px, -2px) rotate(-1deg)
      }

      50% {
        transform: translate(3px, 2px) rotate(1deg)
      }
    }

    /* ====================== ORIGINAL + EDITED STYLES ====================== */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    html,
    body {
      width: 100%;
      height: 100%;
      overflow: hidden
    }

    body {
      font-family: 'Nunito', sans-serif;
      background: #09051E;
      color: #fff;
      cursor: default
    }

    /* BACKGROUND (more vibrant with buddy tint) */
    #bgLayer {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      transition: background 1s ease
    }

    /* GAME CARDS - enhanced shine + hover */
    .game-card {
      min-height: 320px;
      border-radius: 28px;
      overflow: hidden;
      cursor: pointer;
      border: 2px solid rgba(255, 255, 255, .08);
      transition: transform .38s cubic-bezier(.34, 1.56, .64, 1), box-shadow .38s ease
    }

    .game-card:hover {
      transform: translateY(-12px) scale(1.04) rotate(-0.5deg);
      box-shadow: 0 32px 70px rgba(0, 0, 0, .6), 0 0 0 2px var(--gc)
    }

    .game-card:hover .card-shine {
      opacity: 1;
      animation: shine 1.2s linear infinite
    }

    @keyframes shine {
      0% {
        transform: translateX(-120%)
      }

      100% {
        transform: translateX(200%)
      }
    }

    /* RESPONSIVE GRID + MOBILE */
    #cardsGrid {
      flex: 1;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
      overflow-y: auto;
      padding-bottom: 40px;
    }

    @media (max-width:1100px) {
      #cardsGrid {
        grid-template-columns: repeat(2, 1fr)
      }
    }

    @media (max-width:768px) {
      #cardsGrid {
        grid-template-columns: 1fr
      }

      #main {
        flex-direction: column
      }

      #buddyPanel {
        width: 100%;
        border-right: none;
        border-bottom: 1px solid rgba(255, 255, 255, .05)
      }

      .game-card {
        min-height: 280px
      }
    }

    /* BUDDY PANEL - better mobile */
    .buddy-name {
      font-size: clamp(20px, 4vw, 26px)
    }

    .change-btn {
      font-size: 14px
    }

    /* FOCUS ACCESSIBILITY */
    .game-card:focus-within,
    .c-card:focus {
      outline: none;
      box-shadow: 0 0 0 4px rgba(255, 255, 255, .4);
    }
  </style>
</head>

<body>
  <canvas id="particleCanvas"></canvas>
  <div id="bgLayer"></div>
  <div id="portal"></div>

  <!-- TOP BAR -->
  <div class="topbar">
    <span class="tb-logo">YOPY</span>
    <div class="tb-mid">
      <div class="tb-buddy-mini" id="tbBuddyMini">&#127768;</div>
      <span id="tbBuddyLabel">Choose your game</span>
    </div>
    <div class="tb-right">
      <div class="tb-score-pill">&#11088; <span id="totalScore">0</span> pts</div>
      <a href="../character-selection/choose-character.php" class="tb-back">&#8592; Change Buddy</a>
    </div>
  </div>

  <!-- MAIN -->
  <div id="main">

    <!-- ▌ BUDDY PANEL -->
    <div id="buddyPanel">
      <div id="buddyBg"></div>
      <div id="buddyOrb"></div>

      <p class="buddy-greeting">YOUR BUDDY TODAY</p>
      <p class="buddy-name" id="bName">Loading&hellip;</p>

      <div id="buddyFaceWrap"><!-- SVG injected --></div>

      <div class="speech-bubble">
        <p class="bubble-text" id="bubbleText">Pick a game and let&apos;s go! I&apos;m right here cheering for you &#127775;</p>
      </div>

      <div class="buddy-stats">
        <div class="stat-row">
          <span class="stat-lbl">&#127918; Played</span>
          <span class="stat-val" id="statPlayed">0</span>
        </div>
        <div class="stat-row">
          <span class="stat-lbl">&#11088; Best</span>
          <span class="stat-val" id="statBest">—</span>
        </div>
        <div class="stat-row">
          <span class="stat-lbl">&#128293; Streak</span>
          <span class="stat-val" id="statStreak">0</span>
        </div>
      </div>

      <a href="../character-selection/choose-character.php" class="change-btn">
        &#8635; Change Buddy
      </a>
    </div>

    <div class="vdiv"></div>

    <!-- ▌ GAMES AREA -->
    <div id="gamesArea">
      <div class="games-header">
        <div class="games-title">
          <span>Ready to play?</span>
          Choose a Game
        </div>
        <div class="total-stars">&#11088; <span id="starsCount">0</span>&nbsp;stars earned</div>
      </div>
<div id="cardsGrid">

  <!-- ══ MEMORY MATCH ══ -->
  <div class="game-card"
       style="--gc:#818CF8;--gc-dark:#3730A3;--card-bg:linear-gradient(145deg,#1e1b4b 0%,#312e81 60%,#1e1b4b 100%)"
       data-href="../games/memory_game.php"
       data-color-rgb="129,140,248">

    <div class="card-bg-solid"></div>

    <!-- animated hex pattern -->
    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="hexP" x="0" y="0" width="30" height="34" patternUnits="userSpaceOnUse">
        <polygon points="15,2 28,9 28,25 15,32 2,25 2,9" fill="none" stroke="#818CF8" stroke-width="1"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#hexP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Memory</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- Memory Game Icon — cards + brain (ORIGINAL) -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- back cards -->
        <rect x="10" y="40" width="60" height="80" rx="12" fill="#312e81" stroke="#818CF8" stroke-width="2.5" transform="rotate(-8,40,80)"/>
        <rect x="90" y="40" width="60" height="80" rx="12" fill="#312e81" stroke="#818CF8" stroke-width="2.5" transform="rotate(8,120,80)"/>
        <!-- front card face up -->
        <rect x="50" y="30" width="60" height="80" rx="12" fill="#4338CA" stroke="#818CF8" stroke-width="2.5"/>
        <!-- brain icon on front card -->
        <g transform="translate(80,70)">
          <path d="M0-18 Q14-18 18-8 Q24-2 20 8 Q24 16 16 22 Q8 28 0 24 Q-8 28-16 22 Q-24 16-20 8 Q-24-2-18-8 Q-14-18 0-18Z" fill="#818CF8"/>
          <path d="M0-18 L0 24" stroke="#3730A3" stroke-width="2" fill="none"/>
          <path d="M-20 8 Q-8 2 0 8 Q8 2 20 8" stroke="#3730A3" stroke-width="2" fill="none"/>
          <path d="M-18-8 Q-8-2 0-8 Q8-2 18-8" stroke="#3730A3" stroke-width="1.5" fill="none"/>
          <circle cx="0" cy="-18" r="3.5" fill="#C7D2FE"/>
        </g>
        <!-- sparkles -->
        <text x="12"  y="32" font-size="16" opacity=".7">&#10024;</text>
        <text x="128" y="36" font-size="14" opacity=".6">&#9889;</text>
        <text x="120" y="130" font-size="12" opacity=".5">&#11088;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
      <div class="skill-pills">
        <span class="spill">&#129504; Memory</span>
        <span class="spill">&#9889; Pattern</span>
        <span class="spill">&#128064; Focus</span>
      </div>
      <p class="card-game-name">Memory Match</p>
      <p class="card-game-desc">Flip cards and find matching pairs. Train your brain&nbsp;&#129504;</p>
      <button class="play-btn" onclick="launchGame('../games/memory_game.php','#4338CA')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  

  <!-- ══ SIMON SAYS ══ -->
  <div class="game-card"
       style="--gc:#4ADE80;--gc-dark:#166534;--card-bg:linear-gradient(145deg,#052e16 0%,#14532d 60%,#052e16 100%)"
       data-href="../games/simon_says.php"
       data-color-rgb="74,222,128">

    <div class="card-bg-solid"></div>

    <!-- animated circle pattern -->
    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="circP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <circle cx="20" cy="20" r="14" fill="none" stroke="#4ADE80" stroke-width="1"/>
        <circle cx="20" cy="20" r="7"  fill="none" stroke="#4ADE80" stroke-width=".6" opacity=".5"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#circP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Sequence</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- NEW CREATIVE SVG: Pulsing 4-quadrant pad with sequence arrows + sound waves -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- Outer glowing ring -->
        <circle cx="80" cy="80" r="65" fill="none" stroke="#166534" stroke-width="14" opacity="0.7"/>
        <!-- 4 vibrant quadrants -->
        <path d="M80 15 A65 65 0 0 1 145 80 Z" fill="#e74c3c"/>
        <path d="M80 80 L145 80 A65 65 0 0 1 80 145 Z" fill="#f1c40f"/>
        <path d="M80 80 L80 145 A65 65 0 0 1 15 80 Z" fill="#2ecc71"/>
        <path d="M80 80 L15 80 A65 65 0 0 1 80 15 Z" fill="#3498db"/>
        <!-- Center hub with pulsing dot -->
        <circle cx="80" cy="80" r="23" fill="#052e16"/>
        <circle cx="80" cy="80" r="13" fill="#166534"/>
        <!-- Sequence arrows circling -->
        <g transform="translate(80,80)">
          <path d="M-38 0 Q-22 -28 -5 -20" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
          <polygon points="-5,-20 -12,-13 -3,-12" fill="#fff"/>
        </g>
        <!-- Sound wave rings -->
        <circle cx="80" cy="80" r="38" fill="none" stroke="#fff" stroke-width="3" opacity="0.4"/>
        <circle cx="80" cy="80" r="48" fill="none" stroke="#fff" stroke-width="2.5" opacity="0.25"/>
        <!-- Sparkles / notes -->
        <text x="22" y="28" font-size="19" opacity="0.9">🎵</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="50"></div></div>
      <div class="skill-pills">
        <span class="spill">&#127922; Sequence</span>
        <span class="spill">&#9889; Reaction</span>
        <span class="spill">&#128064; Focus</span>
      </div>
      <p class="card-game-name">Simon Says</p>
      <p class="card-game-desc">Watch the colour pattern and repeat it back&nbsp;&#127752;</p>
      <button class="play-btn" onclick="launchGame('../games/simon_says.php','#166534')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ SUDOKU ══ -->
  <div class="game-card"
       style="--gc:#38BDF8;--gc-dark:#0c4a6e;--card-bg:linear-gradient(145deg,#040f1e 0%,#0c2a4a 60%,#040f1e 100%)"
       data-href="../games/sudoku_pro.php"
       data-color-rgb="56,189,248">

    <div class="card-bg-solid"></div>

    <!-- animated grid pattern -->
    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="gridP" x="0" y="0" width="33" height="33" patternUnits="userSpaceOnUse">
        <rect x="0" y="0" width="33" height="33" fill="none" stroke="#38BDF8" stroke-width=".7"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#gridP)"/>
      <!-- thicker 3×3 box lines -->
      <line x1="66"  y1="0"   x2="66"  y2="200" stroke="#38BDF8" stroke-width="2" opacity=".6"/>
      <line x1="133" y1="0"   x2="133" y2="200" stroke="#38BDF8" stroke-width="2" opacity=".6"/>
      <line x1="0"   y1="66"  x2="200" y2="66"  stroke="#38BDF8" stroke-width="2" opacity=".6"/>
      <line x1="0"   y1="133" x2="200" y2="133" stroke="#38BDF8" stroke-width="2" opacity=".6"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Logic</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- Sudoku Icon — mini 4×4 grid with numbers (ORIGINAL) -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- board background -->
        <rect x="18" y="18" width="124" height="124" rx="10" fill="#0c2a4a" stroke="#38BDF8" stroke-width="2.5"/>
        <!-- inner grid lines thin -->
        <line x1="59"  y1="18"  x2="59"  y2="142" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
        <line x1="101" y1="18"  x2="101" y2="142" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
        <line x1="18"  y1="59"  x2="142" y2="59"  stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
        <line x1="18"  y1="101" x2="142" y2="101" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
        <!-- sample numbers -->
        <text x="31"  y="50"  font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">5</text>
        <text x="72"  y="50"  font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">3</text>
        <text x="113" y="50"  font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">8</text>
        <text x="31"  y="91"  font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">1</text>
        <text x="72"  y="91"  font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">7</text>
        <text x="113" y="91"  font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">2</text>
        <text x="31"  y="133" font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">4</text>
        <text x="72"  y="133" font-family="Arial" font-weight="800" font-size="18" fill="#fff" opacity=".4">9</text>
        <text x="113" y="133" font-family="Arial" font-weight="800" font-size="18" fill="#38BDF8">6</text>
        <!-- sparkles -->
        <text x="10"  y="18" font-size="13" opacity=".7">&#10024;</text>
        <text x="130" y="155" font-size="12" opacity=".6">&#9889;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="40"></div></div>
      <div class="skill-pills">
        <span class="spill">&#129504; Logic</span>
        <span class="spill">&#9889; Deduction</span>
        <span class="spill">&#128064; Focus</span>
      </div>
      <p class="card-game-name">Sudoku</p>
      <p class="card-game-desc">Fill the grid — every row, column and box 1–9&nbsp;&#129513;</p>
      <button class="play-btn" onclick="launchGame('../games/sudoku_pro.php','#0c4a6e')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ TIC-TAC-TOE ══ -->
  <div class="game-card"
       style="--gc:#F472B6;--gc-dark:#831843;--card-bg:linear-gradient(145deg,#1a0514 0%,#3b0a28 60%,#1a0514 100%)"
       data-href="../games/tic_tac_toe.php"
       data-color-rgb="244,114,182">

    <div class="card-bg-solid"></div>

    <!-- 3x3 grid pattern -->
    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <line x1="67"  y1="10"  x2="67"  y2="190" stroke="#F472B6" stroke-width="1.2" opacity=".4"/>
      <line x1="133" y1="10"  x2="133" y2="190" stroke="#F472B6" stroke-width="1.2" opacity=".4"/>
      <line x1="10"  y1="67"  x2="190" y2="67"  stroke="#F472B6" stroke-width="1.2" opacity=".4"/>
      <line x1="10"  y1="133" x2="190" y2="133" stroke="#F472B6" stroke-width="1.2" opacity=".4"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Strategy</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Tic-Tac-Toe SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <line x1="53"  y1="20"  x2="53"  y2="140" stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
        <line x1="107" y1="20"  x2="107" y2="140" stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
        <line x1="20"  y1="53"  x2="140" y2="53"  stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
        <line x1="20"  y1="107" x2="140" y2="107" stroke="#F472B6" stroke-width="5" stroke-linecap="round"/>
        <line x1="28" y1="28" x2="46" y2="46" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
        <line x1="46" y1="28" x2="28" y2="46" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
        <circle cx="80" cy="37" r="12" fill="none" stroke="#F472B6" stroke-width="5"/>
        <line x1="64" y1="64" x2="96" y2="96" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
        <line x1="96" y1="64" x2="64" y2="96" stroke="#9D3FFF" stroke-width="5" stroke-linecap="round"/>
        <circle cx="124" cy="80" r="12" fill="none" stroke="#F472B6" stroke-width="5"/>
        <circle cx="37" cy="124" r="12" fill="none" stroke="#F472B6" stroke-width="5"/>
        <text x="118" y="28" font-size="14" opacity=".7">&#10024;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="55"></div></div>
      <div class="skill-pills">
        <span class="spill">&#9889; Strategy</span>
        <span class="spill">&#129504; Planning</span>
        <span class="spill">&#128064; Focus</span>
      </div>
      <p class="card-game-name">Tic-Tac-Toe</p>
      <p class="card-game-desc">Beat the bot — 3 in a row wins!&nbsp;&#10060;&#11093;</p>
      <button class="play-btn" onclick="launchGame('../games/tic_tac_toe.php','#831843')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ WHACK-A-MOLE ══ -->
  <div class="game-card"
       style="--gc:#4ade80;--gc-dark:#14532d;--card-bg:linear-gradient(145deg,#052e16 0%,#166534 60%,#052e16 100%)"
       data-href="../games/whack_a_mole.php"
       data-color-rgb="74,222,128">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="dotP" x="0" y="0" width="24" height="24" patternUnits="userSpaceOnUse">
        <circle cx="12" cy="12" r="3" fill="#4ade80" opacity=".3"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#dotP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Reaction</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Whack-a-Mole SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- grass ground -->
        <rect x="10" y="105" width="140" height="45" rx="8" fill="#15803d"/>
        <!-- 3 holes -->
        <ellipse cx="40"  cy="108" rx="20" ry="8" fill="#1c0a00"/>
        <ellipse cx="80"  cy="108" rx="20" ry="8" fill="#1c0a00"/>
        <ellipse cx="120" cy="108" rx="20" ry="8" fill="#1c0a00"/>
        <!-- mole popping from middle hole -->
        <ellipse cx="80" cy="100" rx="16" ry="18" fill="#a16207"/>
        <ellipse cx="80" cy="93"  rx="12" ry="13" fill="#c2843a"/>
        <!-- eyes -->
        <circle cx="75" cy="90" r="3" fill="white"/>
        <circle cx="85" cy="90" r="3" fill="white"/>
        <circle cx="76" cy="90" r="1.5" fill="#1c0a00"/>
        <circle cx="86" cy="90" r="1.5" fill="#1c0a00"/>
        <!-- nose -->
        <ellipse cx="80" cy="95" rx="4" ry="2.5" fill="#7c2d12"/>
        <!-- hammer -->
        <rect x="108" y="55" width="8" height="30" rx="3" fill="#92400e" transform="rotate(30 112 70)"/>
        <rect x="100" y="48" width="22" height="16" rx="5" fill="#4ade80" transform="rotate(30 111 56)"/>
        <!-- stars -->
        <text x="12"  y="30" font-size="16" opacity=".8">&#10024;</text>
        <text x="128" y="52" font-size="14" opacity=".7">&#11088;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="70"></div></div>
      <div class="skill-pills">
        <span class="spill">&#9889; Reaction</span>
        <span class="spill">&#128064; Focus</span>
        <span class="spill">&#127919; Precision</span>
      </div>
      <p class="card-game-name">Whack-a-Mole</p>
      <p class="card-game-desc">Whack the moles, dodge the bombs!&nbsp;&#128062;</p>
      <button class="play-btn" onclick="launchGame('../games/whack_a_mole.php','#166534')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ SNAKE RETRO ══ -->
  <div class="game-card"
       style="--gc:#c1121f;--gc-dark:#780000;--card-bg:linear-gradient(145deg,#000814 0%,#001d3d 60%,#000814 100%)"
       data-href="../games/snake_retro.php"
       data-color-rgb="193,18,31">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="snakeGrid" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
        <rect x="0" y="0" width="20" height="20" fill="none" stroke="#001d3d" stroke-width="1"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#snakeGrid)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Retro</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Snake Retro SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- grid bg -->
        <rect x="15" y="15" width="130" height="130" rx="8" fill="#000814" stroke="#001d3d" stroke-width="1.5"/>
        <!-- snake body segments -->
        <rect x="30"  y="75" width="18" height="18" rx="5" fill="#c1121f" opacity=".7"/>
        <rect x="52"  y="75" width="18" height="18" rx="5" fill="#c1121f" opacity=".8"/>
        <rect x="74"  y="75" width="18" height="18" rx="5" fill="#c1121f" opacity=".9"/>
        <rect x="74"  y="53" width="18" height="18" rx="5" fill="#c1121f" opacity=".9"/>
        <rect x="74"  y="31" width="18" height="18" rx="5" fill="#780000"/>
        <!-- head gradient -->
        <defs>
          <linearGradient id="headG" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#780000"/>
            <stop offset="100%" stop-color="#c1121f"/>
          </linearGradient>
        </defs>
        <rect x="74" y="31" width="18" height="18" rx="5" fill="url(#headG)"/>
        <!-- eyes -->
        <circle cx="79" cy="36" r="2" fill="#ffc300"/>
        <circle cx="87" cy="36" r="2" fill="#ffc300"/>
        <!-- food -->
        <rect x="108" y="53" width="18" height="18" rx="5" fill="#ee9b00" stroke="#e76f51" stroke-width="1.5"/>
        <!-- sparkle -->
        <text x="120" y="30" font-size="14" opacity=".8">&#10024;</text>
        <text x="22"  y="140" font-size="13" opacity=".6">&#11088;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="60"></div></div>
      <div class="skill-pills">
        <span class="spill">&#9889; Reaction</span>
        <span class="spill">&#129504; Planning</span>
        <span class="spill">&#127919; Precision</span>
      </div>
      <p class="card-game-name">Snake Retro</p>
      <p class="card-game-desc">Eat, grow, survive — classic arcade fun!&nbsp;&#128013;</p>
      <button class="play-btn" onclick="launchGame('../games/snake_retro.php','#780000')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ MATH SPRINT ══ -->
  <div class="game-card"
       style="--gc:#4AACFF;--gc-dark:#1e40af;--card-bg:linear-gradient(145deg,#030e1f 0%,#0c2461 60%,#030e1f 100%)"
       data-href="../games/math_sprint.php"
       data-color-rgb="74,172,255">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="mathP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <text x="8"  y="22" font-family="monospace" font-size="16" fill="#4AACFF" opacity=".18">+</text>
        <text x="24" y="38" font-family="monospace" font-size="14" fill="#4AACFF" opacity=".13">×</text>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#mathP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Math</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Math Sprint SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- equations scrolling -->
        <rect x="18" y="18" width="124" height="124" rx="10" fill="#030e1f" stroke="#4AACFF" stroke-width="2"/>
        <!-- highlight band -->
        <rect x="18" y="68" width="124" height="24" fill="#4AACFF" opacity=".2" rx="2"/>
        <!-- equations text -->
        <text x="30" y="44" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".4">3 × 7 = 21</text>
        <text x="30" y="62" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".6">5 × 6 = 30</text>
        <text x="30" y="84" font-family="monospace" font-size="13" fill="#4AACFF" font-weight="bold">4 × 8 = 32</text>
        <text x="30" y="104" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".5">9 × 3 = 28</text>
        <text x="30" y="122" font-family="monospace" font-size="12" fill="#4AACFF" opacity=".3">2 × 7 = 14</text>
        <!-- wrong/right buttons hint -->
        <rect x="18" y="132" width="58" height="10" rx="3" fill="#d61717" opacity=".7"/>
        <rect x="84" y="132" width="58" height="10" rx="3" fill="#0f9e02" opacity=".7"/>
        <!-- sparkle -->
        <text x="128" y="28" font-size="14" opacity=".8">&#9889;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
      <div class="skill-pills">
        <span class="spill">&#129504; Math</span>
        <span class="spill">&#9889; Speed</span>
        <span class="spill">&#128064; Focus</span>
      </div>
      <p class="card-game-name">Math Sprint</p>
      <p class="card-game-desc">True or False? Race the clock on multiplication!&nbsp;&#128161;</p>
      <button class="play-btn" onclick="launchGame('../games/math_sprint.php','#1e40af')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ WORD SCRAMBLE ══ -->
  <div class="game-card"
       style="--gc:#f59e0b;--gc-dark:#78350f;--card-bg:linear-gradient(145deg,#1c0f03 0%,#451a03 60%,#1c0f03 100%)"
       data-href="../games/word_scramble.php"
       data-color-rgb="245,158,11">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="alphaP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <text x="8" y="24" font-family="monospace" font-size="18" fill="#f59e0b" opacity=".15">A</text>
        <text x="24" y="40" font-family="monospace" font-size="16" fill="#f59e0b" opacity=".10">Z</text>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#alphaP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Language</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Word Scramble SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- scramble tiles -->
        <rect x="12" y="40" width="38" height="44" rx="10" fill="#f59e0b" opacity=".9"/>
        <text x="31" y="70" font-family="monospace" font-size="28" font-weight="bold" fill="white" text-anchor="middle">S</text>
        <rect x="58" y="40" width="38" height="44" rx="10" fill="#f59e0b" opacity=".7"/>
        <text x="77" y="70" font-family="monospace" font-size="28" font-weight="bold" fill="white" text-anchor="middle">R</text>
        <rect x="104" y="40" width="38" height="44" rx="10" fill="#f59e0b" opacity=".85"/>
        <text x="123" y="70" font-family="monospace" font-size="28" font-weight="bold" fill="white" text-anchor="middle">A</text>
        <!-- answer boxes -->
        <rect x="12" y="96" width="38" height="44" rx="10" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-dasharray="6 4"/>
        <text x="31" y="126" font-family="monospace" font-size="28" font-weight="bold" fill="#f59e0b" text-anchor="middle" opacity=".8">A</text>
        <rect x="58" y="96" width="38" height="44" rx="10" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-dasharray="6 4"/>
        <text x="77" y="126" font-family="monospace" font-size="28" font-weight="bold" fill="#f59e0b" text-anchor="middle" opacity=".6">R</text>
        <rect x="104" y="96" width="38" height="44" rx="10" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-dasharray="6 4"/>
        <text x="123" y="126" font-family="monospace" font-size="28" font-weight="bold" fill="#f59e0b" text-anchor="middle" opacity=".7">S</text>
        <text x="145" y="30" font-size="14" opacity=".8">&#10024;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="60"></div></div>
      <div class="skill-pills">
        <span class="spill">&#128218; Language</span>
        <span class="spill">&#129504; Memory</span>
        <span class="spill">&#9889; Speed</span>
      </div>
      <p class="card-game-name">Word Scramble</p>
      <p class="card-game-desc">Unscramble the letters before time runs out!&nbsp;&#128224;</p>
      <button class="play-btn" onclick="launchGame('../games/word_scramble.php','#78350f')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ SPELLING BEE ══ -->
  <div class="game-card"
       style="--gc:#f59e0b;--gc-dark:#78350f;--card-bg:linear-gradient(145deg,#1c1003 0%,#451a03 60%,#1c1003 100%)"
       data-href="../games/spelling_bee.php"
       data-color-rgb="245,158,11">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="beeP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <text x="6" y="24" font-size="20" opacity=".12">🐝</text>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#beeP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Language</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Spelling Bee SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- honeycomb bg -->
        <rect x="15" y="15" width="130" height="130" rx="10" fill="#1c1003"/>
        <!-- bee body -->
        <ellipse cx="80" cy="72" rx="28" ry="20" fill="#f59e0b"/>
        <rect x="60" y="65" width="12" height="14" rx="3" fill="#1c1003" opacity=".7"/>
        <rect x="76" y="65" width="12" height="14" rx="3" fill="#1c1003" opacity=".7"/>
        <!-- head -->
        <circle cx="80" cy="52" r="14" fill="#f59e0b"/>
        <circle cx="75" cy="49" r="3" fill="#1c1003"/>
        <circle cx="85" cy="49" r="3" fill="#1c1003"/>
        <!-- antennae -->
        <line x1="75" y1="39" x2="68" y2="30" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
        <circle cx="67" cy="29" r="3" fill="#f59e0b"/>
        <line x1="85" y1="39" x2="92" y2="30" stroke="#f59e0b" stroke-width="2" stroke-linecap="round"/>
        <circle cx="93" cy="29" r="3" fill="#f59e0b"/>
        <!-- wings -->
        <ellipse cx="58" cy="58" rx="16" ry="9" fill="white" opacity=".5" transform="rotate(-20 58 58)"/>
        <ellipse cx="102" cy="58" rx="16" ry="9" fill="white" opacity=".5" transform="rotate(20 102 58)"/>
        <!-- input line hint -->
        <rect x="30" y="108" width="100" height="18" rx="6" fill="none" stroke="#f59e0b" stroke-width="2"/>
        <text x="43" y="122" font-family="monospace" font-size="12" fill="#f59e0b" opacity=".7">b-e-e-h-i-v-e</text>
        <text x="130" y="30" font-size="13" opacity=".8">&#10024;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="55"></div></div>
      <div class="skill-pills">
        <span class="spill">&#128218; Spelling</span>
        <span class="spill">&#128250; Listening</span>
        <span class="spill">&#129504; Memory</span>
      </div>
      <p class="card-game-name">Spelling Bee</p>
      <p class="card-game-desc">Hear the word, spell it right!&nbsp;&#128226;</p>
      <button class="play-btn" onclick="launchGame('../games/spelling_bee.php','#78350f')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ TETRIS ══ -->
  <div class="game-card"
       style="--gc:#a855f7;--gc-dark:#3b0764;--card-bg:linear-gradient(145deg,#0d0d1a 0%,#1e0a3c 60%,#0d0d1a 100%)"
       data-href="../games/tetris_block.php"
       data-color-rgb="168,85,247">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="tetP" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
        <rect x="1" y="1" width="18" height="18" rx="2" fill="none" stroke="#a855f7" stroke-width=".5" opacity=".15"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#tetP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Classic</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Tetris SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- board outline -->
        <rect x="35" y="12" width="90" height="136" rx="4" fill="#0d0d1a" stroke="#a855f7" stroke-width="2"/>
        <!-- I piece - cyan -->
        <rect x="40" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
        <rect x="58" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
        <rect x="76" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
        <rect x="94" y="18" width="16" height="16" rx="2" fill="#22d3ee"/>
        <!-- T piece - purple -->
        <rect x="58" y="36" width="16" height="16" rx="2" fill="#a855f7"/>
        <rect x="40" y="54" width="16" height="16" rx="2" fill="#a855f7"/>
        <rect x="58" y="54" width="16" height="16" rx="2" fill="#a855f7"/>
        <rect x="76" y="54" width="16" height="16" rx="2" fill="#a855f7"/>
        <!-- L piece - orange -->
        <rect x="94" y="36" width="16" height="16" rx="2" fill="#fb923c"/>
        <rect x="94" y="54" width="16" height="16" rx="2" fill="#fb923c"/>
        <rect x="94" y="72" width="16" height="16" rx="2" fill="#fb923c"/>
        <rect x="76" y="72" width="16" height="16" rx="2" fill="#fb923c"/>
        <!-- bottom filled rows -->
        <rect x="40" y="108" width="80" height="16" rx="2" fill="#facc15" opacity=".5"/>
        <rect x="40" y="126" width="80" height="16" rx="2" fill="#4ade80" opacity=".6"/>
        <!-- line clear flash -->
        <rect x="35" y="106" width="90" height="20" rx="3" fill="white" opacity=".08"/>
        <text x="128" y="28" font-size="14" opacity=".8">&#10024;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="70"></div></div>
      <div class="skill-pills">
        <span class="spill">&#129504; Strategy</span>
        <span class="spill">&#9889; Reaction</span>
        <span class="spill">&#128064; Focus</span>
      </div>
      <p class="card-game-name">Tetris</p>
      <p class="card-game-desc">Stack blocks, clear lines, level up!&nbsp;&#129148;</p>
      <button class="play-btn" onclick="launchGame('../games/tetris_block.php','#3b0764')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ MAZE RUNNER ══ -->
  <div class="game-card"
       style="--gc:#4ECDC4;--gc-dark:#0e4d49;--card-bg:linear-gradient(145deg,#021a18 0%,#0a3330 60%,#021a18 100%)"
       data-href="../games/maze_runner.php"
       data-color-rgb="78,205,196">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="mazeP" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
        <line x1="0" y1="10" x2="20" y2="10" stroke="#4ECDC4" stroke-width=".5" opacity=".2"/>
        <line x1="10" y1="0" x2="10" y2="20" stroke="#4ECDC4" stroke-width=".5" opacity=".2"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#mazeP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Strategy</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Maze Runner SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- maze walls -->
        <rect x="15" y="15" width="130" height="130" rx="6" fill="#021a18" stroke="#4ECDC4" stroke-width="2"/>
        <!-- inner maze lines (simplified) -->
        <line x1="45" y1="15"  x2="45" y2="75"  stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
        <line x1="75" y1="55"  x2="75" y2="145" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
        <line x1="105" y1="15" x2="105" y2="85" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
        <line x1="15"  y1="55" x2="75"  y2="55" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
        <line x1="45"  y1="85" x2="105" y2="85" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
        <line x1="75"  y1="115" x2="145" y2="115" stroke="#4ECDC4" stroke-width="3" stroke-linecap="round"/>
        <!-- start key -->
        <text x="22" y="40" font-size="20">🔑</text>
        <!-- end house -->
        <text x="118" y="140" font-size="20">🏠</text>
        <!-- path dots -->
        <circle cx="30" cy="68" r="3" fill="#4ECDC4" opacity=".7"/>
        <circle cx="30" cy="100" r="3" fill="#4ECDC4" opacity=".7"/>
        <circle cx="58" cy="100" r="3" fill="#4ECDC4" opacity=".7"/>
        <circle cx="88" cy="100" r="3" fill="#4ECDC4" opacity=".7"/>
        <circle cx="88" cy="128" r="3" fill="#4ECDC4" opacity=".7"/>
        <circle cx="118" cy="128" r="3" fill="#4ECDC4" opacity=".7"/>
        <text x="128" y="28" font-size="13" opacity=".8">&#10024;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
      <div class="skill-pills">
        <span class="spill">&#129504; Strategy</span>
        <span class="spill">&#9889; Speed</span>
        <span class="spill">&#128064; Focus</span>
      </div>
      <p class="card-game-name">Maze Runner</p>
      <p class="card-game-desc">Navigate the maze from 🔑 to 🏠 — fastest wins!&nbsp;&#128518;</p>
      <button class="play-btn" onclick="launchGame('../games/maze_runner.php','#0e4d49')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ TILE PUZZLE ══ -->
  <div class="game-card"
       style="--gc:#9D3FFF;--gc-dark:#3b0764;--card-bg:linear-gradient(145deg,#0d0320 0%,#1e0a3c 60%,#0d0320 100%)"
       data-href="../games/tile_puzzle.php"
       data-color-rgb="157,63,255">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="tileP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <rect x="2" y="2" width="36" height="36" rx="6" fill="none" stroke="#9D3FFF" stroke-width=".6" opacity=".18"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#tileP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Cognitive</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Tile Puzzle SVG -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- 3x3 grid of tiles with one missing -->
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
        <!-- empty slot with arrow hint -->
        <rect x="107" y="107" width="38" height="38" rx="8" fill="rgba(157,63,255,.1)" stroke="#9D3FFF" stroke-width="2" stroke-dasharray="5 3"/>
        <text x="126" y="132" font-family="Arial" font-size="20" fill="#9D3FFF" text-anchor="middle" opacity=".6">→</text>
        <text x="148" y="28" font-size="13" opacity=".8">&#10024;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="60"></div></div>
      <div class="skill-pills">
        <span class="spill">&#129504; Cognitive</span>
        <span class="spill">&#9889; Strategy</span>
        <span class="spill">&#127919; Planning</span>
      </div>
      <p class="card-game-name">Tile Puzzle</p>
      <p class="card-game-desc">Slide tiles to solve — A* hints when stuck!&nbsp;&#129513;</p>
      <button class="play-btn" onclick="launchGame('../games/tile_puzzle.php','#3b0764')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ HANGMAN QUEST ══ -->
  <div class="game-card" 
       style="--gc:#FF8FBC;--gc-dark:#831843;--card-bg:linear-gradient(145deg,#1f0813 0%,#4a0e2d 60%,#1f0813 100%)"
       data-href="../games/hangman_quest.php"
       data-color-rgb="255,143,188">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="hangP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <text x="5" y="20" font-family="monospace" font-weight="bold" font-size="14" fill="#FF8FBC" opacity=".15">A</text>
        <text x="25" y="35" font-family="monospace" font-weight="bold" font-size="12" fill="#FF8FBC" opacity=".10">?</text>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#hangP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Word</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- ORIGINAL Hangman Quest SVG -->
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
        
        <text x="18" y="45" font-size="16" opacity=".7">&#10024;</text>
        <text x="135" y="130" font-size="14" opacity=".6">&#9889;</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="45"></div></div>
      <div class="skill-pills">
        <span class="spill">&#128218; Vocabulary</span>
        <span class="spill">&#129504; Spelling</span>
        <span class="spill">&#9889; Logic</span>
      </div>
      <p class="card-game-name">Hangman Quest</p>
      <p class="card-game-desc">Guess the word letter by letter — use hints when stuck!&nbsp;&#128140;</p>
      <button class="play-btn" onclick="launchGame('../games/hangman_quest.php','#831843')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

  <!-- ══ SYNONYM CHALLENGE ══ -->
  <div class="game-card" 
       style="--gc:#4AACFF;--gc-dark:#1e3a8a;--card-bg:linear-gradient(145deg,#08131f 0%,#0e2d4a 60%,#08131f 100%)"
       data-href="../games/synonym_challenge.php"
       data-color-rgb="74,172,255">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="synP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <circle cx="20" cy="20" r="1.5" fill="#4AACFF" opacity=".2"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#synP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>English</div>
    <div class="card-stars">&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- NEW CREATIVE SVG: Speech bubbles with synonym link + glowing match check -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- Left bubble -->
        <path d="M22 48 Q22 35 38 35 L88 35 Q98 35 98 48 L98 70 Q98 80 83 80 L35 80 Q22 80 22 70Z" fill="#4AACFF"/>
        <text x="60" y="55" font-size="16" fill="#fff" text-anchor="middle" font-weight="700">HAPPY</text>
        <!-- Right bubble -->
        <path d="M62 85 Q62 98 78 98 L128 98 Q138 98 138 85 L138 63 Q138 53 123 53 L70 53 Q62 53 62 63Z" fill="#9D3FFF"/>
        <text x="100" y="73" font-size="16" fill="#fff" text-anchor="middle" font-weight="700">JOYFUL</text>
        <!-- Synonym connection -->
        <line x1="93" y1="61" x2="107" y2="61" stroke="#fff" stroke-width="5"/>
        <path d="M105 57 L112 61 L105 65" fill="#fff"/>
        <!-- Match check -->
        <path d="M122 115 L132 125 L150 105" fill="none" stroke="#4ade80" stroke-width="7" stroke-linecap="round"/>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
      <div class="skill-pills">
        <span class="spill">✍️ Writing</span>
        <span class="spill">📖 Words</span>
      </div>
      <p class="card-game-name">Synonym Challenge</p>
      <p class="card-game-desc">Match the meanings to win! High-speed vocabulary training.</p>
      <button class="play-btn" onclick="launchGame('../games/synonym_challenge.php','#1e3a8a')">▶ Play Now</button>
    </div>
  </div>

  <!-- ══ TOWER BLOCKS ══ -->
  <div class="game-card" 
       style="--gc:#4AACFF;--gc-dark:#1e3a8a;--card-bg:linear-gradient(145deg,#08131f 0%,#0e2d4a 60%,#08131f 100%)"
       data-href="../games/tower_blocks.php"
       data-color-rgb="74,172,255">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="synP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <circle cx="20" cy="20" r="1.5" fill="#4AACFF" opacity=".2"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#synP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>English</div>
    <div class="card-stars">&#11088;&#11088;</div>

    <div class="card-icon-area">
      <!-- NEW CREATIVE SVG: Perfectly balanced tower + falling block with motion -->
      <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
        <!-- Base -->
        <rect x="42" y="118" width="76" height="17" rx="4" fill="#4AACFF"/>
        <!-- Stacked blocks -->
        <rect x="47" y="101" width="66" height="17" rx="4" fill="#1e3a8a"/>
        <rect x="45" y="84" width="70" height="17" rx="4" fill="#4AACFF"/>
        <rect x="50" y="67" width="60" height="17" rx="4" fill="#1e3a8a"/>
        <rect x="44" y="50" width="72" height="17" rx="4" fill="#4AACFF"/>
        <!-- Placing block -->
        <rect x="53" y="32" width="54" height="17" rx="4" fill="#FBBF24"/>
        <!-- Motion lines -->
        <line x1="50" y1="39" x2="38" y2="39" stroke="#fff" stroke-width="4" opacity="0.8"/>
        <line x1="110" y1="39" x2="122" y2="39" stroke="#fff" stroke-width="4" opacity="0.8"/>
        <!-- Height arrow -->
        <text x="125" y="68" font-size="24" opacity="0.95">🏗️</text>
      </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
      <div class="skill-pills">
        <span class="spill">✍️ Writing</span>
        <span class="spill">📖 Words</span>
      </div>
      <p class="card-game-name">Tower Blocks</p>
      <p class="card-game-desc">Stack blocks as high as you can! Click or tap at the right moment.</p>
      <button class="play-btn" onclick="launchGame('../games/tower_blocks.php','#1e3a8a')">▶ Play Now</button>
    </div>
  </div>

  <!-- ══ IMAGE PUZZLE ══ -->
  <div class="game-card"
       style="--gc:#d946ef;--gc-dark:#701a75;--card-bg:linear-gradient(145deg,#2e1065 0%,#4a044e 60%,#2e1065 100%)"
       data-href="../games/image_puzzle.php"
       data-color-rgb="217,70,239">

    <div class="card-bg-solid"></div>

    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="puzzleP" x="0" y="0" width="30" height="30" patternUnits="userSpaceOnUse">
        <rect x="0" y="0" width="15" height="15" fill="#d946ef" opacity=".05"/>
        <rect x="15" y="15" width="15" height="15" fill="#d946ef" opacity=".05"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#puzzleP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>Puzzle</div>
    <div class="card-stars">&#11088;&#11088;&#11088;</div>

    <div class="card-icon-area">
       <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
          <rect x="25" y="25" width="110" height="110" rx="8" fill="#1e1b4b" stroke="#d946ef" stroke-width="7"/>
          
          <path d="M 28 28 L 80 28 L 80 40 A 10 10 0 0 0 100 40 L 100 28 L 132 28 L 132 80 L 120 80 A 10 10 0 0 0 120 100 L 132 100 L 132 132 L 80 132 L 80 120 A 10 10 0 0 1 60 120 L 60 132 L 28 132 Z" fill="#701a75" opacity="0.7"/>
          
          <circle cx="60" cy="55" r="16" fill="#facc15"/>
          <path d="M 28 132 L 65 80 L 95 115 L 125 90 L 132 100 L 132 132 Z" fill="#38bdf8"/>
          
          <g transform="translate(85, 85)">
            <path d="M 0 0 L 40 0 L 40 12 A 10 10 0 0 1 60 12 L 60 0 L 90 0 L 90 40 L 78 40 A 10 10 0 0 1 78 60 L 90 60 L 90 90 L 40 90 L 40 78 A 10 10 0 0 0 20 78 L 20 90 L 0 90 Z" fill="#d946ef" transform="scale(0.45)"/>
            <path d="M -18 -18 L -6 -6 M -10 -25 L 0 -15" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity="0.9"/>
          </g>
       </svg>
    </div>

    <div class="card-foot">
      <div class="mini-prog"><div class="mini-prog-fill" data-fill="45"></div></div>
      <div class="skill-pills">
        <span class="spill">&#129513; Puzzle</span>
        <span class="spill">&#128064; Vision</span>
        <span class="spill">&#129504; Logic</span>
      </div>
      <p class="card-game-name">Image Puzzle</p>
      <p class="card-game-desc">Rebuild the scattered image pieces!&nbsp;&#128444;</p>
      <button class="play-btn" onclick="launchGame('../games/image_puzzle.php','#701a75')">
        &#9654;&nbsp; Play Now
      </button>
    </div>
  </div>

</div><!-- /cardsGrid -->
    </div><!-- /gamesArea -->

  </div><!-- /main -->

  <!-- ══════════════════════════════════════
   BUDDY FACE SVGs (inline data)
══════════════════════════════════════ -->
  <script>
    /* ── Character face SVGs (same as character-selection) ── */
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
<circle cx="44" cy="76" r="16" fill="none" stroke="#1E3A8A" stroke-width="4"/>
<circle cx="76" cy="76" r="16" fill="none" stroke="#1E3A8A" stroke-width="4"/>
<line x1="28" y1="71" x2="24" y2="68" stroke="#1E3A8A" stroke-width="3"/>
<line x1="92" y1="71" x2="96" y2="68" stroke="#1E3A8A" stroke-width="3"/>
<ellipse cx="44" cy="76" rx="10" ry="12" fill="white" class="eb"/>
<circle cx="44" cy="78" r="7" fill="#2563EB" class="eb"/>
<circle cx="44" cy="78" r="4" fill="#1E3A8A" class="eb"/>
<circle cx="46" cy="75" r="2" fill="white" class="eb"/>
<ellipse cx="76" cy="76" rx="10" ry="12" fill="white" class="eb eb2"/>
<circle cx="76" cy="78" r="7" fill="#2563EB" class="eb eb2"/>
<circle cx="76" cy="78" r="4" fill="#1E3A8A" class="eb eb2"/>
<circle cx="78" cy="75" r="2" fill="white" class="eb eb2"/>
<path d="M34 60 Q44 66 54 60" stroke="#1E3A8A" stroke-width="3" fill="none" stroke-linecap="round"/>
<path d="M66 60 Q76 66 86 60" stroke="#1E3A8A" stroke-width="3" fill="none" stroke-linecap="round"/>
<path d="M42 102 Q60 94 78 102" stroke="#1D4ED8" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<ellipse cx="40" cy="116" rx="3.5" ry="6" fill="#BFDBFE" opacity=".9"/>
<circle cx="40" cy="111" r="3.5" fill="#BFDBFE" opacity=".9"/>
</g></svg>`,
      anger: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg">
<g style="animation:headShake 1.8s ease-in-out infinite">
<path d="M52 30 Q46 14 56 8 Q58 20 60 16 Q62 8 66 12 Q64 22 68 18 Q72 8 78 14 Q74 26 68 28Z" fill="#FB923C"/>
<path d="M54 30 Q50 18 58 12 Q60 22 62 18 Q64 10 68 14 Q66 24 70 20 Q73 12 77 18 Q74 26 68 28Z" fill="#FCD34D"/>
<rect x="18" y="34" width="84" height="78" rx="14" fill="#DC2626"/>
<rect x="18" y="68" width="84" height="3" fill="rgba(0,0,0,.1)"/>
<rect x="18" y="78" width="84" height="3" fill="rgba(0,0,0,.1)"/>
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
<line x1="36" y1="60" x2="28" y2="50" stroke="#14532D" stroke-width="3" stroke-linecap="round"/>
<line x1="44" y1="56" x2="38" y2="45" stroke="#14532D" stroke-width="3" stroke-linecap="round"/>
<line x1="52" y1="54" x2="50" y2="43" stroke="#14532D" stroke-width="3" stroke-linecap="round"/>
<line x1="84" y1="60" x2="92" y2="50" stroke="#14532D" stroke-width="3" stroke-linecap="round"/>
<line x1="76" y1="56" x2="82" y2="45" stroke="#14532D" stroke-width="3" stroke-linecap="round"/>
<line x1="68" y1="54" x2="70" y2="43" stroke="#14532D" stroke-width="3" stroke-linecap="round"/>
<ellipse cx="44" cy="70" rx="14" ry="12" fill="white" class="eb"/>
<circle cx="44" cy="70" r="8" fill="#15803D" class="eb"/>
<circle cx="44" cy="70" r="4.5" fill="#052e16" class="eb"/>
<circle cx="46" cy="67" r="2.5" fill="white" class="eb"/>
<ellipse cx="76" cy="70" rx="14" ry="12" fill="white" class="eb eb2"/>
<circle cx="76" cy="70" r="8" fill="#15803D" class="eb eb2"/>
<circle cx="76" cy="70" r="4.5" fill="#052e16" class="eb eb2"/>
<circle cx="78" cy="67" r="2.5" fill="white" class="eb eb2"/>
<path d="M32 56 Q44 50 56 56" stroke="#14532D" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<path d="M64 56 Q76 50 88 56" stroke="#14532D" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<path d="M40 96 Q52 90 60 92 Q68 90 80 96" stroke="#14532D" stroke-width="3.5" fill="none" stroke-linecap="round"/>
</g></svg>`,
      fear: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg">
<g style="animation:tremor .3s ease-in-out infinite alternate">
<line x1="60" y1="4" x2="60" y2="24" stroke="#7E22CE" stroke-width="3" stroke-linecap="round"/>
<ellipse cx="60" cy="2" rx="5" ry="7" fill="#A855F7" opacity=".7"/>
<path d="M60 24 Q68 18 76 24 Q84 30 92 22" stroke="#7E22CE" stroke-width="2.5" fill="none" stroke-linecap="round"/>
<ellipse cx="60" cy="82" rx="32" ry="48" fill="#D8B4FE"/>
<ellipse cx="44" cy="70" rx="17" ry="20" fill="white" class="eb"/>
<circle cx="44" cy="72" r="11" fill="#7E22CE" class="eb"/>
<circle cx="44" cy="72" r="6" fill="#1A0533" class="eb"/>
<circle cx="47" cy="68" r="3.5" fill="white" class="eb"/>
<ellipse cx="76" cy="70" rx="17" ry="20" fill="white" class="eb eb2"/>
<circle cx="76" cy="72" r="11" fill="#7E22CE" class="eb eb2"/>
<circle cx="76" cy="72" r="6" fill="#1A0533" class="eb eb2"/>
<circle cx="79" cy="68" r="3.5" fill="white" class="eb eb2"/>
<path d="M30 50 Q44 42 58 50" stroke="#4C1D95" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<path d="M62 50 Q76 42 90 50" stroke="#4C1D95" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<ellipse cx="60" cy="108" rx="12" ry="10" fill="#4C1D95"/>
<ellipse cx="60" cy="107" rx="8" ry="7" fill="#1A0533"/>
</g></svg>`,
      anxiety: `<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g class="breathe">
<ellipse cx="60" cy="26" rx="38" ry="22" fill="#EA580C"/>
<path d="M24 26 Q18 10 28 6 Q30 18 36 14 Q32 4 44 2 Q46 16 54 12 Q52 2 62 0 Q66 14 70 10 Q72 2 80 6 Q78 18 86 14 Q88 4 96 10 Q94 22 100 20Z" fill="#C2410C"/>
<ellipse cx="60" cy="84" rx="38" ry="46" fill="#FDBA74"/>
<ellipse cx="30" cy="94" rx="12" ry="7" fill="rgba(239,68,68,.22)"/>
<ellipse cx="90" cy="94" rx="12" ry="7" fill="rgba(239,68,68,.22)"/>
<circle cx="44" cy="78" r="13" fill="white" class="eb"/>
<path d="M44 78 m9 0 a9 9 0 1 1-18 0 a9 9 0 1 1 18 0" fill="none" stroke="#431407" stroke-width="2.5" class="eb"/>
<path d="M44 78 m5 0 a5 5 0 1 1-10 0 a5 5 0 1 1 10 0" fill="none" stroke="#431407" stroke-width="2" class="eb"/>
<circle cx="44" cy="78" r="2" fill="#431407" class="eb"/>
<circle cx="47" cy="73" r="2.5" fill="white" class="eb"/>
<circle cx="76" cy="78" r="13" fill="white" class="eb eb2"/>
<path d="M76 78 m9 0 a9 9 0 1 1-18 0 a9 9 0 1 1 18 0" fill="none" stroke="#431407" stroke-width="2.5" class="eb eb2"/>
<path d="M76 78 m5 0 a5 5 0 1 1-10 0 a5 5 0 1 1 10 0" fill="none" stroke="#431407" stroke-width="2" class="eb eb2"/>
<circle cx="76" cy="78" r="2" fill="#431407" class="eb eb2"/>
<circle cx="79" cy="73" r="2.5" fill="white" class="eb eb2"/>
<path d="M32 62 Q44 68 56 62" stroke="#92400E" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<path d="M64 62 Q76 68 88 62" stroke="#92400E" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<path d="M36 106 Q48 114 60 106 Q72 114 84 106" stroke="#92400E" stroke-width="3.5" fill="none" stroke-linecap="round"/>
</g></svg>`
    };

    const BUDDY_META = {
      joy: {
        color: '#FBBF24',
        rgb: '251,191,36',
        orb: 'rgba(251,191,36,.18)',
        bubble: 'Pick a game! I&apos;ll cheer for every star you earn &#11088;',
        topEmoji: '&#11088;'
      },
      sadness: {
        color: '#60A5FA',
        rgb: '96,165,250',
        orb: 'rgba(96,165,250,.15)',
        bubble: 'It&apos;s okay if it&apos;s hard. Just try your best, I believe in you &#128167;',
        topEmoji: '&#127752;'
      },
      anger: {
        color: '#F87171',
        rgb: '248,113,113',
        orb: 'rgba(248,113,113,.15)',
        bubble: 'Let&apos;s crush these games! Give it everything you&apos;ve got &#128293;',
        topEmoji: '&#128293;'
      },
      disgust: {
        color: '#4ADE80',
        rgb: '74,222,128',
        orb: 'rgba(74,222,128,.13)',
        bubble: 'Only the best scores, obviously. Now let&apos;s impress everyone &#128133;',
        topEmoji: '&#128133;'
      },
      fear: {
        color: '#C084FC',
        rgb: '192,132,252',
        orb: 'rgba(192,132,252,.15)',
        bubble: 'Y-you can do it! I&apos;ll be right here... just in case &#128064;',
        topEmoji: '&#128064;'
      },
      anxiety: {
        color: '#FB923C',
        rgb: '251,146,60',
        orb: 'rgba(251,146,60,.16)',
        bubble: 'Did you check the rules? And double-check? Okay now play! &#127744;',
        topEmoji: '&#127744;'
      }
    };

    /* ── Load buddy from sessionStorage ── */
    function initBuddy() {
      let buddy = null;
      try {
        const raw = sessionStorage.getItem('chosen_character');
        if (raw) buddy = JSON.parse(raw);
      } catch (e) {}

      if (!buddy || !BUDDY_SVGS[buddy.id]) {
        // fallback — redirect to character select if nothing chosen
        buddy = {
          id: 'joy',
          name: 'Joy'
        };
      }

      const meta = BUDDY_META[buddy.id];

      // CSS vars on root
      document.documentElement.style.setProperty('--buddy-color', meta.color);
      document.documentElement.style.setProperty('--buddy-rgb', meta.rgb);

      // topbar
      document.getElementById('tbBuddyMini').style.setProperty('--buddy-color', meta.color);
      document.getElementById('tbBuddyMini').style.setProperty('--buddy-rgb', meta.rgb);
      document.getElementById('tbBuddyMini').innerHTML = meta.topEmoji;
      document.getElementById('tbBuddyLabel').textContent = buddy.name + ' is ready!';

      // buddy panel
      document.getElementById('bName').textContent = buddy.name;
      document.getElementById('bubbleText').innerHTML = meta.bubble;

      // inject face SVG
      document.getElementById('buddyFaceWrap').innerHTML = BUDDY_SVGS[buddy.id];

      // glow orb
      document.getElementById('buddyOrb').style.background = meta.orb.replace('.15', '1').replace('.18', '1').replace('.16', '1').replace('.13', '1');
      document.getElementById('buddyOrb').style.filter = 'blur(80px)';
      document.getElementById('buddyOrb').style.opacity = '.5';

      // buddy panel bg
      document.getElementById('buddyBg').style.background =
        `radial-gradient(ellipse 120% 80% at 50% 100%, rgba(${meta.rgb},.12), transparent 65%)`;

      // page background tint shift
      document.getElementById('bgLayer').style.background =
        `radial-gradient(ellipse 70% 55% at 20% 0%, rgba(${meta.rgb},.16) 0%, transparent 55%),
     radial-gradient(ellipse 55% 45% at 85% 15%, rgba(50,140,255,.13) 0%, transparent 50%),
     radial-gradient(ellipse 60% 55% at 50% 100%, rgba(${meta.rgb},.10) 0%, transparent 55%),
     linear-gradient(155deg,#09051E 0%,#0D0830 50%,#080E24 100%)`;

      // mock stats from sessionStorage
      const played = parseInt(sessionStorage.getItem('gamesPlayed') || '0');
      const best = sessionStorage.getItem('bestScore') || '—';
      const streak = parseInt(sessionStorage.getItem('streak') || '0');
      document.getElementById('statPlayed').textContent = played;
      document.getElementById('statBest').textContent = best;
      document.getElementById('statStreak').textContent = streak;
      document.getElementById('totalScore').textContent = sessionStorage.getItem('totalScore') || '0';
      document.getElementById('starsCount').textContent = sessionStorage.getItem('starsCount') || '0';
    }

    /* ── Particle canvas ── */
    const cvs = document.getElementById('particleCanvas');
    const ctx = cvs.getContext('2d');

    function resizeCvs() {
      cvs.width = window.innerWidth;
      cvs.height = window.innerHeight;
    }
    resizeCvs();
    window.addEventListener('resize', resizeCvs);
    const PARTICLES = Array.from({
      length: 50
    }, () => ({
      x: Math.random() * window.innerWidth,
      y: Math.random() * window.innerHeight,
      r: Math.random() * 2 + .4,
      vx: (Math.random() - .5) * .35,
      vy: (Math.random() - .5) * .3,
      a: Math.random() * .45 + .08
    }));
    (function animate() {
      requestAnimationFrame(animate);
      ctx.clearRect(0, 0, cvs.width, cvs.height);
      PARTICLES.forEach(p => {
        p.x += p.vx;
        p.y += p.vy;
        if (p.x < 0) p.x = cvs.width;
        if (p.x > cvs.width) p.x = 0;
        if (p.y < 0) p.y = cvs.height;
        if (p.y > cvs.height) p.y = 0;
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(180,140,255,${p.a})`;
        ctx.fill();
      });
    })();

    /* ── Animate progress bars ── */
    function animateBars() {
      document.querySelectorAll('.mini-prog-fill').forEach(el => {
        const target = parseInt(el.dataset.fill || '0');
        setTimeout(() => {
          el.style.width = target + '%';
        }, 300);
      });
    }

    /* ── Launch game with portal wufff ── */
    function launchGame(href, color) {
      const portal = document.getElementById('portal');
      portal.style.background = `radial-gradient(circle, ${color} 0%, #09051E 70%)`;
      portal.style.transition = 'none';
      portal.style.clipPath = 'circle(0% at 50% 50%)';
      void portal.offsetWidth;
      portal.style.transition = 'clip-path .85s cubic-bezier(.4,0,.18,1)';
      portal.style.clipPath = 'circle(150% at 50% 50%)';
      setTimeout(() => {
        window.location.href = href;
      }, 960);
    }

    /* ── Init ── */
    initBuddy();
    animateBars();
  </script>
</body>

</html>