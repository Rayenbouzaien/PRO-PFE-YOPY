-- database/schema.sql
-- YOPY Platform Complete Database Schema
-- Version: 1.0
-- Last Updated: 2024-03-25

DROP DATABASE IF EXISTS yopy_platform;
CREATE DATABASE IF NOT EXISTS yopy_platform
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE yopy_platform;

-- ════════════════════════════════════════════════════════════════════════════
-- 1. Users Table
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('parent','child','admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_users_email (email),
    UNIQUE KEY uniq_users_username (username),
    INDEX idx_users_role (role)
) ENGINE=InnoDB COMMENT='System users (parents, children, admins)';

-- ════════════════════════════════════════════════════════════════════════════
-- 2. Parents Table
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE parents (
    parent_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    CONSTRAINT fk_parents_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    UNIQUE KEY uniq_parents_user (user_id)
) ENGINE=InnoDB COMMENT='Parent profiles linked to users';

-- ════════════════════════════════════════════════════════════════════════════
-- 3. Children Table
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE children (
    child_id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NOT NULL,
    nickname VARCHAR(50) NOT NULL,
    age INT NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    CONSTRAINT fk_children_parent
        FOREIGN KEY (parent_id) REFERENCES parents(parent_id)
        ON DELETE CASCADE,
    INDEX idx_children_parent (parent_id)
) ENGINE=InnoDB COMMENT='Child profiles linked to parents';

-- ════════════════════════════════════════════════════════════════════════════
-- 4. Characters Table (Emotional Buddy System)
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE characters (
    character_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    avatar_image VARCHAR(255) NOT NULL,
    UNIQUE KEY uniq_characters_name (name)
) ENGINE=InnoDB COMMENT='Character/emotion buddies (Joy, Sadness, etc.)';

-- ════════════════════════════════════════════════════════════════════════════
-- 5. Games Table
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    UNIQUE KEY uniq_games_slug (slug),
    INDEX idx_games_category (category)
) ENGINE=InnoDB COMMENT='Game catalogue with URL-friendly slugs';

