-- =====================================================================
-- Texas Flooring CMS - Database Schema
-- Database: texas_flooring_cms
-- Charset: utf8mb4 (full Unicode + emoji)
-- Engine:  InnoDB (for FK support + transactions)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `texas_flooring_cms`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `texas_flooring_cms`;

-- ---------------------------------------------------------------------
-- admins: single admin account (login, profile)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100) NOT NULL DEFAULT 'Administrator',
  `email`         VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin: admin@southlakefloorstx.com / Admin@12345
-- Hash is a bcrypt of 'Admin@12345'. You MUST change this after first login.
INSERT INTO `admins` (`name`, `email`, `password_hash`)
VALUES (
  'Administrator',
  'admin@southlakefloorstx.com',
  '$2y$10$t6duZ0SfsW0L3FaL5XozGezr0182otKZdg62zg.amg/6YaQU4U1hq'
)
ON DUPLICATE KEY UPDATE `email` = VALUES(`email`);

-- ---------------------------------------------------------------------
-- projects: portfolio / gallery entries
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `projects` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`            VARCHAR(200) NOT NULL,
  `slug`             VARCHAR(220) NOT NULL,
  `description`      MEDIUMTEXT NULL,
  `location`         VARCHAR(200) NULL,
  `category`         VARCHAR(80)  NOT NULL DEFAULT 'hardwood',
  `project_date`     DATE NULL,
  `cover_image`      VARCHAR(255) NULL,
  `cover_thumb`      VARCHAR(255) NULL,
  `meta_title`       VARCHAR(200) NULL,
  `meta_description` VARCHAR(500) NULL,
  `meta_keywords`    VARCHAR(500) NULL,
  `og_image`         VARCHAR(255) NULL,
  `is_published`     TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_projects_slug` (`slug`),
  KEY `idx_projects_category` (`category`),
  KEY `idx_projects_published_date` (`is_published`, `project_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- project_images: multiple images per project (gallery)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `project_images` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `thumb_path` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_project_images_project` (`project_id`, `sort_order`),
  CONSTRAINT `fk_project_images_project`
    FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- blog_posts: articles / news
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`            VARCHAR(200) NOT NULL,
  `slug`             VARCHAR(220) NOT NULL,
  `excerpt`          VARCHAR(500) NULL,
  `content`          LONGTEXT NOT NULL,
  `featured_image`   VARCHAR(255) NULL,
  `featured_thumb`   VARCHAR(255) NULL,
  `author`           VARCHAR(120) NOT NULL DEFAULT 'Admin',
  `category`         VARCHAR(80)  NOT NULL DEFAULT 'Flooring',
  `post_date`        DATE NOT NULL,
  `meta_title`       VARCHAR(200) NULL,
  `meta_description` VARCHAR(500) NULL,
  `meta_keywords`    VARCHAR(500) NULL,
  `og_image`         VARCHAR(255) NULL,
  `is_published`     TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_blog_slug` (`slug`),
  KEY `idx_blog_published_date` (`is_published`, `post_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- leads: contact form submissions / quote requests
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `leads` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name`  VARCHAR(100) NOT NULL DEFAULT '',
  `phone`      VARCHAR(40)  NOT NULL DEFAULT '',
  `email`      VARCHAR(190) NOT NULL,
  `location`   VARCHAR(200) NOT NULL DEFAULT '',
  `message`    TEXT NULL,
  `source`     VARCHAR(40) NOT NULL DEFAULT 'contact',
  `ip_address` VARCHAR(45) NULL,
  `status`     ENUM('new','contacted','archived') NOT NULL DEFAULT 'new',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_leads_status_date` (`status`, `created_at`),
  KEY `idx_leads_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Seed sample data so the frontend is populated out of the box.
-- Remove / edit these through the admin panel once live.
-- ---------------------------------------------------------------------
INSERT INTO `projects` (`title`, `slug`, `description`, `location`, `category`, `project_date`, `cover_image`, `cover_thumb`, `meta_title`, `meta_description`)
VALUES
  ('Room Wallpapers',  'room-wallpapers',  'Full room wallpaper installation with custom patterns and premium adhesive.', 'Dallas, TX',    'wallpaper', '2025-11-10', 'assets/images/gallery/1.jpg', 'assets/images/gallery/1.jpg', 'Room Wallpapers | Southlake Floors TX', 'Custom room wallpaper installation in Dallas, TX.'),
  ('Tile From Paint',  'tile-from-paint',  'Refreshed kitchen tile replacement paired with a coordinated paint refresh.', 'Fort Worth, TX', 'tile',      '2025-10-02', 'assets/images/gallery/2.jpg', 'assets/images/gallery/2.jpg', 'Tile From Paint | Southlake Floors TX', 'Kitchen tile + painting project in Fort Worth, TX.'),
  ('Wall Painting',    'wall-painting',    'Interior wall painting with premium low-VOC finishes and color matching.',   'Southlake, TX',  'painting',  '2025-09-18', 'assets/images/gallery/3.jpg', 'assets/images/gallery/3.jpg', 'Wall Painting | Southlake Floors TX', 'Interior wall painting services in Southlake, TX.'),
  ('Kendal Slate',     'kendal-slate',     'Field tile installation featuring the Kendal Slate collection in an entryway.', 'Plano, TX',    'tile',      '2025-08-28', 'assets/images/gallery/4.jpg', 'assets/images/gallery/4.jpg', 'Kendal Slate | Southlake Floors TX', 'Slate tile installation project in Plano, TX.')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

INSERT INTO `blog_posts` (`title`, `slug`, `excerpt`, `content`, `featured_image`, `featured_thumb`, `author`, `category`, `post_date`, `meta_title`, `meta_description`)
VALUES
  ('How to Install Engineered Wood Flooring', 'how-to-install-engineered-wood-flooring',
   'A quick guide to installing engineered wood flooring in your home.',
   '<p>Engineered wood flooring is durable, attractive, and easier to install than solid hardwood. Here is a simple overview.</p><p>Start by acclimating the planks in the room for at least 48 hours. Then prep the subfloor so it is flat, dry, and clean.</p><h4>Tools you will need</h4><ul><li>Tape measure</li><li>Spacers</li><li>Pull bar</li><li>Tapping block</li></ul><p>Always follow the manufacturer''s instructions for the specific product you are using.</p>',
   'assets/images/resource/news-1.jpg', 'assets/images/resource/news-1.jpg', 'Admin', 'Flooring', '2025-12-15',
   'How to Install Engineered Wood Flooring | Southlake Floors TX',
   'Step-by-step guide to installing engineered wood flooring in Texas homes.'),
  ('What Are The Different Finishes Of Wood Flooring?', 'different-finishes-of-wood-flooring',
   'Matte, satin, semi-gloss — what is the difference?',
   '<p>Wood flooring is available in a variety of finishes that impact both appearance and durability.</p><p>Matte finishes hide imperfections well, while semi-gloss finishes reflect more light and make rooms feel larger.</p>',
   'assets/images/resource/news-2.jpg', 'assets/images/resource/news-2.jpg', 'Admin', 'Flooring', '2025-11-28',
   'Wood Flooring Finishes | Southlake Floors TX',
   'Matte, satin, semi-gloss — learn the differences between wood flooring finishes.'),
  ('Advantages of Engineered Wood Flooring', 'advantages-of-engineered-wood-flooring',
   'Why engineered wood flooring is a smart choice.',
   '<p>Engineered wood flooring offers the natural look of hardwood with added stability and moisture resistance.</p><p>It is an excellent choice for Texas homes where humidity swings can be significant.</p>',
   'assets/images/resource/news-3.jpg', 'assets/images/resource/news-3.jpg', 'Admin', 'Flooring', '2025-11-05',
   'Advantages of Engineered Wood Flooring | Southlake Floors TX',
   'Discover why engineered wood flooring is great for Texas homes.')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- ---------------------------------------------------------------------
-- services: flooring / painting services shown on /flooringservices
-- `points` and `accordion` are JSON columns containing arrays of strings
-- and {number,title,content} objects respectively.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `services` (
  `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`             VARCHAR(200) NOT NULL,
  `slug`              VARCHAR(220) NOT NULL,
  `short_description` VARCHAR(400) NULL,
  `description`       MEDIUMTEXT NULL,
  `featured_image`    VARCHAR(255) NULL,
  `featured_thumb`    VARCHAR(255) NULL,
  `points`            JSON NULL,
  `accordion`         JSON NULL,
  `sort_order`        INT NOT NULL DEFAULT 0,
  `meta_title`        VARCHAR(200) NULL,
  `meta_description`  VARCHAR(500) NULL,
  `meta_keywords`     VARCHAR(500) NULL,
  `og_image`          VARCHAR(255) NULL,
  `is_published`      TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_services_slug` (`slug`),
  KEY `idx_services_published` (`is_published`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- project_categories & blog_categories: manageable taxonomy lists.
-- Projects / blog posts still store the category slug as a string so
-- renaming a category doesn't orphan rows.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `project_categories` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug`       VARCHAR(100) NOT NULL,
  `name`       VARCHAR(100) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_project_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blog_categories` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug`       VARCHAR(100) NOT NULL,
  `name`       VARCHAR(100) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_blog_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed project + blog categories to match the original hard-coded lists.
INSERT INTO `project_categories` (`slug`, `name`, `sort_order`) VALUES
  ('hardwood',  'Hardwood',  10),
  ('vinyl',     'Vinyl',     20),
  ('tile',      'Tile',      30),
  ('laminate',  'Laminate',  50),
  ('painting',  'Painting',  60),
  ('wallpaper', 'Wallpaper', 70)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `blog_categories` (`slug`, `name`, `sort_order`) VALUES
  ('flooring', 'Flooring', 10),
  ('painting', 'Painting', 20),
  ('tile',     'Tile',     30),
  ('hardwood', 'Hardwood', 40),
  ('vinyl',    'Vinyl',    50),
  ('design',   'Design',   60),
  ('news',     'News',     70)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ---------------------------------------------------------------------
-- site_settings: key/value pairs for branding (logo), social URLs, etc.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key_name`   VARCHAR(100) NOT NULL,
  `value`      TEXT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_site_settings_key` (`key_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- clients: trusted partners / client logos shown on /clients page.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clients` (
  `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`           VARCHAR(200) NOT NULL,
  `website_url`    VARCHAR(500) NULL,
  `logo_path`      VARCHAR(255) NULL,
  `logo_thumb`     VARCHAR(255) NULL,
  `sort_order`     INT NOT NULL DEFAULT 0,
  `is_published`   TINYINT(1) NOT NULL DEFAULT 1,
  `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_clients_published` (`is_published`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`key_name`, `value`) VALUES
  ('logo_path',        'assets/images/logo-2.png'),
  ('social_facebook',  ''),
  ('social_instagram', ''),
  ('social_twitter',   ''),
  ('social_youtube',   ''),
  ('contact_phone',    '+682-306-2532'),
  ('contact_address',  'DFW Area, Texas')
ON DUPLICATE KEY UPDATE `key_name` = VALUES(`key_name`);

-- Seed services to match the original static flooringservices page.
INSERT INTO `services` (`title`, `slug`, `short_description`, `description`, `featured_image`, `featured_thumb`, `points`, `accordion`, `sort_order`, `meta_title`)
VALUES
  ('Tiling & Concrete', 'tiling-and-concrete',
   'Professional tile and concrete installation with clean grout lines and durable finishes.',
   '<p>Our tile and concrete service covers kitchens, bathrooms, patios, and commercial floors. We handle the full process from surface preparation to final grouting and sealing.</p>',
   'assets/images/resource/service-12.jpg', 'assets/images/resource/service-12.jpg',
   JSON_ARRAY('Precise measurement of space','Expert installation ensuring durability and aesthetics','Personalized service catering to your preferences','Offerings for all rooms'),
   JSON_ARRAY(
     JSON_OBJECT('number','1','title','Repair of all types of floor damages','content','We handle cracks, chips, and uneven surfaces before laying any new tile or concrete.'),
     JSON_OBJECT('number','2','title','Installation of all types of flooring','content','From ceramic and porcelain to polished concrete, we install the right material for the space.'),
     JSON_OBJECT('number','3','title','Service with minimal business interruption','content','We schedule around your operating hours so business keeps moving during the work.'),
     JSON_OBJECT('number','4','title','Professional and neat installation','content','Clean grout lines, tight seams, and a tidy jobsite — every time.')
   ),
   10, 'Tiling & Concrete | Southlake Floors TX'),

  ('Wall Painting', 'wall-painting',
   'Interior and exterior wall painting with premium low-VOC finishes and expert color matching.',
   '<p>Transform your space with a professional paint job. We prep, prime, and apply premium finishes that last.</p>',
   'assets/images/resource/service-13.jpg', 'assets/images/resource/service-13.jpg',
   JSON_ARRAY('Color consultation','Premium low-VOC paints','Clean taping and edges','Full interior and exterior coverage'),
   JSON_ARRAY(
     JSON_OBJECT('number','1','title','Surface preparation','content','Sanding, patching, and priming for a smooth, long-lasting finish.'),
     JSON_OBJECT('number','2','title','Color selection help','content','We help you pick colors that match your style and lighting.')
   ),
   20, 'Wall Painting | Southlake Floors TX'),

  ('Flooring & Wallpaper', 'flooring-and-wallpaper',
   'Complete flooring and wallpaper installation, from pattern matching to seamless seams.',
   '<p>We combine flooring and wallpaper services so your entire room can be transformed in one scheduled visit.</p>',
   'assets/images/resource/service-14.jpg', 'assets/images/resource/service-14.jpg',
   JSON_ARRAY('Pattern matching','Bubble-free application','Full room transformations'),
   JSON_ARRAY(JSON_OBJECT('number','1','title','Planning','content','We measure and plan every seam before the first strip goes up.')),
   30, 'Flooring & Wallpaper | Southlake Floors TX'),

  ('Residential Flooring', 'residential-flooring',
   'Whole-home flooring for kitchens, bedrooms, living rooms, and more.',
   '<p>From simple vinyl replacements to full-home hardwood, we handle residential projects of every size.</p>',
   'assets/images/resource/service-16.jpg', 'assets/images/resource/service-16.jpg',
   JSON_ARRAY('In-home consultation','Whole-home projects','All major materials'),
   JSON_ARRAY(),
   50, 'Residential Flooring | Southlake Floors TX'),

  ('Laminate', 'laminate',
   'Laminate flooring installation with precise cuts and a long-lasting surface.',
   '<p>Affordable, durable, and beautiful — laminate is a great option for busy homes.</p>',
   'assets/images/resource/service-17.jpg', 'assets/images/resource/service-17.jpg',
   JSON_ARRAY('Scratch-resistant surface','Fast installation','Wide variety of styles'),
   JSON_ARRAY(),
   60, 'Laminate Flooring | Southlake Floors TX'),

  ('Tile Floor', 'tile-floor',
   'Tile floor installation for kitchens, bathrooms, mudrooms, and entryways.',
   '<p>Elegant, water-resistant tile flooring that lasts for decades with proper installation.</p>',
   'assets/images/resource/service-18.jpg', 'assets/images/resource/service-18.jpg',
   JSON_ARRAY('Waterproof options','Heated floor prep','Custom patterns'),
   JSON_ARRAY(),
   70, 'Tile Floor | Southlake Floors TX')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);
