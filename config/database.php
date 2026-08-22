<?php
/**
 * Database Connection Configuration
 * Supports Local XAMPP, InfinityFree / cPanel Hosting, and Cloud Containers (Railway, Render)
 */

// ===================================================================
// INFINITYFREE / TRADITIONAL CPANEL OVERRIDE (Optional)
// If hosting on InfinityFree, enter your 4 credentials below.
// (Leave blank if running on Local XAMPP or using Environment Variables)
// ===================================================================
define('INFINITYFREE_DB_HOST', ''); // e.g. sql100.infinityfree.com
define('INFINITYFREE_DB_NAME', ''); // e.g. if0_12345678_bca_autopsy_lab
define('INFINITYFREE_DB_USER', ''); // e.g. if0_12345678
define('INFINITYFREE_DB_PASS', ''); // e.g. your_account_password

function get_db(): PDO {
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    // 1. Check if InfinityFree / Manual constants are configured
    if (!empty(INFINITYFREE_DB_HOST) && !empty(INFINITYFREE_DB_NAME) && !empty(INFINITYFREE_DB_USER)) {
        $host = INFINITYFREE_DB_HOST;
        $port = 3306;
        $user = INFINITYFREE_DB_USER;
        $pass = INFINITYFREE_DB_PASS;
        $dbname = INFINITYFREE_DB_NAME;
    } else {
        // 2. Check for standard DATABASE_URL / MYSQL_URL connection string
        $dbUrl = getenv('MYSQL_URL') ?: getenv('DATABASE_URL');
        if ($dbUrl) {
            $parsed = parse_url($dbUrl);
            $host = $parsed['host'] ?? 'localhost';
            $port = $parsed['port'] ?? 3306;
            $user = $parsed['user'] ?? 'root';
            $pass = $parsed['pass'] ?? '';
            $dbname = ltrim($parsed['path'] ?? 'bca_autopsy_lab', '/');
        } else {
            // 3. Check individual environment variables or fallback to Local XAMPP
            $host = getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: 'localhost';
            $port = getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: 3306;
            $user = getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'root';
            $pass = getenv('MYSQLPASSWORD') ?: getenv('DB_PASS') ?: getenv('DB_PASSWORD') ?: '';
            $dbname = getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'bca_autopsy_lab';
        }
    }

    $charset = 'utf8mb4';
    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (PDOException $e) {
        // If database does not exist on fresh MySQL instance, attempt to create it
        if ($e->getCode() == 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
            try {
                $rootDsn = "mysql:host={$host};port={$port};charset={$charset}";
                $tempPdo = new PDO($rootDsn, $user, $pass, $options);
                $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $pdo = new PDO($dsn, $user, $pass, $options);
            } catch (Exception $ex) {
                die_with_db_error($dbname, $host, $e->getMessage());
            }
        } else {
            die_with_db_error($dbname, $host, $e->getMessage());
        }
    }

    // Auto-migrate tables on first cloud boot if tables are missing
    ensure_schema_initialized($pdo);

    return $pdo;
}

function ensure_schema_initialized(PDO $pdo): void {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'modules'");
        if (!$stmt->fetch()) {
            $sqlFile = __DIR__ . '/../database/database.sql';
            if (file_exists($sqlFile)) {
                $sql = file_get_contents($sqlFile);
                // Strip CREATE DATABASE / USE statements for cloud managed DBs
                $sql = preg_replace('/CREATE DATABASE[^;]+;/i', '', $sql);
                $sql = preg_replace('/USE `?[a-zA-Z0-9_]+`?;/i', '', $sql);
                $pdo->exec($sql);
            }
        }
    } catch (Exception $e) {
        // If table check fails, continue
    }
}

function die_with_db_error(string $dbname, string $host, string $msg): void {
    die("<div style='font-family:sans-serif;padding:30px;max-width:650px;margin:50px auto;border:1px solid #ef4444;border-radius:8px;background:#fef2f2;color:#991b1b;line-height:1.5;'>" .
        "<h3 style='margin-top:0;'>Database Connection Failed</h3>" .
        "<p>Unable to connect to MySQL database <code>" . htmlspecialchars($dbname, ENT_QUOTES, 'UTF-8') . "</code> at host <code>" . htmlspecialchars($host, ENT_QUOTES, 'UTF-8') . "</code>.</p>" .
        "<p><strong>On Localhost:</strong> Ensure XAMPP MySQL is started.</p>" .
        "<p><strong>On InfinityFree:</strong> Open <code>config/database.php</code> and set your MySQL Host, Database Name, User, and Password from your InfinityFree control panel.</p>" .
        "<p><small>Technical details: " . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . "</small></p>" .
        "</div>");
}
