<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>YOPY — Helping Families Grow Brighter ✨</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,700;0,900;1,300;1,700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href ="/assets/css/style.css">
</head>

<body>

    <canvas id="starCanvas"></canvas>
    <div class="sparkle-field" id="sparkleField"></div>

    <div class="page-wrapper">

        <header id="mainHeader" class="d-flex align-items-center w-100 px-3 px-md-5">
            <div class="container-fluid d-flex justify-content-between align-items-center px-0">
                <a href="#" class="text-decoration-none d-flex align-items-center gap-2">
                    <div class="logo-mark text-white"><img src="../assets/nav-bar_logo.png" alt="logo" class="w-100 h-26 object-fit-contain"></div>
                    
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
                    <a href="signup.php" class="btn-signup">Sign Up ✦</a>
                </div>
            </div>
        </header>

        <section id="home" class="hero d-flex align-items-center">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0 py-5">
                        <div class="hero-badge d-inline-flex align-items-center gap-2 px-3 py-1 mb-4">
                            <span class="dot"></span> Trusted by families worldwide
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
                            <a href="signup.php" class="cta-primary d-inline-flex align-items-center gap-2">Get Started ✦</a>
                            <a href="#awareness" class="cta-secondary d-inline-flex align-items-center gap-2">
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
                        <div class="hero-card-float w-75">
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

                            
                                <img src="../assets/logo_with_character-removebg-preview.png" alt="YOPY Family Character" class="w-100 h-100 object-fit-contain">
                                <div class="font-italic fw-light position-relative z-2 mt-3" style="color: var(--lavender); font-family: var(--font-display);">"Our family, our magic"</div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </section>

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

        <section id="features" class="py-5 position-relative z-3 my-5">
            <div class="container">
                <div class="reveal mb-5 text-center text-lg-start">
                    <span class="text-uppercase fw-bold letter-spacing-3 mb-2 d-inline-block" style="color: var(--magenta); font-size: 12px; letter-spacing: 3px;">Core Features</span>
                    <h2 class="section-title">Everything a family needs<br><em>in one magical place</em></h2>
                    <p class="text-white-50 mt-3 mx-auto mx-lg-0" style="max-width: 520px;">
                        YOPY combines cutting-edge AI insights with child-friendly design to create
                        a safe, enriching digital environment for the whole family.
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-lg-8 col-md-12 reveal delay-1">
                        <div class="feat-card d-flex flex-column flex-md-row align-items-center gap-4">
                            <div class="flex-grow-1">
                                <div class="feat-icon text-white mb-3" style="background: rgba(124, 58, 237, 0.25);">🧠</div>
                                <h3 class="fs-5 fw-bold text-white mb-2">Behavior Insights Dashboard</h3>
                                <p class="text-white-50 fs-6 mb-0">Real-time intelligence on your child's emotional patterns and digital habits. Our AI analyzes play sessions to surface meaningful signals.</p>
                            </div>
                            <div class="d-none d-md-flex align-items-center justify-content-center rounded-4 w-50 h-100 fs-1 border border-secondary" style="background: linear-gradient(135deg, rgba(124,58,237,0.2), rgba(217,70,239,0.15)); min-height:180px;">🔍✨</div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 reveal delay-2">
                        <div class="feat-card">
                            <div class="feat-icon mb-3" style="background: rgba(217, 70, 239, 0.22);">🎮</div>
                            <h3 class="fs-5 fw-bold text-white mb-2">Safe Mini-Games</h3>
                            <p class="text-white-50 fs-6 mb-0">Engaging games built around developmental milestones contributing to understanding your child's growth.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 reveal delay-1">
                        <div class="feat-card">
                            <div class="feat-icon mb-3" style="background: rgba(168, 85, 247, 0.22);">👨‍👩‍👧</div>
                            <h3 class="fs-5 fw-bold text-white mb-2">Parent Dashboard</h3>
                            <p class="text-white-50 fs-6 mb-0">A sleek, privacy-first control center. Monitor screen time, review alerts, and access expert guidance.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 reveal delay-2">
                        <div class="feat-card">
                            <div class="feat-icon mb-3" style="background: rgba(244, 114, 182, 0.22);">🌟</div>
                            <h3 class="fs-5 fw-bold text-white mb-2">Character World</h3>
                            <p class="text-white-50 fs-6 mb-0">Children choose their magical companion that grows alongside them, creating emotional investment.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-12 reveal delay-1">
                        <div class="feat-card">
                            <div class="feat-icon mb-3" style="background: rgba(196, 181, 253, 0.18);">🔔</div>
                            <h3 class="fs-5 fw-bold text-white mb-2">Smart Alerts</h3>
                            <p class="text-white-50 fs-6 mb-0">Color-coded priority notifications keep parents informed the moment something needs attention.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="awareness" class="py-5 my-5 position-relative z-3">
            <div class="container">
                <div class="row align-items-center gx-5 gy-5">
                    <div class="col-lg-6 reveal text-center text-lg-start">
                        <span class="text-uppercase fw-bold mb-2 d-inline-block" style="color: var(--magenta); font-size: 12px; letter-spacing: 3px;">Child Safety Awareness</span>
                        <h2 class="section-title">Why digital safety<br><em>matters now</em></h2>
                        <p class="text-white-50 mt-3 mb-4 mx-auto mx-lg-0" style="max-width: 480px;">
                            Children spend more time in digital spaces than ever. YOPY helps parents stay ahead of risks while nurturing healthy, balanced development.
                        </p>
                        <a href="signup.php" class="cta-primary d-inline-flex mb-5">Start Protecting Your Child ✦</a>

                        <div class="row g-3 reveal delay-2 text-start">
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-num">7h</div>
                                    <div class="text-white-50" style="font-size:12px;">Avg daily screen time (aged 8-12)</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-box">
                                    <div class="stat-num">1 in 3</div>
                                    <div class="text-white-50" style="font-size:12px;">Experience cyberbullying before 15</div>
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
                                    <div class="text-white-50" style="font-size:12px;">YOPY parents feel more informed</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 reveal delay-2">
                        <div class="video-frame w-100 mx-auto" style="max-width: 600px;  ">
                            <video  controls style="max-height: 400px;">
                              <source src="../assets/Une_IA_sans_boîte_noire.mp4" type="video/mp4" >
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="team" class="py-5 my-5 position-relative z-3">
            <div class="container text-center">
                <div class="reveal mb-5">
                    <span class="text-uppercase fw-bold mb-2 d-inline-block" style="color: var(--magenta); font-size: 12px; letter-spacing: 3px;">The People Behind YOPY</span>
                    <h2 class="section-title">Built with <em>heart & science</em></h2>
                </div>

                <div class="row justify-content-center g-4">
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-1">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">🧑‍💻</div>
                            <div class="fs-6 fw-bold text-white mb-1">Your Name</div>
                            <div class="text-white-50" style="font-size: 12px;">AI & Security Lead</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-2">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">👩‍🎨</div>
                            <div class="fs-6 fw-bold text-white mb-1">Team Member</div>
                            <div class="text-white-50" style="font-size: 12px;">UX & Product Design</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-1">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">🧑‍🔬</div>
                            <div class="fs-6 fw-bold text-white mb-1">Team Member</div>
                            <div class="text-white-50" style="font-size: 12px;">Child Psychology</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3 d-flex justify-content-center reveal delay-2">
                        <div class="team-card w-100" style="max-width: 240px;">
                            <div class="team-avatar">👩‍💼</div>
                            <div class="fs-6 fw-bold text-white mb-1">Team Member</div>
                            <div class="text-white-50" style="font-size: 12px;">Growth & Partnerships</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="container mb-5 pb-5">
            <div class="cta-banner reveal p-4 p-md-5 text-center shadow-lg position-relative overflow-hidden">
                <h2 class="text-white fw-bold mb-3" style="font-family: var(--font-display); font-size: clamp(28px, 4vw, 48px);">Start your family's journey today ✨</h2>
                <p class="text-white-50 mx-auto mb-4" style="max-width: 460px;">Join thousands of families already using YOPY to build brighter, safer digital futures for their children.</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap position-relative z-2">
                    <a href="signup.php" class="cta-primary">Get Started Free ✦</a>
                    <a href="#features" class="cta-secondary">See All Features</a>
                </div>
            </div>
        </div>

        <footer class="pt-5 pb-4 border-top" style="background: rgba(0,0,0,0.5); border-color: rgba(196,181,253,0.08)!important; backdrop-filter: blur(10px);">
            <div class="container">
                <div class="row gy-5 gx-md-5 mb-5">
                    <div class="col-lg-5">
                        <a href="#" class="text-decoration-none d-flex align-items-center gap-2 mb-3">
                            <div class="logo-mark text-white">✦</div>
                            <span class="logo-text">YOPY</span>
                        </a>
                        <p class="text-white-50 pe-lg-5" style="font-size: 14px;">Helping families grow brighter through intelligent, safe, and magical digital experiences.</p>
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
                    <p class="mb-3 mb-md-0 text-white-50" style="font-size: 13px;">© 2025 YOPY. All rights reserved.</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="text-white text-decoration-none rounded-circle d-flex align-items-center justify-content-center border" style="width:36px; height:36px; background: rgba(255,255,255,0.07); border-color: var(--glass-border)!important;">𝕏</a>
                        <a href="#" class="text-white text-decoration-none rounded-circle d-flex align-items-center justify-content-center border" style="width:36px; height:36px; background: rgba(255,255,255,0.07); border-color: var(--glass-border)!important;">in</a>
                    </div>
                </div>
            </div>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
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
        (function() {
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
                sp.style.setProperty('--char', `"${chars[Math.floor(Math.random() * chars.length)]}"`);
                // Override ::before content dynamically
                const char = chars[Math.floor(Math.random() * chars.length)];
                sp.setAttribute('data-char', char);
                // Use a child span instead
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
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                    }
                });
            }, {
                threshold: 0.12
            });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        })();
    </script>
</body>

</html>