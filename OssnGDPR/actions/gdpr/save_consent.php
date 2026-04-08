<?php
/**
 * Action: gdpr/save_consent
 *
 * Stores the user's cookie consent choice.
 * Accessible to both guests and logged-in users.
 * Tokens are validated automatically by OSSN before this file is included.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ossn_error_page();
    exit;
}

$valid_choices = ['accepted', 'rejected', 'custom'];
$choice        = input('choice');

if (!in_array($choice, $valid_choices, true)) {
    ossn_trigger_message(ossn_print('gdpr:consent:invalid'), 'error');
    $redirect = input('__redirect');
    $redirect = $redirect ? urldecode($redirect) : ossn_site_url();
    header("Location: " . $redirect); exit;
}

$categories = [];
if ($choice === 'custom') {
    $cats = isset($_POST['categories']) ? $_POST['categories'] : [];
    if (is_array($cats)) {
        $allowed = ['necessary', 'analytics', 'marketing'];
        foreach ($cats as $c) {
            if (in_array($c, $allowed, true)) {
                $categories[] = $c;
            }
        }
    }
    if (!in_array('necessary', $categories, true)) {
        $categories[] = 'necessary';
    }
}

if (OssnGDPRConsent::logConsent($choice, $categories)) {
    ossn_trigger_message(ossn_print('gdpr:consent:saved'), 'success');
} else {
    error_log('[OssnGDPR] Failed to log consent for IP: ' . $_SERVER['REMOTE_ADDR']);
}

$redirect = input('__redirect');
$redirect = $redirect ? urldecode($redirect) : ossn_site_url();
header("Location: " . $redirect); exit;
