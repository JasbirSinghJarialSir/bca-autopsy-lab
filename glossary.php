<?php
/**
 * Searchable & Filterable Digital Forensics Glossary
 */
$pageTitle = "Forensic Glossary — Digital Investigation Dictionary";
$pageDesc = "Explore key terminology, definitions, and technical concepts in Digital Forensics, Autopsy, Sleuth Kit, and Computer Network evidence analysis.";
require_once __DIR__ . '/includes/header.php';

$db = get_db();
$terms = $db->query("SELECT g.*, m.title as module_title, m.id as mod_id FROM glossary g LEFT JOIN modules m ON g.related_module_id = m.id ORDER BY g.term ASC")->fetchAll();

// Extract unique categories
$categories = array_unique(array_column($terms, 'category'));
sort($categories);
?>

<div class="container py-5 my-2">
    <!-- Header -->
    <div class="text-center max-w-800 mx-auto mb-4">
        <span class="badge-cyber cyan mb-2"><i class="fa-solid fa-book-bookmark"></i> Reference Library</span>
        <h1 class="fw-bold">Digital Forensics Glossary</h1>
        <p class="text-secondary small">
            Master the core terminology of digital investigation, file systems, cryptographic hashing, and Autopsy forensics.
        </p>
    </div>

    <!-- Search & Category Filters -->
    <div class="cyber-card p-3 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-secondary-subtle border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" id="glossary-search-input" class="form-control border-start-0" placeholder="Filter terms (e.g. Hash, MFT, Ingest, Wireshark)..." autocomplete="off">
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-1" id="category-pills">
                    <button type="button" class="btn btn-sm btn-primary active category-filter-btn" data-category="all">All (<?= count($terms) ?>)</button>
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" class="btn btn-sm btn-outline-secondary category-filter-btn" data-category="<?= e(strtolower($cat)) ?>"><?= e($cat) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Glossary Terms Grid -->
    <div class="row g-3" id="glossary-grid">
        <?php foreach ($terms as $t): 
            $catColor = match($t['category']) {
                'Forensics' => 'cyan',
                'Acquisition' => 'purple',
                'Autopsy' => 'blue',
                'File Systems' => 'emerald',
                'Networking' => 'info',
                'Integrity' => 'amber',
                'Legal / Ethics' => 'danger',
                default => 'secondary'
            };
        ?>
            <div class="col-md-6 glossary-item" data-term="<?= strtolower(e($t['term'])) ?>" data-category="<?= strtolower(e($t['category'])) ?>" data-def="<?= strtolower(e($t['short_definition'])) ?>">
                <div class="cyber-card h-100 p-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="fw-bold mb-0 text-primary"><?= e($t['term']) ?></h5>
                        <span class="badge-cyber <?= $catColor ?>"><?= e($t['category']) ?></span>
                    </div>
                    <p class="text-secondary small mb-3"><?= e($t['short_definition']) ?></p>
                    
                    <div class="collapse" id="glossary-detail-<?= $t['id'] ?>">
                        <div class="p-2 rounded bg-secondary-subtle small mb-3 border font-sans text-secondary">
                            <?= nl2br(e($t['detailed_explanation'])) ?>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2 border-top small">
                        <a class="text-muted small" data-bs-toggle="collapse" href="#glossary-detail-<?= $t['id'] ?>" role="button" aria-expanded="false">
                            <i class="fa-solid fa-circle-info me-1"></i> Read Details
                        </a>
                        <?php if (!empty($t['mod_id'])): ?>
                            <a href="<?= url('modules/index.php') ?>" class="text-primary small">
                                <i class="fa-solid fa-arrow-up-right-from-square me-1 fs-xs"></i> <?= e($t['module_title']) ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- No Results Box -->
    <div id="no-glossary-results" class="text-center py-5 d-none">
        <i class="fa-solid fa-book-open-reader fs-1 text-muted mb-3"></i>
        <h5>No matching glossary terms found</h5>
        <p class="text-secondary small">Try searching for a different keyword or select "All" categories.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('glossary-search-input');
    const categoryBtns = document.querySelectorAll('.category-filter-btn');
    const items = document.querySelectorAll('.glossary-item');
    const noResults = document.getElementById('no-glossary-results');

    let activeCategory = 'all';
    let searchQuery = '';

    function filterGlossary() {
        let visibleCount = 0;
        items.forEach(item => {
            const term = item.getAttribute('data-term') || '';
            const def = item.getAttribute('data-def') || '';
            const cat = item.getAttribute('data-category') || '';

            const matchesCategory = (activeCategory === 'all' || cat === activeCategory);
            const matchesSearch = (!searchQuery || term.includes(searchQuery) || def.includes(searchQuery));

            if (matchesCategory && matchesSearch) {
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.classList.add('d-none');
            }
        });

        if (visibleCount === 0) {
            noResults.classList.remove('d-none');
        } else {
            noResults.classList.add('d-none');
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            searchQuery = e.target.value.toLowerCase().trim();
            filterGlossary();
        });
    }

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            categoryBtns.forEach(b => {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-outline-secondary');
            });
            btn.classList.remove('btn-outline-secondary');
            btn.classList.add('btn-primary', 'active');

            activeCategory = btn.getAttribute('data-category');
            filterGlossary();
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
