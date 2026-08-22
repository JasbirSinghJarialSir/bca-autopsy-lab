<?php
/**
 * Admin: Practical Worksheet Review & Grading
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Grade / Remarks Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_evaluation'])) {
    if (verify_csrf()) {
        $subId = (int)$_POST['submission_id'];
        $grade = trim($_POST['grade'] ?? 'A');
        $remarks = trim($_POST['faculty_remarks'] ?? '');

        $upd = $db->prepare("UPDATE practical_submissions SET grade = ?, faculty_remarks = ?, status = 'evaluated' WHERE id = ?");
        $upd->execute([$grade, $remarks, $subId]);
        set_flash('success', 'Worksheet evaluated and grade saved.');
    }
    header("Location: " . url('admin/worksheet-review.php'));
    exit;
}

// Fetch single worksheet for review if review_id passed
$reviewItem = null;
if (isset($_GET['review_id'])) {
    $rStmt = $db->prepare("
        SELECT ps.*, u.name as student_name, u.roll_no, u.class_semester, u.email,
               p.practical_number, p.title as practical_title, p.aim, p.expected_observations
        FROM practical_submissions ps
        JOIN users u ON ps.user_id = u.id
        JOIN practicals p ON ps.practical_id = p.id
        WHERE ps.id = ?
    ");
    $rStmt->execute([(int)$_GET['review_id']]);
    $reviewItem = $rStmt->fetch();
}

// Fetch all practical submissions
$allSubmissions = $db->query("
    SELECT ps.*, u.name as student_name, u.roll_no, p.practical_number, p.title as practical_title
    FROM practical_submissions ps
    JOIN users u ON ps.user_id = u.id
    JOIN practicals p ON ps.practical_id = p.id
    ORDER BY ps.updated_at DESC
")->fetchAll();

$pageTitle = "Worksheet Review & Evaluation — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Review Worksheets</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Student Practical Worksheets Review</h3>
            <p class="text-secondary small mb-0">Evaluate student evidence tables, observation accuracy, and assign grades</p>
        </div>
    </div>

    <?= display_alerts() ?>

    <?php if ($reviewItem): ?>
        <!-- Single Worksheet Evaluation Panel -->
        <div class="cyber-card p-4 mb-5 border-primary">
            <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                <div>
                    <span class="badge bg-primary font-mono mb-1">Practical <?= $reviewItem['practical_number'] ?></span>
                    <h4 class="fw-bold mb-0"><?= e($reviewItem['practical_title']) ?></h4>
                    <div class="text-secondary small">
                        Submitted by: <strong><?= e($reviewItem['student_name']) ?></strong> (<?= e($reviewItem['roll_no']) ?>) • <?= format_date($reviewItem['submitted_at'] ?? $reviewItem['updated_at']) ?>
                    </div>
                </div>
                <a href="<?= url('admin/worksheet-review.php') ?>" class="btn btn-outline-secondary btn-sm">
                    &larr; Back to Submissions
                </a>
            </div>

            <!-- Student Submission Data -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded bg-secondary-subtle small border">
                        <strong class="text-primary d-block mb-1">Case Name &amp; Tool:</strong>
                        <div class="font-mono mb-2">Case: <?= e($reviewItem['case_name']) ?> | <?= e($reviewItem['autopsy_version']) ?></div>

                        <strong class="text-primary d-block mb-1">Evidence Source:</strong>
                        <div class="font-mono mb-2"><?= e($reviewItem['evidence_source']) ?></div>

                        <strong class="text-primary d-block mb-1">Evidence Item &amp; Timestamp:</strong>
                        <div class="font-mono text-break"><?= e($reviewItem['evidence_found']) ?> (<?= e($reviewItem['timestamp_record']) ?>)</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="p-3 rounded bg-secondary-subtle small border">
                        <strong class="text-success d-block mb-1">Observation 1:</strong>
                        <p class="text-secondary mb-2"><?= nl2br(e($reviewItem['observation_1'])) ?></p>

                        <strong class="text-success d-block mb-1">Observation 2:</strong>
                        <p class="text-secondary mb-0"><?= nl2br(e($reviewItem['observation_2'])) ?></p>
                    </div>
                </div>
            </div>

            <div class="mb-4 p-3 rounded bg-secondary-subtle small border">
                <strong class="text-primary d-block mb-1">Student Forensic Conclusion:</strong>
                <p class="text-secondary mb-0"><?= nl2br(e($reviewItem['conclusion'])) ?></p>
            </div>

            <!-- Evaluation Form -->
            <div class="p-4 rounded border bg-card">
                <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-graduation-cap me-2"></i> Faculty Evaluation &amp; Grade</h5>
                <form method="POST" action="<?= url('admin/worksheet-review.php') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="save_evaluation" value="1">
                    <input type="hidden" name="submission_id" value="<?= $reviewItem['id'] ?>">

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Grade / Score *</label>
                            <select name="grade" class="form-select font-mono" required>
                                <option value="A+" <?= ($reviewItem['grade'] === 'A+') ? 'selected' : '' ?>>A+ (Outstanding / 100%)</option>
                                <option value="A" <?= ($reviewItem['grade'] === 'A' || empty($reviewItem['grade'])) ? 'selected' : '' ?>>A (Excellent / 90%)</option>
                                <option value="B+" <?= ($reviewItem['grade'] === 'B+') ? 'selected' : '' ?>>B+ (Very Good / 80%)</option>
                                <option value="B" <?= ($reviewItem['grade'] === 'B') ? 'selected' : '' ?>>B (Good / 70%)</option>
                                <option value="C" <?= ($reviewItem['grade'] === 'C') ? 'selected' : '' ?>>C (Satisfactory / 60%)</option>
                                <option value="Needs Revision" <?= ($reviewItem['grade'] === 'Needs Revision') ? 'selected' : '' ?>>Needs Revision</option>
                            </select>
                        </div>
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold">Faculty Remarks &amp; Feedback *</label>
                            <textarea name="faculty_remarks" class="form-control" rows="2" placeholder="e.g. Accurate artifact identification and sound evidence correlation." required><?= e($reviewItem['faculty_remarks'] ?? 'Good observation and sound technical reasoning.') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success px-4">
                        <i class="fa-solid fa-check me-1"></i> Submit Evaluation
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Submissions Table -->
    <div class="cyber-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Roll Number</th>
                        <th>Lab #</th>
                        <th>Status</th>
                        <th>Submitted At</th>
                        <th>Grade</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($allSubmissions)): ?>
                        <?php foreach ($allSubmissions as $sub): ?>
                            <tr>
                                <td><strong><?= e($sub['student_name']) ?></strong></td>
                                <td class="font-mono text-muted"><?= e($sub['roll_no']) ?></td>
                                <td class="font-mono">Practical <?= $sub['practical_number'] ?></td>
                                <td>
                                    <?php if ($sub['status'] === 'evaluated'): ?>
                                        <span class="badge bg-success-subtle text-success">Evaluated</span>
                                    <?php elseif ($sub['status'] === 'submitted'): ?>
                                        <span class="badge bg-primary-subtle text-primary">Pending Review</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary-subtle text-muted">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small text-muted font-mono"><?= format_date($sub['updated_at'], 'd M, h:i A') ?></td>
                                <td>
                                    <?php if (!empty($sub['grade'])): ?>
                                        <span class="badge bg-success font-mono"><?= e($sub['grade']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="<?= url('admin/worksheet-review.php?review_id=' . $sub['id']) ?>" class="btn btn-xs btn-outline-primary py-1 px-2">
                                        <i class="fa-solid fa-file-signature me-1"></i> Review
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No student worksheets submitted yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
