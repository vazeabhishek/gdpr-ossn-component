-- OssnGDPR Install Script

CREATE TABLE IF NOT EXISTS `ossn_gdpr_consent_logs` (
    `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `user_id`     INT UNSIGNED     DEFAULT NULL COMMENT 'NULL for guests',
    `ip_address`  VARCHAR(45)      NOT NULL,
    `choice`      ENUM('accepted','rejected','custom') NOT NULL,
    `categories`  TEXT             DEFAULT NULL COMMENT 'JSON: chosen categories for custom choice',
    `created_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `user_agent`  VARCHAR(512)     DEFAULT NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_user_id`   (`user_id`),
    INDEX `idx_created`   (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ossn_gdpr_settings` (
    `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `setting_key` VARCHAR(100)     NOT NULL,
    `setting_val` TEXT             DEFAULT NULL,
    `updated_at`  DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default settings
INSERT IGNORE INTO `ossn_gdpr_settings` (`setting_key`, `setting_val`) VALUES
('banner_title',          'We use cookies'),
('banner_text',           'We use cookies and similar technologies to improve your experience on our site. You can accept all cookies, reject non-essential ones, or customise your preferences.'),
('banner_bg_color',       '#1a1a2e'),
('banner_text_color',     '#ffffff'),
('banner_button_color',   '#e94560'),
('privacy_policy_text',   ''),
('cookie_policy_text',    ''),
('enable_analytics',      '1'),
('enable_marketing',      '1'),
('analytics_label',       'Analytics Cookies'),
('analytics_desc',        'Help us understand how visitors interact with our website.'),
('marketing_label',       'Marketing Cookies'),
('marketing_desc',        'Used to deliver personalised advertisements and track campaigns.');

