<?php
/**
 * Action: gdpr/update_consent
 *
 * Allows a logged-in user to change their cookie preferences at any time.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ossn_isLoggedin()) {
    ossn_error_page();
    exit;
}

$valid_choices = ['accepted', 'rejected', 'custom'];
$choice        = input('choice');

if (!in_array($choice, $valid_choices, true)) {
    ossn_trigger_message(ossn_print('gdpr:consent:invalid'), 'error');
    header("Location: " . ossn_site_url('gdpr/user/preferences')); exit;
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
    ossn_trigger_message(ossn_print('gdpr:consent:updated'), 'success');
} else {
    ossn_trigger_message(ossn_print('gdpr:consent:error'), 'error');
}

header("Location: " . ossn_site_url('gdpr/user/preferences')); exit;
