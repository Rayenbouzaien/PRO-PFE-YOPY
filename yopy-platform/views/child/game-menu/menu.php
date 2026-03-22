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
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{width:100%;height:100%;overflow:hidden}
body{
  font-family:'Nunito',sans-serif;
  background:#09051E;
  color:#fff;
  cursor:default;
}

/* ═══════════════════════════════════════════
   BACKGROUND LAYERS
═══════════════════════════════════════════ */
#bgLayer{
  position:fixed;inset:0;z-index:0;pointer-events:none;
  transition:background 1s ease;
  background:
    radial-gradient(ellipse 70% 55% at 20% 0%,  rgba(110,50,220,.22) 0%,transparent 55%),
    radial-gradient(ellipse 55% 45% at 85% 15%, rgba(50,140,255,.15) 0%,transparent 50%),
    radial-gradient(ellipse 60% 55% at 50% 100%,rgba(180,60,150,.14) 0%,transparent 55%),
    linear-gradient(155deg,#09051E 0%,#0D0830 50%,#080E24 100%);
}
/* dot grid */
#bgLayer::after{
  content:'';position:absolute;inset:0;pointer-events:none;
  background-image:radial-gradient(rgba(255,255,255,.06) 1px,transparent 1px);
  background-size:30px 30px;
}
#particleCanvas{position:fixed;inset:0;z-index:0;pointer-events:none}

/* ═══════════════════════════════════════════
   TOP BAR
═══════════════════════════════════════════ */
.topbar{
  position:fixed;top:0;left:0;right:0;z-index:200;height:58px;
  display:flex;align-items:center;justify-content:space-between;
  padding:0 28px;
  background:rgba(9,5,30,.75);backdrop-filter:blur(24px);
  border-bottom:1px solid rgba(180,120,255,.12);
}
.tb-logo{
  font-family:'Lilita One',cursive;font-size:22px;letter-spacing:1px;
  background:linear-gradient(130deg,#C084FC,#F472B6,#FB923C);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
}
.tb-mid{
  display:flex;align-items:center;gap:10px;
  font-family:'Baloo 2',cursive;font-size:15px;font-weight:800;
  color:rgba(255,255,255,.65);
}
.tb-buddy-mini{
  width:32px;height:32px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:18px;
  border:2px solid var(--buddy-color,#C084FC);
  box-shadow:0 0 10px rgba(var(--buddy-rgb,192,132,252),.4);
}
.tb-right{display:flex;align-items:center;gap:12px}
.tb-score-pill{
  font-size:12px;font-weight:800;padding:5px 14px;border-radius:100px;
  background:rgba(251,191,36,.1);border:1.5px solid rgba(251,191,36,.25);
  color:#FBBF24;display:flex;align-items:center;gap:5px;
}
.tb-back{
  font-size:11px;font-weight:700;padding:6px 14px;border-radius:100px;
  background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);
  color:rgba(255,255,255,.5);cursor:pointer;text-decoration:none;
  transition:background .2s,color .2s;
}
.tb-back:hover{background:rgba(255,255,255,.12);color:#fff}

/* ═══════════════════════════════════════════
   MAIN LAYOUT
═══════════════════════════════════════════ */
#main{
  position:fixed;top:58px;left:0;right:0;bottom:0;
  display:flex;z-index:1;overflow:hidden;
}

/* ═══════════════════════════════════════════
   LEFT — BUDDY PANEL (24%)
═══════════════════════════════════════════ */
#buddyPanel{
  width:24%;flex-shrink:0;
  display:flex;flex-direction:column;align-items:center;
  padding:24px 16px 24px;
  position:relative;overflow:hidden;
  border-right:1px solid rgba(255,255,255,.05);
}
#buddyBg{
  position:absolute;inset:0;z-index:0;pointer-events:none;
  transition:background 1s ease;
}
#buddyOrb{
  position:absolute;width:260px;height:260px;border-radius:50%;
  bottom:-60px;left:50%;transform:translateX(-50%);
  filter:blur(80px);opacity:0;
  transition:background 1s ease,opacity .8s ease;
  pointer-events:none;z-index:0;
}

/* greeting */
.buddy-greeting{
  position:relative;z-index:2;
  font-family:'Baloo 2',cursive;font-size:13px;font-weight:700;
  color:rgba(255,255,255,.5);letter-spacing:.3px;margin-bottom:2px;
  text-align:center;
}
.buddy-name{
  position:relative;z-index:2;
  font-family:'Lilita One',cursive;font-size:22px;
  color:#fff;text-align:center;margin-bottom:14px;
  text-shadow:0 0 20px rgba(var(--buddy-rgb,192,132,252),.5);
}

