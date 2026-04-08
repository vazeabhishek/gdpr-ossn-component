<?php
/**
 * OssnGDPR – OSSN component entry point
 *
 * OSSN loads this file (ossn_com.php) as the bootstrap for every active
 * component. We simply delegate to OssnGDPR.php which contains all the
 * hook registrations, page handlers, and action registrations.
 */
require_once __DIR__ . '/OssnGDPR.php';
