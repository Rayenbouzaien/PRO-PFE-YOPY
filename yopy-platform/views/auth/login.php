<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$basePath = $basePath ?? preg_replace('#/views/auth$#', '', $scriptDir);
if ($basePath === '/') {
  $basePath = '';
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$email = $_SESSION['old_email'] ?? '';
$error = $_SESSION['login_error'] ?? '';
$success = $_SESSION['login_success'] ?? '';
unset($_SESSION['old_email'], $_SESSION['login_error'], $_SESSION['login_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — YOPY</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,700;0,9..144,900;1,9..144,300&family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<style>
/* ──────────────────────────────────────
   TOKENS — shared with register page
────────────────────────────────────── */
:root {
  --font-display: 'Fraunces', serif;
  --font-body:    'Outfit', sans-serif;
  --violet-light: #d8b4fe;
  --violet:       #8b5cf6;
  --violet-deep:  #5b21b6;
  --magenta:      #ec4899;
  --cyan:         #22d3ee;
  --gold:         #ffb703;
  --lavender:     #c4b5fd;
  --white-soft:   rgba(255,255,255,0.55);
  --bg-void:      #040111;
  --ink-2:        #0a0820;
  --line:         rgba(255,255,255,.10);
  --ease-out:     cubic-bezier(.22,1,.36,1);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:var(--font-body);background:var(--bg-void);color:#fff;overflow:hidden}
a{text-decoration:none}button{cursor:pointer}

/* ──────────────────────────────────────
   CUSTOM CURSOR
────────────────────────────────────── */
body{cursor:none}
#cur{
  position:fixed;width:9px;height:9px;border-radius:50%;
  background:var(--violet);pointer-events:none;z-index:9999;
  transform:translate(-50%,-50%);mix-blend-mode:difference;
}
#cur-ring{
  position:fixed;width:32px;height:32px;border-radius:50%;
  border:1px solid var(--violet);pointer-events:none;z-index:9998;
  transform:translate(-50%,-50%);opacity:.45;
  transition:width .3s var(--ease-out),height .3s var(--ease-out),opacity .2s;
}

/* ──────────────────────────────────────
   SHELL — mirror of register (form RIGHT)
────────────────────────────────────── */
.shell{
  display:grid;
  grid-template-columns:56% 44%;
  height:100vh;
  position:relative;z-index:1;
  /* removed overflow:hidden — each panel manages its own overflow */
}

/* ──────────────────────────────────────
   LEFT — ORB PANEL (Three.js)
────────────────────────────────────── */
.orb-panel{
  position:relative;overflow:hidden;
  background:linear-gradient(155deg,#0d0424 0%,#040111 55%,#0d0424 100%);
  display:flex;flex-direction:column;
  justify-content:space-between;
  padding:52px 44px;
}

/* noise grain */
.orb-panel::before{
  content:'';position:absolute;inset:0;z-index:0;pointer-events:none;
  opacity:.032;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  background-size:180px;
}

/* nebula glow layers */
.orb-panel::after{
  content:'';position:absolute;right:0;top:8%;bottom:8%;width:1px;
  background:linear-gradient(to bottom,transparent,rgba(139,92,246,.25) 30%,rgba(139,92,246,.25) 70%,transparent);
  z-index:20;
}

/* nebula radial gradients (decorative, behind canvas) */
.nebula{
  position:absolute;inset:0;z-index:1;pointer-events:none;
  background:
    radial-gradient(ellipse 80% 60% at 60% 40%, rgba(91,33,182,.50) 0%, transparent 62%),
    radial-gradient(ellipse 55% 45% at 20% 80%, rgba(236,72,153,.28) 0%, transparent 58%),
    radial-gradient(ellipse 45% 38% at 85% 70%, rgba(34,211,238,.18) 0%, transparent 55%);
  animation:nebulaShift 20s ease-in-out infinite alternate;
}
@keyframes nebulaShift{
  0%  {filter:hue-rotate(0deg)   brightness(1)}
  50% {filter:hue-rotate(18deg)  brightness(1.10)}
  100%{filter:hue-rotate(-12deg) brightness(0.93)}
}

/* Three.js canvas fills the panel */
#canvas-container{
  position:absolute;inset:0;z-index:2;
}

/* ── Top brand ── */
.orb-top{
  position:relative;z-index:10;
  opacity:0;animation:fadeUp .8s var(--ease-out) .1s forwards;
}
.brand{
  font-family:var(--font-display);font-size:22px;font-weight:900;
  letter-spacing:.22em;text-transform:uppercase;
  background:linear-gradient(90deg,var(--lavender),var(--cyan));
  background-size:200% auto;
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  animation:shine 5s linear infinite;
}
@keyframes shine{to{background-position:260% center}}

/* ── Bottom headline ── */
.orb-bot{
  position:relative;z-index:10;
}
.orb-headline{
  font-family:var(--font-display);
  font-size:clamp(30px,3.2vw,46px);font-weight:900;line-height:1.14;
  color:#fff;margin-bottom:14px;
  opacity:0;animation:fadeUp .8s var(--ease-out) .25s forwards;
}
.orb-headline em{
  font-style:italic;
  background:linear-gradient(130deg,var(--violet-light),var(--magenta));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.orb-sub{
  font-size:13.5px;font-weight:300;line-height:1.75;
  color:var(--white-soft);max-width:295px;
  opacity:0;animation:fadeUp .8s var(--ease-out) .40s forwards;
}
.orb-pills{
  display:flex;gap:8px;margin-top:22px;flex-wrap:wrap;
  opacity:0;animation:fadeUp .8s var(--ease-out) .55s forwards;
}
.orb-pill{
  font-size:11px;font-weight:500;letter-spacing:.05em;
  padding:5px 13px;border-radius:99px;
  border:1px solid rgba(167,139,250,.25);
  color:var(--lavender);background:rgba(139,92,246,.08);
}

/* ──────────────────────────────────────
   RIGHT — FORM PANEL
────────────────────────────────────── */
.fp{
  background:
    radial-gradient(ellipse 70% 55% at 20% 20%, rgba(91,33,182,.28) 0%, transparent 60%),
    radial-gradient(ellipse 50% 40% at 80% 85%, rgba(236,72,153,.16) 0%, transparent 55%),
    var(--ink-2);
  display:flex;flex-direction:column;justify-content:center;
  padding:48px 8% 48px 7%;
  overflow-y:auto;scrollbar-width:none;
  position:relative;        /* stacking context for form content */
}
.fp::-webkit-scrollbar{display:none}
/* Whole inner form fades in as one reliable unit */
.fi{
  max-width:390px;width:100%;
  opacity:0;
  animation:fadeUp .75s var(--ease-out) .15s both;
}

/* ── Form header ── */
.eyebrow{
  font-size:11px;font-weight:600;letter-spacing:.16em;
  text-transform:uppercase;color:var(--lavender);margin-bottom:10px;
}
.form-title{
  font-family:var(--font-display);
  font-size:clamp(26px,2.8vw,38px);font-weight:900;line-height:1.18;
  color:#fff;margin-bottom:6px;
}
.form-title span{
  font-style:italic;
  background:linear-gradient(130deg,var(--violet-light),var(--magenta),var(--gold));
  background-size:260% auto;
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  animation:shine 5s linear infinite;
}
.form-sub{
  font-size:13.5px;font-weight:300;color:var(--white-soft);
  margin-bottom:36px;
}

/* ── Error box ── */
.error-box{
  background:rgba(208,0,0,.13);border:1px solid rgba(208,0,0,.38);
  border-radius:12px;padding:12px 16px;font-size:13px;color:#fca5a5;
  margin-bottom:22px;display:flex;align-items:center;gap:8px;
}
.error-box::before{content:'⚠'}

.success-box{
  background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.35);
  border-radius:12px;padding:12px 16px;font-size:13px;color:#6ee7b7;
  margin-bottom:22px;display:flex;align-items:center;gap:8px;
}
.success-box::before{content:'✔'}

/* ── Fields — underline style matching register ── */
.fields{display:flex;flex-direction:column}

.field{
  position:relative;margin-bottom:28px;
}
.field:nth-child(1){ animation:fieldSlide .5s var(--ease-out) .35s both }
.field:nth-child(2){ animation:fieldSlide .5s var(--ease-out) .45s both }

@keyframes fieldSlide{
  from{opacity:0;transform:translateX(-10px)}
  to  {opacity:1;transform:translateX(0)}
}

.field label{
  display:block;font-size:10.5px;font-weight:600;letter-spacing:.13em;
  text-transform:uppercase;color:rgba(255,255,255,.35);
  margin-bottom:9px;transition:color .3s;
}
.field:focus-within label{color:var(--lavender)}

.field input{
  width:100%;background:transparent;border:none;
  border-bottom:1px solid var(--line);
  padding:6px 40px 12px 2px;
  font-family:var(--font-body);font-size:15px;font-weight:400;
  color:#fff;outline:none;transition:border-color .3s;
}
.field input::placeholder{color:rgba(255,255,255,.15)}

/* animated underline sweep */
.fline{
  position:absolute;bottom:0;left:0;right:0;height:1px;
  background:linear-gradient(90deg,var(--violet),var(--magenta),var(--cyan));
  transform:scaleX(0);transform-origin:left;
  transition:transform .4s var(--ease-out);pointer-events:none;
}
.field:focus-within .fline{transform:scaleX(1)}

/* field icons */
.fic{
  position:absolute;right:4px;bottom:13px;
  color:rgba(255,255,255,.18);pointer-events:none;transition:color .3s;
}
.field:focus-within .fic{color:var(--lavender)}

/* eye toggle */
.eye-btn{
  position:absolute;right:0;bottom:7px;
  background:none;border:none;padding:5px;
  color:rgba(255,255,255,.22);display:flex;
  align-items:center;transition:color .25s;
}
.eye-btn:hover{color:var(--lavender)}

/* ── Forgot link row ── */
.forgot-row{
  display:flex;justify-content:flex-end;margin-top:-16px;margin-bottom:28px;
}
.forgot-link{
  font-size:12.5px;font-weight:600;
  background:linear-gradient(90deg,var(--cyan),var(--violet-light));
  -webkit-background-clip:text;background-clip:text;color:transparent;
  position:relative;transition:filter .25s;
}
.forgot-link::after{
  content:'';position:absolute;bottom:-1px;left:0;right:0;height:1px;
  background:linear-gradient(90deg,var(--cyan),var(--violet-light));
  transform:scaleX(0);transform-origin:left;transition:transform .3s;
}
.forgot-link:hover::after{transform:scaleX(1)}
.forgot-link:hover{filter:brightness(1.3)}

/* ── Submit ── */
.sbtn-wrap{ margin-top:4px; }
.sbtn{
  width:100%;padding:17px;border-radius:100px;border:none;
  font-family:var(--font-body);font-size:15.5px;font-weight:700;
  color:#fff;letter-spacing:.02em;
  background:linear-gradient(135deg,#7c3aed,var(--violet),var(--magenta));
  background-size:200% auto;
  box-shadow:0 4px 20px rgba(139,92,246,.35);
  transition:background-position .4s,transform .25s var(--ease-out),box-shadow .25s;
  position:relative;overflow:hidden;
}
.sbtn::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(255,255,255,.14) 0%,transparent 55%);
}
.sbtn:hover{
  background-position:right center;
  transform:translateY(-3px);
  box-shadow:0 12px 36px rgba(236,72,153,.50);
}
.sbtn:active{transform:translateY(0)}

/* ── Divider ── */
.divider{
  display:flex;align-items:center;gap:12px;
  margin:24px 0 18px;
}
.div-line{flex:1;height:1px;background:rgba(255,255,255,.07)}
.div-text{font-size:11px;color:rgba(255,255,255,.28);letter-spacing:.08em}

/* ── Footer link ── */
.ffoot{
  text-align:center;font-size:14px;color:rgba(255,255,255,.38);
}
.signup-link{
  font-weight:700;
  background:linear-gradient(90deg,#a78bfa,#ec4899,#ffb703);
  background-size:200% auto;
  -webkit-background-clip:text;background-clip:text;color:transparent;
  animation:shine 4s linear infinite;
  position:relative;transition:filter .25s;
}
.signup-link::after{
  content:'';position:absolute;bottom:-1px;left:0;right:0;height:1.5px;
  background:linear-gradient(90deg,#a78bfa,#ec4899,#ffb703);
  transform:scaleX(0);transform-origin:left;transition:transform .35s;
}
.signup-link:hover::after{transform:scaleX(1)}
.signup-link:hover{filter:brightness(1.2)}

/* ──────────────────────────────────────
   PAGE TRANSITION VEIL
────────────────────────────────────── */
#veil{
  position:fixed;inset:0;z-index:9000;pointer-events:none;
  background:linear-gradient(135deg,#040111 0%,#0d0424 50%,#040111 100%);
  animation:veilReveal .65s var(--ease-out) forwards;
}
@keyframes veilReveal{
  0%  {opacity:1;transform:translateY(0)    scale(1)}
  100%{opacity:0;transform:translateY(-12px) scale(1.012)}
}
#veil.leaving{
  pointer-events:all;
  animation:veilCover .45s cubic-bezier(.55,0,1,.45) forwards;
}
@keyframes veilCover{
  0%  {opacity:0;transform:translateY(12px) scale(1.012)}
  100%{opacity:1;transform:translateY(0)   scale(1)}
}
.shell.is-leaving{
  animation:shellExit .45s cubic-bezier(.55,0,1,.45) forwards;
}
@keyframes shellExit{
  to{opacity:0;transform:scale(.97) translateY(-8px)}
}

/* shared entrance keyframes */
@keyframes fadeUp{
  from{opacity:0;transform:translateY(16px)}
  to  {opacity:1;transform:translateY(0)}
}
@keyframes fieldSlide{
  from{opacity:0;transform:translateX(-10px)}
  to  {opacity:1;transform:translateX(0)}
}


/* ──────────────────────────────────────
   RESPONSIVE
────────────────────────────────────── */
@media(max-width:860px){
  .shell{grid-template-columns:1fr}
  html,body{overflow:auto}
  .orb-panel{height:260px;padding:32px;justify-content:flex-end}
  #canvas-container{opacity:.6}
  .orb-headline{font-size:26px}
  .orb-sub,.orb-pills{display:none}
  .fp{padding:36px 24px 52px}
  .fi{max-width:100%}
}
@media(max-width:480px){
  .orb-panel{height:190px}
  #canvas-container{display:none}
}
</style>
</head>
<body>

<div id="veil"></div>
<div id="cur"></div>
<div id="cur-ring"></div>

<div class="shell">

  <!-- ═══════════ LEFT — ORB PANEL ═══════════ -->
  <div class="orb-panel">
    <div class="nebula"></div>
    <div id="canvas-container"></div>

    <div class="orb-top">
      <div class="brand">YOPY</div>
    </div>

    <div class="orb-bot">
      <h2 class="orb-headline">
        Your family's<br><em>universe</em> awaits
      </h2>
      <p class="orb-sub">
        Every shared moment, every memory, every bond — all in one beautiful place.
      </p>
      <div class="orb-pills">
        <span class="orb-pill">✦ Always free</span>
        <span class="orb-pill">♡ Family-first</span>
        <span class="orb-pill">✿ Safe &amp; private</span>
      </div>
    </div>
  </div>


  <!-- ═══════════ RIGHT — LOGIN FORM ═══════════ -->
  <div class="fp">
    <div class="fi">

      <div class="eyebrow">Welcome back</div>
      <h1 class="form-title">Sign in to <span>YOPY</span></h1>
      <p class="form-sub">Continue your journey ✦</p>

      <?php if($error): ?>
      <div class="error-box"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      <?php if($success): ?>
      <div class="success-box"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" action="<?= $basePath ?>/auth/login" id="loginForm" novalidate>
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <div class="fields">

          <!-- Email -->
          <div class="field">
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" placeholder="you@example.com"
                   value="<?= htmlspecialchars($email) ?>"
                   required autocomplete="email">
            <div class="fline"></div>
            <svg class="fic" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </div>

          <!-- Password -->
          <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="••••••••"
                   required autocomplete="current-password">
            <div class="fline"></div>
            <button type="button" class="eye-btn" id="eyeBtn" aria-label="Toggle password">
              <svg id="eyeIco" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>

        </div><!-- /fields -->

        <div class="forgot-row">
          <a href="<?= $basePath ?>/auth/forgot" class="forgot-link">Forgot password?</a>
        </div>

        <div class="sbtn-wrap">
          <button type="submit" class="sbtn" id="submitBtn">Sign In →</button>
        </div>

      </form>

      <div class="divider">
        <div class="div-line"></div>
        <span class="div-text">NEW HERE?</span>
        <div class="div-line"></div>
      </div>
      <div class="ffoot">
        <a href="<?= $basePath ?>/auth/register" class="signup-link">Create your account ✦</a>
      </div>

    </div>
  </div>

</div><!-- /shell -->

<script>
/* ── CUSTOM CURSOR ── */
const cur  = document.getElementById('cur');
const ring = document.getElementById('cur-ring');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY});
(function loop(){
  rx+=(mx-rx)*.13;ry+=(my-ry)*.13;
  cur.style.left=mx+'px';cur.style.top=my+'px';
  ring.style.left=rx+'px';ring.style.top=ry+'px';
  requestAnimationFrame(loop);
})();
document.querySelectorAll('a,button,input,select').forEach(el=>{
  el.addEventListener('mouseenter',()=>{ring.style.width='52px';ring.style.height='52px';ring.style.opacity='.75'});
  el.addEventListener('mouseleave',()=>{ring.style.width='32px';ring.style.height='32px';ring.style.opacity='.45'});
});

