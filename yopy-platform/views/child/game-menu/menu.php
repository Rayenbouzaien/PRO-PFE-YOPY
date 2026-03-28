<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YOPY — Game Menu</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@600;700&family=Nunito:wght@600;700;800;900&family=Exo+2:wght@600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <style>
    :root {
      --gold: #E8C96A;
      --gold-light: #F5E19A;
      --gold-dark: #A8852A;
      --teal: #4ECDC4;
      --teal-glow: rgba(78,205,196,.4);
      --sky: #7FDBFF;
      --mario-red: #FF4757;
      --mario-yellow: #FFD700;
      --mario-blue: #2C82FF;
      --palworld-green: #6BCB77;
      --genshin-purple: #9B59B6;
      --panel-bg: rgba(8,12,28,.88);
      --card-border: rgba(232,201,106,.2);
      --buddy-color: #E8C96A;
      --buddy-rgb: 232, 201, 106;
    }

    *,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
    html,body { width:100%; height:100%; overflow:hidden; }

    body {
      font-family:'Nunito', sans-serif;
      background:#050A18;
      color:#fff;
      cursor:default;
    }

    /* ═══ BACKGROUND LAYERS ═══ */
    #bgCanvas {
      position:fixed; inset:0; z-index:0; pointer-events:none;
    }

    /* Sky gradient layers — Genshin-style */
    #bgLayer {
      position:fixed; inset:0; z-index:0; pointer-events:none;
      background:
        radial-gradient(ellipse 80% 60% at 15% 5%, rgba(120,60,220,.28) 0%, transparent 55%),
        radial-gradient(ellipse 60% 50% at 88% 10%, rgba(50,160,255,.18) 0%, transparent 50%),
        radial-gradient(ellipse 50% 40% at 50% 100%, rgba(78,205,196,.12) 0%, transparent 50%),
        radial-gradient(ellipse 100% 50% at 50% 0%, rgba(14,22,60,.95), transparent 70%),
        linear-gradient(180deg,#050A18 0%,#0A0F2A 40%,#060D22 100%);
    }

    /* Stars layer */
    #starsLayer {
      position:fixed; inset:0; z-index:1; pointer-events:none;
      background-image:
        radial-gradient(circle 1px at 15% 20%, rgba(255,255,255,.9) 0%, transparent 1px),
        radial-gradient(circle 1.5px at 30% 8%, rgba(255,255,200,.8) 0%, transparent 1px),
        radial-gradient(circle 1px at 55% 15%, rgba(255,255,255,.7) 0%, transparent 1px),
        radial-gradient(circle 2px at 72% 5%, rgba(255,230,150,.85) 0%, transparent 2px),
        radial-gradient(circle 1px at 85% 22%, rgba(255,255,255,.6) 0%, transparent 1px),
        radial-gradient(circle 1px at 8% 45%, rgba(200,200,255,.7) 0%, transparent 1px),
        radial-gradient(circle 1.5px at 92% 38%, rgba(255,255,255,.8) 0%, transparent 1px),
        radial-gradient(circle 1px at 40% 3%, rgba(255,255,255,.6) 0%, transparent 1px),
        radial-gradient(circle 2px at 65% 28%, rgba(255,240,180,.7) 0%, transparent 2px),
        radial-gradient(circle 1px at 20% 32%, rgba(255,255,255,.5) 0%, transparent 1px);
    }

    /* Floating orbs — Genshin style */
    .float-orb {
      position:fixed; border-radius:50%; pointer-events:none; z-index:1;
      filter:blur(60px); opacity:.15;
    }
    .orb1 { width:300px;height:300px; background:#7B2FBE; top:-50px; left:-80px; }
    .orb2 { width:200px;height:200px; background:#2196F3; top:30px; right:10%; }
    .orb3 { width:250px;height:250px; background:#4ECDC4; bottom:-80px; right:-60px; }
    .orb4 { width:180px;height:180px; background:#FFD700; bottom:20%; left:22%; }

    /* Landscape silhouette — Genshin teyvat horizon */
    #horizon {
      position:fixed; bottom:0; left:0; right:0; z-index:2;
      height:180px; pointer-events:none;
      background:
        linear-gradient(to top, rgba(5,10,24,.95) 0%, transparent 100%);
    }
    #horizon svg { position:absolute; bottom:0; width:100%; height:auto; }

    /* Particle Canvas */
    #particleCanvas { position:fixed; inset:0; z-index:3; pointer-events:none; }

    /* ═══ TOPBAR ═══ */
    .topbar {
      position:fixed; top:0; left:0; right:0; z-index:200; height:62px;
      display:flex; align-items:center; justify-content:space-between; padding:0 28px;
      background:linear-gradient(to bottom,rgba(5,10,24,.95),rgba(5,10,24,.7));
      backdrop-filter:blur(20px);
      border-bottom:1px solid rgba(232,201,106,.18);
    }
    .topbar::after {
      content:''; position:absolute; bottom:0; left:0; right:0; height:1px;
      background:linear-gradient(90deg, transparent, var(--gold), var(--teal), var(--gold), transparent);
      opacity:.5;
    }

    .tb-logo {
      font-family:'Cinzel Decorative', cursive;
      font-size:20px; letter-spacing:3px;
      background:linear-gradient(135deg, var(--gold-light), var(--gold), var(--teal));
      -webkit-background-clip:text; -webkit-text-fill-color:transparent;
      text-shadow:none;
      position:relative;
    }
    .tb-logo::after {
      content:'✦'; position:absolute; top:-2px; right:-18px; font-size:8px;
      color:var(--teal); -webkit-text-fill-color:var(--teal);
      animation:sparkle-twirl 2s ease-in-out infinite;
    }
    @keyframes sparkle-twirl { 0%,100%{transform:rotate(0) scale(1)} 50%{transform:rotate(180deg) scale(1.3)} }

    .tb-mid {
      display:flex; align-items:center; gap:10px;
      font-family:'Exo 2', sans-serif; font-size:14px; font-weight:700;
      color:rgba(255,255,255,.7);
    }
    .tb-buddy-mini {
      width:34px; height:34px; border-radius:50%;
      display:flex; align-items:center; justify-content:center;
      font-size:18px;
      border:2px solid var(--gold);
      box-shadow:0 0 12px rgba(232,201,106,.5), inset 0 0 8px rgba(232,201,106,.1);
      background:rgba(232,201,106,.1);
    }
    .tb-right { display:flex; align-items:center; gap:12px; }
    .tb-score-pill {
      font-size:12px; font-weight:800; padding:5px 16px; border-radius:100px;
      background:linear-gradient(135deg,rgba(232,201,106,.15),rgba(232,201,106,.08));
      border:1.5px solid rgba(232,201,106,.3); color:var(--gold);
      display:flex; align-items:center; gap:5px;
      font-family:'Exo 2',sans-serif;
    }
    .tb-back {
      font-size:11px; font-weight:700; padding:7px 16px; border-radius:100px;
      background:rgba(78,205,196,.08); border:1px solid rgba(78,205,196,.25);
      color:var(--teal); cursor:pointer; text-decoration:none;
      transition:all .25s; font-family:'Exo 2',sans-serif;
      opacity: 1;
    }
    .tb-back:hover { background:rgba(78,205,196,.18); box-shadow:0 0 12px var(--teal-glow); }

    /* ═══ MAIN LAYOUT ═══ */
    #main {
      position:fixed; top:62px; left:0; right:0; bottom:0;
      display:flex; z-index:10; overflow:hidden;
    }

    /* ═══ BUDDY PANEL ═══ */
    #buddyPanel {
      width:22%; flex-shrink:0;
      display:flex; flex-direction:column; align-items:center;
      padding:24px 16px;
      position:relative; overflow:hidden;
      border-right:1px solid rgba(232,201,106,.1);
    }

    /* Genshin character panel bg */
    #buddyPanel::before {
      content:''; position:absolute; inset:0;
      background:linear-gradient(180deg,
        rgba(14,20,50,.9) 0%,
        rgba(8,12,30,.95) 60%,
        rgba(5,8,20,.98) 100%);
      z-index:0;
    }

    /* decorative corners */
    #buddyPanel::after {
      content:''; position:absolute; top:0; left:0; right:0; height:3px;
      background:linear-gradient(90deg, transparent, var(--gold), var(--teal), var(--gold), transparent);
      z-index:10;
    }

    .panel-corner {
      position:absolute; width:20px; height:20px; z-index:10; pointer-events:none;
    }
    .panel-corner.tl { top:8px; left:8px; border-top:2px solid var(--gold); border-left:2px solid var(--gold); }
    .panel-corner.tr { top:8px; right:8px; border-top:2px solid var(--gold); border-right:2px solid var(--gold); }
    .panel-corner.bl { bottom:8px; left:8px; border-bottom:2px solid var(--gold); border-left:2px solid var(--gold); }
    .panel-corner.br { bottom:8px; right:8px; border-bottom:2px solid var(--gold); border-right:2px solid var(--gold); }

    #buddyBg { position:absolute; inset:0; z-index:1; pointer-events:none; transition:background 1s ease; }
    #buddyOrb {
      position:absolute; width:200px; height:200px; border-radius:50%;
      bottom:-50px; left:50%; transform:translateX(-50%);
      filter:blur(60px); opacity:0; transition:all .8s ease;
      pointer-events:none; z-index:1;
    }

    .buddy-rank-badge {
      position:relative; z-index:5; margin-bottom:6px;
      font-family:'Exo 2',sans-serif; font-size:10px; font-weight:800;
      letter-spacing:2.5px; text-transform:uppercase;
      color:var(--gold); opacity:.7;
      display:flex; align-items:center; gap:6px;
    }
    .buddy-rank-badge::before,.buddy-rank-badge::after {
      content:''; flex:1; height:1px;
      background:linear-gradient(90deg,transparent,var(--gold));
    }
    .buddy-rank-badge::after { background:linear-gradient(90deg,var(--gold),transparent); }

    .buddy-name {
      position:relative; z-index:5;
      font-family:'Cinzel', serif; font-size:22px; font-weight:700;
      background:linear-gradient(135deg,var(--gold-light),var(--gold));
      -webkit-background-clip:text; -webkit-text-fill-color:transparent;
      text-align:center; margin-bottom:4px;
      letter-spacing:1px;
    }

    .buddy-element {
      position:relative; z-index:5;
      font-family:'Exo 2',sans-serif; font-size:11px; font-weight:600;
      color:var(--teal); letter-spacing:1px; margin-bottom:14px; opacity:.8;
    }

    #buddyFaceWrap {
      position:relative; z-index:5;
      width:min(150px,78%); aspect-ratio:1;
      display:flex; align-items:center; justify-content:center;
      filter:drop-shadow(0 10px 30px rgba(var(--buddy-rgb),.4));
      animation:buddyFloat 3.5s ease-in-out infinite;
    }
    #buddyFaceWrap svg { width:100%; height:auto; overflow:visible; }
    @keyframes buddyFloat {
      0%,100% { transform:translateY(0) rotate(-1.5deg); }
      50% { transform:translateY(-12px) rotate(1.5deg); }
    }

    /* Genshin-style speech bubble */
    .speech-bubble {
      position:relative; z-index:5;
      background:linear-gradient(135deg,rgba(232,201,106,.08),rgba(78,205,196,.06));
      border:1px solid rgba(232,201,106,.2);
      border-radius:2px 12px 12px 12px;
      padding:12px 14px; margin-top:14px; max-width:95%;
      backdrop-filter:blur(10px);
    }
    .speech-bubble::before {
      content:''; position:absolute; top:-8px; left:12px;
      border-left:8px solid transparent; border-right:8px solid transparent;
      border-bottom:8px solid rgba(232,201,106,.2);
    }
    .bubble-text {
      font-size:12px; font-weight:700; color:rgba(255,255,255,.75);
      line-height:1.6; font-family:'Nunito',sans-serif;
    }

    /* Stats — Genshin attribute panel style */
    .buddy-stats { position:relative; z-index:5; width:100%; margin-top:16px; display:flex; flex-direction:column; gap:6px; }
    .stat-row {
      display:flex; align-items:center; justify-content:space-between;
      padding:7px 12px;
      background:rgba(232,201,106,.05);
      border-left:2px solid var(--gold);
      border-radius:0 6px 6px 0;
    }
    .stat-lbl { font-size:11px; font-weight:700; color:rgba(255,255,255,.45); letter-spacing:.5px; font-family:'Exo 2',sans-serif; }
    .stat-val { font-family:'Cinzel',serif; font-size:15px; color:var(--gold); }

    .change-btn {
      position:relative; z-index:5; margin-top:auto; width:100%;
      font-family:'Exo 2',sans-serif; font-size:13px; font-weight:700; letter-spacing:1px;
      padding:10px; border-radius:4px;
      background:linear-gradient(135deg,rgba(78,205,196,.1),rgba(78,205,196,.06));
      border:1px solid rgba(78,205,196,.25); color:var(--teal);
      cursor:pointer; text-decoration:none;
      display:flex; align-items:center; justify-content:center; gap:6px;
      transition: background .25s, box-shadow .25s, color .25s; text-transform:uppercase; letter-spacing:1.5px;
      opacity:1; 
    }
    .change-btn:hover { background:rgba(78,205,196,.2); box-shadow:0 0 16px rgba(78,205,196,.3); }

    /* ═══ GAMES AREA ═══ */
    #gamesArea {
      flex:1; padding:24px 28px;
      display:flex; flex-direction:column; overflow:hidden;
      position:relative;
    }

    /* Decorative top border */
    #gamesArea::before {
      content:''; position:absolute; top:0; left:0; right:0; height:2px;
      background:linear-gradient(90deg,transparent,var(--gold) 30%,var(--teal) 70%,transparent);
      opacity:.3;
    }

    .games-header {
      display:flex; align-items:flex-end; justify-content:space-between;
      margin-bottom:22px; flex-shrink:0;
    }

    .games-title {
      font-family:'Cinzel Decorative',cursive;
      font-size:clamp(20px,2.2vw,30px);
      background:linear-gradient(135deg,var(--gold-light),var(--gold),var(--teal));
      -webkit-background-clip:text; -webkit-text-fill-color:transparent;
      line-height:1; letter-spacing:1px;
    }
    .games-title span {
      display:block; font-size:clamp(10px,1vw,12px);
      font-family:'Exo 2',sans-serif; font-weight:700;
      color:rgba(255,255,255,.35); letter-spacing:3px; text-transform:uppercase;
      margin-bottom:6px; -webkit-text-fill-color:rgba(255,255,255,.35);
    }

    /* Mario Party style star counter */
    .total-stars {
      display:flex; align-items:center; gap:8px;
      font-family:'Exo 2',sans-serif; font-size:13px; font-weight:800;
      padding:7px 18px; border-radius:100px;
      background:linear-gradient(135deg,rgba(255,215,0,.15),rgba(255,215,0,.08));
      border:1.5px solid rgba(255,215,0,.3); color:var(--mario-yellow);
      box-shadow:0 0 16px rgba(255,215,0,.15);
    }
    .total-stars .star-icon { animation:star-spin 4s linear infinite; display:inline-block; }
    @keyframes star-spin { 0%,100%{transform:rotate(0) scale(1)} 50%{transform:rotate(15deg) scale(1.2)} }

    /* ═══ CARDS GRID ═══ */
    #cardsGrid {
      flex:1;
      display:grid; grid-template-columns:repeat(3,1fr); gap:18px;
      overflow-y:auto; min-height:0; padding-bottom:30px; padding-right:8px;
    }
    #cardsGrid::-webkit-scrollbar { width:6px; }
    #cardsGrid::-webkit-scrollbar-track { background:rgba(232,201,106,.05); border-radius:100px; }
    #cardsGrid::-webkit-scrollbar-thumb { background:linear-gradient(to bottom,var(--gold),var(--teal)); border-radius:100px; }

    /* ── GAME CARD — Genshin/Palworld UI fusion ── */
    .game-card {
      min-height:300px; border-radius:6px; position:relative; overflow:hidden;
      cursor:pointer; display:flex; flex-direction:column;
      border:1.5px solid rgba(232,201,106,.15);
      opacity:0; transform:translateY(40px) scale(0.95);
      transition:transform .4s cubic-bezier(.34,1.4,.64,1), box-shadow .4s ease, border-color .3s ease;
    }
    .game-card:hover {
      transform:translateY(-10px) scale(1.025);
      box-shadow:0 24px 60px rgba(0,0,0,.7), 0 0 0 1px var(--gc,var(--gold)), 0 0 30px rgba(var(--gc-rgb,232,201,106),.2);
      border-color:var(--gc,var(--gold));
    }
    .game-card:hover .card-shine { opacity:1; animation:shine-sweep 1.2s linear infinite; }
    .game-card:hover .play-btn { transform:translateY(0); opacity:1; }
    .game-card:hover .card-icon-svg { animation:iconHover .6s ease-in-out infinite alternate; }

    @keyframes shine-sweep { 0%{transform:translateX(-130%)} 100%{transform:translateX(210%)} }
    @keyframes iconHover { 0%{transform:translateY(0) scale(1) rotate(-4deg)} 100%{transform:translateY(-8px) scale(1.08) rotate(4deg)} }
    @keyframes iconIdle { 0%,100%{transform:translateY(0) rotate(-2deg)} 50%{transform:translateY(-9px) rotate(2deg)} }

    /* Card background */
    .card-bg-solid { position:absolute; inset:0; z-index:0; background:var(--card-bg); }

    /* Pattern overlay */
    .card-pattern {
      position:absolute; inset:-10%; z-index:1; pointer-events:none;
      opacity:.18; transition:transform .5s ease, opacity .4s ease;
    }
    .game-card:hover .card-pattern { opacity:.3; transform:scale(1.08) rotate(3deg); }

    /* Genshin-style rarity top bar */
    .card-rarity-bar {
      position:absolute; top:0; left:0; right:0; height:3px; z-index:6;
      background:linear-gradient(90deg, var(--gc,var(--gold)), transparent);
    }

    /* Shine */
    .card-shine {
      position:absolute; inset:0; z-index:2; pointer-events:none;
      background:linear-gradient(120deg, transparent 30%, rgba(255,255,255,.06) 50%, transparent 70%);
      opacity:0; transition:opacity .3s ease;
    }

    /* Badge — Mario Party style pill */
    .card-badge {
      position:absolute; top:14px; left:14px; z-index:5;
      display:flex; align-items:center; gap:5px;
      background:rgba(0,0,0,.5); backdrop-filter:blur(8px);
      border:1px solid rgba(232,201,106,.2); border-radius:3px;
      padding:4px 10px; font-size:10px; font-weight:800;
      letter-spacing:1.5px; text-transform:uppercase;
      color:var(--gold); font-family:'Exo 2',sans-serif;
    }
    .badge-dot { width:5px; height:5px; border-radius:50%; background:var(--gc,var(--gold)); box-shadow:0 0 6px var(--gc,var(--gold)); }

    /* Stars */
    .card-stars { position:absolute; top:14px; right:14px; z-index:5; display:flex; gap:2px; font-size:12px; }

    /* Icon area */
    .card-icon-area {
      position:relative; z-index:3; flex:1;
      display:flex; align-items:center; justify-content:center; padding:24px 16px 8px;
    }
    .card-icon-svg {
      width:min(120px,72%); height:auto;
      filter:drop-shadow(0 10px 26px rgba(0,0,0,.45));
      animation:iconIdle 4s ease-in-out infinite;
    }

    /* Card footer */
    .card-foot {
      position:relative; z-index:3; padding:14px 18px 18px;
      background:linear-gradient(to top, rgba(0,0,0,.7) 0%, transparent 100%);
    }

    /* Genshin-style divider */
    .card-divider {
      height:1px; margin-bottom:10px;
      background:linear-gradient(90deg,var(--gc,var(--gold)),transparent);
      opacity:.3;
    }

    .card-game-name {
      font-family:'Cinzel',serif; font-size:clamp(17px,1.6vw,22px);
      color:var(--gold-light); line-height:1; margin-bottom:4px;
      letter-spacing:.5px;
    }
    .card-game-desc {
      font-size:11px; font-weight:700; color:rgba(255,255,255,.5);
      line-height:1.5; margin-bottom:12px; font-family:'Nunito',sans-serif;
    }

    /* Palworld-style skill pills */
    .skill-pills { display:flex; flex-wrap:wrap; gap:4px; margin-bottom:12px; }
    .spill {
      font-size:9px; font-weight:800; letter-spacing:1px; text-transform:uppercase;
      padding:3px 8px; border-radius:2px;
      background:rgba(255,255,255,.05);
      border:1px solid rgba(255,255,255,.1);
      color:rgba(255,255,255,.5); font-family:'Exo 2',sans-serif;
    }

    /* Progress bar */
    .mini-prog { height:3px; border-radius:100px; background:rgba(255,255,255,.08); margin-bottom:10px; overflow:hidden; }
    .mini-prog-fill {
      height:100%; border-radius:100px;
      background:linear-gradient(90deg,var(--gc-dark,#A8852A),var(--gc,var(--gold)));
      width:0%; transition:width 1.2s cubic-bezier(.4,0,.2,1);
    }

    /* Mario Party PLAY button */
    .play-btn {
      width:100%; font-family:'Exo 2',sans-serif; font-size:14px; font-weight:800;
      letter-spacing:2px; color:#fff; border:none; cursor:pointer; border-radius:3px;
      padding:11px; text-transform:uppercase;
      background:linear-gradient(135deg,var(--gc-dark,#A8852A),var(--gc,var(--gold)),var(--gc-dark,#A8852A));
      background-size:200% 100%; background-position:0% 0%;
      box-shadow:0 4px 16px rgba(0,0,0,.4), inset 0 1px 0 rgba(255,255,255,.2);
      transform:translateY(6px); opacity:0;
      transition:transform .3s cubic-bezier(.34,1.5,.64,1), opacity .25s ease, background-position .4s ease;
    }
    .play-btn:hover {
      background-position:100% 0%;
      box-shadow:0 8px 24px rgba(0,0,0,.5), 0 0 20px rgba(var(--gc-rgb,232,201,106),.3) !important;
    }

    /* ═══ PORTAL ═══ */
    #portal { position:fixed; inset:0; z-index:999; pointer-events:none; clip-path:circle(0% at 50% 50%); }

    /* ═══ BUDDY ANIMATIONS ═══ */
    @keyframes blink { 0%,92%,100%{transform:scaleY(1)} 95%{transform:scaleY(.05)} }
    .eb { transform-origin:center; animation:blink 4s ease-in-out infinite; }
    .eb2 { animation-delay:-1.6s; }
    @keyframes breathe { 0%,100%{transform:scaleX(1)} 50%{transform:scaleX(1.03)} }
    .breathe { transform-origin:50% 80%; animation:breathe 3s ease-in-out infinite; }
    @keyframes tremor { 0%,100%{transform:translate(-3px,-2px) rotate(-1deg)} 50%{transform:translate(3px,2px) rotate(1deg)} }

    /* ═══ DIVIDER ═══ */
    .vdiv {
      width:1px; flex-shrink:0;
      background:linear-gradient(to bottom,transparent,rgba(232,201,106,.25) 30%,rgba(78,205,196,.25) 70%,transparent);
    }

    /* ═══ RESPONSIVE ═══ */
    @media (max-width:1100px) { #cardsGrid { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:768px) {
      #cardsGrid { grid-template-columns:1fr; }
      #main { flex-direction:column; }
      #buddyPanel { width:100%; border-right:none; border-bottom:1px solid rgba(232,201,106,.1); }
    }

    /* ═══ LOADING SCREEN ═══ */
    #loader {
      position:fixed; inset:0; z-index:9999; background:#050A18;
      display:flex; flex-direction:column; align-items:center; justify-content:center; gap:20px;
    }
    .loader-logo {
      font-family:'Cinzel Decorative',cursive; font-size:48px; letter-spacing:6px;
      background:linear-gradient(135deg,var(--gold-light),var(--gold),var(--teal));
      -webkit-background-clip:text; -webkit-text-fill-color:transparent;
      opacity:0;
    }
    .loader-bar-wrap {
      width:200px; height:3px; background:rgba(255,255,255,.1); border-radius:100px; overflow:hidden;
    }
    .loader-bar {
      height:100%; width:0%; border-radius:100px;
      background:linear-gradient(90deg,var(--gold),var(--teal));
    }
    .loader-text {
      font-family:'Exo 2',sans-serif; font-size:12px; font-weight:700;
      letter-spacing:3px; text-transform:uppercase; color:rgba(255,255,255,.4);
      opacity:0;
    }
    .loader-stars {
      position:absolute; font-size:24px; pointer-events:none;
      animation:loader-star-float 2s ease-in-out infinite alternate;
    }
    @keyframes loader-star-float { 0%{transform:translateY(0) rotate(0)} 100%{transform:translateY(-20px) rotate(360deg)} }
  /* ═══ UPDATED MAIN LAYOUT ═══ */
#main {
  position: fixed;
  top: 62px;
  left: 0;
  right: 0;
  bottom: 0;
  display: flex;
  z-index: 10;
  overflow-y: auto; /* Allow scrolling for the entire main area on mobile */
  overflow-x: hidden;
}

/* ═══ UPDATED BUDDY PANEL ═══ */
/* ═══ UPDATED BUDDY PANEL ═══ */
#buddyPanel {
  width: 25%; 
  min-width: 280px;
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 24px 16px;
  position: relative;
  overflow-y: hidden; /* <-- Changed from hidden to auto */
  overflow-x: hidden;
  border-right: 1px solid rgba(232,201,106,.1);
}

/* ═══ UPDATED GAMES AREA ═══ */
#gamesArea {
  flex: 1;
  padding: 24px 28px;
  display: flex;
  flex-direction: column;
  position: relative;
  min-width: 0; /* Prevents flex items from overflowing */
}/* ═══ ENHANCED RESPONSIVE ═══ */

