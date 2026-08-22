<?php
/**
 * Landing Page — BCA Digital Forensics Lab
 */
$pageTitle = "Learn Digital Investigation with Autopsy";
$pageDesc = "An interactive practical learning environment taking BCA students from computer networks to digital forensic evidence analysis, investigation, and reporting.";
require_once __DIR__ . '/includes/header.php';

$db = get_db();

// Real-time statistics from database
$totalSessions = (int)$db->query("SELECT COUNT(*) FROM sessions WHERE is_published = 1")->fetchColumn();
$totalPracticals = (int)$db->query("SELECT COUNT(*) FROM practicals WHERE is_published = 1")->fetchColumn();
$totalQuizzes = (int)$db->query("SELECT COUNT(*) FROM quizzes WHERE is_published = 1")->fetchColumn();
$totalQuestions = (int)$db->query("SELECT COUNT(*) FROM quiz_questions")->fetchColumn();
?>

<!-- Hero Section -->
<section class="hero-section text-center text-lg-start">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3 bg-secondary-subtle border text-secondary small fw-semibold">
                    <span class="badge rounded-pill bg-primary">BCA Forensics</span>
                    <span>From Computer Networks to Digital Forensics</span>
                </div>
                <h1 class="hero-title">
                    BCA Digital Forensics Lab <br>
                    <span class="gradient-text">Learn Digital Investigation using Autopsy</span>
                </h1>
                <p class="hero-subtitle">
                    An interactive practical learning environment that takes you from basic forensic concepts and networking principles to evidence analysis, investigation, and audit-ready reporting.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="<?= url('modules/index.php') ?>" class="btn btn-primary btn-lg px-4 shadow-sm">
                        <i class="fa-solid fa-graduation-cap me-2"></i> Start Learning
                    </a>
                    <a href="<?= url('practicals/index.php') ?>" class="btn btn-outline-secondary btn-lg px-4 cyber-card border">
                        <i class="fa-solid fa-flask me-2 text-info"></i> Explore Practical Labs
                    </a>
                    <a href="<?= url('quiz/final-assessment.php') ?>" class="btn btn-outline-danger btn-lg px-4 cyber-card border">
                        <i class="fa-solid fa-circle-question me-2"></i> Diagnostic Quiz
                    </a>
                </div>
            </div>

            <!-- Hero Interactive Terminal Card -->
            <div class="col-lg-5">
                <div class="cyber-terminal shadow-lg">
                    <div class="terminal-header">
                        <span class="terminal-dot red"></span>
                        <span class="terminal-dot yellow"></span>
                        <span class="terminal-dot green"></span>
                        <span class="terminal-title">investigator-console ~ autopsy-case-01</span>
                    </div>
                    <div class="p-2 font-mono" style="font-size: 0.825rem; line-height: 1.6;">
                        <p class="mb-1 text-muted"># Initialize forensic verification</p>
                        <p class="mb-1 text-info"><span class="text-success">$</span> autopsy --case "CASE-2026-LAB" --source "evidence.raw"</p>
                        <p class="mb-1 text-light"><i class="fa-solid fa-check text-success me-1"></i> Data Source Integrity: SHA-256 Verified</p>
                        <p class="mb-1 text-light"><i class="fa-solid fa-check text-success me-1"></i> Ingest Pipelines: Recent Activity &amp; MFT Active</p>
                        <p class="mb-1 text-warning"><i class="fa-solid fa-bolt text-warning me-1"></i> Artifacts Discovered: 14 Browser History, 2 Deleted Files</p>
                        <p class="mb-0 text-cyan"><span class="text-success">$</span> correlate --timeline --utc-standard</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Row -->
<section class="py-5 bg-secondary-subtle border-bottom">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon cyan">
                        <i class="fa-solid fa-book-bookmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?= $totalSessions ?></div>
                        <div class="stat-label">Learning Sessions</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon emerald">
                        <i class="fa-solid fa-flask-vial"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?= $totalPracticals ?></div>
                        <div class="stat-label">Practical Labs</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?= $totalQuestions ?>+</div>
                        <div class="stat-label">Quiz Questions</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-icon amber">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <div class="stat-value">10</div>
                        <div class="stat-label">Viva Modules</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7-Step Pedagogical Workflow -->
