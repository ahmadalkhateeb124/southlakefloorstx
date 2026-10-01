-- ---------------------------------------------------------------------
-- Adds two admin-managed content areas:
--   * site_pages: static pages (Privacy, Terms) with editable title + body
--   * faq_items:  FAQ Q&A list for the /faq page
-- Run once on existing installs.
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `site_pages` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug`        VARCHAR(50)  NOT NULL,
  `title`       VARCHAR(200) NOT NULL,
  `body`        MEDIUMTEXT   NULL,
  `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_site_pages_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faq_items` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question`    VARCHAR(500) NOT NULL,
  `answer`      TEXT         NOT NULL,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_faq_active` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed the two managed pages with the original hard-coded copy.
INSERT INTO `site_pages` (`slug`, `title`, `body`) VALUES
('privacy', 'Privacy Policy',
 '<p>This Privacy Policy explains how Southlake Floors TX collects, uses, and protects the information you share with us through this website.</p>\n<h4>Information We Collect</h4>\n<p>When you submit a contact or quote request form, we collect your name, email address, phone number, location, and any message you send to us. We also log your IP address for security and anti-spam purposes.</p>\n<h4>How We Use Your Information</h4>\n<p>We use your information only to respond to your inquiry, send you a quote, and follow up on services you have requested. We do not sell your personal information to third parties.</p>\n<h4>Cookies</h4>\n<p>Our website uses a simple cookie to remember your language preference. No third-party tracking cookies are used.</p>\n<h4>Contact Us</h4>\n<p>If you have questions about this policy, email <a href="mailto:southlakefloorstx@gmail.com">southlakefloorstx@gmail.com</a>.</p>'),
('terms', 'Terms of Service',
 '<p>By accessing and using the Southlake Floors TX website, you agree to the following terms.</p>\n<h4>Use of the Website</h4>\n<p>Content on this site is provided for informational purposes. You may browse freely, but you may not copy or redistribute our content without permission.</p>\n<h4>Quotes and Estimates</h4>\n<p>Any pricing information shared through this site is an estimate. A binding price requires a signed agreement after an on-site consultation.</p>\n<h4>Limitation of Liability</h4>\n<p>Southlake Floors TX is not liable for decisions made purely on the basis of information found on this site. For advice on your specific project, please contact us directly.</p>\n<h4>Contact</h4>\n<p>Questions about these terms? Email <a href="mailto:southlakefloorstx@gmail.com">southlakefloorstx@gmail.com</a>.</p>')
ON DUPLICATE KEY UPDATE `slug` = VALUES(`slug`);

-- Seed FAQ items from the current static faq.php.
INSERT INTO `faq_items` (`question`, `answer`, `sort_order`, `is_active`) VALUES
('Which flooring is best for high-traffic areas in my DFW home?',
 'Luxury vinyl plank (LVP), porcelain tile, and quality laminate are our top picks for hallways, kitchens, and family rooms. They resist scratches, moisture, and daily wear while still looking great for years. Our team will recommend the right option based on your lifestyle and budget.',
 10, 1),
('How long does a typical flooring installation take?',
 'Most residential projects are completed in 2–5 days, depending on square footage, subfloor condition, and material type. Hardwood and tile generally take a bit longer than LVP or laminate. We''ll give you a clear timeline before work begins.',
 20, 1),
('Do you provide free in-home estimates?',
 'Yes — we offer free, no-obligation estimates across Southlake, Keller, Grapevine, Colleyville, Westlake, and the surrounding DFW area. We measure on-site, discuss material choices, and provide a written quote the same or next day.',
 30, 1),
('Can you install new floors over existing flooring?',
 'In some cases, yes — LVP and laminate can sometimes go over tile or vinyl if the surface is level and sound. Hardwood and tile typically require removing the old flooring. We inspect your subfloor before recommending an approach.',
 40, 1),
('What is the difference between engineered hardwood and solid hardwood?',
 'Solid hardwood is one solid piece of wood and can be refinished multiple times. Engineered hardwood has a real wood veneer over a plywood core, offering better dimensional stability in humid or below-grade spaces. Both are excellent — the right choice depends on where it''s being installed.',
 50, 1),
('Is waterproof vinyl plank really waterproof?',
 'Yes — quality LVP has a 100% waterproof core, making it ideal for kitchens, bathrooms, laundry rooms, and basements. Spills and occasional flooding won''t damage the planks, though proper installation still matters for long-term performance.',
 60, 1),
('How should I prepare my home before installation day?',
 'Clear furniture and personal items from the rooms being floored (we can help move larger pieces for an additional fee). Pets should be kept away from the work area. We''ll cover vents and protect adjacent rooms from dust.',
 70, 1),
('Do you offer warranties on your flooring installations?',
 'Yes. Our installation work is warrantied, and all materials we sell carry the manufacturer''s warranty. We''ll walk you through the specific coverage for your chosen product before you sign.',
 80, 1),
('Which neighborhoods and cities do you serve?',
 'We serve Southlake, Keller, Grapevine, Colleyville, Westlake, Trophy Club, Roanoke, and the greater Dallas–Fort Worth metroplex. If you''re nearby, just ask — we''re often happy to travel for the right project.',
 90, 1);
