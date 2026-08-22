<?php
/**
 * Authentication and Session Management
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

function is_logged_in(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function current_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    static $user = null;
    if ($user === null) {
        $db = get_db();
        $stmt = $db->prepare("SELECT id, name, roll_no, email, class_semester, role, avatar, created_at FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
        if (!$user) {
            // User was deleted from DB
            logout_user();
        }
    }
    return $user;
}

function current_user_id(): ?int {
    return $_SESSION['user_id'] ?? null;
}

function is_admin(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login(string $redirect_to = ''): void {
    if (!is_logged_in()) {
        $target = $redirect_to ?: $_SERVER['REQUEST_URI'] ?? url('login.php');
        $_SESSION['flash_warning'] = 'Please log in to access this section.';
        $_SESSION['redirect_after_login'] = $target;
        header("Location: " . url('login.php'));
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (!is_admin()) {
        $_SESSION['flash_danger'] = 'Access denied. Administrator privileges are required.';
        header("Location: " . url('dashboard.php'));
        exit;
    }
}

function login_user(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_roll_no'] = $user['roll_no'];

    // Update last login
    $db = get_db();
    $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);

    // Log activity
    log_user_activity((int)$user['id'], 'login', 'User logged in successfully.');
}

function logout_user(): void {
    if (isset($_SESSION['user_id'])) {
        log_user_activity((int)$_SESSION['user_id'], 'logout', 'User logged out.');
    }
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}
