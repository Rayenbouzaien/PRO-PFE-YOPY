-- ================================================
-- YOPY — FULL SEED DATA (safe to run multiple times)
-- Run this AFTER init.sql / schema.sql
-- ================================================

USE yopy_platform;
SET FOREIGN_KEY_CHECKS = 0;

-- ================================================
-- 1. FIX MISSING COLUMNS (your code expects them)
-- ================================================
ALTER TABLE games 
    ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER description;

ALTER TABLE game_sessions 
    ADD COLUMN IF NOT EXISTS difficulty VARCHAR(20) NOT NULL DEFAULT 'easy' AFTER game_id;

-- ================================================
-- 2. USERS (parent + child accounts)
-- ================================================
INSERT IGNORE INTO users (id, username, email, password_hash, role, plan, status) VALUES
(2, 'parent_test',     'parent@yopy.app',     '$2y$12$placeholder_change_this_before_going_live_xxxxxx', 'parent',  'premium', 'active'),
(3, 'child_test_user', 'child@yopy.app',      '$2y$12$placeholder_change_this_before_going_live_xxxxxx', 'child',   'free',    'active');

-- ================================================
-- 3. PARENTS
-- ================================================
INSERT IGNORE INTO parents (parent_id, user_id) VALUES
(1, 2);   -- parent_test is the parent

-- ================================================
-- 4. CHILDREN (this was empty → now has 3 kids)
-- ================================================
INSERT IGNORE INTO children (child_id, parent_id, nickname, age, avatar, emoji, theme, character_id) VALUES
(1, 1, 'Lina',     7, NULL, '🦊', 'theme-rose', 1),
(2, 1, 'Max',      9, NULL, '🐼', 'theme-blue', 2),
(3, 1, 'Sofia',    6, NULL, '🐰', 'theme-pink', 4);

-- ================================================
-- 5. GAMES (memory_game + a couple more)
-- ================================================
INSERT IGNORE INTO games (game_id, name, category, difficulty, description, is_active) VALUES
(1, 'memory_game', 'cognitive', 'medium', 'Classic memory card matching game with cute animals', 1),
(2, 'puzzle_game', 'cognitive', 'medium', 'Drag & drop puzzle for fine motor skills', 1),
(3, 'color_match', 'cognitive', 'easy',    'Match colors and shapes quickly', 1);

-- ================================================
-- 6. SAMPLE GAME SESSIONS + SCORES
-- ================================================
INSERT IGNORE INTO game_sessions (session_id, child_id, game_id, difficulty, start_time, end_time) VALUES
(1, 1, 1, 'medium', NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 3 DAY + INTERVAL 4 MINUTE),
(2, 2, 1, 'hard',   NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 1 DAY + INTERVAL 6 MINUTE);

INSERT IGNORE INTO scores (session_id, points, completion_time) VALUES
(1, 920, 245),
(2, 675, 387);

-- ================================================
-- 7. SAMPLE BEHAVIOR DATA (for your new table)
-- ================================================
INSERT IGNORE INTO game_behaviors (session_id, signals, raw_signals) VALUES
(1, 
    '{"latency": 1.8, "error_rate": 0.12, "session_duration": 245, "matches": 8, "mismatches": 3}',
    '{"game_start":[{"ts":1743789000000}],"card_click":[{"value":"🐶","ts":1743789012345},{"value":"🐱","ts":1743789013456}],"match":[{"pair":"🐶","ts":1743789021000}],"mismatch":[{"first":"🐱","second":"🐸","ts":1743789023000}]}'
);

SET FOREIGN_KEY_CHECKS = 1;

-- ================================================
-- FINAL MESSAGE
-- ================================================
SELECT '✅ SEED COMPLETE!' AS message,
       (SELECT COUNT(*) FROM children) AS total_children,
       (SELECT nickname FROM children LIMIT 1) AS first_child;