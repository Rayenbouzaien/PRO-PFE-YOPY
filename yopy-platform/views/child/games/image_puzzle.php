<?php
// views/child/games/image_puzzle.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../auth/login.php');
    exit;
}
$nickname  = htmlspecialchars($_SESSION['username'] ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOPY — Image Puzzle</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@400;600;700&family=Nunito:wght@400;600;700;800&family=Fredoka+One&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <style>
        :root {
            --gold: #FFD166;
            --gold-d: #E8A020;
            --gold-glow: rgba(255, 209, 102, 0.6);
            --sky-b: #06A8D4;
            --crystal: #7BDFFF;
            --mint: #4ECDC4;
            --mario-red: #FF4757;
            --mario-grn: #2ED573;
            --palworld: #FF6B35;
            --deep: #0A0E1A;
            --text-main: #EEE8D5;
            --text-dim: rgba(238, 232, 213, 0.55);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: 'Nunito', sans-serif;
            background: var(--deep);
            color: var(--text-main);
        }

        /* ── BG ── */
        .bg-layer {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            will-change: transform;
        }

        .bg-layer.back {
            background:
                radial-gradient(ellipse 80% 60% at 20% 80%, rgba(6, 168, 212, .18) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 80% 20%, rgba(255, 107, 53, .15) 0%, transparent 70%),
                linear-gradient(170deg, #060B18 0%, #0A1428 35%, #07111F 70%, #04090F 100%);
        }

        .bg-layer.mid {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 700'%3E%3Cellipse cx='120' cy='580' rx='160' ry='40' fill='%230E1E3A' opacity='0.9'/%3E%3Crect x='60' y='480' width='120' height='100' rx='8' fill='%230E1E3A'/%3E%3Cellipse cx='1080' cy='620' rx='180' ry='45' fill='%230E1E3A' opacity='0.9'/%3E%3Crect x='980' y='510' width='200' height='115' rx='8' fill='%230E1E3A'/%3E%3Cpolygon points='100,480 140,380 180,480' fill='%23194D2A' opacity='0.7'/%3E%3Cpolygon points='115,480 140,400 165,480' fill='%231E5E32' opacity='0.8'/%3E%3Cpolygon points='1020,510 1065,400 1110,510' fill='%23194D2A' opacity='0.7'/%3E%3Cpolygon points='1035,510 1065,420 1095,510' fill='%231E5E32' opacity='0.8'/%3E%3Cpolygon points='310,650 325,610 340,650 325,660' fill='%237BDFFF' opacity='0.5'/%3E%3Cpolygon points='870,630 888,585 906,630 888,642' fill='%23FFD166' opacity='0.45'/%3E%3Ccircle cx='200' cy='80' r='2' fill='%23FFD166' opacity='0.8'/%3E%3Ccircle cx='450' cy='120' r='1.5' fill='%23fff' opacity='0.6'/%3E%3Ccircle cx='700' cy='60' r='2.5' fill='%23FFD166' opacity='0.9'/%3E%3Ccircle cx='950' cy='100' r='1.5' fill='%23fff' opacity='0.5'/%3E%3Ccircle cx='1100' cy='150' r='2' fill='%237BDFFF' opacity='0.6'/%3E%3C/svg%3E");
            background-size: cover;
            background-position: bottom center;
            opacity: .9;
        }

        .aurora {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background: radial-gradient(ellipse 200% 40% at 50% 0%, rgba(6, 168, 212, .12) 0%, transparent 60%),
                radial-gradient(ellipse 150% 30% at 30% 0%, rgba(123, 223, 255, .08) 0%, transparent 50%);
            animation: aurora-shift 12s ease-in-out infinite alternate;
        }

        @keyframes aurora-shift {
            0% {
                transform: translateX(-8%) scaleX(1)
            }

            50% {
                transform: translateX(4%) scaleX(1.1);
                opacity: .7
            }

            100% {
                transform: translateX(8%) scaleX(.95)
            }
        }

        #particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
        }

        /* ── Topbar ── */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 200;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            background: linear-gradient(90deg, rgba(6, 10, 25, .97), rgba(10, 18, 40, .95));
            border-bottom: 1px solid rgba(255, 209, 102, .3);
            box-shadow: 0 2px 24px rgba(0, 0, 0, .5);
        }

        .topbar::before,
        .topbar::after {
            content: '';
            position: absolute;
            top: 0;
            width: 200px;
            height: 100%;
            pointer-events: none;
        }

        .topbar::before {
            left: 0;
            background: linear-gradient(90deg, rgba(255, 209, 102, .08), transparent);
        }

        .topbar::after {
            right: 0;
            background: linear-gradient(270deg, rgba(255, 209, 102, .08), transparent);
        }

        .tb-logo {
            font-family: 'Cinzel Decorative', serif;
            font-size: 19px;
            font-weight: 900;
            letter-spacing: 2px;
            background: linear-gradient(135deg, #FFE566, #FFD166, #E8A020);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 8px rgba(255, 209, 102, .5));
        }

        .tb-logo span {
            font-size: 10px;
            display: block;
            letter-spacing: 4px;
            background: linear-gradient(90deg, var(--crystal), var(--sky-b));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-family: 'Cinzel', serif;
        }

        .tb-score {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 209, 102, .1);
            border: 1px solid rgba(255, 209, 102, .3);
            border-radius: 30px;
            padding: 4px 14px;
            font-family: 'Cinzel', serif;
        }

        .tb-score-val {
            font-size: 19px;
            font-weight: 700;
            color: var(--gold);
            text-shadow: 0 0 10px var(--gold-glow);
        }

        .tb-score-lbl {
            font-size: 9px;
            color: var(--text-dim);
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .tb-buddy {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tb-buddy-name {
            font-size: 11px;
            color: var(--text-dim);
        }

        .buddy-av {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, rgba(255, 209, 102, .3), rgba(10, 18, 40, .9));
            border: 2px solid rgba(255, 209, 102, .5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            box-shadow: 0 0 12px rgba(255, 209, 102, .3);
            animation: buddy-float 3s ease-in-out infinite;
        }

        @keyframes buddy-float {

            0%,
            100% {
                transform: translateY(0) rotate(-3deg)
            }

            50% {
                transform: translateY(-5px) rotate(3deg)
            }
        }

        /* ── Diff screen ── */
        #screen-diff {
            position: fixed;
            top: 56px;
            inset-inline: 0;
            bottom: 0;
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 26px;
            padding: 20px;
        }

        .diff-header h1 {
            font-family: 'Cinzel Decorative', serif;
            font-size: clamp(24px, 4.5vw, 48px);
            background: linear-gradient(180deg, #FFE566, #FFD166, #C8880C);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 16px rgba(255, 209, 102, .4));
            text-align: center;
        }

        .diff-header .subtitle {
            font-size: 12px;
            color: var(--text-dim);
            letter-spacing: 3px;
            text-transform: uppercase;
            font-family: 'Cinzel', serif;
            text-align: center;
            margin-top: 6px;
        }

        .divider {
            width: 220px;
            height: 2px;
            margin: 8px auto 0;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .diff-cards {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .diff-card {
            background: linear-gradient(160deg, rgba(16, 28, 58, .9), rgba(8, 14, 32, .95));
            border: 1px solid rgba(255, 209, 102, .2);
            border-radius: 18px;
            padding: 26px 22px;
            text-align: center;
            cursor: pointer;
            min-width: 148px;
            max-width: 168px;
            position: relative;
            overflow: hidden;
            transition: transform .3s cubic-bezier(.34, 1.56, .64, 1), box-shadow .3s;
            box-shadow: 0 8px 32px rgba(0, 0, 0, .5);
        }

        .diff-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 0%, rgba(255, 209, 102, .12), transparent 70%);
            opacity: 0;
            transition: opacity .3s;
        }

        .diff-card:hover::before {
            opacity: 1;
        }

        .diff-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .6), 0 0 30px var(--glow-color, rgba(255, 209, 102, .25));
            border-color: var(--glow-border, rgba(255, 209, 102, .5));
        }

        .diff-card.easy {
            --glow-color: rgba(46, 213, 115, .3);
            --glow-border: rgba(46, 213, 115, .5);
        }

        .diff-card.medium {
            --glow-color: rgba(255, 107, 53, .3);
            --glow-border: rgba(255, 107, 53, .5);
        }

        .diff-card.hard {
            --glow-color: rgba(123, 223, 255, .3);
            --glow-border: rgba(123, 223, 255, .5);
        }

        .diff-icon-wrap {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            margin: 0 auto 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            position: relative;
        }

        .diff-icon-wrap::before {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            background: conic-gradient(from 0deg, var(--ring-a), var(--ring-b), var(--ring-a));
            animation: ring-spin 4s linear infinite;
            opacity: .7;
        }

        .diff-icon-wrap::after {
            content: '';
            position: absolute;
            inset: 2px;
            border-radius: 50%;
            background: rgba(10, 14, 32, .9);
        }

        .diff-icon-wrap span {
            position: relative;
            z-index: 1;
        }

        .diff-card.easy .diff-icon-wrap {
            --ring-a: #2ED573;
            --ring-b: #06A8D4;
        }

        .diff-card.medium .diff-icon-wrap {
            --ring-a: #FF6B35;
            --ring-b: #FFD166;
        }

        .diff-card.hard .diff-icon-wrap {
            --ring-a: #7BDFFF;
            --ring-b: #B8A0FF;
        }

        @keyframes ring-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .diff-name {
            font-family: 'Cinzel', serif;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
            letter-spacing: 1px;
        }

        .diff-card.easy .diff-name {
            color: #2ED573;
        }

        .diff-card.medium .diff-name {
            color: var(--palworld);
        }

        .diff-card.hard .diff-name {
            color: var(--crystal);
        }

        .diff-info {
            font-size: 11px;
            color: var(--text-dim);
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .diff-badge {
            display: inline-block;
            padding: 3px 11px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .diff-card.easy .diff-badge {
            background: rgba(46, 213, 115, .15);
            color: #2ED573;
            border: 1px solid rgba(46, 213, 115, .3);
        }

        .diff-card.medium .diff-badge {
            background: rgba(255, 107, 53, .15);
            color: var(--palworld);
            border: 1px solid rgba(255, 107, 53, .3);
        }

        .diff-card.hard .diff-badge {
            background: rgba(123, 223, 255, .15);
            color: var(--crystal);
            border: 1px solid rgba(123, 223, 255, .3);
        }

        .floating-star {
            position: absolute;
            font-size: 20px;
            pointer-events: none;
            animation: star-float var(--dur, 6s) ease-in-out infinite var(--delay, 0s);
            opacity: .7;
        }

        @keyframes star-float {

            0%,
            100% {
                transform: translateY(0) rotate(0)
            }

            50% {
                transform: translateY(-20px) rotate(20deg);
                opacity: 1
            }
        }

        /* ── Game screen ── */
        #screen-game {
            position: fixed;
            top: 56px;
            inset-inline: 0;
            bottom: 0;
            z-index: 10;
            display: none;
            flex-direction: row;
            align-items: center;
            justify-content: center;
            gap: 14px;
            padding: 14px;
        }

        /* LEFT sidebar */
        .game-sidebar {
            display: flex;
            flex-direction: column;
            gap: 9px;
            align-items: stretch;
            width: 140px;
            flex-shrink: 0;
        }

        .hud-pill {
            background: linear-gradient(135deg, rgba(16, 28, 58, .9), rgba(8, 14, 32, .95));
            border: 1px solid rgba(255, 209, 102, .25);
            border-radius: 11px;
            padding: 7px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .4);
            position: relative;
            overflow: hidden;
        }

        .hud-pill::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 209, 102, .4), transparent);
        }

        .hud-label {
            font-size: 8px;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Cinzel', serif;
        }

        .hud-val {
            font-family: 'Cinzel', serif;
            font-size: 19px;
            font-weight: 700;
            color: var(--gold);
            line-height: 1;
            text-shadow: 0 0 12px var(--gold-glow);
        }

        .hud-icon {
            font-size: 12px;
            margin-bottom: 1px;
        }

        /* progress */
        .progress-wrap {
            background: rgba(16, 28, 58, .9);
            border: 1px solid rgba(255, 209, 102, .2);
            border-radius: 11px;
            padding: 9px 12px;
        }

        .progress-label {
            font-size: 8px;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Cinzel', serif;
            margin-bottom: 5px;
        }

        .progress-bar-bg {
            background: rgba(255, 255, 255, .07);
            border-radius: 999px;
            height: 7px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #2ED573, #7BDFFF);
            transition: width .4s ease;
            width: 0%;
        }

        .progress-count {
            font-size: 10px;
            color: var(--gold);
            font-family: 'Cinzel', serif;
            text-align: center;
            margin-top: 4px;
        }

        /* hint buttons */
        .hint-section {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .hint-title {
            font-size: 8px;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Cinzel', serif;
            text-align: center;
        }

        .btn-hint {
            font-family: 'Cinzel', serif;
            font-size: 10px;
            font-weight: 700;
            border: 1px solid var(--bc, rgba(255, 209, 102, .3));
            border-radius: 9px;
            padding: 8px 8px;
            cursor: pointer;
            background: var(--bg, rgba(255, 209, 102, .08));
            color: var(--tc, var(--gold));
            transition: all .2s;
            letter-spacing: .5px;
            text-align: center;
            width: 100%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .btn-hint:hover {
            transform: translateY(-2px);
            background: var(--hv, rgba(255, 209, 102, .15));
            box-shadow: 0 6px 18px rgba(0, 0, 0, .4);
        }

        .btn-hint:active {
            transform: scale(.97);
        }

        .btn-hint.green {
            --bc: rgba(46, 213, 115, .3);
            --bg: rgba(46, 213, 115, .08);
            --tc: #2ED573;
            --hv: rgba(46, 213, 115, .18);
        }

        .btn-hint.blue {
            --bc: rgba(123, 223, 255, .3);
            --bg: rgba(123, 223, 255, .08);
            --tc: var(--crystal);
            --hv: rgba(123, 223, 255, .18);
        }

        .btn-hint.orange {
            --bc: rgba(255, 107, 53, .3);
            --bg: rgba(255, 107, 53, .08);
            --tc: var(--palworld);
            --hv: rgba(255, 107, 53, .18);
        }

        .btn-hint.red {
            --bc: rgba(255, 71, 87, .3);
            --bg: rgba(255, 71, 87, .08);
            --tc: #FF4757;
            --hv: rgba(255, 71, 87, .18);
        }

        .btn-hint .cost {
            font-size: 8px;
            opacity: .7;
        }

        .btn-hint:disabled {
            opacity: .35;
            cursor: not-allowed;
            transform: none !important;
        }

        .hint-uses {
            font-size: 9px;
            color: var(--text-dim);
            text-align: center;
        }

        .hint-uses b {
            color: var(--gold);
        }

        /* ── CENTER puzzle ── */
        .puzzle-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        #puzzle-wrap {
            position: relative;
            flex-shrink: 0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 0 0 1px rgba(255, 209, 102, .2), 0 0 0 3px rgba(255, 209, 102, .08), 0 16px 60px rgba(0, 0, 0, .7), 0 0 40px rgba(255, 209, 102, .1);
        }

        #puzzle-wrap::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 2;
            border-radius: 14px;
            box-shadow: inset 0 0 0 1px rgba(255, 209, 102, .15);
            pointer-events: none;
        }

        #fifteen {
            display: block;
        }

        /* tile states */
        .tile-selected {
            outline: 3px solid #FFD166 !important;
            outline-offset: -3px;
            z-index: 50 !important;
            filter: brightness(1.25) drop-shadow(0 0 14px rgba(255, 209, 102, .9)) !important;
        }

        .tile-correct {
            outline: 3px solid #2ED573 !important;
            outline-offset: -3px;
            filter: brightness(1.05) drop-shadow(0 0 8px rgba(46, 213, 115, .6)) !important;
        }

        .tile-wrong {
            outline: 3px solid #FF4757 !important;
            outline-offset: -3px;
            filter: brightness(.85) drop-shadow(0 0 8px rgba(255, 71, 87, .5)) !important;
        }

        /* swap toast */
        #swap-toast {
            position: absolute;
            bottom: -38px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(255, 209, 102, .12);
            border: 1px solid rgba(255, 209, 102, .3);
            border-radius: 18px;
            padding: 4px 12px;
            font-size: 10px;
            color: var(--gold);
            font-family: 'Cinzel', serif;
            letter-spacing: 1px;
            white-space: nowrap;
            transition: bottom .3s;
            z-index: 10;
            pointer-events: none;
        }

        #swap-toast.show {
            bottom: -26px;
        }

        /* ── RIGHT ref panel ── */
        .ref-panel {
            display: flex;
            flex-direction: column;
            gap: 7px;
            align-items: center;
            width: 150px;
            flex-shrink: 0;
        }

        .ref-header {
            font-size: 8px;
            color: var(--text-dim);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-family: 'Cinzel', serif;
            text-align: center;
        }

        .ref-image-wrap {
            border-radius: 11px;
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(255, 209, 102, .25);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .5), 0 0 16px rgba(255, 209, 102, .1);
            cursor: pointer;
            transition: transform .25s, box-shadow .25s;
        }

        .ref-image-wrap:hover {
            transform: scale(1.03);
            box-shadow: 0 12px 32px rgba(0, 0, 0, .6), 0 0 24px rgba(255, 209, 102, .2);
        }

        .ref-image-wrap img {
            display: block;
            width: 148px;
            height: auto;
            max-height: 200px;
            object-fit: cover;
        }

        .ref-expand-btn {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            opacity: 0;
            transition: all .2s;
        }

        .ref-image-wrap:hover .ref-expand-btn {
            opacity: 1;
            background: rgba(0, 0, 0, .3);
        }

        .ref-label {
            font-size: 9px;
            color: var(--text-dim);
            text-align: center;
            font-family: 'Cinzel', serif;
        }

        /* ref grid overlay */
        .ref-grid-overlay {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            transition: opacity .3s;
            display: grid;
        }

        .ref-grid-overlay.show {
            opacity: 1;
        }

        .ref-grid-cell {
            border: 1px solid rgba(255, 209, 102, .35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            font-weight: 800;
            color: rgba(255, 209, 102, .95);
            text-shadow: 0 0 4px rgba(0, 0, 0, .9);
        }

        /* ── Lightbox ── */
        #ref-lightbox {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 500;
            background: rgba(0, 0, 0, .85);
            backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 14px;
        }

        #ref-lightbox.show {
            display: flex;
        }

        .lightbox-img-wrap {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(255, 209, 102, .3);
            box-shadow: 0 0 60px rgba(255, 209, 102, .15);
        }

        .lightbox-img-wrap img {
            display: block;
            max-width: 88vw;
            max-height: 72vh;
            object-fit: contain;
        }

        .lightbox-grid {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .lb-grid-table {
            width: 100%;
            height: 100%;
            display: grid;
        }

        .lb-grid-cell {
            border: 1px solid rgba(255, 255, 255, .22);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            color: rgba(255, 255, 255, .9);
            text-shadow: 0 1px 4px rgba(0, 0, 0, .9);
        }

        .lightbox-title {
            font-family: 'Cinzel', serif;
            font-size: 15px;
            color: var(--gold);
            letter-spacing: 2px;
        }

        .lightbox-close {
            font-family: 'Cinzel', serif;
            font-size: 11px;
            border: 1px solid rgba(255, 209, 102, .3);
            border-radius: 18px;
            padding: 7px 22px;
            cursor: pointer;
            background: rgba(255, 209, 102, .08);
            color: var(--gold);
            transition: all .2s;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .lightbox-close:hover {
            background: rgba(255, 209, 102, .2);
        }

        /* ── Result overlay ── */
        #result-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 300;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 18px;
            text-align: center;
            padding: 24px;
            background: radial-gradient(ellipse 80% 80% at 50% 50%, rgba(6, 10, 25, .97), rgba(4, 8, 16, .99));
        }

        #result-overlay.show {
            display: flex;
        }

        #confetti-canvas {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }

        .res-container {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            background: linear-gradient(160deg, rgba(16, 28, 58, .92), rgba(8, 14, 32, .96));
            border: 1px solid rgba(255, 209, 102, .3);
            border-radius: 26px;
            padding: 34px 42px;
            box-shadow: 0 0 0 1px rgba(255, 209, 102, .1), 0 30px 80px rgba(0, 0, 0, .7);
            max-width: 460px;
            width: 100%;
        }

        .res-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }

        .res-trophy {
            font-size: 66px;
            filter: drop-shadow(0 0 20px rgba(255, 209, 102, .5));
        }

        .res-stars {
            font-size: 25px;
            letter-spacing: 4px;
            margin: -4px 0;
        }

        .res-title {
            font-family: 'Cinzel Decorative', serif;
            font-size: 38px;
            font-weight: 900;
            background: linear-gradient(180deg, #FFE566, #FFD166, #C8880C);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 0 12px rgba(255, 209, 102, .4));
        }

        .res-divider {
            width: 60%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 209, 102, .3), transparent);
        }

        .res-score {
            font-family: 'Cinzel', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--crystal);
            text-shadow: 0 0 16px rgba(123, 223, 255, .5);
        }

        .res-detail {
            font-size: 12px;
            color: var(--text-dim);
            letter-spacing: 1px;
        }

        .res-btns {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-play {
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            border: none;
            border-radius: 11px;
            padding: 12px 30px;
            cursor: pointer;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: linear-gradient(135deg, #FFD166, #E8A020);
            color: #0A0E1A;
            box-shadow: 0 6px 24px rgba(232, 160, 32, .4), inset 0 1px 0 rgba(255, 255, 255, .2);
            transition: all .25s cubic-bezier(.34, 1.56, .64, 1);
        }

        .btn-play:hover {
            transform: translateY(-4px) scale(1.05);
        }

        .btn-menu {
            font-family: 'Cinzel', serif;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid rgba(123, 223, 255, .4);
            border-radius: 11px;
            padding: 12px 30px;
            cursor: pointer;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: rgba(123, 223, 255, .08);
            color: var(--crystal);
            transition: all .25s cubic-bezier(.34, 1.56, .64, 1);
        }

        .btn-menu:hover {
            transform: translateY(-4px) scale(1.05);
            background: rgba(123, 223, 255, .15);
        }

        .saving {
            display: none;
            position: fixed;
            bottom: 16px;
            right: 16px;
            z-index: 400;
            background: rgba(10, 18, 40, .95);
            border: 1px solid rgba(255, 209, 102, .3);
            border-radius: 11px;
            padding: 8px 16px;
            font-size: 11px;
            color: var(--text-dim);
        }

        .saving.show {
            display: block;
        }

        .cursor-glow {
            position: fixed;
            pointer-events: none;
            z-index: 9999;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 209, 102, .04), transparent 70%);
            transform: translate(-50%, -50%);
        }

        @media(max-width:960px) {
            #screen-game {
                flex-direction: column;
                overflow-y: auto;
            }

            .game-sidebar {
                flex-direction: row;
                width: 100%;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hint-section {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .ref-panel {
                flex-direction: row;
                width: 100%;
                justify-content: center;
            }

            .ref-image-wrap img {
                width: 100px;
            }
        }

        @media(prefers-reduced-motion:reduce) {

            .buddy-av,
            .aurora,
            .floating-star,
            .diff-icon-wrap::before {
                animation: none;
            }
        }
        .player-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1a2a4a, #0d1f3c);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    box-shadow: 0 0 15px rgba(0, 245, 255, 0.4);
    flex-shrink: 0;
    /* border and its colour are set dynamically by JavaScript */
    border: 2px solid var(--gold); /* fallback */
}
    </style>
