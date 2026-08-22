<?php
/**
 * Administrator Dashboard & Control Panel
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$currentUser = current_user();
$db = get_db();

// Metrics
$totalStudents = (int)$db->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$totalSessions = (int)$db->query("SELECT COUNT(*) FROM sessions")->fetchColumn();
$totalPracticals = (int)$db->query("SELECT COUNT(*) FROM practicals")->fetchColumn();
$totalQuestions = (int)$db->query("SELECT COUNT(*) FROM quiz_questions")->fetchColumn();
$totalAttempts = (int)$db->query("SELECT COUNT(*) FROM quiz_attempts")->fetchColumn();
$totalSubmissions = (int)$db->query("SELECT COUNT(*) FROM practical_submissions WHERE status IN ('submitted', 'evaluated')")->fetchColumn();

// Recent Student Submissions
$recentSubs = $db->query("
    SELECT ps.*, u.name as student_name, u.roll_no, p.practical_number, p.title as practical_title
    FROM practical_submissions ps
    JOIN users u ON ps.user_id = u.id
    JOIN practicals p ON ps.practical_id = p.id
    WHERE ps.status IN ('submitted', 'evaluated')
    ORDER BY ps.updated_at DESC
    LIMIT 6
")->fetchAll();

// Recent Quiz Attempts
$recentQuiz = $db->query("
    SELECT qa.*, u.name as student_name, u.roll_no, q.title as quiz_title
    FROM quiz_attempts qa
    JOIN users u ON qa.user_id = u.id
    JOIN quizzes q ON qa.quiz_id = q.id
    ORDER BY qa.attempted_at DESC
    LIMIT 6
")->fetchAll();

$pageTitle = "Faculty Administrator Panel";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Admin Header -->
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-danger text-uppercase font-mono">Faculty Control Panel</span>
                <span class="badge bg-secondary-subtle text-secondary"><?= e(FACULTY_NAME) ?></span>
            </div>
            <h2 class="fw-bold mb-0">Digital Forensics LMS Administration</h2>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= url('admin/settings.php') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-gear me-1"></i> System Settings
            </a>
            <a href="<?= url('student/dashboard.php') ?>" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-user me-1"></i> Student View
            </a>
        </div>
    </div>

    <?= display_alerts() ?>

    <!-- Admin Quick Navigation Pills -->
    <div class="cyber-card p-3 mb-4 border">
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= url('admin/modules.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-book-open me-1 text-primary"></i> Modules</a>
            <a href="<?= url('admin/sessions.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-layer-group me-1 text-info"></i> Sessions</a>
            <a href="<?= url('admin/practicals.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-flask me-1 text-success"></i> Practicals</a>
            <a href="<?= url('admin/questions.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-circle-question me-1 text-purple"></i> Question Bank</a>
            <a href="<?= url('admin/students.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-users me-1 text-warning"></i> Students &amp; Roster</a>
            <a href="<?= url('admin/worksheet-review.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-clipboard-check me-1 text-danger"></i> Review Worksheets</a>
            <a href="<?= url('admin/glossary.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-book-bookmark me-1"></i> Glossary</a>
        </div>
    </div>

    <!-- Metrics Cards Row -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-lg-2">
            <div class="stat-card p-3">
                <div>
                    <div class="stat-value text-primary fs-4"><?= $totalStudents ?></div>
                    <div class="stat-label" style="font-size: 0.7rem;">Enrolled Students</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2">
            <div class="stat-card p-3">
                <div>
                    <div class="stat-value text-info fs-4"><?= $totalSessions ?></div>
                    <div class="stat-label" style="font-size: 0.7rem;">Active Sessions</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2">
            <div class="stat-card p-3">
                <div>
                    <div class="stat-value text-success fs-4"><?= $totalPracticals ?></div>
                    <div class="stat-label" style="font-size: 0.7rem;">Practical Labs</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2">
            <div class="stat-card p-3">
                <div>
                    <div class="stat-value text-purple fs-4"><?= $totalQuestions ?></div>
                    <div class="stat-label" style="font-size: 0.7rem;">Quiz Questions</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2">
            <div class="stat-card p-3">
                <div>
                    <div class="stat-value text-warning fs-4"><?= $totalAttempts ?></div>
                    <div class="stat-label" style="font-size: 0.7rem;">Quiz Attempts</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-2">
            <div class="stat-card p-3">
                <div>
                    <div class="stat-value text-danger fs-4"><?= $totalSubmissions ?></div>
                    <div class="stat-label" style="font-size: 0.7rem;">Worksheets Done</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Submissions and Quiz Activity -->
    <div class="row g-4">
        <!-- Recent Student Practical Worksheets -->
        <div class="col-lg-6">
            <div class="cyber-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="fa-solid fa-flask me-2"></i> Recent Student Worksheets
                    </h5>
                    <a href="<?= url('admin/worksheet-review.php') ?>" class="text-muted small">View All &rarr;</a>
                </div>

                <?php if (!empty($recentSubs)): ?>
                    <div class="list-group list-group-flush small">
                        <?php foreach ($recentSubs as $sub): ?>
                            <div class="list-group-item px-0 py-2 bg-transparent border-secondary-subtle d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-semibold text-primary"><?= e($sub['student_name']) ?> <span class="font-mono text-muted">(<?= e($sub['roll_no']) ?>)</span></div>
                                    <div class="text-secondary small">Practical <?= $sub['practical_number'] ?>: <?= e($sub['practical_title']) ?></div>
                                </div>
                                <div class="text-end">
                                    <?php if ($sub['status'] === 'evaluated'): ?>
                                        <span class="badge bg-success-subtle text-success">Grade: <?= e($sub['grade'] ?: 'A') ?></span>
                                    <?php else: ?>
                                        <a href="<?= url('admin/worksheet-review.php?review_id=' . $sub['id']) ?>" class="btn btn-xs btn-outline-danger py-0 px-2">Review</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small mb-0">No worksheets submitted yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Quiz Attempts -->
        <div class="col-lg-6">
            <div class="cyber-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0 text-purple">
                        <i class="fa-solid fa-circle-question me-2"></i> Recent Quiz Attempts
                    </h5>
                    <span class="badge bg-secondary-subtle text-muted">Real-Time</span>
                </div>

                <?php if (!empty($recentQuiz)): ?>
                    <div class="list-group list-group-flush small">
                        <?php foreach ($recentQuiz as $qa): ?>
                            <div class="list-group-item px-0 py-2 bg-transparent border-secondary-subtle d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="fw-semibold"><?= e($qa['student_name']) ?> <span class="font-mono text-muted">(<?= e($qa['roll_no']) ?>)</span></div>
                                    <div class="text-secondary small"><?= e($qa['quiz_title']) ?></div>
                                </div>
                                <div class="text-end font-mono">
                                    <span class="badge <?= $qa['is_passed'] ? 'bg-success' : 'bg-danger' ?>">
                                        <?= round($qa['percentage']) ?>%
                                    </span>
                                    <div class="text-muted" style="font-size: 0.65rem;"><?= format_date($qa['attempted_at'], 'd M, h:i A') ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small mb-0">No quiz attempts recorded yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
