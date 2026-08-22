<?php
/**
 * Student Practical Submissions & Feedback Tracker
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$currentUser = current_user();
$userId = (int)$currentUser['id'];
$db = get_db();

// Fetch all 10 practicals along with student submissions
$practicalsStmt = $db->query("SELECT * FROM practicals WHERE is_published = 1 ORDER BY practical_number ASC");
$allPracticals = $practicalsStmt->fetchAll();

$subsStmt = $db->prepare("SELECT * FROM practical_submissions WHERE user_id = ?");
$subsStmt->execute([$userId]);
$userSubmissions = [];
while ($row = $subsStmt->fetch()) {
    $userSubmissions[$row['practical_id']] = $row;
}

$pageTitle = "My Practical Worksheets & Submissions";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= url('student/dashboard.php') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Worksheets &amp; Submissions</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Practical Observation Worksheets</h3>
            <p class="text-secondary small mb-0">Track your completed forensic worksheets, draft saves, and faculty feedback</p>
        </div>
        <div>
            <a href="<?= url('student/report.php') ?>" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-file-invoice me-1"></i> Print Formal Practical Report
            </a>
        </div>
    </div>

    <?= display_alerts() ?>

    <div class="cyber-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th style="width: 100px;">Lab #</th>
                        <th>Practical Experiment Title</th>
                        <th>Status</th>
                        <th>Case Name</th>
                        <th>Last Updated</th>
                        <th>Faculty Grade</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allPracticals as $p): 
                        $sub = $userSubmissions[$p['id']] ?? null;
                        $status = $sub['status'] ?? 'not_started';
                    ?>
                        <tr>
                            <td class="font-mono fw-bold">P<?= $p['practical_number'] ?></td>
                            <td>
                                <a href="<?= url('practicals/view.php?id=' . $p['id']) ?>" class="fw-semibold text-primary">
                                    <?= e($p['title']) ?>
                                </a>
                            </td>
                            <td>
                                <?php if ($status === 'evaluated'): ?>
                                    <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-check-double me-1"></i> Evaluated</span>
                                <?php elseif ($status === 'submitted'): ?>
                                    <span class="badge bg-primary-subtle text-primary"><i class="fa-solid fa-paper-plane me-1"></i> Submitted</span>
                                <?php elseif ($status === 'draft'): ?>
                                    <span class="badge bg-warning-subtle text-warning"><i class="fa-solid fa-file-pen me-1"></i> Draft Saved</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-muted">Not Started</span>
                                <?php endif; ?>
                            </td>
                            <td class="font-mono small text-secondary">
                                <?= e($sub['case_name'] ?? '—') ?>
                            </td>
                            <td class="small text-muted font-mono">
                                <?= !empty($sub['updated_at']) ? format_date($sub['updated_at'], 'd M, h:i A') : '—' ?>
                            </td>
                            <td>
                                <?php if (!empty($sub['grade'])): ?>
                                    <span class="badge bg-success font-mono"><?= e($sub['grade']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted small">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= url('practicals/worksheet.php?id=' . $p['id']) ?>" class="btn btn-xs btn-outline-primary py-1 px-2">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit Worksheet
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
