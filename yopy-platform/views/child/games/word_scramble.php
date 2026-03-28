<?php
// views/child/games/word_scramble.php  — Egyptian Tomb Edition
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
<title>YOPY — Tomb of the Lost Words</title>
<link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400;600;700&family=IM+Fell+English:ital@0;1&family=MedievalSharp&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/TextPlugin.min.js"></script>
<style>
:root {
    --gold:     #D4A017;
    --gold-l:   #F5C842;
    --gold-d:   #9A7010;
    --sand:     #E8D5A3;
    --sand-d:   #C4A96A;
    --obsidian: #0D0A05;
    --tomb:     #1A1208;
    --stone:    #2C2010;
    --hieroglyph:#3D2E10;
    --blood:    #8B1A1A;
    --turquoise:#2A8C7E;
    --lapis:    #1F3A6E;
    --crimson:  #C0392B;
    --papyrus:  #F2E4C4;
    --glow:     0 0 20px rgba(212,160,23,.6), 0 0 60px rgba(212,160,23,.2);
    --glow-red: 0 0 20px rgba(192,57,43,.8), 0 0 60px rgba(192,57,43,.3);
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; opacity: 1; }

body {
    font-family: 'Cinzel', serif;
    background: var(--obsidian);
    min-height: 100vh;
    overflow-x: hidden;
    cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20'%3E%3Cpolygon points='0,0 0,16 5,11 8,18 10,17 7,10 13,10' fill='%23D4A017' stroke='%23000' stroke-width='1'/%3E%3C/svg%3E") 0 0, auto;
}

/* ─── Sand-grain noise overlay ─── */
body::before {
    content: '';
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.08'/%3E%3C/svg%3E");
    opacity: .35;
    mix-blend-mode: overlay;
}

/* ─── Animated torch background ─── */
.torch-bg {
    position: fixed; inset: 0; z-index: 0; pointer-events: none;
    background:
        radial-gradient(ellipse 40% 60% at 0% 50%, rgba(212,160,23,.07) 0%, transparent 60%),
        radial-gradient(ellipse 40% 60% at 100% 50%, rgba(212,160,23,.07) 0%, transparent 60%),
        radial-gradient(ellipse 80% 40% at 50% 100%, rgba(139,26,26,.15) 0%, transparent 50%),
        linear-gradient(180deg, #0D0A05 0%, #1A1208 40%, #120D04 100%);
    animation: torchFlicker 4s ease-in-out infinite alternate;
}
@keyframes torchFlicker {
    0%   { opacity: 1; }
    50%  { opacity: .92; }
    100% { opacity: .98; }
}

/* ─── Hieroglyph border strips ─── */
.hiero-strip {
    position: fixed; top: 0; bottom: 0; width: 54px;
    background: var(--hieroglyph);
    border-right: 2px solid var(--gold-d);
    z-index: 1; pointer-events: none;
    display: flex; flex-direction: column; align-items: center;
    justify-content: space-around; padding: 8px 0;
    font-size: 22px; color: var(--gold-d); opacity: .6;
    overflow: hidden;
}
.hiero-strip.right { left: auto; right: 0; border-right: none; border-left: 2px solid var(--gold-d); }
.hiero-strip span { display: block; text-align: center; line-height: 1.6; animation: hieroDrift 8s linear infinite; }
@keyframes hieroDrift { 0%{transform:translateY(0)} 100%{transform:translateY(-50%)} }

/* ─── Topbar / HUD ─── */
.topbar {
    position: sticky; top: 0; z-index: 100;
    display: flex; align-items: center; justify-content: space-between;
    padding: 10px 72px;
    background: linear-gradient(180deg, rgba(13,10,5,.98) 0%, rgba(26,18,8,.92) 100%);
    border-bottom: 1px solid var(--gold-d);
    box-shadow: 0 2px 30px rgba(0,0,0,.8), 0 1px 0 rgba(212,160,23,.3);
}
.topbar::after {
    content: '𓂀 𓃭 𓅓 𓆣 𓀭 𓁺 𓂀 𓃭 𓅓 𓆣 𓀭 𓁺 𓂀 𓃭 𓅓 𓆣';
    position: absolute; bottom: 0; left: 72px; right: 72px;
    font-size: 9px; color: var(--gold-d); opacity: .4; letter-spacing: 4px;
    text-align: center; transform: translateY(50%); white-space: nowrap; overflow: hidden;
}

.topbar-logo {
    font-family: 'Cinzel Decorative', cursive; font-size: 18px; font-weight: 900;
    color: var(--gold-l); text-shadow: var(--glow);
    letter-spacing: 3px;
}
.topbar-logo small { display: block; font-size: 8px; font-weight: 400; color: var(--sand-d); letter-spacing: 6px; margin-top: -2px; }

.hud-center { display: flex; gap: 14px; }
.hud-pill {
    display: flex; align-items: center; gap: 8px;
    background: rgba(212,160,23,.08); border: 1px solid rgba(212,160,23,.3);
    border-radius: 4px; padding: 6px 18px;
    font-family: 'Cinzel', serif; font-size: 15px; color: var(--gold-l);
    text-shadow: 0 0 10px rgba(212,160,23,.5);
}
.hud-pill label { font-size: 9px; color: var(--sand-d); letter-spacing: 2px; display: block; margin-bottom: 1px; }
.hud-pill.danger { border-color: rgba(192,57,43,.6); color: #FF6B6B; animation: dangerPulse .6s ease infinite alternate; }
@keyframes dangerPulse { from{box-shadow:0 0 10px rgba(192,57,43,.3)} to{box-shadow:0 0 30px rgba(192,57,43,.7)} }

.topbar-right { display: flex; align-items: center; gap: 12px; }
.explorer-name { font-size: 11px; color: var(--sand-d); letter-spacing: 1px; }
.pharaoh-seal {
    width: 38px; height: 38px; border-radius: 50%;
    background: radial-gradient(circle, var(--gold) 0%, var(--gold-d) 100%);
    border: 2px solid var(--gold-l); display: flex; align-items: center; justify-content: center;
    font-size: 20px; box-shadow: var(--glow);
    animation: sealSpin 6s linear infinite;
}
@keyframes sealSpin { 0%,100%{box-shadow:0 0 20px rgba(212,160,23,.5)} 50%{box-shadow:0 0 40px rgba(212,160,23,.9)} }

.btn-back {
    font-family: 'Cinzel', serif; font-size: 11px; letter-spacing: 2px;
    background: transparent; color: var(--sand-d); border: 1px solid var(--gold-d);
    border-radius: 2px; padding: 7px 18px; cursor: pointer; text-decoration: none;
    transition: all .25s; text-transform: uppercase;
}
.btn-back:hover { background: rgba(212,160,23,.1); color: var(--gold-l); }

/* ─── Main content wrapper ─── */
.content { position: relative; z-index: 10; padding: 0 72px; }
#screen-difficulty, #screen-game { position: relative; z-index: 11; }

/* ══════════════════════════════════════════════════
   DIFFICULTY SCREEN
══════════════════════════════════════════════════ */
#screen-difficulty {
    min-height: calc(100vh - 70px);
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; gap: 32px; padding: 40px 20px;
}

.tomb-title {
    text-align: center;
}
.tomb-title h1 {
    font-family: 'Cinzel Decorative', cursive; font-size: clamp(28px, 5vw, 52px); font-weight: 900;
    color: var(--gold-l); text-shadow: var(--glow);
    line-height: 1.1; letter-spacing: 2px;
}
.tomb-title h1 em { display: block; font-style: normal; font-size: .55em; color: var(--sand-d); font-weight: 400; letter-spacing: 6px; margin-bottom: 8px; }
.tomb-title p {
    font-family: 'IM Fell English', serif; font-style: italic;
    font-size: 15px; color: var(--sand-d); margin-top: 12px; max-width: 500px;
    line-height: 1.8;
}

/* Eye of Ra divider */
.divider {
    display: flex; align-items: center; gap: 16px; width: 100%; max-width: 500px;
    color: var(--gold-d); font-size: 12px; letter-spacing: 3px;
}
.divider::before, .divider::after {
    content: ''; flex: 1; height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-d), transparent);
}

