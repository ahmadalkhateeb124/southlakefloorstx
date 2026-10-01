-- ---------------------------------------------------------------------
-- Admin security hardening:
--   * login attempt log (per-IP brute-force protection + audit trail)
--   * last-login metadata on the admins row
-- Safe to re-run (IF NOT EXISTS + IF NOT EXISTS sentinel).
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `admin_login_attempts` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `ip`             VARCHAR(45)     NOT NULL,
    `username`       VARCHAR(190)    NOT NULL DEFAULT '',
    `user_agent`     VARCHAR(255)    NOT NULL DEFAULT '',
    `success`        TINYINT(1)      NOT NULL DEFAULT 0,
    `reason`         VARCHAR(60)     NOT NULL DEFAULT '',
    `attempted_at`   DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_ip_time` (`ip`, `attempted_at`),
    KEY `idx_user_time` (`username`, `attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add last-login columns to `admins` if they are missing.
SET @col_exists := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'admins'
      AND COLUMN_NAME  = 'last_login_at'
);
SET @sql := IF(@col_exists = 0,
    'ALTER TABLE `admins`
        ADD COLUMN `last_login_at` DATETIME     NULL AFTER `updated_at`,
        ADD COLUMN `last_login_ip` VARCHAR(45)  NULL AFTER `last_login_at`,
        ADD COLUMN `last_login_ua` VARCHAR(255) NULL AFTER `last_login_ip`',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
