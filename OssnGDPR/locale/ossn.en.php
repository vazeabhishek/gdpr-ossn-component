<?php
/**
 * OssnGDPR — English locale file
 *
 * OSSN loads this automatically from components/OssnGDPR/locale/ossn.en.php
 * and merges the $en array into the global language registry via
 * ossn_register_languages('en', $en).
 */

// Load the canonical language strings defined in languages/en.php
require_once __DIR__ . '/../languages/en.php';

// OSSN expects $en (keyed by language code) not $language
$en = $language;

ossn_register_languages('en', $en);
