<?php
/**
 * Interactive Student Observation Worksheet
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$currentUser = current_user();
$userId = (int)$currentUser['id'];

$practicalId = (int)($_GET['id'] ?? 1);
$db = get_db();

$stmt = $db->prepare("SELECT * FROM practicals WHERE id = ? AND is_published = 1");
$stmt->execute([$practicalId]);
$practical = $stmt->fetch();

if (!$practical) {
    set_flash('danger', 'Practical not found.');
    header("Location: " . url('practicals/index.php'));
    exit;
}

// Fetch or create worksheet record
$subStmt = $db->prepare("SELECT * FROM practical_submissions WHERE user_id = ? AND practical_id = ?");
$subStmt->execute([$userId, $practicalId]);
$worksheet = $subStmt->fetch();

// Handle Form Submission (Draft or Final Submit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest');

    if (!verify_csrf()) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'CSRF verification failed']);
            exit;
        }
        set_flash('danger', 'Invalid security token.');
        header("Location: " . url('practicals/worksheet.php?id=' . $practicalId));
        exit;
    }

    $caseName = trim($_POST['case_name'] ?? '');
    $evidenceSource = trim($_POST['evidence_source'] ?? '');
    $autopsyVersion = trim($_POST['autopsy_version'] ?? RECOMMENDED_AUTOPSY_VER);
    $observation1 = trim($_POST['observation_1'] ?? '');
    $observation2 = trim($_POST['observation_2'] ?? '');
    $evidenceFound = trim($_POST['evidence_found'] ?? '');
    $timestampRecord = trim($_POST['timestamp_record'] ?? '');
    $screenshotRef = trim($_POST['screenshot_ref'] ?? '');
    $conclusion = trim($_POST['conclusion'] ?? '');
    $actionStatus = ($_POST['action_status'] ?? 'draft') === 'submitted' ? 'submitted' : 'draft';

    $submittedAt = ($actionStatus === 'submitted') ? date('Y-m-d H:i:s') : ($worksheet['submitted_at'] ?? null);

    $upsert = $db->prepare("
        INSERT INTO practical_submissions (
            user_id, practical_id, case_name, evidence_source, autopsy_version,
            observation_1, observation_2, evidence_found, timestamp_record,
            screenshot_ref, conclusion, status, submitted_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
            case_name = VALUES(case_name),
            evidence_source = VALUES(evidence_source),
            autopsy_version = VALUES(autopsy_version),
            observation_1 = VALUES(observation_1),
            observation_2 = VALUES(observation_2),
            evidence_found = VALUES(evidence_found),
            timestamp_record = VALUES(timestamp_record),
            screenshot_ref = VALUES(screenshot_ref),
            conclusion = VALUES(conclusion),
            status = VALUES(status),
            submitted_at = VALUES(submitted_at),
            updated_at = NOW()
    ");

    $upsert->execute([
        $userId, $practicalId, $caseName, $evidenceSource, $autopsyVersion,
        $observation1, $observation2, $evidenceFound, $timestampRecord,
        $screenshotRef, $conclusion, $actionStatus, $submittedAt
    ]);

    log_user_activity($userId, 'worksheet_update', "Updated Worksheet for Practical {$practical['practical_number']} (Status: {$actionStatus})");

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'status' => $actionStatus]);
        exit;
    }

    if ($actionStatus === 'submitted') {
        set_flash('success', "Practical #{$practical['practical_number']} worksheet submitted successfully for evaluation!");
    } else {
        set_flash('info', 'Worksheet draft saved.');
    }

    header("Location: " . url('practicals/worksheet.php?id=' . $practicalId));
    exit;
}

$pageTitle = "Observation Worksheet — Practical " . $practical['practical_number'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4 my-2 report-print-container">
    <!-- Breadcrumbs (Hidden in Print) -->
    <nav aria-label="breadcrumb" class="mb-3 no-print">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= url('practicals/index.php') ?>">Practical Labs</a></li>
            <li class="breadcrumb-item"><a href="<?= url('practicals/view.php?id=' . $practical['id']) ?>">Practical <?= $practical['practical_number'] ?></a></li>
            <li class="breadcrumb-item active" aria-current="page">Worksheet</li>
        </ol>
    </nav>

    <?= display_alerts() ?>

    <!-- Printable Header (Visible during Print / Screen) -->
    <div class="report-header text-center mb-4">
        <div class="d-inline-flex align-items-center gap-2 mb-1">
            <i class="fa-solid fa-shield-halved text-primary fs-3"></i>
            <span class="report-title fs-4 fw-bold"><?= SITE_NAME ?></span>
        </div>
        <div class="report-subtitle text-secondary small">
            Department of Computer Applications • Digital Forensics Laboratory Observation Worksheet
        </div>
    </div>

    <!-- Worksheet Card -->
    <div class="cyber-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-3 mb-4 border-bottom">
            <div>
                <span class="badge bg-primary font-mono fw-bold px-3 py-1 mb-2">
                    Observation Worksheet: Practical <?= $practical['practical_number'] ?>
                </span>
                <h4 class="fw-bold mb-0"><?= e($practical['title']) ?></h4>
            </div>
            <div class="d-flex align-items-center gap-2 no-print">
                <button type="button" class="btn btn-outline-secondary btn-sm btn-print-report">
                    <i class="fa-solid fa-print me-1"></i> Print Worksheet
                </button>
                <a href="<?= url('practicals/view.php?id=' . $practical['id']) ?>" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-book-open me-1"></i> Lab Guide
                </a>
            </div>
        </div>

        <?php if (!empty($worksheet['faculty_remarks'])): ?>
            <div class="alert alert-info border p-3 mb-4" role="alert">
                <div class="fw-bold mb-1"><i class="fa-solid fa-chalkboard-user me-2"></i> Faculty Feedback:</div>
                <div><?= nl2br(e($worksheet['faculty_remarks'])) ?></div>
                <?php if (!empty($worksheet['grade'])): ?>
                    <div class="mt-2 font-mono"><strong>Grade / Score:</strong> <?= e($worksheet['grade']) ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form id="practical-worksheet-form" method="POST" action="<?= url('practicals/worksheet.php?id=' . $practicalId) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action_status" value="submitted">

            <!-- Student & Case Metadata Section -->
            <div class="p-3 rounded bg-secondary-subtle mb-4 border">
                <h6 class="fw-bold text-primary mb-3 small text-uppercase" style="letter-spacing: 0.5px;">
                    <i class="fa-solid fa-id-card me-2"></i> Examiner &amp; Case Identification
                </h6>
                <div class="row g-3">
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label small fw-semibold">Student Examiner Name</label>
                        <input type="text" class="form-control form-control-sm" value="<?= e($currentUser['name']) ?>" readonly>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label small fw-semibold">Roll Number / ID</label>
                        <input type="text" class="form-control form-control-sm font-mono" value="<?= e($currentUser['roll_no']) ?>" readonly>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label small fw-semibold">Class / Semester</label>
                        <input type="text" class="form-control form-control-sm" value="<?= e($currentUser['class_semester']) ?>" readonly>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label small fw-semibold">Autopsy Case Name *</label>
                        <input type="text" name="case_name" class="form-control form-control-sm font-mono" placeholder="e.g. BCA_Case_Practical_<?= $practical['practical_number'] ?>" required value="<?= e($worksheet['case_name'] ?? 'BCA_Case_P0' . $practical['practical_number']) ?>">
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label small fw-semibold">Evidence Source Container *</label>
                        <input type="text" name="evidence_source" class="form-control form-control-sm" placeholder="e.g. lab_evidence_01.raw" required value="<?= e($worksheet['evidence_source'] ?? $practical['dataset_required']) ?>">
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label small fw-semibold">Autopsy Version Used</label>
                        <input type="text" name="autopsy_version" class="form-control form-control-sm font-mono" value="<?= e($worksheet['autopsy_version'] ?? RECOMMENDED_AUTOPSY_VER) ?>">
                    </div>
                </div>
            </div>

            <!-- Observations Section -->
            <div class="mb-4">
                <h6 class="fw-bold text-success mb-3 small text-uppercase" style="letter-spacing: 0.5px;">
                    <i class="fa-solid fa-table-list me-2"></i> Structured Observation Log
                </h6>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Observation 1: Initial Findings &amp; UI Status *</label>
                    <textarea name="observation_1" class="form-control" rows="3" placeholder="Describe the initial data source state, partition structures, or ingest module outputs..." required><?= e($worksheet['observation_1'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Observation 2: Artifact Details &amp; Analysis *</label>
                    <textarea name="observation_2" class="form-control" rows="3" placeholder="Document specific file paths, deleted file status, browser URLs, or keyword matches discovered..." required><?= e($worksheet['observation_2'] ?? '') ?></textarea>
                </div>
            </div>

            <!-- Evidence Matrix Section -->
            <div class="p-3 rounded bg-secondary-subtle mb-4 border">
                <h6 class="fw-bold text-info mb-3 small text-uppercase" style="letter-spacing: 0.5px;">
                    <i class="fa-solid fa-fingerprint me-2"></i> Evidence Item Identification
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Identified Evidence / File Name *</label>
                        <input type="text" name="evidence_found" class="form-control form-control-sm" placeholder="e.g. confidential_salaries.zip or Web History record" required value="<?= e($worksheet['evidence_found'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Timestamp Recorded (UTC / Local) *</label>
                        <input type="text" name="timestamp_record" class="form-control form-control-sm font-mono" placeholder="e.g. 2026-08-15 09:14:02 UTC" required value="<?= e($worksheet['timestamp_record'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Screenshot / Exhibit Reference</label>
                        <input type="text" name="screenshot_ref" class="form-control form-control-sm" placeholder="e.g. Figure P0<?= $practical['practical_number'] ?>-01 (Autopsy Tree View)" value="<?= e($worksheet['screenshot_ref'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Conclusion Section -->
            <div class="mb-4">
                <label class="form-label small fw-semibold">Forensic Conclusion &amp; Inferences *</label>
                <textarea name="conclusion" class="form-control" rows="3" placeholder="Summarize your objective findings strictly supported by the evidence..." required><?= e($worksheet['conclusion'] ?? '') ?></textarea>
                <div class="form-text text-muted small">
                    Remember: Differentiate observed technical facts from inferred conclusions.
                </div>
            </div>

            <!-- Signatures for Print -->
            <div class="signature-box d-none d-print-flex">
                <div class="signature-line">
                    Student Examiner Signature
                </div>
                <div class="signature-line">
                    Faculty Evaluator (<?= e(FACULTY_NAME) ?>)
                </div>
            </div>

            <!-- Form Action Buttons (Hidden in Print) -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top no-print">
                <div id="worksheet-save-status" class="small">
                    <?php if (!empty($worksheet['updated_at'])): ?>
                        <span class="text-muted"><i class="fa-solid fa-clock-rotate-left me-1"></i> Last saved on <?= format_date($worksheet['updated_at']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btn-save-draft" class="btn btn-outline-secondary px-3">
                        <i class="fa-regular fa-floppy-disk me-1"></i> Save Draft
                    </button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="fa-solid fa-paper-plane me-2"></i> Submit Practical
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
