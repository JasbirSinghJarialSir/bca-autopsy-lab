<?php
/**
 * User Login Page (Student & Administrator)
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    header("Location: " . url(is_admin() ? 'admin/index.php' : 'student/dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid security token. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Please enter both your email address and password.';
        } else {
            $db = get_db();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                login_user($user);
                $redirect = $_SESSION['redirect_after_login'] ?? ($user['role'] === 'admin' ? url('admin/index.php') : url('student/dashboard.php'));
                unset($_SESSION['redirect_after_login']);
                header("Location: " . $redirect);
                exit;
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        }
    }
}

$pageTitle = "Login — Student & Faculty Portal";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5 my-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="cyber-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary-subtle text-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.5rem;">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Welcome Back</h3>
                    <p class="text-secondary small">Login to access your BCA forensic laboratory workspace</p>
                </div>

                <?= display_alerts() ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                        <div><?= e($error) ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('login.php') ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary-subtle border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                            <input type="email" name="email" id="email" class="form-control border-start-0" placeholder="student@bcalab.edu" required autofocus value="<?= e($_POST['email'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-secondary-subtle border-end-0"><i class="fa-solid fa-key text-muted"></i></span>
                            <input type="password" name="password" id="password" class="form-control border-start-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 mb-3 fw-semibold">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Log In
                    </button>
                </form>

                <!-- Quick Demo Login Presets -->
                <div class="p-3 rounded bg-secondary-subtle small mb-4 border">
                    <div class="fw-bold mb-2 text-primary d-flex align-items-center justify-content-between">
                        <span><i class="fa-solid fa-key me-1"></i> Quick Demo Accounts</span>
                        <span class="badge bg-secondary">Pre-seeded</span>
                    </div>
                    <div class="d-flex flex-column gap-2 font-mono" style="font-size: 0.775rem;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Admin: <code>admin@bcalab.edu</code></span>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" onclick="setCredentials('admin@bcalab.edu', 'Admin@12345')">Fill</button>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Student: <code>student@bcalab.edu</code></span>
                            <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2" onclick="setCredentials('student@bcalab.edu', 'Student@12345')">Fill</button>
                        </div>
                    </div>
                </div>

                <div class="text-center small text-secondary">
                    Don't have an account? <a href="<?= url('register.php') ?>" class="fw-semibold text-primary">Register as Student</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setCredentials(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
