<<<<<<< Updated upstream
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
=======
/**
 * BehaviorCollector.js  — YOPY Behavioral Signal Engine  v2.0
 *
 * Captures fine-grained interaction signals for the Memory Game:
 *   • Inter-action latency (ms between every flip)
 *   • Repeated-pair errors (same wrong pair flipped > once)
 *   • Excess-movement ratio  (actual flips vs optimal)
 *   • Hesitation windows  (pauses > HESITATION_THRESHOLD ms)
 *   • Click cadence (clicks/minute + variance)
 *   • Speed trend  (is the child slowing down or speeding up?)
 *
 * Consumed by: BehaviorAnalyzer.php  →  emotional_states table
 */

class BehaviorCollector {
    // A pause longer than this (ms) is counted as a "hesitation"
    static HESITATION_THRESHOLD = 3000;

    constructor(gameId) {
        this.gameId    = gameId;
        this.startTime = Date.now();

        /* ── Raw event log ──────────────────────────────────── */
        this._events = [];      // { type, ts, meta }

        /* ── Derived accumulators ───────────────────────────── */
        this._lastActionTs    = null;
        this._latencies       = [];        // ms between consecutive flips
        this._pairErrorMap    = {};        // "A|B" → count of wrong-pair flips
        this._errorStreak     = 0;
        this._maxErrorStreak  = 0;
        this._hesitations     = 0;
        this._totalFlips      = 0;
        this._matchedPairs    = 0;
        this._errors          = 0;
        this._attempts        = 0;         // completed pairs (match or mismatch)
        this._helpRequests    = 0;
    }

    /* ═══════════════════════════════════════════════════════════
       PUBLIC API — call these from memory_game.js
    ═══════════════════════════════════════════════════════════ */

    /**
     * Call every time a card is flipped (first or second of a pair).
     * @param {string} cardId  – unique card identifier (e.g. emoji + index)
     */
    recordFlip(cardId) {
        const now = Date.now();
        this._totalFlips++;

        if (this._lastActionTs !== null) {
            const latency = now - this._lastActionTs;
            this._latencies.push(latency);

            if (latency > BehaviorCollector.HESITATION_THRESHOLD) {
                this._hesitations++;
            }
        }
        this._lastActionTs = now;
        this._log('flip', { cardId });
    }

    /**
     * Call when a pair attempt resolves to a MATCH.
     * @param {string} emoji  – matched symbol
     */
    recordMatch(emoji) {
        this._matchedPairs++;
        this._errorStreak = 0;
        this._attempts++;
        this._log('match', { emoji });
    }

    /**
     * Call when a pair attempt resolves to a MISMATCH.
     * @param {string} emojiA
     * @param {string} emojiB
     */
    recordMismatch(emojiA, emojiB) {
        this._errors++;
        this._errorStreak++;
        if (this._errorStreak > this._maxErrorStreak) {
            this._maxErrorStreak = this._errorStreak;
        }
        this._attempts++;

        // Track repeated wrong pairs (same two cards flipped again)
        const key = [emojiA, emojiB].sort().join('|');
        this._pairErrorMap[key] = (this._pairErrorMap[key] || 0) + 1;

        this._log('mismatch', { emojiA, emojiB, key });
    }

    /** Call when the child uses a hint / help button */
    recordHelp() {
        this._helpRequests++;
        this._log('help', {});
    }

    /* ═══════════════════════════════════════════════════════════
       AGGREGATION
    ═══════════════════════════════════════════════════════════ */

    /**
     * Builds the complete signal payload sent to the backend.
     * All values are numeric and dimensionless (ratios, counts, ms).
     */
    aggregate() {
        const duration_ms = Date.now() - this.startTime;
        const duration_s  = duration_ms / 1000;

        /* Latency stats */
        const avg_latency_ms    = this._mean(this._latencies);
        const latency_variance  = this._variance(this._latencies, avg_latency_ms);
        const latency_std_ms    = Math.sqrt(latency_variance);

        /* Speed trend: compare first-half vs second-half latencies */
        const half   = Math.floor(this._latencies.length / 2);
        const early  = this._latencies.slice(0, half);
        const late   = this._latencies.slice(half);
        const speed_trend =
            early.length && late.length
                ? this._mean(late) - this._mean(early)   // positive = slowing down
                : 0;

        /* Movement efficiency */
        const min_flips          = this._matchedPairs * 2;          // theoretical optimum
        const excess_flips_ratio =
            min_flips > 0
                ? (this._totalFlips - min_flips) / min_flips
                : 0;

        /* Repeated-pair error count (same wrong pair > 1) */
        const repeated_pair_errors = Object.values(this._pairErrorMap)
            .filter(c => c > 1)
            .reduce((s, c) => s + (c - 1), 0);   // count extra repeats

        /* Click cadence */
        const clicks_per_minute =
            duration_s > 0 ? (this._totalFlips / duration_s) * 60 : 0;

        /* Error rate */
        const error_rate =
            this._attempts > 0 ? this._errors / this._attempts : 0;

        return {
            /* Timing */
            session_duration_ms : duration_ms,
            avg_latency_ms      : Math.round(avg_latency_ms),
            latency_std_ms      : Math.round(latency_std_ms),
            speed_trend_ms      : Math.round(speed_trend),   // >0 = decelerating

            /* Accuracy */
            error_rate          : parseFloat(error_rate.toFixed(4)),
            repeated_pair_errors,
            max_error_streak    : this._maxErrorStreak,

            /* Movement */
            total_flips         : this._totalFlips,
            excess_flips_ratio  : parseFloat(excess_flips_ratio.toFixed(4)),

            /* Engagement */
            hesitation_count    : this._hesitations,
            clicks_per_minute   : parseFloat(clicks_per_minute.toFixed(2)),
            help_requests       : this._helpRequests,

            /* Counts */
            matched_pairs       : this._matchedPairs,
            total_attempts      : this._attempts,
        };
    }

    /* ═══════════════════════════════════════════════════════════
       FLUSH — send to backend (mirrors original API contract)
    ═══════════════════════════════════════════════════════════ */

    async flush() {
        const payload = {
            game_id   : this.gameId,
            signals   : this.aggregate(),
            raw_count : this._events.length,
        };

        try {
            const res = await fetch('/game/session/behavior', {
                method  : 'POST',
                headers : { 'Content-Type': 'application/json' },
                body    : JSON.stringify(payload),
            });
            return res.ok;
        } catch (err) {
            console.warn('[BehaviorCollector] flush failed:', err);
            return false;
        }
    }

    /* ═══════════════════════════════════════════════════════════
       PRIVATE HELPERS
    ═══════════════════════════════════════════════════════════ */

    _log(type, meta) {
        this._events.push({ type, ts: Date.now(), meta });
    }

    _mean(arr) {
        if (!arr.length) return 0;
        return arr.reduce((a, b) => a + b, 0) / arr.length;
    }

    _variance(arr, mean) {
        if (arr.length < 2) return 0;
        const m = mean ?? this._mean(arr);
        return arr.reduce((s, v) => s + (v - m) ** 2, 0) / arr.length;
    }
}

/* Make globally available (matches existing include order) */
if (typeof window !== 'undefined') window.BehaviorCollector = BehaviorCollector;
>>>>>>> Stashed changes
