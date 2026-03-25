<<<<<<< Updated upstream
=======
DROP DATABASE IF EXISTS yopy_platform;
CREATE DATABASE IF NOT EXISTS yopy_platform
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE yopy_platform;

-- 1. Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('parent','child','admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_users_email (email),
    UNIQUE KEY uniq_users_username (username)
) ENGINE=InnoDB;

-- 2. Parents Table
CREATE TABLE parents (
    parent_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    CONSTRAINT fk_parents_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Children Table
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
) ENGINE=InnoDB;

-- 4. Characters Table
CREATE TABLE characters (
    character_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    avatar_image VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- 5. Games Table
CREATE TABLE games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    UNIQUE KEY uniq_games_slug (slug),
    INDEX idx_games_category (category)
) ENGINE=InnoDB;

-- 6. Game Sessions Table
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
    INDEX idx_sessions_difficulty (difficulty)
) ENGINE=InnoDB;

-- 7. Scores Table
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
    INDEX idx_scores_created_at (created_at)
) ENGINE=InnoDB;

-- 8. Password Resets Table (Fixed & Cleaned)
CREATE TABLE password_resets (
    reset_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    selector VARCHAR(32) NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_password_resets_email (email),
    INDEX idx_password_resets_selector (selector)
) ENGINE=InnoDB;
>>>>>>> Stashed changes