/* Difficulty cards */
.difficulty-cards {
    display: flex; gap: 20px; flex-wrap: wrap; justify-content: center;
    position: relative; z-index: 2;
}

.diff-card {
    position: relative; background: var(--tomb);
    border: 1px solid var(--gold-d); border-radius: 4px;
    padding: 28px 22px; text-align: center; min-width: 160px;
    cursor: pointer; overflow: hidden; transition: all .3s;
    opacity: 1; z-index: 2;
}
.diff-card { box-shadow: 0 10px 28px rgba(0,0,0,.55); background: rgba(26,18,8,.96); outline: 1px solid rgba(245,200,66,.2); }
.diff-card .diff-name { color: #FFE39C; text-shadow: 0 0 12px rgba(212,160,23,.75); }
.diff-card .diff-info { color: #F0DEB0; text-shadow: 0 0 10px rgba(0,0,0,.6); }
.diff-card::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(212,160,23,.05) 0%, transparent 60%);
    opacity: 0; transition: opacity .3s;
}
.diff-card::after {
    content: attr(data-glyph);
    position: absolute; bottom: -10px; right: -5px;
    font-size: 60px; opacity: .04; color: var(--gold);
    pointer-events: none;
}
.diff-card:hover { border-color: var(--gold-l); transform: translateY(-6px); box-shadow: 0 12px 40px rgba(0,0,0,.6), var(--glow); }
.diff-card:hover::before { opacity: 1; }
.diff-card.selected { border-color: var(--gold-l); background: rgba(212,160,23,.08); box-shadow: var(--glow); }

.diff-icon { font-size: 36px; margin-bottom: 10px; display: block; }
.diff-name { font-family: 'Cinzel Decorative', cursive; font-size: 16px; color: var(--gold-l); margin-bottom: 6px; }
.diff-info { font-family: 'IM Fell English', serif; font-style: italic; font-size: 12px; color: var(--sand-d); line-height: 1.7; }
.diff-badge {
    display: inline-block; margin-top: 10px; padding: 3px 12px;
    border: 1px solid var(--gold-d); border-radius: 2px;
    font-size: 10px; color: var(--gold); letter-spacing: 2px; text-transform: uppercase;
}

.btn-start {
    position: relative; overflow: hidden;
    font-family: 'Cinzel Decorative', cursive; font-size: 18px; font-weight: 700;
    background: linear-gradient(135deg, var(--gold-d), var(--gold), var(--gold-d));
    color: var(--obsidian); border: none; border-radius: 3px;
    padding: 16px 60px; cursor: pointer; letter-spacing: 3px;
    box-shadow: 0 0 0 1px var(--gold-l), var(--glow);
    transition: all .25s; text-transform: uppercase;
}
.btn-start::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,.2) 50%, transparent 100%);
    transform: translateX(-100%); transition: transform .5s;
}
.btn-start:hover::before { transform: translateX(100%); }
.btn-start:hover { box-shadow: 0 0 0 1px var(--gold-l), 0 0 40px rgba(212,160,23,.8); transform: translateY(-2px); }

/* ══════════════════════════════════════════════════
   GAME SCREEN
══════════════════════════════════════════════════ */
#screen-game {
    display: none; flex-direction: column; align-items: center;
    padding: 30px 16px 60px; gap: 26px; min-height: calc(100vh - 70px);
}

/* Scroll/papyrus panel */
.scroll-panel {
    position: relative; background: rgba(26,18,8,.85);
    border: 1px solid var(--gold-d); border-radius: 4px;
    padding: 22px 30px; width: 100%; max-width: 700px;
    box-shadow: 0 8px 40px rgba(0,0,0,.7);
}
.scroll-panel::before {
    content: '';
    position: absolute; top: 6px; left: 6px; right: 6px; bottom: 6px;
    border: 1px solid rgba(212,160,23,.15); border-radius: 2px; pointer-events: none;
}