</head>

<body>

    <div class="cursor-glow" id="cursor-glow"></div>
    <div class="bg-layer back"></div>
    <div class="bg-layer mid" id="bg-mid"></div>
    <div class="aurora"></div>
    <canvas id="particles"></canvas>
 <!-- Top bar -->
   <div class="topbar">
   <a href="../game-menu/menu.php" class="btn-back" 
       style="color: var(--gold); text-decoration: none; margin-left: 10px; font-size: 20px; z-index: 300; cursor: pointer; font-family: 'Cinzel', serif;">◀ MENU</a>
    <div class="topbar-logo" style="font-family: 'Cinzel', serif;">image puzzle</div>
    <div style="display:flex;align-items:center;gap:16px;">
        <div class="topbar-score">★ <span id="hud-score-top">0</span></div>
        <div class="topbar-player">
            <div class="player-avatar" id="buddy-avatar"></div>
            <span><?= $nickname ?></span>
        </div>
    </div>
</div>

    <!-- Diff screen -->
    <div id="screen-diff">
        <span class="floating-star" style="top:14%;left:7%;--dur:5s;--delay:0s">⭐</span>
        <span class="floating-star" style="top:18%;right:9%;--dur:7s;--delay:1s">🌟</span>
        <span class="floating-star" style="bottom:20%;left:11%;--dur:6s;--delay:2s">✨</span>
        <span class="floating-star" style="bottom:16%;right:7%;--dur:5.5s;--delay:.5s">⭐</span>
        <span class="floating-star" style="top:38%;left:3%;--dur:8s;--delay:1.5s;font-size:14px">✦</span>

        <div class="diff-header" id="diff-header" style="opacity:0;transform:translateY(30px)">
            <h1>Tile Puzzle</h1>
            <div class="subtitle">Réassemble l'image</div>
            <div class="divider"></div>
        </div>
        <p style="font-size:11px;color:var(--text-dim);letter-spacing:3px;font-family:'Cinzel',serif;opacity:0;transform:translateY(20px)" id="diff-sub">Choisis ta difficulté</p>
        <div class="diff-cards" id="diff-cards">
            <div class="diff-card easy" onclick="startGame('easy')" style="opacity:0;transform:translateY(50px) scale(.88)">
                <div class="diff-icon-wrap"><span>🌿</span></div>
                <div class="diff-name">Facile</div>
                <div class="diff-info">Grille 3×4 · 12 pièces</div>
                <div class="diff-badge">100 shuffles</div>
            </div>
            <div class="diff-card medium" onclick="startGame('medium')" style="opacity:0;transform:translateY(50px) scale(.88)">
                <div class="diff-icon-wrap"><span>🔥</span></div>
                <div class="diff-name">Moyen</div>
                <div class="diff-info">Grille 4×5 · 20 pièces</div>
                <div class="diff-badge">250 shuffles</div>
            </div>
            <div class="diff-card hard" onclick="startGame('hard')" style="opacity:0;transform:translateY(50px) scale(.88)">
                <div class="diff-icon-wrap"><span>💎</span></div>
                <div class="diff-name">Difficile</div>
                <div class="diff-info">Grille 5×6 · 30 pièces</div>
                <div class="diff-badge">500 shuffles</div>
            </div>
        </div>
    </div>

    <!-- Game screen -->
    <div id="screen-game">

        <!-- LEFT: stats + hints -->
        <div class="game-sidebar">
            <div class="hud-pill">
                <div class="hud-icon">👣</div>
                <div class="hud-label">Mouvements</div>
                <div class="hud-val" id="hud-moves">0</div>
            </div>
            <div class="hud-pill">
                <div class="hud-icon">✦</div>
                <div class="hud-label">Score</div>
                <div class="hud-val" id="hud-score">1000</div>
            </div>
            <div class="hud-pill">
                <div class="hud-icon">⏱</div>
                <div class="hud-label">Temps</div>
                <div class="hud-val" id="hud-time">00:00</div>
            </div>

            <div class="progress-wrap">
                <div class="progress-label">Progression</div>
                <div class="progress-bar-bg">
                    <div class="progress-bar-fill" id="progress-fill"></div>
                </div>
                <div class="progress-count" id="progress-count">0 / 0</div>
            </div>

            <div class="hint-section">
                <div class="hint-title">⚗ Aides</div>
                <button class="btn-hint green" onclick="toggleRef()">🖼 Référence</button>
                <button class="btn-hint blue" onclick="highlightTiles()">🔍 Positions</button>
                <button class="btn-hint orange" id="btn-autostep" onclick="autoSolveStep()">⚡ Indice <span class="cost">−50pts</span></button>
                <button class="btn-hint red" id="btn-cancel" onclick="clearSelection()" style="display:none">✕ Annuler</button>
                <div class="hint-uses">Indices auto: <b id="hint-count">3</b></div>
            </div>

            <button class="btn-hint" onclick="resetToMenu()" style="margin-top:2px;font-size:9px">⌂ Menu</button>
        </div>

        <!-- CENTER: puzzle -->
        <div class="puzzle-area">
            <div id="puzzle-wrap">
                <div id="fifteen"></div>
                <div id="swap-toast">Sélectionne une 2ᵉ pièce</div>
            </div>
            <div style="font-size:9px;color:var(--text-dim);letter-spacing:1px;font-family:'Cinzel',serif">✦ Clique deux pièces pour les échanger ✦</div>
        </div>

        <!-- RIGHT: reference image -->
        <div class="ref-panel" id="ref-panel">
            <div class="ref-header">🎯 Image Cible</div>
            <div class="ref-image-wrap" onclick="openLightbox()">
                <img id="ref-img" src="" alt="Référence" />
                <div class="ref-grid-overlay" id="ref-grid-overlay"></div>
                <div class="ref-expand-btn">🔍</div>
            </div>
            <div class="ref-label">Clique pour agrandir</div>
            <button class="btn-hint blue" onclick="toggleRefGrid()" id="btn-ref-grid" style="font-size:9px;padding:5px 7px"># Numéros</button>
        </div>
    </div>

    <!-- Lightbox -->
    <div id="ref-lightbox" onclick="closeLightbox()">
        <div class="lightbox-title">🎯 Image à reconstituer</div>
        <div class="lightbox-img-wrap" onclick="event.stopPropagation()">
            <img id="lightbox-img" src="" alt="" />
            <div class="lightbox-grid">
                <div class="lb-grid-table" id="lb-grid-table"></div>
            </div>
        </div>
        <div class="lightbox-close">✕ Fermer</div>
    </div>

    <!-- Result -->
    <div id="result-overlay">
        <canvas id="confetti-canvas"></canvas>
        <div class="res-container" id="res-container">
            <div class="res-trophy">🏆</div>
            <div class="res-stars">⭐⭐⭐</div>
            <div class="res-title">Bravo !</div>
            <div class="res-divider"></div>
            <div class="res-score" id="res-score">Score : 0</div>
            <div class="res-detail" id="res-detail"></div>
            <div class="res-btns">
                <button class="btn-play" onclick="resetToMenu()">▶ Rejouer</button>
                <button class="btn-menu" onclick="goMenu()">⌂ Menu</button>
            </div>
        </div>
    </div>
    <div class="saving" id="saving">⏳ Enregistrement…</div>

    <!-- ═══════════ SETUP ═══════════ -->
    <script>
        window.setup = {
            puzzle_fifteen: {
                diff: 6,
                size: [360, 480],
                grid: [3, 4],
                fill: false,
                number: false,
                art: {
                    url: '../../../public/images/GAMES/image_puzzle/art1.png',
                    ratio: false
                },
                keyBoard: false,
                gamePad: false,
                time: 0.12,
                style: 'border-radius:7px;cursor:pointer;background-color:rgba(10,18,40,.15);' +
                    'display:grid;align-items:center;justify-items:center;' +
                    'font-family:Cinzel,serif;color:#FFD166;font-size:15px;'
            }
        };
    </script>
    <script src="../../../public/js/games/fifteen_puzzle.js"></script>
    <script src="../../../public/js/games/BehaviorCollector.js"></script>

    <script>
        /* ══════════════════════════════════════════
   CONSTANTS & STATE
══════════════════════════════════════════ */
        const GAME_ID = 'image_puzzle';
        const SESSION_ID = '<?= $sessionId ?>';
        const BUDDY_ID = '<?= $buddyId ?>';

        /* ─── BUDDY SVGs ─── */
        const BIG = {
            joy: `<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="30" rx="46" ry="24" fill="#38BDF8"/>
<polygon points="70,20 80,2 93,22" fill="#38BDF8"/>
<polygon points="90,16 102,0 112,20" fill="#60CAFF"/>
<polygon points="50,26 58,6 72,26" fill="#29A8E0"/>
<polygon points="110,22 118,4 130,26" fill="#60CAFF"/>
<ellipse cx="90" cy="120" rx="62" ry="66" fill="#FDE68A"/>
<ellipse cx="40" cy="134" rx="20" ry="12" fill="rgba(251,146,60,.3)"/>
<ellipse cx="140" cy="134" rx="20" ry="12" fill="rgba(251,146,60,.3)"/>
<ellipse cx="66" cy="112" rx="20" ry="22" fill="white"/>
<circle cx="66" cy="115" r="13" fill="#38BDF8"/>
<circle cx="66" cy="115" r="7.5" fill="#1E3A5F"/>
<circle cx="70" cy="110" r="3.5" fill="white"/>
<ellipse cx="114" cy="112" rx="20" ry="22" fill="white"/>
<circle cx="114" cy="115" r="13" fill="#38BDF8"/>
<circle cx="114" cy="115" r="7.5" fill="#1E3A5F"/>
<circle cx="118" cy="110" r="3.5" fill="white"/>
<path d="M52 148 Q90 180 128 148" stroke="#B45309" stroke-width="6" fill="none" stroke-linecap="round"/>
<rect x="74" y="148" width="13" height="12" rx="3.5" fill="white"/>
<rect x="90" y="148" width="13" height="12" rx="3.5" fill="white"/>
<rect x="106" y="148" width="10" height="12" rx="3.5" fill="white"/>
</g></svg>`,
            sadness: `<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="46" rx="54" ry="38" fill="#2563EB"/>
<ellipse cx="50" cy="72" rx="18" ry="32" fill="#1D4ED8"/>
<ellipse cx="90" cy="126" rx="52" ry="60" fill="#93C5FD"/>
<ellipse cx="66" cy="118" rx="15" ry="18" fill="white"/>
<circle cx="66" cy="121" r="11" fill="#2563EB"/>
<circle cx="66" cy="121" r="6" fill="#1E3A8A"/>
<circle cx="70" cy="116" r="3" fill="white"/>
<ellipse cx="114" cy="118" rx="15" ry="18" fill="white"/>
<circle cx="114" cy="121" r="11" fill="#2563EB"/>
<circle cx="114" cy="121" r="6" fill="#1E3A8A"/>
<circle cx="118" cy="116" r="3" fill="white"/>
<path d="M60 156 Q90 144 120 156" stroke="#1D4ED8" stroke-width="5" fill="none" stroke-linecap="round"/>
</g></svg>`,
            anger: `<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<rect x="20" y="52" width="140" height="120" rx="20" fill="#DC2626"/>
<ellipse cx="60" cy="114" rx="20" ry="16" fill="white"/>
<circle cx="60" cy="114" r="11" fill="#7F1D1D"/>
<circle cx="63" cy="110" r="5" fill="white"/>
<ellipse cx="120" cy="114" rx="20" ry="16" fill="white"/>
<circle cx="120" cy="114" r="11" fill="#7F1D1D"/>
<circle cx="123" cy="110" r="5" fill="white"/>
<rect x="46" y="144" width="88" height="22" rx="10" fill="#7F1D1D"/>
<rect x="48" y="144" width="14" height="22" fill="white"/>
<rect x="64" y="144" width="14" height="22" fill="white"/>
<rect x="80" y="144" width="14" height="22" fill="white"/>
<rect x="96" y="144" width="14" height="22" fill="white"/>
</g></svg>`,
            disgust: `<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="34" rx="54" ry="30" fill="#15803D"/>
<ellipse cx="90" cy="120" rx="56" ry="62" fill="#4ADE80"/>
<ellipse cx="64" cy="108" rx="22" ry="18" fill="white"/>
<circle cx="64" cy="108" r="13" fill="#15803D"/>
<circle cx="64" cy="108" r="7" fill="#052e16"/>
<circle cx="68" cy="103" r="4" fill="white"/>
<ellipse cx="116" cy="108" rx="22" ry="18" fill="white"/>
<circle cx="116" cy="108" r="13" fill="#15803D"/>
<circle cx="116" cy="108" r="7" fill="#052e16"/>
<circle cx="120" cy="103" r="4" fill="white"/>
<path d="M56 148 Q74 138 90 142 Q106 138 124 148" stroke="#14532D" stroke-width="5" fill="none" stroke-linecap="round"/>
</g></svg>`,
            fear: `<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="126" rx="48" ry="72" fill="#D8B4FE"/>
<ellipse cx="60" cy="106" rx="26" ry="30" fill="white"/>
<circle cx="60" cy="110" r="18" fill="#7E22CE"/>
<circle cx="60" cy="110" r="9" fill="#1A0533"/>
<circle cx="65" cy="103" r="5.5" fill="white"/>
<ellipse cx="120" cy="106" rx="26" ry="30" fill="white"/>
<circle cx="120" cy="110" r="18" fill="#7E22CE"/>
<circle cx="120" cy="110" r="9" fill="#1A0533"/>
<circle cx="125" cy="103" r="5.5" fill="white"/>
<ellipse cx="90" cy="164" rx="18" ry="14" fill="#4C1D95"/>
<ellipse cx="90" cy="162" rx="12" ry="10" fill="#1A0533"/>
</g></svg>`,
            anxiety: `<svg viewBox="0 0 180 200" xmlns="http://www.w3.org/2000/svg"><g>
<ellipse cx="90" cy="38" rx="58" ry="32" fill="#EA580C"/>
<ellipse cx="90" cy="128" rx="58" ry="70" fill="#FDBA74"/>
<circle cx="64" cy="118" r="20" fill="white"/>
<circle cx="64" cy="118" r="11" fill="#431407"/>
<circle cx="68" cy="112" r="3.5" fill="white"/>
<circle cx="116" cy="118" r="20" fill="white"/>
<circle cx="116" cy="118" r="11" fill="#431407"/>
<circle cx="120" cy="112" r="3.5" fill="white"/>
<path d="M48 156 Q68 166 90 156 Q112 166 132 156" stroke="#92400E" stroke-width="5" fill="none" stroke-linecap="round"/>
</g></svg>`
        };

        /* ─── BUDDY META (mirrors menu.php BUDDY_META) ─── */
        const BUDDY_META = {
            joy: {
                color: '#FBBF24',
                rgb: '251,191,36'
            },
            sadness: {
                color: '#60A5FA',
                rgb: '96,165,250'
            },
            anger: {
                color: '#F87171',
                rgb: '248,113,113'
            },
            disgust: {
                color: '#4ADE80',
                rgb: '74,222,128'
            },
            fear: {
                color: '#C084FC',
                rgb: '192,132,252'
            },
            anxiety: {
                color: '#FB923C',
                rgb: '251,146,60'
            }
        };

        /* ─── INJECT BUDDY AVATAR — read from sessionStorage like menu.php ─── */
        function initBuddyAvatar() {
            let buddy = null;
            try {
                const raw = sessionStorage.getItem('chosen_character');
                if (raw) buddy = JSON.parse(raw);
            } catch (e) {}

            /* fallback to PHP session value, then to joy */
            const id = (buddy && BIG[buddy.id]) ? buddy.id :
                (BIG['<?= $buddyId ?>'] ? '<?= $buddyId ?>' :
                    'joy');

            const avatarEl = document.getElementById('buddy-avatar');
            if (avatarEl) avatarEl.innerHTML = BIG[id];

            /* apply buddy accent color to avatar ring */
            const meta = BUDDY_META[id] || BUDDY_META.joy;
            const style = document.getElementById('buddy-avatar').style;
            style.borderColor = meta.color;
            style.boxShadow = `0 0 18px rgba(${meta.rgb}, 0.55), 0 0 6px rgba(${meta.rgb}, 0.3)`;
        }
        initBuddyAvatar();

        const IMAGE_POOL = [
            '../../../public/images/GAMES/image_puzzle/art1.png',
            '../../../public/images/GAMES/image_puzzle/art2.jpg',
            '../../../public/images/GAMES/image_puzzle/art3.jpg',
        ];
        const DIFF_CONFIG = {
            easy: {
                grid: [3, 4],
                diff: 100,
                size: [360, 480],
                time: 0.12
            },
            medium: {
                grid: [4, 5],
                diff: 250,
                size: [400, 500],
                time: 0.10
            },
            hard: {
                grid: [5, 6],
                diff: 500,
                size: [400, 480],
                time: 0.08
            },
        };
        const STATE = {
            INIT: 'INIT',
            PLAYING: 'PLAYING',
            DONE: 'DONE'
        };

        let gameState = STATE.INIT;
        let difficulty = 'easy';
        let moveCount = 0;
        let elapsed = 0;
        let timerInterval = null;
        let collector = null;
        let hintCount = 3;
        let hintPenalty = 0;
        let refGridVisible = false;
        let selectedSlot = null;

        /* ══════════════════════════════════════════
           PAGE ENTRANCE
        ══════════════════════════════════════════ */
        window.addEventListener('load', () => {
            const tl = gsap.timeline({
                defaults: {
                    ease: 'power3.out'
                }
            });
            tl.to('#topbar', {
                    y: 0,
                    opacity: 1,
                    duration: .8
                })
                .to('#diff-header', {
                    y: 0,
                    opacity: 1,
                    duration: .7
                }, '-=.3')
                .to('#diff-sub', {
                    y: 0,
                    opacity: 1,
                    duration: .5
                }, '-=.3')
                .to('.diff-card', {
                    y: 0,
                    opacity: 1,
                    scale: 1,
                    duration: .6,
                    stagger: .15,
                    ease: 'back.out(1.7)'
                }, '-=.2')
                .to('.floating-star', {
                    scale: 1,
                    opacity: .7,
                    duration: .4,
                    stagger: .08
                }, '-=.4');
        });

        /* cursor + parallax */
        document.addEventListener('mousemove', e => {
            gsap.to('#cursor-glow', {
                x: e.clientX,
                y: e.clientY,
                duration: .6,
                ease: 'power2.out'
            });
            const rx = (e.clientX / innerWidth - .5) * 20,
                ry = (e.clientY / innerHeight - .5) * 12;
            gsap.to('#bg-mid', {
                x: rx,
                y: ry,
                duration: 1.2,
                ease: 'power2.out'
            });
        });
        document.querySelectorAll('.diff-card').forEach(card => {
            card.addEventListener('mousemove', e => {
                const r = card.getBoundingClientRect();
                gsap.to(card, {
                    rotateY: (e.clientX - r.left - r.width / 2) / r.width * 14,
                    rotateX: -(e.clientY - r.top - r.height / 2) / r.height * 14,
                    duration: .3,
                    ease: 'power2.out',
                    transformPerspective: 800
                });
            });
            card.addEventListener('mouseleave', () => gsap.to(card, {
                rotateY: 0,
                rotateX: 0,
                duration: .5,
                ease: 'elastic.out(1,.5)'
            }));
        });

        /* ══════════════════════════════════════════
           START GAME
        ══════════════════════════════════════════ */
        async function startGame(diff) {
            difficulty = diff;
            gameState = STATE.PLAYING;
            hintCount = 3;
            hintPenalty = 0;
            document.getElementById('hint-count').textContent = '3';
            document.getElementById('btn-autostep').disabled = false;

            collector = (typeof BehaviorCollector !== 'undefined') ?
                new BehaviorCollector(GAME_ID) :
                {
                    record: () => {},
                    flush: async () => {}
                };

            try {
                await fetch('../../../games/image_puzzle/image_puzzle_backend.php?action=start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        difficulty
                    })
                });
            } catch (e) {}

            gsap.to('#screen-diff', {
                opacity: 0,
                scale: .95,
                duration: .4,
                ease: 'power2.in',
                onComplete: () => {
                    document.getElementById('screen-diff').style.display = 'none';
                    gsap.set('#screen-diff', {
                        opacity: 1,
                        scale: 1
                    });
                    document.getElementById('screen-game').style.display = 'flex';
                    gsap.fromTo('#screen-game', {
                        opacity: 0,
                        scale: .96
                    }, {
                        opacity: 1,
                        scale: 1,
                        duration: .5,
                        ease: 'power3.out'
                    });
                    gsap.fromTo('.hud-pill', {
                        y: -30,
                        opacity: 0
                    }, {
                        y: 0,
                        opacity: 1,
                        duration: .5,
                        stagger: .1,
                        ease: 'back.out(2)',
                        delay: .2
                    });
                    gsap.fromTo('#puzzle-wrap', {
                        y: 40,
                        opacity: 0,
                        scale: .9
                    }, {
                        y: 0,
                        opacity: 1,
                        scale: 1,
                        duration: .6,
                        ease: 'back.out(1.4)',
                        delay: .4
                    });
                    gsap.fromTo('.ref-panel', {
                        x: 40,
                        opacity: 0
                    }, {
                        x: 0,
                        opacity: 1,
                        duration: .5,
                        ease: 'power3.out',
                        delay: .5
                    });
                    gsap.fromTo('.game-sidebar', {
                        x: -40,
                        opacity: 0
                    }, {
                        x: 0,
                        opacity: 1,
                        duration: .5,
                        ease: 'power3.out',
                        delay: .4
                    });
                }
            });

            buildPuzzle(diff);
        }

        /* ══════════════════════════════════════════
           BUILD PUZZLE
        ══════════════════════════════════════════ */
        function buildPuzzle(diff) {
            const cfg = DIFF_CONFIG[diff];
            const img = IMAGE_POOL[Math.floor(Math.random() * IMAGE_POOL.length)];

            /* set reference images */
            document.getElementById('ref-img').src = img;
            document.getElementById('lightbox-img').src = img;

            window.setup.puzzle_fifteen = {
                diff: cfg.diff,
                size: [...cfg.size],
                grid: [...cfg.grid],
                fill: false,
                number: false,
                art: {
                    url: img,
                    ratio: false
                },
                keyBoard: false,
                gamePad: false,
                time: cfg.time,
                style: 'border-radius:7px;cursor:pointer;background-color:rgba(10,18,40,.15);' +
                    'display:grid;align-items:center;justify-items:center;' +
                    'font-family:Cinzel,serif;color:#FFD166;font-size:15px;'
            };

            const container = document.getElementById('fifteen');
            container.innerHTML = '';

            document.getElementById('puzzle-wrap').style.width = cfg.size[0] + 'px';
            document.getElementById('puzzle-wrap').style.height = cfg.size[1] + 'px';

            window.p = window.setup.puzzle_fifteen;
            window.freeslot = [];
            window.size = [];
            window.m = [];
            window.f = container;
            window.o = undefined;

            ceation_slots();
            tagSlots();
            setupFreeSwap();
            buildRefGrids(cfg.grid[0], cfg.grid[1]);

            moveCount = 0;
            elapsed = 0;
            selectedSlot = null;
            updateHUD();
            updateProgress();
            startTimer();
        }

        /* ══════════════════════════════════════════
           TAG SLOTS WITH HOME POSITION
        ══════════════════════════════════════════ */
        function tagSlots() {
            const gw = window.p.grid[0] + 1;
            const gh = window.p.grid[1] + 1;
            const tw = window.p.size[0] / gw;
            const th = window.p.size[1] / gh;

            Array.from(document.getElementById('fifteen').children).forEach(slot => {
                const bp = slot.style.backgroundPosition || '';
                const m = bp.match(/([-\d.]+)px\s+([-\d.]+)px/);
                if (m) {
                    const bx = parseFloat(m[1]),
                        by = parseFloat(m[2]);
                    const hx = Math.round(Math.abs(bx) / tw);
                    const hy = Math.round(Math.abs(by) / th);
                    slot.dataset.homeLeft = hx * tw;
                    slot.dataset.homeTop = hy * th;
                    slot.dataset.tileNum = hy * gw + hx + 1;
                    slot.dataset.isBlank = '0';
                } else {
                    slot.dataset.homeLeft = 'blank';
                    slot.dataset.homeTop = 'blank';
                    slot.dataset.isBlank = '1';
                }
            });
        }

        /* ══════════════════════════════════════════
           FREE SWAP — replace engine click handlers
        ══════════════════════════════════════════ */
        function setupFreeSwap() {
            const container = document.getElementById('fifteen');
            /* clone to strip engine listeners */
            Array.from(container.children).forEach(slot => {
                const cl = slot.cloneNode(true);
                container.replaceChild(cl, slot);
            });
            /* add smooth transition + our listener */
            Array.from(container.children).forEach(slot => {
                slot.style.transition = 'left .28s cubic-bezier(.4,0,.2,1), top .28s cubic-bezier(.4,0,.2,1)';
                slot.addEventListener('click', () => handleSlotClick(slot));
                slot.addEventListener('mouseenter', () => {
                    if (slot !== selectedSlot) gsap.to(slot, {
                        scale: 1.05,
                        duration: .15
                    });
                });
                slot.addEventListener('mouseleave', () => {
                    if (slot !== selectedSlot) gsap.to(slot, {
                        scale: 1,
                        duration: .15
                    });
                });
            });
        }

        function handleSlotClick(slot) {
            if (gameState !== STATE.PLAYING) return;
            if (!selectedSlot) {
                selectedSlot = slot;
                slot.classList.add('tile-selected');
                gsap.to(slot, {
                    scale: 1.1,
                    duration: .2,
                    ease: 'back.out(2)'
                });
                document.getElementById('swap-toast').classList.add('show');
                document.getElementById('btn-cancel').style.display = 'flex';
            } else if (selectedSlot === slot) {
                clearSelection();
            } else {
                swapTiles(selectedSlot, slot);
                clearSelection();
            }
        }

        function clearSelection() {
            if (selectedSlot) {
                selectedSlot.classList.remove('tile-selected');
                gsap.to(selectedSlot, {
                    scale: 1,
                    duration: .2
                });
                selectedSlot = null;
            }
            document.getElementById('swap-toast').classList.remove('show');
            document.getElementById('btn-cancel').style.display = 'none';
        }

        /* ══════════════════════════════════════════
           SWAP TWO TILES
        ══════════════════════════════════════════ */
        function swapTiles(a, b, silent) {
            const gw = window.p.grid[0] + 1,
                gh = window.p.grid[1] + 1;
            const tw = window.p.size[0] / gw,
                th = window.p.size[1] / gh;
            const ax = parseFloat(a.style.left),
                ay = parseFloat(a.style.top);
            const bx = parseFloat(b.style.left),
                by = parseFloat(b.style.top);

            gsap.to(a, {
                left: bx,
                top: by,
                duration: .3,
                ease: 'power2.inOut'
            });
            gsap.to(b, {
                left: ax,
                top: ay,
                duration: .3,
                ease: 'power2.inOut',
                onComplete: () => {
                    const aGX = Math.round(ax / tw),
                        aGY = Math.round(ay / th);
                    const bGX = Math.round(bx / tw),
                        bGY = Math.round(by / th);
                    const aV = (window.m[aGY] || [])[aGX];
                    const bV = (window.m[bGY] || [])[bGX];
                    if (window.m[aGY]) window.m[aGY][aGX] = bV;
                    if (window.m[bGY]) window.m[bGY][bGX] = aV;
                    if (!silent) {
                        moveCount++;
                        updateHUD();
                        updateProgress();
                        gsap.fromTo('#hud-moves', {
                            scale: 1.35
                        }, {
                            scale: 1,
                            duration: .3,
                            ease: 'back.out(2)'
                        });
                        if (typeof collector !== 'undefined') collector.record('move_count', moveCount);
                    }
                    checkWin();
                }
            });

            /* mini particles */
            if (!silent) {
                const wr = document.getElementById('puzzle-wrap').getBoundingClientRect();
                spawnParticles((ax + bx) / 2 + wr.left, (ay + by) / 2 + wr.top);
            }
        }

        function spawnParticles(cx, cy) {
            const COLS = ['#FFD166', '#7BDFFF', '#2ED573', '#FF6B35', '#B8A0FF'];
            for (let i = 0; i < 7; i++) {
                const el = document.createElement('div');
                el.style.cssText = `position:fixed;left:${cx}px;top:${cy}px;width:6px;height:6px;border-radius:50%;background:${COLS[i%COLS.length]};pointer-events:none;z-index:9999;transform:translate(-50%,-50%)`;
                document.body.appendChild(el);
                const ang = (i / 7) * Math.PI * 2;
                gsap.to(el, {
                    x: Math.cos(ang) * 50,
                    y: Math.sin(ang) * 50,
                    opacity: 0,
                    scale: .3,
                    duration: .5 + Math.random() * .3,
                    ease: 'power2.out',
                    onComplete: () => el.remove()
                });
            }
        }

        /* ══════════════════════════════════════════
           WIN CHECK (manual — no engine dependency)
        ══════════════════════════════════════════ */
        function checkWin() {
            const gw = window.p.grid[0] + 1,
                gh = window.p.grid[1] + 1;
            let expected = 1,
                won = true;
            outer: for (let y = 0; y < gh; y++)
                for (let x = 0; x < gw; x++) {
                    const v = (window.m[y] || [])[x];
                    if (v === 0 || v === undefined) {
                        expected++;
                        continue;
                    }
                    if (v !== expected) {
                        won = false;
                        break outer;
                    }
                    expected++;
                }
            if (won) setTimeout(onWin, 300);
        }

        /* ══════════════════════════════════════════
           HINT SYSTEM
        ══════════════════════════════════════════ */
        function highlightTiles() {
            const slots = Array.from(document.getElementById('fifteen').children);
            slots.forEach(s => {
                s.classList.remove('tile-correct', 'tile-wrong');
                if (s.dataset.isBlank === '1') return;
                const dl = Math.abs(parseFloat(s.style.left) - parseFloat(s.dataset.homeLeft));
                const dt = Math.abs(parseFloat(s.style.top) - parseFloat(s.dataset.homeTop));
                s.classList.add(dl < 2 && dt < 2 ? 'tile-correct' : 'tile-wrong');
            });
            gsap.fromTo('.tile-wrong', {
                opacity: .4
            }, {
                opacity: 1,
                duration: .15,
                repeat: 3,
                yoyo: true
            });
            gsap.fromTo('.tile-correct', {
                scale: .96
            }, {
                scale: 1,
                duration: .15,
                repeat: 3,
                yoyo: true,
                ease: 'power1.inOut'
            });
            setTimeout(() => slots.forEach(s => s.classList.remove('tile-correct', 'tile-wrong')), 4500);
        }

        function autoSolveStep() {
            if (hintCount <= 0 || gameState !== STATE.PLAYING) return;
            const slots = Array.from(document.getElementById('fifteen').children);
            let best = null,
                bestDist = -1;
            slots.forEach(s => {
                if (s.dataset.isBlank === '1') return;
                const d = Math.abs(parseFloat(s.style.left) - parseFloat(s.dataset.homeLeft)) +
                    Math.abs(parseFloat(s.style.top) - parseFloat(s.dataset.homeTop));
                if (d > bestDist) {
                    bestDist = d;
                    best = s;
                }
            });
            if (!best || bestDist < 2) return;

            const hl = parseFloat(best.dataset.homeLeft),
                ht = parseFloat(best.dataset.homeTop);
            const target = slots.find(s => Math.abs(parseFloat(s.style.left) - hl) < 2 && Math.abs(parseFloat(s.style.top) - ht) < 2);

            hintCount--;
            hintPenalty += 50;
            document.getElementById('hint-count').textContent = hintCount;
            if (hintCount <= 0) document.getElementById('btn-autostep').disabled = true;

            /* highlight both tiles before swapping */
            gsap.to(best, {
                scale: 1.12,
                duration: .25
            });
            if (target) gsap.to(target, {
                scale: 1.12,
                duration: .25
            });

            setTimeout(() => {
                gsap.to(best, {
                    scale: 1,
                    duration: .2
                });
                if (target) gsap.to(target, {
                    scale: 1,
                    duration: .2
                });
                if (target) swapTiles(best, target, true); // silent=true, moveCount handled below
                else {
                    gsap.to(best, {
                        left: hl,
                        top: ht,
                        duration: .3,
                        ease: 'power2.inOut'
                    });
                }
                /* auto-step costs but doesn't add a move */
                updateHUD();
            }, 350);
        }

        function toggleRef() {
            const p = document.getElementById('ref-panel');
            const visible = parseFloat(p.style.opacity || '1') > 0.5;
            gsap.to(p, {
                opacity: visible ? 0.12 : 1,
                duration: .3
            });
        }

        function toggleRefGrid() {
            refGridVisible = !refGridVisible;
            document.getElementById('ref-grid-overlay').classList.toggle('show', refGridVisible);
            document.getElementById('lb-grid-table').style.opacity = refGridVisible ? '1' : '0';
            document.getElementById('btn-ref-grid').textContent = refGridVisible ? '# Masquer' : '# Numéros';
        }

        function openLightbox() {
            document.getElementById('ref-lightbox').classList.add('show');
            gsap.fromTo('#ref-lightbox > *', {
                y: 20,
                opacity: 0
            }, {
                y: 0,
                opacity: 1,
                duration: .4,
                stagger: .1,
                ease: 'power2.out'
            });
        }

        function closeLightbox() {
            document.getElementById('ref-lightbox').classList.remove('show');
        }

        /* ══════════════════════════════════════════
           BUILD REFERENCE GRID NUMBER OVERLAYS
        ══════════════════════════════════════════ */
        function buildRefGrids(cols, rows) {
            const gw = cols + 1,
                gh = rows + 1;

            function fill(el) {
                el.innerHTML = '';
                el.style.gridTemplateColumns = `repeat(${gw},1fr)`;
                el.style.gridTemplateRows = `repeat(${gh},1fr)`;
                for (let r = 0; r < gh; r++)
                    for (let c = 0; c < gw; c++) {
                        const cell = document.createElement('div');
                        cell.className = el.classList.contains('ref-grid-overlay') ? 'ref-grid-cell' : 'lb-grid-cell';
                        const num = r * gw + c + 1;
                        if (num <= gw * gh - 1) cell.textContent = num;
                        el.appendChild(cell);
                    }
            }
            fill(document.getElementById('ref-grid-overlay'));
            const lb = document.getElementById('lb-grid-table');
            lb.innerHTML = '';
            lb.style.gridTemplateColumns = `repeat(${gw},1fr)`;
            lb.style.gridTemplateRows = `repeat(${gh},1fr)`;
            for (let r = 0; r < gh; r++)
                for (let c = 0; c < gw; c++) {
                    const cell = document.createElement('div');
                    cell.className = 'lb-grid-cell';
                    const num = r * gw + c + 1;
                    if (num <= gw * gh - 1) cell.textContent = num;
                    lb.appendChild(cell);
                }
            lb.style.opacity = refGridVisible ? '1' : '0';
        }

        /* ══════════════════════════════════════════
           PROGRESS TRACKER
        ══════════════════════════════════════════ */
        function updateProgress() {
            const slots = Array.from(document.getElementById('fifteen').children);
            let correct = 0,
                total = 0;
            slots.forEach(s => {
                if (s.dataset.isBlank === '1') return;
                total++;
                if (Math.abs(parseFloat(s.style.left) - parseFloat(s.dataset.homeLeft)) < 2 &&
                    Math.abs(parseFloat(s.style.top) - parseFloat(s.dataset.homeTop)) < 2) correct++;
            });
            const pct = total ? (correct / total) * 100 : 0;
            document.getElementById('progress-fill').style.width = pct + '%';
            document.getElementById('progress-count').textContent = `${correct} / ${total}`;
        }

        /* ══════════════════════════════════════════
           TIMER / SCORE / HUD
        ══════════════════════════════════════════ */
        function startTimer() {
            clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                elapsed++;
                document.getElementById('hud-time').textContent =
                    `${String(Math.floor(elapsed/60)).padStart(2,'0')}:${String(elapsed%60).padStart(2,'0')}`;
            }, 1000);
        }

        function calcScore() {
            return Math.max(100, 1000 - moveCount * 5 - hintPenalty);
        }

        function updateHUD() {
            const score = calcScore();
            document.getElementById('hud-moves').textContent = moveCount;
            document.getElementById('hud-score').textContent = score;
            document.getElementById('hud-score-top').textContent = score;
        }

        /* ══════════════════════════════════════════
           WIN HANDLER
        ══════════════════════════════════════════ */
        async function onWin() {
            if (gameState !== STATE.PLAYING) return;
            gameState = STATE.DONE;
            clearInterval(timerInterval);
            clearSelection();
            if (collector) {
                collector.record('completion_rate', 1);
                collector.record('session_duration', elapsed);
                await collector.flush();
            }
            const score = calcScore();
            document.getElementById('res-score').textContent = `Score : ${score}`;
            document.getElementById('res-detail').textContent = `${moveCount} mouvement${moveCount>1?'s':''} · ${formatTime(elapsed)}`;
            document.querySelector('.res-stars').textContent = score >= 900 ? '⭐⭐⭐' : score >= 600 ? '⭐⭐' : '⭐';
            document.getElementById('result-overlay').classList.add('show');
            const tl = gsap.timeline();
            tl.fromTo('#res-container', {
                    scale: .5,
                    opacity: 0,
                    rotateY: 30
                }, {
                    scale: 1,
                    opacity: 1,
                    rotateY: 0,
                    duration: .8,
                    ease: 'back.out(1.7)'
                })
                .fromTo('.res-trophy', {
                    scale: 0,
                    rotation: -30
                }, {
                    scale: 1,
                    rotation: 0,
                    duration: .6,
                    ease: 'elastic.out(1,.5)'
                }, '-=.3')
                .fromTo('.res-stars', {
                    scale: 0
                }, {
                    scale: 1,
                    duration: .4,
                    ease: 'back.out(2)'
                }, '-=.2')
                .fromTo('.res-title', {
                    y: 30,
                    opacity: 0
                }, {
                    y: 0,
                    opacity: 1,
                    duration: .5
                }, '-=.2')
                .fromTo('.res-score', {
                    y: 20,
                    opacity: 0
                }, {
                    y: 0,
                    opacity: 1,
                    duration: .4
                }, '-=.2')
                .fromTo('.res-btns', {
                    y: 20,
                    opacity: 0
                }, {
                    y: 0,
                    opacity: 1,
                    duration: .4
                }, '-=.1');
            launchConfetti();
            await submitScore(score, Math.max(3, elapsed));
        }

        /* ══════════════════════════════════════════
           CONFETTI (Mario Party style)
        ══════════════════════════════════════════ */
        function launchConfetti() {
            const cvs = document.getElementById('confetti-canvas');
            cvs.width = innerWidth;
            cvs.height = innerHeight;
            const ctx = cvs.getContext('2d');
            const COLS = ['#FFD166', '#FF6B35', '#2ED573', '#7BDFFF', '#FF4757', '#FFE566', '#B8A0FF'];
            const pieces = Array.from({
                length: 130
            }, () => ({
                x: Math.random() * innerWidth,
                y: -20 - Math.random() * 200,
                vx: (Math.random() - .5) * 4,
                vy: 2 + Math.random() * 5,
                size: 5 + Math.random() * 10,
                rot: Math.random() * Math.PI * 2,
                vrot: (Math.random() - .5) * .2,
                color: COLS[Math.floor(Math.random() * COLS.length)],
                shape: ['rect', 'circle', 'star'][Math.floor(Math.random() * 3)],
                alpha: 1
            }));
            let frame = 0;
            (function draw() {
                ctx.clearRect(0, 0, cvs.width, cvs.height);
                pieces.forEach(p => {
                    ctx.save();
                    ctx.globalAlpha = p.alpha;
                    ctx.translate(p.x, p.y);
                    ctx.rotate(p.rot);
                    ctx.fillStyle = p.color;
                    if (p.shape === 'rect') ctx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
                    else if (p.shape === 'circle') {
                        ctx.beginPath();
                        ctx.arc(0, 0, p.size / 2, 0, Math.PI * 2);
                        ctx.fill();
                    } else {
                        ctx.beginPath();
                        for (let i = 0; i < 5; i++) {
                            const a = (i * 4 * Math.PI / 5) - Math.PI / 2,
                                b = a + 2 * Math.PI / 5;
                            i === 0 ? ctx.moveTo(Math.cos(a) * p.size / 2, Math.sin(a) * p.size / 2) : ctx.lineTo(Math.cos(a) * p.size / 2, Math.sin(a) * p.size / 2);
                            ctx.lineTo(Math.cos(b) * p.size / 4, Math.sin(b) * p.size / 4);
                        }
                        ctx.closePath();
                        ctx.fill();
                    }
                    ctx.restore();
                    p.x += p.vx;
                    p.y += p.vy;
                    p.rot += p.vrot;
                    p.vy += .08;
                    if (p.y > innerHeight + 20) p.alpha -= .02;
                });
                if (++frame < 300) requestAnimationFrame(draw);
                else ctx.clearRect(0, 0, cvs.width, cvs.height);
            })();
        }

        /* ══════════════════════════════════════════
           SUBMIT / NAV / UTILS
        ══════════════════════════════════════════ */
        async function submitScore(points, duration) {
            const badge = document.getElementById('saving');
            badge.classList.add('show');
            try {
                const res = await fetch('../../../games/image_puzzle/image_puzzle_backend.php?action=score', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        session_id: SESSION_ID,
                        points,
                        completion_time: duration,
                        difficulty
                    })
                });
            } catch (e) {
                console.warn('Score submit failed:', e);
            } finally {
                badge.classList.remove('show');
            }
        }

        function resetToMenu() {
            gsap.to('#result-overlay', {
                opacity: 0,
                duration: .4,
                ease: 'power2.in',
                onComplete: () => {
                    document.getElementById('result-overlay').classList.remove('show');
                    gsap.set('#result-overlay', {
                        opacity: 1
                    });
                    document.getElementById('screen-game').style.display = 'none';
                    document.getElementById('screen-diff').style.display = 'flex';
                    gsap.fromTo('#screen-diff', {
                        opacity: 0,
                        scale: .96
                    }, {
                        opacity: 1,
                        scale: 1,
                        duration: .5,
                        ease: 'power3.out'
                    });
                    gsap.fromTo('.diff-card', {
                        y: 40,
                        opacity: 0,
                        scale: .9
                    }, {
                        y: 0,
                        opacity: 1,
                        scale: 1,
                        duration: .5,
                        stagger: .1,
                        ease: 'back.out(1.7)'
                    });
                }
            });
            clearInterval(timerInterval);
            gameState = STATE.INIT;
            moveCount = 0;
            selectedSlot = null;
        }

        function goMenu() {
            window.location.href = '../game-menu/menu.php';
        }

        function formatTime(s) {
            return `${String(Math.floor(s/60)).padStart(2,'0')}:${String(s%60).padStart(2,'0')}`;
        }

        /* ══════════════════════════════════════════
           AMBIENT PARTICLES
        ══════════════════════════════════════════ */
        (function() {
            const cvs = document.getElementById('particles'),
                ctx = cvs.getContext('2d');
            const T = [{
                color: '#FFD166',
                glow: 'rgba(255,209,102,.6)',
                size: 3
            }, {
                color: '#7BDFFF',
                glow: 'rgba(123,223,255,.5)',
                size: 2
            }, {
                color: '#4ECDC4',
                glow: 'rgba(78,205,196,.4)',
                size: 2.5
            }, {
                color: '#B8A0FF',
                glow: 'rgba(184,160,255,.4)',
                size: 2
            }, {
                color: '#2ED573',
                glow: 'rgba(46,213,115,.3)',
                size: 1.5
            }];
            const pts = Array.from({
                length: 60
            }, () => {
                const t = T[Math.floor(Math.random() * T.length)];
                return {
                    x: Math.random() * innerWidth,
                    y: Math.random() * innerHeight,
                    r: t.size + Math.random(),
                    vx: (Math.random() - .5) * .5,
                    vy: -.3 - Math.random() * .4,
                    color: t.color,
                    glow: t.glow,
                    life: Math.random()
                };
            });

            function resize() {
                cvs.width = innerWidth;
                cvs.height = innerHeight;
            }
            resize();
            window.addEventListener('resize', resize);

            function draw() {
                ctx.clearRect(0, 0, cvs.width, cvs.height);
                pts.forEach(p => {
                    ctx.save();
                    ctx.shadowBlur = 10;
                    ctx.shadowColor = p.glow;
                    ctx.globalAlpha = .4 + Math.sin(p.life * Math.PI * 2) * .2;
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = p.color;
                    ctx.fill();
                    ctx.restore();
                    p.x += p.vx;
                    p.y += p.vy;
                    p.life += .004;
                    if (p.y < -10) {
                        p.y = innerHeight + 10;
                        p.x = Math.random() * innerWidth;
                    }
                    if (p.x < -10 || p.x > cvs.width + 10) p.vx *= -1;
                });
                requestAnimationFrame(draw);
            }
            if (!window.matchMedia('(prefers-reduced-motion:reduce)').matches) draw();
        })();
    </script>
</body>

</html>