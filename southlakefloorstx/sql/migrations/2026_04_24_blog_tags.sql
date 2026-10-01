-- ---------------------------------------------------------------------
-- Blog posts: add per-post tags (comma-separated, shown on the detail page).
-- Safe to re-run — the column-exists sentinel skips the ADD if present.
-- ---------------------------------------------------------------------

SET @col := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = 'blog_posts'
      AND COLUMN_NAME  = 'tags'
);
SET @sql := IF(@col = 0,
    'ALTER TABLE `blog_posts` ADD COLUMN `tags` VARCHAR(500) NULL DEFAULT NULL AFTER `category`',
    'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
