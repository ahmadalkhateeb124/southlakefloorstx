-- ---------------------------------------------------------------------
-- Seed rows for the new SEO / Analytics / Lead-notification settings.
-- Safe to re-run: ON DUPLICATE KEY UPDATE is a no-op for existing keys.
-- ---------------------------------------------------------------------

INSERT INTO `site_settings` (`key_name`, `value`) VALUES
  ('lead_notify_email',        ''),
  ('ga4_measurement_id',       ''),
  ('google_site_verification', ''),
  ('bing_site_verification',   '')
ON DUPLICATE KEY UPDATE `key_name` = VALUES(`key_name`);
