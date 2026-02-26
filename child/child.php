<?php // Wonderland Play · Game Edition ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>✨ Wonderland Play</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;800;900&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'"/>
<noscript><link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700;800;900&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet"/></noscript>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<style>
/* ═══════════ TOKENS ═══════════ */
:root{
  --pink:#EBB6CB;--pink2:#F2CCE0;--pink-d:#C97FA8;
  --lav:#E6E6FA;--lav2:#C4C4F0;
  --pur:#673AB7;--pur2:#7E57C2;--pur-d:#3A1C7A;--pur-g:#B57BEE;
  --gold:#FFD700;--gold2:#FFC107;
  --teal:#43D9C8;--mint:#A8EDEA;
  --red:#FF6B6B;--orange:#FF9F43;--sky:#74B9FF;
  --fd:'Fredoka One',cursive;--fn:'Nunito',sans-serif;--fq:'Quicksand',sans-serif;
  --r4:40px;--r3:28px;--r2:20px;--r1:14px;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{width:100%;height:100%;overflow:hidden;background:#0d0025;font-family:var(--fn);user-select:none;cursor:none}

/* CURSOR — only composited props: transform + opacity + filter */
#cur{
  position:fixed;left:-10px;top:-10px;
  width:20px;height:20px;border-radius:50%;pointer-events:none;z-index:99999;
  will-change:transform;mix-blend-mode:screen;
  background:radial-gradient(circle,rgba(255,215,0,.95),rgba(235,182,203,.4));
  border:2px solid rgba(255,255,255,.7);
  /* filter replaces box-shadow (composited) */
  filter:drop-shadow(0 0 6px rgba(255,215,0,.8));
  /* scale via CSS var, avoids reflow */
  transition:filter .15s, background .15s;
  transform:translate3d(0,0,0) scale(1);
}
#cur.h{
  background:radial-gradient(circle,rgba(235,182,203,.85),rgba(103,58,183,.3));
  filter:drop-shadow(0 0 14px rgba(235,182,203,.8));
  --cur-scale:1.8;
}
#cur.game-mode{mix-blend-mode:normal;background:rgba(255,255,255,.8);--cur-scale:.7}
#curt{
  position:fixed;left:-3.5px;top:-3.5px;
  width:7px;height:7px;border-radius:50%;
  background:rgba(255,215,0,.4);pointer-events:none;z-index:99998;
  will-change:transform;
}

/* BOOT */
#boot{position:fixed;inset:0;z-index:10000;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:28px;
  background:linear-gradient(135deg,#0d0025,#1a0a3e,#0d0025)}
.boot-logo{font-family:var(--fd);font-size:clamp(2.4rem,5.5vw,4.8rem);text-align:center;line-height:1.1;
  background:linear-gradient(135deg,var(--gold),var(--pink),var(--lav),var(--teal));
  -webkit-background-clip:text;background-clip:text;color:transparent;
  filter:drop-shadow(0 0 40px rgba(255,215,0,.6))}
.boot-logo small{display:block;font-family:var(--fq);font-size:.32em;letter-spacing:.35em;color:rgba(255,255,255,.4);font-weight:600;margin-top:4px}
.boot-bw{width:min(300px,78vw);height:7px;background:rgba(255,255,255,.08);border-radius:999px;overflow:hidden;border:1px solid rgba(255,255,255,.12)}
.boot-bf{height:100%;width:0;border-radius:999px;background:linear-gradient(90deg,var(--pur-g),var(--pink),var(--gold));box-shadow:0 0 14px 4px rgba(255,215,0,.4)}
.boot-st{font-family:var(--fq);font-size:.78rem;color:rgba(255,255,255,.35);letter-spacing:.12em;text-transform:uppercase}

/* WORLD */
#world{position:relative;width:100vw;height:100vh;overflow:hidden}
#wbg{position:absolute;inset:0;z-index:0;
  background:radial-gradient(ellipse 90% 60% at 20% 10%,rgba(103,58,183,.7) 0%,transparent 60%),
             radial-gradient(ellipse 70% 80% at 80% 90%,rgba(196,126,212,.5) 0%,transparent 55%),
             radial-gradient(ellipse 60% 50% at 60% 40%,rgba(235,182,203,.2) 0%,transparent 50%),
             linear-gradient(150deg,#0d0025 0%,#2d1060 30%,#4a1a90 60%,#1a0a3e 100%);
  animation:bgS 18s ease-in-out infinite alternate}
@keyframes bgS{0%{filter:hue-rotate(0deg) brightness(1)}50%{filter:hue-rotate(10deg) brightness(1.05)}100%{filter:hue-rotate(-8deg) brightness(.97)}}
#pcanvas{position:absolute;inset:0;z-index:1;pointer-events:none}
#world::after{content:'';position:absolute;inset:0;z-index:2;pointer-events:none;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  opacity:.022}

/* SPARKLES */
.spl{position:absolute;inset:0;pointer-events:none;overflow:hidden;z-index:3}
.sp{position:absolute;animation:spF var(--sd,10s) var(--sdy,0s) infinite linear;opacity:0}
.sp span{display:block;font-size:var(--ss,1.2rem);filter:drop-shadow(0 0 8px rgba(255,215,0,.8))}
@keyframes spF{0%{transform:translateY(105vh) rotate(0deg) scale(.5);opacity:0}8%{opacity:.8}90%{opacity:.6}100%{transform:translateY(-10vh) rotate(540deg) scale(1.2);opacity:0}}

/* GLASS */
.glass{background:rgba(255,255,255,.07);backdrop-filter:blur(28px) saturate(190%);-webkit-backdrop-filter:blur(28px) saturate(190%);border:1.5px solid rgba(255,255,255,.16);position:relative;overflow:hidden}
.glass::before{content:'';position:absolute;top:0;left:0;right:0;height:45%;background:linear-gradient(180deg,rgba(255,255,255,.11) 0%,transparent 100%);border-radius:inherit;pointer-events:none}
/* Use filter+outline (both composited) instead of box-shadow (non-composited) */
.gg{transition:filter .25s, outline-color .25s}
.gg:hover{
  border-color:rgba(255,215,0,.35);
  filter:drop-shadow(0 0 18px rgba(103,58,183,.5)) drop-shadow(0 0 8px rgba(255,215,0,.25));
}

/* SCENE BASE */
.scene{
  position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:10;padding:16px;
  /* contain style+layout recalcs to this subtree */
  contain:layout style;
}
.scene-2,.scene-3,.scene-4{opacity:0;pointer-events:none}

/* HUD */
#hud{position:fixed;top:0;left:0;right:0;z-index:500;display:flex;align-items:center;justify-content:space-between;padding:12px 22px;
  background:linear-gradient(180deg,rgba(13,0,37,.85) 0%,transparent 100%);pointer-events:none}
.hud-logo{font-family:var(--fd);font-size:1.3rem;background:linear-gradient(90deg,var(--gold),var(--pink));-webkit-background-clip:text;background-clip:text;color:transparent;filter:drop-shadow(0 0 10px rgba(255,215,0,.5));opacity:0}
.hud-coins{display:flex;align-items:center;gap:6px;font-family:var(--fq);font-size:.82rem;font-weight:700;color:var(--gold);opacity:0}
#snav{position:fixed;right:16px;top:50%;transform:translateY(-50%);z-index:500;display:flex;flex-direction:column;gap:9px}
.ndot{
  width:7px;height:7px;border-radius:50%;
  background:rgba(255,255,255,.22);
  border:1.5px solid rgba(255,255,255,.38);
  cursor:pointer;
  /* Only composited transitions */
  transition:transform .25s, opacity .25s, filter .25s;
  pointer-events:auto;
}
.ndot.active{
  background:var(--gold);
  border-color:rgba(255,215,0,.8);
  transform:scale(1.5);
  /* filter: drop-shadow is composited */
  filter:drop-shadow(0 0 5px rgba(255,215,0,.8));
}
#char-hud{position:fixed;top:0;left:50%;transform:translateX(-50%);z-index:400;opacity:0;pointer-events:none;display:flex;align-items:center;gap:10px;
  background:rgba(13,0,37,.7);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.1);
  border-radius:0 0 18px 18px;padding:9px 22px;box-shadow:0 8px 32px rgba(103,58,183,.3)}
#char-hud .he{font-size:1.5rem}
#char-hud .hl{font-family:var(--fq);font-size:.6rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.38)}
#char-hud .hn{font-family:var(--fd);font-size:.92rem;color:#fff}

/* ═══════════════════════════════════════════
   SCENE 1 — LOBBY
═══════════════════════════════════════════ */
.lobby-card{border-radius:var(--r4);padding:clamp(32px,5vw,60px) clamp(24px,6vw,68px);text-align:center;max-width:500px;width:90vw;position:relative;z-index:2;
  box-shadow:0 2px 0 rgba(255,255,255,.12) inset,0 28px 70px rgba(13,0,37,.75),0 0 0 1px rgba(255,255,255,.06)}
