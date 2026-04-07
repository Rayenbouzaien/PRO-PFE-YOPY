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
CREATE TABLE parents (
    parent_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    CONSTRAINT fk_parents_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Characters Table
CREATE TABLE characters (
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
CREATE TABLE children (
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
CREATE TABLE games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    difficulty VARCHAR(20) NOT NULL,
    description TEXT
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

-- Seed data — default characters
INSERT INTO characters (character_id, name, avatar_image, trait, tagline, color, is_active) VALUES
    (1, 'Joyla',  'joy.png',   'Full of Sunshine',   'Let\'s make every moment magical! ✨',          '#FFD700', 1),
    (2, 'Sparko', 'langer.png','Fierce & Fearless',  'Standing up for what\'s right — always! 🔥',   '#FF4422', 1),
    (3, 'Ticky',  'lemo.png',  'Alert & Thoughtful', 'Being careful keeps us safe and smart! 🌀',     '#FF9500', 1),
    (4, 'Binky',  'lilo.png',  'Brave at Heart',     'Even when scared, we grow stronger! 💜',        '#9B59B6', 1),
    (5, 'Bluey',  'cry.png',   'Deep & Caring',      'Feelings matter — all of them! 💙',             '#4FC3F7', 1),
    (6, 'Poppi',  'anx.png',   'Wildly Creative',    'When things get crazy — dance! 🎉',             '#FF6B6B', 1);

-- Seed data — default admin user
INSERT INTO users (id, username, email, password_hash, role, plan, status) VALUES
    (1, 'YOPY Admin', 'admin@yopy.app',
     '$2y$12$placeholder_change_this_before_going_live_xxxxxx',
     'admin', 'premium', 'active');