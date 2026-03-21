<!DOCTYPE html>
<html lang="en">

<head>
   
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>YOPY — Helping Families Grow Brighter</title>

<meta name="description"
content="YOPY is an AI-assisted child platform combining games, emotional intelligence and parental monitoring for safer digital experiences.">

<meta name="keywords"
content="child safety, parental control, AI parenting, educational games">

<meta name="author" content="YOPY">

<link rel="icon" type="image/png" href="/public/images/fffff.png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,700;0,900;1,300;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="preload" href="/public/images/nav-bar_logo.png" as="image">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- FIX 1: Added rel="stylesheet" so the CSS file actually loads -->
<<<<<<< Updated upstream
<style>
   /* ═══════════════════════════════════════════════
   TOKENS — BRIGHTER PALETTE
═══════════════════════════════════════════════ */
:root {
    --bg-root:        #08011f;
    --bg-deep:        #0d0230;
    --violet:         #9d3fff;
    --violet-light:   #b56dff;
    --magenta:        #f000f5;
    --magenta-mid:    #e040fb;
    --lavender:       #d8b4fe;
    --lavender-dim:   #b89dff;
    --pink-hot:       #ff3cf5;
    --white-soft:     rgba(255,255,255,0.75);
    --glass-bg:       rgba(155,63,255,0.09);
    --glass-border:   rgba(240,0,245,0.25);
    --font-display:   'Fraunces', Georgia, serif;
    --font-body:      'Outfit', sans-serif;
}

/* ═══════════════════════════════════════════════
   RESET / BASE
═══════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
    font-family: var(--font-body);
    background: var(--bg-root);
    color: #fff;
    overflow-x: hidden;
}

#starCanvas {
    position: fixed; inset: 0; z-index: 0;
    pointer-events: none;
}

.sparkle-field {
    position: fixed; inset: 0; z-index: 1;
    pointer-events: none; overflow: hidden;
}
.sp {
    position: absolute;
    width: 24px; height: 24px;
    opacity: 0;
    animation: sp-float var(--dur) var(--delay) ease-in-out infinite;
}
@keyframes sp-float {
    0%   { opacity: 0; transform: translateY(0)   scale(.6) rotate(0deg); }
    20%  { opacity: .9; }
    80%  { opacity: .5; }
    100% { opacity: 0; transform: translateY(-80px) scale(1) rotate(45deg); }
}
@keyframes dot-pulse {
    0%, 100% { box-shadow: 0 0 8px var(--magenta), 0 0 18px rgba(240,0,245,.6); transform: scale(1); }
    50%       { box-shadow: 0 0 14px var(--magenta), 0 0 30px rgba(240,0,245,.9); transform: scale(1.3); }
}
@keyframes twinkle {
    0%   { opacity: .2; transform: translate(-50%,-50%) scale(.7); }
    100% { opacity: 1;  transform: translate(-50%,-50%) scale(1.2); }
}

.page-wrapper { position: relative; z-index: 2; }

.page-wrapper::before {
    content: '';
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background:
        radial-gradient(ellipse 80% 50% at 15% 0%,   rgba(157,63,255,.28) 0%, transparent 55%),
        radial-gradient(ellipse 60% 40% at 85% 15%,  rgba(240,0,245,.22) 0%, transparent 50%),
        radial-gradient(ellipse 50% 60% at 50% 100%, rgba(157,63,255,.18) 0%, transparent 55%);
}

/* ═══════════════════════════════════════════════
   HEADER & NAVIGATION
═══════════════════════════════════════════════ */
#mainHeader {
    position: sticky; top: 0; z-index: 100;
    height: 68px;
    background: rgba(8,1,31,.6);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(240,0,245,.12);
    transition: background .3s, border-color .3s;
}
#mainHeader.scrolled {
    background: rgba(8,1,31,.9);
    border-bottom-color: rgba(240,0,245,.25);
}

.logo-mark { font-size: 22px; line-height: 1; font-weight: bold; }
.logo-text {
    font-family: var(--font-display);
    font-weight: 900; font-size: 22px;
    background: linear-gradient(135deg, var(--violet-light), var(--magenta));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
}

.pill-nav ul li a {
    display: block; padding: 7px 18px;
    color: rgba(255,255,255,.65);
    font-weight: 500; font-size: 14px;
    text-decoration: none; border-radius: 100px;
    transition: color .2s, background .2s;
}
.pill-nav ul li a:hover {
    color: #fff;
    background: rgba(240,0,245,.18);
}

