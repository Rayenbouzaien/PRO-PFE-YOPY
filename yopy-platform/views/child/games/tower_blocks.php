<?php
// views/child/games/tetris.php
// YOPY Tetris | Category: Strategy / Reaction
// SRS: REQ-13, REQ-14, REQ-15, REQ-18 | BR-05, BR-06, BR-07, BR-08
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['chosen_mode'] ?? '') !== 'child') {
    header('Location: ../../../views/auth/login.php'); exit;
}
$nickname  = htmlspecialchars($_SESSION['username']  ?? 'Explorer');
$buddyId   = htmlspecialchars($_SESSION['chosen_character']['id'] ?? 'joy');
$sessionId = htmlspecialchars($_SESSION['current_game_session'] ?? '');
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r83/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/latest/TweenMax.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <title>YOPY — Tower Blocks</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700;800&family=Oxanium:wght@700;800&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Comfortaa');
        html, body { margin: 0; overflow: hidden; height: 100%; width: 100%; position: relative; font-family: 'Comfortaa', cursive; }
        #container { width: 100%; height: 100%; }
        #container #heading{ position: absolute; bottom: 30px; width: 80%; text-align: center; font-size: 10vh; transition: transform 0.5s ease; color: #334; transform: translatey(500px) scale(1); }
        #container #score { position: absolute; top: 20px; width: 100%; text-align: center; font-size: 10vh; transition: transform 0.5s ease; color: #334; transform: translatey(-200px) scale(1); }
        #container #game { position: absolute; top: 0; right: 0; bottom: 0; left: 0; }
        #container .game-over { position: absolute; top: 0; left: 0; width: 100%; height: 85%; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        #container .game-over * { transition: opacity 0.5s ease, transform 0.5s ease; opacity: 0; transform: translatey(-50px); color: #334; }
        #container .game-over h2 { margin: 0; padding: 0; font-size: 40px; }
        #container .game-ready { position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: space-around; }
        #container .game-ready #start-button { transition: opacity 0.5s ease, transform 0.5s ease; opacity: 0; transform: translatey(-50px); border: 3px solid #334; margin: 100px; padding: 10px 20px; background-color: transparent; color: #334; font-size: 30px; }
        #container #instructions { position: absolute; width: 100%; top: 16vh; left: 0; text-align: center; transition: opacity 0.5s ease, transform 0.5s ease; opacity: 0; }
        #container #instructions.hide { opacity: 0 !important; }
        #container.playing #score, #container.resetting #score { transform: translatey(0px) scale(1); }
        #container.playing #instructions { opacity: 1; }
        #container.ready .game-ready #heading { opacity: 1; transform: translatey(0); }
        #container.ready .game-ready #start-button { opacity: 1; transform: translatey(0); }
        #container.ended #score { transform: translatey(6vh) scale(1.5); }
        #container.ended .game-over * { opacity: 1; transform: translatey(0); }
        #container.ended .game-over p { transition-delay: 0.3s; }
        
        /* YOPY Topbar and UI Elements */
        .topbar { display: flex; justify-content: space-between; padding: 10px 20px; background: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); position: relative; z-index: 10; align-items: center; }
        .hud-pill { display: inline-block; margin: 0 10px; padding: 5px 15px; background: #eee; border-radius: 20px; font-weight: bold; }
        .topbar-buddy { display: flex; align-items: center; gap: 10px; }
        #screen-difficulty { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; position: absolute; width: 100%; top: 0; background: white; z-index: 5; }
        .difficulty-cards { display: flex; gap: 20px; margin: 20px 0; }
        .diff-card { border: 2px solid #ccc; padding: 20px; border-radius: 10px; cursor: pointer; text-align: center; }
        .diff-card.selected { border-color: #334; background: #f0f0f0; }
        .btn-start, .ctrl-btn { padding: 10px 20px; font-size: 1.2rem; cursor: pointer; border: none; background: #334; color: white; border-radius: 5px; }
        .ctrl-btns { position: absolute; bottom: 20px; width: 100%; text-align: center; z-index: 10; }
        .game-overlay { display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.9); z-index: 20; align-items: center; justify-content: center; text-align: center; }
        .game-overlay.show { display: flex; }
        .tb-menu { margin-left: auto; }
        .btn-back {
            font-family: 'Fredoka One', cursive;
            font-size: 14px;
            background: white;
            border: 2px solid var(--violet);
            border-radius: 999px;
            padding: 6px 14px;
            text-decoration: none;
            color: var(--violet);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-back:hover {
            background: var(--violet);
            color: white;
            transform: translateY(-2px);
        }
        /* Added styles for HUD items */
        .tb-stats {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .tb-stats > div {
            background: #f5f5f5;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .tb-stats span:first-child {
            font-weight: normal;
            margin-right: 5px;
        }
    </style>
</head>
<body>
   <div class="topbar">
    <div class="tb-logo">YOPY</div>
    <div class="tb-stats">
        <div class="tb-score"><span>Score</span><span id="tb-score">0</span></div>
        <div class="tb-blocks"><span>Blocs</span><span id="hud-blocks">0</span></div>
        <div class="tb-timer"><span>Temps</span><span id="hud-timer">0s</span></div>
    </div>
    <div class="tb-buddy">
        <span><?= $nickname ?></span>
        <div class="buddy-av" id="buddy-av">😊</div>
    </div>
    <div class="tb-menu">
        <a href="../game-menu/menu.php" class="btn-back">← Menu</a>
    </div>
</div>

    <div id="screen-difficulty">
        <h1>Tower Blocks</h1>
        <p>Stack blocks as high as you can! Click or tap at the right moment.</p>
        <div class="difficulty-cards">
            <div class="diff-card selected" data-diff="easy" onclick="selectDiff(this,'easy')">
                <div class="diff-icon">🌟</div>
                <div class="diff-name">Easy</div>
                <div class="diff-info">Vitesse normale<br>×10 pts / bloc</div>
                <div class="diff-badge">×10</div>
            </div>
            <div class="diff-card" data-diff="medium" onclick="selectDiff(this,'medium')">
                <div class="diff-icon">🔥</div>
                <div class="diff-name">Medium</div>
                <div class="diff-info">Vitesse rapide<br>×20 pts / bloc</div>
                <div class="diff-badge">×20</div>
            </div>
            <div class="diff-card" data-diff="hard" onclick="selectDiff(this,'hard')">
                <div class="diff-icon">💎</div>
                <div class="diff-name">Hard</div>
                <div class="diff-info">Vitesse très rapide<br>×40 pts / bloc</div>
                <div class="diff-badge">×40</div>
            </div>
        </div>
        <button class="btn-start" onclick="startGame()">Jouer</button>
    </div>

    <div id="container" style="display:none;">
        <div id="game"></div>
        <div id="score">0</div>
        <div id="instructions">Cliquez ou appuyez sur espace pour poser le bloc</div>
        
        <div class="ctrl-btns">
            <button class="ctrl-btn" onclick="resetGame()">🔄 Recommencer</button>
            <button class="ctrl-btn" onclick="backToMenu()">🏠 Changer taille</button>
        </div>

        <div class="game-overlay" id="game-overlay">
            <div class="content">
                <h2>Partie terminée</h2>
                <p id="final-score-msg">Vous avez posé 0 blocs !<br>Score : 0</p>
                <p id="final-time-msg">Temps : 0s</p>
                <button class="ctrl-btn" onclick="restartGame()">Rejouer</button>
                <button class="ctrl-btn" onclick="backToMenu()">Menu</button>
            </div>
        </div>
    </div>

    <div class="debug-toast" id="debug-toast"></div>
    <div class="submitting-badge" id="submitting-badge">⏳ Enregistrement…</div>

    <script>
        // ==================== Constants & Setup ====================
        const GAME_ID    = 'tower_blocks';
        const SESSION_ID = '<?= $sessionId ?>';
        const BUDDY_ID   = '<?= $buddyId ?>';
        const BUDDY_EMOJIS = {joy:'😊',sadness:'😢',anger:'😠',disgust:'🤢',fear:'😨',anxiety:'😰'};
        document.getElementById('buddy-av').textContent = BUDDY_EMOJIS[BUDDY_ID]||'😊';

        let selectedDifficulty = 'easy';
        let towerGameInstance = null;
        let gameStartTime = 0;
        let gameTimerInterval = null;

        // ==================== Behavior Collector ====================
        class BehaviorCollector {
            constructor(gameId, options = {}) {
                this.gameId = gameId;
                this.signals = {};
                this.startTime = Date.now();
                this.flushInterval = options.flushInterval || 0;
                this.endpoint = options.endpoint || '/game/session/behavior';
                this.timer = null;
                if (this.flushInterval > 0) this.timer = setInterval(() => this.flush(), this.flushInterval);
            }
            record(signalName, value) {
                if (!this.signals[signalName]) this.signals[signalName] = [];
                this.signals[signalName].push({ value: value, timestamp: Date.now() });
            }
            aggregate() {
                const agg = { session_duration: (Date.now() - this.startTime) / 1000 };
                const errors = this.signals.errors?.length || 0;
                const attempts = this.signals.attempts?.length || 0;
                if (attempts > 0) agg.error_rate = errors / attempts;
                if (this.signals.move_count) agg.move_count = this.signals.move_count.length;
                if (this.signals.final_score?.length) agg.final_score = this.signals.final_score[this.signals.final_score.length - 1].value;
                return agg;
            }
            async flush() {
                if (Object.keys(this.signals).length === 0) return;
                const payload = { game_id: this.gameId, signals: this.aggregate(), raw_count: Object.keys(this.signals).reduce((acc, key) => acc + this.signals[key].length, 0) };
                try { await fetch(this.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }); } catch(e) {}
            }
            destroy() { if (this.timer) clearInterval(this.timer); this.timer = null; }
        }
        
        const collector = new BehaviorCollector(GAME_ID);

        // ==================== UI & State Management ====================
        function selectDiff(el, diff) {
            document.querySelectorAll('.diff-card').forEach(c=>c.classList.remove('selected'));
            el.classList.add('selected');
            selectedDifficulty = diff;
        }

        async function startGame() {
            document.getElementById('screen-difficulty').style.display = 'none';
            document.getElementById('container').style.display = 'block';
            
            try {
                await fetch(`../../../games/tower_blocks/tower_blocks_backend.php?action=start`, {
                    method:'POST', headers:{'Content-Type':'application/json'},
                    body: JSON.stringify({difficulty: selectedDifficulty})
                });
            } catch(e) {}

            // Reset timer before starting new game
            stopTimer();
            startTimer();

            if(!towerGameInstance) {
                towerGameInstance = new Game();
            } else {
                towerGameInstance.restartGame();
            }
            towerGameInstance.startGame();  // startGame will set state to PLAYING without adding extra block
        }

        function resetGame() {
            stopTimer();
            startTimer();
            if (towerGameInstance) towerGameInstance.restartGame();
        }

        function restartGame() {
            document.getElementById('game-overlay').classList.remove('show');
            resetGame();
        }

        function backToMenu() {
            stopTimer();
            document.getElementById('container').style.display = 'none';
            document.getElementById('screen-difficulty').style.display = 'flex';
        }

        function startTimer() {
            gameStartTime = Date.now();
            const timerEl = document.getElementById('hud-timer');
            if(timerEl) timerEl.innerText = '0s';
            if(gameTimerInterval) clearInterval(gameTimerInterval);
            gameTimerInterval = setInterval(() => {
                const seconds = Math.floor((Date.now() - gameStartTime) / 1000);
                const timerEl = document.getElementById('hud-timer');
                if(timerEl) timerEl.innerText = seconds + 's';
            }, 1000);
        }

        function stopTimer() {
            if(gameTimerInterval) {
                clearInterval(gameTimerInterval);
                gameTimerInterval = null;
            }
        }

        async function submitScore(points, completionTime, blocks) {
            const badge = document.getElementById('submitting-badge');
            if(badge) badge.classList.add('show');
            try {
                await fetch(`../../../games/tower_blocks/tower_blocks_backend.php?action=score`, {
                    method:'POST', headers:{'Content-Type':'application/json'},
                    body: JSON.stringify({ session_id: SESSION_ID, points, completion_time: completionTime, blocks, difficulty: selectedDifficulty })
                });
            } catch(e) {}
            finally { if(badge) badge.classList.remove('show'); }
        }

        // ==================== Three.js Game Engine ====================
        var Stage = /** @class */ (function () {
            function Stage() {
                var _this = this;
                this.render = function () { this.renderer.render(this.scene, this.camera); };
                this.add = function (elem) { this.scene.add(elem); };
                this.remove = function (elem) { this.scene.remove(elem); };
                this.container = document.getElementById('game');
                this.renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
                this.renderer.setSize(window.innerWidth, window.innerHeight);
                this.renderer.setClearColor('#D0CBC7', 1);
                this.container.appendChild(this.renderer.domElement);
                this.scene = new THREE.Scene();
                var aspect = window.innerWidth / window.innerHeight;
                var d = 20;
                this.camera = new THREE.OrthographicCamera(-d * aspect, d * aspect, d, -d, -100, 1000);
                this.camera.position.x = 2;
                this.camera.position.y = 2;
                this.camera.position.z = 2;
                this.camera.lookAt(new THREE.Vector3(0, 0, 0));
                this.light = new THREE.DirectionalLight(0xffffff, 0.5);
                this.light.position.set(0, 499, 0);
                this.scene.add(this.light);
                this.softLight = new THREE.AmbientLight(0xffffff, 0.4);
                this.scene.add(this.softLight);
                window.addEventListener('resize', function () { return _this.onResize(); });
                this.onResize();
            }
            Stage.prototype.setCamera = function (y, speed) {
                if (speed === void 0) { speed = 0.3; }
                TweenLite.to(this.camera.position, speed, { y: y + 4, ease: Power1.easeInOut });
                TweenLite.to(this.camera.lookAt, speed, { y: y, ease: Power1.easeInOut });
            };
            Stage.prototype.onResize = function () {
                var viewSize = 30;
                this.renderer.setSize(window.innerWidth, window.innerHeight);
                this.camera.left = window.innerWidth / -viewSize;
                this.camera.right = window.innerWidth / viewSize;
                this.camera.top = window.innerHeight / viewSize;
                this.camera.bottom = window.innerHeight / -viewSize;
                this.camera.updateProjectionMatrix();
            };
            return Stage;
        }());

        var Block = /** @class */ (function () {
            function Block(block) {
                this.STATES = { ACTIVE: 'active', STOPPED: 'stopped', MISSED: 'missed' };
                this.MOVE_AMOUNT = 12;
                this.dimension = { width: 0, height: 0, depth: 0 };
                this.position = { x: 0, y: 0, z: 0 };
                this.targetBlock = block;
                this.index = (this.targetBlock ? this.targetBlock.index : 0) + 1;
                this.workingPlane = this.index % 2 ? 'x' : 'z';
                this.workingDimension = this.index % 2 ? 'width' : 'depth';
                this.dimension.width = this.targetBlock ? this.targetBlock.dimension.width : 10;
                this.dimension.height = this.targetBlock ? this.targetBlock.dimension.height : 2;
                this.dimension.depth = this.targetBlock ? this.targetBlock.dimension.depth : 10;
                this.position.x = this.targetBlock ? this.targetBlock.position.x : 0;
                this.position.y = this.dimension.height * this.index;
                this.position.z = this.targetBlock ? this.targetBlock.position.z : 0;
                this.colorOffset = this.targetBlock ? this.targetBlock.colorOffset : Math.round(Math.random() * 100);
                
                if (!this.targetBlock) {
                    this.color = 0x333344;
                } else {
                    var offset = this.index + this.colorOffset;
                    var r = Math.sin(0.3 * offset) * 55 + 200;
                    var g = Math.sin(0.3 * offset + 2) * 55 + 200;
                    var b = Math.sin(0.3 * offset + 4) * 55 + 200;
                    this.color = new THREE.Color(r / 255, g / 255, b / 255);
                }
                
                this.state = this.index > 1 ? this.STATES.ACTIVE : this.STATES.STOPPED;
                
                // Difficulty speed adjustment - much more noticeable differences
                let speedMultiplier = 1.0;
                if (selectedDifficulty === 'medium') speedMultiplier = 1.8;
                if (selectedDifficulty === 'hard') speedMultiplier = 2.5;
                this.speed = (-0.1 - (this.index * 0.005)) * speedMultiplier;
                if (this.speed < -4) this.speed = -4;
                this.direction = this.speed;
                
                var geometry = new THREE.BoxGeometry(this.dimension.width, this.dimension.height, this.dimension.depth);
                geometry.applyMatrix(new THREE.Matrix4().makeTranslation(this.dimension.width / 2, this.dimension.height / 2, this.dimension.depth / 2));
                this.material = new THREE.MeshToonMaterial({ color: this.color, shading: THREE.FlatShading });
                this.mesh = new THREE.Mesh(geometry, this.material);
                this.mesh.position.set(this.position.x, this.position.y + (this.state == this.STATES.ACTIVE ? 0 : 0), this.position.z);
                if (this.state == this.STATES.ACTIVE) {
                    this.position[this.workingPlane] = Math.random() > 0.5 ? -this.MOVE_AMOUNT : this.MOVE_AMOUNT;
                }
            }
            Block.prototype.reverseDirection = function () {
                this.direction = this.direction > 0 ? this.speed : Math.abs(this.speed);
            };
            Block.prototype.place = function () {
                this.state = this.STATES.STOPPED;
                var overlap = this.targetBlock.dimension[this.workingDimension] - Math.abs(this.position[this.workingPlane] - this.targetBlock.position[this.workingPlane]);
                var blocksToReturn = { plane: this.workingPlane, direction: this.direction };
                if (this.dimension[this.workingDimension] - overlap < 0.3) {
                    overlap = this.dimension[this.workingDimension];
                    blocksToReturn.bonus = true;
                    this.position.x = this.targetBlock.position.x;
                    this.position.z = this.targetBlock.position.z;
                    this.dimension.width = this.targetBlock.dimension.width;
                    this.dimension.depth = this.targetBlock.dimension.depth;
                }
                if (overlap > 0) {
                    var choppedDimensions = { width: this.dimension.width, height: this.dimension.height, depth: this.dimension.depth };
                    choppedDimensions[this.workingDimension] -= overlap;
                    this.dimension[this.workingDimension] = overlap;
                    var placedGeometry = new THREE.BoxGeometry(this.dimension.width, this.dimension.height, this.dimension.depth);
                    placedGeometry.applyMatrix(new THREE.Matrix4().makeTranslation(this.dimension.width / 2, this.dimension.height / 2, this.dimension.depth / 2));
                    var placedMesh = new THREE.Mesh(placedGeometry, this.material);
                    var choppedGeometry = new THREE.BoxGeometry(choppedDimensions.width, choppedDimensions.height, choppedDimensions.depth);
                    choppedGeometry.applyMatrix(new THREE.Matrix4().makeTranslation(choppedDimensions.width / 2, choppedDimensions.height / 2, choppedDimensions.depth / 2));
                    var choppedMesh = new THREE.Mesh(choppedGeometry, this.material);
                    var choppedPosition = { x: this.position.x, y: this.position.y, z: this.position.z };
                    if (this.position[this.workingPlane] < this.targetBlock.position[this.workingPlane]) {
                        this.position[this.workingPlane] = this.targetBlock.position[this.workingPlane];
                    } else {
                        choppedPosition[this.workingPlane] += overlap;
                    }
                    placedMesh.position.set(this.position.x, this.position.y, this.position.z);
                    choppedMesh.position.set(choppedPosition.x, choppedPosition.y, choppedPosition.z);
                    blocksToReturn.placed = placedMesh;
                    if (!blocksToReturn.bonus) blocksToReturn.chopped = choppedMesh;
                } else {
                    this.state = this.STATES.MISSED;
                }
                this.dimension[this.workingDimension] = overlap;
                return blocksToReturn;
            };
            Block.prototype.tick = function () {
                if (this.state == this.STATES.ACTIVE) {
                    var value = this.position[this.workingPlane];
                    if (value > this.MOVE_AMOUNT || value < -this.MOVE_AMOUNT) this.reverseDirection();
                    this.position[this.workingPlane] += this.direction;
                    this.mesh.position[this.workingPlane] = this.position[this.workingPlane];
                }
            };
            return Block;
        }());

        var Game = /** @class */ (function () {
            function Game() {
                var _this = this;
                this.STATES = { 'LOADING': 'loading', 'PLAYING': 'playing', 'READY': 'ready', 'ENDED': 'ended', 'RESETTING': 'resetting' };
                this.blocks = [];
                this.state = this.STATES.LOADING;
                this.stage = new Stage();
                this.mainContainer = document.getElementById('container');
                this.scoreContainer = document.getElementById('score');
                this.instructions = document.getElementById('instructions');
                this.scoreContainer.innerHTML = '0';
                this.newBlocks = new THREE.Group();
                this.placedBlocks = new THREE.Group();
                this.choppedBlocks = new THREE.Group();
                this.stage.add(this.newBlocks);
                this.stage.add(this.placedBlocks);
                this.stage.add(this.choppedBlocks);
                // Create base block (stopped) and store its mesh reference
                var baseBlock = new Block(null);
                this.baseBlockMesh = baseBlock.mesh;
                this.placedBlocks.add(this.baseBlockMesh);
                this.blocks.push(baseBlock);
                // Create first moving block
                this.addBlock();
                this.tick();
                this.updateState(this.STATES.READY);
                
                document.addEventListener('keydown', function (e) { if (e.keyCode == 32) _this.onAction(); });
                document.addEventListener('click', function (e) { 
                    if(!e.target.closest('.ctrl-btns') && !e.target.closest('.topbar') && !e.target.closest('#screen-difficulty')) {
                        _this.onAction(); 
                    }
                });
                document.addEventListener('touchstart', function (e) { 
                    if(!e.target.closest('.ctrl-btns') && !e.target.closest('.topbar') && !e.target.closest('#screen-difficulty')) {
                        e.preventDefault(); 
                        _this.onAction();
                    }
                }, {passive: false});
            }
            Game.prototype.updateState = function (newState) {
                for (var key in this.STATES) this.mainContainer.classList.remove(this.STATES[key]);
                this.mainContainer.classList.add(newState);
                this.state = newState;
            };
            Game.prototype.onAction = function () {
                switch (this.state) {
                    case this.STATES.READY: this.startGame(); break;
                    case this.STATES.PLAYING: this.placeBlock(); break;
                    case this.STATES.ENDED: break;
                }
            };
            Game.prototype.startGame = function () {
                if (this.state != this.STATES.PLAYING) {
                    this.scoreContainer.innerHTML = '0';
                    this.updateState(this.STATES.PLAYING);
                }
            };
            Game.prototype.restartGame = function () {
                var _this = this;
                this.updateState(this.STATES.RESETTING);
                var oldBlocks = this.placedBlocks.children;
                var removeSpeed = 0.2;
                var delayAmount = 0.02;
                var _loop_1 = function (i) {
                    // Skip the base block – we don't want to remove or animate it
                    if (oldBlocks[i] === _this.baseBlockMesh) return;
                    TweenLite.to(oldBlocks[i].scale, removeSpeed, { x: 0, y: 0, z: 0, delay: (oldBlocks.length - i) * delayAmount, ease: Power1.easeIn, onComplete: function () { return _this.placedBlocks.remove(oldBlocks[i]); } });
                    TweenLite.to(oldBlocks[i].rotation, removeSpeed, { y: 0.5, delay: (oldBlocks.length - i) * delayAmount, ease: Power1.easeIn });
                };
                for (var i = 0; i < oldBlocks.length; i++) { _loop_1(i); }
                var cameraMoveSpeed = removeSpeed * 2 + (oldBlocks.length * delayAmount);
                this.stage.setCamera(2, cameraMoveSpeed);
                var countdown = { value: this.blocks.length - 1 };
                TweenLite.to(countdown, cameraMoveSpeed, { value: 0, onUpdate: function () { 
                    _this.scoreContainer.innerHTML = String(Math.round(countdown.value)); 
                    var blocksEl = document.getElementById('hud-blocks');
                    if(blocksEl) blocksEl.innerText = String(Math.round(countdown.value));
                    var scoreEl = document.getElementById('tb-score');
                    if(scoreEl) scoreEl.innerText = '0';
                } });
                // Clear blocks except the base block (index 0)
                this.blocks = this.blocks.slice(0, 1);
                // Remove existing moving block from newBlocks group
                while(this.newBlocks.children.length) {
                    this.newBlocks.remove(this.newBlocks.children[0]);
                }
                // Create a new moving block
                this.addBlock();
                setTimeout(function () { _this.startGame(); }, cameraMoveSpeed * 1000);
            };
            Game.prototype.placeBlock = function () {
                var _this = this;
                var currentBlock = this.blocks[this.blocks.length - 1];
                var newBlocks = currentBlock.place();
                this.newBlocks.remove(currentBlock.mesh);
                if (newBlocks.placed) this.placedBlocks.add(newBlocks.placed);
                if (newBlocks.chopped) {
                    this.choppedBlocks.add(newBlocks.chopped);
                    var positionParams = { y: '-=30', ease: Power1.easeIn, onComplete: function () { return _this.choppedBlocks.remove(newBlocks.chopped); } };
                    var rotateRandomness = 10;
                    var rotationParams = { delay: 0.05, x: newBlocks.plane == 'z' ? ((Math.random() * rotateRandomness) - (rotateRandomness / 2)) : 0.1, z: newBlocks.plane == 'x' ? ((Math.random() * rotateRandomness) - (rotateRandomness / 2)) : 0.1, y: Math.random() * 0.1 };
                    if (newBlocks.chopped.position[newBlocks.plane] > newBlocks.placed.position[newBlocks.plane]) {
                        positionParams[newBlocks.plane] = '+=' + (40 * Math.abs(newBlocks.direction));
                    } else {
                        positionParams[newBlocks.plane] = '-=' + (40 * Math.abs(newBlocks.direction));
                    }
                    TweenLite.to(newBlocks.chopped.position, 1, positionParams);
                    TweenLite.to(newBlocks.chopped.rotation, 1, rotationParams);
                }
                this.addBlock();
            };
            Game.prototype.addBlock = function () {
                var lastBlock = this.blocks[this.blocks.length - 1];
                if (lastBlock && lastBlock.state == lastBlock.STATES.MISSED) {
                    return this.endGame();
                }
                
                let blockCount = this.blocks.length - 1; // exclude base block
                this.scoreContainer.innerHTML = String(blockCount);
                
                // Update HUD
                let multiplier = selectedDifficulty === 'hard' ? 40 : (selectedDifficulty === 'medium' ? 20 : 10);
                let finalScore = blockCount * multiplier;
                const blocksEl = document.getElementById('hud-blocks');
                if(blocksEl) blocksEl.innerText = blockCount;
                const scoreEl = document.getElementById('tb-score');
                if(scoreEl) scoreEl.innerText = finalScore;

                var newKidOnTheBlock = new Block(lastBlock);
                this.newBlocks.add(newKidOnTheBlock.mesh);
                this.blocks.push(newKidOnTheBlock);
                this.stage.setCamera(this.blocks.length * 2);
                if (this.blocks.length >= 5) this.instructions.classList.add('hide');
                
                collector.record('move_count', blockCount);
            };
            Game.prototype.endGame = function () {
                this.updateState(this.STATES.ENDED);
                stopTimer();
                
                let blockCount = this.blocks.length - 2; // -2 because the last one missed and base block excluded
                if(blockCount < 0) blockCount = 0;
                
                let multiplier = selectedDifficulty === 'hard' ? 40 : (selectedDifficulty === 'medium' ? 20 : 10);
                let finalScore = blockCount * multiplier;
                let completionTime = Math.floor((Date.now() - gameStartTime) / 1000);
                
                document.getElementById('final-score-msg').innerHTML = `Vous avez posé ${blockCount} bloc${blockCount>1?'s':''} !<br>Score : ${finalScore}`;
                document.getElementById('final-time-msg').innerText = `Temps : ${completionTime}s`;
                document.getElementById('game-overlay').classList.add('show');
                
                submitScore(finalScore, completionTime, blockCount);
            };
            Game.prototype.tick = function () {
                var _this = this;
                this.blocks[this.blocks.length - 1].tick();
                this.stage.render();
                requestAnimationFrame(function () { _this.tick(); });
            };
            return Game;
        }());
    </script>
</body>
</html>