<?php
/**
 * Database Status & Initializer Assistant
 */
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$message = '';
$statusType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['init_db'])) {
    try {
        $pdo = get_db();
        $sqlFile = __DIR__ . '/database/database.sql';
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            $sql = preg_replace('/CREATE DATABASE[^;]+;/i', '', $sql);
            $sql = preg_replace('/USE `?[a-zA-Z0-9_]+`?;/i', '', $sql);
            $pdo->exec($sql);
            $message = 'Database schema and initial seed data imported successfully!';
            $statusType = 'success';
        } else {
            $message = 'database/database.sql file not found.';
            $statusType = 'danger';
        }
    } catch (Exception $e) {
        $message = 'Error executing SQL import: ' . $e->getMessage();
        $statusType = 'danger';
    }
}

// Check current database tables
$tables = [];
$dbError = null;
try {
    $pdo = get_db();
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $dbError = $e->getMessage();
}

$pageTitle = "Database Installer & Status";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5 my-4">
    <div class="max-w-700 mx-auto">
        <div class="cyber-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="rounded-circle bg-primary-subtle text-primary mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 1.75rem;">
                    <i class="fa-solid fa-database"></i>
                </div>
                <h3 class="fw-bold mb-1">Database Deployment Status</h3>
                <p class="text-secondary small">Railway &amp; Cloud Environment Verification</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?= $statusType ?> mb-4">
                    <?= e($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($dbError): ?>
                <div class="alert alert-danger mb-4">
                    <strong>Connection Error:</strong> <?= e($dbError) ?>
                </div>
            <?php else: ?>
                <div class="p-3 rounded bg-secondary-subtle mb-4 border font-mono small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Connected Tables:</span>
                        <span class="fw-bold text-success"><?= count($tables) ?> Tables Found</span>
                    </div>
                    <div class="text-muted small">
                        <?= implode(', ', array_slice($tables, 0, 10)) ?><?= count($tables) > 10 ? '...' : '' ?>
                    </div>
                </div>

                <?php if (count($tables) >= 10): ?>
                    <div class="alert alert-success d-flex align-items-center mb-4">
                        <i class="fa-solid fa-circle-check me-2 fs-5"></i>
                        <div>Database is fully initialized and operational!</div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-4">
                        Tables seem missing or incomplete. Click below to initialize schema.
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= url('install.php') ?>" class="text-center">
                    <button type="submit" name="init_db" class="btn btn-primary px-4 py-2 me-2">
                        <i class="fa-solid fa-bolt me-1"></i> <?= count($tables) >= 10 ? 'Re-import / Repair Schema' : 'Initialize Database Now' ?>
                    </button>
                    <a href="<?= url('index.php') ?>" class="btn btn-outline-secondary px-4 py-2">
                        Go to Homepage &rarr;
                    </a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
