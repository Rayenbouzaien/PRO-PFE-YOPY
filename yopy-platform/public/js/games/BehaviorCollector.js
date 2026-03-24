// public/js/games/BehaviorCollector.js 
// Collecte les signaux comportementaux et les envoie en session PHP 
 
class BehaviorCollector { 
  constructor(gameId) { 
    this.gameId     = gameId; 
    this.signals    = {};        // accumulateur de session 
    this.startTime  = Date.now(); 
  } 
 
  record(signalName, value) { 
    // value peut être un compteur, une durée, un ratio 
    if (!this.signals[signalName]) this.signals[signalName] = []; 
    this.signals[signalName].push({ value, ts: Date.now() }); 
  } 
 
  aggregate() { 
    // Calcule latence_moy, error_rate, session_duration, etc. 
    const agg = {}; 
    if (this.signals.action_times?.length) { 
      const times = this.signals.action_times.map(e=>e.value); 
      agg.latency = times.reduce((a,b)=>a+b,0)/times.length; 
    } 
    if (this.signals.errors && this.signals.attempts) { 
      agg.error_rate = this.signals.errors.length / 
                       this.signals.attempts.length; 
    }
      agg.session_duration = (Date.now() - this.startTime) / 1000; 
    return agg; 
  } 
 
  async flush() { 
    // Envoie les signaux au backend → stockés en $_SESSION['behavior'] 
    const payload = { 
      game_id:  this.gameId, 
      signals:  this.aggregate(), 
      raw_count: Object.keys(this.signals).length 
    }; 
    await fetch('/game/session/behavior', { 
      method: 'POST', 
      headers: { 'Content-Type': 'application/json' }, 
      body: JSON.stringify(payload) 
    }); 
  } 
} 