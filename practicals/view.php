<?php
/**
 * Detailed Practical Lab Guide & Viva Voce
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$practicalId = (int)($_GET['id'] ?? 1);
$db = get_db();

$stmt = $db->prepare("SELECT * FROM practicals WHERE id = ? AND is_published = 1");
$stmt->execute([$practicalId]);
$practical = $stmt->fetch();

if (!$practical) {
    set_flash('danger', 'Practical lab not found.');
    header("Location: " . url('practicals/index.php'));
    exit;
}

// Decode Viva questions JSON
$vivaQuestions = json_decode($practical['viva_questions'] ?? '[]', true) ?: [];

// Fetch Previous & Next Practicals
$prevStmt = $db->prepare("SELECT id, practical_number, title FROM practicals WHERE is_published = 1 AND practical_number < ? ORDER BY practical_number DESC LIMIT 1");
$prevStmt->execute([$practical['practical_number']]);
$prevPractical = $prevStmt->fetch();

$nextStmt = $db->prepare("SELECT id, practical_number, title FROM practicals WHERE is_published = 1 AND practical_number > ? ORDER BY practical_number ASC LIMIT 1");
$nextStmt->execute([$practical['practical_number']]);
$nextPractical = $nextStmt->fetch();

$pageTitle = "Practical " . $practical['practical_number'] . ": " . $practical['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= url('practicals/index.php') ?>">Practical Labs</a></li>
            <li class="breadcrumb-item active" aria-current="page">Practical <?= $practical['practical_number'] ?></li>
        </ol>
    </nav>

    <?= display_alerts() ?>

    <!-- Lab Header -->
    <div class="cyber-card p-4 mb-4 border-primary">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="badge bg-primary font-mono fw-bold px-3 py-1 mb-2">
                    Practical Experiment #<?= $practical['practical_number'] ?>
                </span>
                <h2 class="fw-bold mb-1"><?= e($practical['title']) ?></h2>
            </div>
            <div>
                <a href="<?= url('practicals/worksheet.php?id=' . $practical['id']) ?>" class="btn btn-success px-4 py-2 fw-semibold">
                    <i class="fa-solid fa-file-pen me-2"></i> Open Observation Worksheet
                </a>
            </div>
        </div>
    </div>

    <!-- Practical Metadata Overview Table -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="cyber-card h-100 p-4">
                <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-bullseye me-2"></i> Aim of Experiment</h5>
                <p class="text-secondary small mb-3"><?= nl2br(e($practical['aim'])) ?></p>

                <h6 class="fw-bold text-primary small mb-2"><i class="fa-solid fa-graduation-cap me-2"></i> Learning Outcomes</h6>
                <p class="text-secondary small mb-0"><?= nl2br(e($practical['learning_outcomes'])) ?></p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cyber-card h-100 p-4">
                <h5 class="fw-bold text-info mb-3"><i class="fa-solid fa-screwdriver-wrench me-2"></i> Lab Requirements</h5>
                <ul class="list-unstyled small text-secondary d-flex flex-column gap-2 mb-0">
                    <li><strong><i class="fa-solid fa-key me-2 text-muted"></i> Prerequisites:</strong> <?= e($practical['prerequisites']) ?></li>
                    <li><strong><i class="fa-solid fa-laptop-code me-2 text-muted"></i> Software Required:</strong> <?= e($practical['software_required']) ?></li>
                    <li><strong><i class="fa-solid fa-database me-2 text-muted"></i> Evidence Dataset:</strong> <?= e($practical['dataset_required']) ?></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Background Theory -->
    <div class="pedagogy-box concept-box mb-4">
        <div class="box-header">
            <i class="fa-solid fa-book-open"></i> Background Theory &amp; Principles
        </div>
        <div class="content-body text-secondary small">
            <?= nl2br(e($practical['background_theory'])) ?>
        </div>
    </div>

    <!-- Step-by-Step Procedure -->
    <div class="pedagogy-box hands-on-box mb-4">
        <div class="box-header">
            <i class="fa-solid fa-list-ol"></i> Step-by-Step Procedure
        </div>
        <div class="content-body text-secondary small font-sans">
            <?= nl2br(e($practical['procedure_steps'])) ?>
        </div>
    </div>

    <!-- Expected Observations & Precautions -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="pedagogy-box concept-box h-100 mb-0" style="border-left-color: #059669;">
                <div class="box-header text-success">
                    <i class="fa-solid fa-eye"></i> Expected Observations
                </div>
                <div class="content-body text-secondary small">
                    <?= nl2br(e($practical['expected_observations'])) ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="pedagogy-box warning-box h-100 mb-0">
                <div class="box-header">
                    <i class="fa-solid fa-shield-halved"></i> Precautions &amp; Evidence Soundness
                </div>
                <div class="content-body text-secondary small">
                    <?= nl2br(e($practical['precautions'])) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Viva Voce Questions (Accordion with suggested answers) -->
    <div class="cyber-card p-4 mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0 text-purple">
                <i class="fa-solid fa-comments-question-check me-2"></i> Viva Voce Questions &amp; Model Answers
            </h5>
            <span class="badge bg-purple-subtle text-purple">Interactive Oral Exam Prep</span>
        </div>
        <p class="text-secondary small mb-3">
            Click on any viva question below to reveal the suggested academic answer. Test your conceptual clarity before viva examination.
        </p>

        <?php if (!empty($vivaQuestions)): ?>
            <div class="accordion" id="vivaAccordion">
                <?php foreach ($vivaQuestions as $idx => $viva): ?>
                    <div class="accordion-item bg-transparent border mb-2 rounded overflow-hidden">
                        <h2 class="accordion-header" id="viva-heading-<?= $idx ?>">
                            <button class="accordion-button collapsed bg-secondary-subtle py-3 fw-semibold small" type="button" data-bs-toggle="collapse" data-bs-target="#viva-collapse-<?= $idx ?>" aria-expanded="false" aria-controls="viva-collapse-<?= $idx ?>">
                                <span class="badge bg-primary me-2 font-mono">Q<?= $idx + 1 ?></span>
                                <?= e($viva['q']) ?>
                            </button>
                        </h2>
                        <div id="viva-collapse-<?= $idx ?>" class="accordion-collapse collapse" aria-labelledby="viva-heading-<?= $idx ?>" data-bs-parent="#vivaAccordion">
                            <div class="accordion-body bg-card text-secondary small border-top">
                                <strong class="text-success"><i class="fa-solid fa-check-double me-1"></i> Model Answer:</strong>
                                <p class="mb-0 mt-1"><?= e($viva['a']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted small">Viva questions will be populated by faculty.</p>
        <?php endif; ?>
    </div>

    <!-- Navigation & Bottom Actions -->
    <div class="d-flex align-items-center justify-content-between py-3 border-top gap-2">
        <?php if ($prevPractical): ?>
            <a href="<?= url('practicals/view.php?id=' . $prevPractical['id']) ?>" class="btn btn-outline-secondary cyber-card btn-sm px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Practical <?= $prevPractical['practical_number'] ?>
            </a>
        <?php else: ?>
            <div></div>
        <?php endif; ?>

        <a href="<?= url('practicals/worksheet.php?id=' . $practical['id']) ?>" class="btn btn-primary px-4">
            <i class="fa-solid fa-pen-to-square me-2"></i> Fill Observation Worksheet
        </a>

        <?php if ($nextPractical): ?>
            <a href="<?= url('practicals/view.php?id=' . $nextPractical['id']) ?>" class="btn btn-outline-secondary cyber-card btn-sm px-3">
                Practical <?= $nextPractical['practical_number'] ?> <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        <?php else: ?>
            <div></div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