/* Tablets & Small Laptops */
@media (max-width: 1100px) {
  #cardsGrid { 
    grid-template-columns: repeat(2, 1fr); 
    gap: 15px;
  }
  #buddyPanel { width: 30%; }
}

/* Mobile Devices (Phones) */
@media (max-width: 768px) {
  html, body { overflow: auto; } /* Allow natural scrolling */
  
  #main {
    flex-direction: column;
    position: relative; /* Change from fixed to allow scrolling */
    top: 62px;
    height: auto;
  }

  #buddyPanel {
    width: 100%;
    border-right: none;
    border-bottom: 1px solid rgba(232,201,106,.2);
    padding: 30px 20px;
  }

  /* Scale down the buddy for mobile to save space */
  #buddyFaceWrap {
    width: 120px;
  }

  .topbar {
    padding: 0 15px;
  }

  .tb-mid {
    display: none; /* Hide middle label on small screens to prevent overlap */
  }

  .tb-logo {
    font-size: 18px;
  }

  #gamesArea {
    padding: 20px 15px;
  }

  .games-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }

  #cardsGrid {
    grid-template-columns: 1fr; /* Single column for cards */
    padding-right: 0;
    overflow: visible; /* Let the main container handle scrolling */
  }

  .game-card {
    min-height: auto; /* Allow cards to height-adjust */
  }

  /* Hide the vertical divider on mobile */
  .vdiv {
    display: none;
  }
}

