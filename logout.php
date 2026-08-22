<?php
/**
 * User Logout Handler
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

logout_user();
set_flash('info', 'You have been safely logged out.');
header("Location: " . url('login.php'));
exit;
