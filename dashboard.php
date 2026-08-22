<?php
/**
 * Smart Dashboard Router
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth.php';

if (!is_logged_in()) {
    header("Location: " . url('login.php'));
    exit;
}

if (is_admin()) {
    header("Location: " . url('admin/index.php'));
} else {
    header("Location: " . url('student/dashboard.php'));
}
exit;