.btn-login {
    color: var(--lavender); font-weight: 600; font-size: 14px;
    text-decoration: none; padding: 7px 18px; border-radius: 100px;
    transition: color .2s, background .2s;
}
.btn-login:hover { color: #fff; background: rgba(216,180,254,.15); }

.btn-signup, .cta-primary {
    display: inline-flex; align-items: center; gap: 6px;
    background: linear-gradient(135deg, var(--violet), var(--magenta));
    color: #fff !important; font-weight: 700; font-size: 14px;
    text-decoration: none; padding: 9px 22px;
    border-radius: 100px;
    box-shadow: 0 4px 24px rgba(240,0,245,.3);
    transition: transform .22s cubic-bezier(0.4, 0, 0.25, 1),
                box-shadow .22s cubic-bezier(0.4, 0, 0.25, 1);
}
.cta-primary { font-size: 16px; padding: 12px 28px; }
.btn-signup:hover, .cta-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 36px rgba(240,0,245,.5);
}

.cta-secondary {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border);
    color: #fff; font-weight: 600; font-size: 16px;
    text-decoration: none; padding: 12px 28px;
    border-radius: 100px; backdrop-filter: blur(10px);
    transition: background .22s ease;
}
.cta-secondary:hover { background: rgba(255,255,255,0.1); }
.play-icon { width: 24px; height: 24px; background: var(--magenta); border-radius: 50%; }

/* ═══════════════════════════════════════════════
   MOBILE MENU
═══════════════════════════════════════════════ */
.mobile-menu-btn {
    background: transparent; border: none; cursor: pointer;
    width: 30px; height: 20px; position: relative; z-index: 101;
    display: flex; flex-direction: column; justify-content: space-between;
    padding: 0; outline: none;
}
.mobile-menu-btn .bar {
    display: block; width: 100%; height: 2px; background: white;
    border-radius: 2px; transform-origin: center;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.25, 1), opacity 0.3s ease;
}
.mobile-menu-btn[aria-expanded="true"] .top { transform: translateY(9px) rotate(45deg); }
.mobile-menu-btn[aria-expanded="true"] .mid { opacity: 0; }
.mobile-menu-btn[aria-expanded="true"] .bot { transform: translateY(-9px) rotate(-45deg); }

.mobile-menu-overlay {
    position: fixed; inset: 0;
    background: rgba(8, 1, 31, 0.95);
    backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px);
    z-index: 99;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; visibility: hidden;
    transform: translateY(-2vh);
    transition:
        opacity 0.6s cubic-bezier(0.4, 0, 0.25, 1),
        transform 0.6s cubic-bezier(0.4, 0, 0.25, 1),
        visibility 0.6s;
}
.mobile-menu-overlay.active {
    opacity: 1; visibility: visible;
    transform: translateY(0);
}

.mobile-nav-content { text-align: center; width: 100%; }
.mobile-nav-content ul { display: flex; flex-direction: column; gap: 24px; padding: 0; }
.mobile-nav-content li {
    list-style: none; opacity: 0;
    transform: translateY(15px);
    transition: opacity 0.5s cubic-bezier(0.4, 0, 0.25, 1),
                transform 0.5s cubic-bezier(0.4, 0, 0.25, 1);
    transition-delay: calc(var(--item-index) * 0.08s);
}
.mobile-menu-overlay.active .mobile-nav-content li { opacity: 1; transform: translateY(0); }
.mobile-nav-content a {
    color: white; text-decoration: none;
    font-size: 28px; font-weight: 600; font-family: var(--font-display);
    transition: color 0.3s;
}
.mobile-nav-content a:hover, .mobile-nav-content a:active { color: var(--magenta); }

/* ═══════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════ */
.hero { min-height: calc(100vh - 68px); padding: 40px 0 80px; }

.hero-badge {
    background: rgba(157,63,255,.18); border: 1px solid rgba(240,0,245,.35);
    border-radius: 100px; font-size: 13px; font-weight: 600;
    color: var(--lavender); backdrop-filter: blur(8px);
}
.hero-badge .hero-dot {
    width: 8px; height: 8px; border-radius: 50%; background: var(--magenta);
    box-shadow: 0 0 8px var(--magenta), 0 0 18px rgba(240,0,245,.6);
    animation: dot-pulse 2s ease-in-out infinite;
    display: inline-block;
}
.hero-headline {
    font-family: var(--font-display); font-size: clamp(38px, 6vw, 74px);
    font-weight: 900; line-height: 1.08; letter-spacing: -1px;
}
.hero-headline .font-italic { font-style: italic; font-weight: 300; }

