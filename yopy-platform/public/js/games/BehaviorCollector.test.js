/**
 * BehaviorCollector.test.js — YOPY  v2.0
 * ═══════════════════════════════════════════════════════════════
 * Coverage targets:
 *   • All public methods (recordFlip, recordMatch, recordMismatch,
 *     recordHelp, aggregate, flush)
 *   • All 14 output fields of aggregate()
 *   • Edge cases: zero-state, single flip, division-by-zero paths
 *   • Emotional-state signal correctness (calm / impulsive /
 *     frustrated / anxious / fatigued / confident profiles)
 * ═══════════════════════════════════════════════════════════════
 */

const BehaviorCollector = require('./BehaviorCollector');

// ── Helpers ────────────────────────────────────────────────────
/**
 * Advance Date.now() by `ms` while calling `fn`.
 * Uses a simple monotonic fake so latency maths are predictable.
 */
function withTimeTravelled(collector, fn, msPerStep = 500) {
    let tick = 0;
    const realNow = Date.now;
    Date.now = () => collector.startTime + (++tick * msPerStep);
    fn();
    Date.now = realNow;
}

/** Build a collector that has already played a "perfect calm" session. */
function buildCalmSession() {
    const c = new BehaviorCollector('test');
    // 6 pairs, flip-flip-match cadence, steady ~600 ms rhythm, no errors
    let t = c.startTime;
    const fakeNow = jest.spyOn(Date, 'now');
    const emojis = ['🐶','🐱','🐭','🐹','🐰','🦊'];
    emojis.forEach((emoji, i) => {
        fakeNow.mockReturnValueOnce(t += 600); c.recordFlip(emoji + '_a');
        fakeNow.mockReturnValueOnce(t += 600); c.recordFlip(emoji + '_b');
        fakeNow.mockReturnValueOnce(t += 600); c.recordMatch(emoji);
    });
    fakeNow.mockReturnValue(t + 600);
    return c;
}

// ──────────────────────────────────────────────────────────────
describe('BehaviorCollector — constructor', () => {
    it('initialises with correct gameId', () => {
        const c = new BehaviorCollector('memory_game');
        expect(c.gameId).toBe('memory_game');
    });

    it('sets startTime close to Date.now()', () => {
        const before = Date.now();
        const c      = new BehaviorCollector('x');
        const after  = Date.now();
        expect(c.startTime).toBeGreaterThanOrEqual(before);
        expect(c.startTime).toBeLessThanOrEqual(after);
    });

    it('starts with all accumulators at zero / empty', () => {
        const c = new BehaviorCollector('x');
        expect(c._totalFlips).toBe(0);
        expect(c._matchedPairs).toBe(0);
        expect(c._errors).toBe(0);
        expect(c._attempts).toBe(0);
        expect(c._helpRequests).toBe(0);
        expect(c._hesitations).toBe(0);
        expect(c._maxErrorStreak).toBe(0);
        expect(c._latencies).toEqual([]);
        expect(c._pairErrorMap).toEqual({});
    });
});

// ──────────────────────────────────────────────────────────────
describe('recordFlip()', () => {
    it('increments _totalFlips on each call', () => {
        const c = new BehaviorCollector('x');
        c.recordFlip('🐶');
        c.recordFlip('🐱');
        expect(c._totalFlips).toBe(2);
    });

    it('does NOT record a latency for the very first flip', () => {
        const c = new BehaviorCollector('x');
        c.recordFlip('🐶');
        expect(c._latencies).toHaveLength(0);
    });

    it('records latency between subsequent flips', () => {
        const c = new BehaviorCollector('x');
        const fakeNow = jest.spyOn(Date, 'now');
        fakeNow.mockReturnValueOnce(c.startTime + 100);
        c.recordFlip('a');
        fakeNow.mockReturnValueOnce(c.startTime + 700);
        c.recordFlip('b');
        fakeNow.mockRestore();
        expect(c._latencies[0]).toBe(600);
    });

    it('counts hesitation when latency > HESITATION_THRESHOLD', () => {
        const c = new BehaviorCollector('x');
        const fakeNow = jest.spyOn(Date, 'now');
        fakeNow.mockReturnValueOnce(c.startTime + 100);
        c.recordFlip('a');
        fakeNow.mockReturnValueOnce(c.startTime + 4000); // 3900 ms gap > 3000
        c.recordFlip('b');
        fakeNow.mockRestore();
        expect(c._hesitations).toBe(1);
    });

    it('does NOT count hesitation when latency equals threshold exactly', () => {
        const c = new BehaviorCollector('x');
        const fakeNow = jest.spyOn(Date, 'now');
        fakeNow.mockReturnValueOnce(c.startTime);
        c.recordFlip('a');
        fakeNow.mockReturnValueOnce(c.startTime + 3000); // exactly 3000 ms — NOT > threshold
        c.recordFlip('b');
        fakeNow.mockRestore();
        expect(c._hesitations).toBe(0);
    });

    it('logs a flip event with cardId', () => {
        const c = new BehaviorCollector('x');
        c.recordFlip('🦊');
        expect(c._events.at(-1)).toMatchObject({ type: 'flip', meta: { cardId: '🦊' } });
    });
});

