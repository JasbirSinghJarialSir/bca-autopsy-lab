<?php
/**
 * Digital Forensics Ethics and Legal Code of Conduct
 */
$pageTitle = "Digital Forensics Ethics & Legal Notice";
$pageDesc = "Professional Code of Conduct, legal responsibilities, and ethical principles for digital forensics students and practitioners.";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Header Banner -->
    <div class="text-center max-w-800 mx-auto mb-5">
        <span class="badge-cyber danger mb-2"><i class="fa-solid fa-scale-balanced"></i> Code of Ethics</span>
        <h1 class="fw-bold">Digital Forensics Ethics &amp; Legal Notice</h1>
        <p class="text-secondary fs-6">
            Standards of professional conduct, legal authorization, and evidence integrity in academic cyber-investigation.
        </p>
    </div>

    <!-- Official Ethics Declaration Banner -->
    <div class="pedagogy-box warning-box p-4 mb-5 border-3">
        <div class="box-header fs-5 mb-3 text-danger">
            <i class="fa-solid fa-triangle-exclamation"></i> Mandatory Ethical &amp; Academic Notice
        </div>
        <p class="fs-6 fw-semibold text-primary mb-2">
            "This platform is intended exclusively for education, scientific research, and authorized digital-forensic investigation. Students should analyze ONLY datasets, devices, or forensic images for which they have explicit, written permission."
        </p>
        <p class="small text-muted mb-0">
            Digital Forensics is a discipline of truth, justice, and verifiable facts. Misusing forensic tools for unauthorized surveillance, unauthorized data access, or evidence tampering violates both academic regulations and cyber legislation.
        </p>
    </div>

    <!-- 4 Pillars of Forensic Ethics -->
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="cyber-card h-100 p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-primary-subtle text-primary p-3 fs-4">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h5 class="fw-bold mb-0">1. Evidence Integrity &amp; Objectivity</h5>
                </div>
                <p class="text-secondary small mb-0">
                    An examiner must remain completely unbiased. Never alter evidence, suppress exculpatory findings, or exaggerate conclusions to support a preconceived narrative. All statements must be mathematically and technically verifiable.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cyber-card h-100 p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-success-subtle text-success p-3 fs-4">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <h5 class="fw-bold mb-0">2. Privacy &amp; Confidentiality</h5>
                </div>
                <p class="text-secondary small mb-0">
                    During investigations, examiners frequently encounter personal photos, private emails, and financial records. Examiners must treat all non-pertinent personal data with strict confidentiality and never disclose private user information.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cyber-card h-100 p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-purple-subtle text-purple p-3 fs-4">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <h5 class="fw-bold mb-0">3. Explicit Legal Authorization</h5>
                </div>
                <p class="text-secondary small mb-0">
                    Never connect forensic imaging tools or inspect personal devices belonging to classmates, faculty, or external organizations without a formal written mandate, consent, or court warrant.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="cyber-card h-100 p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-danger-subtle text-danger p-3 fs-4">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <h5 class="fw-bold mb-0">4. Prohibition of Offensive Misuse</h5>
                </div>
                <p class="text-secondary small mb-0">
                    This platform does NOT teach or support unauthorized password cracking, credential theft, malware distribution, or anti-forensic evidence wiping. Educational lab work must be conducted on synthetic datasets only.
                </p>
            </div>
        </div>
    </div>

    <!-- Student Pledge Card -->
    <div class="cyber-card p-4 text-center max-w-700 mx-auto">
        <h5 class="fw-bold mb-2">Academic Honor Pledge</h5>
        <p class="text-secondary small mb-3">
            By using the BCA Digital Forensics Lab platform, every student pledges to conduct forensic analysis ethically, preserve evidence integrity, and uphold university honor codes.
        </p>
        <a href="<?= url('modules/index.php') ?>" class="btn btn-primary btn-sm px-4">
            <i class="fa-solid fa-check me-2"></i> I Understand &amp; Agree &rarr; Proceed to Learning
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
