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

<link rel="icon" type="image/png" href="/assets/favicon.png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,700;0,900;1,300;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="preload" href="/assets/nav-bar_logo.png" as="image">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href ="../ass"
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
                    <a href="login.php" class="btn-login d-none d-sm-block">Login</a>
                    <a href="signup.php" class="btn-signup d-none d-sm-flex">Sign Up ✦</a>
                    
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
                    <li><a href="login.php" class="mobile-link" style="color: var(--lavender); font-size: 22px;">Login</a></li>
                    <li><a href="signup.php" class="mobile-link" style="color: var(--magenta); font-size: 22px;">Sign Up ✦</a></li>
                </ul>
            </nav>
        </div>

        <!-- HERO -->
        <section id="home" class="hero d-flex align-items-center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0 py-5">
                        <div class="hero-badge d-inline-flex align-items-center gap-2 px-3 py-1 mb-4">
                            <!-- FIX 2 applied: .hero-dot instead of .dot -->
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
                            <a href="signup.php" class="cta-primary">Get Started ✦</a>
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
                                <span style="font-size: 120px; filter: drop-shadow(0 0 20px rgba(240,0,245,0.5));">🦄</span>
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

        <!-- FIX 4: Features section now correctly contains ONLY its heading/intro.
             The gallery section sits OUTSIDE the container as a full-width sibling. -->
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

            <!-- Gallery lives inside the section but outside the container for correct full-width behaviour -->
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
                        <!-- FIX 3 applied: dots wrapped in .gallery-dots for scoped CSS -->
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
                        <a href="signup.php" class="cta-primary d-inline-flex mb-5">Start Protecting Your Child ✦</a>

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
                        <div class="video-frame w-100 mx-auto bg-dark d-flex align-items-center justify-content-center" style="max-width: 600px; height: 400px; position: relative;">
                            <div class="text-center">
                                <div class="play-icon text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 24px; cursor: pointer; transition: transform 0.2s;">▶</div>
                                <div class="text-white-50 font-italic">Une IA sans boîte noire</div>
                            </div>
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
                    <a href="signup.php" class="cta-primary">Get Started Free ✦</a>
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
                    <div class="col-6 col-lg-3 mt-4 mt-lg-0">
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

    <script>
        /* ---- MOBILE MENU ---- */
        (function() {
            const btn = document.getElementById("mobileMenuBtn");
            const menu = document.getElementById("mobileMenu");
            const menuLinks = menu.querySelectorAll("li");

            menuLinks.forEach((link, index) => {
                link.style.setProperty('--item-index', index);
            });

            btn.addEventListener("click", () => {
                const isActive = menu.classList.toggle("active");
                btn.setAttribute("aria-expanded", isActive);
                document.body.style.overflow = isActive ? "hidden" : "";
            });

            menuLinks.forEach(link => {
                link.addEventListener("click", () => {
                    menu.classList.remove("active");
                    btn.setAttribute("aria-expanded", "false");
                    document.body.style.overflow = "";
                });
            });
        })();

        /* ---- STARS CANVAS ---- */
        (function() {
            const canvas = document.getElementById('starCanvas');
            const ctx = canvas.getContext('2d');
            let stars = [];

            function resize() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }

            function initStars() {
                stars = [];
                for (let i = 0; i < 150; i++) {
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

            function loop(t) {
                drawStars(t * 0.001);
                requestAnimationFrame(loop);
            }

            resize();
            initStars();
            requestAnimationFrame(loop);
            window.addEventListener('resize', () => { resize(); initStars(); });
        })();

        /* ---- SPARKLES ---- */
        (function() {
            const field = document.getElementById('sparkleField');
            const chars = ['✦', '✧', '✴', '✸', '✹', '✺', '✻'];
            const colors = ['#c4b5fd', '#f0abfc', '#d946ef', '#a78bfa', '#ffffff'];

            for (let i = 0; i < 35; i++) {
                const sp = document.createElement('div');
                sp.className = 'sp';
                sp.style.cssText = `
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    --dur: ${4 + Math.random() * 8}s;
                    --delay: ${Math.random() * 10}s;
                `;
                const inner = document.createElement('span');
                inner.textContent = chars[Math.floor(Math.random() * chars.length)];
                inner.style.cssText = `
                    position: absolute;
                    font-size: ${8 + Math.random() * 14}px;
                    color: ${colors[Math.floor(Math.random() * colors.length)]};
                    top: 50%; left: 50%;
                    transform: translate(-50%,-50%);
                    line-height: 1; opacity: inherit;
                    animation: twinkle ${1.5 + Math.random() * 3}s ${Math.random() * 3}s ease-in-out infinite alternate;
                `;
                sp.appendChild(inner);
                field.appendChild(sp);
            }
        })();

        /* ---- HEADER SCROLL ---- */
        (function() {
            const header = document.getElementById('mainHeader');
            window.addEventListener('scroll', () => {
                header.classList.toggle('scrolled', window.scrollY > 40);
            });
        })();

        /* ---- SCROLL REVEAL ---- */
        (function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) entry.target.classList.add('revealed');
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        })();

        /* ---- FEATURES GALLERY
             FIX 1: Removed duplicate declarations. Single, clean block. ---- */
        (function() {
            const track    = document.querySelector(".gallery-track");
            const cards    = document.querySelectorAll(".gallery-card");
            const dots     = document.querySelectorAll(".gallery-dots .dot");
            const playBtn  = document.getElementById("galleryPlay");
            const prevBtn  = document.getElementById("prevBtn");
            const nextBtn  = document.getElementById("nextBtn");

            let index   = 0;
            let playing = true;

            function updateGallery(i) {
                track.style.transform = `translateX(-${i * 100}%)`;
                dots.forEach(d => d.classList.remove("active"));
                dots[i].classList.add("active");
                index = i;
            }

            dots.forEach((dot, i) => dot.addEventListener("click", () => updateGallery(i)));

            function next() {
                updateGallery((index + 1) % cards.length);
            }

            function prev() {
                updateGallery((index - 1 + cards.length) % cards.length);
            }

            nextBtn.addEventListener("click", next);
            prevBtn.addEventListener("click", prev);

            let autoplay = setInterval(next, 4500);

            playBtn.addEventListener("click", () => {
                if (playing) {
                    clearInterval(autoplay);
                    playBtn.textContent = "Play";
                } else {
                    autoplay = setInterval(next, 4500);
                    playBtn.textContent = "Pause";
                }
                playing = !playing;
            });
        })();
    </script>
</body>
</html>