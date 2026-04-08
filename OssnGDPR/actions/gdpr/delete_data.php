<?php
/**
 * Action: gdpr/delete_data
 *
 * Right to be Forgotten – permanently removes the user's personal data
 * and deactivates / deletes their account.
 * Requires password confirmation to prevent accidental deletions.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ossn_isLoggedin()) {
    ossn_error_page();
    exit;
}

$user           = ossn_loggedin_user();
$password_input = input('confirm_password');
$confirm_check  = input('confirm_delete');

if ($confirm_check !== '1') {
    ossn_trigger_message(ossn_print('gdpr:delete:confirm_required'), 'error');
    header("Location: " . ossn_site_url('gdpr/user/delete')); exit;
}

// Verify password using OSSN's OssnUser::verifyPassword($plain, $salt, $hash)
if (!$user->verifyPassword($password_input, $user->salt, $user->password)) {
    ossn_trigger_message(ossn_print('gdpr:delete:wrong_password'), 'error');
    header("Location: " . ossn_site_url('gdpr/user/delete')); exit;
}

if (OssnGDPRConsent::deleteUserData($user->guid)) {
    ossn_logout();
    ossn_trigger_message(ossn_print('gdpr:delete:success'), 'success');
    header("Location: " . ossn_site_url()); exit;
} else {
    ossn_trigger_message(ossn_print('gdpr:delete:error'), 'error');
    header("Location: " . ossn_site_url('gdpr/user/delete')); exit;
}
