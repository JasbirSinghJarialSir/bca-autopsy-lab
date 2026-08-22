<?php
/**
 * Global Search Results Page
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$query = trim($_GET['q'] ?? '');
$db = get_db();

$sessionHits = [];
$practicalHits = [];
$glossaryHits = [];
$quizHits = [];

if (!empty($query)) {
    $searchWildcard = "%" . $query . "%";

    // 1. Search Sessions
    $sStmt = $db->prepare("
        SELECT s.id, s.session_code, s.title, s.concept_text, s.why_it_matters, m.title as module_title 
        FROM sessions s 
        JOIN modules m ON s.module_id = m.id 
        WHERE s.is_published = 1 AND (s.title LIKE ? OR s.concept_text LIKE ? OR s.why_it_matters LIKE ?)
        LIMIT 10
    ");
    $sStmt->execute([$searchWildcard, $searchWildcard, $searchWildcard]);
    $sessionHits = $sStmt->fetchAll();

    // 2. Search Practicals
    $pStmt = $db->prepare("
        SELECT id, practical_number, title, aim, background_theory 
        FROM practicals 
        WHERE is_published = 1 AND (title LIKE ? OR aim LIKE ? OR background_theory LIKE ?)
        LIMIT 10
    ");
    $pStmt->execute([$searchWildcard, $searchWildcard, $searchWildcard]);
    $practicalHits = $pStmt->fetchAll();

    // 3. Search Glossary
    $gStmt = $db->prepare("
        SELECT id, term, category, short_definition 
        FROM glossary 
        WHERE term LIKE ? OR short_definition LIKE ? OR detailed_explanation LIKE ?
        LIMIT 10
    ");
    $gStmt->execute([$searchWildcard, $searchWildcard, $searchWildcard]);
    $glossaryHits = $gStmt->fetchAll();

    // 4. Search Quizzes
    $qStmt = $db->prepare("
        SELECT id, title, quiz_type 
        FROM quizzes 
        WHERE is_published = 1 AND title LIKE ?
        LIMIT 5
    ");
    $qStmt->execute([$searchWildcard]);
    $quizHits = $qStmt->fetchAll();
}

$totalHits = count($sessionHits) + count($practicalHits) + count($glossaryHits) + count($quizHits);

$pageTitle = "Search Results: " . ($query ? e($query) : "All");
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Header -->
    <div class="max-w-800 mx-auto text-center mb-4">
        <span class="badge-cyber cyan mb-2"><i class="fa-solid fa-magnifying-glass"></i> Global Search</span>
        <h2 class="fw-bold">Search Laboratory Knowledge Base</h2>
        <form action="<?= url('search.php') ?>" method="GET" class="mt-3">
            <div class="input-group input-group-lg shadow-sm">
                <input type="text" name="q" class="form-control" placeholder="Search sessions, practicals, keywords, glossary..." value="<?= e($query) ?>" autofocus required>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                </button>
            </div>
        </form>
    </div>

    <?php if (!empty($query)): ?>
        <div class="mb-4 text-muted small d-flex align-items-center justify-content-between">
            <span>Found <strong><?= $totalHits ?></strong> results for "<em><?= e($query) ?></em>"</span>
            <a href="<?= url('modules/index.php') ?>" class="text-primary">Browse All Modules &rarr;</a>
        </div>

        <?php if ($totalHits === 0): ?>
            <div class="cyber-card p-5 text-center my-4">
                <i class="fa-solid fa-file-circle-question fs-1 text-muted mb-3"></i>
                <h4>No matching results found</h4>
                <p class="text-secondary small max-w-500 mx-auto">
                    Try searching for different terms like <em>Hashing, Metadata, Ingest, Browser, Wireshark, MFT, or Timeline</em>.
                </p>
            </div>
        <?php else: ?>

            <!-- Sessions Results -->
            <?php if (!empty($sessionHits)): ?>
                <div class="mb-4">
                    <h5 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-book-open"></i> Learning Sessions (<?= count($sessionHits) ?>)
                    </h5>
                    <div class="row g-3">
                        <?php foreach ($sessionHits as $sh): ?>
                            <div class="col-md-6">
                                <div class="cyber-card h-100 p-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-primary-subtle text-primary font-mono small">Session <?= e($sh['session_code']) ?></span>
                                        <small class="text-muted"><?= e($sh['module_title']) ?></small>
                                    </div>
                                    <h6 class="fw-bold mb-2">
                                        <a href="<?= url('modules/session.php?id=' . $sh['id']) ?>"><?= e($sh['title']) ?></a>
                                    </h6>
                                    <p class="text-secondary small mb-3 text-truncate-2">
                                        <?= e(substr(strip_tags($sh['concept_text']), 0, 140)) ?>...
                                    </p>
                                    <a href="<?= url('modules/session.php?id=' . $sh['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-3">
                                        Open Session &rarr;
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Practical Labs Results -->
            <?php if (!empty($practicalHits)): ?>
                <div class="mb-4">
                    <h5 class="fw-bold text-emerald mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-flask"></i> Practical Labs (<?= count($practicalHits) ?>)
                    </h5>
                    <div class="row g-3">
                        <?php foreach ($practicalHits as $ph): ?>
                            <div class="col-md-6">
                                <div class="cyber-card h-100 p-3">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="badge bg-success-subtle text-success font-mono small">Practical <?= e($ph['practical_number']) ?></span>
                                    </div>
                                    <h6 class="fw-bold mb-2">
                                        <a href="<?= url('practicals/view.php?id=' . $ph['id']) ?>"><?= e($ph['title']) ?></a>
                                    </h6>
                                    <p class="text-secondary small mb-3 text-truncate-2">
                                        <?= e(substr(strip_tags($ph['aim']), 0, 140)) ?>...
                                    </p>
                                    <div class="d-flex gap-2">
                                        <a href="<?= url('practicals/view.php?id=' . $ph['id']) ?>" class="btn btn-sm btn-outline-success py-1 px-3">
                                            View Lab &rarr;
                                        </a>
                                        <a href="<?= url('practicals/worksheet.php?id=' . $ph['id']) ?>" class="btn btn-sm btn-outline-secondary py-1 px-3">
                                            Worksheet
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Glossary Results -->
            <?php if (!empty($glossaryHits)): ?>
                <div class="mb-4">
                    <h5 class="fw-bold text-purple mb-3 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-book-bookmark"></i> Glossary Terms (<?= count($glossaryHits) ?>)
                    </h5>
                    <div class="row g-3">
                        <?php foreach ($glossaryHits as $gh): ?>
                            <div class="col-md-6">
                                <div class="cyber-card h-100 p-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h6 class="fw-bold mb-0 text-primary"><?= e($gh['term']) ?></h6>
                                        <span class="badge bg-secondary-subtle text-secondary small"><?= e($gh['category']) ?></span>
                                    </div>
                                    <p class="text-secondary small mb-2"><?= e($gh['short_definition']) ?></p>
                                    <a href="<?= url('glossary.php') ?>" class="text-muted small">View in Glossary &rarr;</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
