<?php
/**
 * Student Registration Page
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    header("Location: " . url('student/dashboard.php'));
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Security token expired. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $rollNo = trim($_POST['roll_no'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $classSem = trim($_POST['class_semester'] ?? 'BCA 4th Semester');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if (empty($name) || strlen($name) < 2) {
            $errors[] = 'Please enter your full student name.';
        }
        if (empty($rollNo)) {
            $errors[] = 'Please enter your student Roll Number / University ID.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please provide a valid email address.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Password must be at least 6 characters long.';
        }
        if ($password !== $passwordConfirm) {
            $errors[] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $db = get_db();
            // Check if email or roll number already exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? OR roll_no = ?");
            $stmt->execute([$email, $rollNo]);
            if ($stmt->fetch()) {
                $errors[] = 'An account with that email address or roll number already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $db->prepare("INSERT INTO users (name, roll_no, email, password_hash, class_semester, role) VALUES (?, ?, ?, ?, ?, 'student')");
                $ins->execute([$name, $rollNo, $email, $hash, $classSem]);
                $newId = (int)$db->lastInsertId();

                // Fetch new user and log them in
                $userStmt = $db->prepare("SELECT * FROM users WHERE id = ?");
                $userStmt->execute([$newId]);
                $newUser = $userStmt->fetch();

                login_user($newUser);
                set_flash('success', "Welcome to BCA Digital Forensics Lab, {$name}! Your account is ready.");
                header("Location: " . url('student/dashboard.php'));
                exit;
            }
        }
    }
}

$pageTitle = "Student Registration — BCA Forensics";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5 my-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="cyber-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary-subtle text-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; font-size: 1.5rem;">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <h3 class="fw-bold mb-1">Student Registration</h3>
                    <p class="text-secondary small">Join the BCA Digital Forensics practical learning platform</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger mb-4" role="alert">
                        <ul class="mb-0 small ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('register.php') ?>">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Full Name *</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Rahul Sharma" required value="<?= e($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Roll Number / Student ID *</label>
                            <input type="text" name="roll_no" class="form-control font-mono" placeholder="e.g. BCA-2024-042" required value="<?= e($_POST['roll_no'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Email Address *</label>
                            <input type="email" name="email" class="form-control" placeholder="student@example.com" required value="<?= e($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Class / Semester</label>
                            <select name="class_semester" class="form-select">
                                <option value="BCA 4th Semester">BCA 4th Semester</option>
                                <option value="BCA 5th Semester">BCA 5th Semester</option>
                                <option value="BCA 6th Semester">BCA 6th Semester</option>
                                <option value="BCA 1st Year">BCA 1st Year</option>
                                <option value="MCA / Postgrad">MCA / Postgrad</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Password *</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Confirm Password *</label>
                            <input type="password" name="password_confirm" class="form-control" placeholder="Re-enter password" required>
                        </div>
                    </div>

                    <div class="form-check mb-4 small text-secondary">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required checked>
                        <label class="form-check-label" for="termsCheck">
                            I agree to adhere to the <a href="<?= url('ethics.php') ?>" target="_blank">Digital Forensics Ethics Code</a> and analyze only authorized educational datasets.
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 mb-3 fw-semibold">
                        <i class="fa-solid fa-id-card me-2"></i> Complete Registration
                    </button>
                </form>

                <div class="text-center small text-secondary">
                    Already registered? <a href="<?= url('login.php') ?>" class="fw-semibold text-primary">Login here</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