// ──────────────────────────────────────────────────────────────
describe('recordMatch()', () => {
    it('increments _matchedPairs and _attempts', () => {
        const c = new BehaviorCollector('x');
        c.recordMatch('🐶');
        expect(c._matchedPairs).toBe(1);
        expect(c._attempts).toBe(1);
    });

    it('resets error streak on match', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('a', 'b');
        c.recordMismatch('a', 'b');
        expect(c._errorStreak).toBe(2);
        c.recordMatch('🐱');
        expect(c._errorStreak).toBe(0);
    });

    it('logs a match event with emoji', () => {
        const c = new BehaviorCollector('x');
        c.recordMatch('🐹');
        expect(c._events.at(-1)).toMatchObject({ type: 'match', meta: { emoji: '🐹' } });
    });
});

// ──────────────────────────────────────────────────────────────
describe('recordMismatch()', () => {
    it('increments _errors and _attempts', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('a', 'b');
        expect(c._errors).toBe(1);
        expect(c._attempts).toBe(1);
    });

    it('tracks max error streak correctly', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('a', 'b');
        c.recordMismatch('c', 'd');
        c.recordMismatch('e', 'f'); // streak = 3
        c.recordMatch('g');         // resets
        c.recordMismatch('h', 'i'); // streak = 1
        expect(c._maxErrorStreak).toBe(3);
    });

    it('stores same-pair errors under a sorted key', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('🐶', '🐱');
        c.recordMismatch('🐱', '🐶'); // same pair, reversed — same key
        const keys = Object.keys(c._pairErrorMap);
        expect(keys).toHaveLength(1);
        expect(c._pairErrorMap[keys[0]]).toBe(2);
    });

    it('keeps separate keys for different wrong pairs', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('🐶', '🐱');
        c.recordMismatch('🐭', '🐹');
        expect(Object.keys(c._pairErrorMap)).toHaveLength(2);
    });
});

// ──────────────────────────────────────────────────────────────
describe('recordHelp()', () => {
    it('increments _helpRequests', () => {
        const c = new BehaviorCollector('x');
        c.recordHelp();
        c.recordHelp();
        expect(c._helpRequests).toBe(2);
    });

    it('logs a help event', () => {
        const c = new BehaviorCollector('x');
        c.recordHelp();
        expect(c._events.at(-1)).toMatchObject({ type: 'help' });
    });
});

// ──────────────────────────────────────────────────────────────
describe('aggregate() — zero / empty state', () => {
    it('returns 0 for all numeric fields when no events recorded', () => {
        const c = new BehaviorCollector('x');
        const r = c.aggregate();
        expect(r.avg_latency_ms).toBe(0);
        expect(r.latency_std_ms).toBe(0);
        expect(r.speed_trend_ms).toBe(0);
        expect(r.error_rate).toBe(0);
        expect(r.repeated_pair_errors).toBe(0);
        expect(r.max_error_streak).toBe(0);
        expect(r.total_flips).toBe(0);
        expect(r.excess_flips_ratio).toBe(0);
        expect(r.hesitation_count).toBe(0);
        expect(r.clicks_per_minute).toBe(0);  // duration ~0 — guarded
        expect(r.help_requests).toBe(0);
        expect(r.matched_pairs).toBe(0);
        expect(r.total_attempts).toBe(0);
    });

    it('returns a positive session_duration_ms even for empty session', () => {
        const c = new BehaviorCollector('x');
        const r = c.aggregate();
        expect(r.session_duration_ms).toBeGreaterThanOrEqual(0);
    });
});

