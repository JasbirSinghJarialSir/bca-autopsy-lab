<?php
/**
 * Interactive Session Tutorial Engine
 * Implements 9-step pedagogical sequence:
 * Concept -> Why It Matters -> Network Connection -> Guided Demo -> Hands-on -> Observation -> Challenge -> Quiz -> Reflection
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$sessionId = (int)($_GET['id'] ?? 1);
$userId = current_user_id();
$db = get_db();

// Fetch session and parent module
$stmt = $db->prepare("
    SELECT s.*, m.title as module_title, m.module_number, m.icon as module_icon, m.id as mod_id
    FROM sessions s
    JOIN modules m ON s.module_id = m.id
    WHERE s.id = ? AND s.is_published = 1
");
$stmt->execute([$sessionId]);
$session = $stmt->fetch();

if (!$session) {
    set_flash('danger', 'The requested session was not found.');
    header("Location: " . url('modules/index.php'));
    exit;
}

// Fetch session progress for current user
$userProgress = null;
if ($userId) {
    $pStmt = $db->prepare("SELECT * FROM session_progress WHERE user_id = ? AND session_id = ?");
    $pStmt->execute([$userId, $sessionId]);
    $userProgress = $pStmt->fetch();
}

// Handle Reflection Submission & Mark Complete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reflection'])) {
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to record your progress and reflection answers.');
        header("Location: " . url('login.php'));
        exit;
    }
    if (verify_csrf()) {
        $reflectionAnswer = trim($_POST['reflection_answer'] ?? '');
        $upsert = $db->prepare("
            INSERT INTO session_progress (user_id, session_id, is_completed, reflection_answer, completed_at)
            VALUES (?, ?, 1, ?, NOW())
            ON DUPLICATE KEY UPDATE is_completed = 1, reflection_answer = VALUES(reflection_answer), completed_at = NOW()
        ");
        $upsert->execute([$userId, $sessionId, $reflectionAnswer]);

        log_user_activity($userId, 'session_completed', "Completed Session {$session['session_code']}: {$session['title']}");
        set_flash('success', "Session {$session['session_code']} marked as completed! Reflection response saved.");
        
        // Refresh progress
        header("Location: " . url('modules/session.php?id=' . $sessionId));
        exit;
    }
}

// Fetch Previous and Next Sessions for pagination
$prevStmt = $db->prepare("
    SELECT id, session_code, title 
    FROM sessions 
    WHERE is_published = 1 AND id < ? 
    ORDER BY id DESC LIMIT 1
");
$prevStmt->execute([$sessionId]);
$prevSession = $prevStmt->fetch();

$nextStmt = $db->prepare("
    SELECT id, session_code, title 
    FROM sessions 
    WHERE is_published = 1 AND id > ? 
    ORDER BY id ASC LIMIT 1
");
$nextStmt->execute([$sessionId]);
$nextSession = $nextStmt->fetch();

// Check if there is an associated quiz
$quizStmt = $db->prepare("SELECT id, title FROM quizzes WHERE (session_id = ? OR module_id = ?) AND is_published = 1 LIMIT 1");
$quizStmt->execute([$sessionId, $session['mod_id']]);
$associatedQuiz = $quizStmt->fetch();

$currentSessionId = $sessionId;
$pageTitle = "Session " . $session['session_code'] . ": " . $session['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3 col-xl-2 px-0 d-none d-lg-block">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </div>

        <!-- Main Content Area -->
        <main class="col-lg-9 col-xl-10 px-md-4 py-4">
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= url('modules/index.php') ?>">Modules</a></li>
                    <li class="breadcrumb-item text-truncate" style="max-width: 250px;"><?= e($session['module_title']) ?></li>
                    <li class="breadcrumb-item active" aria-current="page">Session <?= e($session['session_code']) ?></li>
                </ol>
            </nav>

            <?= display_alerts() ?>

            <!-- Session Title Header -->
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary font-mono">Session <?= e($session['session_code']) ?></span>
                        <span class="badge bg-secondary-subtle text-secondary"><i class="fa-solid <?= e($session['module_icon']) ?> me-1"></i> <?= e($session['module_title']) ?></span>
                        <span class="badge bg-secondary-subtle text-muted font-mono"><i class="fa-regular fa-clock me-1"></i> ~<?= e($session['reading_time_mins']) ?> mins</span>
                    </div>
                    <h2 class="fw-bold mb-1"><?= e($session['title']) ?></h2>
                </div>

                <!-- Session Completion Indicator -->
                <div>
                    <?php if (!empty($userProgress['is_completed'])): ?>
                        <span class="badge bg-success-subtle text-success fs-6 py-2 px-3">
                            <i class="fa-solid fa-circle-check me-2"></i> Session Completed
                        </span>
                    <?php else: ?>
                        <span class="badge bg-warning-subtle text-warning fs-6 py-2 px-3">
                            <i class="fa-regular fa-circle me-2"></i> In Progress
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Content Area Following 9-Step Pedagogical Workflow -->
            <div class="row g-4">
                <div class="col-xl-9">
                    
                    <!-- 1. CONCEPT BOX -->
                    <section class="pedagogy-box concept-box">
                        <div class="box-header">
                            <i class="fa-solid fa-lightbulb"></i> 1. Core Concept
                        </div>
                        <div class="content-body text-secondary">
                            <?= nl2br(e($session['concept_text'])) ?>
                        </div>
                    </section>

                    <!-- 2. WHY IT MATTERS BOX -->
                    <section class="pedagogy-box why-matters-box">
                        <div class="box-header">
                            <i class="fa-solid fa-shield-halved"></i> 2. Why It Matters in Forensics
                        </div>
                        <div class="content-body text-secondary">
                            <?= nl2br(e($session['why_it_matters'])) ?>
                        </div>
                    </section>

                    <!-- 3. NETWORKING CONNECTION BOX -->
                    <?php if (!empty($session['network_connection'])): ?>
                        <section class="pedagogy-box network-connection-box">
                            <div class="box-header">
                                <i class="fa-solid fa-network-wired"></i> 3. Computer Networks Connection
                            </div>
                            <div class="content-body text-secondary">
                                <?= nl2br(e($session['network_connection'])) ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <!-- INTERACTIVE WIDGETS FOR SPECIFIC TOPICS -->
                    <?php if ($session['session_code'] === '1.3'): ?>
                        <!-- Interactive Client-Side Cryptographic Hash Calculator Widget -->
                        <div class="cyber-card p-4 mb-4 border-info">
                            <h5 class="fw-bold text-info mb-2"><i class="fa-solid fa-calculator me-2"></i> Interactive Hash Calculator &amp; Avalanche Effect Demo</h5>
                            <p class="text-secondary small mb-3">
                                Type any text in the box below to see how cryptographic hashes (SHA-256 &amp; SHA-1) are computed instantly. Add or modify a single character or punctuation mark to observe the <strong>Avalanche Effect</strong> in real time.
                            </p>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Input String / Data Block</label>
                                <textarea id="hash-calculator-input" class="form-control font-mono" rows="2" placeholder="Type text here (e.g. 'Evidence file seized from suspect workstation')...">Digital Evidence Integrity Test</textarea>
                            </div>
                            <div class="p-3 rounded bg-secondary-subtle font-mono small">
                                <div class="mb-2">
                                    <span class="text-muted fw-bold">SHA-256 Hash (64 Hex Chars):</span>
                                    <div id="hash-sha256-output" class="text-success text-break fw-semibold mt-1">Loading...</div>
                                </div>
                                <div>
                                    <span class="text-muted fw-bold">SHA-1 Hash (40 Hex Chars):</span>
                                    <div id="hash-sha1-output" class="text-info text-break mt-1">Loading...</div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 4. GUIDED DEMONSTRATION -->
                    <section class="pedagogy-box concept-box border-blue" style="border-left-color: #2563eb;">
                        <div class="box-header text-primary">
                            <i class="fa-solid fa-desktop"></i> 4. Step-by-Step Guided Demonstration
                        </div>
                        <div class="content-body text-secondary">
                            <?= nl2br(e($session['guided_demo'])) ?>
                        </div>

                        <!-- Autopsy Screenshot Placeholder -->
                        <div class="autopsy-screenshot-container mt-4">
                            <img src="<?= url('assets/images/autopsy/install-step-01.svg') ?>" alt="Autopsy Screenshot" class="autopsy-screenshot-img" style="max-height: 320px;">
                            <div class="screenshot-caption">
                                <i class="fa-solid fa-camera me-1"></i> Figure <?= e($session['session_code']) ?> — Autopsy <?= RECOMMENDED_AUTOPSY_VER ?> Interface Demonstration
                            </div>
                        </div>
                    </section>

                    <!-- 5. HANDS-ON PRACTICE BOX -->
                    <section class="pedagogy-box hands-on-box">
                        <div class="box-header">
                            <i class="fa-solid fa-flask"></i> 5. Hands-On Practical Activity
                        </div>
                        <div class="content-body text-secondary">
                            <?= nl2br(e($session['hands_on_practice'])) ?>
                        </div>
                    </section>

                    <!-- 6. OBSERVATION GUIDE -->
                    <section class="pedagogy-box concept-box" style="border-left-color: #059669;">
                        <div class="box-header text-success">
                            <i class="fa-solid fa-clipboard-list"></i> 6. Observation Guide
                        </div>
                        <div class="content-body text-secondary">
                            <?= nl2br(e($session['observation_guide'])) ?>
                        </div>
                    </section>

                    <!-- 7. INVESTIGATOR CHALLENGE -->
                    <section class="pedagogy-box warning-box">
                        <div class="box-header">
                            <i class="fa-solid fa-user-secret"></i> 7. Investigator Challenge
                        </div>
                        <div class="content-body text-secondary fw-medium">
                            <?= nl2br(e($session['investigator_challenge'])) ?>
                        </div>
                    </section>

                    <!-- 8. REFLECTION & MARK COMPLETE FORM -->
                    <section class="cyber-card p-4 mb-5 border-primary">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="rounded-circle bg-primary-subtle text-primary p-2 fs-5">
                                <i class="fa-solid fa-file-pen"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">8. Reflection &amp; Session Sign-Off</h5>
                                <small class="text-secondary">Articulate your reasoning and record your learning completion</small>
                            </div>
                        </div>

                        <div class="p-3 rounded bg-secondary-subtle mb-3 small">
                            <strong class="text-primary"><i class="fa-solid fa-question-circle me-1"></i> Reflection Prompt:</strong>
                            <p class="mb-0 mt-1 fs-6"><?= e($session['reflection_question']) ?></p>
                        </div>

                        <form method="POST" action="<?= url('modules/session.php?id=' . $sessionId) ?>">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Your Forensic Analysis / Conclusion *</label>
                                <textarea name="reflection_answer" class="form-control" rows="3" placeholder="Write your reflection explanation here..." required><?= e($userProgress['reflection_answer'] ?? '') ?></textarea>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <?php if (!empty($userProgress['completed_at'])): ?>
                                        <small class="text-success font-mono">
                                            <i class="fa-solid fa-circle-check me-1"></i> Completed on <?= format_date($userProgress['completed_at']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                                <button type="submit" name="submit_reflection" class="btn btn-primary px-4">
                                    <i class="fa-solid fa-check me-2"></i> Save Reflection &amp; Mark Complete
                                </button>
                            </div>
                        </form>
                    </section>

                    <!-- Pagination Navigation -->
                    <div class="d-flex align-items-center justify-content-between py-3 border-top gap-2">
                        <?php if ($prevSession): ?>
                            <a href="<?= url('modules/session.php?id=' . $prevSession['id']) ?>" class="btn btn-outline-secondary cyber-card btn-sm px-3">
                                <i class="fa-solid fa-arrow-left me-1"></i> Prev: <?= e($prevSession['session_code']) ?>
                            </a>
                        <?php else: ?>
                            <div></div>
                        <?php endif; ?>

                        <a href="<?= url('modules/index.php') ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-list me-1"></i> All Modules
                        </a>

                        <?php if ($nextSession): ?>
                            <a href="<?= url('modules/session.php?id=' . $nextSession['id']) ?>" class="btn btn-primary btn-sm px-3">
                                Next: <?= e($nextSession['session_code']) ?> <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?= url('quiz/final-assessment.php') ?>" class="btn btn-danger btn-sm px-3">
                                Final Assessment <i class="fa-solid fa-award ms-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- Right Quick Links & Assessment Widget -->
                <div class="col-xl-3">
                    <div class="sticky-top" style="top: 90px; z-index: 10;">
                        <!-- Quick Session Assessment Widget -->
                        <?php if ($associatedQuiz): ?>
                            <div class="cyber-card p-3 mb-3 border-primary">
                                <div class="d-flex align-items-center gap-2 mb-2 text-primary fw-bold small">
                                    <i class="fa-solid fa-circle-question"></i> Session Assessment
                                </div>
                                <h6 class="fw-bold mb-2"><?= e($associatedQuiz['title']) ?></h6>
                                <p class="text-secondary small mb-3">Test your understanding of this topic with structured MCQs.</p>
                                <a href="<?= url('quiz/take.php?id=' . $associatedQuiz['id']) ?>" class="btn btn-sm btn-primary w-100">
                                    <i class="fa-solid fa-play me-1"></i> Take Quiz Now
                                </a>
                            </div>
                        <?php endif; ?>

                        <!-- Practical Labs Callout -->
                        <div class="cyber-card p-3 mb-3">
                            <div class="d-flex align-items-center gap-2 mb-2 text-success fw-bold small">
                                <i class="fa-solid fa-flask"></i> Related Hands-on Lab
                            </div>
                            <p class="text-secondary small mb-2">Apply this session's concepts in the structured lab environment:</p>
                            <a href="<?= url('practicals/index.php') ?>" class="btn btn-sm btn-outline-success w-100">
                                <i class="fa-solid fa-file-lines me-1"></i> Open Practical Labs
                            </a>
                        </div>

                        <!-- Glossary Quick Jump -->
                        <div class="cyber-card p-3">
                            <div class="d-flex align-items-center gap-2 mb-2 text-purple fw-bold small">
                                <i class="fa-solid fa-book-bookmark"></i> Need Clarification?
                            </div>
                            <p class="text-secondary small mb-2">Search technical terms, magic bytes, and file system definitions.</p>
                            <a href="<?= url('glossary.php') ?>" class="btn btn-sm btn-outline-secondary w-100">
                                <i class="fa-solid fa-magnifying-glass me-1"></i> Forensic Glossary
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