/* ── EYE TOGGLE ── */
document.getElementById('eyeBtn').addEventListener('click',function(){
  const p=document.getElementById('password'),show=p.type==='password';
  p.type=show?'text':'password';
  document.getElementById('eyeIco').innerHTML=show
    ?`<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
      <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
      <line x1="1" y1="1" x2="23" y2="23"/>`
    :`<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
      <circle cx="12" cy="12" r="3"/>`;
});

/* ── THREE.JS ORB ── */
window.onload = function() {
  const container = document.getElementById('canvas-container');
  if (!container || window.innerWidth <= 480) return;

  const scene  = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(60, container.offsetWidth / container.offsetHeight, .1, 1000);
  camera.position.z = 12;

  const renderer = new THREE.WebGLRenderer({ alpha:true, antialias:true });
  renderer.setSize(container.offsetWidth, container.offsetHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  container.appendChild(renderer.domElement);

  const coreGroup = new THREE.Group();
  coreGroup.position.x = 0;
  scene.add(coreGroup);

  /* Shader — 4-stop palette */
  const vertexShader = `
    varying vec3 vNormal;
    varying vec3 vPosition;
    void main(){
      vNormal   = normalize(normalMatrix * normal);
      vPosition = position;
      gl_Position = projectionMatrix * modelViewMatrix * vec4(position,1.0);
    }`;

  const fragmentShader = `
    uniform float time;
    uniform float intensity;
    uniform vec3  interactColor;
    uniform float interactMix;
    varying vec3  vNormal;
    varying vec3  vPosition;

    vec3 orbPalette(float t){
      vec3 c0=vec3(0.655,0.545,0.980);
      vec3 c1=vec3(0.925,0.286,0.600);
      vec3 c2=vec3(0.133,0.827,0.933);
      vec3 c3=vec3(1.000,0.718,0.012);
      float s=mod(t,1.0)*4.0;
      if(s<1.0)return mix(c0,c1,s);
      if(s<2.0)return mix(c1,c2,s-1.0);
      if(s<3.0)return mix(c2,c3,s-2.0);
               return mix(c3,c0,s-3.0);
    }
    void main(){
      float fresnel=pow(1.0-max(dot(vNormal,vec3(0.0,0.0,1.0)),0.0),3.2);
      float warp=sin(vPosition.x*1.8+time*0.9)*cos(vPosition.y*1.8+time*0.7)*sin(vPosition.z*1.4+time*0.5)*0.5+0.5;
      vec3 base=orbPalette(time*0.10+warp*0.35);
      vec3 haloColor=orbPalette(time*0.10+warp*0.35+0.20);
      vec3 halo=haloColor*(1.0+fresnel*(intensity-1.0));
      vec3 color=mix(base*0.55,halo,fresnel*0.70);
      color=mix(color,interactColor*0.85,interactMix*0.45);
      color=color/(color+vec3(0.55));
      gl_FragColor=vec4(color,0.95);
    }`;

  const orbUniforms={
    time:         {value:0.0},
    intensity:    {value:1.9},
    interactColor:{value:new THREE.Color(0xa78bfa)},
    interactMix:  {value:0.0}
  };

  const coreMat  = new THREE.ShaderMaterial({uniforms:orbUniforms,vertexShader,fragmentShader,transparent:true});
  const coreMesh = new THREE.Mesh(new THREE.SphereGeometry(2.4,64,64),coreMat);
  coreGroup.add(coreMesh);

  coreGroup.add(new THREE.Mesh(
    new THREE.SphereGeometry(3.1,32,32),
    new THREE.MeshBasicMaterial({color:0x7c3aed,transparent:true,opacity:0.055,side:THREE.BackSide})
  ));

  const wireMesh=new THREE.Mesh(
    new THREE.IcosahedronGeometry(3.5,2),
    new THREE.MeshBasicMaterial({color:0xc4b5fd,wireframe:true,transparent:true,opacity:0.09})
  );
  coreGroup.add(wireMesh);

  function makeRing(radius,tube,rx,rz,color,opacity){
    const m=new THREE.Mesh(
      new THREE.TorusGeometry(radius,tube,16,120),
      new THREE.MeshBasicMaterial({color,transparent:true,opacity})
    );
    m.rotation.x=rx;m.rotation.z=rz;coreGroup.add(m);return m;
  }
  const ring1=makeRing(3.85,0.022,Math.PI*0.28,Math.PI*0.05,0xa78bfa,0.55);
  const ring2=makeRing(4.40,0.016,Math.PI*0.50,Math.PI*0.32,0xec4899,0.42);
  const ring3=makeRing(4.90,0.011,Math.PI*0.14,Math.PI*0.60,0x22d3ee,0.30);
  const ring4=makeRing(5.30,0.008,Math.PI*0.65,Math.PI*0.20,0xffb703,0.22);

  function makeCircleTex(size){
    const c=document.createElement('canvas');c.width=c.height=size;
    const ctx=c.getContext('2d');
    const g=ctx.createRadialGradient(size/2,size/2,0,size/2,size/2,size/2);
    g.addColorStop(0,'rgba(255,255,255,1.0)');g.addColorStop(0.4,'rgba(255,255,255,0.8)');g.addColorStop(1,'rgba(255,255,255,0.0)');
    ctx.fillStyle=g;ctx.fillRect(0,0,size,size);
    return new THREE.CanvasTexture(c);
  }
  const dotTex=makeCircleTex(64);

  const starPos=new Float32Array(1800*3);
  for(let i=0;i<starPos.length;i++)starPos[i]=(Math.random()-0.5)*50;
  const starsGeo=new THREE.BufferGeometry();
  starsGeo.setAttribute('position',new THREE.BufferAttribute(starPos,3));
  const stars=new THREE.Points(starsGeo,new THREE.PointsMaterial({
    size:0.18,map:dotTex,color:0xffffff,transparent:true,opacity:0.55,
    blending:THREE.AdditiveBlending,depthWrite:false,alphaTest:0.01
  }));
  scene.add(stars);

  function makeSparkles(color,count,spread){
    const p=new Float32Array(count*3);
    for(let i=0;i<count*3;i++)p[i]=(Math.random()-0.5)*spread;
    const g=new THREE.BufferGeometry();
    g.setAttribute('position',new THREE.BufferAttribute(p,3));
    const pts=new THREE.Points(g,new THREE.PointsMaterial({
      size:0.14,map:dotTex,color,transparent:true,opacity:0.70,
      blending:THREE.AdditiveBlending,depthWrite:false,alphaTest:0.01
    }));
    scene.add(pts);return pts;
  }
  const sp1=makeSparkles(0xa78bfa,220,24);
  const sp2=makeSparkles(0xec4899,180,20);
  const sp3=makeSparkles(0x22d3ee,160,22);
  const sp4=makeSparkles(0xffb703,120,18);

  scene.add(new THREE.AmbientLight(0xffffff,0.32));
  const pl1=new THREE.PointLight(0xa78bfa,3.0,22);pl1.position.set(5,5,5);scene.add(pl1);
  const pl2=new THREE.PointLight(0xec4899,2.5,18);pl2.position.set(-6,-3,4);scene.add(pl2);
  const pl3=new THREE.PointLight(0x22d3ee,2.0,16);pl3.position.set(0,8,-4);scene.add(pl3);
  const pl4=new THREE.PointLight(0xffb703,1.5,14);pl4.position.set(3,-6,3);scene.add(pl4);

  let mouseX=0,mouseY=0;
  let targetIntensity=1.9;
  let targetInteractColor=new THREE.Color(0xa78bfa);
  let targetInteractMix=0.0;

  document.addEventListener('mousemove',e=>{
    mouseX= (e.clientX/window.innerWidth )*2-1;
    mouseY=-(e.clientY/window.innerHeight)*2+1;
  });
  window.addEventListener('touchmove',e=>{
    mouseX= (e.touches[0].clientX/window.innerWidth )*2-1;
    mouseY=-(e.touches[0].clientY/window.innerHeight)*2+1;
  },{passive:true});

  const emailEl =document.getElementById('email');
  const passEl  =document.getElementById('password');
  const submitEl=document.getElementById('submitBtn');

  emailEl.addEventListener('focus', ()=>{targetInteractColor.set(0xffb703);targetInteractMix=1;targetIntensity=2.6});
  emailEl.addEventListener('blur',  ()=>{targetInteractMix=0;targetIntensity=1.9});
  passEl.addEventListener('focus',  ()=>{targetInteractColor.set(0x22d3ee);targetInteractMix=1;targetIntensity=2.6});
  passEl.addEventListener('blur',   ()=>{targetInteractMix=0;targetIntensity=1.9});
  submitEl.addEventListener('mouseenter',()=>{targetInteractColor.set(0xec4899);targetInteractMix=1;targetIntensity=3.2});
  submitEl.addEventListener('mouseleave',()=>{targetInteractMix=0;targetIntensity=1.9});

  const clock=new THREE.Clock();

  function animate(){
    requestAnimationFrame(animate);
    const t=clock.getElapsedTime();

    orbUniforms.time.value=t;
    orbUniforms.intensity.value+=(targetIntensity-orbUniforms.intensity.value)*0.05;
    orbUniforms.interactColor.value.lerp(targetInteractColor,0.08);
    orbUniforms.interactMix.value+=(targetInteractMix-orbUniforms.interactMix.value)*0.07;

    coreMesh.rotation.y +=0.004;
    wireMesh.rotation.x +=0.0012;wireMesh.rotation.y-=0.0028;

    ring1.rotation.z+=0.0060;
    ring2.rotation.x+=0.0040;ring2.rotation.z-=0.0018;
    ring3.rotation.y+=0.0035;ring3.rotation.x-=0.0012;
    ring4.rotation.z-=0.0025;ring4.rotation.y+=0.0020;

    sp1.rotation.y+=0.0006;sp1.rotation.x=Math.sin(t*0.18)*0.04;
    sp2.rotation.y-=0.0005;sp2.rotation.z=Math.cos(t*0.22)*0.04;
    sp3.rotation.z+=0.0004;
    sp4.rotation.x-=0.0004;sp4.rotation.z=Math.sin(t*0.15)*0.03;

    stars.rotation.y+=0.0002;

    pl1.position.x=Math.sin(t*0.65)*7;pl1.position.y=Math.cos(t*0.50)*5;
    pl2.position.x=Math.cos(t*0.40)*8;pl2.position.y=Math.sin(t*0.55)*5;
    pl3.position.x=Math.sin(t*0.30)*6;pl3.position.z=Math.cos(t*0.45)*6;
    pl4.position.y=Math.sin(t*0.70)*5;pl4.position.x=Math.cos(t*0.35)*5;

    /* Gentle parallax inside the panel */
    coreGroup.position.x+=(mouseX*1.4-coreGroup.position.x)*0.04;
    coreGroup.position.y+=(mouseY*1.4-coreGroup.position.y)*0.04;

    renderer.render(scene,camera);
  }
  animate();

  window.addEventListener('resize',()=>{
    camera.aspect=container.offsetWidth/container.offsetHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(container.offsetWidth,container.offsetHeight);
  });
};  /* end window.onload */

/* ── PAGE TRANSITIONS ── */
(function(){
  const veil  = document.getElementById('veil');
  const shell = document.querySelector('.shell');

  document.addEventListener('click', function(e){
    const a = e.target.closest('a[href]');
    if (!a) return;
    const href = a.getAttribute('href');
    if (!href || href.startsWith('#') || href.startsWith('mailto') ||
        href.startsWith('http') || href.startsWith('//')) return;

    e.preventDefault();
    veil.classList.add('leaving');
    shell.classList.add('is-leaving');
    setTimeout(() => { window.location.href = href; }, 430);
  });
})();
</script>
</body>
</html>