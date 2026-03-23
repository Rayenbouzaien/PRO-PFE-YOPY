<?php
// views/child/games/hangman_quest.php
// YOPY Hangman Quest | Category: Language / Word
// SRS: REQ-13, REQ-14, REQ-15, REQ-18 | BR-05, BR-06, BR-07, BR-08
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>YOPY — Hangman Quest</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Oxanium:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:   #FFB0D0; --rose-d: #e8789e;
            --violet: #9D3FFF; --mint: #4ECDC4;
            --yellow: #FFD700; --sky: #4AACFF;
            --bg:     #fff5f8; --shadow: 0 8px 24px rgba(232,120,158,.22);
            --amber:  #f59e0b; --green: #22c55e;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); min-height: 100vh; overflow-x: hidden; }
        #particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

        /* ── Topbar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 24px; background: white;
            box-shadow: 0 2px 12px rgba(255,176,208,.3);
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-logo {
            font-family: 'Fredoka One', cursive; font-size: 26px;
            background: linear-gradient(135deg, var(--violet), #F000F5);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .topbar-center { display: flex; gap: 10px; }
        .hud-pill {
            background: #fdf5ff; border-radius: 999px; padding: 5px 14px;
            font-family: 'Fredoka One', cursive; font-size: 16px; color: var(--violet);
            display: flex; align-items: center; gap: 4px;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 10px; color: #aaa; }
        .hud-pill.timer { color: #f59e0b; }
        .hud-pill.timer.urgent { color: #ef4444; animation: tick .5s ease infinite alternate; }
        .hud-pill.lives { color: #ef4444; }
        @keyframes tick { from{transform:scale(1)} to{transform:scale(1.08)} }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .topbar-buddy { display: flex; align-items: center; gap: 7px; font-size: 12px; color: #888; }
        .buddy-avatar {
            width: 36px; height: 36px; border-radius: 50%; background: var(--rose);
            display: flex; align-items: center; justify-content: center; font-size: 18px;
            animation: float 3s ease-in-out infinite;
        }
        .btn-back {
            font-family: 'Fredoka One', cursive; font-size: 12px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 5px 14px; cursor: pointer;
            text-decoration: none; transition: all .2s;
        }
        .btn-back:hover { background: #fdf5ff; }

        /* ── Difficulty screen ── */
        #screen-difficulty {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; min-height: calc(100vh - 66px);
            position: relative; z-index: 1; gap: 22px; padding: 20px;
        }
        #screen-difficulty h1 { font-family: 'Fredoka One', cursive; font-size: 40px; color: var(--rose-d); }
        #screen-difficulty p  { font-size: 14px; color: #888; text-align: center; max-width: 380px; }
        .difficulty-cards { display: flex; gap: 18px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: white; border-radius: 18px; padding: 24px 20px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer; border: 3px solid transparent;
            transition: all .25s; min-width: 140px;
        }
        .diff-card:hover  { transform: translateY(-6px); border-color: var(--rose); }
        .diff-card.selected { border-color: var(--violet); background: #fdf5ff; }
        .diff-card .diff-icon  { font-size: 34px; margin-bottom: 6px; }
        .diff-card .diff-name  { font-family: 'Fredoka One', cursive; font-size: 19px; color: var(--rose-d); margin-bottom: 4px; }
        .diff-card .diff-info  { font-size: 11px; color: #999; line-height: 1.5; }
        .diff-card .diff-badge { margin-top: 7px; padding: 3px 10px; background: var(--rose); border-radius: 999px; font-size: 10px; color: white; font-weight: 700; }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 20px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 13px 46px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); }

        /* ── Game screen ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 16px 16px 32px; position: relative; z-index: 1; gap: 14px;
        }

        /* ── Hangman SVG area ── */
        .hangman-wrap {
            background: white; border-radius: 20px; padding: 16px;
            box-shadow: var(--shadow); display: flex; flex-direction: column; align-items: center; gap: 8px;
        }
        #hangman-img { width: 160px; height: 160px; }
        .lives-hearts { display: flex; gap: 4px; font-size: 20px; }

        /* ── Hint & category ── */
        .hint-box {
            background: white; border-radius: 14px; padding: 12px 20px;
            box-shadow: var(--shadow); text-align: center; max-width: 460px; width: 100%;
        }
        .hint-label { font-size: 11px; color: #aaa; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .hint-text  { font-size: 14px; color: #555; font-weight: 600; margin-top: 4px; }
        .category-badge {
            display: inline-block; margin-top: 6px;
            background: var(--rose); color: white; border-radius: 999px;
            padding: 2px 12px; font-size: 11px; font-weight: 700; font-family: 'Fredoka One', cursive;
        }

        /* ── Word display ── */
        #word-display {
            display: flex; flex-wrap: wrap; gap: 8px; justify-content: center;
        }
        .letter-slot {
            display: flex; flex-direction: column; align-items: center; gap: 4px;
        }
        .letter-char {
            font-family: 'Oxanium', sans-serif; font-weight: 800; font-size: 26px;
            min-width: 28px; height: 36px;
            display: flex; align-items: center; justify-content: center;
            color: var(--violet); text-transform: uppercase;
            transition: all .3s;
        }
        .letter-char.revealed { animation: pop-in .3s cubic-bezier(.34,1.56,.64,1); }
        .letter-char.hint-reveal { color: var(--amber); }
        @keyframes pop-in { 0%{transform:scale(0);opacity:0} 100%{transform:scale(1);opacity:1} }
        .letter-line { width: 28px; height: 3px; background: #ddd; border-radius: 3px; transition: background .3s; }
        .letter-line.filled { background: var(--violet); }
        .letter-line.hint-filled { background: var(--amber); }

        /* ── Hint message ── */
        #hint-msg { font-size: 13px; color: var(--amber); text-align: center; min-height: 20px; font-weight: 700; }

        /* ── Keyboard ── */
        #keyboard {
            display: flex; flex-wrap: wrap; gap: 6px;
            justify-content: center; max-width: 400px;
        }
        .key-btn {
            font-family: 'Fredoka One', cursive; font-size: 15px;
            width: 38px; height: 38px; border: none; border-radius: 10px;
            background: white; color: var(--violet);
            box-shadow: 0 3px 8px rgba(157,63,255,.15);
            cursor: pointer; transition: all .15s;
            text-transform: uppercase;
        }
        .key-btn:hover:not(:disabled) { background: #fdf5ff; transform: translateY(-2px); }
        .key-btn:disabled { opacity: .35; pointer-events: none; cursor: default; }
        .key-btn.correct { background: linear-gradient(135deg, var(--green), #15803d); color: white; box-shadow: 0 3px 8px rgba(34,197,94,.3); }
        .key-btn.wrong   { background: linear-gradient(135deg, #ef4444, #b91c1c); color: white; box-shadow: 0 3px 8px rgba(239,68,68,.3); }
        .key-btn.hinted  { background: linear-gradient(135deg, var(--amber), #d97706); color: white; }

        /* ── Controls ── */
        .ctrl-btns { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
        .ctrl-btn {
            font-family: 'Fredoka One', cursive; font-size: 15px; border: none;
            border-radius: 999px; padding: 9px 22px; cursor: pointer; transition: all .2s;
        }
        .ctrl-btn.primary   { background: linear-gradient(135deg, var(--rose), var(--rose-d)); color: white; box-shadow: 0 4px 14px rgba(255,176,208,.4); }
        .ctrl-btn.primary:hover { transform: translateY(-2px); }
        .ctrl-btn.hint-btn  { background: linear-gradient(135deg, var(--amber), #d97706); color: white; box-shadow: 0 4px 14px rgba(245,158,11,.35); }
        .ctrl-btn.hint-btn:hover { transform: translateY(-2px); }
        .ctrl-btn.hint-btn:disabled { opacity: .4; pointer-events: none; }
        .ctrl-btn.secondary { background: white; color: var(--violet); border: 2px solid var(--violet); }
        .ctrl-btn.secondary:hover { background: #fdf5ff; }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,240,246,.93); backdrop-filter: blur(10px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 16px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 68px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 42px; color: var(--rose-d); }
        .result-score  { font-family: 'Fredoka One', cursive; font-size: 30px; color: var(--violet); }
        .result-detail { font-size: 14px; color: #999; }
        .result-word   { font-family: 'Fredoka One', cursive; font-size: 22px; color: var(--violet); }
        .result-btns   { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 4px; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 17px;
            background: linear-gradient(135deg, var(--rose), var(--rose-d));
            color: white; border: none; border-radius: 999px;
            padding: 12px 34px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(255,176,208,.5); transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-menu-out {
            font-family: 'Fredoka One', cursive; font-size: 17px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 12px 34px; cursor: pointer; transition: all .2s;
        }
        .btn-menu-out:hover { background: #fdf5ff; }
        .submitting-badge {
            display: none; position: fixed; bottom: 16px; right: 16px;
            background: white; border-radius: 12px; padding: 10px 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,.08); font-size: 13px; color: #888; z-index: 300;
        }
        .submitting-badge.show { display: block; }

        @keyframes float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        @keyframes bounce { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes wufff  { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
        .wufff-enter { animation: wufff .45s cubic-bezier(.4,0,.2,1) forwards; }
        @media (prefers-reduced-motion: reduce) { .wufff-enter, .buddy-avatar { animation: none; } }
    </style>
</head>
<body>
<canvas id="particles"></canvas>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill timer" id="timer-pill"><span>⏱</span><span id="hud-timer">0s</span></div>
        <div class="hud-pill lives"><span>❤️</span><span id="hud-lives">6</span></div>
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
    </div>
    <div class="topbar-right">
        <div class="topbar-buddy">
            <span><?= $nickname ?></span>
            <div class="buddy-avatar" id="buddy-avatar">😊</div>
        </div>
        <a href="../game-menu/menu.php" class="btn-back">← Menu</a>
    </div>
</div>

<!-- ── Difficulty selector ── -->
<div id="screen-difficulty">
    <h1>Hangman Quest</h1>
    <p>Guess the word letter by letter — use 💡 hints when stuck!</p>
    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Short words<br>8 lives</div>
            <div class="diff-badge">×10 pts</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Any length<br>6 lives</div>
            <div class="diff-badge">×20 pts</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Long words<br>5 lives</div>
            <div class="diff-badge">×40 pts</div>
        </div>
    </div>
    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">
    <div class="hangman-wrap">
        <img id="hangman-img" src="../../../public/images/GAMES/hangman_quest/hangman-0.svg" draggable="false" alt="hangman">
        <div class="lives-hearts" id="lives-hearts"></div>
    </div>
    <div class="hint-box">
        <div class="hint-label">Hint</div>
        <div class="hint-text" id="hint-text">—</div>
        <div class="category-badge" id="category-badge">Category</div>
    </div>
    <div id="word-display"></div>
    <div id="hint-msg"></div>
    <div id="keyboard"></div>
    <div class="ctrl-btns">
        <button class="ctrl-btn hint-btn" id="hint-btn" onclick="useHint()">💡 Reveal Letter</button>
        <button class="ctrl-btn primary"  onclick="newWord()">🔀 New Word</button>
        <button class="ctrl-btn secondary" onclick="resetToMenu()">Change Level</button>
    </div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Well done!</div>
    <div class="result-word"  id="result-word"></div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="newWord()">New Word</button>
        <button class="btn-play-again" onclick="resetToMenu()" style="background:linear-gradient(135deg,var(--mint),#0d9488)">Change Level</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>
<script>
// ── PHP values ──
const GAME_ID    = 'hangman_quest';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';
const BUDDY_EMOJIS = {joy:'😊',sadness:'😢',anger:'😠',disgust:'🤢',fear:'😨',anxiety:'😰'};
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── Word list ──
const wordList = [
    { word: 'guitar',        hint: 'A musical instrument with strings.',                          category: 'Music'     },
    { word: 'oxygen',        hint: 'A colorless, odorless gas essential for life.',               category: 'Science'   },
    { word: 'mountain',      hint: 'A large natural elevation of the Earth\'s surface.',          category: 'Nature'    },
    { word: 'painting',      hint: 'An art form using colors on a surface.',                      category: 'Art'       },
    { word: 'astronomy',     hint: 'The scientific study of celestial objects.',                  category: 'Science'   },
    { word: 'football',      hint: 'A popular sport played with a round ball.',                   category: 'Sports'    },
    { word: 'chocolate',     hint: 'A sweet treat made from cocoa beans.',                        category: 'Food'      },
    { word: 'butterfly',     hint: 'An insect with colorful wings.',                              category: 'Nature'    },
    { word: 'history',       hint: 'The study of past events and human civilization.',            category: 'Education' },
    { word: 'pizza',         hint: 'A savory dish with a round, flattened base and toppings.',   category: 'Food'      },
    { word: 'jazz',          hint: 'A genre of music known for improvisation.',                   category: 'Music'     },
    { word: 'camera',        hint: 'A device used to capture images or videos.',                  category: 'Tech'      },
    { word: 'diamond',       hint: 'A precious gemstone known for its brilliance.',               category: 'Gems'      },
    { word: 'adventure',     hint: 'An exciting or daring experience.',                           category: 'Life'      },
    { word: 'science',       hint: 'The systematic study of the natural world.',                  category: 'Education' },
    { word: 'bicycle',       hint: 'A human-powered vehicle with two wheels.',                    category: 'Transport' },
    { word: 'sunset',        hint: 'The daily disappearance of the sun below the horizon.',       category: 'Nature'    },
    { word: 'coffee',        hint: 'A popular caffeinated beverage from roasted beans.',          category: 'Food'      },
    { word: 'dance',         hint: 'A rhythmic movement of the body, often to music.',            category: 'Art'       },
    { word: 'galaxy',        hint: 'A vast system of stars held together by gravity.',            category: 'Space'     },
    { word: 'orchestra',     hint: 'A large ensemble of musicians.',                              category: 'Music'     },
    { word: 'volcano',       hint: 'A mountain that can eject lava and ash.',                     category: 'Nature'    },
    { word: 'novel',         hint: 'A long work of fiction with a complex plot.',                 category: 'Books'     },
    { word: 'sculpture',     hint: 'A three-dimensional art form.',                               category: 'Art'       },
    { word: 'symphony',      hint: 'A long musical composition for a full orchestra.',            category: 'Music'     },
    { word: 'ballet',        hint: 'A classical dance form with precise, graceful movements.',    category: 'Art'       },
    { word: 'astronaut',     hint: 'A person trained to travel and work in space.',               category: 'Space'     },
    { word: 'waterfall',     hint: 'A cascade of water falling from a height.',                   category: 'Nature'    },
    { word: 'technology',    hint: 'The application of scientific knowledge for practical use.',  category: 'Tech'      },
    { word: 'rainbow',       hint: 'A colorful arc caused by light refraction in rain.',          category: 'Nature'    },
    { word: 'universe',      hint: 'All existing matter, space, and time as a whole.',            category: 'Space'     },
    { word: 'piano',         hint: 'A keyboard instrument where keys strike strings.',            category: 'Music'     },
    { word: 'vacation',      hint: 'A period of time for rest and relaxation.',                   category: 'Life'      },
    { word: 'theater',       hint: 'A place where plays or movies are performed.',                category: 'Art'       },
    { word: 'language',      hint: 'A system of communication using words.',                      category: 'Education' },
    { word: 'desert',        hint: 'A barren land with little precipitation.',                    category: 'Nature'    },
    { word: 'sunflower',     hint: 'A tall plant with a large yellow flower head.',               category: 'Nature'    },
    { word: 'fantasy',       hint: 'Imaginative fiction with magic and supernatural elements.',   category: 'Books'     },
    { word: 'telescope',     hint: 'An optical instrument used to view distant objects in space.',category: 'Space'     },
    { word: 'illusion',      hint: 'A false perception or deceptive appearance.',                 category: 'Mind'      },
    { word: 'moonlight',     hint: 'The gentle light that comes from the moon at night.',         category: 'Space'     },
    { word: 'nostalgia',     hint: 'A sentimental longing for the past.',                         category: 'Emotion'   },
    { word: 'brilliant',     hint: 'Exceptionally clever, talented, or impressive.',              category: 'Mind'      },
    { word: 'curiosity',     hint: 'A strong desire to know or learn something.',                 category: 'Emotion'   },
    { word: 'shadow',        hint: 'A dark shape produced by blocking light.',                    category: 'Nature'    },
    { word: 'mystery',       hint: 'Something that is difficult or impossible to explain.',       category: 'Mind'      },
    { word: 'crystal',       hint: 'A transparent mineral with a regular geometric shape.',       category: 'Gems'      },
    { word: 'voyage',        hint: 'A long journey, especially by sea or in space.',              category: 'Transport' },
    { word: 'breeze',        hint: 'A gentle, refreshing wind.',                                  category: 'Nature'    },
    { word: 'jungle',        hint: 'A dense tropical forest teeming with wildlife.',              category: 'Nature'    },
];

// ── Difficulty config ──
const DIFF_CONFIG = {
    easy:   { maxLen: 7,   maxWrong: 8, mult: 10, label: 'Easy'   },
    medium: { maxLen: 999, maxWrong: 6, mult: 20, label: 'Medium' },
    hard:   { maxLen: 999, minLen: 8,  maxWrong: 5, mult: 40, label: 'Hard' },
};

// ── State ──
const STATE = { INIT:'INIT', PLAYING:'PLAYING', DONE:'DONE', SAVED:'SAVED' };
let gameState      = STATE.INIT;
let difficulty     = 'easy';
let currentWord    = '';
let currentHint    = '';
let currentCategory= '';
let guessedLetters = new Set();
let wrongCount     = 0;
let maxWrong       = 6;
let hintsUsed      = 0;
let elapsed        = 0;
let timerInterval  = null;
let startTimestamp = null;
let serverSessionId= SESSION_ID;
let collector      = null;

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start game ──
async function startGame() {
    if (gameState !== STATE.INIT) return;
    try {
        const res = await fetch(`../../../games/hangman_quest/hangman_quest_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const d = await res.json();
        if (d.status === 'success') serverSessionId = d.data.session_id;
    } catch(e) {}

    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : { record: ()=>{}, flush: async()=>{} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    gameState = STATE.PLAYING;
    pickWord();
}

// ── Pick a word matching difficulty ──
function pickWord() {
    const cfg = DIFF_CONFIG[difficulty];
    let pool = wordList.filter(w => w.word.length <= (cfg.maxLen || 999));
    if (cfg.minLen) pool = pool.filter(w => w.word.length >= cfg.minLen);
    if (pool.length === 0) pool = wordList; // fallback

    const entry = pool[Math.floor(Math.random() * pool.length)];
    currentWord     = entry.word;
    currentHint     = entry.hint;
    currentCategory = entry.category;

    guessedLetters = new Set();
    wrongCount  = 0;
    hintsUsed   = 0;
    maxWrong    = cfg.maxWrong;

    document.getElementById('hint-text').textContent    = currentHint;
    document.getElementById('category-badge').textContent = currentCategory;
    document.getElementById('hint-msg').textContent     = '';
    document.getElementById('hint-btn').disabled        = false;

    updateHangman();
    updateLivesHearts();
    renderWordDisplay();
    buildKeyboard();
    startTimer();
    updateHUD();
}

function newWord() {
    document.getElementById('result-overlay').classList.remove('show');
    stopTimer();
    if (gameState !== STATE.PLAYING) gameState = STATE.PLAYING;
    pickWord();
}

// ── Word display ──
function renderWordDisplay() {
    const wd = document.getElementById('word-display');
    wd.innerHTML = '';
    [...currentWord].forEach(ch => {
        const slot = document.createElement('div');
        slot.className = 'letter-slot';

        const charEl = document.createElement('div');
        charEl.className = 'letter-char';
        charEl.id = `char-${ch}-${Math.random().toString(36).slice(2,6)}`;

        const lineEl = document.createElement('div');
        lineEl.className = 'letter-line';

        slot.appendChild(charEl);
        slot.appendChild(lineEl);
        wd.appendChild(slot);
    });
    revealGuessed();
}

function revealGuessed() {
    const slots = document.querySelectorAll('#word-display .letter-slot');
    [...currentWord].forEach((ch, i) => {
        const charEl = slots[i].querySelector('.letter-char');
        const lineEl = slots[i].querySelector('.letter-line');
        if (guessedLetters.has(ch)) {
            charEl.textContent = ch.toUpperCase();
            lineEl.classList.add('filled');
        } else {
            charEl.textContent = '';
            lineEl.classList.remove('filled');
        }
    });
}

// ── Animate newly revealed letters ──
function animateReveal(letter, isHint = false) {
    const slots = document.querySelectorAll('#word-display .letter-slot');
    [...currentWord].forEach((ch, i) => {
        if (ch === letter) {
            const charEl = slots[i].querySelector('.letter-char');
            const lineEl = slots[i].querySelector('.letter-line');
            charEl.textContent = ch.toUpperCase();
            charEl.classList.add('revealed');
            if (isHint) { charEl.classList.add('hint-reveal'); lineEl.classList.add('hint-filled'); }
            else { lineEl.classList.add('filled'); }
            setTimeout(() => charEl.classList.remove('revealed'), 400);
        }
    });
}

// ── Keyboard ──
function buildKeyboard() {
    const kb = document.getElementById('keyboard');
    kb.innerHTML = '';
    for (let i = 97; i <= 122; i++) {
        const ch = String.fromCharCode(i);
        const btn = document.createElement('button');
        btn.className = 'key-btn';
        btn.textContent = ch.toUpperCase();
        btn.id = `key-${ch}`;
        btn.addEventListener('click', () => guessLetter(ch));
        kb.appendChild(btn);
    }
}

// ── Guess ──
function guessLetter(letter) {
    if (gameState !== STATE.PLAYING) return;
    if (guessedLetters.has(letter)) return;
    guessedLetters.add(letter);

    const btn = document.getElementById(`key-${letter}`);
    if (currentWord.includes(letter)) {
        btn.classList.add('correct');
        animateReveal(letter);
        playSound('../../../public/sounds/hangman_quest/green.mp3');
        if (collector) collector.record('matches', 1);
    } else {
        wrongCount++;
        btn.classList.add('wrong');
        updateHangman();
        updateLivesHearts();
        playSound('../../../public/sounds/hangman_quest/wrong.mp3');
    }

    btn.disabled = true;
    updateHUD();
    checkEndGame();
}

// ── Hint: reveal a random unrevealed letter ──
function useHint() {
    if (gameState !== STATE.PLAYING) return;
    const unrevealed = [...new Set([...currentWord])].filter(ch => !guessedLetters.has(ch));
    if (unrevealed.length === 0) return;

    const letter = unrevealed[Math.floor(Math.random() * unrevealed.length)];
    guessedLetters.add(letter);
    hintsUsed++;

    const btn = document.getElementById(`key-${letter}`);
    if (btn) { btn.classList.add('hinted'); btn.disabled = true; }

    animateReveal(letter, true);
    playSound('../../../public/sounds/hangman_quest/green.mp3');
    updateHUD();

    document.getElementById('hint-msg').textContent = `💡 Revealed "${letter.toUpperCase()}" — score ×0.80 per hint`;
    setTimeout(() => document.getElementById('hint-msg').textContent = '', 4000);

    checkEndGame();
}

// ── Hangman image ──
// ── Hangman image ──
function updateHangman() {
    // You have 7 images total: indices 0 through 6
    const maxImageIndex = 6;
    
    // Calculate which image to show based on the percentage of lives lost
    let imageIndex = Math.round((wrongCount / maxWrong) * maxImageIndex);
    
    // Safety check to ensure we never request an image outside the 0-6 range
    if (imageIndex > maxImageIndex) imageIndex = maxImageIndex;
    if (imageIndex < 0) imageIndex = 0;

    document.getElementById('hangman-img').src = `../../../public/images/GAMES/hangman_quest/hangman-${imageIndex}.svg`;
}

// ── Hearts display ──
function updateLivesHearts() {
    const el = document.getElementById('lives-hearts');
    const remaining = maxWrong - wrongCount;
    el.innerHTML = '';
    for (let i = 0; i < maxWrong; i++) {
        const heart = document.createElement('span');
        heart.textContent = i < remaining ? '❤️' : '🖤';
        el.appendChild(heart);
    }
    document.getElementById('hud-lives').textContent = remaining;
}

// ── Win / lose check ──
function checkEndGame() {
    const allRevealed = [...currentWord].every(ch => guessedLetters.has(ch));
    if (allRevealed) { setTimeout(() => endGame(true), 250); return; }
    if (wrongCount >= maxWrong) { setTimeout(() => endGame(false), 250); }
}

async function endGame(isVictory) {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    stopTimer();
    if (collector) await collector.flush();

    const score = isVictory ? calcScore() : 0;

    let emoji;
    if (!isVictory)      emoji = '😢';
    else if (score > 800) emoji = '🏆';
    else if (score > 400) emoji = '🎉';
    else                  emoji = '👍';

    document.getElementById('result-emoji').textContent         = emoji;
    document.getElementById('result-title').textContent         = isVictory ? 'Solved it!' : 'Game Over!';
    document.getElementById('result-word').textContent          = `The word was: ${currentWord.toUpperCase()}`;
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent        =
        `${elapsed}s · ${wrongCount} wrong · ${hintsUsed} hint${hintsUsed!==1?'s':''} · ${DIFF_CONFIG[difficulty].label}`;
    document.getElementById('result-overlay').classList.add('show');
    playSound(isVictory ? '../../../public/sounds/hangman_quest/green.mp3' : '../../../public/sounds/hangman_quest/wrong.mp3');

    await submitScore(score, Math.max(3, elapsed));
    gameState = STATE.SAVED;
}

// ── Score ──
function calcScore() {
    const cfg        = DIFF_CONFIG[difficulty];
    const timeBonus  = Math.max(0, 1000 - elapsed * 2);
    const wrongPen   = wrongCount * 60;
    const raw        = Math.max(0, Math.round((timeBonus - wrongPen) * cfg.mult / 10));
    return Math.round(raw * Math.pow(0.80, hintsUsed));
}

function updateHUD() {
    document.getElementById('hud-score').textContent = gameState === STATE.PLAYING ? calcScore() : 0;
}

// ── Timer ──
function startTimer() {
    stopTimer();
    elapsed = 0; startTimestamp = Date.now();
    timerInterval = setInterval(() => {
        elapsed = Math.floor((Date.now() - startTimestamp) / 1000);
        document.getElementById('hud-timer').textContent = elapsed + 's';
        const pill = document.getElementById('timer-pill');
        if (elapsed >= 90) pill.classList.add('urgent');
        else pill.classList.remove('urgent');
        updateHUD();
    }, 500);
}
function stopTimer() { clearInterval(timerInterval); }

// ── Submit score ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/hangman_quest/hangman_quest_backend.php?action=score`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ session_id: serverSessionId, points, completion_time: completionTime, difficulty })
        });
    } catch(e) {}
    finally { badge.classList.remove('show'); }
}

// ── Navigation ──
function resetToMenu() {
    document.getElementById('result-overlay').classList.remove('show');
    document.getElementById('screen-game').style.display       = 'none';
    document.getElementById('screen-difficulty').style.display = 'flex';
    gameState = STATE.INIT;
    stopTimer();
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Sound ──
function playSound(name) {
    try {
        const audio = new Audio(name);
        audio.volume = 0.3;
        audio.play();
    } catch(e) {}
}

// ── Keyboard shortcuts ──
window.addEventListener('keydown', e => {
    if (gameState !== STATE.PLAYING) return;
    const letter = e.key.toLowerCase();
    if (letter >= 'a' && letter <= 'z' && letter.length === 1) {
        e.preventDefault();
        guessLetter(letter);
    }
});

// ── Particle canvas ──
(function particles() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const COLORS = ['#FFB0D0','#FFD700','#4AACFF','#4ECDC4','#9D3FFF'];
    let pts = [];
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 40; i++) pts.push({
        px: Math.random()*c.width, py: Math.random()*c.height,
        r: Math.random()*3+1, vx: (Math.random()-.5)*.4, vy: (Math.random()-.5)*.4,
        col: COLORS[Math.floor(Math.random()*COLORS.length)],
    });
    function draw() {
        x.clearRect(0, 0, c.width, c.height);
        pts.forEach(p => {
            x.beginPath(); x.arc(p.px, p.py, p.r, 0, Math.PI*2);
            x.fillStyle = p.col + '55'; x.fill();
            p.px += p.vx; p.py += p.vy;
            if (p.px < 0 || p.px > c.width)  p.vx *= -1;
            if (p.py < 0 || p.py > c.height) p.vy *= -1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>