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
