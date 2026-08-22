<?php
/**
 * Admin: Glossary Management
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Actions (Create / Edit / Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('danger', 'Security token invalid.');
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'create' || $action === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $term = trim($_POST['term'] ?? '');
            $category = trim($_POST['category'] ?? 'Forensics');
            $shortDef = trim($_POST['short_definition'] ?? '');
            $detailed = trim($_POST['detailed_explanation'] ?? '');
            $relatedModule = !empty($_POST['related_module_id']) ? (int)$_POST['related_module_id'] : null;

            if ($action === 'create') {
                $ins = $db->prepare("INSERT INTO glossary (term, category, short_definition, detailed_explanation, related_module_id) VALUES (?, ?, ?, ?, ?)");
                $ins->execute([$term, $category, $shortDef, $detailed, $relatedModule]);
                set_flash('success', "Term '{$term}' added to glossary.");
            } else {
                $upd = $db->prepare("UPDATE glossary SET term = ?, category = ?, short_definition = ?, detailed_explanation = ?, related_module_id = ? WHERE id = ?");
                $upd->execute([$term, $category, $shortDef, $detailed, $relatedModule, $id]);
                set_flash('success', "Term '{$term}' updated.");
            }
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            $db->prepare("DELETE FROM glossary WHERE id = ?")->execute([$id]);
            set_flash('info', 'Glossary term removed.');
        }
    }
    header("Location: " . url('admin/glossary.php'));
    exit;
}

$modules = $db->query("SELECT id, module_number, title FROM modules ORDER BY module_number ASC")->fetchAll();
$terms = $db->query("SELECT g.*, m.title as module_title FROM glossary g LEFT JOIN modules m ON g.related_module_id = m.id ORDER BY g.term ASC")->fetchAll();

$pageTitle = "Manage Glossary — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Glossary Manager</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Forensic Dictionary Manager</h3>
            <p class="text-secondary small mb-0">Manage technical definitions, categories, and module references</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#termModal" onclick="resetTermModal()">
                <i class="fa-solid fa-plus me-1"></i> Add New Term
            </button>
        </div>
    </div>

    <?= display_alerts() ?>

    <div class="cyber-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-cyber mb-0">
                <thead>
                    <tr>
                        <th>Term</th>
                        <th>Category</th>
                        <th>Short Definition</th>
                        <th>Module Link</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($terms as $t): ?>
                        <tr>
                            <td class="fw-bold text-primary"><?= e($t['term']) ?></td>
                            <td><span class="badge bg-secondary-subtle text-secondary"><?= e($t['category']) ?></span></td>
                            <td class="small text-secondary"><?= e(substr($t['short_definition'], 0, 80)) ?>...</td>
                            <td class="small text-muted"><?= e($t['module_title'] ?: '—') ?></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-xs btn-outline-primary py-1 px-2 me-1" onclick='editTerm(<?= json_encode($t) ?>)'>
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>
                                <form method="POST" action="<?= url('admin/glossary.php') ?>" class="d-inline" onsubmit="return confirm('Delete term <?= e($t['term']) ?>?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <button type="submit" class="btn btn-xs btn-outline-danger py-1 px-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Add / Edit Term -->
<div class="modal fade" id="termModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-card border">
            <form method="POST" action="<?= url('admin/glossary.php') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" id="modal-term-action" value="create">
                <input type="hidden" name="id" id="modal-term-id" value="">

                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="termModalLabel">Add Glossary Term</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Term Name *</label>
                            <input type="text" name="term" id="term-name" class="form-control" required placeholder="e.g. Master File Table (MFT)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Category</label>
                            <select name="category" id="term-category" class="form-select">
                                <option value="Forensics">Forensics</option>
                                <option value="Acquisition">Acquisition</option>
                                <option value="Autopsy">Autopsy</option>
                                <option value="File Systems">File Systems</option>
                                <option value="Networking">Networking</option>
                                <option value="Integrity">Integrity</option>
                                <option value="Legal / Ethics">Legal / Ethics</option>
                                <option value="Tools">Tools</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Short Definition *</label>
                        <textarea name="short_definition" id="term-short-def" class="form-control" rows="2" required placeholder="1-2 sentence quick summary..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Detailed Academic Explanation *</label>
                        <textarea name="detailed_explanation" id="term-detailed" class="form-control" rows="4" required placeholder="Comprehensive forensic explanation..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Related Course Module</label>
                        <select name="related_module_id" id="term-module" class="form-select">
                            <option value="">None / General</option>
                            <?php foreach ($modules as $m): ?>
                                <option value="<?= $m['id'] ?>">Module <?= $m['module_number'] ?>: <?= e($m['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Save Term</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetTermModal() {
    document.getElementById('modal-term-action').value = 'create';
    document.getElementById('modal-term-id').value = '';
    document.getElementById('term-name').value = '';
    document.getElementById('term-category').value = 'Forensics';
    document.getElementById('term-short-def').value = '';
    document.getElementById('term-detailed').value = '';
    document.getElementById('term-module').value = '';
    document.getElementById('termModalLabel').innerText = 'Add Glossary Term';
}

function editTerm(t) {
    document.getElementById('modal-term-action').value = 'edit';
    document.getElementById('modal-term-id').value = t.id;
    document.getElementById('term-name').value = t.term;
    document.getElementById('term-category').value = t.category;
    document.getElementById('term-short-def').value = t.short_definition;
    document.getElementById('term-detailed').value = t.detailed_explanation;
    document.getElementById('term-module').value = t.related_module_id || '';
    document.getElementById('termModalLabel').innerText = 'Edit Term: ' + t.term;
    new bootstrap.Modal(document.getElementById('termModal')).show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