/* buddy face */
#buddyFaceWrap{
  position:relative;z-index:2;
  width:min(160px,80%);aspect-ratio:1;
  flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
  filter:drop-shadow(0 12px 32px rgba(var(--buddy-rgb,192,132,252),.45));
  animation:buddyFloat 3.5s ease-in-out infinite;
}
#buddyFaceWrap svg{width:100%;height:auto;overflow:visible}
@keyframes buddyFloat{
  0%,100%{transform:translateY(0) rotate(-2deg)}
  50%    {transform:translateY(-14px) rotate(2deg)}
}

/* speech bubble */
.speech-bubble{
  position:relative;z-index:2;
  background:rgba(255,255,255,.08);
  border:1.5px solid rgba(255,255,255,.14);
  border-radius:18px 18px 18px 4px;
  padding:12px 16px;margin-top:14px;
  backdrop-filter:blur(12px);
  max-width:95%;
}
.speech-bubble::before{
  content:'';
  position:absolute;bottom:-10px;left:16px;
  border-left:10px solid transparent;
  border-right:10px solid transparent;
  border-top:10px solid rgba(255,255,255,.14);
}
.bubble-text{
  font-size:12.5px;font-weight:700;
  color:rgba(255,255,255,.8);line-height:1.6;
  text-align:left;
}