.gradient-word {
    background: linear-gradient(100deg, #bf80ff, var(--magenta), #ff3cf5, var(--violet-light));
    background-size: 200% auto;
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    animation: shine 5s linear infinite;
}
@keyframes shine { to { background-position: 200% center; } }

.hero-card-float { position: relative; }
.mini-card {
    background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border);
    border-radius: 16px; padding: 12px 20px;
    backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
    position: absolute;
}
.mc1 { top: 10%; left: -10%; animation: float 6s ease-in-out infinite; }
.mc2 { bottom: 0%; right: -15%; animation: float 6s ease-in-out infinite reverse; }
@keyframes float {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-15px); }
}

/* ═══════════════════════════════════════════════
   CARDS & CONTENT
═══════════════════════════════════════════════ */
.feat-card, .team-card, .stat-box {
    background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08);
    border-radius: 24px; padding: 32px; height: 100%;
    transition: transform 0.3s ease, background 0.3s ease, border-color 0.3s ease;
}
.feat-card:hover, .team-card:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,0.06);
    border-color: var(--glass-border);
}

.feat-icon {
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px;
}

.stat-box { padding: 20px; text-align: center; }
.stat-num {
    font-size: 32px; font-weight: 800;
    color: var(--magenta); font-family: var(--font-display);
}

.team-avatar {
    width: 80px; height: 80px; border-radius: 50%;
    background: linear-gradient(135deg, var(--violet), var(--magenta));
    margin: 0 auto 16px; display: flex; align-items: center; justify-content: center;
    font-size: 36px; border: 3px solid #0d0720;
    box-shadow: 0 8px 16px rgba(0,0,0,0.3);
}

.cta-banner {
    background: linear-gradient(135deg, rgba(157,63,255,0.2), rgba(240,0,245,0.2));
    border: 1px solid var(--glass-border); border-radius: 32px;
}

/* ═══════════════════════════════════════════════
   MARQUEE
═══════════════════════════════════════════════ */
.trust-strip {
    background: rgba(0,0,0,0.3);
    border-block: 1px solid rgba(255,255,255,0.05);
    padding: 12px 0; overflow: hidden; white-space: nowrap;
}
.marquee-track {
    display: inline-flex; gap: 3rem; align-items: center;height:45px;
    animation: marquee 20s linear infinite;
}
@keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }

/* ═══════════════════════════════════════════════
   SCROLL REVEAL
═══════════════════════════════════════════════ */
.reveal {
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s cubic-bezier(0.4, 0, 0.25, 1),
                transform 0.8s cubic-bezier(0.4, 0, 0.25, 1);
}
.reveal.revealed { opacity: 1; transform: translateY(0); }
.delay-1 { transition-delay: 0.1s; }
.delay-2 { transition-delay: 0.2s; }

/* ═══════════════════════════════════════════════
   VIDEO FRAME
═══════════════════════════════════════════════ */
.video-frame {
    border-radius: 24px; overflow: hidden;
    border: 1px solid var(--glass-border);
    box-shadow: 0 20px 40px rgba(0,0,0,0.5);
}
.video-frame video { width: 100%; display: block; }

/* ═══════════════════════════════════════════════
   FEATURES GALLERY  ← FIXED
═══════════════════════════════════════════════ */
.features-gallery {
    padding: 60px 0 120px;
    background: var(--bg-root);
}

/* Clips off-screen cards */
.gallery-container {
    max-width: 1000px;
    width: 100%;
    margin: 0 auto;
    padding: 0 20px;
    overflow: hidden;
    position: relative;
}

/* Horizontal row — width:100% lets children resolve flex-basis correctly */
.gallery-track {
    display: flex;
    flex-wrap: nowrap;
    width: 100%;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.25, 1);
}

/* THE FIX: flex: 0 0 100% instead of min-width:100% — cards never collapse */
.gallery-card {
    flex: 0 0 100%;
    width: 100%;
    padding: 48px;
    background: rgba(124,58,237,.1);
    border: 1px solid rgba(217,70,239,.25);
    border-radius: 24px;
    text-align: center;
}

@media (max-width: 576px) {
    .gallery-card { padding: 32px 24px; }
}

.gallery-card h3 {
    color: white;
    font-weight: 700;
    margin-bottom: 12px;
}
.gallery-card p {
    color: rgba(255,255,255,.7);
}

.gallery-card .feat-icon {
    font-size: 40px;
    margin-bottom: 20px;
    justify-content: center;
}