/* Round indicator */
.round-badge {
    display: flex; align-items: center; justify-content: space-between;
    font-size: 11px; color: var(--sand-d); letter-spacing: 3px; text-transform: uppercase;
    padding-bottom: 14px; border-bottom: 1px solid rgba(212,160,23,.15); margin-bottom: 20px;
}
.round-badge .glyph-row { font-size: 18px; color: var(--gold-d); opacity: .5; letter-spacing: 6px; }

/* ─── Stone tiles (scramble) ─── */
#scramble-area {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    margin: 10px 0;
    min-height: 80px;
    width: 100%;
    overflow-x: visible;
    padding-bottom: 6px;
    position: relative;
    z-index: 2;
}

.scramble-tile {
    position: relative; width: 60px; height: 70px;
    background: linear-gradient(160deg, #2C2010 0%, #1A1208 60%, #0D0A05 100%);
    border: 1px solid var(--gold-d); border-radius: 3px;
    display: grid; place-items: center;
    font-family: 'Cinzel Decorative', cursive; font-size: 26px; font-weight: 700;
    color: #FFE9A6; cursor: pointer; user-select: none; line-height: 1;
    text-shadow: 0 1px 2px rgba(0,0,0,.8), 0 0 12px rgba(212,160,23,.9);
    box-shadow: 0 4px 16px rgba(0,0,0,.6), inset 0 1px 0 rgba(212,160,23,.2);
    transition: box-shadow .15s;
    overflow: hidden;
    line-height: 70px;
    font-kerning: none;
    font-variant-ligatures: none;
    font-feature-settings: "liga" 0, "kern" 0;
    transform: translateZ(0);
    backface-visibility: hidden;
    -webkit-font-smoothing: antialiased;
}
.scramble-tile::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(160deg, rgba(212,160,23,.08) 0%, transparent 50%);
}
.scramble-tile::after {
    content: attr(data-glyph);
    position: absolute; bottom: 2px; right: 3px;
    font-size: 10px; color: var(--gold-d); opacity: .5; font-family: serif;
}
.scramble-tile:hover  { box-shadow: 0 12px 30px rgba(0,0,0,.8), var(--glow); }
.scramble-tile:active { transform: scale(.94); }
.scramble-tile.used {
    background: #0D0A05; border-color: rgba(212,160,23,.15);
    color: rgba(212,160,23,.2); cursor: default;
    box-shadow: inset 0 2px 8px rgba(0,0,0,.6);
}

/* ─── Answer sarcophagi ─── */
#answer-area {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    margin: 8px 0;
    min-height: 80px;
    width: 100%;
    overflow-x: visible;
    padding-bottom: 6px;
    position: relative;
    z-index: 999;
}

.answer-box {
    width: 60px; height: 70px;
    background: rgba(26,18,8,.7);
    border: 1px dashed rgba(212,160,23,.3); border-radius: 3px;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Cinzel Decorative', cursive; font-size: 26px; font-weight: 700;
    color: var(--gold-l); cursor: pointer; user-select: none; line-height: 1;
    text-shadow: 0 1px 2px rgba(0,0,0,.8), 0 0 16px rgba(212,160,23,.9);
    opacity: 1 !important;
    transition: transform .2s, border-color .2s, background-color .2s, box-shadow .2s; position: relative;
    z-index: 1000;
}
.answer-box.filled {
    background: var(--hieroglyph);
    border-style: solid;
    border-color: var(--gold-l);
    opacity: 1 !important;
    cursor: default;
}
.answer-box:not(:empty):hover {
    border-color: var(--gold); background: rgba(212,160,23,.08);
    transform: translateY(-3px);
}
.answer-box.correct {
    background: rgba(42,140,126,.2); border-color: var(--turquoise); border-style: solid;
    color: #7FFFD4; animation: sacrophCorrect .5s ease;
    box-shadow: 0 0 20px rgba(42,140,126,.4);
}
.answer-box.wrong {
    background: rgba(139,26,26,.3); border-color: var(--blood); border-style: solid;
    color: #FF8080; animation: sacrophWrong .5s ease;
    box-shadow: 0 0 20px rgba(139,26,26,.5);
}

@keyframes sacrophCorrect {
    0%   { transform: scale(1) }
    40%  { transform: scale(1.15) rotate(2deg) }
    100% { transform: scale(1) }
}
@keyframes sacrophWrong {
    0%,100% { transform: translateX(0) }
    20%     { transform: translateX(-8px) rotate(-2deg) }
    60%     { transform: translateX(8px) rotate(2deg) }
}

/* ─── Separator label ─── */
.area-label {
    font-size: 9px; letter-spacing: 4px; color: var(--gold-d); text-transform: uppercase;
    text-align: center; display: flex; align-items: center; gap: 12px; width: 100%;
}
.area-label::before, .area-label::after {
    content: ''; flex: 1; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(212,160,23,.3), transparent);
}

/* ─── Warning panel ─── */
#warning-panel {
    width: 100%; max-width: 700px;
    min-height: 70px; display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 4px;
}

#wrath-meter {
    display: flex; gap: 6px; align-items: center; justify-content: center;
}
.wrath-skull { font-size: 20px; opacity: .25; transition: all .3s; }
.wrath-skull.active { opacity: 1; animation: skullPulse .8s ease infinite alternate; }
@keyframes skullPulse { from{transform:scale(1)} to{transform:scale(1.2)} }