/* Very Small Screens */
@media (max-width: 400px) {
  .tb-right {
    gap: 5px;
  }
  .tb-back {
    padding: 5px 10px;
    font-size: 10px;
  }
  .tb-score-pill {
    padding: 5px 10px;
  }
}
  </style>
</head>
<body>

<!-- LOADER -->
<div id="loader">
  <span class="loader-stars" style="top:25%;left:20%;animation-delay:.2s">✦</span>
  <span class="loader-stars" style="top:15%;right:25%;animation-delay:.5s;font-size:16px;color:var(--teal)">✦</span>
  <span class="loader-stars" style="bottom:30%;left:35%;animation-delay:.8s;font-size:18px;color:var(--mario-yellow)">★</span>
  <span class="loader-stars" style="bottom:20%;right:20%;animation-delay:.3s;font-size:14px">✦</span>
  <p class="loader-logo">YOPY</p>
  <p class="loader-text">Loading Adventures...</p>
  <div class="loader-bar-wrap"><div class="loader-bar" id="loaderBar"></div></div>
</div>

<canvas id="particleCanvas"></canvas>
<div id="bgLayer"></div>
<div id="starsLayer"></div>
<div class="float-orb orb1"></div>
<div class="float-orb orb2"></div>
<div class="float-orb orb3"></div>
<div class="float-orb orb4"></div>

