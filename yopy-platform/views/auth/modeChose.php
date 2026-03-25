
<<<<<<< Updated upstream
=======
// Mode-setter: JS redirects here with ?set_mode=child|parent
// This sets the session flag then bounces to the right destination.
if (isset($_GET['set_mode'])) {
    $mode = $_GET['set_mode'] === 'child' ? 'child' : 'parent';

    $_SESSION['chosen_mode'] = $mode;
    $_SESSION['role'] = $mode; // explicit role flag

    if ($mode === 'child') {
        // IMPORTANT:
        // do NOT do: $_SESSION['child_id'] = $_SESSION['user_id'];

        // Optional safety: clear invalid legacy value where child_id was set to user_id
        if (
            isset($_SESSION['child_id'], $_SESSION['user_id']) &&
            (int)$_SESSION['child_id'] === (int)$_SESSION['user_id']
        ) {
            unset($_SESSION['child_id']);
        }

        header('Location: ../child/character-selection/choose-character.php');
    } else {
        // Optional cleanup when entering parent mode
        unset($_SESSION['child_id']);

        header('Location: ../parent/dashboard/index.php');
    }
    exit;
}

// Compute base path so the logout link works regardless of deployment sub-folder
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$basePath = ($basePath === '/' ? '' : $basePath);
// Walk up two levels: views/auth → views → root
$basePath = dirname(dirname($basePath));