// ──────────────────────────────────────────────────────────────
describe('aggregate() — latency calculations', () => {
    it('computes correct avg_latency_ms', () => {
        const c = new BehaviorCollector('x');
        // Inject known latencies directly to isolate the calculation
        c._latencies = [200, 400, 600];
        const r = c.aggregate();
        expect(r.avg_latency_ms).toBe(400);
    });

    it('computes correct latency_std_ms', () => {
        // Variance of [200,400,600] around mean 400
        // = ((−200)²+(0)²+(200)²)/3 = 80000/3 ≈ 26666.7  →  std ≈ 163.3
        const c    = new BehaviorCollector('x');
        c._latencies = [200, 400, 600];
        const r    = c.aggregate();
        expect(r.latency_std_ms).toBeCloseTo(163, 0);
    });

    it('returns 0 std for single latency value', () => {
        const c = new BehaviorCollector('x');
        c._latencies = [500];
        const r = c.aggregate();
        expect(r.latency_std_ms).toBe(0);
    });

    it('computes positive speed_trend when child is slowing down', () => {
        const c = new BehaviorCollector('x');
        // early = [200, 300], late = [700, 800]  → trend = 750−250 = +500
        c._latencies = [200, 300, 700, 800];
        const r = c.aggregate();
        expect(r.speed_trend_ms).toBeGreaterThan(0);
    });

    it('computes negative speed_trend when child is speeding up', () => {
        const c = new BehaviorCollector('x');
        c._latencies = [700, 800, 200, 300];
        const r = c.aggregate();
        expect(r.speed_trend_ms).toBeLessThan(0);
    });

    it('returns 0 speed_trend with fewer than 2 latencies', () => {
        const c = new BehaviorCollector('x');
        c._latencies = [500];
        const r = c.aggregate();
        expect(r.speed_trend_ms).toBe(0);
    });
});

// ──────────────────────────────────────────────────────────────
describe('aggregate() — accuracy / error signals', () => {
    it('computes error_rate as errors / attempts', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('a', 'b');
        c.recordMismatch('c', 'd');
        c.recordMatch('e');
        // 2 errors / 3 attempts = 0.6667
        const r = c.aggregate();
        expect(r.error_rate).toBeCloseTo(0.6667, 4);
    });

    it('returns error_rate = 0 when no attempts made', () => {
        const c = new BehaviorCollector('x');
        expect(c.aggregate().error_rate).toBe(0);
    });

    it('counts repeated_pair_errors only for same pair flipped MORE than once wrong', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('🐶', '🐱');           // 1st time — NOT a repeat
        c.recordMismatch('🐱', '🐶');           // 2nd time — 1 repeat
        c.recordMismatch('🐱', '🐶');           // 3rd time — 2nd repeat
        c.recordMismatch('🐭', '🐹');           // different pair — not counted
        const r = c.aggregate();
        expect(r.repeated_pair_errors).toBe(2);
    });

    it('exposes max_error_streak correctly', () => {
        const c = new BehaviorCollector('x');
        c.recordMismatch('a', 'b');
        c.recordMismatch('c', 'd');
        c.recordMatch('e');                     // breaks streak
        c.recordMismatch('f', 'g');
        expect(c.aggregate().max_error_streak).toBe(2);
    });
});

// ──────────────────────────────────────────────────────────────
describe('aggregate() — movement efficiency', () => {
    it('computes excess_flips_ratio = 0 for a perfect game', () => {
        const c = new BehaviorCollector('x');
        // 3 pairs, each found on the first try → 6 flips = min_flips
        c._totalFlips   = 6;
        c._matchedPairs = 3;
        expect(c.aggregate().excess_flips_ratio).toBe(0);
    });

    it('computes excess_flips_ratio > 0 when extra flips occurred', () => {
        const c = new BehaviorCollector('x');
        // 3 pairs → min = 6, actual = 12 → ratio = (12−6)/6 = 1.0
        c._totalFlips   = 12;
        c._matchedPairs = 3;
        expect(c.aggregate().excess_flips_ratio).toBeCloseTo(1.0, 4);
    });

    it('returns 0 excess_flips_ratio when no pairs matched yet', () => {
        const c = new BehaviorCollector('x');
        c._totalFlips = 4;
        // _matchedPairs = 0 → min_flips = 0 → guard kicks in
        expect(c.aggregate().excess_flips_ratio).toBe(0);
    });
});

