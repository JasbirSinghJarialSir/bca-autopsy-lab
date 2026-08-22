<?php
/**
 * Capstone 20-Question Comprehensive Final Assessment Exam
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$userId = current_user_id();
$db = get_db();

// Locate Final Assessment Quiz in database (quiz_type = 'final')
$qStmt = $db->query("SELECT * FROM quizzes WHERE quiz_type = 'final' LIMIT 1");
$quiz = $qStmt->fetch();

if (!$quiz) {
    set_flash('danger', 'Final Assessment exam not configured.');
    header("Location: " . url('quiz/index.php'));
    exit;
}

$quizId = (int)$quiz['id'];

// Redirect to standard interactive player
header("Location: " . url('quiz/take.php?id=' . $quizId));
exit;
