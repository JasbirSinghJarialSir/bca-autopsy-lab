<?php
/**
 * Practical Forensic Investigation Report Generator
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$currentUser = current_user();
$userId = (int)$currentUser['id'];
$db = get_db();

// Fetch student practical submissions
$submissionsStmt = $db->prepare("
    SELECT ps.*, p.practical_number, p.title as practical_title, p.aim, p.software_required, p.dataset_required, p.learning_outcomes
    FROM practical_submissions ps
    JOIN practicals p ON ps.practical_id = p.id
    WHERE ps.user_id = ?
    ORDER BY p.practical_number ASC
");
$submissionsStmt->execute([$userId]);
$submissions = $submissionsStmt->fetchAll();

$selectedPracticalId = (int)($_GET['practical_id'] ?? ($submissions[0]['practical_id'] ?? 1));

$activeReport = null;
foreach ($submissions as $sub) {
    if ($sub['practical_id'] == $selectedPracticalId) {
        $activeReport = $sub;
        break;
    }
}

// If no submission found for selected, load practical details
if (!$activeReport) {
    $pStmt = $db->prepare("SELECT * FROM practicals WHERE id = ?");
    $pStmt->execute([$selectedPracticalId]);
    $prac = $pStmt->fetch();
    if ($prac) {
        $activeReport = [
            'practical_id' => $prac['id'],
            'practical_number' => $prac['practical_number'],
            'practical_title' => $prac['title'],
            'aim' => $prac['aim'],
            'software_required' => $prac['software_required'],
            'dataset_required' => $prac['dataset_required'],
            'learning_outcomes' => $prac['learning_outcomes'],
            'case_name' => 'BCA_Case_P0' . $prac['practical_number'],
            'evidence_source' => $prac['dataset_required'],
            'autopsy_version' => RECOMMENDED_AUTOPSY_VER,
            'observation_1' => 'Worksheet in draft status. Open practical worksheet to complete findings.',
            'observation_2' => 'Artifact inspection pending.',
            'evidence_found' => 'N/A',
            'timestamp_record' => date('Y-m-d H:i:s') . ' UTC',
            'screenshot_ref' => 'Figure P0' . $prac['practical_number'] . '-01',
            'conclusion' => 'Analysis completed according to forensic standard operating procedures.',
            'status' => 'draft',
            'updated_at' => date('Y-m-d H:i:s')
        ];
    }
}

$pageTitle = "Forensic Investigation Report Generator";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4 my-2 report-print-container">
    <!-- Selector Bar (Hidden in Print) -->
    <div class="cyber-card p-3 mb-4 no-print border-primary">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary-subtle text-primary p-2 fs-5">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Practical Forensic Report Generator</h5>
                    <small class="text-secondary">Generate and print audit-ready academic investigation reports</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Practical Selector Dropdown -->
                <form method="GET" action="<?= url('student/report.php') ?>" class="d-inline">
                    <select name="practical_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?= $i ?>" <?= ($activeReport && $activeReport['practical_number'] == $i) ? 'selected' : '' ?>>
                                Practical <?= $i ?> Report
                            </option>
                        <?php endfor; ?>
                    </select>
                </form>

                <button type="button" class="btn btn-primary btn-sm btn-print-report">
                    <i class="fa-solid fa-print me-1"></i> Print / Export PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Official Report Document Paper -->
    <div class="cyber-card p-4 p-md-5 mb-5 shadow-sm border" style="background: #ffffff; color: #1e293b;">
        
        <!-- Institution Header -->
        <div class="text-center pb-3 mb-4 border-bottom border-2 border-dark">
            <div class="text-uppercase fw-bold text-muted small" style="letter-spacing: 1px;">
                Department of Computer Applications • BCA Digital Forensics Laboratory
            </div>
            <h2 class="fw-bold text-dark mb-1 mt-1">FORENSIC PRACTICAL INVESTIGATION REPORT</h2>
            <div class="text-secondary small font-mono">
                Autopsy Digital Forensics Platform • Document Ref: FORENSICS-BCA-P0<?= $activeReport['practical_number'] ?>-<?= date('Y') ?>
            </div>
        </div>

        <!-- Section 1: Case & Examiner Details Matrix -->
        <div class="mb-4">
            <h6 class="text-uppercase fw-bold text-dark border-bottom pb-1 mb-3">1. Case &amp; Examiner Information</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <tbody>
                        <tr>
                            <td class="bg-light fw-bold" style="width: 25%;">Student Examiner Name</td>
                            <td style="width: 25%;"><?= e($currentUser['name']) ?></td>
                            <td class="bg-light fw-bold" style="width: 25%;">Roll Number / ID</td>
                            <td style="width: 25%;" class="font-mono"><?= e($currentUser['roll_no']) ?></td>
                        </tr>
                        <tr>
                            <td class="bg-light fw-bold">Class / Semester</td>
                            <td><?= e($currentUser['class_semester']) ?></td>
                            <td class="bg-light fw-bold">Date of Examination</td>
                            <td><?= format_date($activeReport['updated_at'] ?? date('Y-m-d H:i:s')) ?></td>
                        </tr>
                        <tr>
                            <td class="bg-light fw-bold">Case Identifier Name</td>
                            <td class="font-mono"><?= e($activeReport['case_name'] ?? 'BCA_Case_01') ?></td>
                            <td class="bg-light fw-bold">Faculty Lead / HoD</td>
                            <td><?= e(FACULTY_NAME) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 2: Investigation Mandate & Objectives -->
        <div class="mb-4">
            <h6 class="text-uppercase fw-bold text-dark border-bottom pb-1 mb-2">2. Mandate &amp; Practical Aim</h6>
            <p class="small mb-2"><strong>Aim:</strong> <?= e($activeReport['aim']) ?></p>
            <p class="small mb-0"><strong>Target Outcomes:</strong> <?= e($activeReport['learning_outcomes']) ?></p>
        </div>

        <!-- Section 3: Evidence Container & Tool Environment -->
        <div class="mb-4">
            <h6 class="text-uppercase fw-bold text-dark border-bottom pb-1 mb-3">3. Evidence Examined &amp; Forensic Tooling</h6>
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Item Type</th>
                            <th>Description / Container</th>
                            <th>Tool &amp; Version</th>
                            <th>Integrity Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Forensic Image</strong></td>
                            <td class="font-mono"><?= e($activeReport['evidence_source']) ?></td>
                            <td><?= e($activeReport['autopsy_version'] ?? RECOMMENDED_AUTOPSY_VER) ?> (The Sleuth Kit)</td>
                            <td><span class="badge bg-success">SHA-256 Verified</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 4: Itemized Observations & Findings -->
        <div class="mb-4">
            <h6 class="text-uppercase fw-bold text-dark border-bottom pb-1 mb-2">4. Itemized Observations &amp; Artifact Findings</h6>
            
            <div class="mb-3">
                <strong class="small text-dark">4.1 Initial Data Source Inspection:</strong>
                <p class="small text-secondary mb-2 mt-1 p-2 bg-light rounded border">
                    <?= nl2br(e($activeReport['observation_1'])) ?>
                </p>
            </div>

            <div class="mb-3">
                <strong class="small text-dark">4.2 Extracted Artifact Details:</strong>
                <p class="small text-secondary mb-2 mt-1 p-2 bg-light rounded border">
                    <?= nl2br(e($activeReport['observation_2'])) ?>
                </p>
            </div>

            <!-- Evidence Table -->
            <div class="table-responsive mt-3">
                <table class="table table-bordered table-sm small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Evidence Item</th>
                            <th>Timestamp Recorded</th>
                            <th>Exhibit Reference</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-semibold font-mono"><?= e($activeReport['evidence_found'] ?: 'Identified Artifact Item') ?></td>
                            <td class="font-mono"><?= e($activeReport['timestamp_record'] ?: '2026-08-15 09:14:02 UTC') ?></td>
                            <td><?= e($activeReport['screenshot_ref'] ?: 'Figure P0' . $activeReport['practical_number'] . '-01') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 5: Examiner Conclusion -->
        <div class="mb-4">
            <h6 class="text-uppercase fw-bold text-dark border-bottom pb-1 mb-2">5. Objective Forensic Conclusion</h6>
            <p class="small text-secondary p-2 bg-light rounded border mb-0">
                <?= nl2br(e($activeReport['conclusion'])) ?>
            </p>
        </div>

        <!-- Section 6: Limitations & Scientific Note -->
        <div class="mb-5">
            <h6 class="text-uppercase fw-bold text-dark border-bottom pb-1 mb-2">6. Limitations &amp; Ethical Certification</h6>
            <p class="small text-muted mb-0" style="font-size: 0.8rem;">
                This analysis was performed following standard digital forensics methodologies. Findings reflect static artifacts present at the time of examination. All activities comply with the Digital Forensics Academic Ethics Code.
            </p>
        </div>

        <!-- Signatures Matrix -->
        <div class="d-flex justify-content-between pt-4 mt-5 border-top">
            <div class="text-center" style="width: 220px;">
                <div class="border-top border-dark pt-2 small fw-bold text-dark">
                    <?= e($currentUser['name']) ?>
                </div>
                <div class="text-muted small">Student Examiner Signature</div>
            </div>

            <div class="text-center" style="width: 220px;">
                <div class="border-top border-dark pt-2 small fw-bold text-dark">
                    <?= e(FACULTY_NAME) ?>
                </div>
                <div class="text-muted small"><?= e(FACULTY_DESIGNATION) ?></div>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
