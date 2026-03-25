<<<<<<< Updated upstream
=======
// public/js/games/GameEngine.js
// Classe de base pour tous les jeux YOPY
// Gère les états, le score, le chronomètre et la collecte de signaux

class GameEngine {
    static instance = null;

    /**
     * Initialize GameEngine (static factory method)
     * @param {Object} config - Configuration object
     * @param {string} config.gameId - Identifiant du jeu
     * @param {string} config.difficulty - Difficulté (easy|medium|hard)
     * @param {BehaviorCollector} config.collector - Instance du collecteur de signaux (optionnel)
     * @param {Object} config.options - Options supplémentaires
     * @returns {GameEngine} Instance du GameEngine
     */
    static init(config) {
        const { gameId, difficulty, collector, options = {} } = config;
        GameEngine.instance = new GameEngine(gameId, difficulty, collector, options);
        return GameEngine.instance;
    }

    /**
     * Get current instance
     */
    static getInstance() {
        return GameEngine.instance;
    }

    /**
     * Constructor (private, use init() instead)
     */
    constructor(gameId, difficulty = 'medium', collector = null, options = {}) {
        this.gameId = gameId;
        this.difficulty = difficulty;
        this.collector = collector || new BehaviorCollector(gameId);
        this.options = options;
        
        // États possibles
        this.STATES = {
            LOADING: 'loading',
            READY: 'ready',
            PLAYING: 'playing',
            PAUSED: 'paused',
            ENDED: 'ended',
            RESETTING: 'resetting'
        };
        
        this.state = this.STATES.READY;
        this.score = 0;
        this.startTime = null;
        this.timerInterval = null;
        this.elapsedSeconds = 0;
        
        // Callbacks
        this.onStateChange = null;
        this.onScoreUpdate = null;
        this.onTimerUpdate = null;
        this.onGameEnd = null;
        this.onUpdate = null;
    }
    
    // ==================== Gestion des états ====================
    setState(newState) {
        if (this.state === newState) return;
        const oldState = this.state;
        this.state = newState;
        if (this.onStateChange) {
            this.onStateChange(newState, oldState);
        }
    }
    
    isPlaying() {
        return this.state === this.STATES.PLAYING;
    }
    
    isEnded() {
        return this.state === this.STATES.ENDED;
    }
    
    getState() {
        return this.state;
    }
    
    // ==================== Score ====================
    addScore(points) {
        this.score += points;
        if (this.options.maxScore && this.score > this.options.maxScore) {
            this.score = this.options.maxScore;
        }
        if (this.onScoreUpdate) {
            this.onScoreUpdate(this.score);
        }
        this.collector.record({
            type: 'score',
            value: points,
            timestamp: Date.now()
        });
        return this.score;
    }
    
    setScore(score) {
        this.score = Math.max(0, score);
        if (this.options.maxScore && this.score > this.options.maxScore) {
            this.score = this.options.maxScore;
        }
        if (this.onScoreUpdate) {
            this.onScoreUpdate(this.score);
        }
    }
    
    resetScore() {
        this.setScore(0);
    }
    
    getScore() {
        return this.score;
    }
    
    // ==================== Chronomètre ====================
    startTimer() {
        if (this.timerInterval) clearInterval(this.timerInterval);
        this.startTime = Date.now();
        this.elapsedSeconds = 0;
        this.timerInterval = setInterval(() => {
            if (this.isPlaying() && this.startTime) {
                const now = Date.now();
                this.elapsedSeconds = Math.floor((now - this.startTime) / 1000);
                if (this.onTimerUpdate) {
                    this.onTimerUpdate(this.elapsedSeconds);
                }
            }
        }, 1000);
    }
    
    stopTimer() {
        if (this.timerInterval) {
            clearInterval(this.timerInterval);
            this.timerInterval = null;
        }
    }
    
    resetTimer() {
        this.stopTimer();
        this.elapsedSeconds = 0;
        this.startTime = null;
        if (this.onTimerUpdate) {
            this.onTimerUpdate(0);
        }
    }
    
