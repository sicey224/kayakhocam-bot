<?php
try {
    $dsn = "mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4";
    $pdo = new PDO($dsn, 'kayakh_skihub', 'SkiHub2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    $sql = base64_decode('$([Convert]::ToBase64String([System.Text.Encoding]::UTF8.GetBytes(-- SkiHub MVP Database Schema
-- kayakhocam.com
-- Created: 2026-04-18

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Leads (Potansiyel Müşteriler)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `leads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `instagram_username` VARCHAR(100) NOT NULL,
  `instagram_user_id` VARCHAR(50) DEFAULT NULL,
  `full_name` VARCHAR(200) DEFAULT NULL,
  `profile_url` VARCHAR(300) DEFAULT NULL,
  `followers_count` INT DEFAULT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `language` ENUM('tr','en','de') DEFAULT 'tr',
  -- CRM Status
  `status` ENUM(
    'dm_sent',
    'talking',
    'redirected_site',
    'redirected_whatsapp',
    'converted',
    'no_response',
    'not_interested'
  ) NOT NULL DEFAULT 'dm_sent',
  -- Segmentation
  `level` ENUM('beginner','intermediate','advanced') DEFAULT NULL,
  `interest` ENUM('instructor','equipment','both') DEFAULT NULL,
  `group_size` TINYINT UNSIGNED DEFAULT NULL,
  `preferred_date` DATE DEFAULT NULL,
  `preferred_date_raw` VARCHAR(100) DEFAULT NULL,
  -- Meta
  `source` ENUM('instagram','tiktok','google','manual') DEFAULT 'instagram',
  `assigned_account_id` INT UNSIGNED DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_ig_username` (`instagram_username`),
  KEY `idx_status` (`status`),
  KEY `idx_level` (`level`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Lead Tags (Etiketler)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `lead_tags` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lead_id` INT UNSIGNED NOT NULL,
  `tag` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lead_id` (`lead_id`),
  CONSTRAINT `fk_tag_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Instructors (Hoca Havuzu)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `instructors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `instagram_username` VARCHAR(100) DEFAULT NULL,
  `full_name` VARCHAR(200) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `location` VARCHAR(200) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `profile_url` VARCHAR(300) DEFAULT NULL,
  `source` ENUM('instagram','linkedin','google_maps','manual') DEFAULT 'instagram',
  `level_expertise` SET('beginner','intermediate','advanced') DEFAULT NULL,
  `languages` SET('tr','en','de') DEFAULT 'tr',
  `status` ENUM('active','inactive','contacted','partner') DEFAULT 'active',
  `rating` DECIMAL(3,2) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_location` (`location`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Instagram Accounts (Bot Hesapları)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `instagram_accounts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `status` ENUM('active','limited','banned','warming_up') DEFAULT 'active',
  `account_age_days` INT DEFAULT NULL,
  `daily_dm_limit` TINYINT UNSIGNED DEFAULT 20,
  `dms_sent_today` SMALLINT UNSIGNED DEFAULT 0,
  `total_dms_sent` INT UNSIGNED DEFAULT 0,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `last_reset_at` DATE DEFAULT NULL,
  `proxy_ip` VARCHAR(50) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Conversations (DM Konuşmaları)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `conversations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lead_id` INT UNSIGNED NOT NULL,
  `account_id` INT UNSIGNED DEFAULT NULL,
  `thread_id` VARCHAR(100) DEFAULT NULL,
  `stage` ENUM(
    'initial_dm',
    'asked_level',
    'asked_date',
    'asked_group_size',
    'asked_interest',
    'presenting_match',
    'redirected',
    'closed'
  ) DEFAULT 'initial_dm',
  `ai_context` JSON DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lead_id` (`lead_id`),
  CONSTRAINT `fk_conv_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_conv_account` FOREIGN KEY (`account_id`) REFERENCES `instagram_accounts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Messages (Mesaj Geçmişi)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `conversation_id` INT UNSIGNED NOT NULL,
  `direction` ENUM('outbound','inbound') NOT NULL,
  `content` TEXT NOT NULL,
  `sent_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_conv_id` (`conversation_id`),
  CONSTRAINT `fk_msg_conv` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Partners (Growth Partner)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `partners` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(200) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `referral_code` VARCHAR(30) NOT NULL,
  `commission_rate` DECIMAL(5,2) DEFAULT 10.00,
  `total_earned` DECIMAL(10,2) DEFAULT 0.00,
  `total_referrals` INT UNSIGNED DEFAULT 0,
  `total_conversions` INT UNSIGNED DEFAULT 0,
  `status` ENUM('active','inactive','pending') DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`),
  UNIQUE KEY `uq_ref_code` (`referral_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Referrals (Yönlendirme Takibi)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `referrals` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `partner_id` INT UNSIGNED NOT NULL,
  `lead_id` INT UNSIGNED DEFAULT NULL,
  `session_id` VARCHAR(100) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `converted` TINYINT(1) DEFAULT 0,
  `converted_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_partner_id` (`partner_id`),
  CONSTRAINT `fk_ref_partner` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Commissions (Komisyon Kayıtları)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `commissions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `partner_id` INT UNSIGNED NOT NULL,
  `referral_id` INT UNSIGNED DEFAULT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `status` ENUM('pending','approved','paid') DEFAULT 'pending',
  `note` VARCHAR(300) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `paid_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_partner_id` (`partner_id`),
  CONSTRAINT `fk_comm_partner` FOREIGN KEY (`partner_id`) REFERENCES `partners` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Admin Users
-- ----------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(80) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','viewer') DEFAULT 'viewer',
  `last_login` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- API Tokens (Bot → API auth)
-- ----------------------------
CREATE TABLE IF NOT EXISTS `api_tokens` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `token_hash` VARCHAR(255) NOT NULL,
  `permissions` JSON DEFAULT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------
-- Seed: Default Admin User
-- Password: SkiHub2026! (change immediately)
-- ----------------------------
INSERT INTO `admin_users` (`username`, `email`, `password_hash`, `role`) VALUES
('admin', 'admin@kayakhocam.com', '$2y$12$SkiHub2026AdminHashPlaceholderXXXXXXXXXXXXXXXXXXXX', 'admin');

SET FOREIGN_KEY_CHECKS = 1;
)))');
    
    // Split SQL statements by generic delimiter (;)
    // NOTE: This simple split works for basic SQL dumps without complex triggers/procedures
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $stmt = trim($statement);
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }
    
    echo "Veritabani eksik tablolari basariyla tamamlandi!\n";

} catch (Exception $e) {
    echo "HATA: " . $e->getMessage();
}