/* Controls */
.gallery-controls {
    margin-top: 30px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 25px;
}

.gallery-dots { display: flex; gap: 10px; }
.gallery-dots .dot {
    width: 10px; height: 10px;
    border-radius: 50%; background: #555;
    cursor: pointer;
    transition: background .3s;
}
.gallery-dots .dot.active { background: white; }

.gallery-controls button {
    background: rgba(124,58,237,.25);
    border: 1px solid rgba(217,70,239,.4);
    color: white;
    padding: 8px 14px;
    border-radius: 10px;
    cursor: pointer;
    transition: background .2s;
}
.gallery-controls button:hover { background: rgba(217,70,239,.4); }

</style>

=======
<link rel="stylesheet" href="./public/css/style.css">
<script src="./public/js/ui/main.js" defer></script>
>>>>>>> Stashed changes
</head>

<body>
    <!-- Background Effects -->
    <canvas id="starCanvas"></canvas>
    <div class="sparkle-field" id="sparkleField"></div>

    <div class="page-wrapper">

        <!-- Header -->
        <header id="mainHeader" class="d-flex align-items-center w-100 px-3 px-md-5">
            <div class="container-fluid d-flex justify-content-between align-items-center px-0">
                <a href="#" class="text-decoration-none d-flex align-items-center gap-2">
                    <div class="logo-mark text-white">✦</div>
                    <span class="logo-text">YOPY</span>
                </a>

                <nav class="pill-nav d-none d-md-block">
                    <ul class="d-flex mb-0 ps-0 list-unstyled gap-2">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#awareness">About</a></li>
                        <li><a href="#team">Team</a></li>
                    </ul>
                </nav>

                <div class="d-flex align-items-center gap-3">
                    <a href="views/auth/login.php" class="btn-login d-none d-sm-block">Login</a>
                    <a href="views/auth/register.php" class="btn-signup d-none d-sm-flex">Sign Up ✦</a>

                    <button class="mobile-menu-btn d-md-none" id="mobileMenuBtn" aria-label="Toggle menu" aria-expanded="false">
                        <span class="bar top"></span>
                        <span class="bar mid"></span>
                        <span class="bar bot"></span>
                    </button>
                </div>
            </div>
        </header>

        <!-- MOBILE MENU OVERLAY -->
        <div id="mobileMenu" class="mobile-menu-overlay d-md-none">
            <nav class="mobile-nav-content">
                <ul>
                    <li><a href="#home" class="mobile-link">Home</a></li>
                    <li><a href="#features" class="mobile-link">Features</a></li>
                    <li><a href="#awareness" class="mobile-link">About</a></li>
                    <li><a href="#team" class="mobile-link">Team</a></li>
                    <li><hr class="border-secondary opacity-25 w-50 mx-auto my-2"></li>
                    <li><a href="/PRO-PFE-YOPY/yopy-platform/views/auth/login.php" class="mobile-link" style="color: var(--lavender); font-size: 22px;">Login</a></li>
                    <li><a href="/PRO-PFE-YOPY/yopy-platform/views/auth/register.php" class="mobile-link" style="color: var(--magenta); font-size: 22px;">Sign Up ✦</a></li>
                </ul>
            </nav>
        </div>

        <!-- HERO -->
        <section id="home" class="hero d-flex align-items-center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0 py-5">
                        <div class="hero-badge d-inline-flex align-items-center gap-2 px-3 py-1 mb-4">
                            <span class="hero-dot"></span> Trusted by families worldwide
                        </div>

                        <h1 class="hero-headline mb-4">
                            Helping Families
                            <span class="gradient-word d-block d-lg-inline">Grow Brighter</span>
                            <span class="font-italic fw-light">Together ✨</span>
                        </h1>

                        <p class="fs-5 text-white-50 mb-5 mx-auto mx-lg-0" style="max-width: 480px;">
                            YOPY is a smart and safe platform designed to help parents understand
                            their children's emotional and digital behavior through magical, engaging experiences.
                        </p>

                        <div class="d-flex gap-3 justify-content-center justify-content-lg-start flex-wrap mb-5">
                            <a href="/PRO-PFE-YOPY/yopy-platform/views/auth/register.php" class="cta-primary">Get Started ✦</a>
                            <a href="#awareness" class="cta-secondary">
                                <div class="play-icon text-white d-flex align-items-center justify-content-center" style="font-size:10px;">▶</div>
                                Watch Video
                            </a>
                        </div>

                        <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-3 pt-4 border-top border-secondary">
                            <div class="d-flex">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #7c3aed, #d946ef); border: 2px solid #0d0720; margin-left: -8px; z-index: 4;">👨‍👧</div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #7c3aed, #d946ef); border: 2px solid #0d0720; margin-left: -8px; z-index: 3;">👩‍👦</div>
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #7c3aed, #d946ef); border: 2px solid #0d0720; margin-left: -8px; z-index: 2;">👨‍👧‍👦</div>
                            </div>
                            <div class="text-white-50" style="font-size: 13px;">
                                <strong style="color: var(--lavender); font-size: 14px; display: block;">12,000+ Families</strong>
                                already growing brighter
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                        <div class="hero-card-float w-75 position-relative">
                            <div class="mini-card mc1 d-flex align-items-center gap-2 shadow-lg z-3">
                                <span class="fs-4">🛡️</span>
                                <div>
                                    <div class="text-white-50" style="font-size: 12px;">Safety Score</div>
                                    <div class="fw-bold text-white fs-6">98%</div>
                                </div>
                            </div>
                            <div class="mini-card mc2 d-flex align-items-center gap-2 shadow-lg z-3">
                                <span class="fs-4">🎮</span>
                                <div>
                                    <div class="text-white-50" style="font-size: 12px;">Mini-Games</div>
                                    <div class="fw-bold text-white fs-6">2.4M+</div>
                                </div>
                            </div>
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-center p-5 rounded-circle border" style="background: radial-gradient(circle, rgba(157,63,255,0.2) 0%, transparent 70%); border-color: rgba(255,255,255,0.05)!important; min-height: 400px;">
                                <!-- FIX 3: <image> is not valid HTML — corrected to <img> with alt text and proper sizing -->
                                <img
                                    src="public/images/logo_with_character-removebg-preview.png"
                                    alt="YOPY character"
                                    style="max-width: 320px; width: 100%; filter: drop-shadow(0 0 20px rgba(240,0,245,0.5));"
                                >
                                <div class="font-italic fw-light position-relative z-2 mt-3" style="color: var(--lavender); font-family: var(--font-display); font-size: 24px;">"Our family, our magic"</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TRUST STRIP -->
        <div class="trust-strip position-relative z-3">
            <div class="marquee-track">
                <div class="d-flex align-items-center gap-2 text-white-50"><span>✦</span> UNICEF Aligned</div>
                <div class="d-flex align-items-center gap-2" style="color: var(--magenta)">·</div>
                <div class="d-flex align-items-center gap-2 text-white-50"><span>🛡️</span> Child-Safe Certified</div>
                <div class="d-flex align-items-center gap-2" style="color: var(--magenta)">·</div>
                <div class="d-flex align-items-center gap-2 text-white-50"><span>🏆</span> Safe & Secure</div>
                <div class="d-flex align-items-center gap-2" style="color: var(--magenta)">·</div>
                <div class="d-flex align-items-center gap-2 text-white-50"><span>🔒</span> GDPR Compliant</div>
                <div class="d-flex align-items-center gap-2" style="color: var(--magenta)">·</div>
                <div class="d-flex align-items-center gap-2 text-white-50"><span>✦</span> UNICEF Aligned</div>
                <div class="d-flex align-items-center gap-2" style="color: var(--magenta)">·</div>
                <div class="d-flex align-items-center gap-2 text-white-50"><span>🛡️</span> Child-Safe Certified</div>
            </div>
        </div>

        <!-- FEATURES -->
        <section id="features" class="py-5 position-relative z-3 mt-5">
            <div class="container">
                <div class="reveal mb-5 text-center text-lg-start">
                    <span class="text-uppercase fw-bold letter-spacing-3 mb-2 d-inline-block" style="color: var(--magenta); font-size: 12px; letter-spacing: 3px;">Core Features</span>
                    <h2 class="hero-headline fs-1">Everything a family needs<br><em class="fw-light text-white-50">in one magical place</em></h2>
                    <p class="text-white-50 mt-3 mx-auto mx-lg-0" style="max-width: 520px; font-size: 18px;">
                        YOPY combines cutting-edge AI insights with child-friendly design to create
                        a safe, enriching digital environment for the whole family.
                    </p>
                </div>
            </div>

            <div class="features-gallery">
                <div class="gallery-container">
                    <div class="gallery-track">
                        <div class="gallery-card">
                            <div class="feat-icon">🧠</div>
                            <h3>Behavior Insights Dashboard</h3>
                            <p>Real-time intelligence on your child's emotional patterns and digital habits.</p>
                        </div>
                        <div class="gallery-card">
                            <div class="feat-icon">🎮</div>
                            <h3>Safe Mini-Games</h3>
                            <p>Engaging games built around developmental milestones.</p>
                        </div>
                        <div class="gallery-card">
                            <div class="feat-icon">👨‍👩‍👧</div>
                            <h3>Parent Dashboard</h3>
                            <p>Monitor screen time and review alerts from a privacy-first control center.</p>
                        </div>
                        <div class="gallery-card">
                            <div class="feat-icon">🌟</div>
                            <h3>Character World</h3>
                            <p>Children choose a magical companion that evolves as they grow.</p>
                        </div>
                        <div class="gallery-card">
                            <div class="feat-icon">🔔</div>
                            <h3>Smart Alerts</h3>
                            <p>Priority notifications keep parents informed instantly.</p>
                        </div>
                    </div>

                    <div class="gallery-controls">
                        <button id="prevBtn">◀</button>
                        <button id="galleryPlay">Pause</button>
                        <button id="nextBtn">▶</button>
                        <div class="gallery-dots">
                            <span class="dot active"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- AWARENESS -->
        <section id="awareness" class="py-5 my-5 position-relative z-3">
            <div class="container">
                <div class="row align-items-center gx-5 gy-5">
                    <div class="col-lg-6 reveal text-center text-lg-start">
                        <span class="text-uppercase fw-bold mb-2 d-inline-block" style="color: var(--magenta); font-size: 12px; letter-spacing: 3px;">Child Safety Awareness</span>
                        <h2 class="hero-headline fs-1">Why digital safety<br><em class="fw-light text-white-50">matters now</em></h2>
                        <p class="text-white-50 mt-3 mb-4 mx-auto mx-lg-0" style="max-width: 480px; font-size: 18px;">
                            Children spend more time in digital spaces than ever. YOPY helps parents stay ahead of risks while nurturing healthy, balanced development.
                        </p>
                        <a href="PRO-PFE-YOPY/yopy-platform/views/auth/register.php" class="cta-primary d-inline-flex mb-5">Start Protecting Your Child ✦</a>

                        <div class="row g-3 reveal delay-2 text-start">
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-num">7h</div>
                                    <div class="text-white-50" style="font-size:12px;">Avg daily screen time</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-num">1 in 3</div>
                                    <div class="text-white-50" style="font-size:12px;">Experience cyberbullying</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-num">72%</div>
                                    <div class="text-white-50" style="font-size:12px;">Parents feel unprepared</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-num">98%</div>
                                    <div class="text-white-50" style="font-size:12px;">YOPY parents feel informed</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 reveal delay-2">
                        <!-- FIX 4: <video> is now a direct, properly-sized child of the frame.
                             The broken decorative play button and stray text wrapper
                             surrounding the video have been removed. -->
                        <div class="video-frame w-100 mx-auto" style="max-width: 600px;">
                            <video
                                src="public/images/Une_IA_sans_boîte_noire.mp4"
                                controls
                                preload="metadata"
                                style="width: 100%; display: block; border-radius: 24px;"
                            >
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TEAM -->
        <section id="team" class="py-5 my-5 position-relative z-3">
            <div class="container text-center">
                <div class="reveal mb-5">
                    <span class="text-uppercase fw-bold mb-2 d-inline-block" style="color: var(--magenta); font-size: 12px; letter-spacing: 3px;">The People Behind YOPY</span>
                    <h2 class="hero-headline fs-1">Built with <em class="fw-light text-white-50">heart & science</em></h2>
                </div>

                <div class="row justify-content-center g-4">
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-1">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">🧑‍💻</div>
                            <div class="fs-5 fw-bold text-white mb-1">Alex</div>
                            <div class="text-white-50" style="font-size: 13px;">AI & Security Lead</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-2">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">👩‍🎨</div>
                            <div class="fs-5 fw-bold text-white mb-1">Sarah</div>
                            <div class="text-white-50" style="font-size: 13px;">UX & Product Design</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-1">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">🧑‍🔬</div>
                            <div class="fs-5 fw-bold text-white mb-1">Dr. Chen</div>
                            <div class="text-white-50" style="font-size: 13px;">Child Psychology</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-2">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">👩‍💼</div>
                            <div class="fs-5 fw-bold text-white mb-1">Elena</div>
                            <div class="text-white-50" style="font-size: 13px;">Growth & Partnerships</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA BANNER -->
        <div class="container mb-5 pb-5">
            <div class="cta-banner reveal p-4 p-md-5 text-center shadow-lg position-relative overflow-hidden">
                <h2 class="text-white fw-bold mb-3" style="font-family: var(--font-display); font-size: clamp(28px, 4vw, 48px);">Start your family's journey today ✨</h2>
                <p class="text-white-50 mx-auto mb-4" style="max-width: 460px; font-size: 18px;">Join thousands of families already using YOPY to build brighter, safer digital futures for their children.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap position-relative z-2">
                    <a href="/PRO-PFE-YOPY/yopy-platform/views/auth/register.php" class="cta-primary">Get Started Free ✦</a>
                    <a href="#features" class="cta-secondary bg-dark">See All Features</a>
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <footer class="pt-5 pb-4 border-top" style="background: rgba(0,0,0,0.5); border-color: rgba(196,181,253,0.08)!important; backdrop-filter: blur(10px);">
            <div class="container">
                <div class="row gy-5 gx-md-5 mb-5">
                    <div class="col-lg-5">
                        <a href="#" class="text-decoration-none d-flex align-items-center gap-2 mb-3">
                            <div class="logo-mark text-white">✦</div>
                            <span class="logo-text">YOPY</span>
                        </a>
                        <p class="text-white-50 pe-lg-5" style="font-size: 15px;">Helping families grow brighter through intelligent, safe, and magical digital experiences.</p>
                    </div>
                    <div class="col-6 col-lg-2">
                        <h4 class="fs-6 fw-bold text-uppercase mb-3" style="color: var(--lavender); letter-spacing: 1px;">Product</h4>
                        <ul class="list-unstyled d-flex flex-column gap-2">
                            <li><a href="#features" class="text-decoration-none text-white-50">Features</a></li>
                            <li><a href="#" class="text-decoration-none text-white-50">For Parents</a></li>
                            <li><a href="#" class="text-decoration-none text-white-50">For Children</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-lg-2">
                        <h4 class="fs-6 fw-bold text-uppercase mb-3" style="color: var(--lavender); letter-spacing: 1px;">Company</h4>
                        <ul class="list-unstyled d-flex flex-column gap-2">
                            <li><a href="#team" class="text-decoration-none text-white-50">Our Team</a></li>
                            <li><a href="#" class="text-decoration-none text-white-50">About</a></li>
                            <li><a href="#" class="text-decoration-none text-white-50">Careers</a></li>
                        </ul>
                    </div>
                   <div class="col-6 col-lg-3">
    <h4 class="fs-6 fw-bold text-uppercase mb-3" style="color: var(--lavender); letter-spacing: 1px;">Legal</h4>
    <ul class="list-unstyled d-flex flex-column gap-2">
        <li><a href="#" class="text-decoration-none text-white-50">Privacy Policy</a></li>
        <li><a href="#" class="text-decoration-none text-white-50">Terms of Service</a></li>
        <li><a href="#" class="text-decoration-none text-white-50">GDPR</a></li>
    </ul>
