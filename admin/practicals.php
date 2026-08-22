<?php
/**
 * Admin: Practical Labs Management
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('danger', 'Security token invalid.');
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $pracNum = (int)$_POST['practical_number'];
        $title = trim($_POST['title'] ?? '');
        $aim = trim($_POST['aim'] ?? '');
        $learningOutcomes = trim($_POST['learning_outcomes'] ?? '');
        $prerequisites = trim($_POST['prerequisites'] ?? '');
        $software = trim($_POST['software_required'] ?? 'Autopsy 4.3.0');
        $dataset = trim($_POST['dataset_required'] ?? 'lab_evidence_01.raw');
        $theory = trim($_POST['background_theory'] ?? '');
        $procedure = trim($_POST['procedure_steps'] ?? '');
        $observations = trim($_POST['expected_observations'] ?? '');
        $precautions = trim($_POST['precautions'] ?? '');

        // Update practical
        $upd = $db->prepare("
            UPDATE practicals SET
                practical_number = ?, title = ?, aim = ?, learning_outcomes = ?,
                prerequisites = ?, software_required = ?, dataset_required = ?,
                background_theory = ?, procedure_steps = ?, expected_observations = ?, precautions = ?
            WHERE id = ?
        ");
        $upd->execute([
            $pracNum, $title, $aim, $learningOutcomes,
            $prerequisites, $software, $dataset,
            $theory, $procedure, $observations, $precautions, $id
        ]);
        set_flash('success', "Practical #{$pracNum} updated successfully.");
    }
    header("Location: " . url('admin/practicals.php'));
    exit;
}

$editPrac = null;
if (isset($_GET['edit_id'])) {
    $eStmt = $db->prepare("SELECT * FROM practicals WHERE id = ?");
    $eStmt->execute([(int)$_GET['edit_id']]);
    $editPrac = $eStmt->fetch();
}

$practicals = $db->query("SELECT * FROM practicals ORDER BY practical_number ASC")->fetchAll();

$pageTitle = "Manage Practical Labs — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Manage Practicals</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Practical Laboratory Management</h3>
            <p class="text-secondary small mb-0">Review and edit the 10 university syllabus forensic practical experiments</p>
        </div>
    </div>

    <?= display_alerts() ?>

    <!-- Practicals Table -->
    <div class="cyber-card p-0 overflow-hidden mb-5">
        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">Lab #</th>
                        <th>Practical Experiment Title</th>
                        <th>Software Required</th>
                        <th>Evidence Container</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($practicals as $p): ?>
                        <tr>
                            <td class="font-mono fw-bold">P <?= $p['practical_number'] ?></td>
                            <td>
                                <a href="<?= url('practicals/view.php?id=' . $p['id']) ?>" target="_blank" class="fw-semibold text-primary">
                                    <?= e($p['title']) ?> <i class="fa-solid fa-arrow-up-right-from-square fs-xs ms-1"></i>
                                </a>
                            </td>
                            <td class="small font-mono text-muted"><?= e($p['software_required']) ?></td>
                            <td class="small font-mono text-muted"><?= e($p['dataset_required']) ?></td>
                            <td class="text-end">
                                <a href="<?= url('admin/practicals.php?edit_id=' . $p['id'] . '#editor') ?>" class="btn btn-xs btn-outline-primary py-1 px-2">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Practical Editor Form (if editing) -->
    <?php if ($editPrac): ?>
        <div class="cyber-card p-4 border-primary" id="editor">
            <h4 class="fw-bold mb-3 text-primary">
                <i class="fa-solid fa-pen-to-square me-2"></i> Edit Practical #<?= $editPrac['practical_number'] ?>: <?= e($editPrac['title']) ?>
            </h4>

            <form method="POST" action="<?= url('admin/practicals.php') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= $editPrac['id'] ?>">

                <div class="row g-3 mb-3">
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Lab #</label>
                        <input type="number" name="practical_number" class="form-control font-mono" value="<?= $editPrac['practical_number'] ?>" required>
                    </div>
                    <div class="col-md-10">
                        <label class="form-label small fw-semibold">Practical Title *</label>
                        <input type="text" name="title" class="form-control" value="<?= e($editPrac['title']) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Aim of Experiment *</label>
                    <textarea name="aim" class="form-control" rows="2" required><?= e($editPrac['aim']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Learning Outcomes *</label>
                    <textarea name="learning_outcomes" class="form-control" rows="2" required><?= e($editPrac['learning_outcomes']) ?></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Prerequisites</label>
                        <input type="text" name="prerequisites" class="form-control" value="<?= e($editPrac['prerequisites']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Software Required</label>
                        <input type="text" name="software_required" class="form-control font-mono" value="<?= e($editPrac['software_required']) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Evidence Dataset</label>
                        <input type="text" name="dataset_required" class="form-control font-mono" value="<?= e($editPrac['dataset_required']) ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Background Theory *</label>
                    <textarea name="background_theory" class="form-control" rows="4" required><?= e($editPrac['background_theory']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Step-by-Step Procedure *</label>
                    <textarea name="procedure_steps" class="form-control" rows="5" required><?= e($editPrac['procedure_steps']) ?></textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Expected Observations</label>
                        <textarea name="expected_observations" class="form-control" rows="3"><?= e($editPrac['expected_observations']) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Precautions</label>
                        <textarea name="precautions" class="form-control" rows="3"><?= e($editPrac['precautions']) ?></textarea>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-save me-1"></i> Save Practical
                    </button>
                    <a href="<?= url('admin/practicals.php') ?>" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