#oracle-msg {
    font-family: 'IM Fell English', serif; font-style: italic;
    font-size: 16px; text-align: center; min-height: 26px;
    line-height: 1.5; transition: opacity .3s;
}
#oracle-msg.good    { color: var(--turquoise); }
#oracle-msg.warning { color: var(--gold); }
#oracle-msg.wrath   { color: #FF6B6B; text-shadow: 0 0 20px rgba(255,107,107,.6); }
#oracle-msg.doom    { color: #FF2222; text-shadow: 0 0 30px rgba(255,34,34,.8); animation: doomFlicker .3s ease infinite alternate; }
@keyframes doomFlicker { from{opacity:1} to{opacity:.7} }

#hint-reveal {
    font-family: 'Cinzel', serif; font-size: 16px; font-weight: 600;
    letter-spacing: 6px; color: var(--turquoise); text-align: center; min-height: 22px;
    text-shadow: 0 0 15px rgba(42,140,126,.5);
}

/* ─── Controls ─── */
.game-controls { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; }

.ctrl-btn {
    font-family: 'Cinzel', serif; font-size: 12px; letter-spacing: 2px; text-transform: uppercase;
    border-radius: 2px; padding: 10px 26px; cursor: pointer; transition: all .2s; border: 1px solid;
}
.ctrl-btn.hint-btn {
    background: transparent; color: var(--gold); border-color: var(--gold-d);
}
.ctrl-btn.hint-btn:hover { background: rgba(212,160,23,.1); box-shadow: var(--glow); }
.ctrl-btn.skip-btn {
    background: transparent; color: var(--sand-d); border-color: rgba(255,255,255,.15);
}
.ctrl-btn.skip-btn:hover { background: rgba(255,255,255,.05); }

/* ─── Screen transition fog ─── */
#screen-fog {
    display: none;
}

/* ══════════════════════════════════════════════════
   RESULT OVERLAY
══════════════════════════════════════════════════ */
#result-overlay {
    display: none; position: fixed; inset: 0; z-index: 300;
    background: rgba(13,10,5,.96); backdrop-filter: blur(10px);
    flex-direction: column; align-items: center; justify-content: center;
    gap: 18px; text-align: center; padding: 30px;
}
#result-overlay.show { display: flex; }

.result-cartouche {
    width: 90px; height: 90px; font-size: 56px;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--gold); border-radius: 50%;
    box-shadow: var(--glow);
    animation: cartouche 1s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes cartouche { from{transform:scale(0) rotate(-180deg);opacity:0} to{transform:scale(1) rotate(0);opacity:1} }

.result-title {
    font-family: 'Cinzel Decorative', cursive; font-size: clamp(24px, 5vw, 44px);
    color: var(--gold-l); text-shadow: var(--glow); letter-spacing: 2px;
}
.result-score {
    font-family: 'Cinzel Decorative', cursive; font-size: 28px; color: var(--sand);
    border: 1px solid var(--gold-d); padding: 10px 30px;
}
.result-detail {
    font-family: 'IM Fell English', serif; font-style: italic;
    font-size: 14px; color: var(--sand-d); line-height: 1.8;
    max-width: 400px;
}
.result-scroll {
    font-size: 12px; letter-spacing: 3px; color: var(--gold-d); text-transform: uppercase;
    border-top: 1px solid rgba(212,160,23,.2); padding-top: 18px; max-width: 400px;
    font-family: 'IM Fell English', serif; font-style: italic; color: var(--sand-d);
    line-height: 1.7;
}

.result-btns { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; margin-top: 8px; }

.btn-play-again {
    font-family: 'Cinzel', serif; font-size: 13px; letter-spacing: 3px; text-transform: uppercase;
    background: linear-gradient(135deg, var(--gold-d), var(--gold));
    color: var(--obsidian); border: none; border-radius: 2px;
    padding: 14px 40px; cursor: pointer;
    box-shadow: 0 0 0 1px var(--gold-l), var(--glow); transition: all .25s;
}
.btn-play-again:hover { box-shadow: 0 0 0 1px var(--gold-l), 0 0 50px rgba(212,160,23,.9); transform: translateY(-2px); }

.btn-menu-out {
    font-family: 'Cinzel', serif; font-size: 13px; letter-spacing: 3px; text-transform: uppercase;
    background: transparent; color: var(--sand-d); border: 1px solid var(--gold-d);
    border-radius: 2px; padding: 14px 40px; cursor: pointer; transition: all .25s;
}
.btn-menu-out:hover { background: rgba(212,160,23,.08); color: var(--gold-l); }

/* ─── Red screen vignette on wrath ─── */
#wrath-vignette {
    display: none;
}
#sand-shake { position: fixed; inset: 0; z-index: 1; pointer-events: none; }

/* Submitting badge */
.submitting-badge {
    display: none; position: fixed; bottom: 20px; right: 90px;
    background: var(--tomb); border: 1px solid var(--gold-d);
    border-radius: 3px; padding: 10px 18px;
    font-size: 12px; color: var(--sand-d); z-index: 400; letter-spacing: 2px;
}
.submitting-badge.show { display: block; }

/* ─── Particles canvas ─── */
#particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

/* ─── Responsive ─── */
@media (max-width: 600px) {
    .hiero-strip { display: none; }
    .content { padding: 0 16px; }
    .topbar { padding: 10px 16px; }
    .scramble-tile, .answer-box { width: 48px; height: 58px; font-size: 20px; }
}
</style>
</head>
<body>
<canvas id="particles"></canvas>
<div class="torch-bg"></div>
<div id="wrath-vignette"></div>
<div id="sand-shake"></div>
<div id="screen-fog"></div>

<!-- Side hieroglyph strips -->
<div class="hiero-strip">
    <span>𓂀𓃭𓅓𓆣𓀭𓁺𓋴𓎡𓏏𓐝𓀿𓁀𓁁𓁂𓁃𓂀𓃭𓅓𓆣𓀭𓁺𓋴𓎡𓏏𓐝𓀿𓁀𓁁𓁂𓁃</span>
    <span>𓂀𓃭𓅓𓆣𓀭𓁺𓋴𓎡𓏏𓐝𓀿𓁀𓁁𓁂𓁃𓂀𓃭𓅓𓆣𓀭𓁺𓋴𓎡𓏏𓐝𓀿𓁀𓁁𓁂𓁃</span>
