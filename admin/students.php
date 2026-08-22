<?php
/**
 * Admin: Student Roster & Learning Analytics
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Password Reset by Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    if (verify_csrf()) {
        $studentId = (int)$_POST['student_id'];
        $newPass = $_POST['new_pass'] ?? 'Student@12345';
        $hash = password_hash($newPass, PASSWORD_DEFAULT);
        $db->prepare("UPDATE users SET password_hash = ? WHERE id = ? AND role = 'student'")->execute([$hash, $studentId]);
        set_flash('success', 'Student password reset successfully to default.');
    }
    header("Location: " . url('admin/students.php'));
    exit;
}

// Fetch all students
$students = $db->query("
    SELECT u.*,
           (SELECT COUNT(*) FROM session_progress WHERE user_id = u.id AND is_completed = 1) as completed_sessions,
           (SELECT COUNT(*) FROM practical_submissions WHERE user_id = u.id AND status IN ('submitted', 'evaluated')) as completed_practicals,
           (SELECT AVG(percentage) FROM quiz_attempts WHERE user_id = u.id) as avg_quiz_score,
           (SELECT COUNT(*) FROM user_badges WHERE user_id = u.id) as badges_count
    FROM users u
    WHERE u.role = 'student'
    ORDER BY u.created_at DESC
")->fetchAll();

$pageTitle = "Student Roster & Progress — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Student Roster</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Enrolled Students &amp; Progress Roster</h3>
            <p class="text-secondary small mb-0">Monitor student progress across sessions, practical worksheets, and quizzes</p>
        </div>
        <div>
            <span class="badge bg-primary fs-6 px-3 py-2">
                <i class="fa-solid fa-users me-1"></i> <?= count($students) ?> Total Students
            </span>
        </div>
    </div>

    <?= display_alerts() ?>

    <!-- Students Table -->
    <div class="cyber-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th>Student Name &amp; ID</th>
                        <th>Class / Semester</th>
                        <th>Sessions Done</th>
                        <th>Practicals Done</th>
                        <th>Avg Quiz Score</th>
                        <th>Badges</th>
                        <th>Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($students)): ?>
                        <?php foreach ($students as $st): 
                            $sessionRatio = "{$st['completed_sessions']} / 20";
                            $pracRatio = "{$st['completed_practicals']} / 10";
                            $avgScore = $st['avg_quiz_score'] !== null ? round((float)$st['avg_quiz_score'], 1) . '%' : 'N/A';
                        ?>
                            <tr>
                                <td>
                                    <strong><?= e($st['name']) ?></strong><br>
                                    <small class="font-mono text-muted"><?= e($st['roll_no'] ?: 'NO-ID') ?> • <?= e($st['email']) ?></small>
                                </td>
                                <td class="small text-secondary"><?= e($st['class_semester']) ?></td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-primary font-mono"><?= $sessionRatio ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-success font-mono"><?= $pracRatio ?></span>
                                </td>
                                <td class="font-mono"><?= $avgScore ?></td>
                                <td><span class="badge bg-purple-subtle text-purple"><i class="fa-solid fa-award me-1"></i><?= $st['badges_count'] ?></span></td>
                                <td class="small text-muted font-mono"><?= format_date($st['created_at'], 'd M Y') ?></td>
                                <td class="text-end">
                                    <form method="POST" action="<?= url('admin/students.php') ?>" class="d-inline" onsubmit="return confirm('Reset password for <?= e($st['name']) ?> to Student@12345?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="reset_password" value="1">
                                        <input type="hidden" name="student_id" value="<?= $st['id'] ?>">
                                        <button type="submit" class="btn btn-xs btn-outline-warning py-1 px-2" title="Reset Password to default">
                                            <i class="fa-solid fa-key me-1"></i> Reset Pass
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No students registered yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
