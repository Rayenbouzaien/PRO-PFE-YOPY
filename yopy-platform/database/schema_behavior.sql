-- ═══════════════════════════════════════════════════════════════
-- YOPY — Behavioral Analytics Schema  (migration / addendum)
-- Run AFTER schema.sql
-- Engine: MySQL 8+ / MariaDB 10.4+
-- ═══════════════════════════════════════════════════════════════
USE yopy_platform;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ─────────────────────────────────────────────────────────────────
-- Table: behavior_signals
-- One row per completed game session.
-- Stores every numeric signal produced by BehaviorCollector.js.
-- REQ-01 / BR-15: raw signals NEVER leave PHP session; only
--   aggregated values arrive here via BehaviorAnalyzer.
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS behavior_signals (
    signal_id              INT AUTO_INCREMENT PRIMARY KEY,
    session_id             INT           NOT NULL,

    -- Timing signals
    session_duration_ms    INT           NOT NULL DEFAULT 0
        COMMENT 'Total play time in milliseconds',
    avg_latency_ms         INT           NOT NULL DEFAULT 0
        COMMENT 'Mean time between card flips (ms)',
    latency_std_ms         INT           NOT NULL DEFAULT 0
        COMMENT 'Standard deviation of inter-flip latency',
    speed_trend_ms         INT           NOT NULL DEFAULT 0
        COMMENT 'Positive = child is slowing down over time',

    -- Accuracy signals
    error_rate             DECIMAL(6,4)  NOT NULL DEFAULT 0.0000
        COMMENT 'Mismatches / total pair attempts [0–1]',
    repeated_pair_errors   SMALLINT      NOT NULL DEFAULT 0
        COMMENT 'Times the SAME wrong pair was flipped again',
    max_error_streak       SMALLINT      NOT NULL DEFAULT 0
        COMMENT 'Longest consecutive mismatch run',

    -- Movement signals
    total_flips            SMALLINT      NOT NULL DEFAULT 0
        COMMENT 'Total card flips in the session',
    excess_flips_ratio     DECIMAL(6,4)  NOT NULL DEFAULT 0.0000
        COMMENT '(actual - optimal) / optimal flips',

    -- Engagement signals
    hesitation_count       SMALLINT      NOT NULL DEFAULT 0
        COMMENT 'Number of pauses longer than 3 s',
    clicks_per_minute      DECIMAL(7,2)  NOT NULL DEFAULT 0.00
        COMMENT 'Interaction speed: flips per minute',
    help_requests          SMALLINT      NOT NULL DEFAULT 0
        COMMENT 'Times the hint / help button was pressed',

    -- Outcome signals
    matched_pairs          SMALLINT      NOT NULL DEFAULT 0,
    total_attempts         SMALLINT      NOT NULL DEFAULT 0,

    captured_at            TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_bsig_session
        FOREIGN KEY (session_id) REFERENCES game_sessions(session_id)
        ON DELETE CASCADE,
    UNIQUE KEY uq_bsig_session (session_id),   -- one row per session
    INDEX idx_bsig_captured (captured_at)
) ENGINE=InnoDB COMMENT='Aggregated behavioral signals from BehaviorCollector.js';


-- ─────────────────────────────────────────────────────────────────
-- Table: emotional_states
-- Inference output produced by BehaviorAnalyzer.php.
-- Each session maps to one dominant state + a confidence score
-- plus a JSON breakdown of each sub-dimension score.
-- ─────────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS emotional_states (
    state_id               INT AUTO_INCREMENT PRIMARY KEY,
    session_id             INT           NOT NULL,
    signal_id              INT           NOT NULL
        COMMENT 'FK to the behavior_signals row that was analysed',

    -- Inference result
    dominant_state         ENUM(
                               'calm',
                               'focused',
                               'confident',
                               'impulsive',
                               'frustrated',
                               'anxious',
                               'fatigued'
                           ) NOT NULL DEFAULT 'calm',

    confidence             DECIMAL(5,4)  NOT NULL DEFAULT 0.0000
        COMMENT 'Confidence of dominant state [0–1]',

    -- Dimension scores (raw, before argmax)
    -- Stored as JSON for forward compatibility (new states added without schema change)
    dimension_scores       JSON          NOT NULL
        COMMENT '{"calm":0.72,"focused":0.61,...} — all 7 dimensions',

    -- Human-readable note for the parent dashboard
    summary_note           VARCHAR(255)  NOT NULL DEFAULT '',

    analysed_at            TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_estate_session
        FOREIGN KEY (session_id) REFERENCES game_sessions(session_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_estate_signal
        FOREIGN KEY (signal_id) REFERENCES behavior_signals(signal_id)
        ON DELETE CASCADE,
    UNIQUE KEY uq_estate_session (session_id),
    INDEX idx_estate_state (dominant_state),
    INDEX idx_estate_analysed (analysed_at)
) ENGINE=InnoDB COMMENT='Emotional-state inference output from BehaviorAnalyzer.php';


SET FOREIGN_KEY_CHECKS = 1;