<!-- Teyvat horizon silhouette -->
<div id="horizon">
  <svg viewBox="0 0 1440 180" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
    <defs>
      <linearGradient id="mountainGrad" x1="0" y1="0" x2="0" y2="1">
        <stop offset="0%" stop-color="#0D1A40" stop-opacity=".7"/>
        <stop offset="100%" stop-color="#050A18"/>
      </linearGradient>
    </defs>
    <!-- Far mountains -->
    <path d="M0 180 L0 120 Q120 40 200 80 Q280 110 360 50 Q440 10 520 60 Q600 100 680 30 Q760 0 840 55 Q920 100 1000 40 Q1080 0 1160 60 Q1240 110 1320 50 L1440 80 L1440 180 Z" fill="url(#mountainGrad)" opacity=".8"/>
    <!-- Near mountains/trees -->
    <path d="M0 180 L0 160 Q80 130 140 155 Q200 170 260 140 Q320 120 380 150 Q440 165 500 145 Q560 130 620 155 Q680 170 740 148 Q800 130 860 155 Q920 168 980 145 Q1040 128 1100 150 Q1160 167 1220 148 Q1280 132 1340 158 L1440 155 L1440 180 Z" fill="rgba(5,10,24,1)"/>
    <!-- Stars in sky area -->
    <circle cx="200" cy="30" r="1.5" fill="rgba(255,255,200,.6)"/>
    <circle cx="500" cy="18" r="1" fill="rgba(255,255,255,.5)"/>
    <circle cx="850" cy="12" r="2" fill="rgba(255,230,150,.7)"/>
    <circle cx="1100" cy="25" r="1.5" fill="rgba(255,255,255,.4)"/>
    <circle cx="1350" cy="10" r="1" fill="rgba(200,200,255,.6)"/>
    <!-- Floating spirits -->
    <ellipse cx="300" cy="60" rx="4" ry="6" fill="rgba(78,205,196,.4)" opacity=".6"/>
    <ellipse cx="900" cy="45" rx="3" ry="5" fill="rgba(232,201,106,.4)" opacity=".5"/>
    <ellipse cx="1200" cy="70" rx="4" ry="6" fill="rgba(155,89,182,.4)" opacity=".6"/>
  </svg>
</div>

<div id="portal"></div>

<!-- TOP BAR -->
<div class="topbar">
  <span class="tb-logo">YOPY</span>
  <div class="tb-mid">
    <div class="tb-buddy-mini" id="tbBuddyMini">🌙</div>
    <span id="tbBuddyLabel">Choose your game</span>
  </div>
  <div class="tb-right">
    <div class="tb-score-pill">⭐ <span id="totalScore">0</span> pts</div>
    <a href="../character-selection/choose-character.php" class="tb-back">← Change Buddy</a>
  </div>
</div>

