<?php
/**
 * Loads everything the admin pages and the public site need.
 */
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    http_response_code(500);
    exit('This website needs PHP 7.4 or newer. In cPanel open “Select PHP Version” and choose 8.1 or higher.');
}
define('ROOT', dirname(__DIR__));
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/settings.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
mb_internal_encoding('UTF-8');
