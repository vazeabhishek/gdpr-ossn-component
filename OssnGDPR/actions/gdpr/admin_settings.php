<?php
/**
 * Action: gdpr/admin_settings
 *
 * Saves GDPR plugin configuration submitted from the admin panel.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ossn_isAdminLoggedin()) {
    ossn_error_page();
    exit;
}

$allowed_keys = [
    'banner_title', 'banner_text',
    'banner_bg_color', 'banner_text_color', 'banner_button_color',
    'privacy_policy_text', 'cookie_policy_text',
    'enable_analytics', 'enable_marketing',
    'analytics_label', 'analytics_desc',
    'marketing_label', 'marketing_desc',
];

$settings = [];
foreach ($allowed_keys as $key) {
    $val = input($key);
    if ($val !== null && $val !== false) {
        if (in_array($key, ['banner_bg_color', 'banner_text_color', 'banner_button_color'], true)) {
            $settings[$key] = preg_match('/^#[0-9a-fA-F]{3,6}$/', $val) ? $val : '#000000';
        } elseif (in_array($key, ['enable_analytics', 'enable_marketing'], true)) {
            $settings[$key] = ($val === '1') ? '1' : '0';
        } else {
            $settings[$key] = htmlspecialchars(strip_tags($val), ENT_QUOTES, 'UTF-8');
        }
    }
}

if (OssnGDPRConsent::saveSettings($settings)) {
    ossn_trigger_message(ossn_print('gdpr:admin:saved'), 'success');
} else {
    ossn_trigger_message(ossn_print('gdpr:admin:error'), 'error');
}

header("Location: " . ossn_site_url('gdpr/admin')); exit;
