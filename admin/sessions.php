<?php
/**
 * Admin: Sessions Management & Content Editor
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Save (Create or Update Session)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('danger', 'Security token invalid.');
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $moduleId = (int)$_POST['module_id'];
            $sessionCode = trim($_POST['session_code'] ?? '');
            $title = trim($_POST['title'] ?? '');
            $slug = trim($_POST['slug'] ?? '') ?: 'session-' . str_replace('.', '-', $sessionCode);
            $readingTime = (int)($_POST['reading_time_mins'] ?? 15);
            $conceptText = trim($_POST['concept_text'] ?? '');
            $whyItMatters = trim($_POST['why_it_matters'] ?? '');
            $networkConnection = trim($_POST['network_connection'] ?? '');
            $guidedDemo = trim($_POST['guided_demo'] ?? '');
            $handsOnPractice = trim($_POST['hands_on_practice'] ?? '');
            $observationGuide = trim($_POST['observation_guide'] ?? '');
            $investigatorChallenge = trim($_POST['investigator_challenge'] ?? '');
            $reflectionQuestion = trim($_POST['reflection_question'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isPublished = isset($_POST['is_published']) ? 1 : 0;

            if ($id > 0) {
                // Update
                $upd = $db->prepare("
                    UPDATE sessions SET
                        module_id = ?, session_code = ?, title = ?, slug = ?, reading_time_mins = ?,
                        concept_text = ?, why_it_matters = ?, network_connection = ?,
                        guided_demo = ?, hands_on_practice = ?, observation_guide = ?,
                        investigator_challenge = ?, reflection_question = ?, sort_order = ?, is_published = ?
                    WHERE id = ?
                ");
                $upd->execute([
                    $moduleId, $sessionCode, $title, $slug, $readingTime,
                    $conceptText, $whyItMatters, $networkConnection,
                    $guidedDemo, $handsOnPractice, $observationGuide,
                    $investigatorChallenge, $reflectionQuestion, $sortOrder, $isPublished, $id
                ]);
                set_flash('success', "Session {$sessionCode} updated successfully.");
            } else {
                // Create
                $ins = $db->prepare("
                    INSERT INTO sessions (
                        module_id, session_code, title, slug, reading_time_mins,
                        concept_text, why_it_matters, network_connection,
                        guided_demo, hands_on_practice, observation_guide,
                        investigator_challenge, reflection_question, sort_order, is_published
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $ins->execute([
                    $moduleId, $sessionCode, $title, $slug, $readingTime,
                    $conceptText, $whyItMatters, $networkConnection,
                    $guidedDemo, $handsOnPractice, $observationGuide,
                    $investigatorChallenge, $reflectionQuestion, $sortOrder, $isPublished
                ]);
                set_flash('success', "Session {$sessionCode} created successfully.");
            }
        }
    }
    header("Location: " . url('admin/sessions.php'));
    exit;
}

// Fetch all modules for filter & select
$modules = $db->query("SELECT id, module_number, title FROM modules ORDER BY sort_order ASC, module_number ASC")->fetchAll();

// Edit Mode
$editSession = null;
if (isset($_GET['edit_id'])) {
    $eStmt = $db->prepare("SELECT * FROM sessions WHERE id = ?");
    $eStmt->execute([(int)$_GET['edit_id']]);
    $editSession = $eStmt->fetch();
}

// Fetch sessions
$selectedModuleId = isset($_GET['module_id']) ? (int)$_GET['module_id'] : 0;
$querySql = "SELECT s.*, m.title as module_title, m.module_number FROM sessions s JOIN modules m ON s.module_id = m.id";
if ($selectedModuleId > 0) {
    $querySql .= " WHERE s.module_id = " . $selectedModuleId;
}
$querySql .= " ORDER BY m.sort_order ASC, s.sort_order ASC, s.id ASC";
$sessions = $db->query($querySql)->fetchAll();

$pageTitle = "Manage Sessions — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Manage Sessions</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Session Content &amp; Pedagogy Editor</h3>
            <p class="text-secondary small mb-0">Edit tutorial sessions following the 9-part pedagogical framework</p>
        </div>
        <div>
            <a href="<?= url('admin/sessions.php#editor') ?>" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Add New Session
            </a>
        </div>
    </div>

    <?= display_alerts() ?>

    <!-- Module Filter -->
    <div class="cyber-card p-3 mb-4">
        <form method="GET" action="<?= url('admin/sessions.php') ?>" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="module_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="0">All Modules (<?= count($sessions) ?> Sessions)</option>
                    <?php foreach ($modules as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= ($selectedModuleId == $m['id']) ? 'selected' : '' ?>>
                            Module <?= $m['module_number'] ?>: <?= e($m['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <!-- Sessions Table -->
    <div class="cyber-card p-0 overflow-hidden mb-5">
        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th style="width: 90px;">Code</th>
                        <th>Session Title</th>
                        <th>Module</th>
                        <th>Est. Time</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sessions as $s): ?>
                        <tr>
                            <td class="font-mono fw-bold">S <?= e($s['session_code']) ?></td>
                            <td>
                                <a href="<?= url('modules/session.php?id=' . $s['id']) ?>" target="_blank" class="fw-semibold text-primary">
                                    <?= e($s['title']) ?> <i class="fa-solid fa-arrow-up-right-from-square fs-xs ms-1"></i>
                                </a>
                            </td>
                            <td><span class="badge bg-secondary-subtle text-secondary">Mod <?= $s['module_number'] ?></span></td>
                            <td class="font-mono small text-muted"><?= $s['reading_time_mins'] ?> mins</td>
                            <td>
                                <?php if ($s['is_published']): ?>
                                    <span class="badge bg-success-subtle text-success">Published</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-muted">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="<?= url('admin/sessions.php?edit_id=' . $s['id'] . '#editor') ?>" class="btn btn-xs btn-outline-primary py-1 px-2">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Session Editor Form -->
    <div class="cyber-card p-4 border-primary" id="editor">
        <h4 class="fw-bold mb-3 text-primary">
            <i class="fa-solid fa-pen-to-square me-2"></i> <?= $editSession ? 'Edit Session ' . e($editSession['session_code']) : 'Create New Session' ?>
        </h4>

        <form method="POST" action="<?= url('admin/sessions.php') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= e($editSession['id'] ?? 0) ?>">

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Parent Module *</label>
                    <select name="module_id" class="form-select" required>
                        <?php foreach ($modules as $m): ?>
                            <option value="<?= $m['id'] ?>" <?= (($editSession['module_id'] ?? 0) == $m['id']) ? 'selected' : '' ?>>
                                Module <?= $m['module_number'] ?>: <?= e($m['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Session Code *</label>
                    <input type="text" name="session_code" class="form-control font-mono" placeholder="e.g. 1.1" required value="<?= e($editSession['session_code'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Estimated Reading Time (mins)</label>
                    <input type="number" name="reading_time_mins" class="form-control" value="<?= e($editSession['reading_time_mins'] ?? 15) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= e($editSession['sort_order'] ?? 0) ?>">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Session Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Digital Evidence and Volatility" required value="<?= e($editSession['title'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">URL Slug</label>
                    <input type="text" name="slug" class="form-control font-mono" placeholder="session-1-1" value="<?= e($editSession['slug'] ?? '') ?>">
                </div>
            </div>

            <!-- Pedagogical Components Editor Fields -->
            <div class="mb-3">
                <label class="form-label small fw-semibold text-primary">1. Core Concept Text *</label>
                <textarea name="concept_text" class="form-control" rows="5" required><?= e($editSession['concept_text'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-purple">2. Why It Matters in Forensics *</label>
                <textarea name="why_it_matters" class="form-control" rows="3" required><?= e($editSession['why_it_matters'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-indigo">3. Computer Networks Connection</label>
                <textarea name="network_connection" class="form-control" rows="3"><?= e($editSession['network_connection'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-blue">4. Guided Autopsy Demonstration *</label>
                <textarea name="guided_demo" class="form-control" rows="4" required><?= e($editSession['guided_demo'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-emerald">5. Hands-On Practice Activity *</label>
                <textarea name="hands_on_practice" class="form-control" rows="3" required><?= e($editSession['hands_on_practice'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-success">6. Observation Guide *</label>
                <textarea name="observation_guide" class="form-control" rows="2" required><?= e($editSession['observation_guide'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-amber">7. Investigator Challenge *</label>
                <textarea name="investigator_challenge" class="form-control" rows="2" required><?= e($editSession['investigator_challenge'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-danger">8. Student Reflection Question *</label>
                <textarea name="reflection_question" class="form-control" rows="2" required><?= e($editSession['reflection_question'] ?? '') ?></textarea>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="is_published" id="edit-is-published" value="1" <?= (!isset($editSession) || $editSession['is_published'] == 1) ? 'checked' : '' ?>>
                <label class="form-check-label small" for="edit-is-published">Publish session to students</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-save me-1"></i> Save Session
                </button>
                <?php if ($editSession): ?>
                    <a href="<?= url('admin/sessions.php') ?>" class="btn btn-outline-secondary">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