<!-- MAIN -->
<div id="main">

  <!-- BUDDY PANEL -->
  <div id="buddyPanel">
    <div class="panel-corner tl"></div>
    <div class="panel-corner tr"></div>
    <div class="panel-corner bl"></div>
    <div class="panel-corner br"></div>
    <div id="buddyBg"></div>
    <div id="buddyOrb"></div>

    <p class="buddy-rank-badge">Companion</p>
    <p class="buddy-name" id="bName">Loading…</p>
    <p class="buddy-element">✦ Spirit Guide ✦</p>

    <div id="buddyFaceWrap"><!-- SVG injected --></div>

    <div class="speech-bubble">
      <p class="bubble-text" id="bubbleText">Pick a game and let's go! I'm right here cheering for you 🌟</p>
    </div>

    <div class="buddy-stats">
      <div class="stat-row">
        <span class="stat-lbl">🎮 Played</span>
        <span class="stat-val" id="statPlayed">0</span>
      </div>
      <div class="stat-row">
        <span class="stat-lbl">⭐ Best</span>
        <span class="stat-val" id="statBest">—</span>
      </div>
      <div class="stat-row">
        <span class="stat-lbl">🔥 Streak</span>
        <span class="stat-val" id="statStreak">0</span>
      </div>
    </div>

    <a href="../character-selection/choose-character.php" class="change-btn">⟳ Change Buddy</a>
  </div>

  <div class="vdiv"></div>

  <!-- GAMES AREA -->
  <div id="gamesArea">
    <div class="games-header">
      <div class="games-title">
        <span>Ready to Play?</span>
        Choose a Game
      </div>
      <div class="total-stars"><span class="star-icon">⭐</span> <span id="starsCount">0</span> stars earned</div>
    </div>

    <div id="cardsGrid">

      <!-- ══ MEMORY MATCH ══ -->
      <div class="game-card"
           style="--gc:#818CF8;--gc-dark:#3730A3;--gc-rgb:129,140,248;--card-bg:linear-gradient(145deg,#0e0c2e 0%,#1e1b4b 60%,#0e0c2e 100%)"
           data-href="../games/memory_game.php" data-color-rgb="129,140,248">
        <div class="card-bg-solid"></div>
        <div class="card-rarity-bar"></div>
        <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
          <defs><pattern id="hexP" x="0" y="0" width="30" height="34" patternUnits="userSpaceOnUse">
            <polygon points="15,2 28,9 28,25 15,32 2,25 2,9" fill="none" stroke="#818CF8" stroke-width="1"/>
          </pattern></defs>
          <rect width="200" height="200" fill="url(#hexP)"/>
        </svg>
        <div class="card-shine"></div>
        <div class="card-badge"><div class="badge-dot"></div>Memory</div>
        <div class="card-stars">⭐⭐⭐</div>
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
            <text x="12" y="32" font-size="16" opacity=".7">✨</text>
            <text x="128" y="36" font-size="14" opacity=".6">⚡</text>
          </svg>
        </div>
        <div class="card-foot">
          <div class="card-divider"></div>
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="65"></div></div>
          <div class="skill-pills">
            <span class="spill">🧠 Memory</span><span class="spill">⚡ Pattern</span><span class="spill">👀 Focus</span>
          </div>
          <p class="card-game-name">Memory Match</p>
          <p class="card-game-desc">Flip cards and find matching pairs. Train your brain 🧠</p>
          <button class="play-btn" onclick="launchGame('../games/memory_game.php','#4338CA')">▶ Play Now</button>
        </div>
      </div>

      <!-- ══ SIMON SAYS ══ -->
      <div class="game-card"
           style="--gc:#4ADE80;--gc-dark:#166534;--gc-rgb:74,222,128;--card-bg:linear-gradient(145deg,#021209 0%,#052e16 60%,#021209 100%)"
           data-href="../games/simon_says.php" data-color-rgb="74,222,128">
        <div class="card-bg-solid"></div>
        <div class="card-rarity-bar"></div>
        <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
          <defs><pattern id="circP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
            <circle cx="20" cy="20" r="14" fill="none" stroke="#4ADE80" stroke-width="1"/>
            <circle cx="20" cy="20" r="7" fill="none" stroke="#4ADE80" stroke-width=".6" opacity=".5"/>
          </pattern></defs>
          <rect width="200" height="200" fill="url(#circP)"/>
        </svg>
        <div class="card-shine"></div>
        <div class="card-badge"><div class="badge-dot"></div>Sequence</div>
        <div class="card-stars">⭐⭐⭐</div>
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
            <text x="22" y="28" font-size="19" opacity="0.9">🎵</text>
          </svg>
        </div>
        <div class="card-foot">
          <div class="card-divider"></div>
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="50"></div></div>
          <div class="skill-pills">
            <span class="spill">🎲 Sequence</span><span class="spill">⚡ Reaction</span><span class="spill">👀 Focus</span>
          </div>
          <p class="card-game-name">Simon Says</p>
          <p class="card-game-desc">Watch the colour pattern and repeat it back 🌈</p>
          <button class="play-btn" onclick="launchGame('../games/simon_says.php','#166534')">▶ Play Now</button>
        </div>
      </div>

      <!-- ══ SUDOKU ══ -->
      <div class="game-card"
           style="--gc:#38BDF8;--gc-dark:#0c4a6e;--gc-rgb:56,189,248;--card-bg:linear-gradient(145deg,#020a18 0%,#0c2a4a 60%,#020a18 100%)"
           data-href="../games/sudoku_pro.php" data-color-rgb="56,189,248">
        <div class="card-bg-solid"></div>
        <div class="card-rarity-bar"></div>
        <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
          <defs><pattern id="gridP" x="0" y="0" width="33" height="33" patternUnits="userSpaceOnUse">
            <rect x="0" y="0" width="33" height="33" fill="none" stroke="#38BDF8" stroke-width=".7"/>
          </pattern></defs>
          <rect width="200" height="200" fill="url(#gridP)"/>
          <line x1="66" y1="0" x2="66" y2="200" stroke="#38BDF8" stroke-width="2" opacity=".6"/>
          <line x1="133" y1="0" x2="133" y2="200" stroke="#38BDF8" stroke-width="2" opacity=".6"/>
          <line x1="0" y1="66" x2="200" y2="66" stroke="#38BDF8" stroke-width="2" opacity=".6"/>
          <line x1="0" y1="133" x2="200" y2="133" stroke="#38BDF8" stroke-width="2" opacity=".6"/>
        </svg>
        <div class="card-shine"></div>
        <div class="card-badge"><div class="badge-dot"></div>Logic</div>
        <div class="card-stars">⭐⭐⭐</div>
        <div class="card-icon-area">
          <svg class="card-icon-svg" viewBox="0 0 160 160" xmlns="http://www.w3.org/2000/svg">
            <rect x="18" y="18" width="124" height="124" rx="10" fill="#0c2a4a" stroke="#38BDF8" stroke-width="2.5"/>
            <line x1="59" y1="18" x2="59" y2="142" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <line x1="101" y1="18" x2="101" y2="142" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <line x1="18" y1="59" x2="142" y2="59" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <line x1="18" y1="101" x2="142" y2="101" stroke="#38BDF8" stroke-width=".9" opacity=".4"/>
            <text x="31" y="50" font-family="monospace" font-weight="800" font-size="18" fill="#38BDF8">5</text>
            <text x="72" y="50" font-family="monospace" font-weight="800" font-size="18" fill="#fff" opacity=".4">3</text>
            <text x="113" y="50" font-family="monospace" font-weight="800" font-size="18" fill="#38BDF8">8</text>
            <text x="31" y="91" font-family="monospace" font-weight="800" font-size="18" fill="#fff" opacity=".4">1</text>
            <text x="72" y="91" font-family="monospace" font-weight="800" font-size="18" fill="#38BDF8">7</text>
            <text x="113" y="91" font-family="monospace" font-weight="800" font-size="18" fill="#fff" opacity=".4">2</text>
            <text x="31" y="133" font-family="monospace" font-weight="800" font-size="18" fill="#38BDF8">4</text>
            <text x="72" y="133" font-family="monospace" font-weight="800" font-size="18" fill="#fff" opacity=".4">9</text>
            <text x="113" y="133" font-family="monospace" font-weight="800" font-size="18" fill="#38BDF8">6</text>
          </svg>
        </div>
        <div class="card-foot">
          <div class="card-divider"></div>
          <div class="mini-prog"><div class="mini-prog-fill" data-fill="40"></div></div>
          <div class="skill-pills">
            <span class="spill">🧠 Logic</span><span class="spill">⚡ Deduction</span><span class="spill">👀 Focus</span>
          </div>
          <p class="card-game-name">Sudoku</p>
          <p class="card-game-desc">Fill the grid — every row, column and box 1–9 🎯</p>
          <button class="play-btn" onclick="launchGame('../games/sudoku_pro.php','#0c4a6e')">▶ Play Now</button>
        </div>
      </div>

      <!-- ══ TIC-TAC-TOE ══ -->
      <div class="game-card"
       style="--gc:#F472B6;--gc-dark:#831843;--card-bg:linear-gradient(145deg,#1a0514 0%,#3b0a28 60%,#1a0514 100%)"
       data-href="../games/tic_tac_toe.php"
       data-color-rgb="244,114,182">

    <div class="card-bg-solid"></div>
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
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
    <div class="card-rarity-bar"></div>
    <svg class="card-pattern" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
      <defs><pattern id="synP" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
        <circle cx="20" cy="20" r="1.5" fill="#4AACFF" opacity=".2"/>
      </pattern></defs>
      <rect width="200" height="200" fill="url(#synP)"/>
    </svg>

    <div class="card-shine"></div>
    <div class="card-badge"><div class="badge-dot"></div>reaction</div>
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
        <span class="spill">timing</span>
        <span class="spill">reaction</span>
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
    <div class="card-rarity-bar"></div>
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

