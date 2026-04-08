<?php
/**
 * OssnGDPR – GDPR Compliance Component for Open Source Social Network (OSSN)
 *
 * Provides:
 *  - Cookie consent banner with accept / reject / customise options
 *  - Consent logging (user ID, IP, choice, timestamp)
 *  - Privacy policy and cookie policy pages
 *  - User data-export and right-to-be-forgotten (account/data deletion)
 *  - Admin panel for text, colours and cookie-category configuration
 *  - Script blocking until consent is given
 */

// ── Autoload component classes ──────────────────────────────────────────────────
require_once __DIR__ . '/classes/OssnGDPRConsent.php';

/**
 * Bootstrap – called on ossn_init
 */
function ossn_gdpr_init() {
    $baseUrl = ossn_site_url('components/OssnGDPR/');

    // ── Pages ────────────────────────────────────────────────────────────────
    ossn_register_page('privacy-policy', 'ossn_gdpr_page_privacy_policy');
    ossn_register_page('cookie-policy',  'ossn_gdpr_page_cookie_policy');
    ossn_register_page('gdpr',           'ossn_gdpr_page_handler');

    // ── Actions ──────────────────────────────────────────────────────────────
    $actDir = __DIR__ . '/actions/gdpr/';
    ossn_register_action('gdpr/save_consent',   $actDir . 'save_consent.php');
    ossn_register_action('gdpr/update_consent', $actDir . 'update_consent.php');
    ossn_register_action('gdpr/export_data',    $actDir . 'export_data.php');
    ossn_register_action('gdpr/delete_data',    $actDir . 'delete_data.php');
    ossn_register_action('gdpr/admin_settings', $actDir . 'admin_settings.php');

    // ── Views ────────────────────────────────────────────────────────────────
    ossn_extend_view('ossn/page/footer/contents', 'OssnGDPR/cookie_banner');

    // ── Assets ───────────────────────────────────────────────────────────────
    ossn_new_external_js('gdpr',  $baseUrl . 'assets/js/gdpr.js',  false);
    ossn_new_external_css('gdpr', $baseUrl . 'assets/css/gdpr.css', false);
    ossn_load_external_js('gdpr');
    ossn_load_external_css('gdpr');

    // ── Admin menu entry ─────────────────────────────────────────────────────
    if (ossn_isAdminLoggedin()) {
        ossn_register_menu_item('topbar_admin', [
            'name'   => 'gdpr_settings',
            'text'   => ossn_print('gdpr:admin:menu'),
            'href'   => ossn_site_url('gdpr/admin'),
            'parent' => 'configure',
        ]);
    }

    // ── User settings menu entry ──────────────────────────────────────────────
    if (ossn_isLoggedin()) {
        ossn_register_menu_item('account', [
            'name' => 'gdpr_user',
            'text' => ossn_print('gdpr:user:menu'),
            'href' => ossn_site_url('gdpr/user/data'),
        ]);
    }
}

// ── Page handlers ──────────────────────────────────────────────────────────────

function ossn_gdpr_page_privacy_policy($pages) {
    $title    = ossn_print('gdpr:privacy_policy:title');
    $contents = ['content' => ossn_plugin_view('OssnGDPR/privacy_policy')];
    $content  = ossn_set_page_layout('newsfeed', $contents);
    echo ossn_view_page($title, $content);
}

function ossn_gdpr_page_cookie_policy($pages) {
    $title    = ossn_print('gdpr:cookie_policy:title');
    $contents = ['content' => ossn_plugin_view('OssnGDPR/cookie_policy')];
    $content  = ossn_set_page_layout('newsfeed', $contents);
    echo ossn_view_page($title, $content);
}

function ossn_gdpr_page_handler($pages) {
    $section = isset($pages[0]) ? $pages[0] : '';

    switch ($section) {
        case 'admin':
            ossn_gdpr_page_admin($pages);
            break;
        case 'user':
            ossn_gdpr_page_user($pages);
            break;
        default:
            ossn_error_page();
    }
}

function ossn_gdpr_page_admin($pages) {
    if (!ossn_isAdminLoggedin()) {
        ossn_error_page();
        return;
    }
    $title    = ossn_print('gdpr:admin:title');
    $settings = OssnGDPRConsent::getSettings();
    $contents = ['contents' => ossn_plugin_view('OssnGDPR/admin_settings', ['settings' => $settings])];
    $content  = ossn_set_page_layout('administrator/administrator', $contents);
    echo ossn_view_page($title, $content, 'administrator');
}

function ossn_gdpr_page_user($pages) {
    if (!ossn_isLoggedin()) {
        header('Location: ' . ossn_site_url('login'));
        exit;
    }
    $sub = isset($pages[1]) ? $pages[1] : 'data';

    switch ($sub) {
        case 'data':
            $title    = ossn_print('gdpr:user:data:title');
            $contents = ['content' => ossn_plugin_view('OssnGDPR/user_data_tools')];
            break;
        case 'export':
            $title    = ossn_print('gdpr:user:export:title');
            $contents = ['content' => ossn_plugin_view('OssnGDPR/data_export')];
            break;
        case 'delete':
            $title    = ossn_print('gdpr:user:delete:title');
            $contents = ['content' => ossn_plugin_view('OssnGDPR/data_deletion')];
            break;
        case 'preferences':
            $title    = ossn_print('gdpr:cookie:preferences:title');
            $contents = ['content' => ossn_plugin_view('OssnGDPR/cookie_preferences')];
            break;
        default:
            ossn_error_page();
            return;
    }
    $content = ossn_set_page_layout('newsfeed', $contents);
    echo ossn_view_page($title, $content);
}

// ── Hook registration ──────────────────────────────────────────────────────────
ossn_register_callback('ossn', 'init', 'ossn_gdpr_init');