.gem-crown{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:2px}
.gc-side{font-size:1.7rem;animation:gcF 4s ease-in-out infinite}.gc-side:last-child{animation-delay:-2s}
@keyframes gcF{0%,100%{transform:translateY(0) rotate(-8deg)}50%{transform:translateY(-8px) rotate(8deg)}}
.gem-main{font-size:5rem;display:block;filter:drop-shadow(0 0 28px rgba(255,215,0,.9)) drop-shadow(0 0 55px rgba(235,182,203,.6));animation:gmH 3s ease-in-out infinite}
@keyframes gmH{0%,100%{transform:scale(1) rotate(-3deg)}50%{transform:scale(1.1) rotate(3deg);filter:drop-shadow(0 0 48px rgba(255,215,0,1)) drop-shadow(0 0 80px rgba(235,182,203,.9))}}
.lby-ey{font-family:var(--fq);font-size:.7rem;font-weight:700;letter-spacing:.35em;text-transform:uppercase;color:rgba(255,215,0,.7);margin-bottom:7px}
.lby-title{font-family:var(--fd);font-size:clamp(2.8rem,6vw,4.2rem);line-height:1;color:transparent;background:linear-gradient(135deg,#fff 0%,var(--lav) 40%,var(--pink) 70%,#fff 100%);-webkit-background-clip:text;background-clip:text;filter:drop-shadow(0 4px 18px rgba(103,58,183,.5));margin-bottom:5px}
.lby-sub{font-family:var(--fq);font-size:.85rem;font-weight:600;color:rgba(255,255,255,.48);letter-spacing:.06em;margin-bottom:32px}.lby-sub em{color:var(--pink);font-style:normal}
.deco-l,.deco-r{position:absolute;top:50%;transform:translateY(-50%);font-size:3.5rem;opacity:.16;pointer-events:none;animation:dF 6s ease-in-out infinite}
.deco-l{left:-72px}.deco-r{right:-72px;animation-delay:-3s}
@keyframes dF{0%,100%{transform:translateY(-50%) scale(1)}50%{transform:translateY(calc(-50% - 14px)) scale(1.06)}}
.lby-stats{display:flex;gap:9px;justify-content:center;margin-top:24px;flex-wrap:wrap}
.stat-pill{display:flex;align-items:center;gap:6px;padding:6px 14px;border-radius:999px;background:rgba(255,255,255,.055);border:1px solid rgba(255,255,255,.11);font-family:var(--fq);font-size:.72rem;font-weight:700;color:rgba(255,255,255,.68);letter-spacing:.04em;backdrop-filter:blur(10px)}

/* ═══════════════════════════════════════════
   SCENE 2 — CHARACTER SELECT
═══════════════════════════════════════════ */
.s2-wrap{width:100%;max-width:1000px;display:flex;flex-direction:column;align-items:center;gap:18px}
.sc-hdr{text-align:center}
.sc-ey{font-family:var(--fq);font-size:.68rem;font-weight:700;letter-spacing:.35em;text-transform:uppercase;color:var(--gold);opacity:.8;margin-bottom:5px}
.sc-title{font-family:var(--fd);font-size:clamp(1.9rem,4vw,3rem);color:transparent;background:linear-gradient(135deg,#fff 0%,var(--lav) 50%,var(--pink) 100%);-webkit-background-clip:text;background-clip:text;filter:drop-shadow(0 3px 14px rgba(103,58,183,.5))}
.char-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;width:100%}
@media(min-width:900px){.char-grid{grid-template-columns:repeat(6,1fr)}}

/* CHAR CARD */
.ccard{border-radius:22px;padding:22px 14px 18px;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:9px;position:relative;overflow:hidden;transform-style:preserve-3d;
  will-change:transform; /* pre-promote to compositor layer */
  box-shadow:0 7px 0 rgba(0,0,0,.4),0 20px 50px rgba(13,0,37,.6)}
.ccard::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--cs);border-radius:22px 22px 0 0;box-shadow:0 0 18px 4px var(--csg)}
.ccard.c1{background:linear-gradient(145deg,rgba(255,100,160,.14),rgba(103,58,183,.1));--cs:linear-gradient(90deg,#FF6BA8,#FFB3C8);--csg:rgba(255,107,168,.6)}
.ccard.c2{background:linear-gradient(145deg,rgba(67,217,200,.14),rgba(103,58,183,.1));--cs:linear-gradient(90deg,#43D9C8,#A8EDEA);--csg:rgba(67,217,200,.6)}
.ccard.c3{background:linear-gradient(145deg,rgba(255,193,7,.14),rgba(103,58,183,.1));--cs:linear-gradient(90deg,#FFD700,#FFC107);--csg:rgba(255,215,0,.6)}
.ccard.c4{background:linear-gradient(145deg,rgba(116,185,255,.14),rgba(103,58,183,.1));--cs:linear-gradient(90deg,#74B9FF,#A8EDEA);--csg:rgba(116,185,255,.6)}
.ccard.c5{background:linear-gradient(145deg,rgba(108,92,231,.18),rgba(103,58,183,.1));--cs:linear-gradient(90deg,#a29bfe,#6c5ce7);--csg:rgba(108,92,231,.6)}
.ccard.c6{background:linear-gradient(145deg,rgba(255,159,67,.14),rgba(103,58,183,.1));--cs:linear-gradient(90deg,#FF9F43,#EE5A24);--csg:rgba(255,159,67,.6)}

/* avatar */
.avs{width:80px;height:80px;position:relative;display:flex;align-items:center;justify-content:center}
.av-ro{position:absolute;inset:-7px;border-radius:50%;border:2px solid rgba(255,255,255,.14);animation:rRot 8s linear infinite}
.av-ro::before{content:'';position:absolute;top:-3px;left:50%;width:5px;height:5px;border-radius:50%;background:var(--rc);transform:translateX(-50%);box-shadow:0 0 9px 3px var(--rc)}
.ccard.c1 .av-ro{--rc:#FF6BA8}.ccard.c2 .av-ro{--rc:#43D9C8}.ccard.c3 .av-ro{--rc:#FFD700}
.ccard.c4 .av-ro{--rc:#74B9FF}.ccard.c5 .av-ro{--rc:#a29bfe}.ccard.c6 .av-ro{--rc:#FF9F43}
.av-ri{position:absolute;inset:0;border-radius:50%;border:1.5px dashed rgba(255,255,255,.09);animation:rRot 5s linear infinite reverse}
.av-gl{position:absolute;inset:8px;border-radius:50%;background:var(--ag);filter:blur(11px);opacity:.55;animation:gpuls 3s ease-in-out infinite}
.ccard.c1 .av-gl{--ag:radial-gradient(circle,#FF6BA8,transparent)}.ccard.c2 .av-gl{--ag:radial-gradient(circle,#43D9C8,transparent)}
.ccard.c3 .av-gl{--ag:radial-gradient(circle,#FFD700,transparent)}.ccard.c4 .av-gl{--ag:radial-gradient(circle,#74B9FF,transparent)}
.ccard.c5 .av-gl{--ag:radial-gradient(circle,#a29bfe,transparent)}.ccard.c6 .av-gl{--ag:radial-gradient(circle,#FF9F43,transparent)}
@keyframes rRot{0%{transform:rotate(0deg)}100%{transform:rotate(360deg)}}
@keyframes gpuls{0%,100%{opacity:.4;transform:scale(.9)}50%{opacity:.8;transform:scale(1.1)}}
.av-em{font-size:3.4rem;position:relative;z-index:2;filter:drop-shadow(0 4px 12px rgba(0,0,0,.28));transition:transform .3s}
.av-sh{position:absolute;bottom:-5px;left:50%;transform:translateX(-50%);width:50px;height:11px;border-radius:50%;background:rgba(0,0,0,.28);filter:blur(5px)}
.c-name{font-family:var(--fd);font-size:1.05rem;color:#fff;text-shadow:0 2px 10px rgba(0,0,0,.28)}
.c-class{font-family:var(--fq);font-size:.6rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.5)}
.c-tags{display:flex;gap:4px;flex-wrap:wrap;justify-content:center}
.ctag{font-family:var(--fq);font-size:.56rem;font-weight:700;padding:2px 7px;border-radius:999px;letter-spacing:.05em;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.13);color:rgba(255,255,255,.65)}
.c-stats{width:100%;display:flex;flex-direction:column;gap:5px}
.sr{display:flex;align-items:center;gap:6px;font-family:var(--fq);font-size:.58rem;font-weight:700;color:rgba(255,255,255,.55)}
.slbl{width:30px;text-transform:uppercase;letter-spacing:.05em;flex-shrink:0}
.strk{flex:1;height:4px;background:rgba(0,0,0,.25);border-radius:999px;overflow:hidden}
.sfill{height:100%;border-radius:999px;box-shadow:0 0 7px 1px var(--sg)}
.ccard.c1 .sfill{background:linear-gradient(90deg,#FF6BA8,#FFB3C8);--sg:#FF6BA8}
.ccard.c2 .sfill{background:linear-gradient(90deg,#43D9C8,#A8EDEA);--sg:#43D9C8}
.ccard.c3 .sfill{background:linear-gradient(90deg,#FFD700,#FFC107);--sg:#FFD700}
.ccard.c4 .sfill{background:linear-gradient(90deg,#74B9FF,#A8EDEA);--sg:#74B9FF}
.ccard.c5 .sfill{background:linear-gradient(90deg,#a29bfe,#6c5ce7);--sg:#a29bfe}
.ccard.c6 .sfill{background:linear-gradient(90deg,#FF9F43,#EE5A24);--sg:#FF9F43}
.c-chip{position:absolute;top:9px;right:9px;font-family:var(--fq);font-size:.55rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:3px 8px;border-radius:999px;background:rgba(255,215,0,.14);border:1px solid rgba(255,215,0,.32);color:var(--gold);opacity:0;transition:opacity .2s}
.ccard:hover .c-chip,.ccard.selected .c-chip{opacity:1}
/* outline is composited unlike box-shadow */
.ccard.selected{outline:2px solid var(--gold);outline-offset:2px;filter:drop-shadow(0 0 12px rgba(255,215,0,.5))!important}

/* ═══════════════════════════════════════════
   SCENE 3 — GAME SELECT
═══════════════════════════════════════════ */
.s3-wrap{width:100%;max-width:700px;display:flex;flex-direction:column;align-items:center;gap:18px}
.glist{width:100%;display:flex;flex-direction:column;gap:12px}
.gcard{display:grid;grid-template-columns:70px 1fr auto;align-items:center;gap:16px;border-radius:var(--r2);padding:16px 18px;cursor:pointer;position:relative;overflow:hidden;
  transition:transform .12s ease;will-change:transform;contain:layout style}
.gcard:hover{transform:translateX(7px)}.gcard:active{transform:translateX(4px) scale(.98)}
.gcard::before{content:'';position:absolute;left:0;top:0;bottom:0;width:4px;background:var(--ga);border-radius:var(--r2) 0 0 var(--r2);box-shadow:4px 0 18px var(--ga)}
.gcard::after{content:'›';position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:1.5rem;color:rgba(255,255,255,.28);font-weight:900;transition:right .18s,color .18s}
.gcard:hover::after{right:10px;color:rgba(255,255,255,.85)}
.gcard.g1{--ga:#FF6BA8}.gcard.g2{--ga:#FFD700}.gcard.g3{--ga:#43D9C8}
.g-icon{width:70px;height:70px;border-radius:var(--r1);display:flex;align-items:center;justify-content:center;background:rgba(255,255,255,.07);border:1.5px solid rgba(255,255,255,.12);font-size:2.4rem;transition:transform .2s;box-shadow:inset 0 1px 0 rgba(255,255,255,.1)}
.gcard:hover .g-icon{transform:scale(1.1) rotate(-6deg)}
.g-info .g-name{font-family:var(--fd);font-size:1.02rem;color:#fff;margin-bottom:2px}
.g-info .g-desc{font-family:var(--fq);font-size:.7rem;font-weight:600;color:rgba(255,255,255,.48);margin-bottom:6px}
.g-meta{display:flex;align-items:center;gap:7px}
.g-stars{font-size:.72rem;letter-spacing:-1px}
.g-diff{font-family:var(--fq);font-size:.58rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;padding:2px 8px;border-radius:999px;border:1px solid}
.dE{color:#6EE7A0;border-color:rgba(110,231,160,.35);background:rgba(110,231,160,.1)}
.dM{color:#FBBF24;border-color:rgba(251,191,36,.35);background:rgba(251,191,36,.1)}
.dH{color:#F87171;border-color:rgba(248,113,113,.35);background:rgba(248,113,113,.1)}
.g-pl{font-family:var(--fq);font-size:.65rem;font-weight:700;color:rgba(255,255,255,.32);letter-spacing:.05em;white-space:nowrap;padding-right:26px}

/* ═══════════════════════════════════════════
   SCENE 4 — GAME ARENA
═══════════════════════════════════════════ */
.scene-4{z-index:20;background:#000}
#game-wrap{position:relative;width:100%;height:100%;display:flex;align-items:center;justify-content:center}
#game-canvas{display:block;max-width:100%;max-height:100%;border-radius:0;image-rendering:pixelated}
/* Game HUD — fixed dimensions prevent layout shifts on text update */
#game-hud{position:absolute;top:0;left:0;right:0;z-index:30;display:flex;align-items:center;justify-content:space-between;padding:14px 20px;
  background:linear-gradient(180deg,rgba(0,0,0,.75) 0%,transparent 100%);pointer-events:none}
.gh-left{display:flex;align-items:center;gap:12px}
.gh-char{font-size:1.6rem;filter:drop-shadow(0 0 10px rgba(255,215,0,.7))}
.gh-score-lbl{font-family:var(--fq);font-size:.6rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.4)}
.gh-score-val{font-family:var(--fd);font-size:1.5rem;color:#fff;line-height:1;text-shadow:0 0 20px rgba(255,215,0,.6)}
/* Fixed min-width prevents layout shift when content changes */
.gh-mid{display:flex;align-items:center;gap:8px;min-width:120px;justify-content:center}
.gh-life{font-size:1.3rem;min-width:60px;text-align:center;animation:lifeP 2s ease-in-out infinite}
@keyframes lifeP{0%,100%{filter:drop-shadow(0 0 4px rgba(255,100,100,.5))}50%{filter:drop-shadow(0 0 10px rgba(255,100,100,.9))}}
.gh-timer{font-family:var(--fd);font-size:1.2rem;color:var(--gold);min-width:40px;text-align:center;text-shadow:0 0 14px rgba(255,215,0,.7)}
.gh-right{display:flex;gap:9px;pointer-events:auto}
.gh-btn{font-family:var(--fd);font-size:.8rem;color:rgba(255,255,255,.7);background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:999px;padding:6px 14px;cursor:pointer;backdrop-filter:blur(10px);transition:all .2s}
.gh-btn:hover{background:rgba(255,255,255,.18);color:#fff}

/* Game Over / Win overlay */
#game-over{position:absolute;inset:0;z-index:35;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;
  background:rgba(13,0,37,.82);backdrop-filter:blur(16px);opacity:0;pointer-events:none}
#game-over .go-emoji{font-size:5rem;animation:goE 1s ease-in-out infinite alternate}
@keyframes goE{0%{transform:scale(1) rotate(-5deg)}100%{transform:scale(1.1) rotate(5deg)}}
#game-over .go-title{font-family:var(--fd);font-size:clamp(2rem,5vw,3.5rem);color:transparent;background:linear-gradient(135deg,var(--gold),var(--pink));-webkit-background-clip:text;background-clip:text;filter:drop-shadow(0 0 20px rgba(255,215,0,.5))}
#game-over .go-score{font-family:var(--fq);font-size:1.1rem;font-weight:700;color:rgba(255,255,255,.7)}
#game-over .go-score span{color:var(--gold);font-size:1.5rem}
#game-over .go-btns{display:flex;gap:12px;margin-top:8px}
#game-over .go-new{font-family:var(--fq);font-size:.65rem;font-weight:700;color:rgba(255,255,255,.4);letter-spacing:.1em}
#game-over .go-new span{color:var(--gold)}

/* Pause overlay */
#game-pause{position:absolute;inset:0;z-index:34;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:22px;
  background:rgba(13,0,37,.78);backdrop-filter:blur(20px);opacity:0;pointer-events:none}
#game-pause .gp-title{font-family:var(--fd);font-size:3rem;color:#fff}
#game-pause .gp-hint{font-family:var(--fq);font-size:.82rem;color:rgba(255,255,255,.45);letter-spacing:.08em}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;font-family:var(--fd);font-size:1rem;letter-spacing:.02em;cursor:pointer;border:none;outline:none;border-radius:var(--r2);padding:13px 28px;position:relative;overflow:hidden;
  /* only transition transform — composited, no reflow */
  transition:transform .08s ease;will-change:transform}
.btn::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.14) 0%,transparent 55%);border-radius:inherit}
.btn-pur{color:#fff;background:linear-gradient(135deg,#8B5CF6,var(--pur),#4527A0);box-shadow:0 7px 0 #2d1069,0 12px 32px rgba(103,58,183,.5),inset 0 1px 0 rgba(255,255,255,.22)}
.btn-pur:active{transform:translateY(5px) scale(.96)!important;box-shadow:0 2px 0 #2d1069,0 5px 16px rgba(103,58,183,.4)!important}
.btn-pink{color:var(--pur-d);background:linear-gradient(135deg,var(--pink2),var(--pink),#D48FAA);box-shadow:0 7px 0 #8a4d72,0 12px 32px rgba(212,143,170,.4),inset 0 1px 0 rgba(255,255,255,.32)}
.btn-pink:active{transform:translateY(5px) scale(.96)!important;box-shadow:0 2px 0 #8a4d72!important}
.btn-gold{color:#3a1c00;background:linear-gradient(135deg,#FFE066,var(--gold),var(--gold2));box-shadow:0 7px 0 #c68a00,0 12px 32px rgba(255,215,0,.35),inset 0 1px 0 rgba(255,255,255,.4)}
.btn-gold:active{transform:translateY(5px) scale(.96)!important}
.btn-ghost{color:rgba(255,255,255,.78);background:rgba(255,255,255,.07);border:1.5px solid rgba(255,255,255,.17);box-shadow:0 4px 0 rgba(0,0,0,.3),0 8px 22px rgba(0,0,0,.18);backdrop-filter:blur(10px);font-size:.88rem;padding:10px 20px}
.btn-ghost:active{transform:translateY(3px) scale(.97)!important}
.bico{font-size:1.15em;line-height:1}
.sfoot{display:flex;gap:12px;align-items:center}

/* START BTN */
.btn-start{display:inline-flex;align-items:center;justify-content:center;gap:12px;font-family:var(--fd);font-size:1.4rem;letter-spacing:.03em;color:#fff;cursor:pointer;border:none;outline:none;border-radius:var(--r3);padding:17px 50px;position:relative;overflow:hidden;
  background:linear-gradient(135deg,#9C4DE8,var(--pur),#4527A0);
  box-shadow:0 10px 0 #2d1069,0 16px 46px rgba(103,58,183,.6),inset 0 1px 0 rgba(255,255,255,.28),inset 0 -2px 0 rgba(0,0,0,.18);
  transition:transform .08s}
.btn-start::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,.14) 0%,transparent 50%);border-radius:inherit}
.btn-start:active{transform:translateY(6px) scale(.97)!important;box-shadow:0 4px 0 #2d1069,0 7px 22px rgba(103,58,183,.5)!important}
.btn-start::after{content:'';position:absolute;inset:0;border-radius:inherit;background:radial-gradient(circle at 50% 50%,rgba(255,255,255,.22) 0%,transparent 70%);opacity:0;transition:opacity .3s}
.btn-start:hover::after{opacity:1}
.bs-icon{font-size:1.55rem;filter:drop-shadow(0 0 8px rgba(255,215,0,.8));animation:rktB 2s ease-in-out infinite}
@keyframes rktB{0%,100%{transform:translateY(0) rotate(-8deg)}50%{transform:translateY(-4px) rotate(-12deg)}}

/* CONFETTI */
.cfp{position:fixed;pointer-events:none;z-index:9000;border-radius:2px}

/* RESPONSIVE */
@media(max-width:640px){
  .char-grid{grid-template-columns:repeat(2,1fr)}
  .c-stats{display:none}
  .avs{width:60px;height:60px}.av-em{font-size:2.6rem}
  .gcard{grid-template-columns:52px 1fr auto}
  .g-icon{width:52px;height:52px;font-size:1.8rem}
  .deco-l,.deco-r{display:none}
  #snav{display:none}
}
@media(max-width:400px){.char-grid{grid-template-columns:repeat(2,1fr)}}
</style>
</head>
<body>
<div id="cur"></div><div id="curt"></div>

<!-- BOOT -->
<div id="boot">
  <div class="boot-logo" id="blogo">✦ Wonderland Play ✦<small>MAGICAL ADVENTURE AWAITS</small></div>
  <div class="boot-bw"><div class="boot-bf" id="bbf"></div></div>
  <div class="boot-st" id="bst">Loading magic…</div>
</div>

<!-- HUD -->
<div id="hud">
  <div class="hud-logo">✦ Wonderland</div>
  <div class="hud-coins">🪙 <span id="cc">0</span></div>
</div>
<nav id="snav">
  <div class="ndot active" data-s="1"></div>
  <div class="ndot" data-s="2"></div>
  <div class="ndot" data-s="3"></div>
</nav>
<div id="char-hud"><span class="he" id="chhe">🧚</span><div><div class="hl">Playing as</div><div class="hn" id="chhn">Starfire</div></div></div>

<!-- WORLD -->
<div id="world">
  <div id="wbg"></div>
  <canvas id="pcanvas"></canvas>
  <div class="spl" aria-hidden="true">
    <div class="sp" style="left:5%;--sd:11s;--sdy:0s;--ss:1.4rem"><span>✦</span></div>
    <div class="sp" style="left:14%;--sd:8s;--sdy:1.5s;--ss:.9rem"><span>✧</span></div>
    <div class="sp" style="left:23%;--sd:13s;--sdy:3s;--ss:1.6rem"><span>✨</span></div>
    <div class="sp" style="left:36%;--sd:9s;--sdy:.7s;--ss:2rem"><span>⭐</span></div>
    <div class="sp" style="left:50%;--sd:7s;--sdy:4.2s;--ss:.8rem"><span>✦</span></div>
    <div class="sp" style="left:62%;--sd:12s;--sdy:1.8s;--ss:1.5rem"><span>✧</span></div>
    <div class="sp" style="left:74%;--sd:8s;--sdy:5.5s;--ss:1rem"><span>✨</span></div>
    <div class="sp" style="left:85%;--sd:10s;--sdy:.4s;--ss:1.8rem"><span>⭐</span></div>
    <div class="sp" style="left:93%;--sd:9s;--sdy:2.5s;--ss:1.2rem"><span>✦</span></div>
    <div class="sp" style="left:30%;--sd:14s;--sdy:6s;--ss:.7rem"><span>✧</span></div>
    <div class="sp" style="left:57%;--sd:7s;--sdy:2.1s;--ss:2.2rem"><span>✨</span></div>
    <div class="sp" style="left:44%;--sd:11s;--sdy:3.8s;--ss:.9rem"><span>⭐</span></div>
  </div>

  <!-- ╔═══════════════════════════════╗
       ║       SCENE 1 — LOBBY        ║
       ╚═══════════════════════════════╝ -->
  <section class="scene" id="s1">
    <div class="lobby-card glass gg">
      <div class="deco-l" aria-hidden="true">🌙</div>
      <div class="deco-r" aria-hidden="true">⭐</div>
      <div class="gem-crown" aria-hidden="true">
        <span class="gc-side">🌟</span><span class="gem-main">💎</span><span class="gc-side">🌟</span>
      </div>
      <p class="lby-ey" id="ly-ey">✦ Welcome to ✦</p>
      <h1 class="lby-title" id="ly-ti">Wonderland Play!</h1>
      <p class="lby-sub" id="ly-su">A magical world of <em>games & adventure</em></p>
      <button class="btn-start" id="btn-start"><span class="bs-icon" aria-hidden="true">🚀</span>Start Adventure</button>
      <div class="lby-stats" id="ly-st">
        <div class="stat-pill">🎮 3 Epic Games</div>
        <div class="stat-pill">🦸 6 Heroes</div>
        <div class="stat-pill">⭐ Ages 4+</div>
        <div class="stat-pill">🏆 High Scores</div>
      </div>
    </div>
  </section>

  <!-- ╔═══════════════════════════════╗
       ║   SCENE 2 — CHAR SELECT      ║
       ╚═══════════════════════════════╝ -->
  <section class="scene scene-2" id="s2">
    <div class="s2-wrap">
      <div class="sc-hdr"><p class="sc-ey">✦ Step 1 of 2 ✦</p><h2 class="sc-title">Choose Your Hero</h2></div>
      <div class="char-grid">
        <!-- 1: Starfire -->
        <div class="ccard glass gg c1" data-char="Starfire" data-emoji="🧚" data-color="#FF6BA8" role="button" tabindex="0">
          <span class="c-chip">✓ SELECT</span>
          <div class="avs"><div class="av-ro"></div><div class="av-ri"></div><div class="av-gl"></div><span class="av-em">🧚</span><div class="av-sh"></div></div>
          <div class="c-name">Starfire</div><div class="c-class">Fairy Wizard</div>
          <div class="c-tags"><span class="ctag">✨ Magic</span><span class="ctag">💨 Speed</span></div>
          <div class="c-stats">
            <div class="sr"><span class="slbl">PWR</span><div class="strk"><div class="sfill" style="width:85%"></div></div></div>
            <div class="sr"><span class="slbl">SPD</span><div class="strk"><div class="sfill" style="width:72%"></div></div></div>
            <div class="sr"><span class="slbl">DEF</span><div class="strk"><div class="sfill" style="width:58%"></div></div></div>
          </div>
        </div>
        <!-- 2: Comet -->
        <div class="ccard glass gg c2" data-char="Comet" data-emoji="🦄" data-color="#43D9C8" role="button" tabindex="0">
          <span class="c-chip">✓ SELECT</span>
          <div class="avs"><div class="av-ro"></div><div class="av-ri"></div><div class="av-gl"></div><span class="av-em">🦄</span><div class="av-sh"></div></div>
          <div class="c-name">Comet</div><div class="c-class">Dream Runner</div>
          <div class="c-tags"><span class="ctag">⚡ Swift</span><span class="ctag">🛡 Guard</span></div>
          <div class="c-stats">
            <div class="sr"><span class="slbl">PWR</span><div class="strk"><div class="sfill" style="width:62%"></div></div></div>
            <div class="sr"><span class="slbl">SPD</span><div class="strk"><div class="sfill" style="width:95%"></div></div></div>
            <div class="sr"><span class="slbl">DEF</span><div class="strk"><div class="sfill" style="width:74%"></div></div></div>
          </div>
        </div>
        <!-- 3: Blaze -->
        <div class="ccard glass gg c3" data-char="Blaze" data-emoji="🐉" data-color="#FFD700" role="button" tabindex="0">
          <span class="c-chip">✓ SELECT</span>
          <div class="avs"><div class="av-ro"></div><div class="av-ri"></div><div class="av-gl"></div><span class="av-em">🐉</span><div class="av-sh"></div></div>
          <div class="c-name">Blaze</div><div class="c-class">Sky Dragon</div>
          <div class="c-tags"><span class="ctag">🔥 Fire</span><span class="ctag">💪 Power</span></div>
          <div class="c-stats">
            <div class="sr"><span class="slbl">PWR</span><div class="strk"><div class="sfill" style="width:96%"></div></div></div>
            <div class="sr"><span class="slbl">SPD</span><div class="strk"><div class="sfill" style="width:55%"></div></div></div>
            <div class="sr"><span class="slbl">DEF</span><div class="strk"><div class="sfill" style="width:88%"></div></div></div>
          </div>
        </div>
        <!-- 4: Marina -->
        <div class="ccard glass gg c4" data-char="Marina" data-emoji="🧜" data-color="#74B9FF" role="button" tabindex="0">
          <span class="c-chip">✓ SELECT</span>
          <div class="avs"><div class="av-ro"></div><div class="av-ri"></div><div class="av-gl"></div><span class="av-em">🧜</span><div class="av-sh"></div></div>
          <div class="c-name">Marina</div><div class="c-class">Ocean Sprite</div>
          <div class="c-tags"><span class="ctag">🌊 Wave</span><span class="ctag">💧 Heal</span></div>
          <div class="c-stats">
            <div class="sr"><span class="slbl">PWR</span><div class="strk"><div class="sfill" style="width:70%"></div></div></div>
            <div class="sr"><span class="slbl">SPD</span><div class="strk"><div class="sfill" style="width:80%"></div></div></div>
            <div class="sr"><span class="slbl">DEF</span><div class="strk"><div class="sfill" style="width:65%"></div></div></div>
          </div>
        </div>
        <!-- 5: Zappy -->
        <div class="ccard glass gg c5" data-char="Zappy" data-emoji="🤖" data-color="#a29bfe" role="button" tabindex="0">
          <span class="c-chip">✓ SELECT</span>
          <div class="avs"><div class="av-ro"></div><div class="av-ri"></div><div class="av-gl"></div><span class="av-em">🤖</span><div class="av-sh"></div></div>
          <div class="c-name">Zappy</div><div class="c-class">Robot Buddy</div>
          <div class="c-tags"><span class="ctag">⚡ Zap</span><span class="ctag">🔧 Tech</span></div>
          <div class="c-stats">
            <div class="sr"><span class="slbl">PWR</span><div class="strk"><div class="sfill" style="width:75%"></div></div></div>
            <div class="sr"><span class="slbl">SPD</span><div class="strk"><div class="sfill" style="width:68%"></div></div></div>
            <div class="sr"><span class="slbl">DEF</span><div class="strk"><div class="sfill" style="width:90%"></div></div></div>
          </div>
        </div>
        <!-- 6: Rusty -->
        <div class="ccard glass gg c6" data-char="Rusty" data-emoji="🦊" data-color="#FF9F43" role="button" tabindex="0">
          <span class="c-chip">✓ SELECT</span>
          <div class="avs"><div class="av-ro"></div><div class="av-ri"></div><div class="av-gl"></div><span class="av-em">🦊</span><div class="av-sh"></div></div>
          <div class="c-name">Rusty</div><div class="c-class">Fox Trickster</div>
          <div class="c-tags"><span class="ctag">🎭 Trick</span><span class="ctag">💨 Dash</span></div>
          <div class="c-stats">
            <div class="sr"><span class="slbl">PWR</span><div class="strk"><div class="sfill" style="width:88%"></div></div></div>
            <div class="sr"><span class="slbl">SPD</span><div class="strk"><div class="sfill" style="width:92%"></div></div></div>
            <div class="sr"><span class="slbl">DEF</span><div class="strk"><div class="sfill" style="width:48%"></div></div></div>
          </div>
        </div>
      </div>
      <div class="sfoot">
        <button class="btn btn-ghost" id="b-bk1"><span class="bico">←</span> Back</button>
        <button class="btn btn-pink" id="b-tg"><span class="bico">🎮</span> Let's Play!</button>
      </div>
    </div>
  </section>

  <!-- ╔═══════════════════════════════╗
       ║   SCENE 3 — GAME SELECT      ║
       ╚═══════════════════════════════╝ -->
  <section class="scene scene-3" id="s3">
    <div class="s3-wrap">
      <div class="sc-hdr"><p class="sc-ey">✦ Step 2 of 2 ✦</p><h2 class="sc-title">Pick Your Game!</h2></div>
      <div class="glist">
        <div class="gcard glass gg g1" data-game="bubble" data-label="Bubble Pop Frenzy">
          <div class="g-icon">🫧</div>
          <div class="g-info">
            <div class="g-name">Bubble Pop Frenzy</div>
            <div class="g-desc">Click the bubbles before they escape! Race the clock!</div>
            <div class="g-meta"><span class="g-stars">⭐⭐⭐⭐⭐</span><span class="g-diff dE">Easy</span></div>
          </div>
          <div class="g-pl">🖱 Mouse / Touch</div>
        </div>
        <div class="gcard glass gg g2" data-game="stars" data-label="Star Catcher">
          <div class="g-icon">🌟</div>
          <div class="g-info">
            <div class="g-name">Star Catcher</div>
            <div class="g-desc">Dodge the bombs, catch every falling star you can!</div>
            <div class="g-meta"><span class="g-stars">⭐⭐⭐⭐</span><span class="g-diff dM">Medium</span></div>
          </div>
          <div class="g-pl">⌨ Arrow / Touch</div>
        </div>
        <div class="gcard glass gg g3" data-game="dragon" data-label="Dragon Race">
          <div class="g-icon">🏁</div>
          <div class="g-info">
            <div class="g-name">Dragon Race</div>
            <div class="g-desc">Flap through cloud gates — how far can you soar?</div>
            <div class="g-meta"><span class="g-stars">⭐⭐⭐</span><span class="g-diff dH">Hard</span></div>
          </div>
          <div class="g-pl">Space / Tap</div>
        </div>
      </div>
      <div class="sfoot">
        <button class="btn btn-ghost" id="b-bk2"><span class="bico">←</span> Back</button>
        <button class="btn btn-ghost" id="b-home"><span class="bico">🏠</span> Home</button>
      </div>
    </div>
  </section>

  <!-- ╔═══════════════════════════════╗
       ║      SCENE 4 — GAME ARENA    ║
       ╚═══════════════════════════════╝ -->
  <section class="scene scene-4" id="s4">
    <div id="game-wrap">
      <canvas id="game-canvas"></canvas>
      <!-- Game HUD -->
      <div id="game-hud">
        <div class="gh-left">
          <span class="gh-char" id="gh-char">🧚</span>
          <div><div class="gh-score-lbl">SCORE</div><div class="gh-score-val" id="gh-score">0</div></div>
        </div>
        <div class="gh-mid">
          <span class="gh-life" id="gh-lives"></span>
          <span class="gh-timer" id="gh-timer"></span>
        </div>
        <div class="gh-right">
          <button class="gh-btn" id="gh-pause">⏸ Pause</button>
          <button class="gh-btn" id="gh-exit">✕ Exit</button>
        </div>
      </div>
      <!-- Game Over -->
      <div id="game-over">
        <div class="go-emoji" id="go-emoji">🎉</div>
        <div class="go-title" id="go-title">Game Over!</div>
        <div class="go-score">Score: <span id="go-score">0</span></div>
        <div class="go-new">Best: <span id="go-best">0</span></div>
        <div class="go-btns">
          <button class="btn btn-gold" id="go-replay"><span class="bico">🔄</span> Play Again</button>
          <button class="btn btn-ghost" id="go-back">← Games</button>
        </div>
      </div>
      <!-- Pause -->
      <div id="game-pause">
        <div class="gp-title">⏸ Paused</div>
        <button class="btn btn-pur" id="gp-resume"><span class="bico">▶</span> Resume</button>
        <div class="gp-hint">Press Space or tap to resume</div>
      </div>
    </div>
  </section>

</div><!-- /world -->

<script>
// Wait for deferred GSAP to be ready
function init(){
"use strict";
/* ══════════════════════════════════════════════════════════════
   WONDERLAND PLAY · GAME EDITION
   Vanilla JS + GSAP — 6 Characters · 3 Playable JS Games
══════════════════════════════════════════════════════════════ */
const $ = s => document.querySelector(s);
const $$ = s => [...document.querySelectorAll(s)];
const rnd = (a,b) => Math.random()*(b-a)+a;
const lerp = (a,b,t) => a+(b-a)*t;
const clamp = (v,mn,mx) => Math.min(Math.max(v,mn),mx);

/* ── Scenes & State ── */
const SC = {1:$('#s1'),2:$('#s2'),3:$('#s3'),4:$('#s4')};
let cs = 1, selChar = null, coins = 0, curGame = null;
let cx=0,cy=0,trX=0,trY=0;
const bests = {bubble:0,stars:0,dragon:0};

/* ═══════════════════════════════════════════════════
   CUSTOM CURSOR — zero-reflow RAF (direct transform only)
═══════════════════════════════════════════════════ */
const $cur=$('#cur'), $curt=$('#curt');
let curScale=1;
document.addEventListener('mousemove',e=>{cx=e.clientX;cy=e.clientY});
// Direct style.transform = composited, no layout read, no forced reflow
(function curLoop(){
  requestAnimationFrame(curLoop);
  $cur.style.transform =`translate3d(${cx}px,${cy}px,0) scale(${curScale})`;
  trX=lerp(trX,cx,.18);trY=lerp(trY,cy,.18);
  $curt.style.transform=`translate3d(${trX}px,${trY}px,0)`;
})();
document.addEventListener('mouseover',e=>{
  const isHover=!!e.target.closest('button,.ccard,.gcard,.ndot,.gh-btn');
  $cur.classList.toggle('h',isHover);
  curScale=isHover?1.8:$cur.classList.contains('game-mode')?0.7:1;
});

/* ═══════════════════════════════════════════════════
   AMBIENT PARTICLE CANVAS
   Optimised: 80 particles (was 160), guarded radius,
   pauses automatically when game scene (s4) is active
═══════════════════════════════════════════════════ */
(function(){
  const cv=$('#pcanvas'),ctx=cv.getContext('2d',{alpha:true});
  let W,H,parts=[],pRunning=true;
  const resize=()=>{W=cv.width=innerWidth;H=cv.height=innerHeight};
  resize();addEventListener('resize',resize);
  const COLS=['rgba(255,215,0,','rgba(235,182,203,','rgba(230,230,250,','rgba(67,217,200,','rgba(255,255,255,'];
  const mk=()=>({x:rnd(0,W),y:rnd(0,H),vx:rnd(-.1,.1),vy:rnd(-.2,-.05),r:rnd(1,2.4),life:rnd(.3,1),decay:rnd(.0008,.0025),color:COLS[0|rnd(0,COLS.length)],tw:rnd(0,Math.PI*2)});
  for(let i=0;i<80;i++){const p=mk();p.life=rnd(0,1);parts.push(p)}
  // Pause particles in game to give game loop the full budget
  const observer=new MutationObserver(()=>{
    pRunning=$('#s4').style.opacity!=='1'&&$('#s4').style.opacity!=='';
  });
  observer.observe($('#s4'),{attributes:true,attributeFilter:['style']});
  (function draw(){
    requestAnimationFrame(draw);
    if(!pRunning&&cs===4){ctx.clearRect(0,0,W,H);return}
    ctx.clearRect(0,0,W,H);
    parts.forEach((p,i)=>{
      p.tw+=.02;p.x+=p.vx;p.y+=p.vy;p.life-=p.decay;
      const a=Math.max(0,p.life*(.5+.5*Math.sin(p.tw)));
      const r=Math.max(0.01,p.r); // guard negative radius
      ctx.beginPath();ctx.arc(p.x,p.y,r,0,Math.PI*2);
      ctx.fillStyle=p.color+a+')';ctx.fill();
      if(p.life<=0||p.y<-10)parts[i]=mk();
    });
  })();
})();

/* ═══════════════════════════════════════════════════
   BOOT SEQUENCE
═══════════════════════════════════════════════════ */
const bMsgs=['Planting magic seeds…','Waking up the fairies…','Polishing the stars…','Loading game engines…','Opening the portal…','Welcome!'];
let bIdx=0;
gsap.from('#blogo',{opacity:0,y:28,scale:.9,duration:1,ease:'back.out(1.7)'});
gsap.to('#bbf',{width:'100%',duration:3,ease:'none',
  onUpdate(){const p=parseFloat($('#bbf').style.width)||0;const i=Math.floor(p/100*bMsgs.length);if(i!==bIdx&&bMsgs[i]){bIdx=i;$('#bst').textContent=bMsgs[i]}}
});
gsap.to('#boot',{opacity:0,scale:1.04,duration:.55,ease:'power2.in',delay:3.3,onComplete(){$('#boot').style.display='none';enterWorld()}});

function enterWorld(){
  gsap.to(['.hud-logo','.hud-coins'],{opacity:1,y:0,duration:.6,stagger:.1,ease:'power2.out'});
  const tl=gsap.timeline();
  tl.from(SC[1],{opacity:0,scale:.88,duration:.8,ease:'back.out(1.5)'})
    .from('#ly-ey',{opacity:0,y:10,duration:.38},'-=.35')
    .from('#ly-ti',{opacity:0,y:16,duration:.48,ease:'back.out(1.4)'},'-=.2')
    .from('#ly-su',{opacity:0,y:10,duration:.38},'-=.18')
    .from('#btn-start',{opacity:0,y:14,scale:.9,duration:.48,ease:'back.out(2)'},'-=.15')
    .from('#ly-st > *',{opacity:0,y:8,duration:.32,stagger:.07},'-=.18');
  gsap.to('.gem-main',{y:-14,duration:2,ease:'sine.inOut',yoyo:true,repeat:-1});
}

/* ═══════════════════════════════════════════════════
   SCENE TRANSITIONS
═══════════════════════════════════════════════════ */
function goTo(from,to,mode='zoom'){
  if(from===to)return;
  const fEl=SC[from],tEl=SC[to];
  const tl=gsap.timeline();
  const exits={
    zoom:{scale:5,opacity:0,duration:.48,ease:'power2.in'},
    left:{x:'-110%',opacity:0,duration:.42,ease:'power3.in'},
    right:{x:'110%',opacity:0,duration:.42,ease:'power3.in'},
    shrink:{scale:.1,opacity:0,duration:.38,ease:'power2.in'}
  };
  const ex=exits[mode]||exits.zoom;
  tl.to(fEl,{...ex,onComplete(){gsap.set(fEl,{pointerEvents:'none',scale:1,x:0,opacity:0})}});
  tl.fromTo(tEl,{scale:.22,opacity:0,y:0},{scale:1,opacity:1,duration:.68,ease:'back.out(1.7)',
    onStart(){gsap.set(tEl,{pointerEvents:'auto'});
      gsap.from(tEl.querySelectorAll('.ccard,.gcard,.btn,.sc-hdr,.stat-pill'),{y:22,opacity:0,duration:.45,stagger:.07,ease:'back.out(1.5)',delay:.12,clearProps:'all'})
    }},'-=.1');
  cs=to;updateDots(to);
}

/* ═══════════════════════════════════════════════════
   BUTTON WIRING
═══════════════════════════════════════════════════ */
$('#btn-start').addEventListener('click',()=>{ripple($('#btn-start'));goTo(1,2,'zoom')});
$('#b-bk1').addEventListener('click',()=>goTo(2,1,'right'));
$('#b-tg').addEventListener('click',()=>{
  if(!selChar){gsap.to('.char-grid',{keyframes:{x:[-10,10,-8,8,-4,4,0]},duration:.48,ease:'none'});flash('Choose a hero first! ✨');return}
  goTo(2,3,'left');
});
$('#b-bk2').addEventListener('click',()=>goTo(3,2,'right'));
$('#b-home').addEventListener('click',()=>{
  stopGame();
  gsap.to('#char-hud',{opacity:0,y:-20,duration:.4,pointerEvents:'none'});
  [SC[2],SC[3],SC[4]].forEach(s=>gsap.set(s,{opacity:0,scale:.22,x:0,pointerEvents:'none'}));
  selChar=null;
  $$('.ccard').forEach(c=>{c.classList.remove('selected');gsap.to(c,{opacity:1,duration:.3})});
  coins=0;$('#cc').textContent='0';
  goTo(cs,1,'shrink');
});
$('#gh-exit').addEventListener('click',()=>exitGame());
$('#gh-pause').addEventListener('click',()=>togglePause());
$('#go-replay').addEventListener('click',()=>startGame(curGame));
$('#go-back').addEventListener('click',()=>exitGame());
$('#gp-resume').addEventListener('click',()=>togglePause());
$$('.btn,.btn-start').forEach(b=>{
  b.addEventListener('mouseenter',()=>gsap.to(b,{y:-3,duration:.2,ease:'power2.out'}));
  b.addEventListener('mouseleave',()=>gsap.to(b,{y:0,duration:.38,ease:'elastic.out(1,.4)'}));
});

/* ═══════════════════════════════════════════════════
   CHARACTER CARDS
   Optimised: cache getBoundingClientRect (avoid forced
   layout on every mousemove), RAF-throttle tilt update
═══════════════════════════════════════════════════ */
$$('.ccard').forEach(card=>{
  let cardRect=null, tiltRAF=0;
  // Cache rect on enter (one read), update on resize
  card.addEventListener('mouseenter',()=>{
    cardRect=card.getBoundingClientRect();
    gsap.to(card.querySelector('.av-em'),{y:-6,duration:.3,ease:'back.out(2)'});
    gsap.to(card.querySelector('.av-gl'),{opacity:.9,scale:1.2,duration:.3});
  });
  card.addEventListener('mousemove',e=>{
    if(!cardRect)return;
    cancelAnimationFrame(tiltRAF);
    tiltRAF=requestAnimationFrame(()=>{
      const x=((e.clientX-cardRect.left)/cardRect.width-.5)*2;
      const y=((e.clientY-cardRect.top)/cardRect.height-.5)*2;
      gsap.to(card,{rotateY:x*16,rotateX:-y*11,scale:1.06,duration:.25,ease:'power2.out',transformPerspective:900,transformOrigin:'center center'});
    });
  });
  card.addEventListener('mouseleave',()=>{
    cardRect=null;cancelAnimationFrame(tiltRAF);
    gsap.to(card,{rotateY:0,rotateX:0,scale:1,duration:.5,ease:'elastic.out(1,.5)',transformPerspective:900});
    gsap.to(card.querySelector('.av-em'),{y:0,duration:.4,ease:'elastic.out(1,.4)'});
    gsap.to(card.querySelector('.av-gl'),{opacity:.55,scale:1,duration:.3});
  });
  card.addEventListener('click',()=>selectChar(card));
  card.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();selectChar(card)}});
});

function selectChar(card){
  selChar={emoji:card.dataset.emoji,name:card.dataset.char,color:card.dataset.color};
  gsap.timeline().to(card,{scale:.92,duration:.1,ease:'power2.in'}).to(card,{scale:1.08,duration:.32,ease:'back.out(3)'}).to(card,{scale:1,duration:.22});
  $$('.ccard').forEach(c=>{c.classList.remove('selected');gsap.to(c,{opacity:c===card?1:.32,duration:.3})});
  card.classList.add('selected');
  confettiBurst(card);
  $('#chhe').textContent=selChar.emoji;
  $('#chhn').textContent=selChar.name;
  gsap.to('#char-hud',{opacity:1,y:0,duration:.5,ease:'back.out(1.5)',pointerEvents:'auto'});
  addCoins(15);
}

/* Game card wiring */
$$('.gcard').forEach(card=>{
  card.addEventListener('click',()=>{
    const id=card.dataset.game;
    gsap.timeline().to(card,{scale:.95,x:8,duration:.1}).to(card,{scale:1.03,x:0,duration:.28,ease:'back.out(2)'}).to(card,{scale:1,duration:.18});
    setTimeout(()=>launchGame(id,card.dataset.label),220);
  });
});

function launchGame(id,label){
  curGame=id;
  $cur.classList.add('game-mode');curScale=0.7;
  gsap.to('#snav',{opacity:0,duration:.3});
  goTo(3,4,'zoom');
  setTimeout(()=>startGame(id),700);
}
function exitGame(){
  stopGame();$cur.classList.remove('game-mode');curScale=1;
  gsap.to('#snav',{opacity:1,duration:.3});
  gsap.set($('#game-over'),{opacity:0,pointerEvents:'none'});
  gsap.set($('#game-pause'),{opacity:0,pointerEvents:'none'});
  goTo(4,3,'shrink');
}

/* ═══════════════════════════════════════════════════
   NAV DOTS & HELPERS
═══════════════════════════════════════════════════ */
function updateDots(n){$$('.ndot').forEach(d=>d.classList.toggle('active',+d.dataset.s===n))}
function ripple(btn){
  const el=document.createElement('span');
  const r=btn.getBoundingClientRect();
  const sz=r.width*2;
  Object.assign(el.style,{position:'absolute',borderRadius:'50%',background:'rgba(255,255,255,.22)',width:sz+'px',height:sz+'px',left:r.width/2-sz/2+'px',top:r.height/2-sz/2+'px',pointerEvents:'none'});
  btn.style.position='relative';btn.appendChild(el);
  gsap.fromTo(el,{scale:0,opacity:1},{scale:1,opacity:0,duration:.6,ease:'power2.out',onComplete:()=>el.remove()});
}
function flash(txt){
  const el=document.createElement('div');
  Object.assign(el.style,{position:'fixed',bottom:'80px',left:'50%',transform:'translateX(-50%)',fontFamily:"'Fredoka One',cursive",fontSize:'1rem',color:'#fff',background:'rgba(103,58,183,.88)',backdropFilter:'blur(14px)',border:'1px solid rgba(255,255,255,.2)',borderRadius:'999px',padding:'12px 28px',pointerEvents:'none',zIndex:'9999',boxShadow:'0 8px 30px rgba(103,58,183,.5)'});
  el.textContent=txt;document.body.appendChild(el);
  gsap.timeline({onComplete:()=>el.remove()})
    .fromTo(el,{opacity:0,y:18,scale:.9},{opacity:1,y:0,scale:1,duration:.32,ease:'back.out(2)'})
    .to(el,{opacity:0,y:-18,duration:.32,delay:1.6});
}
function addCoins(n){
  const start=coins;coins+=n;
  gsap.to({v:start},{v:coins,duration:.8,ease:'power1.out',onUpdate(){$('#cc').textContent=Math.round(this.targets()[0].v)}});
  const el=document.createElement('div');
  Object.assign(el.style,{position:'fixed',right:'22px',top:'46px',fontFamily:"'Fredoka One',cursive",fontSize:'.95rem',color:'#FFD700',pointerEvents:'none',zIndex:'9999',textShadow:'0 0 12px rgba(255,215,0,.8)'});
  el.textContent=`+${n} 🪙`;document.body.appendChild(el);
  gsap.timeline({onComplete:()=>el.remove()}).fromTo(el,{opacity:0,y:0,scale:.7},{opacity:1,y:-18,scale:1,duration:.32,ease:'back.out(2)'}).to(el,{opacity:0,y:-50,duration:.4,ease:'power2.in'},'.35');
}
function confettiBurst(card){
  const r=card.getBoundingClientRect();
  const cx=r.left+r.width/2,cy=r.top+r.height/2;
  const syms=['✦','✧','⭐','✨','🌟','💫'];
  const cols=['#FFD700','#EBB6CB','#43D9C8','#E6E6FA','#FF6BA8','#fff'];
  for(let i=0;i<18;i++){
    const el=document.createElement('div');el.className='cfp';
    const c=cols[i%cols.length];
    Object.assign(el.style,{left:cx+'px',top:cy+'px',background:c,boxShadow:`0 0 5px ${c}`,width:rnd(5,11)+'px',height:rnd(5,11)+'px',borderRadius:Math.random()>.5?'50%':'3px'});
    document.body.appendChild(el);
    const ang=rnd(0,360),d=rnd(55,130);
    gsap.timeline({onComplete:()=>el.remove()}).fromTo(el,{x:0,y:0,opacity:1,scale:0,rotation:0},{x:Math.cos(ang*Math.PI/180)*d,y:Math.sin(ang*Math.PI/180)*d-rnd(15,55),opacity:0,scale:rnd(.5,1.4),rotation:rnd(-360,360),duration:rnd(.65,1.05),ease:'power2.out'});
  }
  syms.forEach((s,i)=>{
    const el=document.createElement('span');
    Object.assign(el.style,{position:'fixed',left:cx+'px',top:cy+'px',fontSize:rnd(.8,1.5)+'rem',pointerEvents:'none',zIndex:'9999',transform:'translate(-50%,-50%)'});
    el.textContent=s;document.body.appendChild(el);
    const a=(i/syms.length)*360;
    gsap.to(el,{x:Math.cos(a*Math.PI/180)*rnd(45,90),y:Math.sin(a*Math.PI/180)*rnd(45,90),opacity:0,scale:.2,duration:.85,ease:'power2.out',onComplete:()=>el.remove()});
  });
}

/* ═══════════════════════════════════════════════════
   ╔═════════════════════════════════════════════╗
   ║              GAME ENGINE CORE               ║
   ╚═════════════════════════════════════════════╝
═══════════════════════════════════════════════════ */
const GC = $('#game-canvas');
const GTX = GC.getContext('2d');
let gameLoop=null, gamePaused=false, gameState=null;

function resizeCanvas(){
  GC.width = window.innerWidth;
  GC.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize',()=>{resizeCanvas();if(gameState&&gameState.onResize)gameState.onResize()});

function stopGame(){
  if(gameLoop){cancelAnimationFrame(gameLoop);gameLoop=null}
  if(gameState&&gameState.cleanup)gameState.cleanup();
  gameState=null;gamePaused=false;
  GTX.clearRect(0,0,GC.width,GC.height);
}

function startGame(id){
  stopGame();
  gsap.set('#game-over',{opacity:0,pointerEvents:'none'});
  gsap.set('#game-pause',{opacity:0,pointerEvents:'none'});
  gamePaused=false;
  $('#gh-char').textContent=selChar?selChar.emoji:'🧚';
  $('#gh-score').textContent='0';
  $('#gh-timer').textContent='';
  $('#gh-lives').textContent='';
  if(id==='bubble')gameState=BubbleGame();
  else if(id==='stars')gameState=StarGame();
  else if(id==='dragon')gameState=DragonGame();
  if(gameState)gameState.start();
}

function togglePause(){
  if(!gameState)return;
  gamePaused=!gamePaused;
  if(gamePaused){
    gsap.to('#game-pause',{opacity:1,duration:.3,pointerEvents:'auto'});
  }else{
    gsap.to('#game-pause',{opacity:0,duration:.25,pointerEvents:'none'});
    if(gameState)gameState.loop();
  }
}

function showGameOver(score,emoji='🎉',title='Game Over!'){
  if(gameLoop){cancelAnimationFrame(gameLoop);gameLoop=null}
  if(score>bests[curGame])bests[curGame]=score;
  $('#go-emoji').textContent=emoji;
  $('#go-title').textContent=title;
  $('#go-score').textContent=score;
  $('#go-best').textContent=bests[curGame];
  addCoins(Math.floor(score/5));
  gsap.to('#game-over',{opacity:1,duration:.5,ease:'back.out(1.5)',pointerEvents:'auto'});
  gsap.from('#game-over > *',{y:20,opacity:0,stagger:.08,duration:.45,ease:'back.out(1.5)',delay:.2,clearProps:'opacity,y'});
}

/* ─────────── SHARED DRAW HELPERS ─────────── */
function drawText(text,x,y,size,color,align='center',font='Fredoka One'){
  GTX.font=`${size}px "${font}", cursive`;
  GTX.fillStyle=color;
  GTX.textAlign=align;
  GTX.textBaseline='middle';
  GTX.fillText(text,x,y);
}
function drawRoundRect(x,y,w,h,r,fill,stroke){
  GTX.beginPath();
  GTX.moveTo(x+r,y);GTX.lineTo(x+w-r,y);GTX.arcTo(x+w,y,x+w,y+r,r);
  GTX.lineTo(x+w,y+h-r);GTX.arcTo(x+w,y+h,x+w-r,y+h,r);
  GTX.lineTo(x+r,y+h);GTX.arcTo(x,y+h,x,y+h-r,r);
  GTX.lineTo(x,y+r);GTX.arcTo(x,y,x+r,y,r);GTX.closePath();
  if(fill){GTX.fillStyle=fill;GTX.fill()}
  if(stroke){GTX.strokeStyle=stroke;GTX.lineWidth=2;GTX.stroke()}
}
function drawEmoji(em,x,y,size){
  GTX.font=`${size}px serif`;GTX.textAlign='center';GTX.textBaseline='middle';GTX.fillText(em,x,y);
}
function drawGlow(x,y,r,color,alpha=1){
  const g=GTX.createRadialGradient(x,y,0,x,y,r);
  g.addColorStop(0,color.replace(')',`,${alpha})`).replace('rgb','rgba'));
  g.addColorStop(1,'rgba(0,0,0,0)');
  GTX.fillStyle=g;GTX.beginPath();GTX.arc(x,y,r,0,Math.PI*2);GTX.fill();
}
function gameBackground(color1='#0d0025',color2='#2d1060'){
  const g=GTX.createLinearGradient(0,0,0,GC.height);
  g.addColorStop(0,color1);g.addColorStop(1,color2);
  GTX.fillStyle=g;GTX.fillRect(0,0,GC.width,GC.height);
}
function updateScoreHUD(s){$('#gh-score').textContent=s}
function updateLivesHUD(l){$('#gh-lives').textContent='❤️'.repeat(Math.max(0,l))}
function updateTimerHUD(t){$('#gh-timer').textContent=t>0?t+'s':''}

/* ═══════════════════════════════════════════════════
   ╔══════════════════════════════════╗
   ║   GAME 1: BUBBLE POP FRENZY     ║
   ╚══════════════════════════════════╝
═══════════════════════════════════════════════════ */
function BubbleGame(){
  let bubbles=[],score=0,timer=60,lastTime=0,spawnT=0,spawnRate=1.4;
  const charEmoji=selChar?selChar.emoji:'🧚';
  const COLORS=['#FF6BA8','#43D9C8','#FFD700','#74B9FF','#a29bfe','#FF9F43','#EBB6CB','#6EE7A0'];
  function makeBubble(){
    const r=rnd(22,52);
    return{x:rnd(r,GC.width-r),y:GC.height+r*2,r,vy:rnd(.6,1.4),vx:rnd(-.4,.4),color:COLORS[0|rnd(0,COLORS.length)],
      alpha:1,popped:false,popAnim:0,special:Math.random()<.08,wobble:rnd(0,Math.PI*2),wobbleV:rnd(.02,.06)};
  }
  function drawBubble(b){
    GTX.save();GTX.globalAlpha=b.alpha;
    if(b.popped){
      // pop ring — guard against negative radius
      const prog=Math.min(b.popAnim/15,0.999);
      const ringR=Math.max(0.01,b.r*(1+prog*1.5));
      GTX.beginPath();GTX.arc(b.x,b.y,ringR,0,Math.PI*2);
      GTX.strokeStyle=b.color;GTX.lineWidth=3*(1-prog);GTX.globalAlpha=b.alpha*(1-prog);GTX.stroke();
      // sparkles — guard arc radius
      for(let i=0;i<6;i++){const a=(i/6)*Math.PI*2;const d=b.r*(1+prog*2);
        const sr=Math.max(0.01,3*(1-prog));
        GTX.beginPath();GTX.arc(b.x+Math.cos(a)*d,b.y+Math.sin(a)*d,sr,0,Math.PI*2);
        GTX.fillStyle=b.color;GTX.globalAlpha=b.alpha*(1-prog);GTX.fill()}
    }else{
      // glow
      const g=GTX.createRadialGradient(b.x-b.r*.3,b.y-b.r*.3,b.r*.1,b.x,b.y,b.r);
      g.addColorStop(0,b.color+'ee');g.addColorStop(.5,b.color+'99');g.addColorStop(1,b.color+'22');
      GTX.beginPath();GTX.arc(b.x,b.y,b.r,0,Math.PI*2);GTX.fillStyle=g;GTX.fill();
      // shine
      const sh=GTX.createRadialGradient(b.x-b.r*.35,b.y-b.r*.4,b.r*.05,b.x-b.r*.35,b.y-b.r*.4,b.r*.55);
      sh.addColorStop(0,'rgba(255,255,255,.65)');sh.addColorStop(1,'rgba(255,255,255,0)');
      GTX.beginPath();GTX.arc(b.x,b.y,b.r,0,Math.PI*2);GTX.fillStyle=sh;GTX.fill();
      // border
      GTX.beginPath();GTX.arc(b.x,b.y,b.r,0,Math.PI*2);GTX.strokeStyle='rgba(255,255,255,.35)';GTX.lineWidth=1.5;GTX.stroke();
      if(b.special){drawEmoji('⭐',b.x,b.y,b.r*.9)}
    }
    GTX.restore();
  }
  function click(e){
    const rect=GC.getBoundingClientRect();
    const mx=(e.clientX-rect.left)*(GC.width/rect.width);
    const my=(e.clientY-rect.top)*(GC.height/rect.height);
    bubbles.forEach(b=>{
      if(b.popped)return;
      const d=Math.hypot(mx-b.x,my-b.y);
      if(d<b.r){
        b.popped=true;b.popAnim=0;
        const pts=b.special?50:10;
        score+=pts;updateScoreHUD(score);
        showFloatScore(b.x,b.y,'+'+pts,b.color);
      }
    });
  }
  function showFloatScore(x,y,txt,color){
    const el=document.createElement('div');
    Object.assign(el.style,{position:'fixed',left:'0',top:'0',fontFamily:"'Fredoka One',cursive",fontSize:'1.4rem',color,pointerEvents:'none',zIndex:'9999',textShadow:`0 0 14px ${color}`,transform:`translate(${x}px,${y}px) translate(-50%,-50%)`});
    el.textContent=txt;document.body.appendChild(el);
    gsap.timeline({onComplete:()=>el.remove()}).fromTo(el,{opacity:1,y:0,scale:.8},{opacity:0,y:-55,scale:1.2,duration:.7,ease:'power2.out'});
  }
  function render(now){
    if(gamePaused)return;
    const dt=now-lastTime;lastTime=now;
    gameBackground('#0a0020','#1a0050');
    // stars bg
    GTX.fillStyle='rgba(255,255,255,.03)';
    for(let i=0;i<3;i++){GTX.beginPath();GTX.arc(rnd(0,GC.width),rnd(0,GC.height),rnd(1,3),0,Math.PI*2);GTX.fill()}

    // timer decrement
    spawnT+=dt;
    if(spawnT>spawnRate*1000){spawnT=0;bubbles.push(makeBubble());bubbles.push(makeBubble())}

    // update & draw bubbles
    bubbles=bubbles.filter(b=>b.alpha>0);
    bubbles.forEach(b=>{
      if(!b.popped){
        b.wobble+=b.wobbleV;
        b.x+=b.vx+Math.sin(b.wobble)*.3;
        b.y-=b.vy;
        if(b.y<-b.r*2){score=Math.max(0,score-5);updateScoreHUD(score);b.alpha=0}
      }else{
        b.popAnim++;b.alpha=Math.max(0,1-b.popAnim/15);
      }
      drawBubble(b);
    });

    // character in corner
    drawEmoji(charEmoji,60,GC.height-60,44);
    drawGlow(60,GC.height-60,35,'rgb(255,215,0)',.25);

    // timer bar
    const barW=GC.width*.6,barX=(GC.width-barW)/2,barY=GC.height-28;
    const pct=Math.max(0,timer/60);
    const barColor=pct>.5?'#6EE7A0':pct>.25?'#FBBF24':'#F87171';
    drawRoundRect(barX,barY-10,barW,10,5,'rgba(255,255,255,.1)');
    drawRoundRect(barX,barY-10,barW*pct,10,5,barColor);
    GTX.shadowBlur=8;GTX.shadowColor=barColor;drawRoundRect(barX,barY-10,barW*pct,10,5,barColor);GTX.shadowBlur=0;

    gameLoop=requestAnimationFrame(render);
  }
  // 1s timer tick
  let timerInt=null;
  function start(){
    GC.addEventListener('click',click);GC.addEventListener('touchstart',e=>{e.preventDefault();click(e.touches[0])},{passive:false});
    updateTimerHUD(timer);updateScoreHUD(0);
    timerInt=setInterval(()=>{
      if(gamePaused)return;
      timer--;updateTimerHUD(timer);
      if(timer<=5)spawnRate=.7;
      if(timer<=0){clearInterval(timerInt);showGameOver(score,'🎈',score>200?'Amazing!':'Time\'s Up!')}
    },1000);
    lastTime=performance.now();gameLoop=requestAnimationFrame(render);
  }
  function cleanup(){GC.removeEventListener('click',click);clearInterval(timerInt)}
  return{start,loop:()=>{lastTime=performance.now();gameLoop=requestAnimationFrame(render)},cleanup,onResize(){}};
}

/* ═══════════════════════════════════════════════════
   ╔══════════════════════════════════╗
   ║    GAME 2: STAR CATCHER          ║
   ╚══════════════════════════════════╝
═══════════════════════════════════════════════════ */
function StarGame(){
  const charEmoji=selChar?selChar.emoji:'🧚';
  let score=0,lives=3,speed=2,frame=0;
  let player={x:0,w:90,h:70};
  let items=[],keys={};
  let mouseX=-1;
  let spawnTimer=0,spawnRate=90;
  let gameOver=false;
  const ITEMS=[
    {em:'🌟',pts:10,color:'#FFD700',r:22},
    {em:'⭐',pts:20,color:'#FFD700',r:20},
    {em:'💫',pts:30,color:'#E6E6FA',r:24},
    {em:'💎',pts:50,color:'#43D9C8',r:20},
    {em:'💣',pts:-1,color:'#F87171',r:22,bad:true},
    {em:'🌙',pts:15,color:'#a29bfe',r:22},
  ];
  function init(){player.x=GC.width/2;player.y=GC.height-80}
  function spawnItem(){
    const t=ITEMS[Math.floor(rnd(0,ITEMS.length-0.01))];
    items.push({x:rnd(t.r+20,GC.width-t.r-20),y:-40,vy:speed+rnd(0,1),...t,wobble:rnd(0,Math.PI*2),wv:rnd(.02,.05),trail:[]});
  }
  function drawPlayer(){
    // basket/catcher
    const px=player.x,py=player.y;
    GTX.save();
    // glow
    GTX.shadowBlur=20;GTX.shadowColor=selChar?selChar.color:'#FFD700';
    drawRoundRect(px-player.w/2,py-10,player.w,player.h*.6,14,'rgba(255,255,255,.12)','rgba(255,255,255,.3)');
    GTX.shadowBlur=0;
    drawEmoji(charEmoji,px,py+10,48);
    GTX.restore();
  }
  function kdown(e){keys[e.key]=true;if(['ArrowLeft','ArrowRight',' '].includes(e.key))e.preventDefault()}
  function kup(e){keys[e.key]=false}
  // Cache canvas rect — avoids getBoundingClientRect() on every pointermove
  let canvasRect=GC.getBoundingClientRect();
  function updateRect(){canvasRect=GC.getBoundingClientRect()}
  function mMove(e){mouseX=(e.clientX-canvasRect.left)*(GC.width/canvasRect.width)}
  function tMove(e){mouseX=(e.touches[0].clientX-canvasRect.left)*(GC.width/canvasRect.width)}
  let lastTime=0;
  function render(now){
    if(gamePaused)return;
    frame++;const dt=Math.min((now-lastTime)/16.67,3);lastTime=now;
    gameBackground('#050118','#100340');

    // stars bg
    GTX.fillStyle='rgba(255,255,255,.5)';
    if(frame%3===0){const sx=rnd(0,GC.width),sy=rnd(0,GC.height*.7);GTX.beginPath();GTX.arc(sx,sy,rnd(.5,1.5),0,Math.PI*2);GTX.fill()}

    // player move
    const spd=6*dt;
    if(keys['ArrowLeft']||keys['a'])player.x=Math.max(player.w/2,player.x-spd);
    if(keys['ArrowRight']||keys['d'])player.x=Math.min(GC.width-player.w/2,player.x+spd);
    if(mouseX>0)player.x=lerp(player.x,clamp(mouseX,player.w/2,GC.width-player.w/2),.2);

    // spawn
    spawnTimer++;if(spawnTimer>spawnRate){spawnTimer=0;spawnItem()}
    if(frame%600===0&&spawnRate>40){spawnRate-=5;speed+=.15}

    // update items
    items=items.filter(it=>it.y<GC.height+60&&!it.collected);
    items.forEach(it=>{
      it.wobble+=it.wv;it.x+=Math.sin(it.wobble)*.8;it.y+=it.vy*dt;
      it.trail.push({x:it.x,y:it.y});if(it.trail.length>8)it.trail.shift();
      // draw trail
      it.trail.forEach((p,i)=>{const a=(i/it.trail.length)*.35;GTX.globalAlpha=a;drawEmoji(it.em,p.x,p.y,it.r*1.1);GTX.globalAlpha=1});
      // draw item with glow
      GTX.save();GTX.shadowBlur=12;GTX.shadowColor=it.color;drawEmoji(it.em,it.x,it.y,it.r*2);GTX.restore();
      // collision
      if(Math.abs(it.x-player.x)<player.w/2+it.r&&Math.abs(it.y-player.y-10)<player.h/2+it.r){
        it.collected=true;
        if(it.bad){lives--;updateLivesHUD(lives);if(lives<=0){gameOver=true;showGameOver(score,'😢','Ouch!')}
          gsap.fromTo('#s4',{},{filter:'brightness(2)',duration:.1}).then(()=>gsap.to('#s4',{filter:'none',duration:.2}));
        }else{score+=it.pts;updateScoreHUD(score);showFloatScore(it.x,it.y,'+'+it.pts,it.color)}
      }
      // missed star
      if(!it.bad&&it.y>GC.height+30){it.collected=true}
    });

    drawPlayer();

    // ground line
    const g=GTX.createLinearGradient(0,GC.height-5,0,GC.height);
    g.addColorStop(0,'rgba(255,255,255,.12)');g.addColorStop(1,'transparent');
    GTX.fillStyle=g;GTX.fillRect(0,GC.height-5,GC.width,5);

    updateLivesHUD(lives);
    if(gameOver)return;
    gameLoop=requestAnimationFrame(render);
  }
  function showFloatScore(x,y,txt,color){
    const el=document.createElement('div');
    Object.assign(el.style,{position:'fixed',left:'0',top:'0',fontFamily:"'Fredoka One',cursive",fontSize:'1.3rem',color,pointerEvents:'none',zIndex:'9999',transform:`translate(${x}px,${y}px) translate(-50%,-50%)`});
    el.textContent=txt;document.body.appendChild(el);
    gsap.timeline({onComplete:()=>el.remove()}).fromTo(el,{opacity:1,y:0},{opacity:0,y:-50,duration:.65,ease:'power2.out'});
  }
  function start(){
    init();
    document.addEventListener('keydown',kdown);document.addEventListener('keyup',kup);
    GC.addEventListener('mousemove',mMove);GC.addEventListener('touchmove',tMove,{passive:true});
    updateRect(); // ensure cached rect is fresh
    updateLivesHUD(3);updateScoreHUD(0);updateTimerHUD(0);
    lastTime=performance.now();gameLoop=requestAnimationFrame(render);
  }
  function cleanup(){document.removeEventListener('keydown',kdown);document.removeEventListener('keyup',kup);GC.removeEventListener('mousemove',mMove);GC.removeEventListener('touchmove',tMove)}
  return{start,loop:()=>{lastTime=performance.now();gameLoop=requestAnimationFrame(render)},cleanup,onResize(){init();updateRect()}};
}

/* ═══════════════════════════════════════════════════
   ╔══════════════════════════════════╗
   ║    GAME 3: DRAGON RACE           ║
   ╚══════════════════════════════════╝
═══════════════════════════════════════════════════ */
function DragonGame(){
  const charEmoji=selChar?selChar.emoji:'🐉';
  const W=GC.width,H=GC.height;
  let py,vy,gravity,flap,score,frame,alive,gateTimer,gateSpeed,gateGap,lastTime;
  let gates=[],particles=[],stars=[];
  function initState(){
    py=H/2;vy=0;gravity=.32;flap=-7;score=0;frame=0;alive=true;
    gateTimer=0;gateSpeed=3.5;gateGap=Math.min(200,H*.28);
    gates=[];particles=[];
    stars=Array.from({length:60},()=>({x:rnd(0,W),y:rnd(0,H),r:rnd(.5,1.8),twinkle:rnd(0,Math.PI*2)}));
  }
  function flapUp(){if(alive){vy=flap;spawnFlapParticles()}}
  function kdown(e){if(e.key===' '||e.key==='ArrowUp'){e.preventDefault();flapUp()}}
  function tStart(e){e.preventDefault();flapUp()}
  function spawnFlapParticles(){
    for(let i=0;i<6;i++)particles.push({x:40,y:py,vx:-rnd(1,3),vy:rnd(-1.5,1.5),r:rnd(3,7),color:selChar?selChar.color:'#FFD700',life:1});
  }
  function spawnGate(){
    const topH=rnd(H*.12,H-(gateGap+H*.12));
    gates.push({x:W+60,topH,botY:topH+gateGap,passed:false,color:`hsl(${rnd(220,320)},60%,45%)`});
  }
  let lastTime2=0;
  function render(now){
    if(gamePaused)return;
    frame++;const dt=Math.min((now-lastTime2)/16.67,2.5);lastTime2=now;
    gameBackground('#020015','#0a0030');

    // starfield
    stars.forEach(s=>{
      s.twinkle+=.04;
      const a=.4+.4*Math.sin(s.twinkle);
      GTX.globalAlpha=a;GTX.fillStyle='#fff';GTX.beginPath();GTX.arc(s.x,s.y,s.r,0,Math.PI*2);GTX.fill();GTX.globalAlpha=1;
    });
    // parallax clouds
    const cloudScrollX=(frame*gateSpeed*.3)%W;
    GTX.fillStyle='rgba(255,255,255,.04)';
    [[W*.1+cloudScrollX%W,H*.15,120,35],[W*.45+(cloudScrollX*.7)%W,H*.6,90,25],[W*.7+(cloudScrollX*.5)%W,H*.35,150,40]].forEach(([x,y,w,h])=>{
      drawRoundRect(x%W,y,w,h,h/2,'rgba(255,255,255,.04)');
      if(x%W+w>W)drawRoundRect((x%W)-W+w*.1,y,w,h,h/2,'rgba(255,255,255,.04)');
    });

    // gate spawn
    gateTimer++;
    if(gateTimer>Math.max(70,160-frame*.1)){gateTimer=0;spawnGate();gateSpeed=Math.min(9,3.5+frame*.004)}

    // update gates
    gates=gates.filter(g=>g.x>-80);
    gates.forEach(g=>{
      g.x-=gateSpeed*dt;
      // draw gate pair with glow
      GTX.shadowBlur=15;GTX.shadowColor=g.color;
      drawRoundRect(g.x-30,0,60,g.topH,8,g.color);
      drawRoundRect(g.x-30,g.botY,60,H-g.botY,8,g.color);
      GTX.shadowBlur=0;
      // gate detail strip
      drawRoundRect(g.x-30,g.topH-12,60,12,4,'rgba(255,255,255,.2)');
      drawRoundRect(g.x-30,g.botY,60,12,4,'rgba(255,255,255,.2)');
      // score
      if(!g.passed&&g.x<35){g.passed=true;score++;updateScoreHUD(score);gateGap=Math.max(H*.16,gateGap-1.5)}
      // collision
      if(alive&&g.x-30<65&&g.x+30>8){if(py-22<g.topH||py+22>g.botY){killPlayer()}}
    });

    // physics
    if(alive){vy+=gravity*dt;py+=vy*dt}
    if(py<20){py=20;vy=Math.abs(vy)*.3}
    if(py>H-20&&alive)killPlayer();

    // particles — guard radius against going negative
    particles=particles.filter(p=>p.life>0);
    particles.forEach(p=>{
      p.x+=p.vx;p.y+=p.vy;p.life-=.06;
      const pr=Math.max(0.01,p.r*p.life);
      GTX.globalAlpha=p.life;GTX.beginPath();GTX.arc(p.x,p.y,pr,0,Math.PI*2);
      GTX.fillStyle=p.color;GTX.fill();GTX.globalAlpha=1;
    });

    // player character
    GTX.save();
    const tilt=clamp(vy*.08,-30,30);
    GTX.translate(40,py);GTX.rotate(tilt*Math.PI/180);
    GTX.shadowBlur=18;GTX.shadowColor=selChar?selChar.color:'#FFD700';
    drawEmoji(charEmoji,0,0,44);GTX.restore();
    GTX.shadowBlur=0;

    // score banner
    GTX.fillStyle='rgba(255,255,255,.06)';drawRoundRect(W/2-55,10,110,38,12);
    drawText(score,W/2,29,20,'#fff');

    // hint at start
    if(frame<90&&alive){
      GTX.globalAlpha=Math.sin(frame*.1);
      drawText('Tap / Space to flap!',W/2,H/2+80,18,'rgba(255,255,255,.8)','center','Quicksand');
      GTX.globalAlpha=1;
    }

    updateScoreHUD(score);
    if(!alive)return;
    gameLoop=requestAnimationFrame(render);
  }
  function killPlayer(){
    alive=false;
    // death shake
    let shakeFrames=0;
    const shakeLoop=()=>{shakeFrames++;if(shakeFrames>12)return;
      GTX.save();GTX.translate(rnd(-8,8),rnd(-6,6));GTX.restore();requestAnimationFrame(shakeLoop)};
    shakeLoop();
    setTimeout(()=>showGameOver(score,'💥',score>10?'Epic Run!':'Try Again!'),900);
  }
  function start(){
    initState();
    document.addEventListener('keydown',kdown);
    GC.addEventListener('touchstart',tStart,{passive:false});
    GC.addEventListener('click',flapUp);
    updateTimerHUD(0);updateLivesHUD(0);updateScoreHUD(0);
    lastTime2=performance.now();gameLoop=requestAnimationFrame(render);
  }
  function cleanup(){document.removeEventListener('keydown',kdown);GC.removeEventListener('touchstart',tStart);GC.removeEventListener('click',flapUp)}
  return{start,loop:()=>{lastTime2=performance.now();gameLoop=requestAnimationFrame(render)},cleanup,onResize(){initState()}};
}

/* ═══════════════════════════════════════════════════
   CURSOR SPARKLE TRAIL
═══════════════════════════════════════════════════ */
let lsp=0;
document.addEventListener('mousemove',e=>{
  const now=Date.now();if(now-lsp<95)return;lsp=now;
  if(Math.random()>.55)return;
  if($('#s4').style.opacity==='1')return; // no trail in game
  const el=document.createElement('span');
  Object.assign(el.style,{position:'fixed',left:e.clientX+'px',top:e.clientY+'px',fontSize:rnd(.55,.95)+'rem',pointerEvents:'none',zIndex:'9998',transform:'translate(-50%,-50%)'});
  el.textContent=['✦','✧','✨','⭐'][0|rnd(0,4)];
  el.style.color=['#FFD700','#EBB6CB','#E6E6FA','#fff'][0|rnd(0,4)];
  document.body.appendChild(el);
  gsap.to(el,{y:rnd(-28,-14),x:rnd(-14,14),opacity:0,scale:.2,duration:.62,ease:'power2.out',onComplete:()=>el.remove()});
});

/* ═══════════════════════════════════════════════════
   INITIAL STATE
═══════════════════════════════════════════════════ */
gsap.set([SC[2],SC[3],SC[4]],{opacity:0,scale:.2,pointerEvents:'none'});
gsap.set('#char-hud',{opacity:0,y:-20,pointerEvents:'none'});
gsap.set('.hud-logo',{opacity:0,y:-10});gsap.set('.hud-coins',{opacity:0,y:-10});
// idle gem
gsap.to('.gem-main',{y:-14,duration:2.2,ease:'sine.inOut',yoyo:true,repeat:-1});
gsap.to('.gc-side:first-child',{y:-8,duration:2.8,ease:'sine.inOut',yoyo:true,repeat:-1});
gsap.to('.gc-side:last-child', {y:-8,duration:2.8,ease:'sine.inOut',yoyo:true,repeat:-1,delay:1.4});

// pause via Space/Esc in game
document.addEventListener('keydown',e=>{
  if(e.key==='Escape'&&cs===4&&gameState)togglePause();
});

console.log('%c✨ Wonderland Play · Game Edition · Perf-Optimised','font-size:14px;color:#FFD700;font-weight:bold');
} // end init()

// Run after deferred GSAP loads
if(document.readyState==='complete'){init()}
else{window.addEventListener('load',init)}
</script>
</body>
</html>