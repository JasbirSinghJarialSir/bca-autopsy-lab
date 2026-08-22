<?php
/**
 * Admin: Modules Management
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Actions (Create / Edit / Toggle Publish)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('danger', 'Security token invalid.');
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create' || $action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $modNum = (int)$_POST['module_number'];
            $title = trim($_POST['title'] ?? '');
            $slug = trim($_POST['slug'] ?? '') ?: 'module-' . $modNum;
            $desc = trim($_POST['description'] ?? '');
            $icon = trim($_POST['icon'] ?? 'fa-shield-halved');
            $sortOrder = (int)($_POST['sort_order'] ?? $modNum);
            $isPublished = isset($_POST['is_published']) ? 1 : 0;

            if ($action === 'create') {
                $ins = $db->prepare("INSERT INTO modules (module_number, title, slug, description, icon, sort_order, is_published) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $ins->execute([$modNum, $title, $slug, $desc, $icon, $sortOrder, $isPublished]);
                set_flash('success', 'Module created successfully.');
            } else {
                $upd = $db->prepare("UPDATE modules SET module_number = ?, title = ?, slug = ?, description = ?, icon = ?, sort_order = ?, is_published = ? WHERE id = ?");
                $upd->execute([$modNum, $title, $slug, $desc, $icon, $sortOrder, $isPublished, $id]);
                set_flash('success', 'Module updated successfully.');
            }
        } elseif ($action === 'toggle_publish') {
            $id = (int)$_POST['id'];
            $db->prepare("UPDATE modules SET is_published = NOT is_published WHERE id = ?")->execute([$id]);
            set_flash('info', 'Module publish status toggled.');
        }
    }
    header("Location: " . url('admin/modules.php'));
    exit;
}

// Fetch all modules
$modules = $db->query("
    SELECT m.*, (SELECT COUNT(*) FROM sessions WHERE module_id = m.id) as session_count
    FROM modules m
    ORDER BY sort_order ASC, module_number ASC
")->fetchAll();

$pageTitle = "Manage Modules — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Manage Modules</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Module Curriculum Manager</h3>
            <p class="text-secondary small mb-0">Organize and manage the core forensic learning modules</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#moduleModal" onclick="resetModuleModal()">
                <i class="fa-solid fa-plus me-1"></i> Add New Module
            </button>
        </div>
    </div>

    <?= display_alerts() ?>

    <!-- Modules Table -->
    <div class="cyber-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">Mod #</th>
                        <th>Module Title</th>
                        <th>Icon</th>
                        <th>Sessions</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($modules as $m): ?>
                        <tr>
                            <td class="font-mono fw-bold">Mod <?= $m['module_number'] ?></td>
                            <td>
                                <strong><?= e($m['title']) ?></strong><br>
                                <small class="text-muted"><?= e(substr($m['description'], 0, 75)) ?>...</small>
                            </td>
                            <td><i class="fa-solid <?= e($m['icon']) ?> text-primary"></i> <small class="font-mono text-muted"><?= e($m['icon']) ?></small></td>
                            <td><span class="badge bg-secondary-subtle text-secondary"><?= $m['session_count'] ?> Sessions</span></td>
                            <td>
                                <?php if ($m['is_published']): ?>
                                    <span class="badge bg-success-subtle text-success">Published</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-muted">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-xs btn-outline-primary py-1 px-2 me-1" onclick='editModule(<?= json_encode($m) ?>)'>
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>
                                <form method="POST" action="<?= url('admin/modules.php') ?>" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="toggle_publish">
                                    <input type="hidden" name="id" value="<?= $m['id'] ?>">
                                    <button type="submit" class="btn btn-xs btn-outline-secondary py-1 px-2">
                                        <?= $m['is_published'] ? 'Unpublish' : 'Publish' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Add / Edit Module -->
<div class="modal fade" id="moduleModal" tabindex="-1" aria-labelledby="moduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-card border">
            <form method="POST" action="<?= url('admin/modules.php') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" id="modal-action" value="create">
                <input type="hidden" name="id" id="modal-id" value="">

                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="moduleModalLabel">Add / Edit Module</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Module #</label>
                            <input type="number" name="module_number" id="modal-mod-num" class="form-control" required min="0">
                        </div>
                        <div class="col-8">
                            <label class="form-label small fw-semibold">Sort Order</label>
                            <input type="number" name="sort_order" id="modal-sort-order" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Module Title *</label>
                        <input type="text" name="title" id="modal-title" class="form-control" placeholder="e.g. Module 0 — Getting Ready" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">URL Slug</label>
                        <input type="text" name="slug" id="modal-slug" class="form-control font-mono" placeholder="e.g. module-0-getting-ready">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">FontAwesome Icon Class</label>
                        <input type="text" name="icon" id="modal-icon" class="form-control font-mono" placeholder="fa-shield-halved" value="fa-shield-halved">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Description</label>
                        <textarea name="description" id="modal-description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_published" id="modal-is-published" value="1" checked>
                        <label class="form-check-label small" for="modal-is-published">Publish module immediately</label>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Save Module</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetModuleModal() {
    document.getElementById('modal-action').value = 'create';
    document.getElementById('modal-id').value = '';
    document.getElementById('modal-mod-num').value = '';
    document.getElementById('modal-sort-order').value = '0';
    document.getElementById('modal-title').value = '';
    document.getElementById('modal-slug').value = '';
    document.getElementById('modal-icon').value = 'fa-shield-halved';
    document.getElementById('modal-description').value = '';
    document.getElementById('modal-is-published').checked = true;
    document.getElementById('moduleModalLabel').innerText = 'Add New Module';
}

function editModule(mod) {
    document.getElementById('modal-action').value = 'edit';
    document.getElementById('modal-id').value = mod.id;
    document.getElementById('modal-mod-num').value = mod.module_number;
    document.getElementById('modal-sort-order').value = mod.sort_order;
    document.getElementById('modal-title').value = mod.title;
    document.getElementById('modal-slug').value = mod.slug;
    document.getElementById('modal-icon').value = mod.icon;
    document.getElementById('modal-description').value = mod.description;
    document.getElementById('modal-is-published').checked = (mod.is_published == 1);
    document.getElementById('moduleModalLabel').innerText = 'Edit Module ' + mod.module_number;
    
    new bootstrap.Modal(document.getElementById('moduleModal')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
