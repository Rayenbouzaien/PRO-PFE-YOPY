<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Sentiment Hub — Track your children's emotional wellbeing with real-time analytics and AI-powered insights."/>
  <title>Sentiment Hub | Children's Emotional Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet"/>
  <!-- Chart.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
  <!-- Three.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <!-- App CSS -->
  <link rel="stylesheet" href="style.css"/>
  <link rel="stylesheet" href="guide.css"/>

  <!-- ═══ UX IMPROVEMENTS ═══ -->
  <style>
    /* ── Page Transitions ─────────────────────────────── */
    .page {
      transition: opacity 0.22s cubic-bezier(.4,0,.2,1),
                  transform 0.25s cubic-bezier(.4,0,.2,1);
    }
    .page.page-out {
      opacity: 0 !important;
      transform: translateX(-18px) !important;
      pointer-events: none;
    }
    .page.page-in {
      opacity: 0;
      transform: translateX(18px);
    }

    /* ── Sidebar Collapse (desktop) ───────────────────── */
    .sidebar-collapse-btn {
      background: none;
      border: none;
      color: var(--muted, #888);
      cursor: pointer;
      padding: 4px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      transition: color .2s, background .2s;
      margin-left: auto;
    }
    .sidebar-collapse-btn:hover { color: var(--fg, #fff); background: rgba(255,255,255,.08); }
    @media (max-width: 767px) { .sidebar-collapse-btn { display: none !important; } }

    .sidebar.collapsed { width: 64px !important; overflow: hidden; }
    .sidebar.collapsed .sidebar-brand,
    .sidebar.collapsed .nav-label,
    .sidebar.collapsed .nav-section,
    .sidebar.collapsed .nav-badge { display: none !important; }
    .sidebar.collapsed .sidebar-bottom .nav-item { justify-content: center; }
    .sidebar.collapsed .nav-item { justify-content: center; padding-inline: 0; }
    .sidebar.collapsed .sidebar-top { justify-content: center; }
    .sidebar.collapsed .sidebar-logo { margin: 0 auto; }

    /* ── Child Quick-Switcher ─────────────────────────── */
    .child-switcher {
      position: relative;
      display: flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.1);
      border-radius: 22px;
      padding: 4px 10px 4px 6px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 600;
      color: var(--fg, #fff);
      transition: background .2s;
      user-select: none;
      white-space: nowrap;
    }
    .child-switcher:hover { background: rgba(255,255,255,.1); }
    .child-switcher .cs-avatar { font-size: 18px; line-height: 1; }
    .child-switcher .cs-arrow { font-size: 16px; color: var(--muted, #888); transition: transform .2s; }
    .child-switcher.open .cs-arrow { transform: rotate(180deg); }

    .child-dropdown {
      position: absolute;
      top: calc(100% + 8px);
      left: 0;
      min-width: 180px;
      background: var(--card, #1a1a2e);
      border: 1px solid rgba(255,255,255,.12);
      border-radius: 14px;
      padding: 6px;
      box-shadow: 0 12px 40px rgba(0,0,0,.4);
      z-index: 9999;
      display: none;
      flex-direction: column;
      gap: 2px;
    }
    .child-dropdown.open { display: flex; }
    .child-dropdown-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 10px;
      border-radius: 9px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
      transition: background .15s;
    }
    .child-dropdown-item:hover { background: rgba(255,255,255,.07); }
    .child-dropdown-item.active { background: rgba(105,218,255,.12); color: var(--cyan, #69daff); }
    .child-dropdown-item .cdi-emoji { font-size: 20px; }
    .child-dropdown-divider { height: 1px; background: rgba(255,255,255,.08); margin: 4px 0; }
    .child-dropdown-add { color: var(--muted, #888); font-size: 12px; }
    .child-dropdown-add:hover { color: var(--fg, #fff); background: rgba(255,255,255,.05); }

    /* ── Notification Drawer ──────────────────────────── */
    .notif-drawer-backdrop {
      position: fixed; inset: 0;
      background: rgba(0,0,0,.45);
      z-index: 1199;
      opacity: 0; pointer-events: none;
      transition: opacity .25s;
    }
    .notif-drawer-backdrop.open { opacity: 1; pointer-events: auto; }

    .notif-drawer {
      position: fixed;
      top: 0; right: 0;
      height: 100dvh;
      width: min(380px, 100vw);
      background: var(--card, #1a1a2e);
      border-left: 1px solid rgba(255,255,255,.1);
      z-index: 1200;
      display: flex; flex-direction: column;
      transform: translateX(100%);
      transition: transform .3s cubic-bezier(.4,0,.2,1);
      box-shadow: -12px 0 48px rgba(0,0,0,.35);
    }
    .notif-drawer.open { transform: translateX(0); }

    .notif-drawer-hdr {
      display: flex; align-items: center; justify-content: space-between;
      padding: 18px 20px 14px;
      border-bottom: 1px solid rgba(255,255,255,.08);
      flex-shrink: 0;
    }
    .notif-drawer-title {
      font-family: var(--fh, sans-serif);
      font-size: 16px; font-weight: 700;
    }
    .notif-drawer-body {
      flex: 1; overflow-y: auto;
      padding: 12px 16px;
      display: flex; flex-direction: column; gap: 8px;
    }
    .nd-item {
      display: flex; gap: 12px; align-items: flex-start;
      padding: 12px 14px;
      border-radius: 12px;
      background: rgba(255,255,255,.04);
      border: 1px solid rgba(255,255,255,.06);
      transition: background .15s;
      cursor: pointer;
    }
    .nd-item:hover { background: rgba(255,255,255,.07); }
    .nd-item.unread { border-color: rgba(105,218,255,.25); }
    .nd-icon { font-size: 22px; flex-shrink: 0; margin-top: 2px; }
    .nd-content { flex: 1; min-width: 0; }
    .nd-title { font-size: 13px; font-weight: 600; margin-bottom: 2px; }
    .nd-desc  { font-size: 12px; color: var(--muted, #888); line-height: 1.5; }
    .nd-time  { font-size: 11px; color: var(--muted, #888); margin-top: 4px; }
    .nd-dot   { width: 7px; height: 7px; border-radius: 50%; background: var(--cyan, #69daff); flex-shrink: 0; margin-top: 6px; }
    .notif-drawer-footer {
      padding: 12px 20px;
      border-top: 1px solid rgba(255,255,255,.08);
      flex-shrink: 0;
    }

    /* ── Mobile Bottom Navigation ─────────────────────── */
    .mobile-bottom-nav {
      display: none;
      position: fixed; bottom: 0; left: 0; right: 0;
      height: 62px;
      background: var(--card, #1a1a2e);
      border-top: 1px solid rgba(255,255,255,.1);
      z-index: 1000;
      align-items: stretch;
      justify-content: space-around;
      padding-bottom: env(safe-area-inset-bottom);
    }
    @media (max-width: 767px) {
      .mobile-bottom-nav { display: flex; }
      .main-content { padding-bottom: 70px !important; } /* prevent content hidden behind bar */
    }
    .mbn-btn {
      flex: 1;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      gap: 3px;
      background: none; border: none;
      color: var(--muted, #888);
      font-size: 10px; font-weight: 600;
      cursor: pointer;
      transition: color .15s;
      -webkit-tap-highlight-color: transparent;
      padding: 0;
    }
    .mbn-btn .material-symbols-outlined { font-size: 22px; transition: transform .2s; }
    .mbn-btn.active { color: var(--cyan, #69daff); }
    .mbn-btn.active .material-symbols-outlined { transform: translateY(-2px); }
    .mbn-btn:active .material-symbols-outlined { transform: scale(.88); }

    /* ── Floating Action Button ───────────────────────── */
    .fab {
      position: fixed;
      bottom: 82px; right: 22px;
      width: 52px; height: 52px;
      border-radius: 50%;
      background: linear-gradient(135deg, #69daff, #a68cff);
      border: none; cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 6px 24px rgba(105,218,255,.35);
      color: #0d0b1e;
      z-index: 900;
      transition: transform .2s, box-shadow .2s, opacity .2s;
      opacity: 0; pointer-events: none;
    }
    .fab.visible { opacity: 1; pointer-events: auto; }
    .fab:hover { transform: scale(1.1); box-shadow: 0 8px 30px rgba(105,218,255,.5); }
    .fab:active { transform: scale(.93); }
    .fab .material-symbols-outlined { font-size: 24px; font-variation-settings: 'FILL' 1; }
    @media (max-width: 767px) { .fab { bottom: 74px; } }

    /* ── Quick Log Modal ──────────────────────────────── */
    .quick-log-grid {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;
      margin-top: 8px;
    }
    .ql-mood-btn {
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      gap: 6px; padding: 14px 8px;
      background: rgba(255,255,255,.05);
      border: 2px solid rgba(255,255,255,.08);
      border-radius: 14px; cursor: pointer;
      font-size: 12px; font-weight: 600; color: var(--muted, #888);
      transition: all .18s;
    }
    .ql-mood-btn .emoji { font-size: 26px; }
    .ql-mood-btn:hover { background: rgba(255,255,255,.1); color: var(--fg, #fff); transform: translateY(-2px); }
    .ql-mood-btn.selected { border-color: var(--cyan, #69daff); background: rgba(105,218,255,.12); color: var(--cyan, #69daff); }

    /* ── Enhanced Toast ───────────────────────────────── */
    .ux-toast-wrap {
      position: fixed; top: 70px; right: 16px;
      z-index: 9999;
      display: flex; flex-direction: column; gap: 8px;
      pointer-events: none;
    }
    .ux-toast {
      display: flex; align-items: flex-start; gap: 10px;
      background: var(--card, #1a1a2e);
      border: 1px solid rgba(255,255,255,.12);
      border-radius: 14px;
      padding: 12px 16px;
      min-width: 240px; max-width: 320px;
      box-shadow: 0 8px 28px rgba(0,0,0,.4);
      pointer-events: auto;
      animation: toastIn .3s cubic-bezier(.4,0,.2,1) forwards;
      position: relative; overflow: hidden;
    }
    .ux-toast.removing { animation: toastOut .25s forwards; }
    @keyframes toastIn  { from { opacity:0; transform:translateX(30px); } to { opacity:1; transform:translateX(0); } }
    @keyframes toastOut { from { opacity:1; transform:translateX(0);   } to { opacity:0; transform:translateX(30px); } }
    .ux-toast-icon { font-size: 20px; flex-shrink: 0; margin-top: 1px; }
    .ux-toast-body { flex: 1; min-width: 0; }
    .ux-toast-msg  { font-size: 13px; font-weight: 600; }
    .ux-toast-bar  {
      position: absolute; bottom: 0; left: 0;
      height: 3px; border-radius: 0 0 14px 14px;
      animation: toastBar 3s linear forwards;
    }
    @keyframes toastBar { from { width:100%; } to { width:0%; } }
    .ux-toast.success .ux-toast-bar { background: var(--mint, #4ecdc4); }
    .ux-toast.error   .ux-toast-bar { background: var(--coral, #ff6b6b); }
    .ux-toast.info    .ux-toast-bar { background: var(--cyan, #69daff); }
    .ux-toast.warning .ux-toast-bar { background: var(--gold, #ffd166); }

    /* ── News Hero hide on search ─────────────────────────── */
    #newsHero {
      transition: opacity .25s ease, max-height .35s cubic-bezier(.4,0,.2,1),
                  margin .3s ease, padding .3s ease;
      overflow: hidden;
      max-height: 600px;
      opacity: 1;
    }
    #newsHero.hidden {
      max-height: 0 !important;
      opacity: 0;
      margin-bottom: 0 !important;
      pointer-events: none;
    }

    /* ── Command Palette ──────────────────────────────────── */
    .cmd-backdrop {
      position: fixed; inset: 0;
      background: rgba(0,0,0,.6);
      backdrop-filter: blur(6px);
      z-index: 9998;
      opacity: 0; pointer-events: none;
      transition: opacity .2s;
    }
    .cmd-backdrop.open { opacity: 1; pointer-events: auto; }

    .cmd-palette {
      position: fixed;
      top: 18vh; left: 50%;
      transform: translateX(-50%) translateY(-10px);
      width: min(580px, calc(100vw - 32px));
      background: var(--card, #1a1a2e);
      border: 1px solid rgba(255,255,255,.14);
      border-radius: 18px;
      box-shadow: 0 24px 80px rgba(0,0,0,.55);
      z-index: 9999;
      overflow: hidden;
      opacity: 0; pointer-events: none;
      transition: opacity .2s, transform .22s cubic-bezier(.4,0,.2,1);
    }
    .cmd-palette.open {
      opacity: 1; pointer-events: auto;
      transform: translateX(-50%) translateY(0);
    }
    .cmd-input-row {
      display: flex; align-items: center; gap: 10px;
      padding: 14px 18px;
      border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .cmd-input-row .material-symbols-outlined { color: var(--muted, #888); font-size: 20px; flex-shrink: 0; }
    .cmd-input {
      flex: 1; background: none; border: none; outline: none;
      font-size: 15px; font-weight: 500; color: var(--fg, #fff);
      font-family: var(--fb, inherit);
    }
    .cmd-input::placeholder { color: var(--muted, #888); }
    .cmd-hint { font-size: 11px; color: var(--muted, #888); flex-shrink: 0; }

    .cmd-results { max-height: 380px; overflow-y: auto; padding: 8px; }
    .cmd-section-label {
      font-size: 10px; font-weight: 700; text-transform: uppercase;
      letter-spacing: .08em; color: var(--muted, #888);
      padding: 6px 10px 4px;
    }
    .cmd-item {
      display: flex; align-items: center; gap: 12px;
      padding: 10px 12px;
      border-radius: 10px; cursor: pointer;
      font-size: 13px; font-weight: 500;
      transition: background .12s;
    }
    .cmd-item:hover, .cmd-item.focused { background: rgba(105,218,255,.1); color: var(--cyan, #69daff); }
    .cmd-item .cmd-icon { font-size: 18px; width: 28px; text-align: center; flex-shrink: 0; }
    .cmd-item .cmd-label { flex: 1; }
    .cmd-item .cmd-kbd {
      font-size: 10px; color: var(--muted, #888);
      background: rgba(255,255,255,.07);
      border-radius: 5px; padding: 2px 6px;
    }
    .cmd-empty {
      text-align: center; padding: 32px 16px;
      color: var(--muted, #888); font-size: 13px;
    }
    .cmd-footer {
      border-top: 1px solid rgba(255,255,255,.07);
      padding: 8px 14px;
      display: flex; gap: 16px;
      font-size: 11px; color: var(--muted, #888);
    }
    .cmd-footer kbd {
      background: rgba(255,255,255,.08);
      border-radius: 4px; padding: 1px 5px;
      font-family: monospace;
    }

    /* ── Skeleton Loaders ─────────────────────────────────── */
    @keyframes shimmer {
      0%   { background-position: -400px 0; }
      100% { background-position:  400px 0; }
    }
    .skeleton {
      background: linear-gradient(90deg,
        rgba(255,255,255,.06) 25%,
        rgba(255,255,255,.12) 50%,
        rgba(255,255,255,.06) 75%);
      background-size: 800px 100%;
      animation: shimmer 1.4s infinite linear;
      border-radius: 8px;
    }
    .skel-stat {
      height: 110px; border-radius: 16px; margin-bottom: 0;
    }
    .skel-card { height: 200px; border-radius: 16px; }
    .skel-news { height: 130px; border-radius: 14px; }
    .skel-line { height: 12px; border-radius: 6px; margin-bottom: 8px; }

    /* ── Scroll-to-Top Button ─────────────────────────────── */
    .scroll-top-btn {
      position: fixed;
      bottom: 82px; right: 84px;
      width: 40px; height: 40px;
      border-radius: 50%;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.15);
      cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      color: var(--fg, #fff);
      z-index: 890;
      opacity: 0; pointer-events: none;
      transition: opacity .25s, transform .2s, background .2s;
      transform: translateY(8px);
      backdrop-filter: blur(6px);
    }
    .scroll-top-btn.visible { opacity: 1; pointer-events: auto; transform: translateY(0); }
    .scroll-top-btn:hover { background: rgba(255,255,255,.18); }
    @media (max-width: 767px) { .scroll-top-btn { bottom: 74px; right: 16px; } }

    /* ── Page Transitions (polished) ─────────────────────── */
    @keyframes pageSlideIn {
      from { opacity:0; transform: translateY(12px) scale(.99); }
      to   { opacity:1; transform: translateY(0)   scale(1);    }
    }
    .page.active { animation: pageSlideIn .28s cubic-bezier(.4,0,.2,1) forwards; }

    /* ── Swipe indicator flash ────────────────────────────── */
    .swipe-hint {
      position: fixed; left: 0; top: 50%; transform: translateY(-50%);
      width: 4px; height: 60px;
      background: linear-gradient(180deg, transparent, var(--cyan, #69daff), transparent);
      border-radius: 0 4px 4px 0;
      z-index: 9000;
      opacity: 0; pointer-events: none;
      transition: opacity .3s;
    }
    .swipe-hint.show { opacity: 1; }

    /* ── Progress bar on page navigation ─────────────────── */
    .nav-progress {
      position: fixed; top: 0; left: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--cyan, #69daff), var(--violet, #a68cff));
      z-index: 9997;
      width: 0%;
      transition: width .3s ease, opacity .3s;
      opacity: 0;
    }
    .nav-progress.active { opacity: 1; }
    /*
 * ═══════════════════════════════════════════════════════════════════
 *  SENTIMENT HUB — ENHANCED THEME SYSTEM  v2.0
 *
 *  Dark  → "Obsidian Ink"
 *         Polished deep surfaces, warm purple undertones,
 *         luminous accent glows, frosted-glass overlays.
 *
 *  Light → "Parchment Studio"
 *         Warm cream paper, rich saturated accents,
 *         layered warm shadows, editorial refinement.
 * ═══════════════════════════════════════════════════════════════════
 */

/* ── Imports ────────────────────────────────────────────────────── */
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap');

/* ════════════════════════════════════════════════════════════════
   DARK PALETTE  — "Obsidian Ink"
════════════════════════════════════════════════════════════════ */
:root,
[data-theme="dark"] {
  /* Surfaces */
  --bg:           #09080F;
  --bg2:          #0F0D1A;
  --card:         #141220;
  --card-2:       #1A1729;
  --card-hi:      #201D31;
  --sidebar-bg:   #0C0A18;
  --topbar-bg:    rgba(9,8,15,0.82);

  /* Borders */
  --border:       rgba(255,255,255,0.065);
  --border-hi:    rgba(255,255,255,0.13);
  --border-focus: rgba(99,226,255,0.5);

  /* Text */
  --fg:           #EDE8FA;
  --fg2:          #C0B8DA;
  --muted:        #6A6280;
  --label-clr:    rgba(255,255,255,0.38);

  /* Brand Accents */
  --cyan:         #63E2FF;
  --cyan-dim:     rgba(99,226,255,0.11);
  --cyan-glow:    0 0 22px rgba(99,226,255,0.22);
  --violet:       #C4AAFF;
  --violet-dim:   rgba(196,170,255,0.11);
  --violet-glow:  0 0 22px rgba(196,170,255,0.22);
  --gold:         #FFD166;
  --gold-dim:     rgba(255,209,102,0.11);
  --gold-glow:    0 0 22px rgba(255,209,102,0.2);
  --coral:        #FF7B7B;
  --coral-dim:    rgba(255,123,123,0.11);
  --coral-glow:   0 0 22px rgba(255,123,123,0.2);
  --mint:         #4EDDB8;
  --mint-dim:     rgba(78,221,184,0.11);
  --mint-glow:    0 0 22px rgba(78,221,184,0.2);

  /* Shadows */
  --sh-xs: 0 1px 4px rgba(0,0,0,.4);
  --sh-sm: 0 2px 10px rgba(0,0,0,.45);
  --sh-md: 0 6px 28px rgba(0,0,0,.55);
  --sh-lg: 0 16px 56px rgba(0,0,0,.65);

  /* Gradient */
  --grad-primary: linear-gradient(135deg, var(--cyan), var(--violet));
  --grad-text:    linear-gradient(135deg, #63E2FF 0%, #C4AAFF 100%);
  --grad-gold:    linear-gradient(135deg, #FFD166, #FF9F46);
}

/* ════════════════════════════════════════════════════════════════
   LIGHT PALETTE  — "Parchment Studio"
════════════════════════════════════════════════════════════════ */
[data-theme="light"] {
  /* Surfaces */
  --bg:           #F4F0E8;
  --bg2:          #EAE5DA;
  --card:         #FFFFFF;
  --card-2:       #FAF8F3;
  --card-hi:      #F3EFE7;
  --sidebar-bg:   #FFFFFF;
  --topbar-bg:    rgba(244,240,232,0.88);

  /* Borders */
  --border:       rgba(30,20,55,0.09);
  --border-hi:    rgba(30,20,55,0.17);
  --border-focus: rgba(107,69,212,0.45);

  /* Text */
  --fg:           #18142B;
  --fg2:          #3A3356;
  --muted:        #8880A0;
  --label-clr:    rgba(24,20,43,0.45);

  /* Brand Accents — deeper for light bg contrast */
  --cyan:         #0092AE;
  --cyan-dim:     rgba(0,146,174,0.1);
  --cyan-glow:    0 0 20px rgba(0,146,174,0.18);
  --violet:       #6B45D4;
  --violet-dim:   rgba(107,69,212,0.1);
  --violet-glow:  0 0 20px rgba(107,69,212,0.18);
  --gold:         #C88500;
  --gold-dim:     rgba(200,133,0,0.1);
  --gold-glow:    0 0 20px rgba(200,133,0,0.16);
  --coral:        #D44848;
  --coral-dim:    rgba(212,72,72,0.1);
  --coral-glow:   0 0 20px rgba(212,72,72,0.16);
  --mint:         #008F76;
  --mint-dim:     rgba(0,143,118,0.1);
  --mint-glow:    0 0 20px rgba(0,143,118,0.16);

  /* Shadows */
  --sh-xs: 0 1px 4px rgba(30,20,55,.06);
  --sh-sm: 0 2px 10px rgba(30,20,55,.08);
  --sh-md: 0 6px 28px rgba(30,20,55,.1);
  --sh-lg: 0 16px 56px rgba(30,20,55,.14);

  --grad-primary: linear-gradient(135deg, var(--cyan), var(--violet));
  --grad-text:    linear-gradient(135deg, #0092AE 0%, #6B45D4 100%);
  --grad-gold:    linear-gradient(135deg, #C88500, #E05E00);
}

/* ════════════════════════════════════════════════════════════════
   BASE RESET / FOUNDATION
════════════════════════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; }

html {
  scroll-behavior: smooth;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

body {
  background: var(--bg);
  color: var(--fg);
  font-family: 'DM Sans', system-ui, sans-serif;
  font-size: 14px;
  line-height: 1.6;
  transition: background .35s ease, color .35s ease;
}

/* Grain texture overlay */
body::after {
  content: '';
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 9998;
  opacity: 0.028;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='250' height='250'%3E%3Cfilter id='g'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.72' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='250' height='250' filter='url(%23g)'/%3E%3C/svg%3E");
  background-size: 180px 180px;
}

[data-theme="light"] body::after { opacity: 0.018; }

/* Custom scrollbar */
::-webkit-scrollbar { width: 5px; height: 5px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb {
  background: var(--border-hi);
  border-radius: 99px;
}
::-webkit-scrollbar-thumb:hover { background: var(--muted); }

/* Selection */
::selection { background: var(--cyan-dim); color: var(--fg); }

/* ════════════════════════════════════════════════════════════════
   LAYOUT
════════════════════════════════════════════════════════════════ */
.app-layout {
  min-height: 100dvh;
  background: var(--bg);
}

/* ════════════════════════════════════════════════════════════════
   SIDEBAR
════════════════════════════════════════════════════════════════ */
.sidebar {
  background: var(--sidebar-bg);
  border-right: 1px solid var(--border);
  transition: background .35s, border-color .35s, width .25s cubic-bezier(.4,0,.2,1);
}

/* Dark mode: subtle gradient wash on sidebar */
[data-theme="dark"] .sidebar {
  background: linear-gradient(180deg, var(--sidebar-bg) 0%, #0D0B1B 100%);
  box-shadow: 1px 0 0 var(--border), 4px 0 24px rgba(0,0,0,.25);
}

[data-theme="light"] .sidebar {
  box-shadow: 2px 0 16px rgba(30,20,55,.07);
}

.sidebar-top {
  padding: 20px 16px 16px;
  border-bottom: 1px solid var(--border);
}

.sidebar-logo {
  width: 38px; height: 38px;
  background: linear-gradient(135deg, var(--cyan-dim), var(--violet-dim));
  border: 1px solid var(--border-hi);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px;
  cursor: pointer;
  transition: transform .2s, box-shadow .2s;
  flex-shrink: 0;
}
.sidebar-logo:hover {
  transform: scale(1.08);
  box-shadow: var(--cyan-glow);
}

.sidebar-brand {
  font-family: 'Syne', sans-serif;
  font-size: 15px;
  font-weight: 800;
  letter-spacing: -.01em;
  color: var(--fg);
  background: var(--grad-text);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.nav-section {
  font-size: 9.5px;
  font-weight: 700;
  letter-spacing: .1em;
  text-transform: uppercase;
  color: var(--muted);
  padding: 18px 16px 6px;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 9px 14px;
  margin: 1px 8px;
  border-radius: 10px;
  background: none;
  border: none;
  color: var(--fg2);
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  width: calc(100% - 16px);
  text-align: left;
  transition: background .15s, color .15s, transform .15s;
  position: relative;
}
.nav-item:hover {
  background: var(--cyan-dim);
  color: var(--fg);
}
.nav-item.active {
  background: var(--cyan-dim);
  color: var(--cyan);
  font-weight: 600;
}

/* Glowing left bar on active */
.nav-item.active::before {
  content: '';
  position: absolute;
  left: -8px; top: 50%;
  transform: translateY(-50%);
  width: 3px; height: 60%;
  border-radius: 0 3px 3px 0;
  background: var(--cyan);
  box-shadow: 0 0 8px var(--cyan);
}

.nav-item .mat {
  font-size: 20px;
  transition: transform .2s;
}
.nav-item:hover .mat,
.nav-item.active .mat { transform: scale(1.1); }

.nav-badge {
  margin-left: auto;
  background: var(--coral);
  color: #fff;
  font-size: 10px;
  font-weight: 700;
  border-radius: 99px;
  padding: 1px 6px;
  min-width: 18px;
  text-align: center;
  box-shadow: 0 0 10px rgba(255,123,123,.3);
}

/* ════════════════════════════════════════════════════════════════
   TOPBAR
════════════════════════════════════════════════════════════════ */
.topbar {
  background: var(--topbar-bg);
  backdrop-filter: blur(16px) saturate(1.4);
  -webkit-backdrop-filter: blur(16px) saturate(1.4);
  border-bottom: 1px solid var(--border);
  box-shadow: var(--sh-xs);
  position: sticky;
  top: 0;
  z-index: 200;
  transition: background .35s, border-color .35s;
}

.topbar-title {
  font-family: 'Syne', sans-serif;
  font-size: 17px;
  font-weight: 800;
  color: var(--fg);
  letter-spacing: -.02em;
}

.icon-btn {
  width: 38px; height: 38px;
  border-radius: 10px;
  border: 1px solid var(--border);
  background: var(--card);
  color: var(--fg2);
  display: flex; align-items: center; justify-content: center;
  cursor: pointer;
  transition: background .15s, border-color .15s, color .15s, transform .15s, box-shadow .15s;
}
.icon-btn:hover {
  background: var(--card-2);
  border-color: var(--border-hi);
  color: var(--fg);
  transform: translateY(-1px);
  box-shadow: var(--sh-sm);
}
.icon-btn:active { transform: scale(.93); }

.avatar-topbar {
  width: 36px; height: 36px;
  border-radius: 50%;
  overflow: hidden;
  border: 2px solid var(--border-hi);
  cursor: pointer;
  transition: border-color .2s, box-shadow .2s, transform .15s;
}
.avatar-topbar:hover {
  border-color: var(--cyan);
  box-shadow: var(--cyan-glow);
  transform: scale(1.06);
}
.avatar-topbar img { width: 100%; height: 100%; object-fit: cover; }

.notif-dot {
  position: absolute;
  top: 7px; right: 7px;
  width: 8px; height: 8px;
  border-radius: 50%;
  background: var(--coral);
  border: 2px solid var(--bg);
  box-shadow: 0 0 6px var(--coral);
  animation: pulseDot 2s infinite;
}
@keyframes pulseDot {
  0%,100% { box-shadow: 0 0 6px var(--coral); }
  50%      { box-shadow: 0 0 12px var(--coral), 0 0 4px var(--coral); }
}

/* ════════════════════════════════════════════════════════════════
   CARDS
════════════════════════════════════════════════════════════════ */
.card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 18px;
  box-shadow: var(--sh-sm);
  transition: background .35s, border-color .35s, box-shadow .25s, transform .22s;
}
.card:hover {
  border-color: var(--border-hi);
  box-shadow: var(--sh-md);
  transform: translateY(-2px);
}

/* Top highlight line on dark cards */
[data-theme="dark"] .card {
  background: linear-gradient(180deg, var(--card-hi) 0%, var(--card) 40px);
}

/* ════════════════════════════════════════════════════════════════
   STAT CARDS
════════════════════════════════════════════════════════════════ */
.stat-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 20px;
  transition: transform .22s, box-shadow .22s, border-color .22s;
  position: relative;
  overflow: hidden;
}
.stat-card::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: inherit;
  opacity: 0;
  transition: opacity .25s;
  background: linear-gradient(135deg, rgba(255,255,255,.03) 0%, transparent 60%);
}
.stat-card:hover { transform: translateY(-3px); box-shadow: var(--sh-md); border-color: var(--border-hi); }
.stat-card:hover::after { opacity: 1; }

[data-theme="dark"] .stat-card {
  background: linear-gradient(160deg, var(--card-hi) 0%, var(--card) 50%);
}

.stat-icon {
  width: 42px; height: 42px;
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  margin-bottom: 14px;
  transition: transform .2s, box-shadow .2s;
}
.stat-card:hover .stat-icon { transform: scale(1.12); }

.stat-value {
  font-family: 'Syne', sans-serif;
  font-size: 28px;
  font-weight: 800;
  line-height: 1;
  letter-spacing: -.02em;
  margin-bottom: 4px;
}

.stat-label {
  font-size: 12px;
  font-weight: 500;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .06em;
  margin-bottom: 6px;
}

.stat-trend {
  font-size: 11.5px;
  font-weight: 600;
  color: var(--muted);
}
.stat-trend.up { color: var(--mint); }

/* ════════════════════════════════════════════════════════════════
   TREND CARDS (Deep Insights)
════════════════════════════════════════════════════════════════ */
.trend-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 20px 16px;
  text-align: center;
  transition: transform .22s, box-shadow .22s, border-color .22s;
}
.trend-card:hover { transform: translateY(-3px); box-shadow: var(--sh-md); border-color: var(--border-hi); }

.trend-icon { font-size: 28px; margin-bottom: 8px; }

.trend-val {
  font-family: 'Syne', sans-serif;
  font-size: 30px;
  font-weight: 800;
  letter-spacing: -.02em;
  line-height: 1;
  margin-bottom: 4px;
}

.trend-lbl {
  font-size: 11px;
  color: var(--muted);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .07em;
  margin-bottom: 6px;
}

.trend-diff {
  font-size: 11.5px;
  font-weight: 600;
  color: var(--muted);
}
.trend-diff.up { color: var(--mint); }

/* ════════════════════════════════════════════════════════════════
   STORY CARDS (Insight Stories)
════════════════════════════════════════════════════════════════ */
.story-card {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 22px;
  cursor: pointer;
  transition: transform .22s, box-shadow .22s, border-color .22s;
  position: relative;
  overflow: hidden;
}

/* Accent glow at top */
.story-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 2px;
  background: var(--sc, var(--cyan));
  opacity: .7;
  transition: opacity .2s;
}
.story-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--sh-md);
  border-color: var(--sc, var(--cyan));
}
.story-card:hover::before { opacity: 1; }

.story-icon { font-size: 28px; display: block; margin-bottom: 10px; }

.story-title {
  font-family: 'Syne', sans-serif;
  font-size: 14px;
  font-weight: 700;
  line-height: 1.35;
  color: var(--fg);
  margin-bottom: 8px;
}

.story-desc {
  font-size: 12.5px;
  color: var(--muted);
  line-height: 1.6;
  margin-bottom: 12px;
}

.story-cta {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: .03em;
}

/* ════════════════════════════════════════════════════════════════
   AI CARD (Deep Insights hero)
════════════════════════════════════════════════════════════════ */
.ai-card {
  border-radius: 20px;
  padding: 28px;
  position: relative;
  overflow: hidden;
  border: 1px solid transparent;
  background-clip: padding-box;
}

/* Holographic border in dark mode */
[data-theme="dark"] .ai-card {
  background: linear-gradient(135deg, #1A1630 0%, #1C1536 50%, #16132A 100%);
  box-shadow: var(--sh-md), inset 0 1px 0 rgba(255,255,255,.06);
}
[data-theme="dark"] .ai-card::before {
  content: '';
  position: absolute;
  inset: -1px;
  border-radius: 21px;
  background: linear-gradient(135deg, var(--cyan), var(--violet), var(--gold), var(--coral), var(--cyan));
  background-size: 300% 300%;
  animation: holoShift 6s ease infinite;
  z-index: -1;
  opacity: .6;
}
@keyframes holoShift {
  0%,100% { background-position: 0% 50%; }
  50%      { background-position: 100% 50%; }
}

[data-theme="light"] .ai-card {
  background: linear-gradient(135deg, #F0ECFF 0%, #E8F4FF 100%);
  border: 1px solid rgba(107,69,212,.18);
  box-shadow: var(--sh-md);
}

.ai-badge {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--cyan);
  background: var(--cyan-dim);
  border: 1px solid rgba(99,226,255,.25);
  border-radius: 99px;
  padding: 4px 12px;
  margin-bottom: 14px;
}

.ai-dot {
  width: 7px; height: 7px;
  border-radius: 50%;
  background: var(--cyan);
  box-shadow: 0 0 8px var(--cyan);
  animation: pulseDot 2s infinite;
}

/* ════════════════════════════════════════════════════════════════
   BUTTONS
════════════════════════════════════════════════════════════════ */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 600;
  font-family: 'DM Sans', sans-serif;
  border: 1px solid transparent;
  cursor: pointer;
  transition: all .18s cubic-bezier(.4,0,.2,1);
  white-space: nowrap;
  letter-spacing: .01em;
}
.btn:active { transform: scale(.94); }

.btn-primary {
  background: var(--grad-primary);
  color: #fff;
  border: none;
  box-shadow: 0 2px 12px rgba(99,226,255,.2), 0 1px 3px rgba(0,0,0,.2);
}
.btn-primary:hover {
  filter: brightness(1.1) saturate(1.1);
  box-shadow: 0 4px 20px rgba(99,226,255,.35), 0 2px 8px rgba(0,0,0,.2);
  transform: translateY(-1px);
}

.btn-ghost {
  background: var(--card);
  border-color: var(--border-hi);
  color: var(--fg2);
}
.btn-ghost:hover {
  background: var(--card-2);
  border-color: var(--cyan);
  color: var(--cyan);
  transform: translateY(-1px);
}

.btn-danger {
  background: rgba(212,72,72,.12);
  border-color: rgba(212,72,72,.3);
  color: var(--coral);
}
.btn-danger:hover {
  background: var(--coral);
  color: #fff;
  box-shadow: 0 4px 16px rgba(255,123,123,.3);
  transform: translateY(-1px);
}

.btn-sm { padding: 5px 11px; font-size: 12px; border-radius: 8px; }

/* ════════════════════════════════════════════════════════════════
   FORM ELEMENTS
════════════════════════════════════════════════════════════════ */
.form-label {
  display: block;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .07em;
  color: var(--muted);
  margin-bottom: 6px;
}

.form-input {
  width: 100%;
  padding: 10px 14px;
  background: var(--card);
  border: 1px solid var(--border-hi);
  border-radius: 10px;
  color: var(--fg);
  font-size: 14px;
  font-family: 'DM Sans', sans-serif;
  transition: border-color .2s, box-shadow .2s, background .2s;
  outline: none;
}
.form-input::placeholder { color: var(--muted); }
.form-input:focus {
  border-color: var(--border-focus);
  box-shadow: 0 0 0 3px var(--cyan-dim);
}
[data-theme="light"] .form-input { background: var(--bg); }
[data-theme="light"] .form-input:focus { box-shadow: 0 0 0 3px var(--violet-dim); }

/* ════════════════════════════════════════════════════════════════
   TOGGLE SWITCHES
════════════════════════════════════════════════════════════════ */
.toggle { position: relative; display: inline-block; cursor: pointer; }
.toggle input { position: absolute; opacity: 0; width: 0; height: 0; }

.toggle-track {
  width: 44px; height: 24px;
  background: var(--card-hi, var(--card-2));
  border: 1px solid var(--border-hi);
  border-radius: 99px;
  transition: background .22s, border-color .22s, box-shadow .22s;
}
.toggle input:checked ~ .toggle-track {
  background: var(--cyan);
  border-color: var(--cyan);
  box-shadow: 0 0 12px rgba(99,226,255,.25);
}
[data-theme="light"] .toggle input:checked ~ .toggle-track {
  background: var(--violet);
  border-color: var(--violet);
  box-shadow: 0 0 12px rgba(107,69,212,.2);
}

.toggle-thumb {
  position: absolute;
  top: 4px; left: 4px;
  width: 16px; height: 16px;
  border-radius: 50%;
  background: var(--muted);
  transition: transform .22s cubic-bezier(.4,0,.2,1), background .22s;
}
.toggle input:checked ~ .toggle-thumb {
  transform: translateX(20px);
  background: #fff;
  box-shadow: 0 1px 4px rgba(0,0,0,.25);
}

/* ════════════════════════════════════════════════════════════════
   CHIPS
════════════════════════════════════════════════════════════════ */
.chip {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 3px 10px;
  border-radius: 99px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .04em;
  border: 1px solid transparent;
  transition: transform .15s, box-shadow .15s;
}
.chip:hover { transform: translateY(-1px); }

.chip-cyan   { background: var(--cyan-dim);   color: var(--cyan);   border-color: rgba(99,226,255,.2); }
.chip-violet { background: var(--violet-dim); color: var(--violet); border-color: rgba(196,170,255,.2); }
.chip-gold   { background: var(--gold-dim);   color: var(--gold);   border-color: rgba(255,209,102,.2); }
.chip-coral  { background: var(--coral-dim);  color: var(--coral);  border-color: rgba(255,123,123,.2); }
.chip-mint   { background: var(--mint-dim);   color: var(--mint);   border-color: rgba(78,221,184,.2); }

[data-theme="light"] .chip-cyan   { border-color: rgba(0,146,174,.2); }
[data-theme="light"] .chip-violet { border-color: rgba(107,69,212,.2); }
[data-theme="light"] .chip-gold   { border-color: rgba(200,133,0,.2); }
[data-theme="light"] .chip-coral  { border-color: rgba(212,72,72,.2); }
[data-theme="light"] .chip-mint   { border-color: rgba(0,143,118,.2); }

/* ════════════════════════════════════════════════════════════════
   MODALS
════════════════════════════════════════════════════════════════ */
.modal-overlay {
  position: fixed; inset: 0;
  background: rgba(0,0,0,.6);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  display: flex; align-items: center; justify-content: center;
  z-index: 2000;
  opacity: 0; pointer-events: none;
  transition: opacity .22s;
}
.modal-overlay.active { opacity: 1; pointer-events: auto; }
.modal-overlay.active .modal-box {
  transform: translateY(0) scale(1);
  opacity: 1;
}

.modal-box {
  background: var(--card);
  border: 1px solid var(--border-hi);
  border-radius: 20px;
  width: calc(100% - 32px);
  max-width: 500px;
  max-height: 90dvh;
  overflow-y: auto;
  box-shadow: var(--sh-lg);
  transform: translateY(16px) scale(.97);
  opacity: 0;
  transition: transform .28s cubic-bezier(.4,0,.2,1), opacity .28s;
}

[data-theme="dark"] .modal-box {
  background: linear-gradient(160deg, var(--card-hi) 0%, var(--card) 60px);
}

.modal-header {
  display: flex; align-items: center; justify-content: space-between;
  padding: 20px 24px 16px;
  border-bottom: 1px solid var(--border);
}
.modal-header h2 {
  font-family: 'Syne', sans-serif;
  font-size: 16px; font-weight: 800;
  color: var(--fg);
  letter-spacing: -.01em;
}

.modal-body { padding: 20px 24px; }
.modal-footer {
  display: flex; align-items: center; justify-content: flex-end;
  gap: 8px;
  padding: 14px 24px 20px;
  border-top: 1px solid var(--border);
}

/* Confirm overlay */
.confirm-overlay {
  position: fixed; inset: 0;
  background: rgba(0,0,0,.6);
  backdrop-filter: blur(8px);
  display: flex; align-items: center; justify-content: center;
  z-index: 3000;
  opacity: 0; pointer-events: none;
  transition: opacity .22s;
}
.confirm-overlay.active { opacity: 1; pointer-events: auto; }

.confirm-box {
  background: var(--card);
  border: 1px solid var(--border-hi);
  border-radius: 20px;
  padding: 32px 28px;
  max-width: 360px;
  width: calc(100% - 32px);
  text-align: center;
  box-shadow: var(--sh-lg);
  animation: modalPop .28s cubic-bezier(.4,0,.2,1);
}
@keyframes modalPop {
  from { transform: scale(.9) translateY(10px); opacity: 0; }
  to   { transform: scale(1) translateY(0);     opacity: 1; }
}

.confirm-icon { font-size: 36px; margin-bottom: 12px; }
.confirm-title { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800; color: var(--fg); margin-bottom: 8px; }
.confirm-desc  { font-size: 13px; color: var(--muted); margin-bottom: 22px; line-height: 1.6; }
.confirm-actions { display: flex; gap: 10px; justify-content: center; }

/* ════════════════════════════════════════════════════════════════
   SCORE RING (Dashboard hero)
════════════════════════════════════════════════════════════════ */
.score-ring {
  position: relative;
  width: 180px; height: 180px;
}
.score-ring svg { width: 100%; height: 100%; }
.score-center {
  position: absolute; inset: 0;
  display: flex; flex-direction: column;
  align-items: center; justify-content: center;
}
.score-num {
  font-family: 'Syne', sans-serif;
  font-size: 42px; font-weight: 800;
  letter-spacing: -.03em;
  background: var(--grad-text);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  line-height: 1;
}
.score-lbl {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .07em;
  text-transform: uppercase;
  color: var(--muted);
  margin-top: 4px;
}

@keyframes float {
  0%,100% { transform: translateY(0); }
  50%      { transform: translateY(-8px); }
}
.animate-float { animation: float 4s ease-in-out infinite; }

/* ════════════════════════════════════════════════════════════════
   EMOTION CHARACTER CARDS
════════════════════════════════════════════════════════════════ */
.char-card {
  background: var(--card-2);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 14px 10px;
  text-align: center;
  transition: transform .2s, box-shadow .2s, border-color .2s;
}
.char-card:hover { transform: translateY(-3px); box-shadow: var(--sh-md); border-color: var(--border-hi); }

.char-emoji { font-size: 28px; display: block; margin-bottom: 6px; }
.char-name  { font-size: 12px; font-weight: 700; }
.char-trait { font-size: 10.5px; color: var(--muted); margin-bottom: 6px; }
.char-pct   { font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 800; }

/* ════════════════════════════════════════════════════════════════
   PROGRESS BARS
════════════════════════════════════════════════════════════════ */
.prog-track {
  height: 6px;
  background: var(--border);
  border-radius: 99px;
  overflow: hidden;
}
.prog-fill {
  height: 100%;
  border-radius: 99px;
  transition: width .6s cubic-bezier(.4,0,.2,1);
  position: relative;
  overflow: hidden;
}
.prog-fill::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,.25), transparent);
  animation: shimmerFill 2s infinite;
}
@keyframes shimmerFill {
  0%   { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

/* ════════════════════════════════════════════════════════════════
   SECTION HEADERS
════════════════════════════════════════════════════════════════ */
.section-hdr {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 16px;
}
.section-hdr h3 {
  font-family: 'Syne', sans-serif;
  font-size: 15px; font-weight: 800;
  color: var(--fg);
  letter-spacing: -.01em;
}
.section-hdr p {
  font-size: 12px;
  color: var(--muted);
  margin-top: 2px;
}

/* ════════════════════════════════════════════════════════════════
   PAGE HEADER
════════════════════════════════════════════════════════════════ */
.page-hdr {
  display: flex; align-items: center; gap: 14px;
  margin-bottom: 24px;
}
.page-hdr-title {
  font-family: 'Syne', sans-serif;
  font-size: clamp(20px, 4vw, 26px);
  font-weight: 800;
  letter-spacing: -.025em;
  color: var(--fg);
  line-height: 1.15;
}
.label {
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .1em;
  color: var(--muted);
}

.back-btn {
  width: 38px; height: 38px;
  border-radius: 10px;
  background: var(--card);
  border: 1px solid var(--border-hi);
  color: var(--fg2);
  display: flex; align-items: center; justify-content: center;
  cursor: pointer;
  transition: all .18s;
  flex-shrink: 0;
}
.back-btn:hover {
  background: var(--card-2);
  border-color: var(--cyan);
  color: var(--cyan);
  transform: translateX(-2px);
}

/* ════════════════════════════════════════════════════════════════
   GRADIENT TEXT (utility)
════════════════════════════════════════════════════════════════ */
.gradient-text {
  background: var(--grad-text);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* ════════════════════════════════════════════════════════════════
   SETTINGS ROWS
════════════════════════════════════════════════════════════════ */
.settings-section {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 20px;
  box-shadow: var(--sh-xs);
}

.settings-title {
  font-family: 'Syne', sans-serif;
  font-size: 14px;
  font-weight: 800;
  color: var(--fg);
  display: flex; align-items: center; gap: 10px;
  margin-bottom: 16px;
  letter-spacing: -.01em;
}

.settings-icon {
  width: 34px; height: 34px;
  border-radius: 9px;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}

.setting-row {
  display: flex; align-items: center; justify-content: space-between;
  gap: 16px;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
}
.setting-row:last-child { border-bottom: none; padding-bottom: 0; }
.setting-info h4 { font-size: 13px; font-weight: 600; color: var(--fg); margin-bottom: 2px; }
.setting-info p  { font-size: 12px; color: var(--muted); }

/* Theme buttons */
.theme-btns { display: flex; gap: 10px; flex-wrap: wrap; }
.theme-btn {
  display: flex; align-items: center; gap: 8px;
  padding: 10px 18px;
  border-radius: 12px;
  border: 1px solid var(--border-hi);
  background: var(--card-2);
  color: var(--fg2);
  font-size: 13px; font-weight: 600;
  cursor: pointer;
  transition: all .18s;
}
.theme-btn:hover { border-color: var(--cyan); color: var(--cyan); }
.theme-btn.active {
  background: var(--cyan-dim);
  border-color: var(--cyan);
  color: var(--cyan);
  box-shadow: 0 0 12px var(--cyan-dim);
}

/* ════════════════════════════════════════════════════════════════
   PROFILE HERO
════════════════════════════════════════════════════════════════ */
.profile-hero {
  display: flex; align-items: flex-start; gap: 24px; flex-wrap: wrap;
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 28px;
  box-shadow: var(--sh-md);
}
[data-theme="dark"] .profile-hero {
  background: linear-gradient(135deg, #181530 0%, var(--card) 60%);
}

.profile-avatar { position: relative; flex-shrink: 0; }
.profile-avatar img {
  width: 90px; height: 90px;
  border-radius: 50%;
  border: 3px solid var(--border-hi);
  object-fit: cover;
  display: block;
}
.profile-verified {
  position: absolute; bottom: 2px; right: 2px;
  width: 24px; height: 24px;
  border-radius: 50%;
  background: var(--cyan);
  color: #0B0A13;
  font-size: 12px; font-weight: 800;
  display: flex; align-items: center; justify-content: center;
  border: 2px solid var(--bg);
  box-shadow: 0 0 8px var(--cyan);
}

.profile-name {
  font-family: 'Syne', sans-serif;
  font-size: 22px; font-weight: 800;
  letter-spacing: -.025em;
  color: var(--fg);
  margin-bottom: 4px;
}
.profile-role { font-size: 12px; color: var(--muted); }

.profile-stat-row {
  display: flex; gap: 24px; margin-top: 14px;
}
.psi-val {
  font-family: 'Syne', sans-serif;
  font-size: 20px; font-weight: 800;
  color: var(--fg);
  line-height: 1;
}
.psi-lbl { font-size: 11px; color: var(--muted); font-weight: 600; margin-top: 2px; }

.editable-field {
  display: flex; align-items: center; justify-content: space-between;
  padding: 13px 16px;
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 12px;
  cursor: pointer;
  transition: all .18s;
  margin-bottom: 8px;
}
.editable-field:hover { border-color: var(--cyan); background: var(--cyan-dim); }
.editable-lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--muted); }
.editable-val { font-size: 13.5px; font-weight: 500; color: var(--fg); margin-top: 2px; }
.edit-icon    { font-size: 16px; color: var(--muted); transition: color .15s; }
.editable-field:hover .edit-icon { color: var(--cyan); }

/* ════════════════════════════════════════════════════════════════
   NOTIFICATION ITEMS (in drawer & page)
════════════════════════════════════════════════════════════════ */
.notif-drawer {
  background: var(--card);
  border-left: 1px solid var(--border-hi);
}
[data-theme="dark"] .notif-drawer {
  background: var(--card-hi);
}

.nd-item {
  background: var(--card-2);
  border: 1px solid var(--border);
  border-radius: 14px;
  transition: background .15s, border-color .15s;
}
.nd-item:hover { background: var(--card-hi); border-color: var(--border-hi); }
.nd-item.unread { border-color: rgba(99,226,255,.2); background: var(--cyan-dim); }
[data-theme="light"] .nd-item.unread { background: rgba(0,146,174,.07); border-color: rgba(0,146,174,.2); }

/* ════════════════════════════════════════════════════════════════
   SEARCH CONTAINER (News page)
════════════════════════════════════════════════════════════════ */
.search-container {
  position: relative;
}
.search-container input {
  width: 100%;
  padding: 12px 18px 12px 44px;
  background: var(--card);
  border: 1.5px solid var(--border-hi);
  border-radius: 14px;
  color: var(--fg);
  font-size: 14px;
  font-family: 'DM Sans', sans-serif;
  outline: none;
  transition: border-color .2s, box-shadow .2s;
}
.search-container input::placeholder { color: var(--muted); }
.search-container input:focus {
  border-color: var(--cyan);
  box-shadow: 0 0 0 3px var(--cyan-dim), var(--sh-sm);
}
.search-container::before {
  content: 'search';
  font-family: 'Material Symbols Outlined';
  position: absolute;
  left: 14px; top: 50%;
  transform: translateY(-50%);
  font-size: 18px;
  color: var(--muted);
  pointer-events: none;
}

/* ════════════════════════════════════════════════════════════════
   FILTER PILLS (News page)
════════════════════════════════════════════════════════════════ */
.filter-row { display: flex; gap: 8px; flex-wrap: wrap; }
.filter-pill {
  padding: 6px 14px;
  border-radius: 99px;
  border: 1px solid var(--border-hi);
  background: var(--card);
  color: var(--muted);
  font-size: 12px; font-weight: 600;
  cursor: pointer;
  transition: all .15s;
}
.filter-pill:hover { border-color: var(--cyan); color: var(--cyan); }
.filter-pill.active {
  background: var(--cyan-dim);
  border-color: var(--cyan);
  color: var(--cyan);
}

/* ════════════════════════════════════════════════════════════════
   PERIOD BUTTONS (Dashboard pulse chart)
════════════════════════════════════════════════════════════════ */
.period-btns { display: flex; gap: 4px; }
.period-btn {
  padding: 5px 12px;
  border-radius: 8px;
  border: 1px solid transparent;
  background: none;
  color: var(--muted);
  font-size: 12px; font-weight: 600;
  cursor: pointer;
  transition: all .15s;
}
.period-btn:hover { color: var(--fg); background: var(--card-2); }
.period-btn.active {
  background: var(--cyan-dim);
  border-color: rgba(99,226,255,.25);
  color: var(--cyan);
}

/* ════════════════════════════════════════════════════════════════
   ACTIVITY LOG
════════════════════════════════════════════════════════════════ */
.activity-log {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 20px;
  box-shadow: var(--sh-xs);
}

/* ════════════════════════════════════════════════════════════════
   MOOD MAP — WEEK GRID
════════════════════════════════════════════════════════════════ */
.week-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 8px;
}

.detail-panel {
  background: var(--card);
  border: 1px solid var(--border-hi);
  border-radius: 16px;
  padding: 20px;
  box-shadow: var(--sh-sm);
}

/* ════════════════════════════════════════════════════════════════
   REPORT PREVIEW
════════════════════════════════════════════════════════════════ */
.report-preview {
  background: linear-gradient(135deg, #EDE8FF 0%, #D8F0FF 100%);
  border-radius: 18px;
  padding: 24px;
  border: 1px solid rgba(107,69,212,.15);
  box-shadow: var(--sh-md);
}
[data-theme="dark"] .report-preview {
  background: linear-gradient(135deg, #1A1635 0%, #0F1A2E 100%);
  border-color: rgba(196,170,255,.15);
}

.report-logo {
  font-family: 'Syne', sans-serif;
  font-size: 18px; font-weight: 800;
  color: #1A0B2E;
}
[data-theme="dark"] .report-logo { color: var(--fg); }

.rms-val {
  font-family: 'Syne', sans-serif;
  font-size: 26px; font-weight: 800;
  color: var(--fg);
}
.rms-lbl { font-size: 11px; color: var(--muted); font-weight: 600; }

/* ════════════════════════════════════════════════════════════════
   AVATAR PICKER (Add Child)
════════════════════════════════════════════════════════════════ */
.avatar-picker {
  display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
}
.avatar-preview {
  width: 60px; height: 60px;
  border-radius: 50%;
  background: var(--card-2);
  border: 2px solid var(--border-hi);
  display: flex; align-items: center; justify-content: center;
  font-size: 28px;
}
.avatar-options { display: flex; gap: 6px; flex-wrap: wrap; }
.avatar-opt {
  width: 44px; height: 44px;
  border-radius: 50%;
  border: 2px solid var(--border);
  background: var(--card-2);
  font-size: 20px;
  cursor: pointer;
  transition: all .18s;
  display: flex; align-items: center; justify-content: center;
}
.avatar-opt:hover { border-color: var(--cyan); transform: scale(1.1); }
.avatar-opt.sel   { border-color: var(--cyan); box-shadow: 0 0 10px var(--cyan-dim); background: var(--cyan-dim); }

/* Interest + Gender buttons (Add Child) */
.interest-wrap { display: flex; gap: 8px; flex-wrap: wrap; }
.interest-btn, .gender-btn {
  padding: 6px 14px;
  border-radius: 99px;
  border: 1px solid var(--border-hi);
  background: var(--card);
  color: var(--fg2);
  font-size: 12.5px; font-weight: 600;
  cursor: pointer;
  transition: all .15s;
}
.interest-btn:hover, .gender-btn:hover { border-color: var(--violet); color: var(--violet); }
.interest-btn.sel, .gender-btn.sel {
  background: var(--violet-dim);
  border-color: var(--violet);
  color: var(--violet);
}

.gender-row { display: flex; gap: 8px; }

.submit-btn {
  width: 100%;
  padding: 13px 20px;
  background: var(--grad-primary);
  color: #fff;
  border: none;
  border-radius: 12px;
  font-size: 15px; font-weight: 700;
  cursor: pointer;
  margin-top: 24px;
  transition: filter .2s, transform .18s, box-shadow .2s;
  box-shadow: 0 4px 20px rgba(99,226,255,.25);
  letter-spacing: .01em;
}
.submit-btn:hover {
  filter: brightness(1.1);
  transform: translateY(-2px);
  box-shadow: 0 8px 28px rgba(99,226,255,.35);
}
.submit-btn:active { transform: scale(.96); }

/* ════════════════════════════════════════════════════════════════
   MOBILE BOTTOM NAV (enhanced)
════════════════════════════════════════════════════════════════ */
.mobile-bottom-nav {
  background: var(--card);
  border-top: 1px solid var(--border);
  box-shadow: 0 -4px 20px rgba(0,0,0,.2);
}
[data-theme="dark"] .mobile-bottom-nav {
  background: var(--sidebar-bg);
  backdrop-filter: blur(20px);
}
[data-theme="light"] .mobile-bottom-nav {
  backdrop-filter: blur(20px) saturate(1.4);
}

/* ════════════════════════════════════════════════════════════════
   NOTIFICATION DRAWER (enhanced)
════════════════════════════════════════════════════════════════ */
.notif-drawer-hdr {
  background: var(--card);
}
.notif-drawer-title {
  background: var(--grad-text);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* ════════════════════════════════════════════════════════════════
   COMMAND PALETTE (enhanced)
════════════════════════════════════════════════════════════════ */
.cmd-palette {
  background: var(--card);
  border-color: var(--border-hi);
}
[data-theme="dark"] .cmd-palette {
  background: linear-gradient(160deg, var(--card-hi) 0%, var(--card) 80px);
}
.cmd-item:hover, .cmd-item.focused {
  background: var(--cyan-dim);
  color: var(--cyan);
}
[data-theme="light"] .cmd-item:hover,
[data-theme="light"] .cmd-item.focused {
  background: var(--violet-dim);
  color: var(--violet);
}

/* ════════════════════════════════════════════════════════════════
   NEWS HERO
════════════════════════════════════════════════════════════════ */
.news-hero {
  border-radius: 20px;
  overflow: hidden;
  border: 1px solid var(--border);
  box-shadow: var(--sh-md);
  position: relative;
}

/* ════════════════════════════════════════════════════════════════
   GENERATION PROGRESS (Reports)
════════════════════════════════════════════════════════════════ */
.gen-progress {
  background: var(--card);
  border: 1px solid var(--border-hi);
  border-radius: 16px;
  padding: 18px 20px;
  margin-bottom: 20px;
  box-shadow: var(--sh-sm);
}
.gen-bar-track {
  height: 6px;
  background: var(--border);
  border-radius: 99px;
  overflow: hidden;
}
.gen-bar-fill {
  height: 100%;
  border-radius: 99px;
  background: var(--grad-primary);
  transition: width .4s ease;
  position: relative;
  overflow: hidden;
}
.gen-bar-fill::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
  animation: shimmerFill 1.5s infinite;
}

/* ════════════════════════════════════════════════════════════════
   PULSE / CHART SECTION
════════════════════════════════════════════════════════════════ */
.pulse-section {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 20px;
  box-shadow: var(--sh-xs);
}
.pulse-hdr { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; }

/* ════════════════════════════════════════════════════════════════
   FORM WRAP (Add Child page)
════════════════════════════════════════════════════════════════ */
.form-wrap {
  background: var(--card);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 28px;
  max-width: 660px;
  box-shadow: var(--sh-md);
}
[data-theme="dark"] .form-wrap {
  background: linear-gradient(160deg, var(--card-hi) 0%, var(--card) 80px);
}

/* ════════════════════════════════════════════════════════════════
   REPORT LIST ITEMS
════════════════════════════════════════════════════════════════ */
.report-list { display: flex; flex-direction: column; gap: 8px; }

/* ════════════════════════════════════════════════════════════════
   TOGGLE ROW (Add Child)
════════════════════════════════════════════════════════════════ */
.toggle-row {
  display: flex; align-items: center; justify-content: space-between;
  gap: 16px; padding: 12px 0;
  border-bottom: 1px solid var(--border);
}
.toggle-row:last-of-type { border-bottom: none; }
.toggle-row-info h4 { font-size: 13px; font-weight: 600; color: var(--fg); }
.toggle-row-info p  { font-size: 12px; color: var(--muted); margin-top: 2px; }

/* ════════════════════════════════════════════════════════════════
   SIGN OUT BUTTON
════════════════════════════════════════════════════════════════ */
.sign-out-btn {
  background: rgba(212,72,72,.1) !important;
  border-color: rgba(212,72,72,.25) !important;
  color: var(--coral) !important;
}
.sign-out-btn:hover {
  background: var(--coral) !important;
  color: #fff !important;
  box-shadow: 0 4px 18px rgba(255,123,123,.3) !important;
}

/* ════════════════════════════════════════════════════════════════
   MAIN CONTENT
════════════════════════════════════════════════════════════════ */
.main-content {
  background: var(--bg);
  transition: background .35s;
}

.page-inner {
  padding: 24px;
  max-width: 1100px;
  margin: 0 auto;
}

@media (max-width: 767px) {
  .page-inner { padding: 16px; }
}

/* ════════════════════════════════════════════════════════════════
   LIBRARY MODAL body
════════════════════════════════════════════════════════════════ */
#libraryModal .modal-box { max-width: 780px; }

/* ════════════════════════════════════════════════════════════════
   ACCESSIBILITY & FOCUS
════════════════════════════════════════════════════════════════ */
:focus-visible {
  outline: 2px solid var(--cyan);
  outline-offset: 3px;
  border-radius: 6px;
}

/* ════════════════════════════════════════════════════════════════
   LIGHT MODE — ADDITIONAL SURFACE ADJUSTMENTS
════════════════════════════════════════════════════════════════ */
[data-theme="light"] .stat-card,
[data-theme="light"] .trend-card,
[data-theme="light"] .story-card,
[data-theme="light"] .card {
  box-shadow:
    0 1px 3px rgba(30,20,55,.05),
    0 4px 16px rgba(30,20,55,.07);
}

[data-theme="light"] .stat-card:hover,
[data-theme="light"] .trend-card:hover,
[data-theme="light"] .story-card:hover,
[data-theme="light"] .card:hover {
  box-shadow:
    0 2px 6px rgba(30,20,55,.06),
    0 8px 28px rgba(30,20,55,.11);
}

[data-theme="light"] .sidebar-brand {
  background: linear-gradient(135deg, #0092AE, #6B45D4);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* Warm tinted sidebar active in light mode */
[data-theme="light"] .nav-item.active {
  background: var(--violet-dim);
  color: var(--violet);
}
[data-theme="light"] .nav-item.active::before {
  background: var(--violet);
  box-shadow: 0 0 8px var(--violet);
}
[data-theme="light"] .nav-item:hover {
  background: rgba(107,69,212,.07);
  color: var(--violet);
}

/* ════════════════════════════════════════════════════════════════
   MISC UTILITY OVERRIDES
════════════════════════════════════════════════════════════════ */
.flex-1 { flex: 1; }
.gap-2  { gap: 8px; }
.gap-3  { gap: 12px; }
  </style>
</head>
<body>

<!-- THREE.JS CANVAS -->
<canvas id="bg-three" aria-hidden="true"></canvas>

<!-- ═══════════════════════════════════════════════════════════ CONFIRM DIALOG -->
<div class="confirm-overlay" id="confirmOverlay" role="dialog" aria-modal="true" aria-labelledby="confirmTitle">
  <div class="confirm-box">
    <div class="confirm-icon">⚠️</div>
    <div class="confirm-title" id="confirmTitle">Are you sure?</div>
    <div class="confirm-desc" id="confirmDesc">This action cannot be undone.</div>
    <div class="confirm-actions">
      <button class="btn btn-ghost" id="confirmCancel">Cancel</button>
      <button class="btn btn-danger" id="confirmOk">Confirm</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ LIBRARY MODAL -->
<div class="modal-overlay" id="libraryModal" role="dialog" aria-modal="true" aria-labelledby="libraryModalTitle">
  <div class="modal-box" style="max-width:780px">
    <div class="modal-header">
      <h2 id="libraryModalTitle">📚 News Library</h2>
      <button class="icon-btn" id="closeLibraryModal" aria-label="Close library">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <div class="modal-body" id="libraryModalBody"></div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ EDIT CHILD MODAL -->
<div class="modal-overlay" id="editChildModal" role="dialog" aria-modal="true">
  <div class="modal-box">
    <div class="modal-header">
      <h2>Edit Child Profile</h2>
      <button class="icon-btn" id="closeEditModal" aria-label="Close"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="editChildId"/>
      <div class="form-group">
        <label class="form-label" for="editChildName">Full Name</label>
        <input class="form-input" id="editChildName" type="text" placeholder="Child's name"/>
      </div>
      <div class="form-group">
        <label class="form-label" for="editChildBirthdate">Birth Date</label>
        <input class="form-input" id="editChildBirthdate" type="date"/>
      </div>
      <div class="form-group">
        <label class="form-label" for="editChildMood">Current Mood</label>
        <select class="form-input" id="editChildMood">
          <option>Energetic</option><option>Calm</option><option>Withdrawn</option><option>Happy</option><option>Focused</option>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('editChildModal').classList.remove('active')">Cancel</button>
      <button class="btn btn-primary" id="saveEditChild">Save Changes</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ ARTICLE MODAL -->
<div class="modal-overlay" id="articleModal" role="dialog" aria-modal="true">
  <div class="modal-box" style="max-width:640px">
    <div class="modal-header">
      <h2 id="articleModalTitle">Article</h2>
      <button class="icon-btn" id="closeArticleModal" aria-label="Close"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div class="modal-body" id="articleModalBody"></div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('articleModal').classList.remove('active')">Close</button>
      <button class="btn btn-primary" onclick="showToast('Saved to reading list!','success');document.getElementById('articleModal').classList.remove('active')">
        <span class="material-symbols-outlined" style="font-size:16px">bookmark</span> Save
      </button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ EDIT PROFILE MODAL -->
<div class="modal-overlay" id="editProfileModal" role="dialog" aria-modal="true">
  <div class="modal-box">
    <div class="modal-header">
      <h2>Edit Profile</h2>
      <button class="icon-btn" id="closeEditProfile" aria-label="Close"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div class="modal-body">
      <div class="form-group"><label class="form-label" for="editName">Full Name</label><input class="form-input" id="editName" type="text"/></div>
      <div class="form-group"><label class="form-label" for="editEmail">Email</label><input class="form-input" id="editEmail" type="email"/></div>
      <div class="form-group"><label class="form-label" for="editPhone">Phone</label><input class="form-input" id="editPhone" type="tel"/></div>
      <div class="form-group"><label class="form-label" for="editLocation">Location</label><input class="form-input" id="editLocation" type="text"/></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('editProfileModal').classList.remove('active')">Cancel</button>
      <button class="btn btn-primary" id="saveEditProfile">Save Profile</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ NOTIFICATION DRAWER -->
<div class="notif-drawer-backdrop" id="notifDrawerBackdrop"></div>
<aside class="notif-drawer" id="notifDrawer" aria-label="Notifications panel">
  <div class="notif-drawer-hdr">
    <span class="notif-drawer-title">🔔 Notifications</span>
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-ghost btn-sm" id="ndMarkAllBtn" style="font-size:12px">Mark all read</button>
      <button class="icon-btn" id="closeNotifDrawer" aria-label="Close"><span class="material-symbols-outlined">close</span></button>
    </div>
  </div>
  <div class="notif-drawer-body" id="notifDrawerBody">
    <div class="nd-item unread">
      <div class="nd-icon">⚠️</div>
      <div class="nd-content">
        <div class="nd-title">Sophia — Stress Spike Detected</div>
        <div class="nd-desc">Wednesday 3–5 PM shows repeated frustration peaks. Consider a schedule adjustment.</div>
        <div class="nd-time">2 hours ago</div>
      </div>
      <div class="nd-dot"></div>
    </div>
    <div class="nd-item unread">
      <div class="nd-icon">🌟</div>
      <div class="nd-content">
        <div class="nd-title">Ava's Joy Score Improved!</div>
        <div class="nd-desc">Ava's weekly joy score rose 18% — her best result in 3 weeks.</div>
        <div class="nd-time">5 hours ago</div>
      </div>
      <div class="nd-dot"></div>
    </div>
    <div class="nd-item unread">
      <div class="nd-icon">📊</div>
      <div class="nd-content">
        <div class="nd-title">Weekly Report Ready</div>
        <div class="nd-desc">Your family's weekly emotional intelligence report is ready to view.</div>
        <div class="nd-time">Yesterday</div>
      </div>
      <div class="nd-dot"></div>
    </div>
    <div class="nd-item">
      <div class="nd-icon">🧘</div>
      <div class="nd-content">
        <div class="nd-title">Leo — Calm Session Recorded</div>
        <div class="nd-desc">Leo completed a 20-min calm session. Focus index up by 9 points.</div>
        <div class="nd-time">2 days ago</div>
      </div>
    </div>
    <div class="nd-item">
      <div class="nd-icon">💡</div>
      <div class="nd-content">
        <div class="nd-title">New Insight Available</div>
        <div class="nd-desc">Morning routines correlate with 31% higher focus scores across all children.</div>
        <div class="nd-time">3 days ago</div>
      </div>
    </div>
  </div>
  <div class="notif-drawer-footer">
    <button class="btn btn-ghost w-100" onclick="showPage('notifications');closeNotifDrawer()">View all in Notifications page</button>
  </div>
</aside>

<!-- ═══════════════════════════════════════════════════════════ QUICK LOG MODAL -->
<div class="modal-overlay" id="quickLogModal" role="dialog" aria-modal="true" aria-labelledby="quickLogTitle">
  <div class="modal-box" style="max-width:440px">
    <div class="modal-header">
      <h2 id="quickLogTitle">✏️ Quick Mood Log</h2>
      <button class="icon-btn" id="closeQuickLog" aria-label="Close"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div class="modal-body">
      <p style="font-size:13px;color:var(--muted);margin-bottom:14px">How is your child feeling right now?</p>
      <div style="margin-bottom:14px">
        <label class="form-label">Select child</label>
        <select class="form-input" id="qlChildSelect">
          <option>🧒 Leo</option>
          <option>👧 Sophia</option>
          <option>🌱 Ava</option>
        </select>
      </div>
      <label class="form-label">Current mood</label>
      <div class="quick-log-grid">
        <button class="ql-mood-btn selected" data-mood="happy"><span class="emoji">😊</span>Happy</button>
        <button class="ql-mood-btn" data-mood="calm"><span class="emoji">😌</span>Calm</button>
        <button class="ql-mood-btn" data-mood="energetic"><span class="emoji">⚡</span>Energetic</button>
        <button class="ql-mood-btn" data-mood="stressed"><span class="emoji">😰</span>Stressed</button>
        <button class="ql-mood-btn" data-mood="sad"><span class="emoji">😢</span>Sad</button>
        <button class="ql-mood-btn" data-mood="angry"><span class="emoji">😠</span>Angry</button>
      </div>
      <div class="form-group mt-3 mb-0">
        <label class="form-label" for="qlNote">Add a note <span style="color:var(--muted)">(optional)</span></label>
        <input class="form-input" id="qlNote" type="text" placeholder="e.g. After school, seemed tired…"/>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="document.getElementById('quickLogModal').classList.remove('active')">Cancel</button>
      <button class="btn btn-primary" id="qlSubmitBtn">✓ Log Mood</button>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ TOAST CONTAINER -->
<div class="ux-toast-wrap" id="uxToastWrap" aria-live="assertive" aria-atomic="true"></div>

<!-- ═══════════════════════════════════════════════════════════ COMMAND PALETTE -->
<div class="cmd-backdrop" id="cmdBackdrop"></div>
<div class="cmd-palette" id="cmdPalette" role="dialog" aria-label="Command palette" aria-modal="true">
  <div class="cmd-input-row">
    <span class="material-symbols-outlined">search</span>
    <input class="cmd-input" id="cmdInput" type="text" placeholder="Search pages, children, actions…" autocomplete="off" spellcheck="false"/>
    <span class="cmd-hint">ESC to close</span>
  </div>
  <div class="cmd-results" id="cmdResults"></div>
  <div class="cmd-footer">
    <span><kbd>↑↓</kbd> navigate</span>
    <span><kbd>↵</kbd> select</span>
    <span><kbd>⌘K</kbd> toggle</span>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ SCROLL TO TOP -->
<button class="scroll-top-btn" id="scrollTopBtn" aria-label="Scroll to top">
  <span class="material-symbols-outlined" style="font-size:20px">arrow_upward</span>
</button>

<!-- ═══════════════════════════════════════════════════════════ NAV PROGRESS BAR -->
<div class="nav-progress" id="navProgress"></div>

<!-- ═══════════════════════════════════════════════════════════ SWIPE HINT -->
<div class="swipe-hint" id="swipeHint"></div>

<!-- ═══════════════════════════════════════════════════════════ LAYOUT WRAPPER -->
<div class="app-layout" id="appLayout">

  <!-- ─── SIDEBAR (desktop) / OFFCANVAS (mobile) ─── -->
  <!-- Mobile Offcanvas Backdrop -->
  <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>

  <aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <!-- Mobile close button -->
    <button class="sidebar-close-btn d-md-none" id="sidebarCloseBtn" onclick="closeSidebar()" aria-label="Close menu">
      <span class="material-symbols-outlined">close</span>
    </button>

    <div class="sidebar-top">
      <div class="sidebar-logo" id="sidebarLogo" tabindex="0" aria-label="Sentiment Hub">🧠</div>
      <span class="sidebar-brand">Sentiment Hub</span>
      <button class="sidebar-collapse-btn" id="sidebarCollapseBtn" aria-label="Collapse sidebar" title="Collapse sidebar">
        <span class="material-symbols-outlined" style="font-size:20px">dock_to_right</span>
      </button>
    </div>

    <nav class="sidebar-nav" aria-label="Primary navigation">
      <button class="nav-item active" data-page="dashboard" aria-label="Dashboard">
        <span class="material-symbols-outlined mat">grid_view</span>
        <span class="nav-label">Dashboard</span>
      </button>
      <button class="nav-item" data-page="moodmap" aria-label="Mood Map">
        <span class="material-symbols-outlined mat">explore</span>
        <span class="nav-label">Mood Map</span>
      </button>
      <button class="nav-item" data-page="insights" aria-label="Deep Insights">
        <span class="material-symbols-outlined mat">psychology</span>
        <span class="nav-label">Deep Insights</span>
      </button>

      <div class="nav-section">Children</div>
      <button class="nav-item" data-page="manage-children" aria-label="Manage Children">
        <span class="material-symbols-outlined mat">groups</span>
        <span class="nav-label">Manage Children</span>
      </button>
      <button class="nav-item" data-page="add-child" aria-label="Add Child">
        <span class="material-symbols-outlined mat">person_add</span>
        <span class="nav-label">Add Child</span>
      </button>

      <div class="nav-section">Resources</div>
      <button class="nav-item" data-page="news" aria-label="News and Insights">
        <span class="material-symbols-outlined mat">newspaper</span>
        <span class="nav-label">News &amp; Insights</span>
      </button>
      <button class="nav-item" data-page="reports" aria-label="PDF Reports">
        <span class="material-symbols-outlined mat">picture_as_pdf</span>
        <span class="nav-label">PDF Reports</span>
      </button>
      <button class="nav-item" data-page="notifications" aria-label="Notifications">
        <span class="material-symbols-outlined mat">notifications</span>
        <span class="nav-label">Notifications</span>
        <span class="nav-badge" id="navNotifBadge">3</span>
      </button>
    </nav>

    <div class="sidebar-bottom">
      <button class="nav-item" data-page="profile" aria-label="Profile">
        <span class="material-symbols-outlined mat">person</span>
        <span class="nav-label">Profile</span>
      </button>
      <button class="nav-item" data-page="settings" aria-label="Settings">
        <span class="material-symbols-outlined mat">settings</span>
        <span class="nav-label">Settings</span>
      </button>
    </div>
  </aside>

  <!-- ─── MAIN CONTENT ─── -->
  <div class="main-content" id="main">

    <!-- TOPBAR -->
    <header class="topbar" role="banner">
      <button class="icon-btn" id="sidebarToggle" aria-label="Toggle navigation menu">
        <span class="material-symbols-outlined">menu</span>
      </button>
      <h1 class="topbar-title" id="pageTitle">Dashboard</h1>

      <!-- Child Quick-Switcher (shown on dashboard / child pages) -->
      <div class="child-switcher" id="childSwitcher" role="button" tabindex="0" aria-haspopup="listbox" aria-expanded="false" aria-label="Switch active child">
        <span class="cs-avatar" id="csSwitcherAvatar">🧒</span>
        <span id="csSwitcherName">Leo</span>
        <span class="material-symbols-outlined cs-arrow">expand_more</span>
        <div class="child-dropdown" id="childDropdown" role="listbox">
          <div class="child-dropdown-item active" data-child="Leo" data-emoji="🧒" role="option" aria-selected="true">
            <span class="cdi-emoji">🧒</span> Leo
          </div>
          <div class="child-dropdown-item" data-child="Sophia" data-emoji="👧" role="option">
            <span class="cdi-emoji">👧</span> Sophia
          </div>
          <div class="child-dropdown-item" data-child="Ava" data-emoji="🌱" role="option">
            <span class="cdi-emoji">🌱</span> Ava
          </div>
          <div class="child-dropdown-divider"></div>
          <div class="child-dropdown-item child-dropdown-add" onclick="showPage('add-child')">
            <span class="cdi-emoji">➕</span> Add child…
          </div>
        </div>
      </div>

      <div class="topbar-actions">
        <button class="icon-btn" id="themeToggleBtn" aria-label="Toggle theme">
          <span class="material-symbols-outlined" id="themeIcon">light_mode</span>
        </button>
        <button class="icon-btn position-relative" id="notifTopBtn" aria-label="Notifications" aria-haspopup="true">
          <span class="material-symbols-outlined">notifications</span>
          <div class="notif-dot" id="notifDot"></div>
        </button>
        <div class="avatar-topbar" id="profileTopBtn" role="button" tabindex="0" aria-label="Go to profile">
          <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlr97Z5omvQhc2RW7kBaDTZKNfEQHJuNntt8xo5WPzAgGPj9EQWW7GnNqDVFkQtIW6zIFqNStbRN2R2nISVI2rcpCncH10WWasCgHm7nHJIJbqjgIzmZjPpAwXF9bqORn_do7Fkevp9Wb3cq2FJUcYcu9D4NAYVDXxMgD40XzszF0hNsqLFFXTlMvw0reRDJx2NGjIhOie2SnlG7PFW6zMPHsywm4VPdzO8csmFLfWV9tvTsfMkg6c2G3EwdG0aerMltgXCePVBEQ"
            alt="Profile photo" width="36" height="36"/>
        </div>
      </div>
    </header>

    <!-- ─── PAGES ─── -->
    <main id="pageContainer" role="main">

      <!-- ══ DASHBOARD ══ -->
      <article class="page active" id="dashboardPage">
        <div class="page-inner">

          <!-- Stats Row -->
          <div class="row g-3 mb-4" role="list" aria-label="Key metrics">
            <div class="col-6 col-xl-3" role="listitem">
              <div class="stat-card">
                <div class="stat-icon" style="background:rgba(105,218,255,0.12);color:var(--cyan)">
                  <span class="material-symbols-outlined">sentiment_very_satisfied</span>
                </div>
                <div class="stat-value gradient-text">84</div>
                <div class="stat-label">Balance Score</div>
                <div class="stat-trend up">↑ +12% vs last week</div>
              </div>
            </div>
            <div class="col-6 col-xl-3" role="listitem">
              <div class="stat-card">
                <div class="stat-icon" style="background:rgba(166,140,255,0.12);color:var(--violet)">
                  <span class="material-symbols-outlined">child_care</span>
                </div>
                <div class="stat-value" style="color:var(--violet)" id="statChildren">3</div>
                <div class="stat-label">Active Profiles</div>
                <div class="stat-trend" style="color:var(--muted)">All monitored</div>
              </div>
            </div>
            <div class="col-6 col-xl-3" role="listitem">
              <div class="stat-card">
                <div class="stat-icon" style="background:rgba(255,209,102,0.12);color:var(--gold)">
                  <span class="material-symbols-outlined">trending_up</span>
                </div>
                <div class="stat-value" style="color:var(--gold)">+12%</div>
                <div class="stat-label">Weekly Growth</div>
                <div class="stat-trend up">↑ Best month yet</div>
              </div>
            </div>
            <div class="col-6 col-xl-3" role="listitem">
              <div class="stat-card">
                <div class="stat-icon" style="background:rgba(78,205,196,0.12);color:var(--mint)">
                  <span class="material-symbols-outlined">notifications_active</span>
                </div>
                <div class="stat-value" style="color:var(--mint)" id="statNotifs">3</div>
                <div class="stat-label">New Alerts</div>
                <div class="stat-trend" style="color:var(--coral)">1 critical</div>
              </div>
            </div>
          </div>

          <!-- Hero Grid -->
          <div class="row g-3 mb-4">
            <!-- Score Ring -->
            <div class="col-12 col-lg-4">
              <div class="card h-100 d-flex flex-column align-items-center justify-content-center p-4">
                <div class="score-wrap">
                  <div class="score-ring animate-float">
                    <svg viewBox="0 0 200 200" role="img" aria-label="Score ring 84/100">
                      <defs>
                        <linearGradient id="scoreGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                          <stop offset="0%" stop-color="#69DAFF"/>
                          <stop offset="100%" stop-color="#A68CFF"/>
                        </linearGradient>
                      </defs>
                      <circle cx="100" cy="100" r="86" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="10"/>
                      <circle class="score-progress" cx="100" cy="100" r="86" fill="none"
                        stroke="url(#scoreGrad)" stroke-width="10" stroke-linecap="round"
                        stroke-dasharray="540" stroke-dashoffset="86"
                        style="filter:drop-shadow(0 0 10px rgba(105,218,255,0.5))"/>
                    </svg>
                    <div class="score-center">
                      <div class="score-num">84</div>
                      <div class="score-lbl">Balance Score</div>
                      <span class="chip chip-cyan mt-2" style="font-size:10px">↑ +12% this week</span>
                    </div>
                  </div>
                  <p class="label text-center mt-3">Weekly Emotional Balance</p>
                </div>
              </div>
            </div>
            <!-- Emotion Characters -->
            <div class="col-12 col-lg-8">
              <div class="card p-4 h-100">
                <span class="label">Emotional Summary</span>
                <h2 class="gradient-text" style="font-family:var(--fh);font-size:clamp(18px,3vw,22px);font-weight:800;margin:6px 0 3px">Your Child's Emotional World</h2>
                <p style="font-size:12px;color:var(--muted);margin-bottom:18px">Emotional states through friendly companions</p>
                <div class="row g-2">
                  <div class="col-6 col-sm-3">
                    <div class="char-card" style="border-color:rgba(255,209,102,0.3)">
                      <span class="char-emoji">✨</span>
                      <div class="char-name" style="color:var(--gold)">Happy</div>
                      <div class="char-trait">Full of Sunshine</div>
                      <div class="char-pct" style="color:var(--gold)">92%</div>
                      <div class="prog-track mt-2"><div class="prog-fill" style="width:92%;background:var(--gold)"></div></div>
                    </div>
                  </div>
                  <div class="col-6 col-sm-3">
                    <div class="char-card" style="border-color:rgba(255,107,107,0.3)">
                      <span class="char-emoji">🔥</span>
                      <div class="char-name" style="color:var(--coral)">Angry</div>
                      <div class="char-trait">Fierce &amp; Fearless</div>
                      <div class="char-pct" style="color:var(--coral)">78%</div>
                      <div class="prog-track mt-2"><div class="prog-fill" style="width:78%;background:var(--coral)"></div></div>
                    </div>
                  </div>
                  <div class="col-6 col-sm-3">
                    <div class="char-card" style="border-color:rgba(105,218,255,0.3)">
                      <span class="char-emoji">🌀</span>
                      <div class="char-name" style="color:var(--cyan)">Stressed</div>
                      <div class="char-trait">Alert &amp; Thoughtful</div>
                      <div class="char-pct" style="color:var(--cyan)">65%</div>
                      <div class="prog-track mt-2"><div class="prog-fill" style="width:65%;background:var(--cyan)"></div></div>
                    </div>
                  </div>
                  <div class="col-6 col-sm-3">
                    <div class="char-card" style="border-color:rgba(166,140,255,0.3)">
                      <span class="char-emoji">💜</span>
                      <div class="char-name" style="color:var(--violet)">Sad</div>
                      <div class="char-trait">Brave at Heart</div>
                      <div class="char-pct" style="color:var(--violet)">14%</div>
                      <div class="prog-track mt-2"><div class="prog-fill" style="width:14%;background:var(--violet)"></div></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Pulse Chart -->
          <div class="pulse-section mb-4">
            <div class="pulse-hdr">
              <div>
                <span class="label">Emotional Pulse</span>
                <h3 style="font-family:var(--fh);font-size:18px;font-weight:700;margin-top:3px">Continuous Sentiment Tracking</h3>
                <p style="font-size:12px;color:var(--muted);margin-top:1px">Active sessions <span id="timeRangeLabel">today</span></p>
              </div>
              <div class="period-btns" role="group" aria-label="Time period">
                <button class="period-btn active" id="btnDay">Day</button>
                <button class="period-btn" id="btnWeek">Week</button>
                <button class="period-btn" id="btnMonth">Month</button>
              </div>
            </div>
            <div style="height:180px;position:relative">
              <canvas id="pulseChart" aria-label="Wellness trend" role="img"></canvas>
            </div>
            <div class="time-label-row" id="timeLabelRow">
              <span>08:00</span><span>12:00</span><span>16:00</span><span>20:00</span><span>00:00</span>
            </div>
          </div>

          <!-- News Preview -->
          <div class="section-hdr">
            <div>
              <h3>News &amp; Insights</h3>
              <p>Curated for your family profile</p>
            </div>
            <button class="btn btn-ghost btn-sm" id="viewLibraryBtn">View Library →</button>
          </div>
          <div class="dash-news-row" id="dashNewsRow" aria-label="News cards"></div>

          <!-- FAB: Quick mood log -->
          <button class="fab visible" id="quickLogFab" aria-label="Quick mood log" title="Log a mood">
            <span class="material-symbols-outlined">edit_note</span>
          </button>

        </div>
      </article>

      <!-- ══ MOOD MAP ══ -->
      <article class="page" id="moodmapPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info">
              <span class="label">Weekly Overview</span>
              <h2 class="page-hdr-title gradient-text">Mood Map</h2>
            </div>
          </div>
          <div class="week-grid mb-4" id="weekMapGrid" role="list"></div>
          <div class="detail-panel mb-4" id="dayDetailPanel"></div>
          <div class="card p-4">
            <div class="section-hdr mb-3">
              <div>
                <h3>Weekly Emotion Trends</h3>
                <p>Joy, Calm &amp; Frustration across the week</p>
              </div>
              <div class="d-flex gap-3 flex-wrap">
                <span class="d-flex align-items-center gap-1" style="font-size:12px"><span style="width:10px;height:10px;border-radius:50%;background:var(--gold);display:inline-block"></span>Joy</span>
                <span class="d-flex align-items-center gap-1" style="font-size:12px"><span style="width:10px;height:10px;border-radius:50%;background:var(--cyan);display:inline-block"></span>Calm</span>
                <span class="d-flex align-items-center gap-1" style="font-size:12px"><span style="width:10px;height:10px;border-radius:50%;background:var(--coral);display:inline-block"></span>Frustration</span>
              </div>
            </div>
            <div style="height:180px;position:relative">
              <canvas id="weeklyChart" role="img" aria-label="Weekly emotion trends"></canvas>
            </div>
          </div>
        </div>
      </article>

      <!-- ══ DEEP INSIGHTS ══ -->
      <article class="page" id="insightsPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info">
              <span class="label">AI-Powered Analysis</span>
              <h2 class="page-hdr-title gradient-text">Deep Insights</h2>
            </div>
          </div>

          <div class="ai-card mb-4">
            <div class="ai-badge"><span class="ai-dot"></span> AI Analysis Active</div>
            <h2 style="font-family:var(--fh);font-size:clamp(16px,3vw,20px);font-weight:800;margin-bottom:10px">✨ This Week's Emotional Story</h2>
            <p style="font-size:14px;color:var(--muted);line-height:1.75;max-width:680px">
              Based on this week's data across all 3 children, <strong style="color:var(--cyan)">Leo</strong> is experiencing a curiosity surge.
              <strong style="color:var(--violet)">Sophia</strong> shows strong social engagement but anxiety spikes on Wednesday afternoons.
              <strong style="color:var(--gold)">Ava</strong> is gradually improving — her joy score rose <strong>18%</strong> this week.
            </p>
            <div class="d-flex gap-2 mt-3 flex-wrap">
              <span class="chip chip-cyan">📈 Joy ↑ 12%</span>
              <span class="chip chip-violet">🧘 Calm stable</span>
              <span class="chip chip-coral">⚠️ Wed anxiety spike</span>
              <span class="chip chip-gold">🌟 Ava improving</span>
            </div>
          </div>

          <div class="row g-3 mb-4" aria-label="Key trend metrics">
            <div class="col-6 col-lg-3">
              <div class="trend-card">
                <div class="trend-icon">😊</div>
                <div class="trend-val gradient-text" data-target="88">0</div>
                <div class="trend-lbl">Wellness Score</div>
                <div class="trend-diff up">↑ +6 pts this week</div>
              </div>
            </div>
            <div class="col-6 col-lg-3">
              <div class="trend-card">
                <div class="trend-icon">🎯</div>
                <div class="trend-val" style="color:var(--violet)" data-target="74">0</div>
                <div class="trend-lbl">Focus Index</div>
                <div class="trend-diff up">↑ +9 pts</div>
              </div>
            </div>
            <div class="col-6 col-lg-3">
              <div class="trend-card">
                <div class="trend-icon">😰</div>
                <div class="trend-val" style="color:var(--coral)" data-target="23">0</div>
                <div class="trend-lbl">Stress Level</div>
                <div class="trend-diff up">↓ −5 pts (improved)</div>
              </div>
            </div>
            <div class="col-6 col-lg-3">
              <div class="trend-card">
                <div class="trend-icon">🤝</div>
                <div class="trend-val" style="color:var(--mint)" data-target="91">0</div>
                <div class="trend-lbl">Social Score</div>
                <div class="trend-diff up">↑ +14 pts</div>
              </div>
            </div>
          </div>

          <div class="section-hdr mb-3">
            <div><h3>Insight Stories</h3><p>Personalized narratives from your children's data</p></div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
              <div class="story-card" style="--sc:var(--gold)" onclick="showToast('Opening Leo\'s morning pattern report…','info')">
                <span class="story-icon">🌅</span>
                <div class="story-cat" style="color:var(--gold)">Morning Patterns</div>
                <h4 class="story-title">Leo's Best Moments Happen Before 10am</h4>
                <p class="story-desc">Curiosity and joy peak during morning hours. Consider scheduling learning activities early.</p>
                <div class="story-cta" style="color:var(--gold)">Explore Strategy <span class="material-symbols-outlined" style="font-size:15px">arrow_forward</span></div>
              </div>
            </div>
            <div class="col-12 col-md-4">
              <div class="story-card" style="--sc:var(--coral)" onclick="showToast('Opening Sophia\'s anxiety report…','info')">
                <span class="story-icon">⚡</span>
                <div class="story-cat" style="color:var(--coral)">Alert Pattern</div>
                <h4 class="story-title">Wednesday Afternoons: Sophia's Stress Trigger</h4>
                <p class="story-desc">Consistent anxiety spikes between 3–5 PM on Wednesdays correlate with homework sessions.</p>
                <div class="story-cta" style="color:var(--coral)">View Details <span class="material-symbols-outlined" style="font-size:15px">arrow_forward</span></div>
              </div>
            </div>
            <div class="col-12 col-md-4">
              <div class="story-card" style="--sc:var(--mint)" onclick="showToast('Opening Ava\'s progress report…','info')">
                <span class="story-icon">🌱</span>
                <div class="story-cat" style="color:var(--mint)">Growth Story</div>
                <h4 class="story-title">Ava's Emotional Recovery — 3 Weeks Strong</h4>
                <p class="story-desc">After a difficult period, Ava's emotional scores have steadily risen for 3 consecutive weeks.</p>
                <div class="story-cta" style="color:var(--mint)">Celebrate Progress <span class="material-symbols-outlined" style="font-size:15px">arrow_forward</span></div>
              </div>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-12 col-lg-7">
              <div class="card p-4 h-100">
                <h3 style="font-family:var(--fh);font-size:16px;font-weight:700;margin-bottom:4px">Growth Trends</h3>
                <p style="font-size:12px;color:var(--muted);margin-bottom:18px">Emotional maturity vs. Social interaction</p>
                <div style="height:180px;position:relative">
                  <canvas id="growthChart" role="img" aria-label="Growth trends"></canvas>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-5">
              <div class="card p-4 h-100">
                <h3 style="font-family:var(--fh);font-size:16px;font-weight:700;margin-bottom:18px">Activity Correlation</h3>
                <div class="d-flex flex-column gap-3">
                  <div class="d-flex align-items-center gap-2"><span style="font-size:22px">🎮</span><div class="flex-1"><div class="d-flex justify-content-between" style="font-size:12px;margin-bottom:4px"><span>Gaming</span><span style="color:var(--coral)">+12% Stress</span></div><div class="prog-track"><div class="prog-fill" style="width:75%;background:var(--coral)"></div></div></div></div>
                  <div class="d-flex align-items-center gap-2"><span style="font-size:22px">📚</span><div class="flex-1"><div class="d-flex justify-content-between" style="font-size:12px;margin-bottom:4px"><span>Reading</span><span style="color:var(--cyan)">+24% Focus</span></div><div class="prog-track"><div class="prog-fill" style="width:95%;background:var(--cyan)"></div></div></div></div>
                  <div class="d-flex align-items-center gap-2"><span style="font-size:22px">🎨</span><div class="flex-1"><div class="d-flex justify-content-between" style="font-size:12px;margin-bottom:4px"><span>Creative Arts</span><span style="color:var(--mint)">+18% Calm</span></div><div class="prog-track"><div class="prog-fill" style="width:50%;background:var(--mint)"></div></div></div></div>
                  <div class="d-flex align-items-center gap-2"><span style="font-size:22px">🏃</span><div class="flex-1"><div class="d-flex justify-content-between" style="font-size:12px;margin-bottom:4px"><span>Exercise</span><span style="color:var(--gold)">+31% Joy</span></div><div class="prog-track"><div class="prog-fill" style="width:85%;background:var(--gold)"></div></div></div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </article>

      <!-- ══ MANAGE CHILDREN ══ -->
      <article class="page" id="manageChildrenPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info flex-grow-1">
              <span class="label">Family Management</span>
              <h2 class="page-hdr-title">Manage <span class="gradient-text">Children</span></h2>
            </div>
            <button class="btn btn-primary" onclick="showPage('add-child')">
              <span class="material-symbols-outlined" style="font-size:16px">person_add</span> Add Child
            </button>
          </div>
          <div class="children-grid mb-4" id="childrenGrid" aria-live="polite"></div>
          <div class="activity-log">
            <h3 style="font-family:var(--fh);font-size:16px;font-weight:700;margin-bottom:14px">Recent Activity</h3>
            <div id="activityLog"></div>
          </div>
        </div>
      </article>

      <!-- ══ ADD CHILD ══ -->
      <article class="page" id="addChildPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('manage-children')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info">
              <span class="label">Family Management</span>
              <h2 class="page-hdr-title gradient-text">Add Child Profile</h2>
            </div>
          </div>
          <div class="form-wrap">
            <div class="form-group">
              <label class="form-label" id="avatarPickerLabel">Choose Avatar</label>
              <div class="avatar-picker">
                <div class="avatar-preview" id="avatarPreview" role="img" aria-label="Selected avatar">🧒</div>
                <div class="avatar-options">
                  <button type="button" class="avatar-opt sel" data-emoji="🧒" aria-pressed="true">🧒</button>
                  <button type="button" class="avatar-opt" data-emoji="👧" aria-pressed="false">👧</button>
                  <button type="button" class="avatar-opt" data-emoji="👦" aria-pressed="false">👦</button>
                  <button type="button" class="avatar-opt" data-emoji="🧑" aria-pressed="false">🧑</button>
                  <button type="button" class="avatar-opt" data-emoji="👶" aria-pressed="false">👶</button>
                  <button type="button" class="avatar-opt" data-emoji="🦸" aria-pressed="false">🦸</button>
                </div>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label" for="childName">Full Name <span style="color:var(--coral)">*</span></label>
              <input class="form-input" id="childName" type="text" placeholder="Enter child's full name" required autocomplete="off"/>
              <div class="form-error" id="nameError">Please enter the child's name.</div>
            </div>
            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <div class="form-group mb-0">
                  <label class="form-label" for="childBirthdate">Birth Date <span style="color:var(--coral)">*</span></label>
                  <input class="form-input" id="childBirthdate" type="date" required/>
                  <div class="form-error" id="dateError">Please enter the birth date.</div>
                </div>
              </div>
              <div class="col-12 col-sm-6">
                <div class="form-group mb-0">
                  <div class="form-label">Gender</div>
                  <div class="gender-row">
                    <button type="button" class="gender-btn" data-gender="boy">👦 Boy</button>
                    <button type="button" class="gender-btn sel" data-gender="girl">👧 Girl</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group mt-3">
              <div class="form-label">Interests</div>
              <div class="interest-wrap">
                <button type="button" class="interest-btn" data-interest="painting">🎨 Painting</button>
                <button type="button" class="interest-btn sel" data-interest="sports">⚽ Sports</button>
                <button type="button" class="interest-btn" data-interest="music">🎵 Music</button>
                <button type="button" class="interest-btn" data-interest="reading">📚 Reading</button>
                <button type="button" class="interest-btn" data-interest="science">🔬 Science</button>
                <button type="button" class="interest-btn" data-interest="gaming">🎮 Gaming</button>
                <button type="button" class="interest-btn" data-interest="cooking">🍳 Cooking</button>
                <button type="button" class="interest-btn" data-interest="nature">🌿 Nature</button>
              </div>
            </div>
            <div class="form-group">
              <div class="toggle-row">
                <div class="toggle-row-info"><h4>Shared Reporting</h4><p>Enable data sharing with teachers</p></div>
                <label class="toggle" aria-label="Shared reporting toggle">
                  <input type="checkbox" id="sharingToggle" checked/>
                  <div class="toggle-track"></div><div class="toggle-thumb"></div>
                </label>
              </div>
              <div class="toggle-row">
                <div class="toggle-row-info"><h4>Real-time Alerts</h4><p>Notify me of emotional spikes</p></div>
                <label class="toggle" aria-label="Real-time alerts toggle">
                  <input type="checkbox" id="alertsToggle" checked/>
                  <div class="toggle-track"></div><div class="toggle-thumb"></div>
                </label>
              </div>
            </div>
            <button class="submit-btn" id="addChildSubmit" type="button">✨ Save Child Profile</button>
          </div>
        </div>
      </article>

      <!-- ══ NEWS ══ -->
      <article class="page" id="newsPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info flex-grow-1">
              <span class="label">Curated Resources</span>
              <h2 class="page-hdr-title gradient-text">Pulse Insights</h2>
            </div>
          </div>

          <div class="search-container mb-4">
            <input type="text" id="searchInput" placeholder="Search news, topics, UNICEF insights…"/>
          </div>
          <div id="resultsContainer"></div>

          <div class="news-hero mb-4" id="newsHero">
            <div class="news-hero-content">
              <span class="chip chip-coral mb-3">🔥 Daily Deep Dive</span>
              <h2 style="font-family:var(--fh);font-size:clamp(18px,4vw,24px);font-weight:800;margin-bottom:10px;line-height:1.3">Understanding <span class="gradient-text">Frustration</span> Peaks in Children</h2>
              <p style="font-size:13px;color:var(--muted);margin-bottom:18px;line-height:1.7">New neurological data suggests late-afternoon emotional spikes correlate with sensory saturation and low blood sugar. A 15-minute outdoor break can reduce frustration by up to 40%.</p>
              <div class="d-flex gap-3 align-items-center flex-wrap">
                <button class="btn btn-primary" onclick="openArticleModal(1)">Read Full Analysis →</button>
                <span style="font-size:12px;color:var(--muted)">5 min read</span>
              </div>
            </div>
            <div class="news-hero-img">
              <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuD7OWklqTnAc9Y42CKyz71NLS0GVq6HU9CzYmBd90shV_Bhp4Ej_LD45juxm7-HK06HkqFTegKxdefagnOkZO1TcOoVy_EPyV26-Nr7KoPFcbZnbF8_QQJHeF0y6-8AwbsdKLNRUH0DwZhjDiUBxM7kRzXGwLL8Ws4dH47rAbUAIy3qkRcTgRK6pqd-FKsrbYKF6AIA144tyjLFFP1movnEzy0AhQC-6b-41efqi8tZnhFkriVZbPaKtf07jB45MRGoNlFDkAxX3Ds"
                alt="Child playing outdoors" loading="lazy"/>
            </div>
          </div>

          <div class="filter-row mb-3" role="group" aria-label="News category filter">
            <button class="filter-pill active" data-cat="All">All Insights</button>
            <button class="filter-pill" data-cat="Psychology">Psychology</button>
            <button class="filter-pill" data-cat="Health">Health</button>
            <button class="filter-pill" data-cat="Education">Education</button>
            <button class="filter-pill" data-cat="Research">Research</button>
          </div>
          <div class="news-grid" id="newsGrid" aria-live="polite"></div>
        </div>
      </article>

      <!-- ══ REPORTS ══ -->
      <article class="page" id="reportsPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info flex-grow-1">
              <span class="label">Intelligence Archive</span>
              <h2 class="page-hdr-title">PDF <span class="gradient-text">Reports</span></h2>
            </div>
            <button class="btn btn-primary" id="generateReportBtn">
              <span class="material-symbols-outlined" style="font-size:16px">add_chart</span>
              <span class="d-none d-sm-inline">Generate New</span>
            </button>
          </div>

          <div class="report-preview mb-4">
            <div class="report-preview-header">
              <div>
                <div class="report-logo">🧠 Sentiment Hub</div>
                <div style="font-size:12px;color:rgba(26,11,46,0.45);margin-top:3px">Weekly Report — Oct 1–7, 2024</div>
              </div>
              <div class="text-end">
                <div style="font-family:var(--fh);font-size:20px;font-weight:800;color:#1A0B2E">3 Children</div>
                <div style="font-size:11px;color:rgba(26,11,46,0.45)">All profiles included</div>
              </div>
            </div>
            <div class="report-placeholder">📊 Emotion trend visualization preview</div>
            <div class="row g-3">
              <div class="col-6 col-sm-3 text-center"><div class="rms-val">84</div><div class="rms-lbl">Balance Score</div></div>
              <div class="col-6 col-sm-3 text-center"><div class="rms-val">92%</div><div class="rms-lbl">Joy Index</div></div>
              <div class="col-6 col-sm-3 text-center"><div class="rms-val">18%</div><div class="rms-lbl">Stress Level</div></div>
              <div class="col-6 col-sm-3 text-center"><div class="rms-val">+12%</div><div class="rms-lbl">vs Prev. Week</div></div>
            </div>
          </div>

          <div class="gen-progress" id="genProgress">
            <div class="d-flex align-items-center gap-3">
              <span style="font-size:20px">⚙️</span>
              <div>
                <div style="font-size:14px;font-weight:600">Generating Report…</div>
                <div style="font-size:12px;color:var(--muted)" id="genStatus">Analyzing emotional data…</div>
              </div>
            </div>
            <div class="gen-bar-track mt-2"><div class="gen-bar-fill" id="genBarFill"></div></div>
          </div>

          <h3 style="font-family:var(--fh);font-size:16px;font-weight:700;margin-bottom:12px">Generated Reports</h3>
          <div class="report-list" id="reportList" aria-live="polite"></div>
        </div>
      </article>

      <!-- ══ NOTIFICATIONS ══ -->
      <article class="page" id="notificationsPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info flex-grow-1">
              <span class="label">Activity Feed</span>
              <h2 class="page-hdr-title gradient-text">Notifications</h2>
            </div>
            <button class="btn btn-ghost btn-sm" id="markAllReadBtn">Mark all read</button>
          </div>
          <div id="notifList" aria-live="polite"></div>
        </div>
      </article>

      <!-- ══ PROFILE ══ -->
      <article class="page" id="profilePage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info">
              <span class="label">Account</span>
              <h2 class="page-hdr-title">Parent Profile</h2>
            </div>
          </div>

          <div class="profile-hero mb-4">
            <div class="profile-avatar">
              <img src="" alt="Profile photo" id="profileAvatar" width="90" height="90"/>
              <div class="profile-verified">✓</div>
            </div>
            <div class="profile-info">
              <span class="chip chip-cyan mb-2">Premium Plan</span>
              <div class="profile-name" id="profileName">Alex Mercer</div>
              <div class="profile-role">Managing Director of Analytics · Member since <span id="profileMemberSince">2023</span></div>
              <div style="font-size:12px;color:var(--muted);margin-top:4px" id="profileEmail"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="9efff2fbe6b0f3fbecfdfbecdeeeecf7edf3b0f7f1">[email&#160;protected]</a></div>
              <div class="profile-stat-row" aria-label="Profile statistics">
                <div class="psi"><div class="psi-val" id="profileChildCount">3</div><div class="psi-lbl">Children</div></div>
                <div class="psi"><div class="psi-val">247</div><div class="psi-lbl">Reports</div></div>
                <div class="psi"><div class="psi-val">84%</div><div class="psi-lbl">Avg Score</div></div>
              </div>
            </div>
            <button class="btn btn-primary flex-shrink-0 align-self-start" id="editProfileBtn" style="white-space:nowrap">
              <span class="material-symbols-outlined" style="font-size:16px">edit</span> Edit Profile
            </button>
          </div>

          <div class="row g-3">
            <div class="col-12 col-lg-7">
              <h3 style="font-family:var(--fh);font-size:16px;font-weight:700;margin-bottom:12px">Account Information</h3>
              <div class="editable-field" onclick="document.getElementById('editProfileBtn').click()">
                <div><div class="editable-lbl">Full Name</div><div class="editable-val" id="profileName2">Alex Mercer</div></div>
                <span class="material-symbols-outlined edit-icon">edit</span>
              </div>
              <div class="editable-field" onclick="document.getElementById('editProfileBtn').click()">
                <div><div class="editable-lbl">Email</div><div class="editable-val" id="profileEmail2"><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="9efff2fbe6b0f3fbecfdfbecdeeeecf7edf3b0f7f1">[email&#160;protected]</a></div></div>
                <span class="material-symbols-outlined edit-icon">edit</span>
              </div>
              <div class="editable-field" onclick="document.getElementById('editProfileBtn').click()">
                <div><div class="editable-lbl">Phone</div><div class="editable-val" id="profilePhone">+1 (555) 987-6543</div></div>
                <span class="material-symbols-outlined edit-icon">edit</span>
              </div>
              <div class="editable-field" onclick="document.getElementById('editProfileBtn').click()">
                <div><div class="editable-lbl">Location</div><div class="editable-val" id="profileLocation">San Francisco, CA</div></div>
                <span class="material-symbols-outlined edit-icon">edit</span>
              </div>
              <h3 style="font-family:var(--fh);font-size:16px;font-weight:700;margin:18px 0 10px">Subscription</h3>
              <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <div style="font-size:14px;font-weight:700" id="profilePlan">Family Intelligence Plus</div>
                    <div style="font-size:12px;color:var(--muted);margin-top:2px">Next billing: Oct 12, 2024 — $14.99/mo</div>
                  </div>
                  <button class="btn btn-ghost btn-sm" onclick="showToast('Opening billing portal…','info')">Manage</button>
                </div>
              </div>
              <button class="btn btn-danger w-100 mt-3 sign-out-btn">
                <span class="material-symbols-outlined" style="font-size:16px">logout</span> Sign Out
              </button>
            </div>
            <div class="col-12 col-lg-5">
              <h3 style="font-family:var(--fh);font-size:16px;font-weight:700;margin-bottom:12px">Family Profiles</h3>
              <div id="profileKidsList"></div>
              <button class="btn btn-ghost w-100 mt-2" onclick="showPage('add-child')">
                <span class="material-symbols-outlined" style="font-size:16px">person_add</span> Add Child Profile
              </button>
            </div>
          </div>
        </div>
      </article>

      <!-- ══ SETTINGS ══ -->
      <article class="page" id="settingsPage">
        <div class="page-inner">
          <div class="page-hdr">
            <button class="back-btn" onclick="showPage('dashboard')"><span class="material-symbols-outlined">arrow_back</span></button>
            <div class="page-hdr-info">
              <span class="label">Preferences</span>
              <h2 class="page-hdr-title">Settings</h2>
            </div>
          </div>

          <div class="settings-section mb-3">
            <h3 class="settings-title">
              <div class="settings-icon" style="background:rgba(105,218,255,0.1)"><span class="material-symbols-outlined" style="color:var(--cyan)">security</span></div>
              Account &amp; Security
            </h3>
            <div class="setting-row">
              <div class="setting-info"><h4>Email Address</h4><p><a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="ea8b868f92c4878f98898f98aa9a98839987c48385">[email&#160;protected]</a></p></div>
              <button class="btn btn-ghost btn-sm" onclick="showToast('Opening email change…','info')">Change</button>
            </div>
            <div class="setting-row">
              <div class="setting-info"><h4>Password</h4><p>Last changed 3 months ago</p></div>
              <button class="btn btn-ghost btn-sm" id="changePasswordBtn">Update</button>
            </div>
            <div class="setting-row">
              <div class="setting-info"><h4>Two-Factor Authentication</h4><p>Add an extra layer of security</p></div>
              <label class="toggle"><input type="checkbox" id="setting2FA" checked/><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div class="setting-row">
              <div class="setting-info"><h4>Login Notifications</h4><p>Alert on new device logins</p></div>
              <label class="toggle"><input type="checkbox" id="settingLoginN" checked/><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
          </div>

          <div class="settings-section mb-3">
            <h3 class="settings-title">
              <div class="settings-icon" style="background:rgba(166,140,255,0.1)"><span class="material-symbols-outlined" style="color:var(--violet)">palette</span></div>
              Visual Style
            </h3>
            <div class="theme-btns">
              <button class="theme-btn" id="lightModeBtn"><span class="material-symbols-outlined">light_mode</span> Light Mode</button>
              <button class="theme-btn active" id="darkModeBtn"><span class="material-symbols-outlined" style="color:var(--cyan)">dark_mode</span> Dark Mode</button>
            </div>
          </div>

          <div class="settings-section mb-3">
            <h3 class="settings-title">
              <div class="settings-icon" style="background:rgba(255,209,102,0.1)"><span class="material-symbols-outlined" style="color:var(--gold)">notifications</span></div>
              Notifications
            </h3>
            <div class="setting-row">
              <div class="setting-info"><h4>Push Notifications</h4><p>Real-time emotional alerts</p></div>
              <label class="toggle"><input type="checkbox" id="settingPush" checked/><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div class="setting-row">
              <div class="setting-info"><h4>Email Reports</h4><p>Weekly summaries to your inbox</p></div>
              <label class="toggle"><input type="checkbox" id="settingEmail"/><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div class="setting-row">
              <div class="setting-info"><h4>Quiet Hours</h4><p>Mute notifications 22:00–07:00</p></div>
              <label class="toggle"><input type="checkbox" id="settingQuiet" checked/><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
          </div>

          <div class="settings-section mb-3">
            <h3 class="settings-title">
              <div class="settings-icon" style="background:rgba(78,205,196,0.1)"><span class="material-symbols-outlined" style="color:var(--mint)">shield_lock</span></div>
              Privacy
            </h3>
            <div class="setting-row">
              <div class="setting-info"><h4>Share Data with Teachers</h4><p>Teachers can view emotional reports</p></div>
              <label class="toggle"><input type="checkbox" id="settingShare" checked/><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div class="setting-row">
              <div class="setting-info"><h4>Anonymous Analytics</h4><p>Help improve the platform</p></div>
              <label class="toggle"><input type="checkbox" id="settingAnaly" checked/><div class="toggle-track"></div><div class="toggle-thumb"></div></label>
            </div>
            <div class="setting-row">
              <div class="setting-info"><h4>Data Retention</h4><p>How long we keep your data</p></div>
              <select class="form-input" id="settingRetention" style="width:auto;padding:6px 12px;font-size:12px">
                <option>12 months</option><option>6 months</option><option>3 months</option>
              </select>
            </div>
          </div>

          <div class="d-flex gap-2 flex-wrap">
            <button id="sh-replay-btn" onclick="Tour.replay()">
              <span class="material-symbols-outlined" style="font-size:16px">help</span> Replay Tutorial
            </button>
            <button class="btn btn-ghost" onclick="showConfirm('Reset App Data?','This will reset all data to defaults.',()=>{DB.reset();location.reload();})">
              <span class="material-symbols-outlined" style="font-size:16px">restart_alt</span> Reset Data
            </button>
            <button class="btn btn-danger sign-out-btn">
              <span class="material-symbols-outlined" style="font-size:16px">logout</span> Sign Out
            </button>
          </div>
        </div>
      </article>

    </main>
  </div><!-- .main-content -->

  <!-- ─── MOBILE BOTTOM NAVIGATION ─── -->
  <nav class="mobile-bottom-nav" aria-label="Mobile primary navigation">
    <button class="mbn-btn active" data-mbn-page="dashboard" aria-label="Dashboard">
      <span class="material-symbols-outlined">grid_view</span>
      Dashboard
    </button>
    <button class="mbn-btn" data-mbn-page="moodmap" aria-label="Mood Map">
      <span class="material-symbols-outlined">explore</span>
      Mood Map
    </button>
    <button class="mbn-btn" data-mbn-page="insights" aria-label="Insights">
      <span class="material-symbols-outlined">psychology</span>
      Insights
    </button>
    <button class="mbn-btn" data-mbn-page="manage-children" aria-label="Children">
      <span class="material-symbols-outlined">groups</span>
      Children
    </button>
    <button class="mbn-btn" data-mbn-page="profile" aria-label="Profile">
      <span class="material-symbols-outlined">person</span>
      Profile
    </button>
  </nav>

</div><!-- .app-layout -->

<!-- Bootstrap 5 JS -->
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- App Scripts -->
<script src="data.js"></script>
<script src="app.js"></script>
<script src="bgthreejs.js"></script>
<script src="search-integration.js"></script>
<script src="script.js"></script>
<script src="guide.js"></script>

<!-- THREE.JS ANIMATED BACKGROUND -->
<script>
(function () {
  const canvas = document.getElementById('bg-three');
  if (!canvas || typeof THREE === 'undefined') return;
  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: false });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
  renderer.setSize(window.innerWidth, window.innerHeight);
  const scene  = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
  camera.position.z = 5;
  const N = window.innerWidth < 768 ? 400 : 900;
  const pos = new Float32Array(N * 3);
  for (let i = 0; i < N; i++) {
    pos[i*3]   = (Math.random()-0.5)*20;
    pos[i*3+1] = (Math.random()-0.5)*20;
    pos[i*3+2] = (Math.random()-0.5)*12;
  }
  const geo = new THREE.BufferGeometry();
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  const mat = new THREE.PointsMaterial({ color:0x8860ff, size:0.045, transparent:true, opacity:0.65 });
  const particles = new THREE.Points(geo, mat);
  scene.add(particles);
  const N2 = window.innerWidth < 768 ? 150 : 350;
  const pos2 = new Float32Array(N2 * 3);
  for (let i = 0; i < N2; i++) {
    pos2[i*3]   = (Math.random()-0.5)*14;
    pos2[i*3+1] = (Math.random()-0.5)*14;
    pos2[i*3+2] = (Math.random()-0.5)*8;
  }
  const geo2 = new THREE.BufferGeometry();
  geo2.setAttribute('position', new THREE.BufferAttribute(pos2, 3));
  const mat2 = new THREE.PointsMaterial({ color:0x69daff, size:0.025, transparent:true, opacity:0.35 });
  const particles2 = new THREE.Points(geo2, mat2);
  scene.add(particles2);
  function animate() {
    requestAnimationFrame(animate);
    particles.rotation.y  += 0.0003;
    particles2.rotation.y -= 0.0002;
    renderer.render(scene, camera);
  }
  animate();
  window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
  });
})();
</script>

<script>
/* ═══════════════════════════════ UX IMPROVEMENTS ════════════════════════════ */
(function () {

  /* ── Enhanced Toast ─────────────────────────────────────────────────── */
  const TOAST_ICONS = { success:'✅', error:'❌', info:'💡', warning:'⚠️' };
  const wrap = document.getElementById('uxToastWrap');
  const _origToast = window.showToast;
  window.showToast = function(msg, type='info') {
    if (!wrap) { _origToast && _origToast(msg, type); return; }
    const t = document.createElement('div');
    t.className = `ux-toast ${type}`;
    t.innerHTML = `<span class="ux-toast-icon">${TOAST_ICONS[type]||'💡'}</span><div class="ux-toast-body"><div class="ux-toast-msg">${msg}</div></div><div class="ux-toast-bar"></div>`;
    wrap.appendChild(t);
    setTimeout(() => { t.classList.add('removing'); t.addEventListener('animationend', () => t.remove(), {once:true}); }, 3100);
  };

  /* ── News Hero: hide while searching ───────────────────────────────── */
  const searchInput = document.getElementById('searchInput');
  const newsHero    = document.getElementById('newsHero');
  const filterRow   = document.querySelector('.filter-row');

  if (searchInput && newsHero) {
    searchInput.addEventListener('input', () => {
      const hasQuery = searchInput.value.trim().length > 0;
      newsHero.classList.toggle('hidden', hasQuery);
      // Also collapse the filter pills so results get more breathing room
      if (filterRow) filterRow.style.display = hasQuery ? 'none' : '';
    });
    // Restore on clear (e.g. clicking × or pressing Escape inside input)
    searchInput.addEventListener('search', () => {
      newsHero.classList.remove('hidden');
      if (filterRow) filterRow.style.display = '';
    });
    // Restore when the News page is re-entered
    document.querySelectorAll('.nav-item[data-page]').forEach(btn => {
      btn.addEventListener('click', () => {
        if (btn.dataset.page !== 'news') return;
        searchInput.value = '';
        newsHero.classList.remove('hidden');
        if (filterRow) filterRow.style.display = '';
      });
    });
  }

  /* ── Notification Drawer ────────────────────────────────────────────── */
  const drawer   = document.getElementById('notifDrawer');
  const backdrop = document.getElementById('notifDrawerBackdrop');
  const notifBtn = document.getElementById('notifTopBtn');
  const closeBtn = document.getElementById('closeNotifDrawer');
  const ndMark   = document.getElementById('ndMarkAllBtn');

  window.closeNotifDrawer = function() {
    drawer && drawer.classList.remove('open');
    backdrop && backdrop.classList.remove('open');
    document.body.style.overflow = '';
  };

  notifBtn && notifBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    drawer.classList.add('open');
    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
  });
  closeBtn && closeBtn.addEventListener('click', closeNotifDrawer);
  backdrop && backdrop.addEventListener('click', closeNotifDrawer);

  ndMark && ndMark.addEventListener('click', () => {
    document.querySelectorAll('.nd-item.unread').forEach(el => {
      el.classList.remove('unread');
      el.querySelector('.nd-dot')?.remove();
    });
    const dot = document.getElementById('notifDot');
    const badge = document.getElementById('navNotifBadge');
    if (dot) dot.style.display = 'none';
    if (badge) badge.textContent = '0';
    showToast('All notifications marked as read', 'success');
  });

  /* ── Sidebar Collapse ───────────────────────────────────────────────── */
  const sidebar     = document.getElementById('sidebar');
  const collapseBtn = document.getElementById('sidebarCollapseBtn');
  let collapsed = false;
  collapseBtn && collapseBtn.addEventListener('click', () => {
    collapsed = !collapsed;
    sidebar && sidebar.classList.toggle('collapsed', collapsed);
  });

  /* ── Child Quick-Switcher ───────────────────────────────────────────── */
  const switcher = document.getElementById('childSwitcher');
  const dropdown = document.getElementById('childDropdown');
  const csAvatar = document.getElementById('csSwitcherAvatar');
  const csName   = document.getElementById('csSwitcherName');

  switcher && switcher.addEventListener('click', (e) => {
    e.stopPropagation();
    const open = dropdown.classList.toggle('open');
    switcher.classList.toggle('open', open);
  });

  document.querySelectorAll('.child-dropdown-item[data-child]').forEach(item => {
    item.addEventListener('click', (e) => {
      e.stopPropagation();
      const child = item.dataset.child;
      const emoji = item.dataset.emoji;
      if (!child) return;
      document.querySelectorAll('.child-dropdown-item[data-child]').forEach(i => i.classList.remove('active'));
      item.classList.add('active');
      if (csAvatar) csAvatar.textContent = emoji;
      if (csName)   csName.textContent   = child;
      dropdown.classList.remove('open');
      switcher.classList.remove('open');
      showToast(`Switched to ${emoji} ${child}`, 'info');
    });
  });

  document.addEventListener('click', () => {
    dropdown && dropdown.classList.remove('open');
    switcher && switcher.classList.remove('open');
  });

  /* ── Mobile Bottom Navigation ───────────────────────────────────────── */
  function syncMobileNav(page) {
    document.querySelectorAll('.mbn-btn').forEach(b => b.classList.toggle('active', b.dataset.mbnPage === page));
  }
  function syncFab(page) {
    const fab = document.getElementById('quickLogFab');
    if (fab) fab.classList.toggle('visible', page === 'dashboard');
  }

  document.querySelectorAll('.mbn-btn[data-mbn-page]').forEach(btn => {
    btn.addEventListener('click', () => {
      const page = btn.dataset.mbnPage;
      if (typeof showPage === 'function') showPage(page);
      syncMobileNav(page);
      syncFab(page);
    });
  });

  document.querySelectorAll('.nav-item[data-page]').forEach(btn => {
    btn.addEventListener('click', () => { syncMobileNav(btn.dataset.page); syncFab(btn.dataset.page); });
  });

  /* ── Floating Action Button ─────────────────────────────────────────── */
  const fab = document.getElementById('quickLogFab');
  const qlModal = document.getElementById('quickLogModal');
  const closeQl = document.getElementById('closeQuickLog');
  const qlSubmit = document.getElementById('qlSubmitBtn');

  fab && fab.addEventListener('click', () => qlModal && qlModal.classList.add('active'));
  closeQl && closeQl.addEventListener('click', () => qlModal && qlModal.classList.remove('active'));
  qlModal && qlModal.addEventListener('click', (e) => { if (e.target === qlModal) qlModal.classList.remove('active'); });

  document.querySelectorAll('.ql-mood-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.ql-mood-btn').forEach(b => b.classList.remove('selected'));
      btn.classList.add('selected');
    });
  });

  qlSubmit && qlSubmit.addEventListener('click', () => {
    const child = document.getElementById('qlChildSelect')?.value || 'Child';
    const mood  = document.querySelector('.ql-mood-btn.selected')?.dataset.mood || 'happy';
    qlModal && qlModal.classList.remove('active');
    showToast(`Logged ${mood} mood for ${child}! 📝`, 'success');
  });

  /* ── Keyboard Shortcuts ─────────────────────────────────────────────── */
  document.addEventListener('keydown', (e) => {
    if (e.target.matches('input, textarea, select')) return;
    if (e.key === 'Escape') {
      closeNotifDrawer();
      document.querySelectorAll('.modal-overlay.active').forEach(m => m.classList.remove('active'));
    }
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      e.preventDefault();
      if (typeof showPage === 'function') showPage('news');
    }
  });

})();
</script>

<script>
/* ═══════════════════════════════ UX IMPROVEMENTS — WAVE 2 ═══════════════════ */
(function () {

  /* ── Navigation Progress Bar ─────────────────────────────────────────── */
  const navBar = document.getElementById('navProgress');
  function showNavProgress() {
    if (!navBar) return;
    navBar.style.width = '0%';
    navBar.classList.add('active');
    requestAnimationFrame(() => {
      navBar.style.transition = 'width .3s ease';
      navBar.style.width = '70%';
    });
  }
  function finishNavProgress() {
    if (!navBar) return;
    navBar.style.width = '100%';
    setTimeout(() => {
      navBar.style.transition = 'opacity .3s';
      navBar.classList.remove('active');
      navBar.style.width = '0%';
    }, 300);
  }

  // Hook into nav clicks
  document.querySelectorAll('.nav-item[data-page], .mbn-btn[data-mbn-page], .back-btn').forEach(el => {
    el.addEventListener('click', () => { showNavProgress(); setTimeout(finishNavProgress, 350); });
  });

  /* ── Scroll-to-Top Button ────────────────────────────────────────────── */
  const scrollBtn = document.getElementById('scrollTopBtn');
  const mainEl    = document.getElementById('main');
  const scrollTarget = mainEl || window;

  if (mainEl) {
    mainEl.addEventListener('scroll', () => {
      const scrolled = mainEl.scrollTop > 280;
      scrollBtn && scrollBtn.classList.toggle('visible', scrolled);
    }, { passive: true });
  }
  scrollBtn && scrollBtn.addEventListener('click', () => {
    (mainEl || document.documentElement).scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* ── Skeleton Loading on Page Switch ─────────────────────────────────── */
  function injectSkeletons(pageId) {
    const skels = {
      'dashboardPage': () => `
        <div class="row g-3 mb-4">
          ${[1,2,3,4].map(() => `<div class="col-6 col-xl-3"><div class="skeleton skel-stat"></div></div>`).join('')}
        </div>
        <div class="row g-3 mb-4">
          <div class="col-12 col-lg-4"><div class="skeleton skel-card"></div></div>
          <div class="col-12 col-lg-8"><div class="skeleton skel-card"></div></div>
        </div>
        <div class="row g-3">
          ${[1,2,3].map(() => `<div class="col-12 col-md-4"><div class="skeleton skel-news"></div></div>`).join('')}
        </div>`,
      'newsPage': () => `
        <div class="skeleton skel-card mb-4"></div>
        <div class="row g-3">
          ${[1,2,3,4,5,6].map(() => `<div class="col-12 col-sm-6 col-lg-4"><div class="skeleton skel-news"></div></div>`).join('')}
        </div>`,
      'manageChildrenPage': () => `
        <div class="row g-3">
          ${[1,2,3].map(() => `<div class="col-12 col-sm-6 col-lg-4"><div class="skeleton" style="height:180px;border-radius:16px"></div></div>`).join('')}
        </div>`
    };
    const page = document.getElementById(pageId);
    if (!page || !skels[pageId]) return;
    const inner = page.querySelector('.page-inner');
    if (!inner) return;
    const skel = document.createElement('div');
    skel.id = `skel-${pageId}`;
    skel.innerHTML = skels[pageId]();
    skel.style.cssText = 'position:absolute;inset:0;padding:inherit;z-index:5;pointer-events:none;';
    inner.style.position = 'relative';
    inner.appendChild(skel);
    // Auto-remove after realistic delay
    setTimeout(() => skel.remove(), 800);
  }

  // Patch showPage to show skeletons
  const _sp2 = window.showPage;
  if (typeof _sp2 === 'function') {
    window.showPage = function(page) {
      const pageMap = { dashboard:'dashboardPage', news:'newsPage', 'manage-children':'manageChildrenPage' };
      if (pageMap[page]) injectSkeletons(pageMap[page]);
      _sp2(page);
    };
  }

  /* ── Command Palette ─────────────────────────────────────────────────── */
  const cmdBackdrop = document.getElementById('cmdBackdrop');
  const cmdPalette  = document.getElementById('cmdPalette');
  const cmdInput    = document.getElementById('cmdInput');
  const cmdResults  = document.getElementById('cmdResults');

  const CMD_ITEMS = [
    { section: 'Navigate', items: [
      { icon: '📊', label: 'Dashboard',        action: () => showPage('dashboard'),        kbd: 'G D' },
      { icon: '🗺️',  label: 'Mood Map',         action: () => showPage('moodmap') },
      { icon: '🧠', label: 'Deep Insights',    action: () => showPage('insights') },
      { icon: '👨‍👩‍👧', label: 'Manage Children',  action: () => showPage('manage-children') },
      { icon: '➕', label: 'Add Child',        action: () => showPage('add-child') },
      { icon: '📰', label: 'News & Insights',  action: () => showPage('news') },
      { icon: '📄', label: 'PDF Reports',      action: () => showPage('reports') },
      { icon: '🔔', label: 'Notifications',    action: () => showPage('notifications') },
      { icon: '👤', label: 'Profile',          action: () => showPage('profile') },
      { icon: '⚙️', label: 'Settings',         action: () => showPage('settings') },
    ]},
    { section: 'Quick Actions', items: [
      { icon: '✏️', label: 'Quick Mood Log',    action: () => document.getElementById('quickLogModal')?.classList.add('active'), kbd: 'L' },
      { icon: '🔔', label: 'Open Notifications', action: () => { document.getElementById('notifDrawer')?.classList.add('open'); document.getElementById('notifDrawerBackdrop')?.classList.add('open'); } },
      { icon: '🌙', label: 'Toggle Dark/Light Mode', action: () => document.getElementById('themeToggleBtn')?.click() },
      { icon: '📊', label: 'Generate Report',   action: () => { showPage('reports'); setTimeout(() => document.getElementById('generateReportBtn')?.click(), 400); } },
    ]},
    { section: 'Children', items: [
      { icon: '🧒', label: 'Switch to Leo',    action: () => { document.querySelector('.child-dropdown-item[data-child="Leo"]')?.click(); } },
      { icon: '👧', label: 'Switch to Sophia', action: () => { document.querySelector('.child-dropdown-item[data-child="Sophia"]')?.click(); } },
      { icon: '🌱', label: 'Switch to Ava',    action: () => { document.querySelector('.child-dropdown-item[data-child="Ava"]')?.click(); } },
    ]},
  ];

  let cmdFocusIndex = -1;
  let visibleItems  = [];

  function renderCmdResults(query) {
    query = (query || '').toLowerCase().trim();
    visibleItems = [];
    let html = '';

    CMD_ITEMS.forEach(({ section, items }) => {
      const filtered = query
        ? items.filter(i => i.label.toLowerCase().includes(query))
        : items;
      if (!filtered.length) return;
      html += `<div class="cmd-section-label">${section}</div>`;
      filtered.forEach((item, i) => {
        const idx = visibleItems.length;
        visibleItems.push(item);
        html += `<div class="cmd-item" data-idx="${idx}" tabindex="-1">
          <span class="cmd-icon">${item.icon}</span>
          <span class="cmd-label">${item.label}</span>
          ${item.kbd ? `<span class="cmd-kbd">${item.kbd}</span>` : ''}
        </div>`;
      });
    });

    if (!html) html = `<div class="cmd-empty">No results for "<strong>${query}</strong>"</div>`;
    cmdResults.innerHTML = html;
    cmdFocusIndex = -1;

    cmdResults.querySelectorAll('.cmd-item').forEach(el => {
      el.addEventListener('click', () => {
        const idx = +el.dataset.idx;
        closeCmdPalette();
        visibleItems[idx]?.action();
      });
      el.addEventListener('mouseenter', () => {
        cmdResults.querySelectorAll('.cmd-item').forEach(e => e.classList.remove('focused'));
        el.classList.add('focused');
        cmdFocusIndex = +el.dataset.idx;
      });
    });
  }

  function openCmdPalette() {
    cmdBackdrop.classList.add('open');
    cmdPalette.classList.add('open');
    cmdInput.value = '';
    renderCmdResults('');
    setTimeout(() => cmdInput.focus(), 50);
  }
  function closeCmdPalette() {
    cmdBackdrop.classList.remove('open');
    cmdPalette.classList.remove('open');
  }

  // Ctrl/Cmd+K
  document.addEventListener('keydown', (e) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
      e.preventDefault();
      cmdPalette.classList.contains('open') ? closeCmdPalette() : openCmdPalette();
    }
    if (!cmdPalette.classList.contains('open')) return;
    if (e.key === 'Escape') { e.preventDefault(); closeCmdPalette(); }
    if (e.key === 'ArrowDown') {
      e.preventDefault();
      const items = cmdResults.querySelectorAll('.cmd-item');
      items.forEach(i => i.classList.remove('focused'));
      cmdFocusIndex = Math.min(cmdFocusIndex + 1, visibleItems.length - 1);
      items[cmdFocusIndex]?.classList.add('focused');
      items[cmdFocusIndex]?.scrollIntoView({ block: 'nearest' });
    }
    if (e.key === 'ArrowUp') {
      e.preventDefault();
      const items = cmdResults.querySelectorAll('.cmd-item');
      items.forEach(i => i.classList.remove('focused'));
      cmdFocusIndex = Math.max(cmdFocusIndex - 1, 0);
      items[cmdFocusIndex]?.classList.add('focused');
      items[cmdFocusIndex]?.scrollIntoView({ block: 'nearest' });
    }
    if (e.key === 'Enter' && cmdFocusIndex >= 0) {
      closeCmdPalette();
      visibleItems[cmdFocusIndex]?.action();
    }
  });

  cmdInput && cmdInput.addEventListener('input', () => renderCmdResults(cmdInput.value));
  cmdBackdrop && cmdBackdrop.addEventListener('click', closeCmdPalette);

  /* ── Swipe-Back Gesture (mobile) ────────────────────────────────────── */
  const swipeHint = document.getElementById('swipeHint');
  let touchStartX = 0;
  let touchStartY = 0;

  document.addEventListener('touchstart', (e) => {
    touchStartX = e.touches[0].clientX;
    touchStartY = e.touches[0].clientY;
    if (touchStartX < 30 && swipeHint) swipeHint.classList.add('show');
  }, { passive: true });

  document.addEventListener('touchend', (e) => {
    swipeHint && swipeHint.classList.remove('show');
    const dx = e.changedTouches[0].clientX - touchStartX;
    const dy = Math.abs(e.changedTouches[0].clientY - touchStartY);
    if (touchStartX < 40 && dx > 60 && dy < 80) {
      // Swipe right from edge = go back
      const backBtn = document.querySelector('.page.active .back-btn');
      if (backBtn) {
        backBtn.click();
        showToast('Navigated back', 'info');
      }
    }
  }, { passive: true });

  /* ── Letter shortcuts ─────────────────────────────────────────────────── */
  document.addEventListener('keydown', (e) => {
    if (e.target.matches('input, textarea, select')) return;
    if (e.metaKey || e.ctrlKey || e.altKey) return;
    if (cmdPalette.classList.contains('open')) return;
    const shortcuts = {
      'd': () => showPage && showPage('dashboard'),
      'm': () => showPage && showPage('moodmap'),
      'i': () => showPage && showPage('insights'),
      'n': () => showPage && showPage('notifications'),
      'r': () => showPage && showPage('reports'),
      'l': () => document.getElementById('quickLogModal')?.classList.add('active'),
      '?': openCmdPalette,
    };
    shortcuts[e.key]?.();
  });

  /* ── Expose command palette to existing keyboard handler ────────────── */
  window.openCmdPalette = openCmdPalette;

})();
</script>