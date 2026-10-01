-- Customer testimonials / reviews — feeds AggregateRating + Review schema
-- on the home page and individual review chips/cards.
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`         VARCHAR(150) NOT NULL,
  `location`     VARCHAR(150) NOT NULL DEFAULT '',
  `rating`       TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `quote`        TEXT NOT NULL,
  `service`      VARCHAR(150) NOT NULL DEFAULT '',
  `review_date`  DATE NULL,
  `sort_order`   INT NOT NULL DEFAULT 0,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pub_sort` (`is_published`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
