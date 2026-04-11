-- ═══════════════════════════════════════════════════════════
--  Sentiment Hub — unicef_news_db schema
--  Run this once on a fresh database, or use the ALTER
--  statements at the bottom to upgrade an existing install.
-- ═══════════════════════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS unicef_news_db
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE unicef_news_db;

-- ── Main articles table ────────────────────────────────────
CREATE TABLE IF NOT EXISTS unicef_news (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(500)  NOT NULL,
    content      TEXT          NOT NULL,

    -- Metadata written by extract_news.py and read by NewsModel.php
    source       VARCHAR(255)  NULL DEFAULT NULL,
    category     VARCHAR(100)  NULL DEFAULT NULL,
    image        VARCHAR(500)  NULL DEFAULT NULL,  -- optional thumbnail URL
    url          VARCHAR(500)  NULL DEFAULT NULL,
    publish_date DATE          NULL DEFAULT NULL,

    -- Indexation tracking written by indexation_engine.py
    is_indexed   BOOLEAN       NOT NULL DEFAULT FALSE,
    indexed_date DATETIME      NULL DEFAULT NULL,

    created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ── Indexation query log ───────────────────────────────────
-- NOTE: column is named 'searched_at' (not 'search_date') to
--       match what indexation_engine.py actually inserts.
CREATE TABLE IF NOT EXISTS indexation_log (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    query_text    TEXT          NOT NULL,
    matched_docs  TEXT          NULL,
    indexed_count INT           NOT NULL DEFAULT 0,
    searched_at   DATETIME      NOT NULL DEFAULT NOW()
);

-- ── Full-text index for direct MySQL search (optional) ─────
-- Silently skip if index already exists (MySQL 8+ handles this
-- automatically; on older versions you may see a warning).
ALTER TABLE unicef_news
    ADD FULLTEXT INDEX IF NOT EXISTS ft_content (title, content);

-- ─────────────────────────────────────────────────────────
-- Safe ALTER statements for upgrading an existing database
-- (all wrapped in IF-NOT-EXISTS logic via SHOW COLUMNS check;
--  paste and run the whole block — existing columns are skipped)
-- ─────────────────────────────────────────────────────────

-- source
SET @col = (SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'unicef_news'
              AND COLUMN_NAME = 'source');
SET @sql = IF(@col IS NULL,
    'ALTER TABLE unicef_news ADD COLUMN source VARCHAR(255) NULL DEFAULT NULL',
    'SELECT "source column already exists"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- category
SET @col = (SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'unicef_news'
              AND COLUMN_NAME = 'category');
SET @sql = IF(@col IS NULL,
    'ALTER TABLE unicef_news ADD COLUMN category VARCHAR(100) NULL DEFAULT NULL',
    'SELECT "category column already exists"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- image
SET @col = (SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'unicef_news'
              AND COLUMN_NAME = 'image');
SET @sql = IF(@col IS NULL,
    'ALTER TABLE unicef_news ADD COLUMN image VARCHAR(500) NULL DEFAULT NULL',
    'SELECT "image column already exists"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- indexed_date
SET @col = (SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'unicef_news'
              AND COLUMN_NAME = 'indexed_date');
SET @sql = IF(@col IS NULL,
    'ALTER TABLE unicef_news ADD COLUMN indexed_date DATETIME NULL DEFAULT NULL',
    'SELECT "indexed_date column already exists"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Fix indexation_log: rename search_date -> searched_at if the old name exists
SET @col = (SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'indexation_log'
              AND COLUMN_NAME = 'search_date');
SET @sql = IF(@col IS NOT NULL,
    'ALTER TABLE indexation_log CHANGE COLUMN search_date searched_at DATETIME NOT NULL DEFAULT NOW()',
    'SELECT "searched_at already correct"');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;