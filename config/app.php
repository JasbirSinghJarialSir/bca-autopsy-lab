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
        'secure'   => isset($_SERVER['HTTPS']) || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Set default timezone
date_default_timezone_set('Asia/Kolkata');

// Base URL calculation (Dynamic support for Local XAMPP subfolder and Cloud Root domain)
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ($_SERVER['SERVER_PORT'] ?? 80) == 443
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

$protocol = $isHttps ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$scriptDir = dirname($scriptName);

// Check if running inside /bca-autopsy-lab subfolder or at root /
if (strpos($scriptName, '/bca-autopsy-lab/') !== false || strpos($scriptDir, '/bca-autopsy-lab') !== false) {
    $basePath = '/bca-autopsy-lab';
} else {
    // Running at root (e.g. Railway / Docker)
    $basePath = ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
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