$nickname  = htmlspecialchars($_SESSION['username'] ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?>
>>>>>>> Stashed changes
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOPY — Choose Your Path</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@600;700;800;900&family=Barlow+Condensed:ital,wght@0,300;0,600;0,700;0,900;1,300&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ══════════════════════════════════════════
           RESET
        ══════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { width: 100%; height: 100%; overflow: hidden; }
        body { font-family: 'Nunito', sans-serif; user-select: none; }

        /* ══════════════════════════════════════════
           GREETING BAR
        ══════════════════════════════════════════ */
        .g-bar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 50;
            height: 52px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px;
            background: rgba(3, 1, 20, 0.75);
            backdrop-filter: blur(22px);
            border-bottom: 1px solid rgba(157, 63, 255, 0.14);
        }
        .g-logo {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            background: linear-gradient(135deg, #b56dff, #f000f5);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }
        .g-welcome { font-size: 13px; color: rgba(255,255,255,0.5); }
        .g-welcome strong { color: rgba(255,255,255,0.88); }
        .g-logout {
            font-size: 11px; font-weight: 700; letter-spacing: 1.5px;
            text-transform: uppercase; text-decoration: none;
            color: rgba(255,255,255,0.35);
            transition: color 0.2s;
        }
        .g-logout:hover { color: rgba(255, 90, 140, 0.8); }

        /* ══════════════════════════════════════════
           SPLIT CONTAINER
        ══════════════════════════════════════════ */
        #splitWrap {
            position: fixed;
            top: 52px; left: 0; right: 0; bottom: 0;
            display: flex;
        }

        /* ══════════════════════════════════════════
           PANELS — SHARED
        ══════════════════════════════════════════ */
        .panel {
            position: relative;
            overflow: hidden;
            flex: 1 1 0%;
            cursor: pointer;
            transition: flex-grow 0.75s cubic-bezier(0.4, 0, 0.25, 1),
                        opacity  0.45s ease;
        }

        /* ══════════════════════════════════════════
           CHILD PANEL — left, bright, playful
        ══════════════════════════════════════════ */
        #childPanel {
            background: #FFF5FB;
        }
        #childPanel::before {
            content: '';
            position: absolute; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 75% 65% at 15% 15%, rgba(255,175,215,0.65) 0%, transparent 58%),
                radial-gradient(ellipse 55% 70% at 85% 80%, rgba(160,220,255,0.55) 0%, transparent 55%),
                radial-gradient(ellipse 65% 50% at 55% 50%, rgba(255,238,140,0.45) 0%, transparent 62%),
                radial-gradient(ellipse 40% 40% at 70% 20%, rgba(200,180,255,0.40) 0%, transparent 50%),
                linear-gradient(160deg, #FFF5FB 0%, #FFFCF0 55%, #F0FAFF 100%);
        }

        /* floating bubbles */
        .c-bub {
            position: absolute; border-radius: 50%;
            pointer-events: none; z-index: 1;
            animation: cBub var(--d,6s) var(--dl,0s) ease-in-out infinite alternate;
        }
        .cb1{ width:170px;height:170px; background:radial-gradient(circle at 35% 30%,#FFCDE8,rgba(255,107,174,0.18)); top:6%;  left:4%;  --d:5.2s; box-shadow:0 0 50px rgba(255,107,174,0.28);}
        .cb2{ width:110px;height:110px; background:radial-gradient(circle at 35% 30%,#B8ECFF,rgba(78,195,224,0.18));  bottom:12%;left:10%; --d:7.1s;--dl:-2.1s; box-shadow:0 0 35px rgba(78,195,224,0.25);}
        .cb3{ width: 90px;height: 90px; background:radial-gradient(circle at 35% 30%,#FFEEAA,rgba(255,214,10,0.2));   top:48%; right:6%; --d:8.4s;--dl:-3.3s; box-shadow:0 0 28px rgba(255,214,10,0.28);}
        .cb4{ width: 60px;height: 60px; background:radial-gradient(circle at 35% 30%,#D8BFFF,rgba(167,139,250,0.2)); top:22%;right:20%; --d:6.3s;--dl:-1.1s; box-shadow:0 0 20px rgba(167,139,250,0.3);}
        .cb5{ width: 45px;height: 45px; background:radial-gradient(circle at 35% 30%,#FFCDE8,rgba(255,107,174,0.1)); bottom:32%;right:14%;--d:5.8s;--dl:-4s;  box-shadow:0 0 15px rgba(255,107,174,0.2);}
        @keyframes cBub {
            0%   { transform: translateY(0)    scale(1)    rotate(0deg); }
            100% { transform: translateY(-22px) scale(1.06) rotate(6deg); }
        }

        /* floating emoji stars */
        .c-star {
            position: absolute; pointer-events: none; z-index: 2;
            font-size: var(--sz,28px);
            filter: drop-shadow(0 0 8px rgba(255,200,50,0.55));
            animation: starFloat var(--d,5s) var(--dl,0s) ease-in-out infinite alternate;
        }
        .cs1{top:10%;left:32%;  --sz:34px;--d:4.1s;}
        .cs2{top:72%;left:4%;   --sz:22px;--d:6.2s;--dl:-1.2s;}
        .cs3{top:18%;right:4%;  --sz:28px;--d:5.0s;--dl:-2.0s;}
        .cs4{bottom:18%;right:22%;--sz:20px;--d:7.2s;--dl:-3.1s;}
        .cs5{top:52%;left:28%;  --sz:16px;--d:4.7s;--dl:-1.7s;}
        @keyframes starFloat {
            0%   { transform: translateY(0)    rotate(0deg)  scale(1); }
            100% { transform: translateY(-18px) rotate(28deg) scale(1.12); }
        }

        /* child main content */
        #childPanel .p-content {
            position: absolute; inset: 0; z-index: 5;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 36px 28px; text-align: center;
            pointer-events: none;
        }
        #childPanel .p-content button { pointer-events: all; }

        .child-mascot {
            font-size: clamp(56px, 7vw, 82px); line-height: 1;
            margin-bottom: 14px;
            animation: mascotBounce 2.2s ease-in-out infinite;
            filter: drop-shadow(0 10px 24px rgba(255,107,160,0.4));
        }
        @keyframes mascotBounce {
            0%,100% { transform: translateY(0)    rotate(-4deg); }
            50%      { transform: translateY(-12px) rotate(4deg);  }
        }

        .child-title {
            font-family: 'Fredoka One', cursive;
            font-size: clamp(34px, 4.2vw, 62px);
            line-height: 1.1; color: #2D1B6E;
            margin-bottom: 6px;
        }
        .child-title .ta {
            background: linear-gradient(120deg, #FF6BAE, #FF9A3C, #FFD60A, #4ECDC4, #A78BFA);
            background-size: 250% auto;
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            animation: shift 5s linear infinite;
        }
        @keyframes shift { to { background-position: 250% center; } }

        .child-sub {
            font-size: clamp(12px,1.3vw,16px); font-weight: 800;
            color: #9C7BB5; letter-spacing: 2.5px; text-transform: uppercase;
            margin-bottom: 22px;
        }

        .chips { display:flex; flex-wrap:wrap; gap:8px; justify-content:center; margin-bottom:28px; }
        .chip {
            padding: 6px 15px; border-radius: 100px;
            font-size: 12.5px; font-weight: 700; white-space: nowrap;
        }
        .c-chip {
            background: rgba(255,107,174,0.14);
            border: 1.5px solid rgba(255,107,174,0.32);
            color: #C8357C;
        }

        .child-btn {
            font-family: 'Fredoka One', cursive;
            font-size: clamp(16px,1.6vw,21px);
            letter-spacing: 1px; color: #fff;
            border: none; cursor: pointer;
            border-radius: 100px; padding: 14px 36px;
            background: linear-gradient(135deg, #FF6BAE 0%, #FF9A3C 50%, #FFD60A 100%);
            background-size: 200% auto;
            box-shadow: 0 8px 30px rgba(255,107,174,0.45);
            transition: transform 0.25s ease, box-shadow 0.25s ease, background-position 0.4s ease;
        }
        .child-btn:hover {
            transform: translateY(-4px) scale(1.04);
            box-shadow: 0 16px 44px rgba(255,107,174,0.62);
            background-position: right center;
        }

        /* child hover bloom */
        #childPanel .hover-bloom {
            position: absolute; inset: 0; z-index: 3; pointer-events: none;
            background: radial-gradient(ellipse 85% 65% at 50% 50%, rgba(255,220,120,0.1), transparent);
            opacity: 0; transition: opacity 0.45s ease;
        }
        #childPanel:hover .hover-bloom { opacity: 1; }

        /* ══════════════════════════════════════════
           DIVIDER
        ══════════════════════════════════════════ */
        #divider {
            width: 3px; flex-shrink: 0; position: relative; z-index: 20;
            background: linear-gradient(to bottom,
                transparent 0%,
                rgba(255,107,174,0.7) 18%,
                rgba(255,214,10,0.9)  35%,
                rgba(157,63,255,1.0)  50%,
                rgba(245,158,11,0.9)  65%,
                rgba(59,130,246,0.7)  82%,
                transparent 100%
            );
            box-shadow: 0 0 14px rgba(157,63,255,0.35), 0 0 28px rgba(245,158,11,0.15);
            transition: opacity 0.5s ease;
        }
        #divider::after {
            content: '';
            position: absolute; inset: 0;
            background: inherit;
            filter: blur(5px); opacity: 0.55;
        }

        /* ══════════════════════════════════════════
           PARENT PANEL — right, dark, aware
        ══════════════════════════════════════════ */
        #parentPanel {
            background: #030C1A;
        }
        #parentPanel::before {
            content: '';
            position: absolute; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 65% 55% at 80% 8%,  rgba(59,130,246,0.14) 0%, transparent 55%),
                radial-gradient(ellipse 75% 55% at 20% 92%, rgba(245,158,11,0.13) 0%, transparent 55%),
                radial-gradient(ellipse 45% 65% at 50% 50%, rgba(16,185,129,0.05) 0%, transparent 60%),
                linear-gradient(160deg, #030C1A 0%, #050E26 50%, #0A1832 100%);
        }
        /* dot grid */
        #parentPanel::after {
            content: '';
            position: absolute; inset: 0; z-index: 0; pointer-events: none;
            background-image: radial-gradient(rgba(245,158,11,0.12) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        /* scanning line */
        .scan {
            position: absolute; left: 0; right: 0; height: 1.5px;
            background: linear-gradient(90deg, transparent 0%, rgba(245,158,11,0.4) 30%, rgba(245,158,11,0.6) 50%, rgba(245,158,11,0.4) 70%, transparent 100%);
            z-index: 2; pointer-events: none;
            animation: scanMove 9s linear infinite;
        }
        @keyframes scanMove {
            0%   { top: -2px;  opacity: 0; }
            4%   { opacity: 1; }
            96%  { opacity: 1; }
            100% { top: 100%;  opacity: 0; }
        }

        /* floating stat cards */
        .stat-card {
            position: absolute; z-index: 3; pointer-events: none;
            background: rgba(245,158,11,0.07);
            border: 1px solid rgba(245,158,11,0.22);
            border-radius: 14px; padding: 12px 18px;
            backdrop-filter: blur(14px);
            animation: statDrift var(--d,5s) var(--dl,0s) ease-in-out infinite alternate;
        }
        .sc-lbl {
            display: block; margin-bottom: 4px;
            font-family: 'Syne', sans-serif;
            font-size: 10px; font-weight: 700;
            letter-spacing: 1.8px; text-transform: uppercase;
            color: rgba(245,158,11,0.65);
        }
        .sc-val {
            display: block;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 28px; font-weight: 700;
            color: #F59E0B;
            line-height: 1;
        }
        .sc-unit { font-size: 13px; color: rgba(245,158,11,0.5); }
        .sc1 { top:14%;  left:7%;  --d:4.2s; }
        .sc2 { top:14%;  right:7%; --d:5.1s; --dl:-1.2s; }
        .sc3 { bottom:20%; left:7%; --d:6.0s; --dl:-2.4s; }
        @keyframes statDrift {
            0%   { transform: translateY(0)    scale(1); }
            100% { transform: translateY(-14px) scale(1.02); }
        }

        /* mini bar chart */
        .mini-bars { display:flex; align-items:flex-end; gap:3px; margin-top:7px; }
        .mb {
            width: 6px; border-radius: 3px 3px 0 0;
            background: linear-gradient(to top, rgba(245,158,11,0.4), #F59E0B);
        }

        /* alert dot */
        .alert-dot {
            position: absolute; top:12px; right:12px;
            width:8px; height:8px; border-radius:50%;
            background: #EF4444;
            box-shadow: 0 0 10px rgba(239,68,68,0.7);
            animation: alertPulse 1.8s ease-in-out infinite;
        }
        @keyframes alertPulse {
            0%,100%{ box-shadow:0 0 6px rgba(239,68,68,0.5); transform:scale(1); }
            50%     { box-shadow:0 0 16px rgba(239,68,68,0.9); transform:scale(1.3); }
        }

        /* parent main content */
        #parentPanel .p-content {
            position: absolute; inset: 0; z-index: 5;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 36px 28px; text-align: center;
            pointer-events: none;
        }
        #parentPanel .p-content button { pointer-events: all; }

        .parent-icon {
            width: 78px; height: 78px;
            margin-bottom: 18px; position: relative;
            animation: iconGlow 2.8s ease-in-out infinite;
        }
        .parent-icon::before {
            content: '';
            position: absolute; inset: -14px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245,158,11,0.18), transparent 70%);
        }
        .parent-icon svg { width: 100%; height: 100%; }
        @keyframes iconGlow {
            0%,100%{ filter: drop-shadow(0 0 10px rgba(245,158,11,0.35)); }
            50%     { filter: drop-shadow(0 0 22px rgba(245,158,11,0.7)); }
        }

        .parent-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(34px, 4.2vw, 66px);
            font-weight: 900; line-height: 1.0; letter-spacing: -0.5px;
            color: #E2E8F0; margin-bottom: 8px;
        }
        .parent-title .ta {
            color: #F59E0B; font-style: italic;
        }

        .parent-sub {
            font-family: 'Syne', sans-serif;
            font-size: clamp(11px, 1.1vw, 14px); font-weight: 700;
            color: rgba(245,158,11,0.65);
            letter-spacing: 3.5px; text-transform: uppercase;
            margin-bottom: 22px;
        }

        .p-chip {
            background: rgba(245,158,11,0.09);
            border: 1px solid rgba(245,158,11,0.24);
            color: rgba(245,158,11,0.8);
        }

        .parent-btn {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(14px,1.4vw,18px);
            font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase;
            color: #F59E0B; cursor: pointer;
            border-radius: 100px; padding: 14px 36px;
            background: transparent;
            border: 2px solid rgba(245,158,11,0.45);
            box-shadow: 0 0 22px rgba(245,158,11,0.12),
                        inset 0 0 22px rgba(245,158,11,0.04);
            transition: transform 0.25s ease, background 0.25s ease,
                        border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .parent-btn:hover {
            background: rgba(245,158,11,0.1);
            border-color: #F59E0B;
            transform: translateY(-3px);
            box-shadow: 0 0 40px rgba(245,158,11,0.38),
                        inset 0 0 22px rgba(245,158,11,0.08);
        }

        /* parent hover bloom */
        #parentPanel .hover-bloom {
            position: absolute; inset: 0; z-index: 3; pointer-events: none;
            background: radial-gradient(ellipse 85% 60% at 50% 50%, rgba(245,158,11,0.055), transparent);
            opacity: 0; transition: opacity 0.45s ease;
        }
        #parentPanel:hover .hover-bloom { opacity: 1; }

        /* ══════════════════════════════════════════
           PANEL BOTTOM HINT
        ══════════════════════════════════════════ */
        .p-hint {
            position: absolute; bottom: 26px; left: 50%;
            transform: translateX(-50%);
            z-index: 6; white-space: nowrap;
            font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
            opacity: 0; transition: opacity 0.35s ease;
        }
        .panel:hover .p-hint { opacity: 1; }
        #childPanel  .p-hint { font-family:'Nunito',sans-serif; color:rgba(200,53,124,0.65); }
        #parentPanel .p-hint { font-family:'Syne',sans-serif;   color:rgba(245,158,11,0.6); }

        /* ══════════════════════════════════════════
           PORTAL / WUFFF OVERLAY
        ══════════════════════════════════════════ */
        #portal {
            position: fixed; inset: 0; z-index: 300;
            pointer-events: none;
            clip-path: circle(0% at 50% 50%);
        }

        /* ══════════════════════════════════════════
           RESPONSIVE
        ══════════════════════════════════════════ */
        @media (max-width: 640px) {
            #splitWrap   { flex-direction: column; }
            #divider     { width: 100%; height: 3px; }
            .panel       { flex: 1 1 50% !important; }
            .stat-card   { display: none; }
            .child-mascot { font-size: 48px; }
        }
    </style>
</head>
<body>

<!-- ── GREETING BAR ───────────────────────────── -->
<div class="g-bar">
    <span class="g-logo">YOPY</span>
    <span class="g-welcome">Welcome back, <strong><?= $username ?></strong></span>
    <a href="views/auth/logout.php" class="g-logout">↩ Logout</a>
</div>

<!-- ── SPLIT WRAPPER ─────────────────────────── -->
<div id="splitWrap">

    <!-- ▌CHILD PANEL ───────────────────────── -->
    <div class="panel" id="childPanel" onclick="selectMode('child')">
        <!-- bg bubbles -->
        <div class="c-bub cb1"></div>
        <div class="c-bub cb2"></div>
        <div class="c-bub cb3"></div>
        <div class="c-bub cb4"></div>
        <div class="c-bub cb5"></div>
        <!-- floating stars -->
        <span class="c-star cs1">⭐</span>
        <span class="c-star cs2">✨</span>
        <span class="c-star cs3">💫</span>
        <span class="c-star cs4">🌟</span>
        <span class="c-star cs5">⭐</span>
        <!-- hover bloom -->
        <div class="hover-bloom"></div>
        <!-- content -->
        <div class="p-content">
            <div class="child-mascot">🎮</div>
            <h1 class="child-title">YOPY <span class="ta">Kids</span></h1>
            <p class="child-sub">Play · Learn · Explore</p>
            <div class="chips">
                <span class="chip c-chip">🏆 Fun Games</span>
                <span class="chip c-chip">⭐ Earn Stars</span>
                <span class="chip c-chip">🎨 Create</span>
            </div>
            <button class="child-btn">Let's Go! &rarr;</button>
        </div>
        <div class="p-hint">Click to enter ✨</div>
    </div>

    <!-- ▌DIVIDER ────────────────────────────── -->
    <div id="divider"></div>

    <!-- ▌PARENT PANEL ──────────────────────── -->
    <div class="panel" id="parentPanel" onclick="selectMode('parent')">
        <!-- scan line -->
        <div class="scan"></div>
        <!-- floating stat cards -->
        <div class="stat-card sc1">
            <span class="sc-lbl">Avg Score</span>
            <span class="sc-val">87<span class="sc-unit">%</span></span>
        </div>
        <div class="stat-card sc2">
            <span class="sc-lbl">Sessions</span>
            <span class="sc-val">24</span>
            <div class="mini-bars">
                <div class="mb" style="height:10px"></div>
                <div class="mb" style="height:18px"></div>
                <div class="mb" style="height:13px"></div>
                <div class="mb" style="height:26px"></div>
                <div class="mb" style="height:20px"></div>
                <div class="mb" style="height:30px"></div>
                <div class="mb" style="height:16px"></div>
            </div>
        </div>
        <div class="stat-card sc3">
            <div class="alert-dot"></div>
            <span class="sc-lbl">Time Today</span>
            <span class="sc-val">42<span class="sc-unit"> min</span></span>
        </div>
        <!-- hover bloom -->
        <div class="hover-bloom"></div>
        <!-- content -->
        <div class="p-content">
            <div class="parent-icon">
                <svg viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M30 5L7 16V31C7 43.5 17.5 54.8 30 57C42.5 54.8 53 43.5 53 31V16L30 5Z"
                          fill="rgba(245,158,11,0.07)" stroke="#F59E0B" stroke-width="2"
                          stroke-linejoin="round"/>
                    <!-- checkmark -->
                    <path d="M20 30L27 38L41 22"
                          stroke="#F59E0B" stroke-width="2.5"
                          stroke-linecap="round" stroke-linejoin="round"/>
                    <!-- eye -->
                    <ellipse cx="30" cy="46" rx="7" ry="4"
                             stroke="rgba(245,158,11,0.4)" stroke-width="1.2" fill="none"/>
                    <circle  cx="30" cy="46" r="1.8" fill="rgba(245,158,11,0.5)"/>
                </svg>
            </div>
            <h1 class="parent-title">Parent <span class="ta">Hub</span></h1>
            <p class="parent-sub">Monitor · Protect · Guide</p>
            <div class="chips">
                <span class="chip p-chip">📊 Analytics</span>
                <span class="chip p-chip">🔒 Safety</span>
                <span class="chip p-chip">📈 Progress</span>
            </div>
            <button class="parent-btn">Access Dashboard &rarr;</button>
        </div>
        <div class="p-hint">Enter dashboard</div>
    </div>

</div>

<!-- ── PORTAL OVERLAY (wufff) ──────────────── -->
<div id="portal"></div>


<script>
    const childPanel  = document.getElementById('childPanel');
    const parentPanel = document.getElementById('parentPanel');
    const divider     = document.getElementById('divider');
    const portal      = document.getElementById('portal');

    let selecting = false;

    /* ── HOVER FLEX ───────────────────────────── */
    function setFlex(c, p) {
        childPanel.style.flexGrow  = c;
        parentPanel.style.flexGrow = p;
    }

    childPanel.addEventListener('mouseenter', () => { if (!selecting) setFlex('1.55', '0.65'); });
    childPanel.addEventListener('mouseleave', () => { if (!selecting) setFlex('1', '1'); });
    parentPanel.addEventListener('mouseenter', () => { if (!selecting) setFlex('0.65', '1.55'); });
    parentPanel.addEventListener('mouseleave', () => { if (!selecting) setFlex('1', '1'); });

    /* ── SELECT MODE (wufff transition) ──────── */
    function selectMode(mode) {
        if (selecting) return;
        selecting = true;

        const isChild = mode === 'child';
        const chosen  = isChild ? childPanel  : parentPanel;
        const other   = isChild ? parentPanel : childPanel;

        /* 1 ── collapse other panel */
        other.style.transition  = 'flex-grow 0.65s ease, opacity 0.4s ease';
        other.style.flexGrow    = '0';
        other.style.opacity     = '0';
        chosen.style.flexGrow   = '1';
        divider.style.opacity   = '0';

        /* 2 ── prepare portal gradient */
        portal.style.background = isChild
            ? 'radial-gradient(circle at center, #FFF9E8 0%, #FFE4F5 40%, #E8F7FF 100%)'
            : 'radial-gradient(circle at center, #050E26 0%, #0A1832 40%, #0D1E3A 100%)';

        /* 3 ── wufff! — circular expand from chosen panel's horizontal center */
        const ox = isChild ? '28%' : '72%';
        portal.style.transition = 'none';
        portal.style.clipPath   = `circle(0% at ${ox} 50%)`;

        /* force reflow so transition fires */
        void portal.offsetWidth;

        setTimeout(() => {
            portal.style.transition = 'clip-path 0.78s cubic-bezier(0.4, 0, 0.18, 1)';
            portal.style.clipPath   = `circle(150% at ${ox} 50%)`;
        }, 420);

        /* 4 ── redirect */
        const dest = isChild
            ? '../child/character-selection/choose-character.php'
            : '../parent/dashboard/index.php';

        setTimeout(() => { window.location.href = dest; }, 1260);
    }
</script>

</body>
</html>