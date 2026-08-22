<?php
/**
 * Practical Labs Directory (10 Hands-On Forensics Practicals)
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$userId = current_user_id();
$db = get_db();

// Fetch all 10 practicals
$practicals = $db->query("SELECT * FROM practicals WHERE is_published = 1 ORDER BY practical_number ASC")->fetchAll();

// Fetch user submissions
$userSubmissions = [];
if ($userId) {
    $subStmt = $db->prepare("SELECT practical_id, status, grade, updated_at FROM practical_submissions WHERE user_id = ?");
    $subStmt->execute([$userId]);
    while ($row = $subStmt->fetch()) {
        $userSubmissions[$row['practical_id']] = $row;
    }
}

$pageTitle = "10 Practical Labs — BCA Digital Forensics";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Header Banner -->
    <div class="text-center max-w-800 mx-auto mb-5">
        <span class="badge-cyber emerald mb-2"><i class="fa-solid fa-flask"></i> Laboratory Curriculum</span>
        <h1 class="fw-bold">10 Practical Forensic Investigations</h1>
        <p class="text-secondary small">
            Standard university syllabus practical experiments with step-by-step procedures, expected observations, viva voce questions, and interactive student worksheets.
        </p>
    </div>

    <?= display_alerts() ?>

    <!-- Practicals Grid -->
    <div class="row g-4">
        <?php foreach ($practicals as $p): 
            $submission = $userSubmissions[$p['id']] ?? null;
            $status = $submission['status'] ?? 'not_started';
        ?>
            <div class="col-lg-6">
                <div class="cyber-card h-100 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge bg-primary-subtle text-primary font-mono fw-bold px-3 py-1">
                                Practical <?= $p['practical_number'] ?>
                            </span>
                            <div>
                                <?php if ($status === 'submitted' || $status === 'evaluated'): ?>
                                    <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-circle-check me-1"></i> Submitted</span>
                                <?php elseif ($status === 'draft'): ?>
                                    <span class="badge bg-warning-subtle text-warning"><i class="fa-solid fa-file-pen me-1"></i> Draft Saved</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-muted">Not Started</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-2">
                            <a href="<?= url('practicals/view.php?id=' . $p['id']) ?>"><?= e($p['title']) ?></a>
                        </h5>

                        <p class="text-secondary small mb-3">
                            <strong>Aim:</strong> <?= e($p['aim']) ?>
                        </p>

                        <div class="p-2 rounded bg-secondary-subtle small mb-3 border">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="fa-solid fa-laptop-code text-muted"></i>
                                <span class="text-secondary"><strong>Software:</strong> <?= e($p['software_required']) ?></span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-database text-muted"></i>
                                <span class="text-secondary"><strong>Evidence Dataset:</strong> <?= e($p['dataset_required']) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 pt-3 border-top">
                        <a href="<?= url('practicals/view.php?id=' . $p['id']) ?>" class="btn btn-sm btn-outline-primary flex-grow-1">
                            <i class="fa-solid fa-book-open me-1"></i> View Lab Guide
                        </a>
                        <a href="<?= url('practicals/worksheet.php?id=' . $p['id']) ?>" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="fa-solid fa-clipboard-list me-1"></i> Worksheet
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
