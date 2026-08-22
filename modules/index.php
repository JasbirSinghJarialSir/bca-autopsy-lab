<?php
/**
 * Modules & Curriculum Overview Page
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$userId = current_user_id();
$db = get_db();

// Fetch all published modules
$modules = $db->query("SELECT * FROM modules WHERE is_published = 1 ORDER BY sort_order ASC, module_number ASC")->fetchAll();

// Completed session IDs
$completedSessionIds = [];
if ($userId) {
    $cStmt = $db->prepare("SELECT session_id FROM session_progress WHERE user_id = ? AND is_completed = 1");
    $cStmt->execute([$userId]);
    $completedSessionIds = $cStmt->fetchAll(PDO::FETCH_COLUMN);
}

$pageTitle = "Course Modules Roadmap — BCA Forensics";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Header -->
    <div class="text-center max-w-800 mx-auto mb-5">
        <span class="badge-cyber cyan mb-2"><i class="fa-solid fa-graduation-cap"></i> Curriculum Roadmap</span>
        <h1 class="fw-bold">BCA Digital Forensics Course Modules</h1>
        <p class="text-secondary small">
            Master the complete digital investigation methodology through structured modules designed for BCA undergraduates.
        </p>
    </div>

    <?= display_alerts() ?>

    <!-- Modules Grid -->
    <div class="row g-4">
        <?php foreach ($modules as $mod): 
            $sStmt = $db->prepare("SELECT id, session_code, title, slug, reading_time_mins FROM sessions WHERE module_id = ? AND is_published = 1 ORDER BY sort_order ASC, id ASC");
            $sStmt->execute([$mod['id']]);
            $sessions = $sStmt->fetchAll();

            $modSessionCount = count($sessions);
            $modCompletedCount = 0;
            foreach ($sessions as $s) {
                if (in_array($s['id'], $completedSessionIds)) {
                    $modCompletedCount++;
                }
            }
            $modProgress = $modSessionCount > 0 ? round(($modCompletedCount / $modSessionCount) * 100) : 0;
        ?>
            <div class="col-lg-6">
                <div class="cyber-card h-100 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary-subtle text-primary p-3 fs-4">
                                    <i class="fa-solid <?= e($mod['icon']) ?>"></i>
                                </div>
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary font-mono small">Module <?= e($mod['module_number']) ?></span>
                                    <h5 class="fw-bold mb-0 mt-1"><?= e($mod['title']) ?></h5>
                                </div>
                            </div>
                            <?php if ($modProgress === 100): ?>
                                <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-circle-check me-1"></i> Completed</span>
                            <?php elseif ($modProgress > 0): ?>
                                <span class="badge bg-warning-subtle text-warning"><?= $modProgress ?>% In Progress</span>
                            <?php endif; ?>
                        </div>

                        <p class="text-secondary small mb-3">
                            <?= e($mod['description']) ?>
                        </p>

                        <!-- Progress Bar for module -->
                        <?php if ($userId): ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between text-muted small mb-1">
                                    <span>Progress</span>
                                    <span><?= $modCompletedCount ?> / <?= $modSessionCount ?> Sessions</span>
                                </div>
                                <div class="progress-cyber">
                                    <div class="progress-cyber-bar" style="width: <?= $modProgress ?>%;"></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Session List in Module -->
                        <div class="list-group list-group-flush mb-3">
                            <?php foreach ($sessions as $ses): 
                                $isCompleted = in_array($ses['id'], $completedSessionIds);
                            ?>
                                <a href="<?= url('modules/session.php?id=' . $ses['id']) ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-2 py-2 bg-transparent text-secondary border-secondary-subtle">
                                    <div class="d-flex align-items-center gap-2 text-truncate">
                                        <span class="badge bg-secondary font-mono" style="font-size: 0.7rem;"><?= e($ses['session_code']) ?></span>
                                        <span class="text-truncate small"><?= e($ses['title']) ?></span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                        <small class="text-muted font-mono"><i class="fa-regular fa-clock me-1"></i><?= $ses['reading_time_mins'] ?>m</small>
                                        <?php if ($isCompleted): ?>
                                            <i class="fa-solid fa-circle-check text-success small"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-circle text-muted small"></i>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Jump Button -->
                    <div class="pt-2 border-top">
                        <?php if (!empty($sessions)): ?>
                            <a href="<?= url('modules/session.php?id=' . $sessions[0]['id']) ?>" class="btn btn-sm btn-outline-primary w-100">
                                <i class="fa-solid fa-book-open-reader me-1"></i> Open <?= e($mod['title']) ?> &rarr;
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