// ──────────────────────────────────────────────────────────────
describe('aggregate() — engagement signals', () => {
    it('counts hesitations correctly', () => {
        const c = new BehaviorCollector('x');
        c._hesitations = 3;
        expect(c.aggregate().hesitation_count).toBe(3);
    });

    it('computes clicks_per_minute from actual flips and duration', () => {
        const c = new BehaviorCollector('x');
        // Force startTime so duration_s = 60 s and 30 flips → 30 cpm
        c.startTime    = Date.now() - 60_000;
        c._totalFlips  = 30;
        const r        = c.aggregate();
        expect(r.clicks_per_minute).toBeCloseTo(30, 0);
    });

    it('returns 0 clicks_per_minute when duration is effectively zero', () => {
        const c = new BehaviorCollector('x');
        // startTime ≈ now → duration_s ≈ 0; guard prevents division
        c._totalFlips = 10;
        // Override startTime = now to force near-zero duration_s
        c.startTime = Date.now();
        const spy = jest.spyOn(Date, 'now').mockReturnValue(c.startTime); // duration = 0
        const r = c.aggregate();
        spy.mockRestore();
        expect(r.clicks_per_minute).toBe(0);
    });

    it('reflects help_requests count', () => {
        const c = new BehaviorCollector('x');
        c.recordHelp(); c.recordHelp();
        expect(c.aggregate().help_requests).toBe(2);
    });
});

// ──────────────────────────────────────────────────────────────
describe('aggregate() — output shape & type safety', () => {
    const EXPECTED_KEYS = [
        'session_duration_ms', 'avg_latency_ms', 'latency_std_ms',
        'speed_trend_ms', 'error_rate', 'repeated_pair_errors',
        'max_error_streak', 'total_flips', 'excess_flips_ratio',
        'hesitation_count', 'clicks_per_minute', 'help_requests',
        'matched_pairs', 'total_attempts',
    ];

    it('returns all 14 required fields', () => {
        const r = new BehaviorCollector('x').aggregate();
        EXPECTED_KEYS.forEach(key => expect(r).toHaveProperty(key));
    });

    it('all fields are finite numbers (no NaN or Infinity)', () => {
        const c = new BehaviorCollector('x');
        c.recordFlip('a'); c.recordFlip('b');
        c.recordMismatch('a', 'b');
        c.recordMatch('c');
        const r = c.aggregate();
        EXPECTED_KEYS.forEach(key => {
            expect(Number.isFinite(r[key])).toBe(true);
        });
    });

    it('error_rate is clamped to [0, 1]', () => {
        const c = new BehaviorCollector('x');
        for (let i = 0; i < 10; i++) c.recordMismatch('a', 'b');
        const { error_rate } = c.aggregate();
        expect(error_rate).toBeGreaterThanOrEqual(0);
        expect(error_rate).toBeLessThanOrEqual(1);
    });
});

// ──────────────────────────────────────────────────────────────
describe('Emotional-state signal profiles', () => {
    /**
     * Each test verifies that the signals BehaviorCollector emits
     * for a given play style match the thresholds BehaviorAnalyzer.php
     * will use to classify emotional states.
     *
     * Convention (mirrors BehaviorAnalyzer scoring rubric):
     *   error_rate        high  > 0.50
     *   error_rate        low   < 0.20
     *   hesitation_count  high  > 3
     *   excess_flips_ratio high > 0.50
     *   speed_trend_ms    high  > 500
     *   latency_std_ms    high  > 400
     */

    it('CALM profile: low error_rate, low hesitation, moderate latency', () => {
        const c = new BehaviorCollector('x');
        // 6 perfect pairs, 600 ms rhythm
        c._latencies      = Array(11).fill(600);
        c._matchedPairs   = 6;
        c._totalFlips     = 12;
        c._errors         = 0;
        c._attempts       = 6;
        c.startTime       = Date.now() - 7200; // 7.2 s → ~100 cpm
        const r = c.aggregate();
        expect(r.error_rate).toBe(0);
        expect(r.hesitation_count).toBe(0);
        expect(r.excess_flips_ratio).toBe(0);
        expect(r.speed_trend_ms).toBeCloseTo(0, 0);
    });

    it('IMPULSIVE profile: low latency, high error_rate, high excess_flips', () => {
        const c = new BehaviorCollector('x');
        c._latencies      = Array(19).fill(150);  // very fast
        c._matchedPairs   = 3;
        c._totalFlips     = 20;
        c._errors         = 7;
        c._attempts       = 10;
        c.startTime       = Date.now() - 3000;
        const r = c.aggregate();
        expect(r.error_rate).toBeGreaterThan(0.50);
        expect(r.excess_flips_ratio).toBeGreaterThan(0.50);
        expect(r.avg_latency_ms).toBeLessThan(300);
    });

    it('FRUSTRATED profile: high repeated_pair_errors, high max_error_streak', () => {
        const c = new BehaviorCollector('x');
        // Same wrong pair flipped 5 times
        c.recordMismatch('🐶', '🐱');
        c.recordMismatch('🐶', '🐱');
        c.recordMismatch('🐶', '🐱');
        c.recordMismatch('🐶', '🐱');
        c.recordMismatch('🐶', '🐱');
        const r = c.aggregate();
        expect(r.repeated_pair_errors).toBeGreaterThanOrEqual(3);
        expect(r.max_error_streak).toBe(5);
        expect(r.error_rate).toBe(1); // all attempts failed
    });

    it('ANXIOUS profile: high hesitation_count, irregular latency (high std)', () => {
        const c = new BehaviorCollector('x');
        // Irregular rhythm: long pauses mixed with quick flips
        c._latencies      = [100, 5000, 80, 6000, 120, 4500];
        c._hesitations    = 3;
        c._helpRequests   = 2;
        c._matchedPairs   = 2;
        c._errors         = 2;
        c._attempts       = 4;
        c._totalFlips     = 8;
        const r = c.aggregate();
        expect(r.hesitation_count).toBeGreaterThan(2);
        expect(r.latency_std_ms).toBeGreaterThan(400);
        expect(r.help_requests).toBeGreaterThan(0);
    });

    it('FATIGUED profile: strong positive speed_trend (child slowing down)', () => {
        const c = new BehaviorCollector('x');
        // First half fast, second half slow
        c._latencies = [200, 220, 210, 900, 1100, 1200];
        const r = c.aggregate();
        expect(r.speed_trend_ms).toBeGreaterThan(500);
    });

    it('CONFIDENT profile: zero errors, zero excess flips, zero help', () => {
        const c = new BehaviorCollector('x');
        c._matchedPairs   = 8;
        c._totalFlips     = 16;   // exactly min_flips
        c._errors         = 0;
        c._attempts       = 8;
        c._helpRequests   = 0;
        const r = c.aggregate();
        expect(r.error_rate).toBe(0);
        expect(r.excess_flips_ratio).toBe(0);
        expect(r.help_requests).toBe(0);
        expect(r.max_error_streak).toBe(0);
    });
});

