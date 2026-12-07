-- ============================================================================
-- NK Designs E-Commerce Platform — Phase 3 Initial Database Setup
-- Engine: MySQL / MariaDB (XAMPP)
-- Charset: utf8mb4
--
-- Note: Full core, PC Builder, order, payment, quotation, and admin tables
-- will be added in Phase 4 (Database Design and Backend Foundation).
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `nk_designs`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `nk_designs`;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT NULL,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_site_settings_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
  ('business_name', 'NK Designs', 'business'),
  ('business_tagline', 'Technology. Hardware. Solutions.', 'business'),
  ('currency_code', 'ZMW', 'commerce'),
  ('currency_symbol', 'K', 'commerce'),
  ('business_location', 'Lusaka, Zambia', 'contact'),
  ('whatsapp_number', '', 'contact'),
  ('business_email', '', 'contact'),
  ('payment_gateway', 'Lenco', 'commerce')
ON DUPLICATE KEY UPDATE
  `setting_value` = VALUES(`setting_value`),
  `setting_group` = VALUES(`setting_group`);
