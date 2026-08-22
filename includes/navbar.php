<?php
/**
 * Navigation Bar Component
 */
$currentUser = current_user();
$currentScript = $_SERVER['SCRIPT_NAME'] ?? '';
?>
<nav class="navbar navbar-expand-xl cyber-navbar">
    <div class="container-fluid px-lg-4">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('index.php') ?>">
            <div class="brand-badge d-flex align-items-center gap-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>BCA</span>
            </div>
            <div class="d-flex flex-column">
                <span class="brand-text">Digital Forensics Lab</span>
            </div>
        </a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMainContent" aria-controls="navbarMainContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars text-secondary fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMainContent">
            <!-- Left / Center Navigation Links -->
            <ul class="navbar-nav me-auto mb-2 mb-xl-0 ms-xl-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentScript, 'modules/') !== false ? 'active' : '' ?>" href="<?= url('modules/index.php') ?>">
                        <i class="fa-solid fa-book-open me-1"></i> Modules
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentScript, 'practicals/') !== false ? 'active' : '' ?>" href="<?= url('practicals/index.php') ?>">
                        <i class="fa-solid fa-flask me-1"></i> Practical Labs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentScript, 'quiz/') !== false ? 'active' : '' ?>" href="<?= url('quiz/index.php') ?>">
                        <i class="fa-solid fa-circle-question me-1"></i> Quizzes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentScript, 'network-forensics.php') !== false ? 'active' : '' ?>" href="<?= url('network-forensics.php') ?>">
                        <i class="fa-solid fa-network-wired me-1"></i> Networks &rarr; Forensics
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentScript, 'glossary.php') !== false ? 'active' : '' ?>" href="<?= url('glossary.php') ?>">
                        <i class="fa-solid fa-book-bookmark me-1"></i> Glossary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($currentScript, 'ethics.php') !== false ? 'active' : '' ?>" href="<?= url('ethics.php') ?>">
                        <i class="fa-solid fa-scale-balanced me-1"></i> Ethics
                    </a>
                </li>
            </ul>

            <!-- Right Controls: Global Search, Theme Switcher, Auth Menu -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Search Form -->
                <form action="<?= url('search.php') ?>" method="GET" class="d-none d-md-flex align-items-center position-relative">
                    <input type="text" name="q" id="global-search-input" class="form-control form-control-sm pe-5" placeholder="Search topics, terms..." style="width: 210px; border-radius: 20px; font-size: 0.85rem;" autocomplete="off">
                    <button type="submit" class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-muted pe-2 py-0 border-0">
                        <i class="fa-solid fa-magnifying-glass fs-6"></i>
                    </button>
                </form>

                <!-- Theme Toggle Button -->
                <button class="btn-theme-toggle" type="button" title="Toggle Light / Dark Mode" aria-label="Toggle Theme">
                    <i class="fa-solid fa-sun theme-icon"></i>
                </button>

                <!-- Auth Navigation -->
                <?php if ($currentUser): ?>
                    <div class="dropdown">
                        <button class="btn btn-sm cyber-card py-1 px-3 d-flex align-items-center gap-2 dropdown-toggle border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="badge rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 26px; height: 26px; font-size: 0.75rem;">
                                <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
                            </span>
                            <span class="d-none d-sm-inline font-weight-semibold text-truncate" style="max-width: 120px;">
                                <?= e($currentUser['name']) ?>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border">
                            <li class="dropdown-header">
                                <strong><?= e($currentUser['name']) ?></strong><br>
                                <small class="text-muted"><?= e($currentUser['role'] === 'admin' ? 'Administrator' : ($currentUser['roll_no'] ?: 'Student')) ?></small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="<?= url('student/dashboard.php') ?>">
                                    <i class="fa-solid fa-gauge-high me-2 text-primary"></i> Student Dashboard
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= url('student/submissions.php') ?>">
                                    <i class="fa-solid fa-clipboard-check me-2 text-success"></i> My Worksheets
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= url('student/report.php') ?>">
                                    <i class="fa-solid fa-file-pdf me-2 text-purple"></i> Practical Report
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= url('student/profile.php') ?>">
                                    <i class="fa-solid fa-user-gear me-2 text-info"></i> Profile & Settings
                                </a>
                            </li>
                            <?php if (is_admin()): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger fw-semibold" href="<?= url('admin/index.php') ?>">
                                        <i class="fa-solid fa-lock me-2"></i> Admin Panel
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?= url('logout.php') ?>">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= url('login.php') ?>" class="btn btn-sm btn-outline-secondary px-3">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                    </a>
                    <a href="<?= url('register.php') ?>" class="btn btn-sm btn-primary px-3">
                        <i class="fa-solid fa-user-plus me-1"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