</div>
<div class="hiero-strip right">
    <span>𓁃𓁂𓁁𓁀𓀿𓐝𓏏𓎡𓋴𓁺𓀭𓆣𓅓𓃭𓂀𓁃𓁂𓁁𓁀𓀿𓐝𓏏𓎡𓋴𓁺𓀭𓆣𓅓𓃭𓂀</span>
    <span>𓁃𓁂𓁁𓁀𓀿𓐝𓏏𓎡𓋴𓁺𓀭𓆣𓅓𓃭𓂀𓁃𓁂𓁁𓁀𓀿𓐝𓏏𓎡𓋴𓁺𓀭𓆣𓅓𓃭𓂀</span>
</div>

<!-- ══ Topbar ══ -->
<div class="topbar">
    <div class="topbar-logo">
        YOPY
        <small>TOMB OF LOST WORDS</small>
    </div>
    <div class="hud-center">
        <div class="hud-pill">
            <div><label>Treasure</label><span id="hud-score">0</span> pts</div>
        </div>
        <div class="hud-pill" id="timer-pill">
            <div><label>Sands Fall</label><span id="hud-timer">60</span>s</div>
        </div>
    </div>
    <div class="topbar-right">
        <div>
            <div class="explorer-name">⚔ <?= $nickname ?></div>
        </div>
        <div class="pharaoh-seal" id="buddy-avatar">𓂀</div>
        <a href="../game-menu/menu.php" class="btn-back">← Retreat</a>
    </div>
</div>

<!-- ══ DIFFICULTY SCREEN ══ -->
<div class="content">
<div id="screen-difficulty">
    <div class="tomb-title">
        <h1>
            <em>𓂀 The Tomb of Lost Words 𓂀</em>
            Decipher the Sacred Cipher
        </h1>
        <p style = "transform: translateX(50%); left: 50%;" >The sands of time swallow those who hesitate.<br>Rearrange the sacred stones to unseal the tomb's secrets before Ra's chariot sets forever.</p>
    </div>

    <div class="divider">𓆣 Choose Your Trial 𓆣</div>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" data-glyph="𓃭" onclick="selectDiff(this,'easy')">
            <span class="diff-icon">𓀭</span>
            <div class="diff-name">Acolyte</div>
            <div class="diff-info">3-letter runes<br>60 sands of Ra</div>
            <div class="diff-badge">×10 gold / word</div>
        </div>
        <div class="diff-card" data-diff="medium" data-glyph="𓅓" onclick="selectDiff(this,'medium')">
            <span class="diff-icon">𓂀</span>
            <div class="diff-name">Scribe</div>
            <div class="diff-info">4-letter runes<br>75 sands of Ra</div>
            <div class="diff-badge">×15 gold / word</div>
        </div>
        <div class="diff-card" data-diff="hard" data-glyph="𓆣" onclick="selectDiff(this,'hard')">
            <span class="diff-icon">𓁺</span>
            <div class="diff-name">High Priest</div>
            <div class="diff-info">5-letter runes<br>90 sands of Ra</div>
            <div class="diff-badge">×20 gold / word</div>
        </div>
    </div>

    <button class="btn-start" style="margin-top: 1em;" onclick="startGame()">𓂀 Enter the Tomb 𓂀</button>
</div>
</div>

<!-- ══ GAME SCREEN ══ -->
<div class="content">
<div id="screen-game">

    <div class="scroll-panel">
        <div class="round-badge">
            <span>Sacred Cipher <span id="word-num">I</span></span>
            <span class="glyph-row">𓂀 𓃭 𓅓</span>
            <span id="diff-label-badge">Acolyte</span>
        </div>

        <div class="area-label">The Scattered Stones</div>
        <div id="scramble-area"></div>

        <br>
        <div class="area-label">The Sacred Sequence</div>
        <div id="answer-area"></div>
    </div>

    <div id="warning-panel">
        <div id="wrath-meter">
            <span class="wrath-skull" id="skull0">💀</span>
            <span class="wrath-skull" id="skull1">💀</span>
            <span class="wrath-skull" id="skull2">💀</span>
        </div>
        <div id="oracle-msg"></div>
        <div id="hint-reveal"></div>
    </div>

    <div class="game-controls">
        <button class="ctrl-btn hint-btn" onclick="useHint()">𓆣 Invoke the Oracle</button>
        <button class="ctrl-btn skip-btn" onclick="skipWord()">Flee this Chamber →</button>
    </div>

</div>
</div>

<!-- ══ RESULT OVERLAY ══ -->
<div id="result-overlay">
    <div class="result-cartouche" id="result-emoji">𓁺</div>
    <div class="result-title" id="result-title">The Sands Have Spoken</div>
    <div class="result-score" id="result-score-display">Treasure: 0 Gold</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-scroll" id="result-scroll"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">Enter Another Tomb</button>
        <button class="btn-menu-out"   onclick="goMenu()">Return to the Oasis</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Inscribing your deeds upon the stone…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>
<script>
// ── PHP values ──
const GAME_ID    = 'word_scramble';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

// ── GSAP plugins ──
gsap.registerPlugin(TextPlugin);

// ── Config ──
const DIFF_CONFIG = {
    easy:   { timeLimit: 60, mult: 10, label: 'Acolyte'    },
    medium: { timeLimit: 75, mult: 15, label: 'Scribe'     },
    hard:   { timeLimit: 90, mult: 20, label: 'High Priest'},
};