<section class="py-5">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-5">
            <span class="badge-cyber cyan mb-2"><i class="fa-solid fa-brain"></i> Educational Philosophy</span>
            <h2 class="fw-bold">Structured 7-Step Forensic Learning Path</h2>
            <p class="text-secondary">Every session is crafted to bridge theoretical concepts directly with hands-on tool execution and critical reasoning.</p>
        </div>

        <div class="row g-3">
            <?php
            $steps = [
                ['step' => '1', 'title' => 'Learn Concept', 'desc' => 'Understand the core forensic topic explained in clear, simple BCA terms.', 'icon' => 'fa-lightbulb', 'color' => 'cyan'],
                ['step' => '2', 'title' => 'Why It Matters', 'desc' => 'Discover its real-world importance in legal and cyber investigation.', 'icon' => 'fa-shield-halved', 'color' => 'purple'],
                ['step' => '3', 'title' => 'Network Bridge', 'desc' => 'Connect endpoint artifacts directly with Computer Networks principles.', 'icon' => 'fa-network-wired', 'color' => 'indigo'],
                ['step' => '4', 'title' => 'Guided Demo', 'desc' => 'Follow clear, step-by-step actions inside the Autopsy interface.', 'icon' => 'fa-desktop', 'color' => 'blue'],
                ['step' => '5', 'title' => 'Hands-On Lab', 'desc' => 'Execute practical activities on safe synthetic forensic disk images.', 'icon' => 'fa-flask', 'color' => 'emerald'],
                ['step' => '6', 'title' => 'Investigate & Quiz', 'desc' => 'Solve an investigator challenge and test comprehension with MCQs.', 'icon' => 'fa-magnifying-glass', 'color' => 'amber'],
                ['step' => '7', 'title' => 'Submit & Reflect', 'desc' => 'Document findings in observation worksheets and generate reports.', 'icon' => 'fa-file-signature', 'color' => 'danger'],
            ];
            foreach ($steps as $st): ?>
                <div class="col-md-6 col-lg">
                    <div class="cyber-card h-100 p-3 text-center">
                        <div class="rounded-circle bg-<?= $st['color'] ?>-subtle text-<?= $st['color'] ?> mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.1rem;">
                            <i class="fa-solid <?= $st['icon'] ?>"></i>
                        </div>
                        <h6 class="fw-bold mb-1" style="font-size: 0.9rem;"><?= $st['title'] ?></h6>
                        <p class="text-muted small mb-0"><?= $st['desc'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Visual Roadmap -->
<section class="py-5 bg-secondary-subtle border-top border-bottom">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="badge-cyber purple mb-2"><i class="fa-solid fa-route"></i> Roadmap</span>
                <h2 class="fw-bold mb-3">Your Journey from Fundamentals to Forensic Specialist</h2>
                <p class="text-secondary mb-4">
                    Our curriculum is designed for BCA students who understand basic networking and OS concepts, guiding you progressively through evidence acquisition, artifact parsing, and capstone investigation.
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-circle-check text-success fs-5 mt-1"></i>
                        <div>
                            <h6 class="mb-0 fw-semibold">Non-destructive Analysis</h6>
                            <small class="text-muted">Master the golden rule of working on bit-stream images rather than original evidence.</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <i class="fa-solid fa-circle-check text-success fs-5 mt-1"></i>
                        <div>
                            <h6 class="mb-0 fw-semibold">Objective Reasoning</h6>
                            <small class="text-muted">Learn to strictly distinguish between Fact, Observation, Inference, and Conclusion.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="cyber-card p-4">
                    <div class="learning-roadmap">
                        <?php
                        $path = [
                            ['title' => 'Computer Fundamentals & OS', 'sub' => 'Files, folders, hex representations, and storage concepts'],
                            ['title' => 'Computer Networks', 'sub' => 'IP addressing, URLs, DNS resolution, and TCP/UDP communication'],
                            ['title' => 'Cyber Security Principles', 'sub' => 'Threat models, access control, and incident detection'],
                            ['title' => 'Digital Forensics Foundations', 'sub' => 'Evidence types, Chain of Custody, and SHA-256 hash integrity'],
                            ['title' => 'Autopsy Investigation & Ingest', 'sub' => 'Data sources, Ingest modules, and Solr keyword indexing'],
                            ['title' => 'Evidence & Artifact Analysis', 'sub' => 'Deleted files, browser SQLite history, metadata, and timeline reconstruction'],
                            ['title' => 'Formal Forensic Reporting', 'sub' => 'Executive summaries, itemized evidence tables, and audit documentation'],
                        ];
                        foreach ($path as $idx => $p): ?>
                            <div class="roadmap-step">
                                <div class="roadmap-badge"><?= $idx + 1 ?></div>
                                <div>
                                    <h6 class="mb-1 fw-bold"><?= $p['title'] ?></h6>
                                    <p class="text-muted small mb-0"><?= $p['sub'] ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5 text-center">
    <div class="container">
        <div class="cyber-card p-5 border-primary mx-auto max-w-800" style="background: radial-gradient(circle at center, var(--cyber-cyan-light), transparent 70%), var(--bg-card);">
            <h2 class="fw-bold mb-3">Ready to Begin Your Forensic Investigation?</h2>
            <p class="text-secondary mb-4">
                Access interactive learning sessions, conduct hands-on Autopsy practicals, and generate your printable investigation worksheets.
            </p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="<?= url('modules/index.php') ?>" class="btn btn-primary px-4 py-2">
                    <i class="fa-solid fa-play me-2"></i> Start Module 0
                </a>
                <a href="<?= url('register.php') ?>" class="btn btn-outline-secondary px-4 py-2 cyber-card">
                    <i class="fa-solid fa-user-plus me-2"></i> Create Student Account
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
