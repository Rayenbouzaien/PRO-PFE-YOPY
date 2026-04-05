-- ═══════════════════════════════════════════════════════════════
-- YOPY — Database Schema (merged for admin module)
-- Engine: MySQL 8+ / MariaDB 10.4+
-- ═══════════════════════════════════════════════════════════════
use yopy_platform;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	username VARCHAR(50) NOT NULL,
	email VARCHAR(100) NOT NULL,
	password_hash VARCHAR(255) NOT NULL,
	pin_hash VARCHAR(255) NULL,
	role ENUM('parent','child','admin') NOT NULL,
	plan ENUM('free','premium') NOT NULL DEFAULT 'free',
	status ENUM('active','suspended') NOT NULL DEFAULT 'active',
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	UNIQUE KEY uniq_users_email (email),
	UNIQUE KEY uniq_users_username (username)
) ENGINE=InnoDB;

-- 2. Parents Table
CREATE TABLE IF NOT EXISTS parents (
	parent_id INT AUTO_INCREMENT PRIMARY KEY,
	user_id INT NOT NULL,
	CONSTRAINT fk_parents_user
		FOREIGN KEY (user_id) REFERENCES users(id)
		ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Characters Table
CREATE TABLE IF NOT EXISTS characters (
	character_id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(50) NOT NULL,
	avatar_image VARCHAR(255) DEFAULT NULL,
	trait VARCHAR(120) NOT NULL DEFAULT 'Full of Sunshine',
	tagline VARCHAR(255) NOT NULL DEFAULT 'Let\'s make every moment magical! ✨',
	color CHAR(7) NOT NULL DEFAULT '#9B59B6',
	is_active TINYINT(1) NOT NULL DEFAULT 1,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Children Table
CREATE TABLE IF NOT EXISTS children (
	child_id INT AUTO_INCREMENT PRIMARY KEY,
	parent_id INT NOT NULL,
	nickname VARCHAR(50) NOT NULL,
	age INT NULL,
	avatar VARCHAR(255) DEFAULT NULL,
	emoji VARCHAR(8) DEFAULT '🦊',
	theme VARCHAR(40) DEFAULT 'theme-rose',
	character_id INT DEFAULT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	CONSTRAINT fk_children_parent
		FOREIGN KEY (parent_id) REFERENCES parents(parent_id)
		ON DELETE CASCADE,
	CONSTRAINT fk_children_character
		FOREIGN KEY (character_id) REFERENCES characters(character_id)
		ON DELETE SET NULL,
	INDEX idx_children_parent (parent_id)
) ENGINE=InnoDB;

-- 5. Games Table
CREATE TABLE IF NOT EXISTS games (
	game_id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	category VARCHAR(50) NOT NULL,
	difficulty VARCHAR(20) NOT NULL,
	description TEXT
) ENGINE=InnoDB;

-- 6. Game Sessions Table
CREATE TABLE IF NOT EXISTS game_sessions (
	session_id INT AUTO_INCREMENT PRIMARY KEY,
	child_id INT NOT NULL,
	game_id INT NOT NULL,
	start_time DATETIME NOT NULL,
	end_time DATETIME DEFAULT NULL,
	CONSTRAINT fk_sessions_child
		FOREIGN KEY (child_id) REFERENCES children(child_id)
		ON DELETE CASCADE,
	CONSTRAINT fk_sessions_game
		FOREIGN KEY (game_id) REFERENCES games(game_id)
		ON DELETE RESTRICT,
	INDEX idx_sessions_child (child_id),
	INDEX idx_sessions_game (game_id)
) ENGINE=InnoDB;

-- 7. Scores Table
CREATE TABLE IF NOT EXISTS scores (
	score_id INT AUTO_INCREMENT PRIMARY KEY,
	session_id INT NOT NULL,
	points INT NOT NULL,
	completion_time INT NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_scores_session
		FOREIGN KEY (session_id) REFERENCES game_sessions(session_id)
		ON DELETE CASCADE,
	INDEX idx_scores_session (session_id)
) ENGINE=InnoDB;

-- 8. Password Resets Table
CREATE TABLE IF NOT EXISTS password_resets (
	reset_id INT AUTO_INCREMENT PRIMARY KEY,
	email VARCHAR(100) NOT NULL,
	selector VARCHAR(32) NOT NULL,
	token_hash CHAR(64) NOT NULL,
	expires_at DATETIME NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	INDEX idx_password_resets_email (email),
	INDEX idx_password_resets_selector (selector)
) ENGINE=InnoDB;

-- 9. Game Behaviors Table (NEW - raw + aggregated interaction data)
CREATE TABLE IF NOT EXISTS game_behaviors (
	behavior_id INT AUTO_INCREMENT PRIMARY KEY,
	session_id INT NOT NULL,
	signals JSON NOT NULL COMMENT 'Aggregated metrics (latency, error_rate, duration...)',
	raw_signals JSON NULL COMMENT 'Full raw event log with timestamps - most effective data',
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	CONSTRAINT fk_behaviors_session
		FOREIGN KEY (session_id) REFERENCES game_sessions(session_id)
		ON DELETE CASCADE,
	INDEX idx_behaviors_session (session_id)
) ENGINE=InnoDB;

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
ALTER TABLE children 
ADD COLUMN IF NOT EXISTS buddy VARCHAR(20) DEFAULT NULL 
COMMENT 'Selected buddy key: joy, sadness, anger, disgust, fear, anxiety' 
AFTER theme;