<?php
/**
 * Admin: System Settings & Platform Configuration
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    if (!verify_csrf()) {
        set_flash('danger', 'Security token invalid.');
    } else {
        $settingsToSave = [
            'site_title' => trim($_POST['site_title'] ?? 'BCA Digital Forensics Lab'),
            'site_subtitle' => trim($_POST['site_subtitle'] ?? 'Learn Digital Investigation with Autopsy'),
            'faculty_name' => trim($_POST['faculty_name'] ?? 'Mr. Jasbir Singh'),
            'faculty_designation' => trim($_POST['faculty_designation'] ?? 'HoD, Computer Science'),
            'faculty_institution' => trim($_POST['faculty_institution'] ?? 'Department of Computer Applications'),
            'pass_percentage' => (string)max(10, min(100, (int)($_POST['pass_percentage'] ?? 60))),
            'enforce_prerequisites' => isset($_POST['enforce_prerequisites']) ? '1' : '0',
            'allow_registration' => isset($_POST['allow_registration']) ? '1' : '0',
            'autopsy_recommended_version' => trim($_POST['autopsy_recommended_version'] ?? 'Autopsy 4.3.0')
        ];

        foreach ($settingsToSave as $key => $val) {
            $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            $stmt->execute([$key, $val]);
        }

        set_flash('success', 'System settings updated successfully.');
    }
    header("Location: " . url('admin/settings.php'));
    exit;
}

$pageTitle = "System Settings — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">System Settings</li>
        </ol>
    </nav>

    <div class="max-w-800 mx-auto">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="fw-bold mb-1">Platform Settings &amp; Configuration</h3>
                <p class="text-secondary small mb-0">Configure academic details, quiz pass percentages, and LMS policies</p>
            </div>
        </div>

        <?= display_alerts() ?>

        <div class="cyber-card p-4 border-primary">
            <form method="POST" action="<?= url('admin/settings.php') ?>">
                <?= csrf_field() ?>

                <!-- Platform Branding -->
                <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-desktop me-2"></i> Branding &amp; Headers</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Site Main Title</label>
                        <input type="text" name="site_title" class="form-control" value="<?= e(get_setting('site_title', 'BCA Digital Forensics Lab')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Site Subtitle</label>
                        <input type="text" name="site_subtitle" class="form-control" value="<?= e(get_setting('site_subtitle', 'Learn Digital Investigation with Autopsy')) ?>" required>
                    </div>
                </div>

                <!-- Academic Attribution -->
                <h5 class="fw-bold text-purple mb-3"><i class="fa-solid fa-user-tie me-2"></i> Faculty &amp; Department Attribution</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Faculty Lead Name</label>
                        <input type="text" name="faculty_name" class="form-control" value="<?= e(get_setting('faculty_name', 'Mr. Jasbir Singh')) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Designation</label>
                        <input type="text" name="faculty_designation" class="form-control" value="<?= e(get_setting('faculty_designation', 'HoD, Computer Science')) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Department / Institution</label>
                        <input type="text" name="faculty_institution" class="form-control" value="<?= e(get_setting('faculty_institution', 'Department of Computer Applications')) ?>" required>
                    </div>
                </div>

                <!-- Assessment Rules -->
                <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-sliders me-2"></i> Assessment &amp; LMS Rules</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Default Passing Mark Percentage (%)</label>
                        <input type="number" name="pass_percentage" class="form-control font-mono" min="10" max="100" value="<?= e(get_setting('pass_percentage', '60')) ?>" required>
                        <div class="form-text small">Default requirement for quizzes and the capstone assessment.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Recommended Autopsy Version</label>
                        <input type="text" name="autopsy_recommended_version" class="form-control font-mono" value="<?= e(get_setting('autopsy_recommended_version', 'Autopsy 4.3.0')) ?>" required>
                    </div>
                </div>

                <div class="p-3 rounded bg-secondary-subtle mb-4 border">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="allow_registration" id="allow_reg" value="1" <?= get_setting('allow_registration', '1') == '1' ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="allow_reg">Allow new student self-registration</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="enforce_prerequisites" id="enforce_prereq" value="1" <?= get_setting('enforce_prerequisites', '0') == '1' ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold" for="enforce_prereq">Enforce module prerequisites (Locks future modules until previous is complete)</label>
                    </div>
                </div>

                <button type="submit" name="save_settings" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-2"></i> Save System Configuration
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