-- ════════════════════════════════════════════════════════════════════════════
-- 6. Game Sessions Table (with Difficulty Lock)
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE game_sessions (
    session_id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    game_id INT NOT NULL,
    difficulty ENUM('easy','medium','hard') NOT NULL DEFAULT 'easy',
    start_time DATETIME NOT NULL,
    end_time DATETIME DEFAULT NULL,
    CONSTRAINT fk_sessions_child
        FOREIGN KEY (child_id) REFERENCES children(child_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_sessions_game
        FOREIGN KEY (game_id) REFERENCES games(game_id)
        ON DELETE RESTRICT,
    INDEX idx_sessions_child (child_id),
    INDEX idx_sessions_game (game_id),
    INDEX idx_sessions_difficulty (difficulty),
    COMMENT 'BR-08: Difficulty is locked at session start (immutable)'
) ENGINE=InnoDB COMMENT='Individual game play sessions with difficulty tracking';

-- ════════════════════════════════════════════════════════════════════════════
-- 7. Scores Table (Immutable, UNIQUE per session)
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE scores (
    score_id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    points INT NOT NULL,
    completion_time INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_scores_session
        FOREIGN KEY (session_id) REFERENCES game_sessions(session_id)
        ON DELETE CASCADE,
    UNIQUE KEY uniq_scores_session (session_id),
    INDEX idx_scores_created_at (created_at),
    COMMENT 'BR-05: UNIQUE constraint prevents duplicate score submissions'
) ENGINE=InnoDB COMMENT='Game score results (immutable, one per session)';

-- ════════════════════════════════════════════════════════════════════════════
-- 8. Password Resets Table (Security: tokens, not passwords)
-- ════════════════════════════════════════════════════════════════════════════
CREATE TABLE password_resets (
    reset_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    selector VARCHAR(32) NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_password_resets_email (email),
    INDEX idx_password_resets_selector (selector),
    INDEX idx_password_resets_expires (expires_at)
) ENGINE=InnoDB COMMENT='Secure password reset tokens (NF-S2 compliance)';

<<<<<<< Updated upstream
-- ════════════════════════════════════════════════════════════════════════════
-- IMPORTANT NOTES
-- ════════════════════════════════════════════════════════════════════════════
-- 
-- BEHAVIOR DATA STORAGE:
--   - Behavior signals (reaction_time, error_rate, click_frequency, etc.)
--     are stored in PHP $_SESSION['behavior'] ONLY (REQ-01, BR-15)
--   - NEVER written to database (session-scoped analysis only)
--   - Cleared after score submission
--   - Future: Behavior Analyzer will read from session before cleanup
--
-- DIFFICULTY LOCKING (BR-08):
--   - game_sessions.difficulty is captured at game start
--   - Immutable throughout the session (enforced in backend)
--   - Client cannot override server-side difficulty value
--
-- SCORE UNIQUENESS (BR-05):
--   - UNIQUE constraint on (session_id) in scores table
--   - Prevents duplicate score submissions for same session
--   - HTTP 409 response if attempt detected
--
-- ════════════════════════════════════════════════════════════════════════════
=======
-- ── Backfill columns for existing databases ───────────────────────────────
ALTER TABLE users
	ADD COLUMN IF NOT EXISTS pin_hash VARCHAR(255) NULL,
	ADD COLUMN IF NOT EXISTS plan ENUM('free','premium') NOT NULL DEFAULT 'free',
	ADD COLUMN IF NOT EXISTS status ENUM('active','suspended') NOT NULL DEFAULT 'active',
	ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE characters
	ADD COLUMN IF NOT EXISTS avatar_image VARCHAR(255) NULL,
	ADD COLUMN IF NOT EXISTS trait VARCHAR(120) NOT NULL DEFAULT 'Full of Sunshine',
	ADD COLUMN IF NOT EXISTS tagline VARCHAR(255) NOT NULL DEFAULT 'Let\'s make every moment magical! ✨',
	ADD COLUMN IF NOT EXISTS color CHAR(7) NOT NULL DEFAULT '#9B59B6',
	ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1,
	ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

ALTER TABLE children
	ADD COLUMN IF NOT EXISTS emoji VARCHAR(8) DEFAULT '🦊',
	ADD COLUMN IF NOT EXISTS theme VARCHAR(40) DEFAULT 'theme-rose',
	ADD COLUMN IF NOT EXISTS character_id INT DEFAULT NULL,
	ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

SET FOREIGN_KEY_CHECKS = 1;

-- Seed data (safe to run multiple times)
INSERT IGNORE INTO characters (character_id, name, avatar_image, trait, tagline, color, is_active) VALUES
  (1, 'Joyla',  'joy.png',   'Full of Sunshine',   'Let\'s make every moment magical! ✨',          '#FFD700', 1),
  (2, 'Sparko', 'langer.png','Fierce & Fearless',  'Standing up for what\'s right — always! 🔥',   '#FF4422', 1),
  (3, 'Ticky',  'lemo.png',  'Alert & Thoughtful', 'Being careful keeps us safe and smart! 🌀',     '#FF9500', 1),
  (4, 'Binky',  'lilo.png',  'Brave at Heart',     'Even when scared, we grow stronger! 💜',        '#9B59B6', 1),
  (5, 'Bluey',  'cry.png',   'Deep & Caring',      'Feelings matter — all of them! 💙',             '#4FC3F7', 1),
  (6, 'Poppi',  'anx.png',   'Wildly Creative',    'When things get crazy — dance! 🎉',             '#FF6B6B', 1);

INSERT IGNORE INTO users (id, username, email, password_hash, role, plan, status) VALUES
  (1, 'YOPY Admin', 'admin@yopy.app',
   '$2y$12$placeholder_change_this_before_going_live_xxxxxx',
   'admin', 'premium', 'active');
-- Add the missing columns for full management + locking
ALTER TABLE games 
    ADD COLUMN `path` VARCHAR(255) NOT NULL AFTER `description`,
    ADD COLUMN `is_locked` TINYINT(1) NOT NULL DEFAULT 0 AFTER `path`;

-- Seed ALL games from your games-grid.php (with correct paths)
INSERT IGNORE INTO games (name, category, difficulty, description, path, is_locked) VALUES
('Memory Match',        'Memory',    'Medium', 'Flip cards and find matching pairs.', '../games/memory_game/memory_game.php', 0),
('Simon Says',          'Sequence',  'Easy',   'Watch the colour pattern and repeat it back ', '../games/simon_says/simon_says.php', 0),
('Sudoku',              'Logic',     'Hard',   'Fill the grid — every row, column and box 1–9 🎯', '../games/sudoku_pro/sudoku_pro.php', 0),
('Tic-Tac-Toe',         'Strategy',  'Easy',   'Beat the bot — 3 in a row wins! ❌⭕', '../games/tic_tac_toe/tic_tac_toe.php', 0),
('Whack-a-Mole',        'Reaction',  'Medium', 'Whack the moles, dodge the bombs! ', '../games/whack_a_mole/whack_a_mole.php', 0),
('Tile Puzzle',         'Puzzle',    'Medium', 'Slide tiles to solve — A* hints when stuck! ', '../games/tile_puzzle/tile_puzzle.php', 0),
('Hangman Quest',       'Word',      'Medium', 'Guess the word letter by letter — use hints when stuck! ', '../games/hangman_quest.php', 0),
('Synonym Challenge',   'English',   'Medium', 'Match the meanings to win! High-speed vocabulary training.', '../games/synonym_challenge/synonym_challenge.php', 0),
('Tower Blocks',        'Reaction',  'Easy',   'Stack blocks as high as you can! Click or tap at the right moment.', '../games/tower_blocks/tower_blocks.php', 0),
('Image Puzzle',        'Puzzle',    'Medium', 'Rebuild the scattered image pieces! ', '../games/image_puzzle/image_puzzle.php', 0);
>>>>>>> Stashed changes
