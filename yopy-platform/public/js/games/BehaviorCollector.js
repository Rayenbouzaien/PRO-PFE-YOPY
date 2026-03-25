<<<<<<< Updated upstream
=======
// public/js/games/BehaviorCollector.js 
// Collecte les signaux comportementaux et les envoie en session PHP

class BehaviorCollector {
  constructor(gameId) {
    this.gameId = gameId;
    this.signals = {};        // accumulateur de session
    this.startTime = Date.now();
    this.lastActionTime = Date.now();
    this.clickCount = 0;
    this.errorCount = 0;
    this.attemptCount = 0;
  }
  
  /**
   * Record a behavior signal
   * @param {Object} signal - Signal object
   * @param {string} signal.type - Type of signal (reaction_time, error, click, decision, match, move, etc.)
   * @param {number} signal.value - Value of the signal
   * @param {number} signal.timestamp - Timestamp of the signal
   */
  record(signal) {
    const { type, value, timestamp } = signal;
    
    if (!this.signals[type]) {
      this.signals[type] = [];
    }
    
    this.signals[type].push({
      value,
      timestamp: timestamp || Date.now()
    });
    
    // Track specific metrics
    if (type === 'reaction_time') {
      // Already tracked in signals
    } else if (type === 'click') {
      this.clickCount++;
    } else if (type === 'error') {
      this.errorCount++;
    } else if (type === 'attempt') {
      this.attemptCount++;
    }
    
    this.lastActionTime = Date.now();
  }
  
  /**
   * Record reaction time (in milliseconds)
   */
  recordReactionTime(ms) {
    this.record({ type: 'reaction_time', value: ms });
  }
  
  /**
   * Record a click/action event
   */
  recordClick() {
    this.record({ type: 'click', value: 1 });
  }
  
  /**
   * Record an error
   */
  recordError() {
    this.record({ type: 'error', value: 1 });
  }
  
  /**
   * Record an attempt
   */
  recordAttempt() {
    this.record({ type: 'attempt', value: 1 });
  }
  
  /**
   * Record decision speed (time between observation and action)
   */
  recordDecisionSpeed(ms) {
    this.record({ type: 'decision_speed', value: ms });
  }
  
  /**
   * Record pattern repetition
   */
  recordPattern(patternId) {
    this.record({ type: 'pattern_repetition', value: patternId });
  }

  aggregate() {
    // Calcule latence_moy, error_rate, click_frequency, decision_speed, etc.
    const agg = {};
    const sessionDuration = (Date.now() - this.startTime) / 1000;
    
    // Reaction time average
    if (this.signals.reaction_time?.length) {
      const times = this.signals.reaction_time.map(e => e.value);
      agg.avg_reaction_time = times.reduce((a, b) => a + b, 0) / times.length;
      agg.min_reaction_time = Math.min(...times);
      agg.max_reaction_time = Math.max(...times);
    }
    
    // Error rate
    if (this.attemptCount > 0) {
      agg.error_rate = this.errorCount / this.attemptCount;
    }
    
    // Click frequency (clicks per second)
    if (sessionDuration > 0) {
      agg.click_frequency = this.clickCount / sessionDuration;
    }
    
    // Decision speed average
    if (this.signals.decision_speed?.length) {
      const speeds = this.signals.decision_speed.map(e => e.value);
      agg.avg_decision_speed = speeds.reduce((a, b) => a + b, 0) / speeds.length;
    }
    
    // Pattern repetition count
    if (this.signals.pattern_repetition?.length) {
      agg.pattern_count = this.signals.pattern_repetition.length;
    }
    
    agg.session_duration = sessionDuration;
    agg.total_clicks = this.clickCount;
    agg.total_errors = this.errorCount;
    agg.total_attempts = this.attemptCount;
    
    return agg;
  }

  async flush() {
    const payload = {
      game_id: this.gameId,
      signals: this.aggregate(),
      raw_data: this.signals,
      raw_count: Object.keys(this.signals).length
    };

    const endpoint =
      window.YOPY_BEHAVIOR_ENDPOINT ||
      '../../../public/js/api/behavior.php';

    try {
      const res = await fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      if (!res.ok) {
        const txt = await res.text();
        console.error('BehaviorCollector flush failed:', res.status, txt, endpoint);
      }
    } catch (error) {
      console.error('BehaviorCollector flush error:', error, endpoint);
    }
  }
  
  destroy() {
    // Cleanup
    this.signals = {};
    this.clickCount = 0;
    this.errorCount = 0;
    this.attemptCount = 0;
  }
}

// Rendre la classe disponible globalement
if (typeof window !== 'undefined') {
  window.BehaviorCollector = BehaviorCollector;
}
>>>>>>> Stashed changes
