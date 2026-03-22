<?php
// views/child/games/spelling_bee.php
// YOPY Spelling Bee | Category: Language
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOPY — Spelling Bee</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Oxanium:wght@600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:    #FFB0D0;
            --rose-d:  #e8789e;
            --yellow:  #FFD700;
            --violet:  #9D3FFF;
            --mint:    #4ECDC4;
            --sky:     #4AACFF;
            --amber:   #f59e0b;
            --bg:      #fffbeb;
            --shadow:  0 8px 24px rgba(232,120,158,.2);
            --success: #10b981;
            --danger:  #ef4444;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background: var(--bg); min-height: 100vh; overflow-x: hidden; }
        #particles { position: fixed; inset: 0; pointer-events: none; z-index: 0; }

        /* ── Topbar ── */
        .topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 24px; background: white;
            box-shadow: 0 2px 12px rgba(245,158,11,.2);
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-logo {
            font-family: 'Fredoka One', cursive; font-size: 26px;
            background: linear-gradient(135deg, var(--amber), #f97316);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .topbar-center { display: flex; gap: 12px; align-items: center; }
        .hud-pill {
            background: #fffbeb; border-radius: 999px; padding: 6px 16px;
            font-family: 'Fredoka One', cursive; font-size: 17px; color: var(--amber);
            display: flex; align-items: center; gap: 5px;
        }
        .hud-pill span { font-family: 'Nunito', sans-serif; font-size: 11px; color: #aaa; }
        .lives-display { display: flex; gap: 4px; align-items: center; }
        .life-icon { font-size: 20px; transition: transform .3s; }
        .life-icon.lost { filter: grayscale(1); opacity: .3; transform: scale(.8); }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .topbar-buddy { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #888; }
        .buddy-avatar {
            width: 38px; height: 38px; border-radius: 50%; background: #fef3c7;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
            animation: float 3s ease-in-out infinite;
        }
        .btn-back {
            font-family: 'Fredoka One', cursive; font-size: 13px;
            background: white; color: var(--amber); border: 2px solid var(--amber);
            border-radius: 999px; padding: 6px 16px; cursor: pointer;
            text-decoration: none; transition: all .2s;
        }
        .btn-back:hover { background: #fffbeb; }

        /* ── Difficulty screen ── */
        #screen-difficulty {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; min-height: calc(100vh - 70px);
            position: relative; z-index: 1; gap: 24px; padding: 20px;
        }
        #screen-difficulty h1 { font-family: 'Fredoka One', cursive; font-size: 42px; color: var(--amber); }
        #screen-difficulty p  { font-size: 15px; color: #888; text-align: center; max-width: 400px; }
        .difficulty-cards { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; }
        .diff-card {
            background: white; border-radius: 20px; padding: 28px 24px; text-align: center;
            box-shadow: var(--shadow); cursor: pointer; border: 3px solid transparent;
            transition: all .25s; min-width: 155px;
        }
        .diff-card:hover  { transform: translateY(-6px); border-color: var(--amber); }
        .diff-card.selected { border-color: var(--amber); background: #fffbeb; }
        .diff-card .diff-icon  { font-size: 38px; margin-bottom: 8px; }
        .diff-card .diff-name  { font-family: 'Fredoka One', cursive; font-size: 21px; color: var(--amber); margin-bottom: 5px; }
        .diff-card .diff-info  { font-size: 12px; color: #999; line-height: 1.6; }
        .diff-card .diff-badge { margin-top: 8px; padding: 4px 12px; background: var(--amber); border-radius: 999px; font-size: 11px; color: white; font-weight: 700; }
        .btn-start {
            font-family: 'Fredoka One', cursive; font-size: 22px;
            background: linear-gradient(135deg, var(--amber), #f97316);
            color: white; border: none; border-radius: 999px;
            padding: 15px 50px; cursor: pointer;
            box-shadow: 0 6px 20px rgba(245,158,11,.4); transition: all .2s;
        }
        .btn-start:hover { transform: translateY(-3px); }

        /* ── Game screen ── */
        #screen-game {
            display: none; flex-direction: column; align-items: center;
            padding: 24px 16px 40px; position: relative; z-index: 1; gap: 20px;
        }

        /* ── Bee mascot + speak area ── */
        #bee-area {
            display: flex; flex-direction: column; align-items: center; gap: 10px;
        }
        #bee-svg {
            font-size: 80px; cursor: pointer;
            animation: float 3s ease-in-out infinite;
            transition: transform .2s;
            user-select: none;
        }
        #bee-svg:hover { transform: scale(1.1); }
        #bee-svg:active { transform: scale(.95); }
        #bee-label {
            font-size: 13px; color: #aaa; text-align: center;
        }

        /* ── Word counter ── */
        #word-badge { font-family: 'Fredoka One', cursive; font-size: 14px; color: #bbb; }

        /* ── Text input ── */
        #spell-input-wrap { position: relative; width: min(340px, 90vw); }
        #spell-input {
            width: 100%; padding: 14px 20px;
            font-family: 'Oxanium', sans-serif; font-size: 26px; font-weight: 600;
            letter-spacing: 3px; text-align: center;
            border: 3px solid #fde68a; border-radius: 16px;
            background: white; outline: none; color: #333;
            transition: border-color .2s, box-shadow .2s;
        }
        #spell-input:focus { border-color: var(--amber); box-shadow: 0 0 0 4px rgba(245,158,11,.15); }
        #spell-input.correct { border-color: var(--success); background: rgba(16,185,129,.06); }
        #spell-input.wrong   { border-color: var(--danger);  background: rgba(239,68,68,.06); animation: shake .4s ease; }
        @keyframes shake { 0%,100%{transform:translateX(0)} 20%{transform:translateX(-8px)} 60%{transform:translateX(8px)} }

        /* ── Feedback ── */
        #feedback-msg {
            font-family: 'Fredoka One', cursive; font-size: 22px; min-height: 30px;
            text-align: center; transition: opacity .2s;
        }
        #feedback-msg.correct { color: var(--success); }
        #feedback-msg.wrong   { color: var(--danger); }
        #reveal-word { font-family: 'Oxanium', sans-serif; font-size: 18px; font-weight: 700; letter-spacing: 3px; color: #aaa; min-height: 24px; text-align: center; }

        /* ── Hint / meaning ── */
        #meaning-box {
            display: none; max-width: 360px; width: 90%;
            background: white; border-radius: 16px; padding: 14px 18px;
            box-shadow: 0 6px 24px rgba(245,158,11,.18); border-left: 4px solid var(--amber);
            font-size: 14px; color: #555; line-height: 1.6; text-align: left;
            animation: slideDown .3s ease;
        }
        #meaning-box.show { display: block; }
        #meaning-box strong { color: var(--amber); display: block; margin-bottom: 4px; font-size: 13px; }
        @keyframes slideDown { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }

        /* ── Controls ── */
        .game-controls { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }
        .ctrl-btn {
            font-family: 'Fredoka One', cursive; font-size: 16px; border: none;
            border-radius: 999px; padding: 10px 22px; cursor: pointer; transition: all .2s;
        }
        .ctrl-btn.primary { background: linear-gradient(135deg, var(--amber), #f97316); color: white; box-shadow: 0 4px 14px rgba(245,158,11,.3); }
        .ctrl-btn.primary:hover { transform: translateY(-2px); }
        .ctrl-btn.speak  { background: white; color: var(--sky); border: 2px solid var(--sky); }
        .ctrl-btn.speak:hover { background: #f0f9ff; }
        .ctrl-btn.hint   { background: white; color: #a855f7; border: 2px solid #a855f7; }
        .ctrl-btn.hint:hover { background: #fdf4ff; }
        .ctrl-btn.skip   { background: white; color: #6b7280; border: 2px solid #d1d5db; }
        .ctrl-btn.skip:hover { background: #f9fafb; }
        .ctrl-btn:disabled { opacity: .4; pointer-events: none; }

        /* ── Result overlay ── */
        #result-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(255,251,235,.93); backdrop-filter: blur(10px);
            z-index: 200; flex-direction: column;
            align-items: center; justify-content: center; gap: 16px;
            text-align: center; padding: 24px;
        }
        #result-overlay.show { display: flex; }
        .result-emoji  { font-size: 72px; animation: bounce .6s ease; }
        .result-title  { font-family: 'Fredoka One', cursive; font-size: 44px; color: var(--amber); }
        .result-score  { font-family: 'Fredoka One', cursive; font-size: 32px; color: var(--violet); }
        .result-detail { font-size: 15px; color: #999; }
        .result-btns   { display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; margin-top: 6px; }
        .btn-play-again {
            font-family: 'Fredoka One', cursive; font-size: 19px;
            background: linear-gradient(135deg, var(--amber), #f97316);
            color: white; border: none; border-radius: 999px;
            padding: 13px 38px; cursor: pointer;
            box-shadow: 0 6px 18px rgba(245,158,11,.4); transition: all .2s;
        }
        .btn-play-again:hover { transform: translateY(-3px); }
        .btn-menu-out {
            font-family: 'Fredoka One', cursive; font-size: 19px;
            background: white; color: var(--violet); border: 2px solid var(--violet);
            border-radius: 999px; padding: 13px 38px; cursor: pointer; transition: all .2s;
        }
        .btn-menu-out:hover { background: #fdf5ff; }

        .submitting-badge {
            display: none; position: fixed; bottom: 20px; right: 20px;
            background: white; border-radius: 12px; padding: 10px 18px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1); font-size: 14px; color: #888; z-index: 300;
        }
        .submitting-badge.show { display: block; }

        @keyframes float  { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
        @keyframes bounce { 0%{transform:scale(.5)} 70%{transform:scale(1.1)} 100%{transform:scale(1)} }
        @keyframes wufff  { 0%{clip-path:circle(0% at 50% 50%);opacity:0} 100%{clip-path:circle(150% at 50% 50%);opacity:1} }
        .wufff-enter { animation: wufff .45s cubic-bezier(.4,0,.2,1) forwards; }
        @media (prefers-reduced-motion: reduce) { .wufff-enter, .buddy-avatar, #bee-svg { animation: none; } }
    </style>
</head>
<body>

<canvas id="particles"></canvas>

<!-- ── Topbar ── -->
<div class="topbar">
    <div class="topbar-logo">YOPY</div>
    <div class="topbar-center">
        <div class="hud-pill"><span>Score</span><span id="hud-score">0</span></div>
        <div class="lives-display" id="lives-display">
            <span class="life-icon" id="life-0">🐝</span>
            <span class="life-icon" id="life-1">🐝</span>
            <span class="life-icon" id="life-2">🐝</span>
        </div>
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
    <h1>Spelling Bee 🐝</h1>
    <p>Listen to the word, then type its correct spelling!</p>

    <div class="difficulty-cards">
        <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
            <div class="diff-icon">🌟</div>
            <div class="diff-name">Easy</div>
            <div class="diff-info">Simple everyday words<br>3 lives</div>
            <div class="diff-badge">×10 pts/word</div>
        </div>
        <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
            <div class="diff-icon">🔥</div>
            <div class="diff-name">Medium</div>
            <div class="diff-info">Trickier spellings<br>3 lives</div>
            <div class="diff-badge">×15 pts/word</div>
        </div>
        <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
            <div class="diff-icon">💎</div>
            <div class="diff-name">Hard</div>
            <div class="diff-info">Challenging vocabulary<br>3 lives</div>
            <div class="diff-badge">×20 pts/word</div>
        </div>
    </div>

    <button class="btn-start" onclick="startGame()">Play!</button>
</div>

<!-- ── Game screen ── -->
<div id="screen-game">

    <div id="word-badge">Word <span id="word-num">1</span></div>

    <div id="bee-area">
        <div id="bee-svg" onclick="speakWord()" title="Click to hear the word again">🐝</div>
        <div id="bee-label">Click the bee to hear the word!</div>
    </div>

    <div id="spell-input-wrap">
        <input id="spell-input" type="text" placeholder="Type your spelling…"
               autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
    </div>

    <div id="feedback-msg"></div>
    <div id="reveal-word"></div>

    <div id="meaning-box"><strong>💡 Definition</strong><span id="meaning-text"></span></div>

    <div class="game-controls">
        <button class="ctrl-btn primary" onclick="submitSpelling()">✓ Submit</button>
        <button class="ctrl-btn speak"   onclick="speakWord()">🔊 Hear again</button>
        <button class="ctrl-btn speak"   onclick="speakSentence()" id="btn-sentence">📖 Sentence</button>
        <button class="ctrl-btn hint"    onclick="showMeaning()" id="btn-meaning">💡 Meaning</button>
        <button class="ctrl-btn skip"    onclick="skipWord()">Skip →</button>
    </div>
</div>

<!-- ── Result overlay ── -->
<div id="result-overlay">
    <div class="result-emoji" id="result-emoji">🎉</div>
    <div class="result-title" id="result-title">Game Over!</div>
    <div class="result-score" id="result-score-display">Score: 0</div>
    <div class="result-detail" id="result-detail"></div>
    <div class="result-btns">
        <button class="btn-play-again" onclick="resetToMenu()">Play Again</button>
        <button class="btn-menu-out"   onclick="goMenu()">Menu</button>
    </div>
</div>
<div class="submitting-badge" id="submitting-badge">⏳ Saving score…</div>

<script src="../../../public/js/games/BehaviorCollector.js"></script>
<script src="../../../public/js/games/GameEngine.js"></script>

<script>
// ── PHP values ──
const GAME_ID    = 'spelling_bee';
const SESSION_ID = '<?= $sessionId ?>';
const BUDDY_ID   = '<?= $buddyId ?>';

const BUDDY_EMOJIS = { joy:'😊', sadness:'😢', anger:'😠', disgust:'🤢', fear:'😨', anxiety:'😰' };
document.getElementById('buddy-avatar').textContent = BUDDY_EMOJIS[BUDDY_ID] || '😊';

// ── Word banks by difficulty ──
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
        { word:'shadow',   sentence:'Her shadow was long in the afternoon.','meaning':'A dark shape made when light is blocked.' },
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

// ── State machine ──
const STATE = { INIT:'INITIALISÉ', PLAYING:'EN_COURS', DONE:'TERMINÉ', SAVED:'RÉSULTAT_STOCKÉ' };
let gameState = STATE.INIT;

const DIFF_CONFIG = {
    easy:   { mult: 10, maxLives: 3, label: 'Easy'   },
    medium: { mult: 15, maxLives: 3, label: 'Medium' },
    hard:   { mult: 20, maxLives: 3, label: 'Hard'   },
};

// ── Game state ──
let difficulty      = 'easy';
let pool            = [];
let usedSet         = new Set();
let currentEntry    = null;
let wordsSolved     = 0;
let wordsSkipped    = 0;
let hintsUsed       = 0;
let lives           = 3;
let score           = 0;
let wordCount       = 0;
let serverSessionId = SESSION_ID;
let collector       = null;
let meaningShown    = false;
let speechReady     = false;

// ── Check speech synthesis ──
window.addEventListener('load', () => {
    if ('speechSynthesis' in window) {
        speechSynthesis.getVoices(); // warm up
        speechReady = true;
    }
});

// ── Speak ──
function speak(text, rate = 0.85, pitch = 1.05) {
    if (!speechReady && !('speechSynthesis' in window)) return;
    speechSynthesis.cancel();
    const utt = new SpeechSynthesisUtterance(text);
    utt.lang  = 'en-US';
    utt.rate  = rate;
    utt.pitch = pitch;
    // Bee bounces while speaking
    const bee = document.getElementById('bee-svg');
    bee.style.animation = 'none';
    setTimeout(() => { bee.style.animation = ''; }, 50);
    speechSynthesis.speak(utt);
}

function speakWord()     { if (currentEntry) speak(currentEntry.word, 0.75, 1.0); }
function speakSentence() {
    if (!currentEntry) return;
    speak(currentEntry.sentence, 0.9, 1.0);
    score = Math.max(0, score - 2);
    updateHUD();
    setFeedback('📖 −2 pts for sentence hint', 'wrong');
    setTimeout(() => setFeedback('', ''), 1500);
}

// ── Difficulty selection ──
function selectDiff(el, diff) {
    document.querySelectorAll('.diff-card').forEach(c => c.classList.remove('selected'));
    el.classList.add('selected');
    difficulty = diff;
}

// ── Start session ──
async function startGame() {
    if (gameState !== STATE.INIT) return;

    try {
        const res = await fetch(`../../../games/spelling_bee/spelling_bee_backend.php?action=start`, {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ difficulty })
        });
        const data = await res.json();
        if (data.status === 'success') serverSessionId = data.data.session_id;
    } catch(e) {}

    gameState = STATE.PLAYING;
    collector = (typeof BehaviorCollector !== 'undefined')
        ? new BehaviorCollector(GAME_ID) : { record:()=>{}, flush:async()=>{} };

    document.getElementById('screen-difficulty').style.display = 'none';
    const gs = document.getElementById('screen-game');
    gs.style.display = 'flex';
    gs.classList.add('wufff-enter');

    const cfg = DIFF_CONFIG[difficulty];
    lives = cfg.maxLives;
    pool  = shuffle([...WORD_DATA[difficulty]]);
    usedSet.clear();
    wordsSolved = wordsSkipped = hintsUsed = score = wordCount = 0;
    updateHUD();
    updateLives();
    nextWord();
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
    inp.value = '';
    inp.className = '';
    inp.focus();

    // Speak word automatically after short delay
    setTimeout(() => speakWord(), 400);
}

// ── Submit spelling ──
function submitSpelling() {
    if (gameState !== STATE.PLAYING || !currentEntry) return;

    const inp     = document.getElementById('spell-input');
    const attempt = inp.value.trim().toLowerCase();
    if (!attempt) return;

    if (attempt === currentEntry.word) {
        // ✅ Correct
        const cfg   = DIFF_CONFIG[difficulty];
        const bonus = meaningShown ? Math.floor(cfg.mult / 2) : cfg.mult;
        score += bonus;
        wordsSolved++;
        updateHUD();
        if (collector) collector.record('matches', 1);

        inp.classList.add('correct');
        setFeedback(`✅ Correct! +${bonus} pts`, 'correct');
        speak('Correct! Well done!', 1.1, 1.2);

        setTimeout(() => nextWord(), 1200);
    } else {
        // ❌ Wrong
        lives--;
        updateLives();
        if (collector) collector.record('errors', 1);

        inp.classList.add('wrong');
        setFeedback(`❌ Not quite — try again!`, 'wrong');
        inp.value = '';
        setTimeout(() => { inp.classList.remove('wrong'); }, 500);

        if (lives <= 0) {
            document.getElementById('reveal-word').textContent = currentEntry.word.toUpperCase();
            setFeedback(`❌ The word was: ${currentEntry.word}`, 'wrong');
            setTimeout(() => endGame(), 2000);
        }
    }
}

// ── Show meaning (hint — halves the points for this word) ──
function showMeaning() {
    if (!currentEntry || !gameState === STATE.PLAYING) return;
    meaningShown = true;
    hintsUsed++;
    if (collector) collector.record('hints', 1);
    document.getElementById('meaning-text').textContent = currentEntry.meaning;
    document.getElementById('meaning-box').classList.add('show');
    setFeedback('💡 Meaning shown — half points this word', 'wrong');
    setTimeout(() => setFeedback('', ''), 1800);
}

// ── Skip word ──
function skipWord() {
    if (gameState !== STATE.PLAYING) return;
    document.getElementById('reveal-word').textContent = currentEntry ? currentEntry.word.toUpperCase() : '';
    wordsSkipped++;
    if (collector) collector.record('errors', 1);
    setFeedback(`Word was: ${currentEntry?.word || ''}`, 'wrong');
    setTimeout(() => nextWord(), 1400);
}

// ── Lives display ──
function updateLives() {
    const cfg = DIFF_CONFIG[difficulty];
    for (let i = 0; i < cfg.maxLives; i++) {
        const el = document.getElementById(`life-${i}`);
        if (el) el.classList.toggle('lost', i >= lives);
    }
}

// ── HUD ──
function updateHUD() {
    document.getElementById('hud-score').textContent = score;
}

// ── Feedback ──
function setFeedback(msg, cls) {
    const el = document.getElementById('feedback-msg');
    el.textContent = msg;
    el.className   = cls || '';
    el.style.opacity = msg ? '1' : '0';
}

// ── End game ──
async function endGame() {
    if (gameState !== STATE.PLAYING) return;
    gameState = STATE.DONE;
    speechSynthesis.cancel();
    if (collector) await collector.flush();

    const cfg = DIFF_CONFIG[difficulty];
    let emoji, title;
    if      (wordsSolved >= 15) { emoji = '🏆'; title = 'Spelling Champion!'; }
    else if (wordsSolved >= 8)  { emoji = '🎉'; title = 'Great speller!'; }
    else if (wordsSolved >= 4)  { emoji = '👍'; title = 'Good effort!'; }
    else                        { emoji = '😅'; title = 'Keep practising!'; }

    document.getElementById('result-emoji').textContent        = emoji;
    document.getElementById('result-title').textContent        = title;
    document.getElementById('result-score-display').textContent = `Score: ${score}`;
    document.getElementById('result-detail').textContent =
        `${wordsSolved} correct · ${wordsSkipped} skipped · ${hintsUsed} hint${hintsUsed!==1?'s':''} · ${cfg.label}`;
    document.getElementById('result-overlay').classList.add('show');

    await submitScore(score, Math.max(3, wordCount * 5));
    gameState = STATE.SAVED;
}

// ── Submit ──
async function submitScore(points, completionTime) {
    const badge = document.getElementById('submitting-badge');
    badge.classList.add('show');
    try {
        await fetch(`../../../games/spelling_bee/spelling_bee_backend.php?action=score`, {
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
    speechSynthesis.cancel();
}
function goMenu() { window.location.href = '../game-menu/menu.php'; }

// ── Keyboard ──
document.getElementById('spell-input').addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); submitSpelling(); }
});

// ── Shuffle ──
function shuffle(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}

// ── Particle canvas ──
(function particles() {
    const c = document.getElementById('particles');
    const x = c.getContext('2d');
    const COLORS = ['#fde68a','#fbbf24','#f59e0b','#4AACFF','#4ECDC4'];
    let pts = [];
    function resize() { c.width = window.innerWidth; c.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);
    for (let i = 0; i < 40; i++) pts.push({
        px: Math.random()*c.width, py: Math.random()*c.height,
        r: Math.random()*3+1, vx:(Math.random()-.5)*.4, vy:(Math.random()-.5)*.4,
        col: COLORS[Math.floor(Math.random()*COLORS.length)],
    });
    function draw() {
        x.clearRect(0,0,c.width,c.height);
        pts.forEach(p => {
            x.beginPath(); x.arc(p.px,p.py,p.r,0,Math.PI*2);
            x.fillStyle=p.col+'55'; x.fill();
            p.px+=p.vx; p.py+=p.vy;
            if(p.px<0||p.px>c.width)  p.vx*=-1;
            if(p.py<0||p.py>c.height) p.vy*=-1;
        });
        requestAnimationFrame(draw);
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) draw();
})();
</script>
</body>
</html>