-- Countertop slab inventory — managed from /admin/inventory.php and
-- rendered on the public /Inventory page.
CREATE TABLE IF NOT EXISTS `inventory_slabs` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(200) NOT NULL,
  `material_type` VARCHAR(30)  NOT NULL DEFAULT 'quartz',
  `size`          VARCHAR(30)  NOT NULL DEFAULT '3 CM',
  `image`         VARCHAR(255) NOT NULL DEFAULT '',
  `image_thumb`   VARCHAR(255) NOT NULL DEFAULT '',
  `sort_order`    INT NOT NULL DEFAULT 0,
  `is_published`  TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_inv_image` (`image`),
  KEY `idx_inv_pub_sort` (`is_published`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Initial slabs (images live in assets/images/inventory/).
-- INSERT IGNORE + the unique image key make this safe to re-run.
INSERT IGNORE INTO `inventory_slabs` (`name`, `material_type`, `size`, `image`, `image_thumb`, `sort_order`) VALUES
('Calacatta Abezzo Quartz', 'quartzite', '3 CM', 'assets/images/inventory/calacatta-abezzo-quartz-16.webp', 'assets/images/inventory/calacatta-abezzo-quartz-16.webp', 1),
('Calacatta Azul', 'quartz', '3 CM', 'assets/images/inventory/calacatta-azul-17.webp', 'assets/images/inventory/calacatta-azul-17.webp', 2),
('Calacatta Gubbio Quartz', 'quartz', '3 CM', 'assets/images/inventory/calacatta-gubbio-quartz-18.webp', 'assets/images/inventory/calacatta-gubbio-quartz-18.webp', 3),
('Calacatta Rocky Quartz', 'quartz', '3 CM', 'assets/images/inventory/calacatta-rocky-quartz-19.webp', 'assets/images/inventory/calacatta-rocky-quartz-19.webp', 4),
('Calacatta ultra Quartz', 'quartz', '3 CM', 'assets/images/inventory/calacatta-ultra-quartz-20.webp', 'assets/images/inventory/calacatta-ultra-quartz-20.webp', 5),
('Calacatta Warm', 'quartz', '3 CM', 'assets/images/inventory/calacatta-warm-21.webp', 'assets/images/inventory/calacatta-warm-21.webp', 6),
('Calcatta Laza Black Quartz', 'quartz', '3 CM', 'assets/images/inventory/calcatta-laza-black-quartz-22.webp', 'assets/images/inventory/calcatta-laza-black-quartz-22.webp', 7),
('Calcatta Rosa Quartz', 'quartz', '3 CM', 'assets/images/inventory/calcatta-rosa-quartz-23.webp', 'assets/images/inventory/calcatta-rosa-quartz-23.webp', 8),
('Calcatta Venice Quartz', 'quartz', '3 CM', 'assets/images/inventory/calcatta-venice-quartz-24.webp', 'assets/images/inventory/calcatta-venice-quartz-24.webp', 9),
('Carrara Marmi Quartz', 'quartz', '3 CM', 'assets/images/inventory/carrara-marmi-quartz-25.webp', 'assets/images/inventory/carrara-marmi-quartz-25.webp', 10),
('Cristallo Quartz', 'quartz', '3 CM', 'assets/images/inventory/cristallo-quartz-26.webp', 'assets/images/inventory/cristallo-quartz-26.webp', 11),
('Infinity Gold', 'quartz', '3 CM', 'assets/images/inventory/infinity-gold-27.webp', 'assets/images/inventory/infinity-gold-27.webp', 12),
('Mica Gold Quartz', 'quartz', '3 CM', 'assets/images/inventory/mica-gold-quartz-28.webp', 'assets/images/inventory/mica-gold-quartz-28.webp', 13),
('Nero Quartz', 'quartz', '3 CM', 'assets/images/inventory/nero-quartz-29.webp', 'assets/images/inventory/nero-quartz-29.webp', 14),
('Pandora Gold', 'quartz', '3 CM', 'assets/images/inventory/pandora-gold-30.webp', 'assets/images/inventory/pandora-gold-30.webp', 15),
('Pure white Quartz', 'quartz', '3 CM', 'assets/images/inventory/pure-white-quartz-31.webp', 'assets/images/inventory/pure-white-quartz-31.webp', 16),
('Reflect Quartz', 'quartz', '3 CM', 'assets/images/inventory/reflect-quartz-32.webp', 'assets/images/inventory/reflect-quartz-32.webp', 17),
('Statuario White', 'quartz', '3 CM', 'assets/images/inventory/statuario-white-33.webp', 'assets/images/inventory/statuario-white-33.webp', 18),
('Taj Rio Quartz', 'quartz', '3 CM', 'assets/images/inventory/taj-rio-quartz-34.webp', 'assets/images/inventory/taj-rio-quartz-34.webp', 19),
('Negresco Granite', 'granite', '3 CM', 'assets/images/inventory/negresco-granite-1.webp', 'assets/images/inventory/negresco-granite-1.webp', 20),
('Ultra Quartz', 'quartzite', '3 CM', 'assets/images/inventory/ultra-quartz-12.webp', 'assets/images/inventory/ultra-quartz-12.webp', 21),
('Pure white quartz', 'quartzite', '3 CM', 'assets/images/inventory/pure-white-quartz-13.webp', 'assets/images/inventory/pure-white-quartz-13.webp', 22),
('Dallas White Granite', 'granite', '3 CM', 'assets/images/inventory/dallas-white-granite-2.webp', 'assets/images/inventory/dallas-white-granite-2.webp', 23),
('Santa Cecelia Granite', 'granite', '3 CM', 'assets/images/inventory/santa-cecelia-granite-3.webp', 'assets/images/inventory/santa-cecelia-granite-3.webp', 24),
('Taj Mahal Rio Quartz', 'quartz', '3 CM', 'assets/images/inventory/taj-mahal-rio-quartz-4.webp', 'assets/images/inventory/taj-mahal-rio-quartz-4.webp', 25),
('Perla Taj Quartz', 'quartz', '3 CM', 'assets/images/inventory/perla-taj-quartz-5.webp', 'assets/images/inventory/perla-taj-quartz-5.webp', 26),
('Calcatta Gold Quartz', 'quartz', '3 CM', 'assets/images/inventory/calcatta-gold-quartz-6.webp', 'assets/images/inventory/calcatta-gold-quartz-6.webp', 27),
('Cristallo translucent Quartz', 'quartz', '3 CM', 'assets/images/inventory/cristallo-translucent-quartz-7.webp', 'assets/images/inventory/cristallo-translucent-quartz-7.webp', 28),
('Reflect Quartz', 'quartz', '3 CM', 'assets/images/inventory/reflect-quartz-8.webp', 'assets/images/inventory/reflect-quartz-8.webp', 29),
('Marmi Quartz', 'quartz', '3 CM', 'assets/images/inventory/marmi-quartz-9.webp', 'assets/images/inventory/marmi-quartz-9.webp', 30),
('Rocky Quartz', 'quartz', '3 CM', 'assets/images/inventory/rocky-quartz-10.webp', 'assets/images/inventory/rocky-quartz-10.webp', 31),
('Gubbio Quartz', 'granite', '3 CM', 'assets/images/inventory/gubbio-quartz-11.webp', 'assets/images/inventory/gubbio-quartz-11.webp', 32);