// ──────────────────────────────────────────────────────────────
describe('flush()', () => {
    afterEach(() => jest.restoreAllMocks());

    it('calls fetch with correct endpoint and method', async () => {
        const mockFetch = jest.fn().mockResolvedValue({ ok: true });
        global.fetch = mockFetch;
        const c = new BehaviorCollector('memory_game');
        await c.flush();
        expect(mockFetch).toHaveBeenCalledWith(
            '../api/behavior',
            expect.objectContaining({ method: 'POST' })
        );
    });

    it('sends Content-Type: application/json header', async () => {
        const mockFetch = jest.fn().mockResolvedValue({ ok: true });
        global.fetch = mockFetch;
        await new BehaviorCollector('x').flush();
        const [, opts] = mockFetch.mock.calls[0];
        expect(opts.headers['Content-Type']).toBe('application/json');
    });

    it('payload contains game_id, signals, and raw_count', async () => {
        const mockFetch = jest.fn().mockResolvedValue({ ok: true });
        global.fetch = mockFetch;
        const c = new BehaviorCollector('memory_game');
        c.recordFlip('a'); c.recordFlip('b'); c.recordMatch('🐶');
        await c.flush();
        const body = JSON.parse(mockFetch.mock.calls[0][1].body);
        expect(body.game_id).toBe('memory_game');
        expect(body.signals).toBeDefined();
        expect(typeof body.raw_count).toBe('number');
    });

    it('returns true when fetch resolves ok', async () => {
        global.fetch = jest.fn().mockResolvedValue({ ok: true });
        const result = await new BehaviorCollector('x').flush();
        expect(result).toBe(true);
    });

    it('returns false when fetch resolves not ok', async () => {
        global.fetch = jest.fn().mockResolvedValue({ ok: false });
        const result = await new BehaviorCollector('x').flush();
        expect(result).toBe(false);
    });

    it('returns false and does NOT throw when fetch rejects (network error)', async () => {
        global.fetch = jest.fn().mockRejectedValue(new Error('Network down'));
        const spy = jest.spyOn(console, 'warn').mockImplementation(() => {});
        const result = await new BehaviorCollector('x').flush();
        expect(result).toBe(false);
        expect(spy).toHaveBeenCalledWith(
            '[BehaviorCollector] flush failed:', expect.any(Error)
        );
    });

    it('raw_count equals number of logged events', async () => {
        const mockFetch = jest.fn().mockResolvedValue({ ok: true });
        global.fetch = mockFetch;
        const c = new BehaviorCollector('x');
        c.recordFlip('a');
        c.recordFlip('b');
        c.recordMismatch('a', 'b');
        await c.flush();
        const body = JSON.parse(mockFetch.mock.calls[0][1].body);
        expect(body.raw_count).toBe(3); // 2 flips + 1 mismatch
    });
});
