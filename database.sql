-- MySQL / MariaDB Schema for SOLAR LUCKNOW (XAMPP / cPanel deployment)
-- Note: By default, config/database.php uses SQLite (zero setup).
-- Import this file in phpMyAdmin if switching SOLAR_DB_DRIVER to 'mysql'.

CREATE DATABASE IF NOT EXISTS `solar_lucknow`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `solar_lucknow`;

CREATE TABLE IF NOT EXISTS `enquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reference_code` VARCHAR(32) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `mobile_number` VARCHAR(20) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `city_or_pincode` VARCHAR(80) NOT NULL,
  `property_type` ENUM('Residential', 'Commercial', 'Industrial') NOT NULL,
  `monthly_bill` VARCHAR(40) NOT NULL,
  `service_required` VARCHAR(120) NOT NULL,
  `message` TEXT NOT NULL,
  `source_page` VARCHAR(120) NOT NULL DEFAULT '/',
  `status` VARCHAR(32) NOT NULL DEFAULT 'new',
  `admin_notes` TEXT NOT NULL,
  `updated_at` VARCHAR(40) NOT NULL DEFAULT '',
  `created_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_reference_code` (`reference_code`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_mobile` (`mobile_number`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key` VARCHAR(80) NOT NULL,
  `setting_value` LONGTEXT NOT NULL,
  `updated_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `solutions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `title` VARCHAR(160) NOT NULL,
  `short_title` VARCHAR(120) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `badge` VARCHAR(80) NOT NULL DEFAULT '',
  `tagline` TEXT NOT NULL,
  `summary` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(255) NOT NULL,
  `ideal_for_json` LONGTEXT NOT NULL,
  `capacity_range` VARCHAR(120) NOT NULL,
  `key_benefits_json` LONGTEXT NOT NULL,
  `specs_json` LONGTEXT NOT NULL,
  `process_steps_json` LONGTEXT NOT NULL,
  `dedicated_route` VARCHAR(160) NOT NULL,
  `seo_title` VARCHAR(220) NOT NULL,
  `seo_description` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_solution_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(120) NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `category` VARCHAR(60) NOT NULL,
  `location` VARCHAR(160) NOT NULL,
  `zone_name` VARCHAR(80) NOT NULL DEFAULT 'Lucknow',
  `postal_code` VARCHAR(20) NOT NULL DEFAULT '',
  `latitude` DOUBLE NULL DEFAULT NULL,
  `longitude` DOUBLE NULL DEFAULT NULL,
  `installed_date` VARCHAR(40) NOT NULL DEFAULT '',
  `capacity_label` VARCHAR(80) NOT NULL,
  `system_type` VARCHAR(160) NOT NULL,
  `highlights_json` LONGTEXT NOT NULL,
  `summary` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(255) NOT NULL,
  `is_placeholder` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_project_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(140) NOT NULL,
  `role_or_locality` VARCHAR(160) NOT NULL,
  `system_badge` VARCHAR(100) NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `quote` TEXT NOT NULL,
  `avatar` VARCHAR(255) NOT NULL,
  `avatar_alt` VARCHAR(255) NOT NULL,
  `is_placeholder` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(60) NOT NULL,
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(140) NOT NULL,
  `title` VARCHAR(220) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `read_time` VARCHAR(40) NOT NULL,
  `published_label` VARCHAR(80) NOT NULL,
  `excerpt` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `image_alt` VARCHAR(255) NOT NULL,
  `author` VARCHAR(140) NOT NULL,
  `seo_description` TEXT NOT NULL,
  `sections_json` LONGTEXT NOT NULL,
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_blog_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `display_name` VARCHAR(120) NOT NULL DEFAULT 'Administrator',
  `is_default_password` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` VARCHAR(40) NOT NULL DEFAULT '',
  `created_at` VARCHAR(40) NOT NULL,
  `updated_at` VARCHAR(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
