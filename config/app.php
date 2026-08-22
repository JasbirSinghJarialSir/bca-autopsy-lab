<?php
/**
 * Application Settings & Configuration
 */

if (session_status() === PHP_SESSION_NONE) {
    // Harden session cookie security
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => 86400,
        'path'     => '/',
        'domain'   => $_SERVER['HTTP_HOST'] ?? '',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Set default timezone
date_default_timezone_set('Asia/Kolkata');

// Base URL calculation
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));

// Normalize root path for bca-autopsy-lab
if (preg_match('#^(/[^/]+)#', $scriptDir, $matches) && strpos($matches[1], 'bca-autopsy-lab') !== false) {
    $basePath = $matches[1];
} else {
    $basePath = '/bca-autopsy-lab';
}

define('BASE_URL', rtrim($protocol . $host . $basePath, '/'));
define('SITE_NAME', 'BCA Digital Forensics Lab');
define('SITE_SUBTITLE', 'Learn Digital Investigation with Autopsy');
define('APP_VERSION', '1.0.0');

// Academic / Faculty Configuration
define('FACULTY_NAME', 'Mr. Jasbir Singh');
define('FACULTY_DESIGNATION', 'HoD, Computer Science');
define('FACULTY_INSTITUTION', 'Department of Computer Applications');
define('RECOMMENDED_AUTOPSY_VER', 'Autopsy 4.3.0');

// Helper to get dynamic settings from database with fallback
function get_setting(string $key, string $default = ''): string {
    static $settingsCache = null;
    if ($settingsCache === null) {
        $settingsCache = [];
        try {
            $db = get_db();
            $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
            while ($row = $stmt->fetch()) {
                $settingsCache[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Exception $e) {
            // fallback gracefully
        }
    }
    return $settingsCache[$key] ?? $default;
}

// URL helper
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}
