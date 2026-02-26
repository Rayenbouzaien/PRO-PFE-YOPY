<?php /* Magical Aquarelle Éthérée - Game Lobby Single Page */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Magical Adventure Lobby</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

<style>

/* =========================
   ROOT VARIABLES
========================= */
:root {
    --bg-main: #FDFBF7;
    --rose: #F4C5D9;
    --blue: #A8DADC;
    --sage: #A3B18A;
    --lavender: #CDB4DB;
    --text-dark: #2D3142;
}

/* =========================
   GLOBAL
========================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Nunito', sans-serif;
    background: var(--bg-main);
    color: var(--text-dark);
    overflow: hidden;
    height: 100vh;
}

/* =========================
   FLOATING SPARKLES
========================= */
.sparkle {
    position: absolute;
    font-size: 18px;
    opacity: 0.4;
    animation: floatSparkle 12s infinite ease-in-out;
}

@keyframes floatSparkle {
    0% { transform: translateY(0px); opacity: 0.2; }
    50% { transform: translateY(-120px); opacity: 0.7; }
    100% { transform: translateY(0px); opacity: 0.2; }
}

/* =========================
   SCENE BASE
========================= */
.scene {
    position: absolute;
    width: 100%;
    height: 100%;
    padding: 60px;
    display: flex;
    justify-content: center;
    align-items: center;
}

#scene1 { z-index: 3; }
#scene2 { z-index: 2; transform: scale(0.2); opacity: 0; }
#scene3 { z-index: 1; transform: scale(0.2); opacity: 0; }

/* =========================
   GLASS PANEL
========================= */
.glass {
    background: rgba(255, 255, 255, 0.65);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.5);
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 20px 40px rgba(168,218,220,0.25);
    text-align: center;
}

/* =========================
   TYPOGRAPHY
========================= */
h1, h2 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 30px;
}

/* =========================
   BUTTONS
========================= */
.button-soft {
    background: var(--rose);
    border: none;
    padding: 18px 40px;
    font-size: 20px;
    border-radius: 50px;
    cursor: pointer;
    font-weight: 700;
    color: var(--text-dark);
    box-shadow: 0 10px 25px rgba(244,197,217,0.4);
    transition: all 0.3s ease;
}

.button-soft:hover {
    box-shadow: 0 15px 35px rgba(244,197,217,0.6);
}

.button-soft:active {
    transform: scale(0.95);
}

/* =========================
   CHARACTER GRID
========================= */
.character-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.character-card {
    background: rgba(255,255,255,0.7);
    padding: 30px;
    border-radius: 24px;
    cursor: pointer;
    box-shadow: 0 15px 30px rgba(168,218,220,0.3);
    transition: box-shadow 0.3s ease;
}

.character-card h3 {
    margin-top: 15px;
}

.character-avatar {
    width: 100px;
    height: 100px;
    margin: auto;
    background: var(--lavender);
    border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
}

/* =========================
   MINI GAMES
========================= */
.game-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.game-item {
    padding: 15px 25px;
    border-radius: 20px;
    background: var(--blue);
    cursor: pointer;
    box-shadow: 0 8px 20px rgba(168,218,220,0.3);
    transition: all 0.3s ease;
}

.game-item:active {
    transform: scale(0.95);
}

</style>
</head>
<body>

<!-- Sparkles -->
<div class="sparkle" style="top:80%;left:10%;">✦</div>
<div class="sparkle" style="top:70%;left:80%;animation-delay:2s;">✨</div>
<div class="sparkle" style="top:60%;left:50%;animation-delay:4s;">✧</div>
<div class="sparkle" style="top:85%;left:30%;animation-delay:6s;">✨</div>

<!-- Scene 1 -->
<section id="scene1" class="scene">
    <div class="glass">
        <h1>Magical Lobby</h1>
        <button id="startBtn" class="button-soft">Start Adventure</button>
    </div>
</section>

<!-- Scene 2 -->
<section id="scene2" class="scene">
    <div class="glass">
        <h2>Select Your Character</h2>
        <div class="character-grid">
            <div class="character-card">
                <div class="character-avatar"></div>
                <h3>Luna</h3>
            </div>
            <div class="character-card">
                <div class="character-avatar" style="background:#A8DADC;"></div>
                <h3>Nova</h3>
            </div>
            <div class="character-card">
                <div class="character-avatar" style="background:#A3B18A;"></div>
                <h3>Orion</h3>
            </div>
        </div>
    </div>
</section>

<!-- Scene 3 -->
<section id="scene3" class="scene">
    <div class="glass">
        <h2>Mini Games</h2>
        <div class="game-list">
            <div class="game-item">Puzzle Forest</div>
            <div class="game-item">Magic Memory</div>
            <div class="game-item">Treasure Quest</div>
        </div>
    </div>
</section>

<script>

/* =========================
   GSAP SCENE TRANSITION
========================= */
const startBtn = document.getElementById("startBtn");

startBtn.addEventListener("click", () => {
    const tl = gsap.timeline();

    tl.to("#scene1", {
        scale: 5,
        opacity: 0,
        ease: "power2.in",
        duration: 1
    })
    .to("#scene2", {
        scale: 1,
        opacity: 1,
        ease: "back.out(1.7)",
        duration: 1
    }, "-=0.4");
});

/* =========================
   CHARACTER HOVER ANIMATION
========================= */
document.querySelectorAll(".character-card").forEach(card => {

    card.addEventListener("mouseenter", () => {
        gsap.to(card, {
            scale: 1.08,
            rotation: 3,
            duration: 0.3,
            yoyo: true,
            repeat: 1
        });
    });

    card.addEventListener("mouseleave", () => {
        gsap.to(card, {
            scale: 1,
            rotation: 0,
            duration: 0.3
        });
    });

});

</script>

</body>
</html>