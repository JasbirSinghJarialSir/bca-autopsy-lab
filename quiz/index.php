<?php
/**
 * Quizzes & Assessments Directory
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$userId = current_user_id();
$db = get_db();

// Fetch all published quizzes
$quizzes = $db->query("
    SELECT q.*, m.title as module_title, m.module_number,
           (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) as question_count
    FROM quizzes q
    LEFT JOIN modules m ON q.module_id = m.id
    WHERE q.is_published = 1
    ORDER BY (q.quiz_type = 'final') ASC, m.sort_order ASC, q.id ASC
")->fetchAll();

// Fetch user's latest attempts
$userAttempts = [];
if ($userId) {
    $aStmt = $db->prepare("
        SELECT qa.quiz_id, qa.score, qa.total_questions, qa.percentage, qa.is_passed, qa.attempted_at
        FROM quiz_attempts qa
        WHERE qa.user_id = ?
        ORDER BY qa.attempted_at DESC
    ");
    $aStmt->execute([$userId]);
    while ($row = $aStmt->fetch()) {
        if (!isset($userAttempts[$row['quiz_id']])) {
            $userAttempts[$row['quiz_id']] = $row;
        }
    }
}

$pageTitle = "Quizzes & Knowledge Assessments — BCA Forensics";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Header Banner -->
    <div class="text-center max-w-800 mx-auto mb-5">
        <span class="badge-cyber purple mb-2"><i class="fa-solid fa-circle-question"></i> Knowledge Check</span>
        <h1 class="fw-bold">Module Quizzes &amp; Final Assessment</h1>
        <p class="text-secondary small">
            Validate your digital forensics and Autopsy concepts through interactive MCQs with instant feedback, explanations, and remediation recommendations.
        </p>
    </div>

    <?= display_alerts() ?>

    <!-- Final Assessment Highlight Card -->
    <div class="cyber-card p-4 p-md-5 mb-5 border-danger" style="background: radial-gradient(circle at top right, rgba(239, 68, 68, 0.1), transparent 60%), var(--bg-card);">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-danger">Capstone Assessment</span>
                    <span class="badge bg-secondary-subtle text-secondary font-mono">20 High-Yield MCQs</span>
                    <span class="badge bg-secondary-subtle text-secondary font-mono">Pass Mark: 60%</span>
                </div>
                <h3 class="fw-bold mb-2">Comprehensive Final Assessment Exam</h3>
                <p class="text-secondary small mb-3">
                    A rigorous 20-question exam covering Volatility (RFC 3227), Chain of Custody, Hashing, Ingest Modules, Deleted Files, Browser Artifacts, Keyword Regex, and Timeline Reconstruction.
                </p>
                <div class="d-flex align-items-center gap-3 text-muted small">
                    <span><i class="fa-solid fa-award text-danger me-1"></i> Unlocks 'Forensic Investigator' Badge</span>
                    <span>•</span>
                    <span><i class="fa-solid fa-rotate-left text-muted me-1"></i> Unlimited Retakes</span>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end">
                <a href="<?= url('quiz/final-assessment.php') ?>" class="btn btn-danger btn-lg px-4 shadow">
                    <i class="fa-solid fa-play me-2"></i> Launch Final Exam &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Module Quizzes Grid -->
    <h4 class="fw-bold mb-4"><i class="fa-solid fa-list-check me-2 text-primary"></i> Module Quizzes</h4>
    <div class="row g-4">
        <?php foreach ($quizzes as $q): 
            if ($q['quiz_type'] === 'final') continue; // Handled in banner
            $attempt = $userAttempts[$q['id']] ?? null;
        ?>
            <div class="col-md-6 col-lg-4">
                <div class="cyber-card h-100 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-secondary-subtle text-secondary font-mono">
                                <?= e($q['module_title'] ?: 'Module Quiz') ?>
                            </span>
                            <div>
                                <?php if ($attempt): ?>
                                    <?php if ($attempt['is_passed']): ?>
                                        <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-circle-check me-1"></i> Passed (<?= round($attempt['percentage']) ?>%)</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Score: <?= round($attempt['percentage']) ?>%</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-muted">Not Attempted</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-2">
                            <a href="<?= url('quiz/take.php?id=' . $q['id']) ?>"><?= e($q['title']) ?></a>
                        </h5>

                        <div class="d-flex align-items-center gap-3 text-muted small mb-3">
                            <span><i class="fa-regular fa-circle-question me-1 text-primary"></i> <?= $q['question_count'] ?> Questions</span>
                            <span><i class="fa-regular fa-clock me-1 text-info"></i> ~<?= $q['time_limit_mins'] ?> mins</span>
                            <span><i class="fa-solid fa-check me-1 text-success"></i> <?= $q['pass_percentage'] ?>% Pass</span>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex gap-2">
                        <a href="<?= url('quiz/take.php?id=' . $q['id']) ?>" class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="fa-solid fa-play me-1"></i> <?= $attempt ? 'Retake Quiz' : 'Take Quiz' ?>
                        </a>
                        <?php if ($attempt): ?>
                            <a href="<?= url('quiz/result.php?id=' . $q['id']) ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="fa-solid fa-chart-simple"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