    getElapsedSeconds() {
        if (this.startTime && this.isPlaying()) {
            return Math.floor((Date.now() - this.startTime) / 1000);
        }
        return this.elapsedSeconds;
    }
    
    // ==================== Game flow ====================
    start() {
        if (this.state === this.STATES.LOADING || this.state === this.STATES.READY) {
            this.setState(this.STATES.PLAYING);
            this.startTimer();
            this.collector.record({
                type: 'game_start',
                value: 1,
                timestamp: Date.now()
            });
        }
    }
    
    pause() {
        if (this.isPlaying()) {
            this.setState(this.STATES.PAUSED);
            this.stopTimer();
        }
    }
    
    resume() {
        if (this.state === this.STATES.PAUSED) {
            this.setState(this.STATES.PLAYING);
            this.startTimer();
        }
    }

    /**
     * Update game with player action
     * @param {Object} update - Update object
     * @param {string} update.action - Action type (move|click|match|error|etc)
     * @param {number} update.value - Value associated with action
     * @param {number} update.timestamp - Timestamp of action (optional)
     */
    update(update) {
        const { action, value, timestamp } = update;
        
        if (!this.isPlaying()) return;
        
        // Record the action in collector
        this.collector.record({
            type: action,
            value,
            timestamp: timestamp || Date.now()
        });
        
        // Fire update callback
        if (this.onUpdate) {
            this.onUpdate(action, value);
        }
    }

    /**
     * End the game
     * @param {Object} config - End configuration
     * @param {number} config.score - Final score (optional, uses current score if not provided)
     * @param {number} config.duration - Duration in seconds (optional, uses elapsed time if not provided)
     * @param {boolean} config.success - Whether player succeeded (optional)
     */
    end(config = {}) {
        if (this.isEnded()) return;
        
        const {
            score = this.score,
            duration = this.getElapsedSeconds(),
            success = true
        } = config;
        
        this.setState(this.STATES.ENDED);
        this.stopTimer();
        
        this.collector.record({
            type: 'game_end',
            value: 1,
            timestamp: Date.now()
        });
        
        this.collector.record({
            type: 'final_score',
            value: score,
            timestamp: Date.now()
        });
        
        this.collector.record({
            type: 'game_success',
            value: success ? 1 : 0,
            timestamp: Date.now()
        });
        
        this.collector.flush();
        
        if (this.onGameEnd) {
            this.onGameEnd({
                score,
                duration,
                success,
                difficulty: this.difficulty
            });
        }
    }
    
    reset() {
        this.setState(this.STATES.RESETTING);
        this.stopTimer();
        this.resetScore();
        this.resetTimer();
        this.collector.record({
            type: 'game_reset',
            value: 1,
            timestamp: Date.now()
        });
        this.setState(this.STATES.READY);
    }
    
    // ==================== Signaux utiles ====================
    recordError() {
        this.collector.recordError();
    }
    
    recordAttempt() {
        this.collector.recordAttempt();
    }
    
    recordClick() {
        this.collector.recordClick();
    }
    
    recordReactionTime(ms) {
        this.collector.recordReactionTime(ms);
    }
    
    recordDecisionSpeed(ms) {
        this.collector.recordDecisionSpeed(ms);
    }
    
    recordPattern(patternId) {
        this.collector.recordPattern(patternId);
    }
    
    recordHelp() {
        this.collector.record({
            type: 'help_request',
            value: 1,
            timestamp: Date.now()
        });
    }
    
    recordMove() {
        this.collector.record({
            type: 'move',
            value: 1,
            timestamp: Date.now()
        });
    }
    
    // ==================== Getters ====================
    getGameId() {
        return this.gameId;
    }
    
    getDifficulty() {
        return this.difficulty;
    }
    
    // ==================== Nettoyage ====================
    destroy() {
        this.stopTimer();
        if (this.collector) {
            this.collector.destroy();
        }
        GameEngine.instance = null;
    }
}

// Rendre la classe disponible globalement
if (typeof window !== 'undefined') {
    window.GameEngine = GameEngine;
}
>>>>>>> Stashed changes
