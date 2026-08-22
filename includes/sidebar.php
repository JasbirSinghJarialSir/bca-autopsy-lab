<?php
/**
 * Interactive Learning Sidebar Component for Modules & Sessions
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';

$currentSessionId = $currentSessionId ?? 0;
$userId = current_user_id();

$db = get_db();
$sidebarModules = $db->query("SELECT id, module_number, title, slug, icon FROM modules WHERE is_published = 1 ORDER BY sort_order ASC, module_number ASC")->fetchAll();

// Completed session IDs for current user
$completedSessionIds = [];
if ($userId) {
    $cStmt = $db->prepare("SELECT session_id FROM session_progress WHERE user_id = ? AND is_completed = 1");
    $cStmt->execute([$userId]);
    $completedSessionIds = $cStmt->fetchAll(PDO::FETCH_COLUMN);
}
?>
<aside class="learning-sidebar">
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
        <h6 class="mb-0 fw-bold text-uppercase" style="font-size: 0.825rem; letter-spacing: 0.5px;">
            <i class="fa-solid fa-list-check me-2 text-primary"></i> Course Roadmap
        </h6>
        <a href="<?= url('modules/index.php') ?>" class="text-muted" title="View Full Roadmap" style="font-size: 0.8rem;">
            Overview
        </a>
    </div>

    <div class="sidebar-modules-list">
        <?php foreach ($sidebarModules as $mod): 
            $sStmt = $db->prepare("SELECT id, session_code, title, slug, reading_time_mins FROM sessions WHERE module_id = ? AND is_published = 1 ORDER BY sort_order ASC, id ASC");
            $sStmt->execute([$mod['id']]);
            $modSessions = $sStmt->fetchAll();
            $isOpen = false;
            foreach ($modSessions as $ms) {
                if ($ms['id'] == $currentSessionId) {
                    $isOpen = true;
                    break;
                }
            }
        ?>
            <div class="module-group mb-2">
                <div class="sidebar-module-title d-flex align-items-center justify-content-between" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#sidebar-mod-<?= $mod['id'] ?>" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
                    <span class="text-truncate">
                        <i class="fa-solid <?= e($mod['icon']) ?> me-1 text-secondary" style="font-size: 0.75rem;"></i>
                        <?= e($mod['title']) ?>
                    </span>
                    <i class="fa-solid fa-chevron-down fs-xs text-muted"></i>
                </div>

                <div class="collapse <?= $isOpen ? 'show' : '' ?>" id="sidebar-mod-<?= $mod['id'] ?>">
                    <div class="py-1">
                        <?php foreach ($modSessions as $ses): 
                            $isDone = in_array($ses['id'], $completedSessionIds);
                            $isActive = ($ses['id'] == $currentSessionId);
                        ?>
                            <a href="<?= url('modules/session.php?id=' . $ses['id']) ?>" class="sidebar-session-link <?= $isActive ? 'active' : '' ?>">
                                <span class="d-flex align-items-center gap-2 text-truncate">
                                    <span class="badge bg-secondary-subtle text-secondary py-0 px-1 font-mono" style="font-size: 0.7rem;">
                                        <?= e($ses['session_code']) ?>
                                    </span>
                                    <span class="text-truncate" style="font-size: 0.825rem;">
                                        <?= e($ses['title']) ?>
                                    </span>
                                </span>
                                <span class="status-icon <?= $isDone ? 'completed' : 'text-muted' ?>">
                                    <?php if ($isDone): ?>
                                        <i class="fa-solid fa-circle-check text-success"></i>
                                    <?php else: ?>
                                        <i class="fa-regular fa-circle" style="font-size: 0.75rem;"></i>
                                    <?php endif; ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Quick Navigation Links at bottom of sidebar -->
    <div class="mt-4 pt-3 border-top">
        <a href="<?= url('practicals/index.php') ?>" class="btn btn-sm btn-outline-primary w-100 mb-2 text-start d-flex align-items-center justify-content-between">
            <span><i class="fa-solid fa-flask me-2"></i> 10 Practical Labs</span>
            <i class="fa-solid fa-arrow-right fs-xs"></i>
        </a>
        <a href="<?= url('quiz/final-assessment.php') ?>" class="btn btn-sm btn-outline-danger w-100 text-start d-flex align-items-center justify-content-between">
            <span><i class="fa-solid fa-award me-2"></i> Final Assessment</span>
            <i class="fa-solid fa-arrow-right fs-xs"></i>
        </a>
    </div>
</aside>
