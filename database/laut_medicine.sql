-- ============================================================
-- MediTrack - Full Database SQL
-- Run this in phpMyAdmin or any MySQL client
-- ============================================================

CREATE DATABASE IF NOT EXISTS laut_medicine
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE laut_medicine;

-- ------------------------------------------------------------
-- Table: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                    VARCHAR(255)    NOT NULL,
    email                   VARCHAR(255)    NOT NULL UNIQUE,
    email_verified_at       TIMESTAMP       NULL,
    password                VARCHAR(255)    NOT NULL,
    role                    VARCHAR(50)     NOT NULL DEFAULT 'user',
    address                 VARCHAR(255)    NULL,
    gender                  VARCHAR(50)     NULL,
    phone                   VARCHAR(20)     NULL,
    profile_picture         VARCHAR(255)    NULL,
    profile_picture_base64  LONGTEXT        NULL,
    remember_token          VARCHAR(100)    NULL,
    created_at              TIMESTAMP       NULL,
    updated_at              TIMESTAMP       NULL
);

-- ------------------------------------------------------------
-- Table: medicines
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS medicines (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      BIGINT UNSIGNED NOT NULL,
    name         VARCHAR(255)    NOT NULL,
    category     VARCHAR(100)    NOT NULL,
    dosage       VARCHAR(100)    NOT NULL,
    stock        INT             NOT NULL DEFAULT 0,
    price        DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    expiry_date  DATE            NOT NULL,
    description  TEXT            NULL,
    created_at   TIMESTAMP       NULL,
    updated_at   TIMESTAMP       NULL,
    CONSTRAINT fk_medicines_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ------------------------------------------------------------
-- Table: password_reset_tokens
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email       VARCHAR(255) PRIMARY KEY,
    token       VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP    NULL
);

-- ------------------------------------------------------------
-- Table: sessions
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sessions (
    id            VARCHAR(255) PRIMARY KEY,
    user_id       BIGINT UNSIGNED NULL,
    ip_address    VARCHAR(45)  NULL,
    user_agent    TEXT         NULL,
    payload       LONGTEXT     NOT NULL,
    last_activity INT          NOT NULL,
    INDEX sessions_user_id_index (user_id),
    INDEX sessions_last_activity_index (last_activity)
);

-- ------------------------------------------------------------
-- Table: cache
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS cache (
    `key`       VARCHAR(255)  PRIMARY KEY,
    value       MEDIUMTEXT    NOT NULL,
    expiration  INT           NOT NULL
);

CREATE TABLE IF NOT EXISTS cache_locks (
    `key`       VARCHAR(255)  PRIMARY KEY,
    owner       VARCHAR(255)  NOT NULL,
    expiration  INT           NOT NULL
);

-- ------------------------------------------------------------
-- Table: jobs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS jobs (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    queue         VARCHAR(255)  NOT NULL,
    payload       LONGTEXT      NOT NULL,
    attempts      TINYINT UNSIGNED NOT NULL,
    reserved_at   INT UNSIGNED  NULL,
    available_at  INT UNSIGNED  NOT NULL,
    created_at    INT UNSIGNED  NOT NULL,
    INDEX jobs_queue_index (queue)
);

CREATE TABLE IF NOT EXISTS job_batches (
    id             VARCHAR(255) PRIMARY KEY,
    name           VARCHAR(255) NOT NULL,
    total_jobs     INT          NOT NULL,
    pending_jobs   INT          NOT NULL,
    failed_jobs    INT          NOT NULL,
    failed_job_ids LONGTEXT     NOT NULL,
    options        MEDIUMTEXT   NULL,
    cancelled_at   INT          NULL,
    created_at     INT          NOT NULL,
    finished_at    INT          NULL
);

CREATE TABLE IF NOT EXISTS failed_jobs (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid        VARCHAR(255) NOT NULL UNIQUE,
    connection  TEXT         NOT NULL,
    queue       TEXT         NOT NULL,
    payload     LONGTEXT     NOT NULL,
    exception   LONGTEXT     NOT NULL,
    failed_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- Table: migrations (tracks Laravel migration state)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS migrations (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration  VARCHAR(255) NOT NULL,
    batch      INT          NOT NULL
);

INSERT INTO migrations (migration, batch) VALUES
    ('0001_01_01_000000_create_users_table',                          1),
    ('0001_01_01_000001_create_cache_table',                          1),
    ('0001_01_01_000002_create_jobs_table',                           1),
    ('2024_01_01_000003_create_medicines_table',                      1),
    ('2024_01_01_000004_add_profile_picture_base64_to_users_table',   1);

-- ============================================================
-- If you already have the database and only need to add the
-- new column to an existing users table, run this instead:
-- ============================================================
-- ALTER TABLE users
--     ADD COLUMN profile_picture_base64 LONGTEXT NULL
--     AFTER profile_picture;