/* stats row */
.buddy-stats{
  position:relative;z-index:2;
  width:100%;margin-top:18px;
  display:flex;flex-direction:column;gap:8px;
}
.stat-row{
  display:flex;align-items:center;justify-content:space-between;
  background:rgba(255,255,255,.04);
  border:1px solid rgba(255,255,255,.07);
  border-radius:12px;padding:8px 14px;
}
.stat-lbl{font-size:11px;font-weight:700;color:rgba(255,255,255,.45);letter-spacing:1px;text-transform:uppercase}
.stat-val{font-family:'Lilita One',cursive;font-size:16px;color:var(--buddy-color,#C084FC)}

/* change buddy btn */
.change-btn{
  position:relative;z-index:2;
  margin-top:auto;width:100%;
  font-family:'Baloo 2',cursive;font-size:13px;font-weight:700;
  letter-spacing:.5px;padding:10px;border-radius:100px;
  background:rgba(255,255,255,.06);border:1.5px solid rgba(255,255,255,.12);
  color:rgba(255,255,255,.5);cursor:pointer;text-decoration:none;
  display:flex;align-items:center;justify-content:center;gap:6px;
  transition:background .25s,border-color .25s,color .25s;
}
.change-btn:hover{
  background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.25);
  color:#fff;
}

/* ═══════════════════════════════════════════
   DIVIDER
═══════════════════════════════════════════ */
.vdiv{
  width:1px;flex-shrink:0;
  background:linear-gradient(to bottom,transparent,rgba(180,120,255,.2) 30%,rgba(255,160,100,.2) 70%,transparent);
}

/* ═══════════════════════════════════════════
   RIGHT — GAMES AREA (76%)
═══════════════════════════════════════════ */
#gamesArea{
  flex:1;padding:28px 32px;
  display:flex;flex-direction:column;overflow:hidden;
}
.games-header{
  display:flex;align-items:flex-end;justify-content:space-between;
  margin-bottom:26px;flex-shrink:0;
}
.games-title{
  font-family:'Lilita One',cursive;
  font-size:clamp(26px,2.8vw,38px);
  background:linear-gradient(120deg,#E0C8FF,#fff,#FFD9A8);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
  line-height:1;
}
.games-title span{display:block;font-size:clamp(12px,1.1vw,14px);font-family:'Nunito',sans-serif;font-weight:700;
  color:rgba(255,255,255,.4);letter-spacing:2px;text-transform:uppercase;margin-bottom:4px;
  -webkit-text-fill-color:rgba(255,255,255,.4)}
.total-stars{
  display:flex;align-items:center;gap:6px;
  font-family:'Baloo 2',cursive;font-size:14px;font-weight:700;color:#FBBF24;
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
  grid-auto-rows: max-content; /* Let the cards be as tall as they need to be */
  gap: 22px;
  overflow-y: auto;
  min-height: 0; /* THE FIX: Forces the scrollbar to appear inside the container */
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
  min-height: 320px; /* Prevents the button from being clipped */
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
.game-card:nth-child(1){animation-delay:.08s}
.game-card:nth-child(2){animation-delay:.18s}
.game-card:nth-child(3){animation-delay:.28s}
@keyframes gcIn{to{opacity:1;transform:translateY(0) scale(1)}}
.game-card:hover{
  transform:translateY(-10px) scale(1.02) rotate(-.5deg);
  box-shadow:0 30px 60px rgba(0,0,0,.55),0 0 0 1px var(--gc);
  border-color:var(--gc);
}
.game-card:hover .card-shine{opacity:1}
.game-card:hover .play-btn{transform:translateY(0);opacity:1}
.game-card:hover .card-pattern{transform:scale(1.08) rotate(4deg)}

/* pattern bg */
.card-bg-solid{
  position:absolute;inset:0;z-index:0;
  background:var(--card-bg);
  transition:transform .5s ease;
}
.card-pattern{
  position:absolute;inset:-10%;z-index:1;pointer-events:none;
  opacity:.22;
  transition:transform .5s ease,opacity .4s ease;
}
.game-card:hover .card-pattern{opacity:.35}

/* shine sweep */
.card-shine{
  position:absolute;inset:0;z-index:2;pointer-events:none;
  background:linear-gradient(125deg,transparent 30%,rgba(255,255,255,.07) 50%,transparent 70%);
  opacity:0;transition:opacity .35s ease;
}

/* top badge */
.card-badge{
  position:absolute;top:16px;left:16px;z-index:5;
  display:flex;align-items:center;gap:6px;
  background:rgba(0,0,0,.35);backdrop-filter:blur(8px);
  border:1px solid rgba(255,255,255,.12);
  border-radius:100px;padding:5px 12px;
  font-size:11px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase;
  color:rgba(255,255,255,.7);
}
.badge-dot{width:6px;height:6px;border-radius:50%;background:var(--gc);box-shadow:0 0 6px var(--gc)}

/* stars row */
.card-stars{
  position:absolute;top:16px;right:16px;z-index:5;
  display:flex;gap:3px;font-size:13px;
}

/* giant icon area */
.card-icon-area{
  position:relative;z-index:3;
  flex:1;display:flex;align-items:center;justify-content:center;
  padding:24px 16px 8px;
}
.card-icon-svg{
  width:min(130px,75%);height:auto;
  filter:drop-shadow(0 12px 28px rgba(0,0,0,.4));
  animation:iconIdle 4s ease-in-out infinite;
  transition:transform .35s ease;
}
.game-card:hover .card-icon-svg{
  animation:iconHover .5s ease-in-out infinite alternate;
}
@keyframes iconIdle{
  0%,100%{transform:translateY(0) rotate(-3deg)}
  50%    {transform:translateY(-10px) rotate(3deg)}
}
@keyframes iconHover{
  0%  {transform:translateY(0) scale(1) rotate(-5deg)}
  100%{transform:translateY(-8px) scale(1.06) rotate(5deg)}
}

/* card footer */
.card-foot{
  position:relative;z-index:3;
  padding:16px 20px 20px;
  background:linear-gradient(to top,rgba(0,0,0,.55) 0%,transparent 100%);
}
.card-game-name{
  font-family:'Lilita One',cursive;
  font-size:clamp(20px,1.8vw,26px);
  color:#fff;line-height:1;margin-bottom:4px;
  text-shadow:0 2px 12px rgba(0,0,0,.5);
}
.card-game-desc{
  font-size:11.5px;font-weight:700;
  color:rgba(255,255,255,.55);line-height:1.45;margin-bottom:14px;
}

/* skill pills */
.skill-pills{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:14px}
.spill{
  font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;
  padding:3px 10px;border-radius:100px;
  background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);
  color:rgba(255,255,255,.6);
}

/* play button */
.play-btn{
  width:100%;
  font-family:'Lilita One',cursive;font-size:16px;letter-spacing:.5px;
  color:#fff;border:none;cursor:pointer;border-radius:100px;padding:12px;
  background:linear-gradient(135deg,var(--gc-dark,#6b21a8),var(--gc,#C084FC));
  box-shadow:0 6px 20px rgba(0,0,0,.35);
  transform:translateY(8px);opacity:0;
  transition:transform .3s cubic-bezier(.34,1.56,.64,1),opacity .25s ease,box-shadow .25s ease;
}
.play-btn:hover{box-shadow:0 10px 30px rgba(0,0,0,.5)!important;filter:brightness(1.1)}

/* mini stat bar */
.mini-prog{
  height:4px;border-radius:4px;
  background:rgba(255,255,255,.1);
  margin-bottom:12px;overflow:hidden;
}
.mini-prog-fill{
  height:100%;border-radius:4px;
  background:linear-gradient(90deg,var(--gc-dark,#6b21a8),var(--gc,#C084FC));
  transition:width 1.2s cubic-bezier(.4,0,.2,1);
  width:0%;
}

/* ═══════════════════════════════════════════
   PORTAL
═══════════════════════════════════════════ */
#portal{
  position:fixed;inset:0;z-index:999;pointer-events:none;
  clip-path:circle(0% at 50% 50%);
}

/* ═══════════════════════════════════════════
   EYE BLINK
═══════════════════════════════════════════ */
@keyframes blink{0%,92%,100%{transform:scaleY(1)}95%{transform:scaleY(.05)}}
.eb {transform-origin:center;animation:blink 4s ease-in-out infinite}
.eb2{animation-delay:-1.6s}
@keyframes breathe{0%,100%{transform:scaleX(1)}50%{transform:scaleX(1.03)}}
.breathe{transform-origin:50% 80%;animation:breathe 3s ease-in-out infinite}
@keyframes headShake{0%,100%{transform:rotate(0)}20%{transform:rotate(-3deg)}40%{transform:rotate(3deg)}60%{transform:rotate(-2deg)}80%{transform:rotate(2deg)}}
@keyframes tremor{0%,100%{transform:translate(-3px,-2px) rotate(-1deg)}50%{transform:translate(3px,2px) rotate(1deg)}}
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

      <!-- ══ MEMORY GAME ══ -->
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
          <!-- Memory Game Icon — cards + brain -->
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
          <!-- Simon Says Icon — 4-colour pad -->
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <!-- outer ring -->
            <circle cx="80" cy="80" r="68" fill="#052e16" stroke="#4ADE80" stroke-width="2"/>
            <!-- 4 coloured quadrants -->
            <path d="M80 80 L80 14  A66 66 0 0 1 146 80 Z" fill="#e74c3c" opacity=".9"/>
            <path d="M80 80 L146 80 A66 66 0 0 1 80 146 Z" fill="#f1c40f" opacity=".9"/>
            <path d="M80 80 L80 146 A66 66 0 0 1 14 80  Z" fill="#2ecc71" opacity=".9"/>
            <path d="M80 80 L14 80  A66 66 0 0 1 80 14  Z" fill="#3498db" opacity=".9"/>
            <!-- centre button -->
            <circle cx="80" cy="80" r="22" fill="#052e16" stroke="#4ADE80" stroke-width="2.5"/>
            <circle cx="80" cy="80" r="14" fill="#166534"/>
            <!-- divider lines -->
            <line x1="80" y1="14" x2="80" y2="146" stroke="#052e16" stroke-width="4"/>
            <line x1="14" y1="80" x2="146" y2="80" stroke="#052e16" stroke-width="4"/>
            <!-- sparkles -->
            <text x="10"  y="28" font-size="14" opacity=".7">&#10024;</text>
            <text x="128" y="140" font-size="13" opacity=".6">&#9889;</text>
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
          <!-- Sudoku Icon — mini 4×4 grid with numbers -->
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

    </div><!-- /cardsGrid -->
  </div><!-- /gamesArea -->

</div><!-- /main -->

<!-- ══════════════════════════════════════
   BUDDY FACE SVGs (inline data)
══════════════════════════════════════ -->
<script>
/* ── Character face SVGs (same as character-selection) ── */
const BUDDY_SVGS = {
joy:`<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g>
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
sadness:`<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g>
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
anger:`<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg">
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
disgust:`<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g class="breathe">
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
fear:`<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg">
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
anxiety:`<svg viewBox="0 0 120 130" xmlns="http://www.w3.org/2000/svg"><g class="breathe">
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
  joy:     {color:'#FBBF24',rgb:'251,191,36',  orb:'rgba(251,191,36,.18)',  bubble:'Pick a game! I&apos;ll cheer for every star you earn &#11088;',  topEmoji:'&#11088;'},
  sadness: {color:'#60A5FA',rgb:'96,165,250',  orb:'rgba(96,165,250,.15)',  bubble:'It&apos;s okay if it&apos;s hard. Just try your best, I believe in you &#128167;', topEmoji:'&#127752;'},
  anger:   {color:'#F87171',rgb:'248,113,113', orb:'rgba(248,113,113,.15)', bubble:'Let&apos;s crush these games! Give it everything you&apos;ve got &#128293;',  topEmoji:'&#128293;'},
  disgust: {color:'#4ADE80',rgb:'74,222,128',  orb:'rgba(74,222,128,.13)',  bubble:'Only the best scores, obviously. Now let&apos;s impress everyone &#128133;', topEmoji:'&#128133;'},
  fear:    {color:'#C084FC',rgb:'192,132,252', orb:'rgba(192,132,252,.15)', bubble:'Y-you can do it! I&apos;ll be right here... just in case &#128064;',  topEmoji:'&#128064;'},
  anxiety: {color:'#FB923C',rgb:'251,146,60',  orb:'rgba(251,146,60,.16)',  bubble:'Did you check the rules? And double-check? Okay now play! &#127744;', topEmoji:'&#127744;'}
};

/* ── Load buddy from sessionStorage ── */
function initBuddy() {
  let buddy = null;
  try {
    const raw = sessionStorage.getItem('chosen_character');
    if (raw) buddy = JSON.parse(raw);
  } catch(e){}

  if (!buddy || !BUDDY_SVGS[buddy.id]) {
    // fallback — redirect to character select if nothing chosen
    buddy = { id:'joy', name:'Joy' };
  }

  const meta = BUDDY_META[buddy.id];

  // CSS vars on root
  document.documentElement.style.setProperty('--buddy-color', meta.color);
  document.documentElement.style.setProperty('--buddy-rgb',   meta.rgb);

  // topbar
  document.getElementById('tbBuddyMini').style.setProperty('--buddy-color', meta.color);
  document.getElementById('tbBuddyMini').style.setProperty('--buddy-rgb',   meta.rgb);
  document.getElementById('tbBuddyMini').innerHTML = meta.topEmoji;
  document.getElementById('tbBuddyLabel').textContent = buddy.name + ' is ready!';

  // buddy panel
  document.getElementById('bName').textContent = buddy.name;
  document.getElementById('bubbleText').innerHTML = meta.bubble;

  // inject face SVG
  document.getElementById('buddyFaceWrap').innerHTML = BUDDY_SVGS[buddy.id];

  // glow orb
  document.getElementById('buddyOrb').style.background = meta.orb.replace('.15','1').replace('.18','1').replace('.16','1').replace('.13','1');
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
  const best   = sessionStorage.getItem('bestScore') || '—';
  const streak = parseInt(sessionStorage.getItem('streak') || '0');
  document.getElementById('statPlayed').textContent  = played;
  document.getElementById('statBest').textContent    = best;
  document.getElementById('statStreak').textContent  = streak;
  document.getElementById('totalScore').textContent  = sessionStorage.getItem('totalScore') || '0';
  document.getElementById('starsCount').textContent  = sessionStorage.getItem('starsCount') || '0';
}

/* ── Particle canvas ── */
const cvs = document.getElementById('particleCanvas');
const ctx = cvs.getContext('2d');
function resizeCvs(){ cvs.width = window.innerWidth; cvs.height = window.innerHeight; }
resizeCvs(); window.addEventListener('resize', resizeCvs);
const PARTICLES = Array.from({length:50}, () => ({
  x: Math.random() * window.innerWidth,
  y: Math.random() * window.innerHeight,
  r: Math.random() * 2 + .4,
  vx: (Math.random() - .5) * .35,
  vy: (Math.random() - .5) * .3,
  a: Math.random() * .45 + .08
}));
(function animate(){
  requestAnimationFrame(animate);
  ctx.clearRect(0,0,cvs.width,cvs.height);
  PARTICLES.forEach(p => {
    p.x += p.vx; p.y += p.vy;
    if(p.x < 0) p.x = cvs.width;  if(p.x > cvs.width)  p.x = 0;
    if(p.y < 0) p.y = cvs.height; if(p.y > cvs.height) p.y = 0;
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
    ctx.fillStyle = `rgba(180,140,255,${p.a})`;
    ctx.fill();
  });
})();

/* ── Animate progress bars ── */
function animateBars(){
  document.querySelectorAll('.mini-prog-fill').forEach(el => {
    const target = parseInt(el.dataset.fill || '0');
    setTimeout(() => { el.style.width = target + '%'; }, 300);
  });
}

/* ── Launch game with portal wufff ── */
function launchGame(href, color){
  const portal = document.getElementById('portal');
  portal.style.background = `radial-gradient(circle, ${color} 0%, #09051E 70%)`;
  portal.style.transition = 'none';
  portal.style.clipPath   = 'circle(0% at 50% 50%)';
  void portal.offsetWidth;
  portal.style.transition = 'clip-path .85s cubic-bezier(.4,0,.18,1)';
  portal.style.clipPath   = 'circle(150% at 50% 50%)';
  setTimeout(() => { window.location.href = href; }, 960);
}

/* ── Init ── */
initBuddy();
animateBars();
</script>
</body>
</html>