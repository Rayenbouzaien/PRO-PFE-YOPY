// public/js/games/BehaviorCollector.js
class BehaviorCollector {
  constructor(gameId) {
    this.gameId    = gameId;
    this.signals   = {};        // raw events with timestamps
    this.startTime = Date.now();
  }

  record(signalName, value) {
    if (!this.signals[signalName]) this.signals[signalName] = [];
    this.signals[signalName].push({ value, ts: Date.now() });
  }

  aggregate() {
    const agg = {};
    if (this.signals.action_times?.length) {
      const times = this.signals.action_times.map(e => e.value);
      agg.latency = times.reduce((a, b) => a + b, 0) / times.length;
    }
    if (this.signals.errors && this.signals.attempts) {
      agg.error_rate = this.signals.errors.length / this.signals.attempts.length;
    }
    agg.session_duration = (Date.now() - this.startTime) / 1000;
    return agg;
  }

  async flush() {
    const BACKEND_URL = '../../../../games/memory_game/memory_game_backend.php';
    const payload = {
      game_id:     this.gameId,
      signals:     this.aggregate(),     // summary
      raw_signals: this.signals          // FULL raw events ← most effective data
    };

    await fetch(BACKEND_URL + '?action=persist_behavior', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
  }
}