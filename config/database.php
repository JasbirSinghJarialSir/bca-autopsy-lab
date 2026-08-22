<?php
/**
 * Database Connection Configuration
 * Uses PDO for secure, prepared SQL query execution.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'bca_autopsy_lab');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function get_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // In development or demo, show clean error message without leaking sensitive internal credentials
            die("<div style='font-family:sans-serif;padding:30px;max-width:600px;margin:50px auto;border:1px solid #ef4444;border-radius:8px;background:#fef2f2;color:#991b1b;'>" .
                "<h3 style='margin-top:0;'>Database Connection Error</h3>" .
                "<p>Unable to connect to MySQL database <code>" . DB_NAME . "</code>.</p>" .
                "<p>Please ensure XAMPP MySQL is running and the database has been imported.</p>" .
                "<p><small>Error details: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</small></p>" .
                "</div>");
        }
    }
    return $pdo;
}
