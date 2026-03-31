<?php
// views/child/games/spelling_bee.php
// YOPY Spelling Bee | Harry Potter Theme
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    header('Location: ../../../views/auth/login.php'); exit;
}
$nickname  = htmlspecialchars($_SESSION['username']  ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOPY — Spelling Bee ⚡ Hogwarts Edition</title>
    <link href="https://fonts.googleapis.com/css2?family=MedievalSharp&family=Cinzel:wght@400;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=UnifrakturMaguntia&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/TextPlugin.min.js"></script>
    <style>
        :root {
            --gold:        #c9a84c;
            --gold-light:  #f0d080;
            --gold-deep:   #7a5c1e;
            --scarlet:     #740001;
            --scarlet-light:#ae0001;
            --parchment:   #f5e6c8;
            --parchment-d: #e8d5a3;
            --dark:        #0d0d0d;
            --dark-mid:    #1a1008;
            --dark-warm:   #2a1f0a;
            --stone:       #3d3426;
            --stone-light: #5c4f38;
            --ink:         #1a1008;
            --smoke:       rgba(200,180,120,0.12);
            --glow-gold:   0 0 20px rgba(201,168,76,0.6), 0 0 40px rgba(201,168,76,0.3);
            --glow-red:    0 0 20px rgba(174,0,1,0.6), 0 0 40px rgba(174,0,1,0.3);
            --shadow-deep: 0 20px 60px rgba(0,0,0,0.8);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Crimson Text', serif;
            background: var(--dark);
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--parchment);
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20'><text y='18' font-size='18'>✦</text></svg>") 10 10, auto;
        }

        /* ── Hogwarts Castle Background ── */
        .castle-bg {
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse at 50% 100%, #3a1f00 0%, #1a0a00 40%, #000 100%);
            overflow: hidden;
        }
        .castle-bg::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                /* Stars */
                radial-gradient(1px 1px at 10% 5%, white, transparent),
                radial-gradient(1px 1px at 25% 12%, white, transparent),
                radial-gradient(1.5px 1.5px at 40% 3%, rgba(255,255,255,0.8), transparent),
                radial-gradient(1px 1px at 55% 8%, white, transparent),
                radial-gradient(1.5px 1.5px at 70% 4%, rgba(255,255,255,0.7), transparent),
                radial-gradient(1px 1px at 85% 11%, white, transparent),
                radial-gradient(1px 1px at 92% 6%, white, transparent),
                radial-gradient(1px 1px at 15% 20%, rgba(255,255,255,0.5), transparent),
                radial-gradient(1.5px 1.5px at 60% 15%, rgba(255,255,255,0.6), transparent),
                radial-gradient(1px 1px at 80% 18%, rgba(255,255,255,0.5), transparent),
                radial-gradient(1px 1px at 33% 25%, rgba(255,255,255,0.4), transparent),
                radial-gradient(1px 1px at 48% 22%, rgba(255,255,255,0.5), transparent),
                radial-gradient(1px 1px at 72% 28%, rgba(255,255,255,0.4), transparent);
        }

        /* SVG Castle silhouette */
        .castle-silhouette {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            width: 100%; height: 60vh;
            z-index: 1;
            pointer-events: none;
        }

        /* Animated moon */
        .moon {
            position: fixed;
            top: 8%; right: 12%;
            width: 90px; height: 90px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #fff9e6, #f0d080 60%, #c9a84c);
            box-shadow: 0 0 30px rgba(240,208,128,0.5), 0 0 80px rgba(201,168,76,0.25);
            z-index: 2;
        }

        /* Flying particles (sparks) */
        #sparks-canvas {
            position: fixed; inset: 0;
            pointer-events: none; z-index: 3;
        }

        /* Floating candles */
        .candle {
            position: fixed;
            pointer-events: none; z-index: 2;
            display: flex; flex-direction: column; align-items: center;
        }
        .candle-flame {
            width: 6px; height: 10px;
            background: radial-gradient(ellipse at 50% 80%, #fff176, #ffb300 60%, transparent);
            border-radius: 50% 50% 30% 30%;
            animation: flicker 1.5s ease-in-out infinite alternate;
            filter: blur(0.5px);
        }
        .candle-body {
            width: 8px; height: 32px;
            background: linear-gradient(to right, #e8e0c8, #fff8ee, #d4c9a8);
            border-radius: 2px 2px 3px 3px;
        }
        .candle-drip {
            width: 10px; height: 4px;
            background: rgba(255,248,238,0.6);
            border-radius: 0 0 4px 4px;
        }
        @keyframes flicker {
            0%   { transform: scaleX(1) scaleY(1) translateY(0); opacity: 1; }
            50%  { transform: scaleX(0.8) scaleY(1.2) translateY(-1px); opacity: 0.9; }
            100% { transform: scaleX(1.1) scaleY(0.9) translateY(1px); opacity: 0.95; }
        }

        /* Mist layer */
        .mist {
            position: fixed; inset: 0; z-index: 2;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 20% 90%, rgba(100,60,20,0.3), transparent 50%),
                radial-gradient(ellipse at 80% 95%, rgba(80,40,10,0.25), transparent 45%),
                radial-gradient(ellipse at 50% 85%, rgba(120,80,30,0.15), transparent 60%);
        }

        /* ── Main layout ── */
        .main-wrapper {
            position: relative; z-index: 10;
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        /* ── Topbar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 32px;
            background: linear-gradient(to bottom, rgba(10,5,0,0.98), rgba(20,10,0,0.95));
            border-bottom: 2px solid var(--gold-deep);
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 4px 30px rgba(0,0,0,0.7), 0 1px 0 rgba(201,168,76,0.2);
        }
        .topbar::before {
            content: '⚜';
            position: absolute; left: 50%; transform: translateX(-50%);
            color: var(--gold); font-size: 22px; opacity: 0.4;
        }
        .topbar-logo {
            font-family: 'UnifrakturMaguntia', cursive;
            font-size: 28px; color: var(--gold);
            text-shadow: var(--glow-gold);
            letter-spacing: 2px;
        }
        .topbar-center { display: flex; gap: 20px; align-items: center; }

        .hud-orb {
            display: flex; align-items: center; gap: 8px;
            padding: 6px 18px;
            background: rgba(201,168,76,0.1);
            border: 1px solid var(--gold-deep);
            border-radius: 4px;
            font-family: 'Cinzel', serif; font-size: 14px;
            color: var(--gold-light);
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.05);
        }
        .hud-orb .label { font-size: 10px; color: var(--gold-deep); letter-spacing: 2px; text-transform: uppercase; display: block; }
        .hud-orb .value { font-size: 20px; font-weight: 700; color: var(--gold-light); }

        .lives-display { display: flex; gap: 6px; align-items: center; }
        .life-icon { font-size: 22px; transition: all .4s; filter: drop-shadow(0 0 6px rgba(201,168,76,0.8)); }
        .life-icon.lost { filter: grayscale(1) brightness(0.3); transform: scale(0.7); }

        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .player-badge {
            font-family: 'Cinzel', serif; font-size: 12px; color: var(--parchment-d);
            padding: 5px 14px; border: 1px solid var(--stone-light); border-radius: 3px;
            background: rgba(255,255,255,0.03);
            letter-spacing: 1px;
        }
        .btn-back {
            font-family: 'Cinzel', serif; font-size: 12px;
            background: transparent; color: var(--gold-deep);
            border: 1px solid var(--gold-deep); border-radius: 3px;
            padding: 6px 16px; cursor: pointer; text-decoration: none;
            letter-spacing: 1px; transition: all .25s;
        }
        .btn-back:hover { color: var(--gold); border-color: var(--gold); background: rgba(201,168,76,0.08); }

        /* ── Divider ornament ── */
        .ornament { text-align: center; color: var(--gold); opacity: 0.5; letter-spacing: 12px; font-size: 14px; margin: 4px 0; }

        /* ── Panel / parchment card ── */
        .parchment {
            background:
                linear-gradient(135deg, rgba(245,230,200,0.97) 0%, rgba(232,213,163,0.97) 50%, rgba(225,200,150,0.97) 100%);
            border-radius: 4px;
            border: 2px solid var(--gold-deep);
            box-shadow:
                inset 0 0 40px rgba(120,80,20,0.15),
                0 0 0 1px rgba(201,168,76,0.2),
                var(--shadow-deep);
            position: relative;
            overflow: hidden;
            color: var(--ink);
        }
        .parchment::before {
            content: '';
            position: absolute; inset: 8px;
            border: 1px solid rgba(120,80,20,0.2);
            border-radius: 2px;
            pointer-events: none;
        }
        .parchment::after {
            content: '';
            position: absolute; inset: 0;
            background:
                radial-gradient(circle at 10% 10%, rgba(255,255,255,0.3), transparent 40%),
                radial-gradient(circle at 90% 90%, rgba(100,60,0,0.1), transparent 40%);
            pointer-events: none;
        }
        .corner-ornament {
            position: absolute; font-size: 22px; color: var(--gold-deep); opacity: 0.5; z-index: 1; line-height: 1;
        }
        .corner-ornament.tl { top: 10px; left: 12px; }
        .corner-ornament.tr { top: 10px; right: 12px; transform: scaleX(-1); }
        .corner-ornament.bl { bottom: 10px; left: 12px; transform: scaleY(-1); }
        .corner-ornament.br { bottom: 10px; right: 12px; transform: scale(-1); }

        /* ── DIFFICULTY SCREEN ── */
        #screen-difficulty {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            min-height: calc(100vh - 72px);
            gap: 28px; padding: 24px 16px;
        }

        .school-crest {
            font-size: 64px; text-align: center;
            animation: crestGlow 3s ease-in-out infinite;
            filter: drop-shadow(0 0 20px rgba(201,168,76,0.8));
        }
        @keyframes crestGlow {
            0%,100% { filter: drop-shadow(0 0 20px rgba(201,168,76,0.8)); }
            50%      { filter: drop-shadow(0 0 40px rgba(201,168,76,1)) drop-shadow(0 0 10px #fff); }
        }

        .screen-title {
            font-family: 'UnifrakturMaguntia', cursive;
            font-size: 52px; color: var(--gold);
            text-shadow: var(--glow-gold);
            text-align: center; line-height: 1.1;
        }
        .screen-subtitle {
            font-family: 'Cinzel', serif; font-size: 13px;
            color: var(--gold-deep); letter-spacing: 3px;
            text-align: center; text-transform: uppercase;
        }

        .diff-panel {
            width: min(880px, 94vw);
            padding: 36px 32px 40px;
        }
        .diff-panel-inner { position: relative; z-index: 1; }
        .diff-panel-title {
            font-family: 'Cinzel', serif; font-size: 22px; font-weight: 700;
            color: var(--ink); text-align: center; margin-bottom: 8px;
            letter-spacing: 2px;
        }
        .diff-panel-sub { font-size: 15px; color: #6b5a3a; text-align: center; margin-bottom: 28px; font-style: italic; }

        .difficulty-cards { display: flex; gap: 18px; flex-wrap: wrap; justify-content: center; margin-bottom: 32px; }
        .diff-card {
            background: linear-gradient(135deg, rgba(255,248,220,0.9), rgba(240,220,170,0.9));
            border: 2px solid rgba(120,80,20,0.3);
            border-radius: 4px; padding: 26px 22px; text-align: center;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3), inset 0 1px 0 rgba(255,255,255,0.4);
            cursor: pointer; transition: all .3s; min-width: 160px;
            position: relative;
        }
        .diff-card::before {
            content: ''; position: absolute; inset: 0;
            border: 1px solid transparent; border-radius: 3px;
            transition: border-color .3s;
        }
        .diff-card:hover { transform: translateY(-8px) rotate(-1deg); border-color: var(--gold); box-shadow: 0 16px 40px rgba(0,0,0,0.5), var(--glow-gold); }
        .diff-card:hover::before { border-color: rgba(201,168,76,0.4); }
        .diff-card.selected { border-color: var(--gold); background: linear-gradient(135deg, rgba(255,248,220,1), rgba(245,225,155,1)); box-shadow: 0 12px 32px rgba(0,0,0,0.4), var(--glow-gold); }

        .diff-icon { font-size: 42px; margin-bottom: 10px; display: block; }
        .diff-name { font-family: 'Cinzel', serif; font-size: 18px; font-weight: 700; color: var(--scarlet); margin-bottom: 6px; letter-spacing: 1px; }
        .diff-info { font-size: 12px; color: #6b5a3a; line-height: 1.7; font-style: italic; }
        .diff-badge {
            margin-top: 10px; padding: 4px 14px;
            background: var(--scarlet); border-radius: 2px;
            font-family: 'Cinzel', serif; font-size: 11px; color: var(--gold-light);
            letter-spacing: 1px; display: inline-block;
        }

        .btn-start {
            font-family: 'UnifrakturMaguntia', cursive; font-size: 26px;
            background: linear-gradient(135deg, var(--scarlet) 0%, #9b0000 50%, var(--scarlet-light) 100%);
            color: var(--gold-light); border: 2px solid var(--gold-deep);
            border-radius: 3px; padding: 14px 52px; cursor: pointer;
            box-shadow: 0 6px 24px rgba(116,0,1,0.6), inset 0 1px 0 rgba(255,255,255,0.1);
            transition: all .25s; letter-spacing: 2px;
            display: block; margin: 0 auto;
            text-shadow: 0 2px 0 rgba(0,0,0,0.3);
        }
        .btn-start:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(116,0,1,0.7), var(--glow-red); }

        /* ── GAME SCREEN ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 24px 16px 50px; gap: 20px;
        }

        .game-panel {
            width: min(780px, 94vw);
            padding: 32px 28px 36px;
        }

        /* ── Dumbledore figure ── */
        #dumbledore-stage {
            display: flex; flex-direction: column; align-items: center;
            gap: 0; position: relative; margin-bottom: 8px;
        }

        #dumbledore-wrap {
            position: relative; width: 160px; height: 220px;
            cursor: pointer;
        }

        /* SVG Dumbledore */
        #dumbledore-svg {
            width: 100%; height: 100%;
            filter: drop-shadow(0 8px 20px rgba(0,0,0,0.5));
            transform-origin: bottom center;
        }

        .speech-bubble {
            position: absolute;
            top: -28px; left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, rgba(245,230,200,0.98), rgba(235,215,165,0.98));
            border: 2px solid var(--gold-deep);
            border-radius: 12px;
            padding: 10px 18px;
            font-family: 'Cinzel', serif;
            font-size: 13px; color: var(--ink);
            white-space: nowrap;
            opacity: 0; pointer-events: none;
            box-shadow: 0 4px 16px rgba(0,0,0,0.4);
            z-index: 20;
            min-width: 200px; text-align: center;
        }
        .speech-bubble::after {
            content: ''; position: absolute;
            bottom: -10px; left: 50%; transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: var(--gold-deep);
        }
        .speech-bubble.show { opacity: 1; }

        #dore-label {
            font-family: 'Cinzel', serif; font-size: 12px;
            color: var(--gold-deep); letter-spacing: 2px; text-align: center;
            text-transform: uppercase; margin-top: 8px;
        }

        /* ── Word badge ── */
        .word-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 18px;
            background: rgba(116,0,1,0.15); border: 1px solid rgba(116,0,1,0.4);
            border-radius: 3px;
            font-family: 'Cinzel', serif; font-size: 12px;
            color: var(--scarlet-light); letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* ── Spell input ── */
        .spell-input-wrap { position: relative; width: min(400px, 90%); margin: 0 auto; }
        #spell-input {
            width: 100%; padding: 16px 22px;
            font-family: 'Cinzel', serif; font-size: 22px; font-weight: 700;
            letter-spacing: 5px; text-align: center;
            background: linear-gradient(135deg, rgba(245,230,200,0.95), rgba(230,210,160,0.95));
            border: 2px solid var(--gold-deep); border-radius: 3px;
            outline: none; color: var(--ink);
            box-shadow: inset 0 3px 8px rgba(0,0,0,0.15), 0 4px 16px rgba(0,0,0,0.3);
            transition: border-color .25s, box-shadow .25s;
            text-transform: lowercase;
        }
        #spell-input::placeholder { color: rgba(120,80,20,0.35); letter-spacing: 2px; font-size: 14px; }
        #spell-input:focus { border-color: var(--gold); box-shadow: inset 0 3px 8px rgba(0,0,0,0.15), 0 0 0 3px rgba(201,168,76,0.2), var(--glow-gold); }
        #spell-input.correct { border-color: #2d7a2d; box-shadow: inset 0 3px 8px rgba(0,0,0,0.1), 0 0 0 3px rgba(45,122,45,0.3), 0 0 20px rgba(45,200,45,0.4); }
        #spell-input.wrong   { border-color: var(--scarlet); box-shadow: inset 0 3px 8px rgba(0,0,0,0.15), 0 0 0 3px rgba(116,0,1,0.4), var(--glow-red); animation: shakeSpell .5s ease; }
        @keyframes shakeSpell { 0%,100%{transform:translateX(0)} 15%{transform:translateX(-12px) rotate(-1deg)} 45%{transform:translateX(12px) rotate(1deg)} 75%{transform:translateX(-8px)} }

        /* ── Feedback message ── */
        #feedback-msg {
            font-family: 'UnifrakturMaguntia', cursive;
            font-size: 28px; min-height: 40px; text-align: center;
            transition: all .25s; position: relative;
        }
        #feedback-msg.correct { color: #2d8c2d; text-shadow: 0 0 20px rgba(45,200,45,0.6); }
        #feedback-msg.wrong   { color: var(--scarlet-light); text-shadow: var(--glow-red); }
        #reveal-word {
            font-family: 'Cinzel', serif; font-size: 16px; font-weight: 700;
            letter-spacing: 4px; color: rgba(120,80,20,0.6); min-height: 24px; text-align: center;
        }

        /* ── Meaning box ── */
        #meaning-box {
            display: none; width: min(400px, 90%); margin: 0 auto;
            background: linear-gradient(135deg, rgba(240,225,185,0.95), rgba(225,205,150,0.95));
            border: 1px solid var(--gold-deep); border-left: 4px solid var(--scarlet);
            border-radius: 3px; padding: 14px 18px;
            font-size: 14px; color: #4a3520; line-height: 1.7; font-style: italic;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            animation: scrollReveal .4s ease;
        }
        #meaning-box.show { display: block; }
        #meaning-box strong { font-family: 'Cinzel', serif; color: var(--scarlet); font-style: normal; font-size: 12px; display: block; margin-bottom: 4px; letter-spacing: 1px; }
        @keyframes scrollReveal { from{opacity:0;transform:translateY(-10px) scaleY(0.9)} to{opacity:1;transform:translateY(0) scaleY(1)} }

        /* ── Controls ── */
        .game-controls { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
        .ctrl-btn {
            font-family: 'Cinzel', serif; font-size: 13px; letter-spacing: 1px;
            border-radius: 3px; padding: 10px 20px; cursor: pointer; transition: all .22s;
            border: 1px solid; text-transform: uppercase;
        }
        .ctrl-btn.primary {
            background: linear-gradient(135deg, var(--scarlet), #8b0000);
            color: var(--gold-light); border-color: var(--gold-deep);
            box-shadow: 0 4px 16px rgba(116,0,1,0.5);
        }
        .ctrl-btn.primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(116,0,1,0.6), var(--glow-red); }
        .ctrl-btn.secondary {
            background: rgba(201,168,76,0.1); color: var(--gold-deep);
            border-color: var(--gold-deep);
        }
        .ctrl-btn.secondary:hover { background: rgba(201,168,76,0.2); color: var(--gold); border-color: var(--gold); }
        .ctrl-btn.muted {
            background: rgba(255,255,255,0.04); color: rgba(200,180,130,0.6);
            border-color: rgba(120,80,20,0.3);
        }
        .ctrl-btn.muted:hover { background: rgba(255,255,255,0.08); color: rgba(200,180,130,0.9); }
        .ctrl-btn:disabled { opacity: .3; pointer-events: none; }

        /* ── Lightning flash overlay ── */
        #lightning-flash {
            position: fixed; inset: 0; z-index: 500;
            pointer-events: none; opacity: 0;
            background: linear-gradient(135deg, rgba(174,0,1,0.15), rgba(116,0,1,0.1));
            mix-blend-mode: screen;
        }

        /* ── Spell burst effect ── */
        #spell-burst {
            position: fixed; inset: 0; z-index: 499;
            pointer-events: none; display: none;
            display: flex; align-items: center; justify-content: center;
            font-family: 'UnifrakturMaguntia', cursive;
            font-size: 0px; color: var(--scarlet-light);
            text-shadow: var(--glow-red);
        }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(5,2,0,0.93); backdrop-filter: blur(12px);
            z-index: 600; flex-direction: column;
            align-items: center; justify-content: center; gap: 14px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }

        .result-crest { font-size: 80px; animation: bounceIn .8s cubic-bezier(.36,.07,.19,.97); filter: drop-shadow(0 0 30px rgba(201,168,76,1)); }
        @keyframes bounceIn { 0%{transform:scale(0) rotate(-20deg);opacity:0} 60%{transform:scale(1.2) rotate(5deg)} 100%{transform:scale(1) rotate(0);opacity:1} }

        .result-title {
            font-family: 'UnifrakturMaguntia', cursive;
            font-size: 52px; color: var(--gold);
            text-shadow: var(--glow-gold);
        }
        .result-score {
            font-family: 'Cinzel', serif; font-size: 28px; font-weight: 700;
            color: var(--parchment);
            border: 1px solid var(--gold-deep); padding: 10px 32px;
            background: rgba(201,168,76,0.08); border-radius: 3px;
        }
        .result-detail { font-family: 'Crimson Text', serif; font-size: 16px; font-style: italic; color: rgba(200,180,130,0.7); }
        .result-btns { display: flex; gap: 16px; flex-wrap: wrap; justify-content: center; margin-top: 8px; }

        .btn-play-again {
            font-family: 'Cinzel', serif; font-size: 16px; letter-spacing: 2px;
            background: linear-gradient(135deg, var(--scarlet), #8b0000);
            color: var(--gold-light); border: 2px solid var(--gold-deep);
            border-radius: 3px; padding: 14px 40px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(116,0,1,0.5); transition: all .22s;
        }
        .btn-play-again:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(116,0,1,0.7), var(--glow-red); }

        .btn-menu-out {
            font-family: 'Cinzel', serif; font-size: 16px; letter-spacing: 2px;
            background: transparent; color: var(--gold-deep);
            border: 2px solid var(--gold-deep); border-radius: 3px;
            padding: 14px 40px; cursor: pointer; transition: all .22s;
        }
        .btn-menu-out:hover { color: var(--gold); border-color: var(--gold); background: rgba(201,168,76,0.08); }

        .submitting-badge {
            display: none; position: fixed; bottom: 24px; right: 24px;
            background: rgba(20,10,0,0.95); border: 1px solid var(--gold-deep); border-radius: 3px;
            padding: 10px 18px; font-family: 'Cinzel', serif; font-size: 13px;
            color: var(--gold-deep); z-index: 700; letter-spacing: 1px;
            box-shadow: var(--shadow-deep);
        }
        .submitting-badge.show { display: block; }

        /* Runic separator */
        .rune-sep {
            text-align: center; color: var(--gold-deep); opacity: 0.5;
            font-size: 18px; letter-spacing: 16px; margin: 2px 0;
            user-select: none;
        }

        /* Wand cursor trail */
        .wand-trail {
            position: fixed; pointer-events: none; z-index: 999;
            width: 6px; height: 6px; border-radius: 50%;
            background: radial-gradient(circle, #fff 0%, var(--gold-light) 40%, transparent 100%);
            transform: translate(-50%, -50%);
            transition: opacity .5s;
        }

        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>
<body>

<!-- ── Backgrounds ── -->
<div class="castle-bg"></div>
<div class="moon" id="moon"></div>
<svg class="castle-silhouette" viewBox="0 0 1600 540" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMax slice">
    <defs>
        <linearGradient id="castleGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#1a0a00" stop-opacity="0.95"/>
            <stop offset="1" stop-color="#0d0500" stop-opacity="1"/>
        </linearGradient>
    </defs>
    <!-- Base ground -->
    <rect y="480" width="1600" height="60" fill="url(#castleGrad)"/>
    <!-- Left wing towers -->
    <rect x="0" y="200" width="60" height="340" fill="url(#castleGrad)"/>
    <polygon points="0,200 60,200 30,120" fill="#1a0a00"/>
    <rect x="15" y="150" width="8" height="20" fill="#c9a84c" opacity="0.6"/> <!-- window glow -->
    <rect x="80" y="280" width="50" height="260" fill="url(#castleGrad)"/>
    <polygon points="80,280 130,280 105,210" fill="#1a0a00"/>
    <rect x="150" y="320" width="80" height="220" fill="url(#castleGrad)"/>
    <polygon points="150,320 230,320 190,250" fill="#1a0a00"/>
    <!-- Central keep -->
    <rect x="550" y="80" width="110" height="460" fill="url(#castleGrad)"/>
    <polygon points="550,80 660,80 605,-10" fill="#0d0500"/>
    <!-- Central towers flanking -->
    <rect x="480" y="160" width="80" height="380" fill="url(#castleGrad)"/>
    <polygon points="480,160 560,160 520,80" fill="#1a0a00"/>
    <rect x="650" y="160" width="80" height="380" fill="url(#castleGrad)"/>
    <polygon points="650,160 730,160 690,80" fill="#1a0a00"/>
    <!-- Great hall body -->
    <rect x="320" y="350" width="160" height="190" fill="url(#castleGrad)"/>
    <rect x="720" y="350" width="160" height="190" fill="url(#castleGrad)"/>
    <!-- Battlements -->
    <rect x="320" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="350" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="380" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="410" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="440" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="720" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="750" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="780" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="810" y="340" width="20" height="20" fill="#1a0a00"/>
    <rect x="840" y="340" width="20" height="20" fill="#1a0a00"/>
    <!-- Right wing -->
    <rect x="880" y="260" width="90" height="280" fill="url(#castleGrad)"/>
    <polygon points="880,260 970,260 925,180" fill="#1a0a00"/>
    <rect x="980" y="300" width="70" height="240" fill="url(#castleGrad)"/>
    <polygon points="980,300 1050,300 1015,220" fill="#1a0a00"/>
    <rect x="1070" y="250" width="55" height="290" fill="url(#castleGrad)"/>
    <polygon points="1070,250 1125,250 1097,170" fill="#1a0a00"/>
    <rect x="1140" y="310" width="50" height="230" fill="url(#castleGrad)"/>
    <rect x="1200" y="280" width="60" height="260" fill="url(#castleGrad)"/>
    <polygon points="1200,280 1260,280 1230,200" fill="#1a0a00"/>
    <rect x="1270" y="220" width="70" height="320" fill="url(#castleGrad)"/>
    <polygon points="1270,220 1340,220 1305,130" fill="#1a0a00"/>
    <rect x="1360" y="300" width="80" height="240" fill="url(#castleGrad)"/>
    <rect x="1460" y="240" width="140" height="300" fill="url(#castleGrad)"/>
    <polygon points="1460,240 1600,240 1530,140" fill="#0d0500"/>
    <!-- Glowing windows -->
    <rect x="600" y="200" width="14" height="20" rx="7" fill="#c9a84c" opacity="0.7"/>
    <rect x="594" y="300" width="14" height="22" rx="7" fill="#c9a84c" opacity="0.5"/>
    <rect x="608" y="380" width="12" height="18" rx="6" fill="#f0a000" opacity="0.6"/>
    <rect x="510" y="260" width="10" height="16" rx="5" fill="#c9a84c" opacity="0.4"/>
    <rect x="680" y="260" width="10" height="16" rx="5" fill="#c9a84c" opacity="0.4"/>
    <rect x="1300" y="300" width="10" height="16" rx="5" fill="#c9a84c" opacity="0.4"/>
    <!-- Ground fill -->
    <rect y="480" width="1600" height="60" fill="#0d0500"/>
</svg>
<div class="mist"></div>
<canvas id="sparks-canvas"></canvas>

<!-- Floating candles -->
<div class="candle" id="candle-1" style="left:8%;top:20%;">
    <div class="candle-flame"></div><div class="candle-body"></div><div class="candle-drip"></div>
</div>
<div class="candle" id="candle-2" style="left:92%;top:28%;">
    <div class="candle-flame"></div><div class="candle-body"></div><div class="candle-drip"></div>
</div>
<div class="candle" id="candle-3" style="left:5%;top:55%;">
    <div class="candle-flame"></div><div class="candle-body"></div><div class="candle-drip"></div>
</div>
<div class="candle" id="candle-4" style="left:95%;top:60%;">
    <div class="candle-flame"></div><div class="candle-body"></div><div class="candle-drip"></div>
</div>

<!-- Lightning & burst -->
<div id="lightning-flash"></div>

<!-- Wand trail dots -->
<div class="wand-trail" id="wand-trail-1" style="opacity:0"></div>
<div class="wand-trail" id="wand-trail-2" style="opacity:0;width:4px;height:4px"></div>
<div class="wand-trail" id="wand-trail-3" style="opacity:0;width:3px;height:3px"></div>

<!-- ── Main wrapper ── -->
<div class="main-wrapper">

    <!-- ── Topbar ── -->
    <div class="topbar" id="topbar">
        <div class="topbar-logo">YOPY</div>
        <div class="topbar-center">
            <div class="hud-orb">
                <div><span class="label">House Points</span><span class="value" id="hud-score">0</span></div>
            </div>
            <div class="lives-display" id="lives-display">
                <span class="life-icon" id="life-0">⚡</span>
                <span class="life-icon" id="life-1">⚡</span>
                <span class="life-icon" id="life-2">⚡</span>
            </div>
        </div>
        <div class="topbar-right">
            <div class="player-badge">✦ <?= $nickname ?> ✦</div>
            
            <a href="../game-menu/menu.php" class="btn-back">← Leave Hall</a>
        </div>
    </div>

    <!-- ── DIFFICULTY SCREEN ── -->
    <div id="screen-difficulty">
        <div class="school-crest" id="crest-emoji">🏰</div>
        <div class="screen-title">Spelling Bee</div>
        <div class="screen-subtitle">✦ Hogwarts Spell Academy ✦</div>

        <div class="parchment diff-panel" id="diff-panel">
            <span class="corner-ornament tl">❧</span>
            <span class="corner-ornament tr">❧</span>
            <span class="corner-ornament bl">❧</span>
            <span class="corner-ornament br">❧</span>
            <div class="diff-panel-inner">
                <p class="diff-panel-title">Choose Your Challenge</p>
                <p class="diff-panel-sub">Professor Dumbledore awaits. Select your level of sorcery, young wizard.</p>
                <div class="rune-sep">ᚱ ᚢ ᚾ ᛖ</div>

                <div class="difficulty-cards">
                    <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
                        <span class="diff-icon">🌟</span>
                        <div class="diff-name">First Year</div>
                        <div class="diff-info">Simple everyday words<br>3 lightning bolts</div>
                        <div class="diff-badge">×10 pts/word</div>
                    </div>
                    <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
                        <span class="diff-icon">🔮</span>
                        <div class="diff-name">Fifth Year</div>
                        <div class="diff-info">Trickier spellings<br>3 lightning bolts</div>
                        <div class="diff-badge">×15 pts/word</div>
                    </div>
                    <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
                        <span class="diff-icon">💀</span>
                        <div class="diff-name">N.E.W.T. Level</div>
                        <div class="diff-info">Challenging vocabulary<br>3 lightning bolts</div>
                        <div class="diff-badge">×20 pts/word</div>
                    </div>
                </div>

                <div class="rune-sep">ᚨ ᚱ ᛏ ᛋ</div>
                <button class="btn-start" onclick="startGame()">Enter the Great Hall</button>
            </div>
        </div>
    </div>

    <!-- ── GAME SCREEN ── -->
    <div id="screen-game">
        <div class="parchment game-panel" id="game-panel">
            <span class="corner-ornament tl">❧</span>
            <span class="corner-ornament tr">❧</span>
            <span class="corner-ornament bl">❧</span>
            <span class="corner-ornament br">❧</span>

            <div style="position:relative;z-index:1;display:flex;flex-direction:column;align-items:center;gap:16px;">

                <div class="word-badge">📜 Word <span id="word-num">1</span></div>

                <!-- Dumbledore -->
                <div id="dumbledore-stage">
                    <div id="dumbledore-wrap" onclick="speakWord()" title="Click Dumbledore to hear the word">
                        <div class="speech-bubble" id="speech-bubble">Click me to hear the word!</div>
                        <!-- SVG Dumbledore figure -->
                        <svg id="dumbledore-svg" viewBox="0 0 160 220" xmlns="http://www.w3.org/2000/svg">
                            <!-- Robe -->
                            <path d="M30 100 Q15 160 10 220 L150 220 Q145 160 130 100 Q95 120 65 120 Z" fill="#1a1040" stroke="#3a2a60" stroke-width="1.5"/>
                            <!-- Robe highlight -->
                            <path d="M60 110 Q50 155 48 220 M100 110 Q110 155 112 220" stroke="#2a1a50" stroke-width="1" fill="none" opacity="0.6"/>
                            <!-- Stars on robe -->
                            <text x="45" y="155" font-size="10" fill="#c9a84c" opacity="0.7">✦</text>
                            <text x="95" y="175" font-size="8" fill="#c9a84c" opacity="0.5">✦</text>
                            <text x="65" y="195" font-size="7" fill="#c9a84c" opacity="0.4">⋆</text>
                            <!-- Belt / sash -->
                            <path d="M35 130 Q80 135 125 130" stroke="#c9a84c" stroke-width="2" fill="none" opacity="0.6"/>
                            <!-- Body/shirt -->
                            <ellipse cx="80" cy="100" rx="35" ry="28" fill="#d4c0a0" stroke="#b8a060" stroke-width="1"/>
                            <!-- Beard -->
                            <path d="M55 115 Q60 145 65 160 Q70 165 75 162 Q80 168 85 162 Q90 166 95 160 Q100 145 105 115 Q90 125 80 127 Q70 125 55 115Z" fill="#e8e0d0" opacity="0.9"/>
                            <!-- Beard texture -->
                            <path d="M65 125 Q67 145 68 158 M75 127 Q75 148 75 162 M85 127 Q85 148 86 160 M95 124 Q93 144 92 156" stroke="rgba(150,140,120,0.4)" stroke-width="1" fill="none"/>
                            <!-- Head -->
                            <ellipse cx="80" cy="82" rx="26" ry="28" fill="#f0d5b0" stroke="#c9a060" stroke-width="1"/>
                            <!-- Face features -->
                            <!-- Eyes (wise) -->
                            <ellipse cx="70" cy="80" rx="4" ry="3.5" fill="white"/>
                            <ellipse cx="90" cy="80" rx="4" ry="3.5" fill="white"/>
                            <circle cx="71" cy="80" r="2.2" fill="#2244aa"/>
                            <circle cx="91" cy="80" r="2.2" fill="#2244aa"/>
                            <circle cx="71.8" cy="79" r="0.8" fill="white"/>
                            <circle cx="91.8" cy="79" r="0.8" fill="white"/>
                            <!-- Eyebrows (bushy) -->
                            <path d="M64 75 Q70 72 76 74" stroke="#888060" stroke-width="2" fill="none" stroke-linecap="round"/>
                            <path d="M84 74 Q90 72 96 75" stroke="#888060" stroke-width="2" fill="none" stroke-linecap="round"/>
                            <!-- Nose -->
                            <path d="M79 83 Q77 90 74 93 Q78 95 82 95 Q86 95 86 93 Q83 90 81 83Z" fill="rgba(180,130,80,0.3)"/>
                            <!-- Half-moon glasses -->
                            <circle cx="70" cy="83" r="6" fill="none" stroke="#c9a84c" stroke-width="1.2"/>
                            <circle cx="90" cy="83" r="6" fill="none" stroke="#c9a84c" stroke-width="1.2"/>
                            <line x1="76" y1="83" x2="84" y2="83" stroke="#c9a84c" stroke-width="1.2"/>
                            <line x1="64" y1="82" x2="60" y2="80" stroke="#c9a84c" stroke-width="1"/>
                            <line x1="96" y1="82" x2="100" y2="80" stroke="#c9a84c" stroke-width="1"/>
                            <!-- Mouth (wise smile) -->
                            <path d="M74 100 Q80 104 86 100" stroke="#a07850" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                            <!-- Long white hair -->
                            <path d="M54 75 Q45 85 42 100 Q40 110 44 118" stroke="#ddd8c8" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <path d="M56 72 Q48 80 46 95 Q44 108 48 120" stroke="#e8e4d8" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M106 75 Q115 85 118 100 Q120 110 116 118" stroke="#ddd8c8" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <path d="M104 72 Q112 80 114 95 Q116 108 112 120" stroke="#e8e4d8" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <!-- Pointed wizard hat -->
                            <path d="M55 62 Q80 5 105 62 Z" fill="#1a1040" stroke="#3a2a60" stroke-width="1.5"/>
                            <path d="M55 62 Q80 15 105 62" fill="none" stroke="rgba(201,168,76,0.3)" stroke-width="1"/>
                            <rect x="48" y="60" width="64" height="10" rx="5" fill="#1a1040" stroke="#3a2a60" stroke-width="1.5"/>
                            <!-- Hat star -->
                            <text x="73" y="48" font-size="12" fill="#c9a84c" text-anchor="middle">✦</text>
                            <!-- Hat band -->
                            <rect x="48" y="60" width="64" height="4" rx="2" fill="#c9a84c" opacity="0.5"/>
                            <!-- Wand (right arm extended) -->
                            <line x1="125" y1="108" x2="155" y2="72" stroke="#5a3e1e" stroke-width="4" stroke-linecap="round"/>
                            <line x1="125" y1="108" x2="155" y2="72" stroke="#8a6030" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                            <!-- Wand tip glow -->
                            <circle cx="155" cy="72" r="4" fill="#fff9c4" opacity="0.9" id="wand-glow">
                                <animate attributeName="r" values="3;6;3" dur="2s" repeatCount="indefinite"/>
                                <animate attributeName="opacity" values="0.7;1;0.7" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="155" cy="72" r="8" fill="#c9a84c" opacity="0.3" id="wand-outer-glow">
                                <animate attributeName="r" values="6;12;6" dur="2s" repeatCount="indefinite"/>
                                <animate attributeName="opacity" values="0.3;0.5;0.3" dur="2s" repeatCount="indefinite"/>
                            </circle>
                        </svg>
                    </div>
                    <div class="speech-bubble">🪄 Click to hear the word!</div>
                    <div id="dore-label">✦ Professor Dumbledore ✦</div>
                </div>

                <div class="ornament">— ⚯͛ —</div>

                <div class="spell-input-wrap">
                    <input id="spell-input" type="text"
                           placeholder="Type your spell…"
                           autocomplete="off" autocorrect="off"
                           autocapitalize="off" spellcheck="false">
                </div>

                <div id="feedback-msg"></div>
                <div id="reveal-word"></div>

                <div id="meaning-box">
                    <strong>📜 Definition Scroll</strong>
                    <span id="meaning-text"></span>
                </div>

                <div class="game-controls">
                    <button class="ctrl-btn primary" onclick="submitSpelling()">⚡ Cast Spell</button>
                    <button class="ctrl-btn secondary" onclick="speakWord()">🔊 Hear Again</button>
                    <button class="ctrl-btn secondary" onclick="speakSentence()" id="btn-sentence">📖 Hear Sentence</button>
                    <button class="ctrl-btn secondary" onclick="showMeaning()" id="btn-meaning">📜 Meaning</button>
                    <button class="ctrl-btn muted" onclick="skipWord()">Skip →</button>
                </div>
            </div>
        </div>
    </div>

</div><!-- /main-wrapper -->

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-crest" id="result-emoji">🏆</div>
    <div class="result-title" id="result-title">Game Over!</div>
    <div class="result-score" id="result-score-display">House Points: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">⚡ Play Again</button>
        <button class="btn-menu-out"   onclick="goMenu()">← Leave Hall</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⚗ Inscribing score in the Book of Spells…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
gsap.registerPlugin(TextPlugin);

// ── PHP values ──
const GAME_ID    = 'spelling_bee';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

// ── Word banks (unchanged from original) ──
const WORD_DATA = {
    easy: [
        { word:'apple',    sentence:'I ate a red apple for lunch.',        meaning:'A round fruit with red or green skin.' },
        { word:'beach',    sentence:'We played on the beach all day.',     meaning:'A sandy area by the sea.' },
        { word:'candle',   sentence:'She lit a candle when the lights went out.', meaning:'A stick of wax with a wick that burns.' },
        { word:'dragon',   sentence:'The dragon breathed fire.',           meaning:'A mythical fire-breathing creature.' },
        { word:'engine',   sentence:'The car engine made a loud noise.',   meaning:'A machine that produces power.' },
        { word:'flower',   sentence:'She picked a yellow flower.',         meaning:'The colourful part of a plant.' },
        { word:'garden',   sentence:'Vegetables grow in the garden.',      meaning:'A piece of land for growing plants.' },
        { word:'hammer',   sentence:'He used a hammer to hit the nail.',   meaning:'A heavy tool for hitting.' },
        { word:'island',   sentence:'The island was surrounded by water.', meaning:'A piece of land surrounded by water.' },
        { word:'jungle',   sentence:'Tigers live in the jungle.',          meaning:'A dense tropical forest.' },
        { word:'kitten',   sentence:'The kitten played with a ball.',      meaning:'A baby cat.' },
        { word:'lemon',    sentence:'Lemonade is made from lemon juice.',  meaning:'A yellow sour citrus fruit.' },
        { word:'magnet',   sentence:'The magnet attracted iron pins.',     meaning:'An object that pulls iron towards it.' },
        { word:'needle',   sentence:'She threaded the needle carefully.',  meaning:'A thin pointed tool used for sewing.' },
        { word:'orange',   sentence:'I drank orange juice at breakfast.',  meaning:'A round citrus fruit with orange skin.' },
        { word:'parrot',   sentence:'The parrot repeated every word.',     meaning:'A colourful bird that can mimic speech.' },
        { word:'rabbit',   sentence:'The rabbit hopped across the field.', meaning:'A small furry animal with long ears.' },
        { word:'shadow',   sentence:'Her shadow was long in the afternoon.', meaning:'A dark shape made when light is blocked.' },
        { word:'turtle',   sentence:'The turtle swam slowly in the pond.', meaning:'A reptile with a hard shell.' },
        { word:'umbrella', sentence:'I opened my umbrella in the rain.',   meaning:'A device to keep you dry from rain.' },
        { word:'violin',   sentence:'She played a beautiful violin piece.', meaning:'A small stringed musical instrument.' },
        { word:'window',   sentence:'He looked out of the window.',        meaning:'A glass opening in a wall.' },
        { word:'yellow',   sentence:'The sunflower was bright yellow.',    meaning:'The colour of the sun.' },
        { word:'zigzag',   sentence:'The path went in a zigzag pattern.',  meaning:'A pattern with sharp turns alternating.' },
        { word:'basket',   sentence:'She carried fruit in a basket.',      meaning:'A container made of woven material.' },
    ],
    medium: [
        { word:'adventure',  sentence:'The hike was a great adventure.',      meaning:'An exciting or unusual experience.' },
        { word:'beautiful',  sentence:'The sunset was beautiful.',            meaning:'Pleasing to the senses; attractive.' },
        { word:'calendar',   sentence:'Mark the date on the calendar.',       meaning:'A chart showing days, weeks and months.' },
        { word:'dangerous',  sentence:'Crossing the road is dangerous.',      meaning:'Likely to cause harm.' },
        { word:'elephant',   sentence:'The elephant raised its trunk.',       meaning:'The largest land animal with a trunk.' },
        { word:'fountain',   sentence:'Water sprayed from the fountain.',     meaning:'A structure that sends water into the air.' },
        { word:'generous',   sentence:'She was generous with her time.',      meaning:'Willing to give freely.' },
        { word:'harmony',    sentence:'The choir sang in perfect harmony.',   meaning:'A pleasing combination of notes.' },
        { word:'imaginary',  sentence:'Dragons are imaginary creatures.',     meaning:'Existing only in the mind; not real.' },
        { word:'jealousy',   sentence:'He felt jealousy when she won.',       meaning:'Resentment of someone\'s success.' },
        { word:'knowledge',  sentence:'Reading builds knowledge.',            meaning:'Facts and information learned.' },
        { word:'language',   sentence:'She speaks three languages.',          meaning:'A system of communication.' },
        { word:'medicine',   sentence:'Take your medicine twice a day.',      meaning:'A substance used to treat illness.' },
        { word:'necessary',  sentence:'Food is necessary to survive.',        meaning:'Required or essential.' },
        { word:'orchestra',  sentence:'The orchestra played beautifully.',    meaning:'A large group of musicians.' },
        { word:'patience',   sentence:'Learning takes patience.',             meaning:'The ability to wait calmly.' },
        { word:'question',   sentence:'Raise your hand to ask a question.',   meaning:'A sentence asking for information.' },
        { word:'rainbow',    sentence:'A rainbow appeared after the rain.',   meaning:'A colourful arc in the sky.' },
        { word:'sentence',   sentence:'Write a sentence with the new word.',  meaning:'A group of words expressing a complete idea.' },
        { word:'treasure',   sentence:'They found buried treasure.',          meaning:'A collection of valuable things.' },
        { word:'umbrella',   sentence:'I forgot my umbrella and got wet.',    meaning:'A device used for protection from rain.' },
        { word:'vegetable',  sentence:'Carrots are a healthy vegetable.',     meaning:'A plant or part of a plant eaten as food.' },
        { word:'wonderful',  sentence:'The show was absolutely wonderful.',   meaning:'Inspiring delight; marvellous.' },
        { word:'yesterday',  sentence:'She called me yesterday afternoon.',   meaning:'The day before today.' },
        { word:'celebrate',  sentence:'We celebrate birthdays with cake.',    meaning:'To mark a special occasion with festivities.' },
    ],
    hard: [
        { word:'accomplish',    sentence:'She worked hard to accomplish her goal.',   meaning:'To succeed in doing something difficult.' },
        { word:'atmosphere',   sentence:'The atmosphere of the planet is thin.',      meaning:'The layer of gases surrounding a planet.' },
        { word:'biological',   sentence:'They studied biological organisms.',         meaning:'Relating to biology or living things.' },
        { word:'camouflage',   sentence:'The chameleon used camouflage to hide.',    meaning:'Concealment by blending with surroundings.' },
        { word:'conscience',   sentence:'His conscience told him it was wrong.',      meaning:'An inner sense of right and wrong.' },
        { word:'definitely',   sentence:'I will definitely be there on time.',        meaning:'Without any doubt; certainly.' },
        { word:'embarrass',    sentence:'It is easy to embarrass someone.',           meaning:'To cause someone to feel awkward.' },
        { word:'fascinating',  sentence:'The documentary was fascinating.',           meaning:'Extremely interesting or charming.' },
        { word:'government',   sentence:'The government passed a new law.',           meaning:'The group that rules a country.' },
        { word:'hypothesis',   sentence:'The scientist tested her hypothesis.',       meaning:'A proposed explanation based on evidence.' },
        { word:'immediately',  sentence:'Call me immediately if there is trouble.',   meaning:'Without any delay; instantly.' },
        { word:'jealousy',     sentence:'Jealousy can damage friendships.',           meaning:'Unhappy resentment of someone\'s success.' },
        { word:'knowledge',    sentence:'Knowledge is gained through experience.',   meaning:'Information and understanding.' },
        { word:'laboratory',   sentence:'Experiments are done in a laboratory.',     meaning:'A room for scientific experiments.' },
        { word:'magnificent',  sentence:'The palace was magnificent.',               meaning:'Impressively beautiful or elaborate.' },
        { word:'necessary',    sentence:'It is necessary to drink water.',           meaning:'Required; cannot be done without.' },
        { word:'occasionally', sentence:'She occasionally visits the museum.',       meaning:'Sometimes; not often.' },
        { word:'parliament',   sentence:'Laws are made in parliament.',              meaning:'The group that makes a country\'s laws.' },
        { word:'questionnaire',sentence:'Please fill in the questionnaire.',         meaning:'A set of questions for gathering information.' },
        { word:'rhythm',       sentence:'She clapped to the rhythm of the music.',   meaning:'A strong regular repeated pattern of sound.' },
        { word:'surveillance', sentence:'The camera provided surveillance.',         meaning:'Close observation, especially for security.' },
        { word:'technology',   sentence:'Technology has changed how we live.',       meaning:'The application of scientific knowledge.' },
        { word:'unnecessary',  sentence:'His comments were unnecessary.',            meaning:'Not needed; more than required.' },
        { word:'vocabulary',   sentence:'Reading improves your vocabulary.',         meaning:'The words used in a language.' },
        { word:'wilderness',   sentence:'Bears live in the wilderness.',             meaning:'A wild, uncultivated region.' },
    ],
};

// ── State ──
const STATE = { INIT:'INITIALISÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

const DIFF_CONFIG = {
    easy:   { mult: 10, maxLives: 3, label: 'First Year'  },
    medium: { mult: 15, maxLives: 3, label: 'Fifth Year'  },
    hard:   { mult: 20, maxLives: 3, label: 'N.E.W.T.'    },
};

let difficulty = 'easy', pool = [], usedSet = new Set(), currentEntry = null;
let wordsSolved = 0, wordsSkipped = 0, hintsUsed = 0, lives = 3, score = 0, wordCount = 0;
let serverSessionId = SESSION_ID, collector = null, meaningShown = false, speechReady = false;

// ── Speech ──
window.addEventListener('load', () => {
    if ('speechSynthesis' in window) { speechSynthesis.getVoices(); speechReady = true; }
});

const DORE_LINES = [
    'Hmm, let us see if you know this one…',
    'Listen carefully, young wizard.',
    'A fine word for the discerning mind.',
    'Even Hermione found this tricky.',
    'Pay close attention…',
];

function speak(text, rate=0.85, pitch=1.05) {
    if (!speechReady && !('speechSynthesis' in window)) return;
    speechSynthesis.cancel();
    const utt = new SpeechSynthesisUtterance(text);
    utt.lang='en-US'; utt.rate=rate; utt.pitch=pitch;
    // Animate Dumbledore speaking
    animateDoreSpeak();
    speechSynthesis.speak(utt);
}

function animateDoreSpeak() {
    const dore = document.getElementById('dumbledore-svg');
    // Wand sparkle burst
    gsap.fromTo('#wand-glow', { attr:{ r:4 } }, { attr:{ r:12 }, duration:0.3, yoyo:true, repeat:5, ease:'power2.inOut' });
    // Body sway
    gsap.to(dore, { rotation: 3, duration: 0.3, ease:'power1.inOut', yoyo:true, repeat:3 });
    // Wand tip sparks
    fireWandSparks();
}

function showSpeechBubble(text, duration=2200) {
    const sb = document.getElementById('speech-bubble');
    sb.textContent = text;
    sb.classList.add('show');
    gsap.fromTo(sb, { y:-10, opacity:0 }, { y:0, opacity:1, duration:0.35, ease:'back.out(2)' });
    setTimeout(() => {
        gsap.to(sb, { opacity:0, duration:0.3, onComplete:() => sb.classList.remove('show') });
    }, duration);
}

function speakWord() {
    if (!currentEntry) return;
    const line = DORE_LINES[Math.floor(Math.random()*DORE_LINES.length)];
    showSpeechBubble(`"${currentEntry.word}" — ${line}`);
    speak(currentEntry.word, 0.72, 0.95);
}

function speakSentence() {
    if (!currentEntry) return;
    showSpeechBubble('📖 Listen to it in context…');
    speak(currentEntry.sentence, 0.88, 1.0);
    score = Math.max(0, score - 2);
    updateHUD();
    setFeedback('📖 −2 pts for sentence hint', 'wrong');
    setTimeout(() => setFeedback('', ''), 1800);
}

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
    gsap.fromTo(el, { scale:0.95 }, { scale:1, duration:0.4, ease:'back.out(2)' });
}

// ── Start game ──
async function startGame() {
    if (gameState !== STATE.INIT) return;

    try {
        const res = await fetch(`../../../games/spelling_bee/spelling_bee_backend.php?action=start`, {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    gameState = STATE.PLAYING;
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : { record:()=>{}, flush:async()=>{} };

    // Hide diff screen, show game
    const diffEl = document.getElementById('screen-difficulty');
    const gameEl = document.getElementById('screen-game');

    gsap.to(diffEl, { opacity:0, y:-40, duration:0.5, ease:'power2.in', onComplete:() => {
        diffEl.style.display = 'none';
        gameEl.style.display = 'flex';
        gsap.fromTo(gameEl, { opacity:0, y:60 }, { opacity:1, y:0, duration:0.8, ease:'back.out(1.4)' });
        gsap.fromTo('#game-panel', { scale:0.92, rotation:-2 }, { scale:1, rotation:0, duration:0.9, ease:'elastic.out(1, 0.7)' });
        gsap.fromTo('#dumbledore-svg', { y:40, opacity:0 }, { y:0, opacity:1, duration:0.7, delay:0.2 });
    }});

    const cfg = DIFF_CONFIG[difficulty];
    lives = cfg.maxLives;
    pool = shuffle([...WORD_DATA[difficulty]]);
    usedSet.clear();
    wordsSolved = wordsSkipped = hintsUsed = score = wordCount = 0;
    updateHUD(); updateLives();

    // Start floating candle GSAP animations
    animateCandles();

    setTimeout(() => nextWord(), 600);
}

// ── Next word ──
function nextWord() {
    meaningShown = false;
    document.getElementById('meaning-box').classList.remove('show');
    document.getElementById('reveal-word').textContent = '';
    setFeedback('', '');

    const available = pool.filter((_, i) => !usedSet.has(i));
    if (available.length === 0) { endGame(); return; }

    const idx = pool.indexOf(available[Math.floor(Math.random() * available.length)]);
    usedSet.add(idx);
    currentEntry = pool[idx];
    wordCount++;

    document.getElementById('word-num').textContent = wordCount;
    const inp = document.getElementById('spell-input');
    inp.value = ''; inp.className = ''; inp.focus();

    // Animate word transition
    gsap.fromTo('#spell-input', { scale:0.95, opacity:0.5 }, { scale:1, opacity:1, duration:0.4, ease:'back.out(2)' });

    setTimeout(() => {
        showSpeechBubble('🎩 Listen carefully…', 1400);
        setTimeout(() => speak(currentEntry.word, 0.72, 0.95), 300);
    }, 300);
}

// ── Submit ──
function submitSpelling() {
    if (gameState !== STATE.PLAYING || !currentEntry) return;
    const inp     = document.getElementById('spell-input');
    const attempt = inp.value.trim().toLowerCase();
    if (!attempt) return;

    if (attempt === currentEntry.word) {
        // ✅ CORRECT
        const cfg   = DIFF_CONFIG[difficulty];
        const bonus = meaningShown ? Math.floor(cfg.mult / 2) : cfg.mult;
        score += bonus;
        wordsSolved++;
        updateHUD();
        if (collector) collector.record('matches', 1);

        inp.classList.add('correct');
        setFeedback(`✨ Excellent! +${bonus} House Points!`, 'correct');

        // Correct GSAP celebration
        correctCelebration();
        speak('Excellent! Well done, young wizard!', 1.0, 1.1);
        showSpeechBubble('⭐ Splendid work! 10 points to Gryffindor!', 2000);

        setTimeout(() => nextWord(), 1800);
    } else {
        // ❌ WRONG — YOU SHALL NOT PASS
        lives--;
        updateLives();
        if (collector) collector.record('errors', 1);

        inp.classList.add('wrong');
        inp.value = '';

        // WRONG GSAP + effect
        wrongAnimation();
        speak('You shall not pass!', 0.75, 0.6);
        showSpeechBubble('🚫 YOU SHALL NOT PASS!!', 2200);
        setFeedback('🚫 YOU SHALL NOT PASS!!', 'wrong');

        setTimeout(() => { inp.classList.remove('wrong'); }, 600);

        if (lives <= 0) {
            document.getElementById('reveal-word').textContent = currentEntry.word.toUpperCase();
            setFeedback(`💀 The word was: ${currentEntry.word}`, 'wrong');
            setTimeout(() => endGame(), 2400);
        } else {
            setTimeout(() => setFeedback('', ''), 2500);
        }
    }
}

// ── GSAP Correct celebration ──
function correctCelebration() {
    // Golden flash
    gsap.fromTo('#lightning-flash',
        { opacity:0, background:'rgba(201,168,76,0.25)' },
        { opacity:1, duration:0.12, yoyo:true, repeat:3, ease:'power2.inOut',
          background:'rgba(201,168,76,0.15)' }
    );
    // Dumbledore bounces
    gsap.to('#dumbledore-svg', { y:-20, duration:0.35, ease:'power2.out', yoyo:true, repeat:1 });
    // Input grows
    gsap.fromTo('#spell-input', { scale:1 }, { scale:1.05, duration:0.2, yoyo:true, repeat:1, ease:'power2.inOut' });
    // Stars burst (wand)
    fireWandSparks(true);
}

// ── GSAP Wrong animation — YOU SHALL NOT PASS ──
function wrongAnimation() {
    // Red screen flash
    const flash = document.getElementById('lightning-flash');
    gsap.set(flash, { background:'rgba(116,0,1,0.4)' });
    gsap.fromTo(flash, { opacity:0 }, { opacity:1, duration:0.1, yoyo:true, repeat:5, ease:'power2.inOut' });

    // Dumbledore dramatic raise
    gsap.timeline()
        .to('#dumbledore-svg', { rotation: -8, y:-10, duration:0.2, ease:'power2.out' })
        .to('#dumbledore-svg', { rotation: 8, duration:0.15 })
        .to('#dumbledore-svg', { rotation: -5, duration:0.15 })
        .to('#dumbledore-svg', { rotation: 0, y:0, duration:0.3, ease:'elastic.out(1,0.5)' });

    // Screen shake
    gsap.fromTo('.main-wrapper',
        { x:0 },
        { x:12, duration:0.08, yoyo:true, repeat:7, ease:'power2.inOut', onComplete:() => gsap.set('.main-wrapper', { x:0 }) }
    );

    // Dark sparks
    fireWandSparks(false);
}

// ── Wand spark particle burst ──
function fireWandSparks(isGood=true) {
    const canvas = document.getElementById('sparks-canvas');
    const ctx = canvas.getContext('2d');
    // Approximate wand tip position on screen
    const wandEl = document.getElementById('dumbledore-svg');
    if (!wandEl) return;
    const rect = wandEl.getBoundingClientRect();
    // Wand tip is at roughly 97% x, 33% y of the SVG
    const wx = rect.left + rect.width * 0.97;
    const wy = rect.top  + rect.height * 0.33;

    const color = isGood ? ['#c9a84c','#f0d080','#fff9c4','#ffcc00'] : ['#ae0001','#ff3333','#ff6600','#ff0000'];
    const count = isGood ? 20 : 24;

    for (let i=0; i<count; i++) {
        const angle = (Math.PI * 2 * i / count) + (Math.random()-0.5)*0.5;
        const speed = 2 + Math.random()*4;
        const sparks = {
            x: wx, y: wy,
            vx: Math.cos(angle)*speed, vy: Math.sin(angle)*speed - 2,
            life: 1, col: color[Math.floor(Math.random()*color.length)],
            r: 1.5 + Math.random()*3
        };
        animateSpark(ctx, sparks);
    }
}

function animateSpark(ctx, s) {
    if (s.life <= 0) return;
    ctx.beginPath();
    ctx.arc(s.x, s.y, s.r * s.life, 0, Math.PI*2);
    ctx.fillStyle = s.col + Math.floor(s.life*255).toString(16).padStart(2,'0');
    ctx.fill();
    s.x += s.vx; s.y += s.vy; s.vy += 0.15; s.life -= 0.03; s.r *= 0.97;
    requestAnimationFrame(() => animateSpark(ctx, s));
}

// ── Show meaning ──
function showMeaning() {
    if (!currentEntry || gameState !== STATE.PLAYING) return;
    meaningShown = true; hintsUsed++;
    if (collector) collector.record('hints', 1);
    document.getElementById('meaning-text').textContent = currentEntry.meaning;
    const box = document.getElementById('meaning-box');
    box.classList.add('show');
    gsap.fromTo(box, { y:-10, opacity:0 }, { y:0, opacity:1, duration:0.4, ease:'back.out(2)' });
    setFeedback('📜 Half points for this word…', 'wrong');
    setTimeout(() => setFeedback('', ''), 1800);
    showSpeechBubble('📜 A hint from the Headmaster…', 2000);
}

// ── Skip ──
function skipWord() {
    if (gameState !== STATE.PLAYING) return;
    document.getElementById('reveal-word').textContent = currentEntry ? currentEntry.word.toUpperCase() : '';
    wordsSkipped++;
    if (collector) collector.record('errors', 1);
    setFeedback(`Skipped — the word was: ${currentEntry?.word || ''}`, 'wrong');
    showSpeechBubble('Onwards, young wizard…', 1500);
    setTimeout(() => nextWord(), 1500);
}

// ── Lives ──
function updateLives() {
    const cfg = DIFF_CONFIG[difficulty];
    for (let i=0; i<cfg.maxLives; i++) {
        const el = document.getElementById(`life-${i}`);
        if (!el) continue;
        const isLost = i >= lives;
        el.classList.toggle('lost', isLost);
        if (isLost) gsap.fromTo(el, { scale:1.3 }, { scale:0.7, duration:0.4, ease:'power2.out' });
    }
}

function updateHUD() {
    const el = document.getElementById('hud-score');
    gsap.fromTo(el, { scale:1.4, color:'#f0d080' }, { scale:1, color:'#f0d080', duration:0.4, ease:'back.out(2)' });
    el.textContent = score;
}

function setFeedback(msg, cls) {
    const el = document.getElementById('feedback-msg');
    el.textContent = msg; el.className = cls || '';
    if (msg) gsap.fromTo(el, { scale:0.8, opacity:0 }, { scale:1, opacity:1, duration:0.4, ease:'back.out(3)' });
}

// ── End game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    speechSynthesis.cancel();
    if (collector) await collector.flush();

    let emoji, title;
    if      (wordsSolved >= 15) { emoji='🏆'; title='Spelling Champion!'; }
    else if (wordsSolved >= 8)  { emoji='⭐'; title='Outstanding Wizard!'; }
    else if (wordsSolved >= 4)  { emoji='🎩'; title='Acceptable, young one!'; }
    else                        { emoji='💀'; title='Back to the Library!'; }

    const cfg = DIFF_CONFIG[difficulty];
    document.getElementById('result-emoji').textContent         = emoji;
    document.getElementById('result-title').textContent         = title;
    document.getElementById('result-score-display').textContent = `House Points: ${score}`;
    document.getElementById('result-detail').textContent        =
        `${wordsSolved} correct · ${wordsSkipped} skipped · ${hintsUsed} hint${hintsUsed!==1?'s':''} · ${cfg.label}`;

    const overlay = document.getElementById('result-overlay');
    overlay.classList.add('show');
    gsap.fromTo(overlay, { opacity:0 }, { opacity:1, duration:0.6, ease:'power2.out' });
    gsap.fromTo('.result-crest', { scale:0, rotation:-30 }, { scale:1, rotation:0, duration:0.9, delay:0.2, ease:'elastic.out(1, 0.5)' });
    gsap.fromTo('.result-title', { y:30, opacity:0 }, { y:0, opacity:1, duration:0.7, delay:0.4 });
    gsap.fromTo('.result-score', { y:20, opacity:0 }, { y:0, opacity:1, duration:0.6, delay:0.6 });

    await submitScore(score, Math.max(3, wordCount * 5));
    gameState = STATE.SAVED;
}

async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/spelling_bee/spelling_bee_backend.php?action=score`, {
            method:'POST', headers:{'Content-Type':'application/json'},
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

function resetToMenu() {
    const overlay = document.getElementById('result-overlay');
    gsap.to(overlay, { opacity:0, duration:0.4, onComplete:() => {
        overlay.classList.remove('show');
        const gameEl = document.getElementById('screen-game');
        const diffEl = document.getElementById('screen-difficulty');
        gsap.to(gameEl, { opacity:0, y:40, duration:0.4, onComplete:() => {
            gameEl.style.display = 'none';
            diffEl.style.display = 'flex';
            gsap.fromTo(diffEl, { opacity:0, y:-40 }, { opacity:1, y:0, duration:0.6, ease:'back.out(1.4)' });
        }});
    }});
    gameState = STATE.INIT;
    speechSynthesis.cancel();
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Keyboard ──
document.getElementById('spell-input').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); submitSpelling(); }
});

// ── Shuffle ──
function shuffle(arr) {
    for (let i=arr.length-1; i>0; i--) { const j=Math.floor(Math.random()*(i+1)); [arr[i],arr[j]]=[arr[j],arr[i]]; }
    return arr;
}

// ── Spark canvas setup ──
(function setupCanvas() {
    const c = document.getElementById('sparks-canvas');
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
})();

// ── Candle float animations ──
function animateCandles() {
    ['candle-1','candle-2','candle-3','candle-4'].forEach((id, i) => {
        const el = document.getElementById(id);
        if (!el) return;
        gsap.to(el, {
            y: -20 - i * 8,
            duration: 2.5 + i * 0.4,
            yoyo: true, repeat: -1, ease: 'sine.inOut',
            delay: i * 0.5
        });
        gsap.to(el, {
            x: (i%2===0 ? 8 : -8),
            duration: 3.2 + i * 0.3,
            yoyo: true, repeat: -1, ease: 'sine.inOut',
            delay: i * 0.3
        });
    });
}

// ── Wand cursor trail ──
const trails = [
    document.getElementById('wand-trail-1'),
    document.getElementById('wand-trail-2'),
    document.getElementById('wand-trail-3')
];
let mx=0, my=0;
let trail1={x:0,y:0}, trail2={x:0,y:0}, trail3={x:0,y:0};

document.addEventListener('mousemove', e => { mx=e.clientX; my=e.clientY; });

(function trailLoop() {
    const lerp = (a,b,t) => a+(b-a)*t;
    trail1.x=lerp(trail1.x,mx,0.35); trail1.y=lerp(trail1.y,my,0.35);
    trail2.x=lerp(trail2.x,trail1.x,0.25); trail2.y=lerp(trail2.y,trail1.y,0.25);
    trail3.x=lerp(trail3.x,trail2.x,0.18); trail3.y=lerp(trail3.y,trail2.y,0.18);

    if (trails[0]) { trails[0].style.left=trail1.x+'px'; trails[0].style.top=trail1.y+'px'; trails[0].style.opacity='0.7'; }
    if (trails[1]) { trails[1].style.left=trail2.x+'px'; trails[1].style.top=trail2.y+'px'; trails[1].style.opacity='0.45'; }
    if (trails[2]) { trails[2].style.left=trail3.x+'px'; trails[2].style.top=trail3.y+'px'; trails[2].style.opacity='0.25'; }

    requestAnimationFrame(trailLoop);
})();

// ── Entry GSAP animations ──
if (window.gsap && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    gsap.fromTo('#topbar', { y:-50, opacity:0 }, { y:0, opacity:1, duration:0.8, ease:'power3.out' });
    gsap.fromTo('.school-crest', { scale:0, rotation:-20 }, { scale:1, rotation:0, duration:1.2, ease:'elastic.out(1, 0.5)', delay:0.3 });
    gsap.fromTo('.screen-title', { y:40, opacity:0 }, { y:0, opacity:1, duration:0.9, delay:0.5, ease:'back.out(1.6)' });
    gsap.fromTo('.screen-subtitle', { opacity:0 }, { opacity:1, duration:0.8, delay:0.8 });
    gsap.fromTo('#diff-panel', { y:60, opacity:0 }, { y:0, opacity:1, duration:1, delay:0.6, ease:'back.out(1.4)' });
    gsap.fromTo('.diff-card', { y:40, rotation:-3, opacity:0 }, { y:0, rotation:0, opacity:1, stagger:0.12, delay:0.9, ease:'back.out(1.8)', duration:0.7 });

    // Candles on load
    animateCandles();

    // Moon gentle pulse
    gsap.to('#moon', { scale:1.06, duration:4, yoyo:true, repeat:-1, ease:'sine.inOut' });

    // Dumbledore idle float on diff screen
    gsap.to('.school-crest', { y:-8, duration:2.5, yoyo:true, repeat:-1, ease:'sine.inOut' });
}
</script>
</body>
</html>