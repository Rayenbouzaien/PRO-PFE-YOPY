<?php
// Simple front controller for auth routes.
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($basePath === '/') {
    $basePath = '';
}
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
    $requestPath = substr($requestPath, strlen($basePath));
}
if ($requestPath === '') {
    $requestPath = '/';
}

if (in_array($requestPath, ['/auth/login', '/auth/register', '/auth/logout', '/auth/forgot', '/auth/reset'], true)) {
    require_once __DIR__ . '/controllers/AuthController.php';
    require_once __DIR__ . '/models/UserModel.php';
    require_once __DIR__ . '/models/PasswordResetModel.php';
    $controller = new Controllers\AuthController();
    if ($requestPath === '/auth/login') {
        $controller->login();
    } elseif ($requestPath === '/auth/register') {
        $controller->register();
    } elseif ($requestPath === '/auth/forgot') {
        $controller->forgotPassword();
    } elseif ($requestPath === '/auth/reset') {
        $controller->resetPassword();
    } else {
        $controller->logout();
    }
    exit;
}
?>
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
<link rel="stylesheet" href="/PRO-PFE-YOPY/yopy-platform/public/css/style.css">
<script src="/PRO-PFE-YOPY/yopy-platform/public/js/ui/main.js" defer></script>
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
                    <a href="<?= $basePath ?>/auth/login" class="btn-login d-none d-sm-block">Login</a>
                    <a href="<?= $basePath ?>/auth/register" class="btn-signup d-none d-sm-flex">Sign Up ✦</a>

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
                    <li><a href="<?= $basePath ?>/auth/login" class="mobile-link" style="color: var(--lavender); font-size: 22px;">Login</a></li>
                    <li><a href="<?= $basePath ?>/auth/register" class="mobile-link" style="color: var(--magenta); font-size: 22px;">Sign Up ✦</a></li>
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
                            <a href="<?= $basePath ?>/auth/register" class="cta-primary">Get Started ✦</a>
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
                        <a href="<?= $basePath ?>/auth/register" class="cta-primary d-inline-flex mb-5">Start Protecting Your Child ✦</a>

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
                    <a href="<?= $basePath ?>/auth/register" class="cta-primary">Get Started Free ✦</a>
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
    

</body>
</html>