<?php
/**
 * Action: gdpr/export_data
 *
 * Generates a JSON file containing all personal data for the logged-in user
 * and triggers a browser download.
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !ossn_isLoggedin()) {
    ossn_error_page();
    exit;
}

$user     = ossn_loggedin_user();
$data     = OssnGDPRConsent::exportUserData($user->guid);
$json     = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
$filename = 'my-data-' . $user->username . '-' . date('Y-m-d') . '.json';

header('Content-Type: application/json; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($json));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
echo $json;
exit;
