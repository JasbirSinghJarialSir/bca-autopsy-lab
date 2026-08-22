<?php
/**
 * Global Page Footer Component
 */
require_once __DIR__ . '/../config/app.php';
?>
<footer class="cyber-footer">
    <div class="container">
        <div class="row g-4 mb-4">
            <!-- Col 1: Platform Branding -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="brand-badge d-flex align-items-center gap-1">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>BCA</span>
                    </div>
                    <span class="brand-text"><?= SITE_NAME ?></span>
                </div>
                <p class="text-secondary small mb-3">
                    An interactive practical learning environment that takes BCA students from fundamental computer networking and OS concepts to digital evidence analysis, forensic investigation, and formal reporting.
                </p>
                <div class="d-flex align-items-center gap-2 text-muted small">
                    <span class="badge bg-secondary-subtle text-secondary font-mono">Autopsy 4.3.0 Ready</span>
                    <span>•</span>
                    <span class="badge bg-secondary-subtle text-secondary font-mono">PHP 8 / MySQL</span>
                </div>
            </div>

            <!-- Col 2: Learning Tracks -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-uppercase fw-bold text-primary mb-3 small" style="letter-spacing: 0.5px;">Curriculum</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li><a href="<?= url('modules/index.php') ?>" class="text-secondary hover-primary">Module Roadmap</a></li>
                    <li><a href="<?= url('practicals/index.php') ?>" class="text-secondary hover-primary">10 Practical Labs</a></li>
                    <li><a href="<?= url('quiz/index.php') ?>" class="text-secondary hover-primary">Module Quizzes</a></li>
                    <li><a href="<?= url('quiz/final-assessment.php') ?>" class="text-secondary hover-primary">Final Assessment</a></li>
                    <li><a href="<?= url('student/report.php') ?>" class="text-secondary hover-primary">Practical Report</a></li>
                </ul>
            </div>

            <!-- Col 3: Academic Resources -->
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="text-uppercase fw-bold text-primary mb-3 small" style="letter-spacing: 0.5px;">Resources</h6>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li><a href="<?= url('network-forensics.php') ?>" class="text-secondary hover-primary">Networks to Forensics</a></li>
                    <li><a href="<?= url('glossary.php') ?>" class="text-secondary hover-primary">Forensic Glossary</a></li>
                    <li><a href="<?= url('ethics.php') ?>" class="text-secondary hover-primary">Ethics & Legal Notice</a></li>
                    <li><a href="https://www.autopsy.com/download/" target="_blank" rel="noopener noreferrer" class="text-secondary hover-primary">Download Autopsy <i class="fa-solid fa-arrow-up-right-from-square fs-xs ms-1"></i></a></li>
                    <li><a href="https://sleuthkit.org/" target="_blank" rel="noopener noreferrer" class="text-secondary hover-primary">The Sleuth Kit Docs <i class="fa-solid fa-arrow-up-right-from-square fs-xs ms-1"></i></a></li>
                </ul>
            </div>

            <!-- Col 4: Faculty & Department Lead -->
            <div class="col-lg-3 col-md-6">
                <div class="cyber-card p-3 border">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; font-size: 1.1rem;">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold"><?= e(FACULTY_NAME) ?></h6>
                            <small class="text-primary fw-medium"><?= e(FACULTY_DESIGNATION) ?></small>
                        </div>
                    </div>
                    <p class="text-muted small mb-0">
                        <?= e(FACULTY_INSTITUTION) ?>
                    </p>
                </div>
            </div>
        </div>

        <hr class="border-secondary-subtle my-4">

        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between text-muted small gap-2">
            <div>
                &copy; <?= date('Y') ?> <strong><?= SITE_NAME ?></strong>. Designed for academic learning and practical exposure in Digital Forensics.
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= url('ethics.php') ?>" class="text-muted">Ethics Code</a>
                <span>•</span>
                <span class="font-mono text-xs">v<?= APP_VERSION ?></span>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS Engine Files -->
<script src="<?= url('assets/js/main.js') ?>"></script>
<script src="<?= url('assets/js/quiz.js') ?>"></script>
<script src="<?= url('assets/js/worksheet.js') ?>"></script>
</body>
</html>