<script>
  // ══════════════════════════════════════════
  //  BUDDY DATA (preserved from original)
  // ══════════════════════════════════════════
  const BUDDY_SVGS = {
joy:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="30" rx="46" ry="24" fill="#38BDF8"/>
<polygon points="70,20 80,2 93,22" fill="#38BDF8"/>
<polygon points="90,16 102,0 112,20" fill="#60CAFF"/>
<polygon points="50,26 58,6 72,26" fill="#29A8E0"/>
<polygon points="110,22 118,4 130,26" fill="#60CAFF"/>
<ellipse cx="90" cy="120" rx="62" ry="66" fill="#FDE68A"/>
<ellipse cx="40" cy="134" rx="20" ry="12" fill="rgba(251,146,60,.3)"/>
<ellipse cx="140" cy="134" rx="20" ry="12" fill="rgba(251,146,60,.3)"/>
<ellipse cx="66" cy="112" rx="20" ry="22" fill="white" class="eb"/>
<circle cx="66" cy="115" r="13" fill="#38BDF8" class="eb"/>
<circle cx="66" cy="115" r="7.5" fill="#1E3A5F" class="eb"/>
<circle cx="70" cy="110" r="3.5" fill="white" class="eb"/>
<ellipse cx="114" cy="112" rx="20" ry="22" fill="white" class="eb eb2"/>
<circle cx="114" cy="115" r="13" fill="#38BDF8" class="eb eb2"/>
<circle cx="114" cy="115" r="7.5" fill="#1E3A5F" class="eb eb2"/>
<circle cx="118" cy="110" r="3.5" fill="white" class="eb eb2"/>
<circle cx="90" cy="126" r="5" fill="rgba(180,100,20,.2)"/>
<path d="M52 148 Q90 180 128 148" stroke="#B45309" stroke-width="6" fill="none" stroke-linecap="round"/>
<rect x="74" y="148" width="13" height="12" rx="3.5" fill="white"/>
<rect x="90" y="148" width="13" height="12" rx="3.5" fill="white"/>
<rect x="106" y="148" width="10" height="12" rx="3.5" fill="white"/>
</g><text x="8" y="44" font-size="22" opacity=".8">&#11088;</text><text x="148" y="38" font-size="18" opacity=".7">&#10024;</text></svg>`,
sadness:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="46" rx="54" ry="38" fill="#2563EB"/>
<ellipse cx="50" cy="72" rx="18" ry="32" fill="#1D4ED8"/>
<ellipse cx="90" cy="126" rx="52" ry="60" fill="#93C5FD"/>
<circle cx="66" cy="118" r="24" fill="none" stroke="#1E3A8A" stroke-width="6"/>
<circle cx="114" cy="118" r="24" fill="none" stroke="#1E3A8A" stroke-width="6"/>
<line x1="42" y1="110" x2="36" y2="106" stroke="#1E3A8A" stroke-width="4.5"/>
<line x1="138" y1="110" x2="144" y2="106" stroke="#1E3A8A" stroke-width="4.5"/>
<ellipse cx="66" cy="118" rx="15" ry="18" fill="white" class="eb"/>
<circle cx="66" cy="121" r="11" fill="#2563EB" class="eb"/>
<circle cx="66" cy="121" r="6" fill="#1E3A8A" class="eb"/>
<circle cx="70" cy="116" r="3" fill="white" class="eb"/>
<ellipse cx="114" cy="118" rx="15" ry="18" fill="white" class="eb eb2"/>
<circle cx="114" cy="121" r="11" fill="#2563EB" class="eb eb2"/>
<circle cx="114" cy="121" r="6" fill="#1E3A8A" class="eb eb2"/>
<circle cx="118" cy="116" r="3" fill="white" class="eb eb2"/>
<path d="M48 94 Q66 102 84 94" stroke="#1E3A8A" stroke-width="4.5" fill="none" stroke-linecap="round"/>
<path d="M96 94 Q114 102 132 94" stroke="#1E3A8A" stroke-width="4.5" fill="none" stroke-linecap="round"/>
<path d="M60 156 Q90 144 120 156" stroke="#1D4ED8" stroke-width="5" fill="none" stroke-linecap="round"/>
<ellipse cx="60" cy="178" rx="5.5" ry="9" fill="#BFDBFE" opacity=".9"/>
<circle cx="60" cy="170" r="5.5" fill="#BFDBFE" opacity=".9"/>
<ellipse cx="120" cy="180" rx="4.5" ry="7" fill="#BFDBFE" opacity=".65"/>
<circle cx="120" cy="174" r="4.5" fill="#BFDBFE" opacity=".65"/>
</g></svg>`,
anger:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg">
<g style="animation:headShake 1.8s ease-in-out infinite">
<path d="M72 46 Q62 22 76 12 Q80 28 83 22 Q86 10 92 16 Q90 30 96 24 Q100 10 108 18 Q104 34 96 40Z" fill="#FB923C"/>
<path d="M76 46 Q68 26 78 16 Q82 30 85 24 Q88 12 94 18 Q92 32 98 26 Q102 14 108 22 Q104 34 96 40Z" fill="#FCD34D"/>
<rect x="20" y="52" width="140" height="120" rx="20" fill="#DC2626"/>
<rect x="20" y="104" width="140" height="4" fill="rgba(0,0,0,.1)"/>
<rect x="20" y="120" width="140" height="4" fill="rgba(0,0,0,.1)"/>
<rect x="20" y="148" width="140" height="24" rx="20" fill="rgba(0,0,0,.12)"/>
<polygon points="24,76 66,98 66,106 24,82" fill="#7F1D1D"/>
<polygon points="156,76 114,98 114,106 156,82" fill="#7F1D1D"/>
<ellipse cx="60" cy="114" rx="20" ry="16" fill="white" class="eb"/>
<circle cx="60" cy="114" r="11" fill="#7F1D1D" class="eb"/>
<circle cx="63" cy="110" r="5" fill="white" class="eb"/>
<ellipse cx="120" cy="114" rx="20" ry="16" fill="white" class="eb eb2"/>
<circle cx="120" cy="114" r="11" fill="#7F1D1D" class="eb eb2"/>
<circle cx="123" cy="110" r="5" fill="white" class="eb eb2"/>
<rect x="46" y="144" width="88" height="22" rx="10" fill="#7F1D1D"/>
<rect x="48" y="144" width="14" height="22" fill="white"/>
<rect x="64" y="144" width="14" height="22" fill="white"/>
<rect x="80" y="144" width="14" height="22" fill="white"/>
<rect x="96" y="144" width="14" height="22" fill="white"/>
<rect x="112" y="144" width="10" height="22" fill="white"/>
<path d="M26 64 Q20 52 26 38" stroke="#FB923C" stroke-width="4" fill="none" stroke-linecap="round"/>
<path d="M154 64 Q160 52 154 38" stroke="#FB923C" stroke-width="4" fill="none" stroke-linecap="round"/>
</g></svg>`,
disgust:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="34" rx="54" ry="30" fill="#15803D"/>
<ellipse cx="56" cy="58" rx="18" ry="32" fill="#166534"/>
<ellipse cx="124" cy="58" rx="18" ry="32" fill="#166534"/>
<rect x="62" y="186" width="56" height="14" rx="7" fill="#C026D3" opacity=".72"/>
<ellipse cx="90" cy="120" rx="56" ry="62" fill="#4ADE80"/>
<line x1="52" y1="84" x2="42" y2="70" stroke="#14532D" stroke-width="4" stroke-linecap="round"/>
<line x1="64" y1="78" x2="57" y2="63" stroke="#14532D" stroke-width="4" stroke-linecap="round"/>
<line x1="76" y1="75" x2="73" y2="60" stroke="#14532D" stroke-width="4" stroke-linecap="round"/>
<line x1="128" y1="84" x2="138" y2="70" stroke="#14532D" stroke-width="4" stroke-linecap="round"/>
<line x1="116" y1="78" x2="123" y2="63" stroke="#14532D" stroke-width="4" stroke-linecap="round"/>
<line x1="104" y1="75" x2="107" y2="60" stroke="#14532D" stroke-width="4" stroke-linecap="round"/>
<ellipse cx="64" cy="108" rx="22" ry="18" fill="white" class="eb"/>
<circle cx="64" cy="108" r="13" fill="#15803D" class="eb"/>
<circle cx="64" cy="108" r="7" fill="#052e16" class="eb"/>
<circle cx="68" cy="103" r="4" fill="white" class="eb"/>
<ellipse cx="116" cy="108" rx="22" ry="18" fill="white" class="eb eb2"/>
<circle cx="116" cy="108" r="13" fill="#15803D" class="eb eb2"/>
<circle cx="116" cy="108" r="7" fill="#052e16" class="eb eb2"/>
<circle cx="120" cy="103" r="4" fill="white" class="eb eb2"/>
<path d="M46 90 Q64 82 82 90" stroke="#14532D" stroke-width="5" fill="none" stroke-linecap="round"/>
<path d="M98 90 Q116 82 134 90" stroke="#14532D" stroke-width="5" fill="none" stroke-linecap="round"/>
<path d="M56 148 Q74 138 90 142 Q106 138 124 148" stroke="#14532D" stroke-width="5" fill="none" stroke-linecap="round"/>
<path d="M66 160 Q90 152 114 160" stroke="#14532D" stroke-width="4" fill="none" stroke-linecap="round"/>
</g></svg>`,
fear:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg">
<g style="animation:tremor .3s ease-in-out infinite alternate">
<line x1="90" y1="4" x2="90" y2="30" stroke="#7E22CE" stroke-width="4.5" stroke-linecap="round"/>
<ellipse cx="90" cy="2" rx="7" ry="10" fill="#A855F7" opacity=".7"/>
<path d="M90 30 Q102 20 114 30 Q126 40 138 28" stroke="#7E22CE" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<ellipse cx="90" cy="126" rx="48" ry="72" fill="#D8B4FE"/>
<ellipse cx="60" cy="106" rx="26" ry="30" fill="white" class="eb"/>
<circle cx="60" cy="110" r="18" fill="#7E22CE" class="eb"/>
<circle cx="60" cy="110" r="9" fill="#1A0533" class="eb"/>
<circle cx="65" cy="103" r="5.5" fill="white" class="eb"/>
<ellipse cx="120" cy="106" rx="26" ry="30" fill="white" class="eb eb2"/>
<circle cx="120" cy="110" r="18" fill="#7E22CE" class="eb eb2"/>
<circle cx="120" cy="110" r="9" fill="#1A0533" class="eb eb2"/>
<circle cx="125" cy="103" r="5.5" fill="white" class="eb eb2"/>
<path d="M40 76 Q60 66 80 76" stroke="#4C1D95" stroke-width="5" fill="none" stroke-linecap="round"/>
<path d="M100 76 Q120 66 140 76" stroke="#4C1D95" stroke-width="5" fill="none" stroke-linecap="round"/>
<ellipse cx="90" cy="164" rx="18" ry="14" fill="#4C1D95"/>
<ellipse cx="90" cy="162" rx="12" ry="10" fill="#1A0533"/>
<path d="M34 122 Q27 128 34 134" stroke="rgba(126,34,206,.5)" stroke-width="3.5" fill="none" stroke-linecap="round"/>
<path d="M146 122 Q153 128 146 134" stroke="rgba(126,34,206,.5)" stroke-width="3.5" fill="none" stroke-linecap="round"/>
</g></svg>`,
anxiety:`<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="38" rx="58" ry="32" fill="#EA580C"/>
<path d="M32 38 Q24 14 36 8 Q38 24 46 19 Q40 4 54 1 Q56 18 66 14 Q62 0 76 2 Q80 18 86 14 Q86 0 98 4 Q96 18 104 14 Q106 2 116 8 Q112 22 122 18 Q124 4 134 10 Q130 26 140 22Z" fill="#C2410C"/>
<ellipse cx="90" cy="128" rx="58" ry="70" fill="#FDBA74"/>
<ellipse cx="46" cy="142" rx="18" ry="10" fill="rgba(239,68,68,.2)"/>
<ellipse cx="134" cy="142" rx="18" ry="10" fill="rgba(239,68,68,.2)"/>
<circle cx="64" cy="118" r="20" fill="white" class="eb"/>
<path d="M64 118 m14 0 a14 14 0 1 1-28 0 a14 14 0 1 1 28 0" fill="none" stroke="#431407" stroke-width="3.5" class="eb"/>
<path d="M64 118 m8 0 a8 8 0 1 1-16 0 a8 8 0 1 1 16 0" fill="none" stroke="#431407" stroke-width="3" class="eb"/>
<path d="M64 118 m4 0 a4 4 0 1 1-8 0 a4 4 0 1 1 8 0" fill="none" stroke="#431407" stroke-width="2.5" class="eb"/>
<circle cx="64" cy="118" r="2" fill="#431407" class="eb"/>
<circle cx="68" cy="112" r="3.5" fill="white" class="eb"/>
<circle cx="116" cy="118" r="20" fill="white" class="eb eb2"/>
<path d="M116 118 m14 0 a14 14 0 1 1-28 0 a14 14 0 1 1 28 0" fill="none" stroke="#431407" stroke-width="3.5" class="eb eb2"/>
<path d="M116 118 m8 0 a8 8 0 1 1-16 0 a8 8 0 1 1 16 0" fill="none" stroke="#431407" stroke-width="3" class="eb eb2"/>
<path d="M116 118 m4 0 a4 4 0 1 1-8 0 a4 4 0 1 1 8 0" fill="none" stroke="#431407" stroke-width="2.5" class="eb eb2"/>
<circle cx="116" cy="118" r="2" fill="#431407" class="eb eb2"/>
<circle cx="120" cy="112" r="3.5" fill="white" class="eb eb2"/>
<path d="M46 98 Q64 106 82 98" stroke="#92400E" stroke-width="5" fill="none" stroke-linecap="round"/>
<path d="M98 98 Q116 106 134 98" stroke="#92400E" stroke-width="5" fill="none" stroke-linecap="round"/>
<path d="M48 156 Q68 166 90 156 Q112 166 132 156" stroke="#92400E" stroke-width="5" fill="none" stroke-linecap="round"/>
<ellipse cx="152" cy="92" rx="6" ry="9" fill="#FEF9C3" opacity=".85"/>
<circle cx="152" cy="84" r="6" fill="#FEF9C3" opacity=".85"/>
</g></svg>`
};

  const BUDDY_META = {
    joy:{color:'#E8C96A',rgb:'232,201,106',orb:'rgba(251,191,36,.18)',bubble:'Pick a game! I\'ll cheer for every star you earn ⭐',element:'⭐ Joy Spirit'},
    sadness:{color:'#60A5FA',rgb:'96,165,250',orb:'rgba(96,165,250,.15)',bubble:'It\'s okay if it\'s hard. Just try your best 💧',element:'💧 Water Spirit'},
    anger:{color:'#F87171',rgb:'248,113,113',orb:'rgba(248,113,113,.15)',bubble:'Let\'s crush these games! Give it everything 🔥',element:'🔥 Fire Spirit'},
    disgust:{color:'#4ADE80',rgb:'74,222,128',orb:'rgba(74,222,128,.13)',bubble:'Only the best scores, obviously. Now impress them 💚',element:'🌿 Nature Spirit'},
    fear:{color:'#C084FC',rgb:'192,132,252',orb:'rgba(192,132,252,.15)',bubble:'Y-you can do it! I\'ll be right here... 👀',element:'🌙 Void Spirit'},
    anxiety:{color:'#FB923C',rgb:'251,146,60',orb:'rgba(251,146,60,.16)',bubble:'Did you check the rules? Okay now play! 🌀',element:'⚡ Storm Spirit'}
  };

  function initBuddy() {
    let buddy = null;
    try { const raw = sessionStorage.getItem('chosen_character'); if(raw) buddy = JSON.parse(raw); } catch(e){}
    if(!buddy || !BUDDY_SVGS[buddy.id]) buddy = {id:'joy', name:'Joy'};
    const meta = BUDDY_META[buddy.id];
    document.documentElement.style.setProperty('--buddy-color', meta.color);
    document.documentElement.style.setProperty('--buddy-rgb', meta.rgb);
    document.getElementById('tbBuddyMini').style.setProperty('--buddy-color', meta.color);
    document.getElementById('tbBuddyMini').innerHTML = meta.element.split(' ')[0];
    document.getElementById('tbBuddyLabel').textContent = buddy.name + ' is ready!';
    document.getElementById('bName').textContent = buddy.name;
    document.getElementById('bubbleText').innerHTML = meta.bubble;
    document.querySelector('.buddy-element').textContent = meta.element;
    document.getElementById('buddyFaceWrap').innerHTML = BUDDY_SVGS[buddy.id];
    document.getElementById('buddyOrb').style.background = meta.orb.replace(/\.[\d]+\)/, '1)');
    document.getElementById('buddyOrb').style.opacity = '.45';
    document.getElementById('buddyBg').style.background =
      `radial-gradient(ellipse 120% 80% at 50% 100%, rgba(${meta.rgb},.1), transparent 65%)`;
    const played = parseInt(sessionStorage.getItem('gamesPlayed') || '0');
    document.getElementById('statPlayed').textContent = played;
    document.getElementById('statBest').textContent = sessionStorage.getItem('bestScore') || '—';
    document.getElementById('statStreak').textContent = parseInt(sessionStorage.getItem('streak') || '0');
    document.getElementById('totalScore').textContent = sessionStorage.getItem('totalScore') || '0';
    document.getElementById('starsCount').textContent = sessionStorage.getItem('starsCount') || '0';
  }

  // ══════════════════════════════════════════
  //  PARTICLE CANVAS
  // ══════════════════════════════════════════
  const cvs = document.getElementById('particleCanvas');
  const ctx = cvs.getContext('2d');
  function resizeCvs() { cvs.width = innerWidth; cvs.height = innerHeight; }
  resizeCvs(); window.addEventListener('resize', resizeCvs);

  // Mix of round particles + diamond particles (Genshin element spirits)
  const PARTICLES = Array.from({length:70}, (_, i) => ({
    x: Math.random() * innerWidth, y: Math.random() * innerHeight,
    r: Math.random() * 2.2 + .3,
    vx: (Math.random()-.5) * .3, vy: (Math.random()-.5) * .25,
    a: Math.random() * .5 + .05,
    type: Math.random() > .7 ? 'diamond' : 'circle',
    hue: Math.random() > .5 ? [232,201,106] : (Math.random() > .5 ? [78,205,196] : [180,140,255])
  }));
  (function animate() {
    requestAnimationFrame(animate);
    ctx.clearRect(0, 0, cvs.width, cvs.height);
    PARTICLES.forEach(p => {
      p.x += p.vx; p.y += p.vy;
      if(p.x < 0) p.x = cvs.width; if(p.x > cvs.width) p.x = 0;
      if(p.y < 0) p.y = cvs.height; if(p.y > cvs.height) p.y = 0;
      ctx.save();
      ctx.globalAlpha = p.a;
      if(p.type === 'diamond') {
        ctx.translate(p.x, p.y); ctx.rotate(Math.PI/4);
        ctx.fillStyle = `rgb(${p.hue.join(',')})`;
        ctx.fillRect(-p.r, -p.r, p.r*2, p.r*2);
      } else {
        ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
        ctx.fillStyle = `rgb(${p.hue.join(',')})`;
        ctx.fill();
      }
      ctx.restore();
    });
  })();

  // ══════════════════════════════════════════
  //  PROGRESS BARS
  // ══════════════════════════════════════════
  function animateBars() {
    document.querySelectorAll('.mini-prog-fill').forEach(el => {
      const t = parseInt(el.dataset.fill || '0');
      setTimeout(() => el.style.width = t + '%', 800);
    });
  }

  // ══════════════════════════════════════════
  //  PORTAL LAUNCH
  // ══════════════════════════════════════════
  function launchGame(href, color) {
    const portal = document.getElementById('portal');
    portal.style.background = `radial-gradient(circle, ${color} 0%, #050A18 70%)`;
    portal.style.transition = 'none';
    portal.style.clipPath = 'circle(0% at 50% 50%)';
    void portal.offsetWidth;
    portal.style.transition = 'clip-path .85s cubic-bezier(.4,0,.18,1)';
    portal.style.clipPath = 'circle(150% at 50% 50%)';
    setTimeout(() => window.location.href = href, 960);
  }

  // ══════════════════════════════════════════
  //  GSAP ANIMATIONS
  // ══════════════════════════════════════════
  window.addEventListener('DOMContentLoaded', () => {
    initBuddy();

    const tl = gsap.timeline();

    // Loader sequence
    tl.to('.loader-logo', { opacity:1, y:0, duration:.8, ease:'power3.out' })
      .to('.loader-text', { opacity:1, duration:.4 }, '-=.3')
      .to('#loaderBar', { width:'100%', duration:1.2, ease:'power2.inOut' }, '-=.4')
      .to('#loader', {
        opacity:0, duration:.6, ease:'power2.in', delay:.2,
        onComplete: () => { document.getElementById('loader').style.display = 'none'; startMainAnims(); }
      });
  });

  function startMainAnims() {
    // Topbar entrance
    gsap.from('.topbar', { y:-80, opacity:0, duration:.8, ease:'power3.out' });

    // Buddy panel elements stagger
    gsap.from('#buddyPanel .buddy-rank-badge', { opacity:0, x:-30, duration:.7, ease:'back.out(1.7)', delay:.2 });
    gsap.from('.buddy-name', { opacity:0, x:-20, duration:.7, ease:'power3.out', delay:.3 });
    gsap.from('.buddy-element', { opacity:0, duration:.5, delay:.4 });
    gsap.from('#buddyFaceWrap', { opacity:0, scale:.5, rotation:-10, duration:.9, ease:'back.out(2)', delay:.5 });
    gsap.from('.speech-bubble', { opacity:0, y:20, duration:.6, ease:'power3.out', delay:.8 });
    gsap.from('.stat-row', { opacity:0, x:-20, stagger:.1, duration:.5, ease:'power2.out', delay:1 });
    gsap.from('.change-btn', { opacity:0, y:10, duration:.5, delay:1.4 });

    // Games header
    gsap.from('.games-title', { opacity:0, y:-20, duration:.7, ease:'power3.out', delay:.4 });
    gsap.from('.total-stars', { opacity:0, scale:.8, duration:.6, ease:'back.out(2)', delay:.6 });

    // Cards staggered entrance
    gsap.to('.game-card', {
      opacity:1, y:0, scale:1,
      stagger:{ amount:.6, from:'start' },
      duration:.7, ease:'back.out(1.5)', delay:.5,
      onComplete: animateBars
    });

    // Panel corners draw-in
    gsap.from('.panel-corner', {
      opacity:0, scale:0, stagger:.1, duration:.4, ease:'back.out(2)', delay:.3
    });

    // Floating orb gentle pulse
    gsap.to('.float-orb', {
      opacity:.22, scale:1.08,
      duration:4, ease:'sine.inOut',
      yoyo:true, repeat:-1, stagger:.8
    });

    // Horizon silhouette fade-in
    gsap.from('#horizon', { opacity:0, y:30, duration:1.2, ease:'power2.out', delay:.3 });

    // Stars layer twinkle
    gsap.to('#starsLayer', {
      opacity:.85, duration:2, ease:'sine.inOut',
      yoyo:true, repeat:-1
    });

    // Card hover GSAP enhancement
    document.querySelectorAll('.game-card').forEach(card => {
      card.addEventListener('mouseenter', () => {
        gsap.to(card.querySelector('.card-icon-svg'), {
          y:-6, scale:1.06, duration:.3, ease:'power2.out'
        });
        gsap.to(card.querySelector('.card-rarity-bar'), {
          scaleX:1.02, duration:.4, ease:'power2.out', transformOrigin:'left'
        });
      });
      card.addEventListener('mouseleave', () => {
        gsap.to(card.querySelector('.card-icon-svg'), {
          y:0, scale:1, duration:.4, ease:'back.out(1.5)'
        });
      });
      card.addEventListener('click', () => {
        const href = card.dataset.href;
        const rgb = card.dataset.colorRgb || '232,201,106';
        if(href) launchGame(href, `rgba(${rgb},0.9)`);
      });
    });

    // Topbar logo shimmer
    gsap.to('.tb-logo', {
      filter:'brightness(1.3)', duration:2, ease:'sine.inOut',
      yoyo:true, repeat:-1
    });
  }

  // Eye blink / breathe keyframes
  const style = document.createElement('style');
  style.textContent = `
    @keyframes bounce { from{transform:translateY(0)} to{transform:translateY(-6px)} }
    @keyframes headShake { 0%,100%{transform:rotate(0)} 20%{transform:rotate(-3deg)} 40%{transform:rotate(3deg)} 60%{transform:rotate(-2deg)} 80%{transform:rotate(2deg)} }
    @keyframes blink { 0%,92%,100%{transform:scaleY(1)} 95%{transform:scaleY(.05)} }
    @keyframes breathe { 0%,100%{transform:scaleX(1)} 50%{transform:scaleX(1.03)} }
    @keyframes tremor { 0%,100%{transform:translate(-3px,-2px) rotate(-1deg)} 50%{transform:translate(3px,2px) rotate(1deg)} }
    .eb { transform-origin:center; animation:blink 4s ease-in-out infinite; }
    .eb2 { animation-delay:-1.6s; }
    .breathe { transform-origin:50% 80%; animation:breathe 3s ease-in-out infinite; }
  `;
  document.head.appendChild(style);
</script>
</body>
</html>