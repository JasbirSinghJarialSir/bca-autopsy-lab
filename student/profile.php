<?php
/**
 * Student Profile & Account Security Management
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();
$currentUser = current_user();
$userId = (int)$currentUser['id'];
$db = get_db();

$success = '';
$error = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    if (!verify_csrf()) {
        $error = 'Security token invalid. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $rollNo = trim($_POST['roll_no'] ?? '');
        $classSem = trim($_POST['class_semester'] ?? '');

        if (empty($name)) {
            $error = 'Name cannot be blank.';
        } else {
            $upd = $db->prepare("UPDATE users SET name = ?, roll_no = ?, class_semester = ? WHERE id = ?");
            $upd->execute([$name, $rollNo, $classSem, $userId]);
            $_SESSION['user_name'] = $name;
            $_SESSION['user_roll_no'] = $rollNo;
            $success = 'Profile details updated successfully.';
        }
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    if (!verify_csrf()) {
        $error = 'Security token invalid.';
    } else {
        $currentPass = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';

        // Verify current password
        $pStmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $pStmt->execute([$userId]);
        $currHash = $pStmt->fetchColumn();

        if (!password_verify($currentPass, $currHash)) {
            $error = 'Current password entered is incorrect.';
        } elseif (strlen($newPass) < 6) {
            $error = 'New password must be at least 6 characters long.';
        } elseif ($newPass !== $confirmPass) {
            $error = 'New passwords do not match.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $updPass = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $updPass->execute([$newHash, $userId]);
            $success = 'Password changed successfully.';
            log_user_activity($userId, 'password_change', 'User updated account password.');
        }
    }
}

// Re-fetch fresh user
$currentUser = current_user();

$pageTitle = "My Profile & Settings";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('index.php') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= url('student/dashboard.php') ?>">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Profile &amp; Settings</li>
        </ol>
    </nav>

    <div class="max-w-800 mx-auto">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold fs-3" style="width: 64px; height: 64px;">
                <?= strtoupper(substr($currentUser['name'], 0, 1)) ?>
            </div>
            <div>
                <h3 class="fw-bold mb-1"><?= e($currentUser['name']) ?></h3>
                <div class="text-secondary small font-mono">
                    <?= e($currentUser['email']) ?> • <?= e($currentUser['role'] === 'admin' ? 'Administrator' : ($currentUser['roll_no'] ?: 'Student')) ?>
                </div>
            </div>
        </div>

        <?= display_alerts() ?>

        <?php if ($success): ?>
            <div class="alert alert-success d-flex align-items-center mb-4">
                <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                <div><?= e($success) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger d-flex align-items-center mb-4">
                <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                <div><?= e($error) ?></div>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Profile Details Form -->
            <div class="col-md-6">
                <div class="cyber-card p-4 h-100">
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-user-pen me-2"></i> Edit Student Profile</h5>
                    <form method="POST" action="<?= url('student/profile.php') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= e($currentUser['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Roll Number / Student ID</label>
                            <input type="text" name="roll_no" class="form-control font-mono" value="<?= e($currentUser['roll_no']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Class / Semester</label>
                            <input type="text" name="class_semester" class="form-control" value="<?= e($currentUser['class_semester']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email Address (Read-Only)</label>
                            <input type="email" class="form-control text-muted" value="<?= e($currentUser['email']) ?>" readonly>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary btn-sm px-3">
                            <i class="fa-solid fa-save me-1"></i> Update Details
                        </button>
                    </form>
                </div>
            </div>

            <!-- Password Change Form -->
            <div class="col-md-6">
                <div class="cyber-card p-4 h-100">
                    <h5 class="fw-bold text-danger mb-3"><i class="fa-solid fa-key me-2"></i> Change Password</h5>
                    <form method="POST" action="<?= url('student/profile.php') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Current Password</label>
                            <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">New Password</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Min. 6 characters" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Re-type new password" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-danger btn-sm px-3">
                            <i class="fa-solid fa-lock me-1"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