// ── Word banks ──
const WORDS = {
    easy: ["cat","dog","sun","hat","map","cup","bag","pen","red","hot","big","fun","run","hop","fly","cry","eat","sit","tap","leg","arm","eye","ear","lip","toe","rib","fox","owl","ant","bee","mud","wet","dry","raw","sad","mad","old","new","few","low","ice","air","sea","sky","day","nap","dip","zip","rub","jog"],
    medium: ["cake","bird","fish","frog","lamp","book","door","tree","leaf","star","moon","wind","rain","snow","fire","rock","sand","wave","boat","ship","jump","swim","walk","sing","play","draw","read","grow","skip","spin","blue","pink","gold","dark","tall","warm","cool","soft","hard","fast","glad","kind","calm","neat","tidy","busy","lazy","wise","lion","bear","wolf","duck","swan","worm","crab","toad","deer","goat","drum","bell","horn","harp","tune","song","note","beat","poem","tale","milk","corn","bean","rice","plum","pear","lime","mint","salt","herb"],
    hard:  ["smile","laugh","dance","climb","dream","build","think","write","speak","share","brave","quick","happy","sunny","rainy","windy","snowy","foggy","tiger","zebra","horse","shark","eagle","robin","finch","crane","snail","gecko","apple","grape","lemon","mango","melon","peach","guava","olive","onion","brush","chair","table","bench","shelf","clock","phone","light","plant","stone","ocean","river","beach","cliff","plain","field","grove","swamp","marsh","trail","green","brown","white","black","cream","coral","amber","lilac","kneel","twist","swing","float","drift","glide","march","stomp","proud","sweet","crisp","vivid","shiny","fuzzy","bumpy","steep","quiet","grand"]
};

const ROMAN = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV','XV','XVI','XVII','XVIII','XIX','XX'];

// ── Wrath messages ──
const WRATH_MSGS = [
    // wrong attempt 1
    [ "The gods stir in their slumber…", "A chill wind moves through the tomb…", "The torches flicker — something watches.", ],
    // wrong attempt 2
    [ "⚠ Anubis sharpens his scales!", "The serpents awaken in the walls!", "Ra's eye narrows with displeasure…", "⚠ The ancient traps begin to creak…" ],
    // wrong attempt 3+
    [ "☠ THE GODS GROW WRATHFUL!", "☠ Apophis stirs in the abyss!", "☠ THE TOMB IS COLLAPSING!", "SETH RISES — FLEE OR PERISH!", "☠ YOU HAVE ANGERED THE PHARAOH!", ]
];

const CORRECT_MSGS = [
    "𓂀 The seals open before you! +{pts} gold!",
    "Ra smiles upon your wisdom! +{pts} gold!",
    "𓃭 The sacred stones align! +{pts} gold!",
    "The tomb yields its treasure! +{pts} gold!",
    "𓅓 Thoth records your victory! +{pts} gold!",
];

const HINT_MSG = "𓆣 The Oracle whispers the answer — no gold this time…";

// ── State ──
const STATE = { INIT:'INITIALISÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState    = STATE.INIT;
let difficulty   = 'easy';
let usedIndices  = new Set();
let currentWord  = '';
let scrambledWord= '';
let answerLetters= [];
let tileMapping  = [];
let wordsSolved  = 0;
let wordsSkipped = 0;
let hintsUsed    = 0;
let score        = 0;
let timeLeft     = 60;
let timerInterval= null;
let serverSessionId = SESSION_ID;
let collector    = null;
let hintRevealed = false;
let wrongStreak  = 0;

const GLYPHS = ['𓀿','𓁀','𓁁','𓁂','𓃭','𓅓','𓆣','𓀭','𓁺','𓋴'];

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start ──
async function startGame() {
    if (gameState !== STATE.INIT) return;

    // Cinematic fog-in
    gsap.to('#screen-fog', { opacity: 1, duration: .4, ease: 'power2.in', onComplete: async () => {

        try {
            const res = await fetch(`../../../games/word_scramble/word_scramble_backend.php?action=start`, {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ difficulty })
            });
            const data = await res.json();
            if (data.status === 'success') serverSessionId = data.data.session_id;
        } catch(e) {}

        gameState = STATE.PLAYING;
        collector = (typeof BehaviorCollector !== 'undefined')
            ? new BehaviorCollector(GAME_ID) : { record:()=>{}, flush: async()=>{} };

        document.getElementById('screen-difficulty').style.display = 'none';
        const gs = document.getElementById('screen-game');
        gs.style.display = 'flex';
        document.getElementById('diff-label-badge').textContent = DIFF_CONFIG[difficulty].label;

        const cfg = DIFF_CONFIG[difficulty];
        timeLeft = cfg.timeLimit;
        usedIndices.clear();
        wordsSolved = wordsSkipped = hintsUsed = score = wrongStreak = 0;
        updateHUD();
        startTimer();
        nextWord();

        gsap.to('#screen-fog', { opacity: 0, duration: .8, delay: .1, ease: 'power2.out' });
    }});
}

// ── Timer ──
function startTimer() {
    clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        timeLeft--;
        document.getElementById('hud-timer').textContent = timeLeft;
        const pill = document.getElementById('timer-pill');
        if (timeLeft <= 10) {
            pill.classList.add('danger');
            gsap.to('#wrath-vignette', { opacity: .4 + (10 - timeLeft) * .05, duration: .3 });
        }
        if (timeLeft <= 0) endGame();
    }, 1000);
}

// ── Next word ──
function nextWord() {
    hintRevealed = false;
    wrongStreak  = 0;
    document.getElementById('hint-reveal').textContent = '';
    document.getElementById('oracle-msg').textContent  = '';
    document.getElementById('oracle-msg').className    = '';
    updateSkullMeter(0);
    gsap.to('#wrath-vignette', { opacity: 0, duration: .5 });

    const pool      = WORDS[difficulty];
    const available = pool.filter((_,i) => !usedIndices.has(i));
    if (available.length === 0) { endGame(); return; }

    const idx = pool.indexOf(available[Math.floor(Math.random() * available.length)]);
    usedIndices.add(idx);
    currentWord   = pool[idx].toUpperCase();
    scrambledWord = scramble(currentWord);
    answerLetters = Array(currentWord.length).fill(null);
    tileMapping   = Array(currentWord.length).fill(-1);

    document.getElementById('word-num').textContent = ROMAN[wordsSolved + wordsSkipped] || (wordsSolved + wordsSkipped + 1);
    buildTiles();
    buildAnswerBoxes();
}