</div>
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center border-top pt-4" style="border-color: rgba(196,181,253,0.08)!important;">
                    <p class="mb-3 mb-md-0 text-white-50" style="font-size: 14px;">© 2026 YOPY. All rights reserved.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="text-white text-decoration-none rounded-circle d-flex align-items-center justify-content-center border" style="width:36px; height:36px; background: rgba(255,255,255,0.07); border-color: var(--glass-border)!important;">𝕏</a>
                        <a href="#" class="text-white text-decoration-none rounded-circle d-flex align-items-center justify-content-center border" style="width:36px; height:36px; background: rgba(255,255,255,0.07); border-color: var(--glass-border)!important;">in</a>
                    </div>
                </div>
            </div>
        </footer>

    </div><!-- /.page-wrapper -->

    <!-- FIX 2: JS must use <script src=""> not <link href="">
         defer ensures the DOM is fully parsed before the script runs -->
<script> 
/* ---- STARS CANVAS ---- */
(function () {
    const canvas = document.getElementById('starCanvas');
    const ctx = canvas.getContext('2d');
    let stars = [];

    function resize() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    function initStars() {
        stars = [];
        for (let i = 0; i < 180; i++) {
            stars.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                r: Math.random() * 1.5 + 0.3,
                a: Math.random(),
                speed: Math.random() * 0.004 + 0.002,
                offset: Math.random() * Math.PI * 2
            });
        }
    }

    function drawStars(t) {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        stars.forEach(s => {
            const alpha = (Math.sin(t * s.speed + s.offset) + 1) / 2 * 0.7 + 0.1;
            ctx.beginPath();
            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(255,255,255,${alpha})`;
            ctx.fill();
        });
    }

    let raf;

    function loop(t) {
        drawStars(t * 0.001);
        raf = requestAnimationFrame(loop);
    }

    resize();
    initStars();
    requestAnimationFrame(loop);
    window.addEventListener('resize', () => {
        resize();
        initStars();
    });
})();


/* ---- FLOATING SPARKLES ---- */
(function () {
    const field = document.getElementById('sparkleField');
    const chars = ['✦', '✧', '✴', '✸', '✹', '✺', '✻'];
    const colors = ['#c4b5fd', '#f0abfc', '#d946ef', '#a78bfa', '#ffffff'];

    for (let i = 0; i < 40; i++) {
        const sp = document.createElement('div');
        sp.className = 'sp';
        sp.style.cssText = `
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
            --dur: ${4 + Math.random() * 8}s;
            --delay: ${Math.random() * 10}s;
            --size: ${8 + Math.random() * 14}px;
            --color: ${colors[Math.floor(Math.random() * colors.length)]};
        `;

        const char = chars[Math.floor(Math.random() * chars.length)];
        sp.setAttribute('data-char', char);

        const inner = document.createElement('span');
        inner.textContent = char;
        inner.style.cssText = `
            position: absolute;
            font-size: ${8 + Math.random() * 14}px;
            color: ${colors[Math.floor(Math.random() * colors.length)]};
            top: 50%; left: 50%;
            transform: translate(-50%,-50%);
            line-height: 1;
            opacity: inherit;
            animation: twinkle ${1.5 + Math.random() * 3}s ${Math.random() * 3}s ease-in-out infinite alternate;
        `;
        sp.appendChild(inner);
        field.appendChild(sp);
    }
})();


/* ---- HEADER SCROLL ---- */
(function () {
    const header = document.getElementById('mainHeader');
    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 40);
    });
})();


/* ---- MOBILE MENU ---- */
(function () {
    const btn  = document.getElementById('mobileMenuBtn');
    const menu = document.getElementById('mobileMenu');
    if (!btn || !menu) return;

    /* Give each list item its stagger index */
    menu.querySelectorAll('li').forEach((li, i) => {
        li.style.setProperty('--item-index', i);
    });

    btn.addEventListener('click', () => {
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', String(!expanded));
        menu.classList.toggle('active', !expanded);
        document.body.style.overflow = !expanded ? 'hidden' : '';
    });

    /* Close menu when any link is clicked */
    menu.querySelectorAll('.mobile-link').forEach(link => {
        link.addEventListener('click', () => {
            btn.setAttribute('aria-expanded', 'false');
            menu.classList.remove('active');
            document.body.style.overflow = '';
        });
    });
})();


/* ---- FEATURES GALLERY ---- */
(function () {
    try {
        const track   = document.querySelector('.gallery-track');
        const cards   = document.querySelectorAll('.gallery-card');
        const dots    = document.querySelectorAll('.gallery-dots .dot');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const playBtn = document.getElementById('galleryPlay');

        if (!track || !cards.length) return;

        let current = 0;
        let playing = true;
        let timer   = null;

        function goTo(index) {
            current = (index + cards.length) % cards.length;
            track.style.transform = `translateX(-${current * 100}%)`;
            dots.forEach((d, i) => d.classList.toggle('active', i === current));
        }

        function startAuto() {
            clearInterval(timer);
            timer = setInterval(() => goTo(current + 1), 3500);
        }

        function stopAuto() {
            clearInterval(timer);
        }

        prevBtn && prevBtn.addEventListener('click', () => {
            goTo(current - 1);
            if (playing) startAuto();
        });

        nextBtn && nextBtn.addEventListener('click', () => {
            goTo(current + 1);
            if (playing) startAuto();
        });

        if (playBtn) {
            playBtn.addEventListener('click', () => {
                playing = !playing;
                playBtn.textContent = playing ? 'Pause' : 'Play';
                playing ? startAuto() : stopAuto();
            });
        }

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                goTo(i);
                if (playing) startAuto();
            });
        });

        goTo(0);
        startAuto();

    } catch (e) {
        console.warn('Gallery init failed:', e);
    }
})();


/* ---- SCROLL REVEAL ---- */
(function () {
    try {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('revealed');
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

    } catch (e) {
        /* Fallback: reveal everything immediately if observer is unsupported */
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('revealed'));
    }
})();

    </script>
</body>
</html>