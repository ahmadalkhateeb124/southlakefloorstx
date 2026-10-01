-- ---------------------------------------------------------------------
-- Admin password-reset tokens.
--   * token_hash = SHA-256 of the raw token; raw token only leaves the
--     server once, inside the reset email, and is never stored.
--   * 1-hour expiry, single-use (`used_at`), CASCADE on admin delete.
-- Safe to re-run (IF NOT EXISTS).
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `admin_password_resets` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `admin_id`      INT UNSIGNED    NOT NULL,
    `token_hash`    CHAR(64)        NOT NULL,
    `expires_at`    DATETIME        NOT NULL,
    `used_at`       DATETIME        NULL DEFAULT NULL,
    `requested_ip`  VARCHAR(45)     NOT NULL DEFAULT '',
    `requested_at`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_token_hash` (`token_hash`),
    KEY `idx_admin`   (`admin_id`),
    KEY `idx_expires` (`expires_at`),
    KEY `idx_ip_time` (`requested_ip`, `requested_at`),
    CONSTRAINT `fk_reset_admin`
        FOREIGN KEY (`admin_id`) REFERENCES `admins`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