function scramble(word) {
    const arr = word.split('');
    let result, attempts = 0;
    do { result = shuffle([...arr]).join(''); attempts++; }
    while (result === word && attempts < 50);
    return result;
}

// ── Build tiles ──
function buildTiles() {
    const area = document.getElementById('scramble-area');
    area.innerHTML = '';
    scrambledWord.split('').forEach((letter, idx) => {
        const tile = document.createElement('div');
        tile.className = 'scramble-tile';
        tile.textContent = letter;
        tile.dataset.idx = idx;
        tile.dataset.glyph = GLYPHS[idx % GLYPHS.length];
        tile.addEventListener('click', () => pickTile(tile, idx));
        area.appendChild(tile);
    });
}

function buildAnswerBoxes() {
    const area = document.getElementById('answer-area');
    area.innerHTML = '';
    for (let i = 0; i < currentWord.length; i++) {
        const box = document.createElement('div');
        box.className = 'answer-box';
        box.style.opacity = '1';
        box.style.visibility = 'visible';
        box.dataset.pos = i;
        box.addEventListener('click', () => removeFromAnswer(i));
        area.appendChild(box);
    }
    updateAnswerUI();
}

function updateAnswerUI() {
    const area = document.getElementById('answer-area');
    if (area) {
        area.style.opacity = '1';
        area.style.visibility = 'visible';
    }
    document.querySelectorAll('.answer-box').forEach(box => {
        const hasLetter = box.textContent && box.textContent.trim().length > 0;
        box.classList.toggle('filled', hasLetter);
        box.style.opacity = '1';
        box.style.visibility = 'visible';
        box.style.filter = 'none';
    });
}

// ── Tile interaction ──
function pickTile(tile, tileIdx) {
    if (tile.classList.contains('used') || gameState !== STATE.PLAYING) return;
    const pos = answerLetters.indexOf(null);
    if (pos === -1) return;

    tile.classList.add('used');
    answerLetters[pos] = scrambledWord[tileIdx];
    tileMapping[pos]   = tileIdx;

    const box = document.querySelector(`.answer-box[data-pos="${pos}"]`);
    box.textContent = scrambledWord[tileIdx];
    updateAnswerUI();

    if (!answerLetters.includes(null)) setTimeout(checkAnswer, 150);
}

function removeFromAnswer(pos) {
    if (answerLetters[pos] === null || gameState !== STATE.PLAYING) return;
    const tileIdx = tileMapping[pos];
    const tile = document.querySelector(`.scramble-tile[data-idx="${tileIdx}"]`);
    if (tile) {
        tile.classList.remove('used');
        gsap.from(tile, { scale: .8, duration: .2, ease: 'back.out(2)' });
    }
    answerLetters[pos] = null;
    tileMapping[pos]   = -1;
    const box = document.querySelector(`.answer-box[data-pos="${pos}"]`);
    box.textContent = '';
    updateAnswerUI();
    box.classList.remove('correct', 'wrong');
}

// ── Check answer ──
function checkAnswer() {
    const attempt = answerLetters.join('');
    const boxes   = document.querySelectorAll('.answer-box');

    if (attempt === currentWord) {
        const cfg   = DIFF_CONFIG[difficulty];
        const bonus = hintRevealed ? 0 : cfg.mult;
        score      += bonus;
        wordsSolved++;
        updateHUD();
        if (collector) collector.record('matches', 1);

        boxes.forEach(b => b.classList.add('correct'));

        const msg = hintRevealed ? 'The Oracle guided you — the tomb is open.' :
            pick(CORRECT_MSGS).replace('{pts}', bonus);
        setOracle(msg, hintRevealed ? 'warning' : 'good');

        // Golden particle burst
        burstGold();

        setTimeout(() => nextWord(), 1100);
    } else {
        wrongStreak++;
        boxes.forEach(b => b.classList.add('wrong'));
        if (collector) collector.record('errors', 1);

        // Wrath escalation
        const lvl = Math.min(wrongStreak - 1, 2);
        const wrathMsg = pick(WRATH_MSGS[lvl]);
        const cls = lvl === 0 ? 'warning' : lvl === 1 ? 'wrath' : 'doom';
        setOracle(wrathMsg, cls);
        updateSkullMeter(Math.min(wrongStreak, 3));

        // Shake + red flash
        const intensity = Math.min(wrongStreak * 4, 16);
        gsap.to(document.body, { x: intensity, duration: .05, yoyo: true, repeat: 7, ease: 'none', onComplete: () => gsap.set(document.body, {x:0}) });
        gsap.to('#wrath-vignette', { opacity: Math.min(.15 + wrongStreak * .12, .7), duration: .3 });

        setTimeout(() => {
            boxes.forEach(b => b.classList.remove('wrong'));
            answerLetters = Array(currentWord.length).fill(null);
            tileMapping   = Array(currentWord.length).fill(-1);
            boxes.forEach(b => { b.textContent = ''; });
            updateAnswerUI();
            document.querySelectorAll('.scramble-tile').forEach(t => t.classList.remove('used'));
        }, 700);
    }
}

// ── Wrath skull meter ──
function updateSkullMeter(active) {
    for (let i = 0; i < 3; i++) {
        const el = document.getElementById('skull' + i);
        el.classList.toggle('active', i < active);
    }
}

// ── Oracle text ──
function setOracle(msg, cls) {
    const el = document.getElementById('oracle-msg');
    el.className = cls;
    gsap.fromTo(el, { opacity: 0, y: 8 }, { opacity: 1, y: 0, duration: .4, ease: 'power2.out' });
    el.textContent = msg;
}

