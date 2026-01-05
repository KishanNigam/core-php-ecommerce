<?php
/**
 * Global Configuration File
 * Used across entire application
 */

define('ENV', 'local'); // local | production

define('SITE_NAME', 'Core PHP Ecommerce');

/**
 * Base URL Auto Detect
 */
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$scriptPath = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);

define('BASE_URL', $protocol . $host . $scriptPath);

/**
 * Error Reporting
 */
if (ENV === 'local') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
