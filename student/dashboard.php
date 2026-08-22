<?php
/**
 * Student Dashboard — BCA Forensics LMS
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$currentUser = current_user();
$userId = (int)$currentUser['id'];
$db = get_db();

// Calculate live progress metrics
$progress = get_student_progress($userId);
$nextSession = get_next_recommended_session($userId);

// Fetch recent user activities
$actStmt = $db->prepare("SELECT * FROM activities WHERE user_id = ? ORDER BY created_at DESC LIMIT 6");
$actStmt->execute([$userId]);
$activities = $actStmt->fetchAll();

// Fetch all badges and user unlock status
$badges = $db->query("
    SELECT b.*, ub.earned_at
    FROM badges b
    LEFT JOIN user_badges ub ON b.id = ub.badge_id AND ub.user_id = {$userId}
    ORDER BY b.id ASC
")->fetchAll();

// Fetch Quiz History for Chart.js
$quizHistStmt = $db->prepare("
    SELECT q.title, qa.percentage, qa.attempted_at
    FROM quiz_attempts qa
    JOIN quizzes q ON qa.quiz_id = q.id
    WHERE qa.user_id = ?
    ORDER BY qa.attempted_at ASC
    LIMIT 8
");
$quizHistStmt->execute([$userId]);
$quizHistory = $quizHistStmt->fetchAll();

$chartLabels = [];
$chartData = [];
foreach ($quizHistory as $qh) {
    $chartLabels[] = substr($qh['title'], 0, 15) . '...';
    $chartData[] = (float)$qh['percentage'];
}

$pageTitle = "Student Dashboard — " . $currentUser['name'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Welcome Header Banner -->
    <div class="cyber-card p-4 p-md-5 mb-4 border-primary" style="background: radial-gradient(circle at top right, rgba(2, 132, 199, 0.12), transparent 70%), var(--bg-card);">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary font-mono">BCA Forensic Scholar</span>
                    <span class="badge bg-secondary-subtle text-secondary"><?= e($currentUser['class_semester']) ?></span>
                </div>
                <h2 class="fw-bold mb-2">Welcome back, <?= e($currentUser['name']) ?>!</h2>
                <p class="text-secondary small mb-3">
                    Your digital investigation workspace is active. You have completed <strong><?= $progress['completed_sessions'] ?> of <?= $progress['total_sessions'] ?></strong> sessions and <strong><?= $progress['completed_practicals'] ?> of <?= $progress['total_practicals'] ?></strong> practical labs.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    <?php if ($nextSession): ?>
                        <a href="<?= url('modules/session.php?id=' . $nextSession['id']) ?>" class="btn btn-primary px-4">
                            <i class="fa-solid fa-play me-2"></i> Continue: Session <?= e($nextSession['session_code']) ?>
                        </a>
                    <?php else: ?>
                        <a href="<?= url('quiz/final-assessment.php') ?>" class="btn btn-danger px-4">
                            <i class="fa-solid fa-award me-2"></i> Take Final Assessment Exam
                        </a>
                    <?php endif; ?>
                    <a href="<?= url('student/report.php') ?>" class="btn btn-outline-secondary cyber-card px-3">
                        <i class="fa-solid fa-file-invoice me-1"></i> Generate Practical Report
                    </a>
                </div>
            </div>

            <!-- Circular Progress Indicator Card -->
            <div class="col-lg-4 text-center">
                <div class="p-3 rounded bg-secondary-subtle border d-inline-block shadow-sm">
                    <div class="fs-1 fw-bold text-primary font-mono"><?= $progress['overall_percent'] ?>%</div>
                    <div class="text-uppercase text-muted fw-bold small mb-2" style="font-size: 0.75rem;">Overall Course Completion</div>
                    <div class="progress-cyber" style="width: 180px; height: 8px;">
                        <div class="progress-cyber-bar" style="width: <?= $progress['overall_percent'] ?>%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= display_alerts() ?>

    <!-- 4 Stats Cards Grid -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon cyan">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <div class="stat-value"><?= $progress['completed_sessions'] ?> / <?= $progress['total_sessions'] ?></div>
                    <div class="stat-label">Sessions Completed</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon emerald">
                    <i class="fa-solid fa-flask"></i>
                </div>
                <div>
                    <div class="stat-value"><?= $progress['completed_practicals'] ?> / <?= $progress['total_practicals'] ?></div>
                    <div class="stat-label">Practicals Done</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div>
                    <div class="stat-value"><?= $progress['avg_quiz_score'] ?>%</div>
                    <div class="stat-label">Average Quiz Score</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon amber">
                    <i class="fa-solid fa-fire"></i>
                </div>
                <div>
                    <div class="stat-value"><?= $progress['learning_streak'] ?> Days</div>
                    <div class="stat-label">Learning Streak</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Row: Performance Analytics & Badge Shelf -->
    <div class="row g-4 mb-5">
        <!-- Performance Trends Chart -->
        <div class="col-lg-7">
            <div class="cyber-card p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="fa-solid fa-chart-simple me-2"></i> Quiz Performance Analytics
                    </h5>
                    <span class="badge bg-secondary-subtle text-muted">Recent Attempts</span>
                </div>

                <?php if (!empty($chartData)): ?>
                    <div style="height: 250px;">
                        <canvas id="quizPerformanceChart"></canvas>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-chart-line fs-1 mb-2"></i>
                        <p class="small mb-0">No quiz attempts yet. Complete a module quiz to view performance trends.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Activities Feed -->
        <div class="col-lg-5">
            <div class="cyber-card p-4 h-100">
                <h5 class="fw-bold mb-3 text-info">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i> Recent Laboratory Activity
                </h5>

                <?php if (!empty($activities)): ?>
                    <div class="list-group list-group-flush small">
                        <?php foreach ($activities as $act): ?>
                            <div class="list-group-item px-0 py-2 bg-transparent border-secondary-subtle text-secondary">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-secondary-subtle text-secondary font-mono text-uppercase" style="font-size: 0.65rem;">
                                        <?= e(str_replace('_', ' ', $act['activity_type'])) ?>
                                    </span>
                                    <span class="text-muted font-mono" style="font-size: 0.7rem;">
                                        <?= format_date($act['created_at'], 'd M, h:i A') ?>
                                    </span>
                                </div>
                                <div class="text-truncate"><?= e($act['description']) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted small">No recent activity logged.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Academic Badges Shelf -->
    <div class="cyber-card p-4 mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-purple">
                <i class="fa-solid fa-award me-2"></i> Academic Forensic Badges (<?= $progress['badges_earned'] ?> / <?= $progress['total_badges'] ?> Unlocked)
            </h5>
            <span class="badge bg-purple-subtle text-purple">Milestone Achievements</span>
        </div>

        <div class="row g-3">
            <?php foreach ($badges as $b): 
                $isEarned = !empty($b['earned_at']);
            ?>
                <div class="col-md-4 col-sm-6">
                    <div class="p-3 rounded border h-100 d-flex align-items-center gap-3 <?= $isEarned ? 'bg-secondary-subtle border-primary' : 'bg-transparent text-muted opacity-50' ?>">
                        <div class="rounded-circle <?= $isEarned ? 'bg-primary text-white' : 'bg-secondary text-light' ?> d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; font-size: 1.25rem;">
                            <i class="fa-solid <?= e($b['icon']) ?>"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 <?= $isEarned ? 'text-primary' : 'text-muted' ?>"><?= e($b['name']) ?></h6>
                            <p class="mb-0 small" style="font-size: 0.75rem;"><?= e($b['description']) ?></p>
                            <?php if ($isEarned): ?>
                                <small class="text-success font-mono" style="font-size: 0.7rem;">
                                    <i class="fa-solid fa-check me-1"></i> Earned on <?= format_date($b['earned_at'], 'd M Y') ?>
                                </small>
                            <?php else: ?>
                                <small class="text-muted font-mono" style="font-size: 0.7rem;">
                                    <i class="fa-solid fa-lock me-1"></i> <?= e($b['criteria']) ?>
                                </small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php if (!empty($chartData)): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('quizPerformanceChart').getContext('2d');
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Quiz Score (%)',
                data: <?= json_encode($chartData) ?>,
                borderColor: '#0284c7',
                backgroundColor: 'rgba(2, 132, 199, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#0284c7',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        color: isDark ? '#94a3b8' : '#64748b'
                    },
                    grid: {
                        color: isDark ? '#1e293b' : '#e2e8f0'
                    }
                },
                x: {
                    ticks: {
                        color: isDark ? '#94a3b8' : '#64748b'
                    },
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