// ── Hint ──
function useHint() {
    if (gameState !== STATE.PLAYING) return;
    hintRevealed = true; hintsUsed++;
    if (collector) collector.record('hints', 1);
    document.getElementById('hint-reveal').textContent = currentWord.split('').join(' ');
    gsap.from('#hint-reveal', { opacity: 0, letterSpacing: '20px', duration: .6, ease: 'power2.out' });
    setOracle(HINT_MSG, 'warning');
}

// ── Skip ──
function skipWord() {
    if (gameState !== STATE.PLAYING) return;
    wordsSkipped++;
    if (collector) collector.record('errors', 1);
    setOracle(`The chamber collapses — the word was: ${currentWord}`, 'wrath');
    setTimeout(() => nextWord(), 1300);
}

// ── HUD ──
function updateHUD() { document.getElementById('hud-score').textContent = score; }

// ── Gold burst particles ──
function burstGold() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const cx = c.width / 2, cy = c.height / 2;
    for (let i = 0; i < 24; i++) {
        const angle = (Math.PI * 2 / 24) * i;
        const speed = 3 + Math.random() * 5;
        let px = cx, py = cy;
        const vx = Math.cos(angle) * speed;
        const vy = Math.sin(angle) * speed;
        let life = 1;
        (function draw() {
            if (life <= 0) return;
            x.save();
            x.globalAlpha = life;
            x.fillStyle = Math.random() > .5 ? '#D4A017' : '#F5C842';
            x.beginPath();
            x.arc(px, py, 3, 0, Math.PI * 2);
            x.fill();
            x.restore();
            px += vx; py += vy; life -= .04;
            requestAnimationFrame(draw);
        })();
    }
}

// ── End game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    clearInterval(timerInterval);
    if (collector) await collector.flush();

    let emoji, title, scroll;
    if      (wordsSolved >= 10) { emoji='𓁺'; title='Pharaoh of Words!'; scroll='Your name shall be carved upon the walls of eternity. Ra himself bows his head.'; }
    else if (wordsSolved >= 6)  { emoji='𓂀'; title='The Scribe Triumphs!'; scroll='The priests record your deeds. The tomb yields its finest treasure to you.'; }
    else if (wordsSolved >= 3)  { emoji='𓃭'; title='An Honourable Quest'; scroll='You walk out of the tomb with a few jewels and your life. Not a bad trade.'; }
    else                        { emoji='💀'; title='The Sands Swallow You'; scroll='The gods are displeased. But even Osiris allows for a second chance...'; }

    gsap.to('#screen-fog', { opacity: 1, duration: .5, onComplete: () => {
        document.getElementById('result-emoji').textContent         = emoji;
        document.getElementById('result-title').textContent         = title;
        document.getElementById('result-score-display').textContent = `Treasure: ${score} Gold`;
        document.getElementById('result-scroll').textContent        = scroll;
        document.getElementById('result-detail').textContent        =
            `${wordsSolved} seals broken · ${wordsSkipped} chambers fled · ${hintsUsed} oracle${hintsUsed!==1?'s':''} invoked · ${DIFF_CONFIG[difficulty].label} trial`;
        document.getElementById('result-overlay').classList.add('show');
        gsap.to('#screen-fog', { opacity: 0, duration: .6, delay: .1 });

        // Animate result elements
        const els = ['.result-cartouche','.result-title','.result-score','.result-detail','.result-scroll','.result-btns'];
        gsap.from(els, { y: 30, opacity: 0, stagger: .12, duration: .6, ease: 'power2.out', delay: .3 });
    }});

    await submitScore(score, DIFF_CONFIG[difficulty].timeLimit);
    gameState = STATE.SAVED;
}

async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/word_scramble/word_scramble_backend.php?action=score`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch(e) {} finally { badge.classList.remove('show'); }
}

function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    document.getElementById('timer-pill').classList.remove('danger');
    gsap.to('#wrath-vignette', { opacity: 0, duration: .4 });
    gsap.from('#screen-difficulty', { opacity: 0, y: 20, duration: .6, ease: 'power2.out' });
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Shuffle ──
function shuffle(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}
function pick(arr) { return arr[Math.floor(Math.random() * arr.length)]; }

// ── Keyboard ──
document.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    if (e.key === 'Backspace') {
        for (let i = currentWord.length - 1; i >= 0; i--) {
            if (answerLetters[i] !== null) { removeFromAnswer(i); break; }
        }
    }
});

// ── Particle canvas (sand dust) ──
(function initParticles() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const COLORS = ['#D4A017','#F5C842','#C4A96A','#9A7010','#E8D5A3'];
    let pts = [];
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 55; i++) pts.push({
        px: Math.random()*innerWidth, py: Math.random()*innerHeight,
        r: Math.random()*2.5+.5, vx:(Math.random()-.5)*.35, vy:-(Math.random()*.4+.1),
        col: COLORS[Math.floor(Math.random()*COLORS.length)],
        life: Math.random(),
    });
    function draw() {
        x.clearRect(0,0,c.width,c.height);
        pts.forEach(p => {
            x.globalAlpha = p.life * .45;
            x.beginPath(); x.arc(p.px,p.py,p.r,0,Math.PI*2);
            x.fillStyle=p.col; x.fill();
            p.px+=p.vx; p.py+=p.vy; p.life-=.003;
            if (p.life<=0) { p.life=1; p.px=Math.random()*c.width; p.py=c.height+10; }
            if(p.px<0||p.px>c.width)  p.vx*=-1;
        });
        x.globalAlpha = 1;
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();

// ── Entrance animation ──
gsap.from('.tomb-title', { y: -30, opacity: 0, duration: .9, ease: 'power3.out' });
gsap.from('.difficulty-cards .diff-card', { y: 40, stagger: .12, duration: .7, ease: 'back.out(1.5)', delay: .3 });
gsap.from('.btn-start', { scale: .8, duration: .6, delay: .7, ease: 'back.out(2)' });

// ── Initial screen state safeguard ──
document.getElementById('screen-difficulty').style.display = 'flex';
document.getElementById('screen-game').style.display = 'none';
</script>
</body>
</html>