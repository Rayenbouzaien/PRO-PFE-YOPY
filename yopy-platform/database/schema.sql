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
	slug VARCHAR(100) NOT NULL,
	name VARCHAR(100) NOT NULL,
	category VARCHAR(50) NOT NULL,
	difficulty VARCHAR(20) NOT NULL,
	description TEXT,
	is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 6. Game Sessions Table
CREATE TABLE IF NOT EXISTS game_sessions (
	session_id INT AUTO_INCREMENT PRIMARY KEY,
	child_id INT NOT NULL,
	game_id INT NOT NULL,
	difficulty VARCHAR(20) NOT NULL DEFAULT 'easy',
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

-- 8. Behavior Signals Table
CREATE TABLE IF NOT EXISTS behavior_signals (
	signal_id INT AUTO_INCREMENT PRIMARY KEY,
	session_id INT NOT NULL,
	session_duration_ms INT NOT NULL DEFAULT 0,
	avg_latency_ms INT NOT NULL DEFAULT 0,
	latency_std_ms INT NOT NULL DEFAULT 0,
	speed_trend_ms INT NOT NULL DEFAULT 0,
	error_rate DECIMAL(6,4) NOT NULL DEFAULT 0,
	repeated_pair_errors INT NOT NULL DEFAULT 0,
	max_error_streak INT NOT NULL DEFAULT 0,
	total_flips INT NOT NULL DEFAULT 0,
	excess_flips_ratio DECIMAL(6,4) NOT NULL DEFAULT 0,
	hesitation_count INT NOT NULL DEFAULT 0,
	clicks_per_minute DECIMAL(6,2) NOT NULL DEFAULT 0,
	help_requests INT NOT NULL DEFAULT 0,
	matched_pairs INT NOT NULL DEFAULT 0,
	total_attempts INT NOT NULL DEFAULT 0,
	extra_signals JSON NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	UNIQUE KEY uniq_behavior_session (session_id),
	CONSTRAINT fk_behavior_session
		FOREIGN KEY (session_id) REFERENCES game_sessions(session_id)
		ON DELETE CASCADE,
	INDEX idx_behavior_session (session_id)
) ENGINE=InnoDB;

-- 9. Emotional States Table
CREATE TABLE IF NOT EXISTS emotional_states (
	state_id INT AUTO_INCREMENT PRIMARY KEY,
	session_id INT NOT NULL,
	signal_id INT NOT NULL,
	dominant_state ENUM('calm','focused','confident','impulsive','frustrated','anxious','fatigued') NOT NULL,
	confidence DECIMAL(6,4) NOT NULL,
	dimension_scores JSON NOT NULL,
	summary_note VARCHAR(255) NOT NULL,
	analysed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	UNIQUE KEY uniq_emotion_session (session_id),
	CONSTRAINT fk_emotion_session
		FOREIGN KEY (session_id) REFERENCES game_sessions(session_id)
		ON DELETE CASCADE,
	CONSTRAINT fk_emotion_signal
		FOREIGN KEY (signal_id) REFERENCES behavior_signals(signal_id)
		ON DELETE CASCADE,
	INDEX idx_emotion_session (session_id),
	INDEX idx_emotion_analysed (analysed_at)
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

ALTER TABLE games
	ADD COLUMN IF NOT EXISTS slug VARCHAR(100) NOT NULL DEFAULT '',
	ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE game_sessions
	ADD COLUMN IF NOT EXISTS difficulty VARCHAR(20) NOT NULL DEFAULT 'easy';

UPDATE games SET slug = 'memory_game' WHERE name = 'Memory Match' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'simon_says' WHERE name = 'Simon Says' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'sudoku' WHERE name = 'Sudoku' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'tic_tac_toe' WHERE name = 'Tic-Tac-Toe' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'whack_a_mole' WHERE name = 'Whack-a-Mole' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'snake_retro' WHERE name = 'Snake Retro' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'math_sprint' WHERE name = 'Math Sprint' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'word_scramble' WHERE name = 'Word Scramble' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'spelling_bee' WHERE name = 'Spelling Bee' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'tetris' WHERE name = 'Tetris' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'maze_runner' WHERE name = 'Maze Runner' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'tile_puzzle' WHERE name = 'Tile Puzzle' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'hangman_quest' WHERE name = 'Hangman Quest' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'synonym_challenge' WHERE name = 'Synonym Challenge' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'tower_blocks' WHERE name = 'Tower Blocks' AND (slug IS NULL OR slug = '');
UPDATE games SET slug = 'image_puzzle' WHERE name = 'Image Puzzle' AND (slug IS NULL OR slug = '');

SET FOREIGN_KEY_CHECKS = 1;

-- Seed data (safe to run multiple times)
INSERT IGNORE INTO characters (character_id, name, avatar_image, trait, tagline, color, is_active) VALUES
  (1, 'Joyla',  'joy.png',   'Full of Sunshine',   'Let\'s make every moment magical! ✨',          '#FFD700', 1),
  (2, 'Sparko', 'langer.png','Fierce & Fearless',  'Standing up for what\'s right — always! 🔥',   '#FF4422', 1),
  (3, 'Ticky',  'lemo.png',  'Alert & Thoughtful', 'Being careful keeps us safe and smart! 🌀',     '#FF9500', 1),
  (4, 'Binky',  'lilo.png',  'Brave at Heart',     'Even when scared, we grow stronger! 💜',        '#9B59B6', 1),
  (5, 'Bluey',  'cry.png',   'Deep & Caring',      'Feelings matter — all of them! 💙',             '#4FC3F7', 1),
  (6, 'Poppi',  'anx.png',   'Wildly Creative',    'When things get crazy — dance! 🎉',             '#FF6B6B', 1);

INSERT IGNORE INTO games (game_id, slug, name, category, difficulty, description, is_active) VALUES
	(1, 'memory_game', 'Memory Match', 'Memory', 'medium', 'Flip cards and find matching pairs.', 1),
	(2, 'simon_says', 'Simon Says', 'Sequence', 'medium', 'Watch the colour pattern and repeat it back.', 1),
	(3, 'sudoku', 'Sudoku', 'Logic', 'medium', 'Fill the grid — every row, column and box 1–9.', 1),
	(4, 'tic_tac_toe', 'Tic-Tac-Toe', 'Strategy', 'medium', 'Beat the bot — 3 in a row wins!', 1),
	(5, 'whack_a_mole', 'Whack-a-Mole', 'Reaction', 'medium', 'Whack the moles, dodge the bombs!', 1),
	(6, 'snake_retro', 'Snake Retro', 'Retro', 'medium', 'Eat, grow, survive — classic arcade fun!', 1),
	(7, 'math_sprint', 'Math Sprint', 'Math', 'medium', 'True or False? Race the clock on multiplication!', 1),
	(8, 'word_scramble', 'Word Scramble', 'Language', 'medium', 'Unscramble the letters before time runs out!', 1),
	(9, 'spelling_bee', 'Spelling Bee', 'Language', 'medium', 'Hear the word, spell it right!', 1),
	(10, 'tetris', 'Tetris', 'Classic', 'medium', 'Stack blocks, clear lines, level up!', 1),
	(11, 'maze_runner', 'Maze Runner', 'Strategy', 'medium', 'Navigate the maze from key to home — fastest wins!', 1),
	(12, 'tile_puzzle', 'Tile Puzzle', 'Cognitive', 'medium', 'Slide tiles to solve — A* hints when stuck!', 1),
	(13, 'hangman_quest', 'Hangman Quest', 'Word', 'medium', 'Guess the word letter by letter — use hints when stuck!', 1),
	(14, 'synonym_challenge', 'Synonym Challenge', 'English', 'easy', 'Match the meanings to win! High-speed vocabulary training.', 1),
	(15, 'tower_blocks', 'Tower Blocks', 'Reaction', 'easy', 'Stack blocks as high as you can! Click or tap at the right moment.', 1),
	(16, 'image_puzzle', 'Image Puzzle', 'Puzzle', 'medium', 'Rebuild the scattered image pieces!', 1),
	(17, 'canon_defender', 'Canon Defender', 'Action', 'medium', 'Defend the base by hitting incoming targets.', 1),
	(18, 'cut_the_rope', 'Cut the Rope', 'Puzzle', 'medium', 'Cut ropes to deliver the candy with precision.', 1);

INSERT IGNORE INTO users (id, username, email, password_hash, role, plan, status) VALUES
  (1, 'YOPY Admin', 'admin@yopy.app',
   '$2y$12$placeholder_change_this_before_going_live_xxxxxx',
   'admin', 'premium', 'active');
