<?php
/**
 * Admin: Quiz Question Bank Management
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

require_admin();
$db = get_db();

// Handle Save Question
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        set_flash('danger', 'Security token invalid.');
    } else {
        $action = $_POST['action'] ?? '';
        if ($action === 'create_question') {
            $quizId = (int)$_POST['quiz_id'];
            $qText = trim($_POST['question_text'] ?? '');
            $qType = $_POST['question_type'] ?? 'mcq';
            $explanation = trim($_POST['explanation'] ?? '');
            $revisionSessionId = !empty($_POST['revision_session_id']) ? (int)$_POST['revision_session_id'] : null;
            $options = $_POST['options'] ?? [];
            $correctIdx = (int)($_POST['correct_option'] ?? 0);

            $insQ = $db->prepare("INSERT INTO quiz_questions (quiz_id, question_text, question_type, explanation, revision_session_id) VALUES (?, ?, ?, ?, ?)");
            $insQ->execute([$quizId, $qText, $qType, $explanation, $revisionSessionId]);
            $newQId = (int)$db->lastInsertId();

            // Insert options
            foreach ($options as $idx => $optText) {
                $trimmed = trim($optText);
                if (!empty($trimmed)) {
                    $isCorrect = ($idx === $correctIdx) ? 1 : 0;
                    $insOpt = $db->prepare("INSERT INTO quiz_options (question_id, option_text, is_correct) VALUES (?, ?, ?)");
                    $insOpt->execute([$newQId, $trimmed, $isCorrect]);
                }
            }
            set_flash('success', 'New question added to quiz bank.');
        } elseif ($action === 'delete_question') {
            $id = (int)$_POST['id'];
            $db->prepare("DELETE FROM quiz_questions WHERE id = ?")->execute([$id]);
            set_flash('info', 'Question removed.');
        }
    }
    header("Location: " . url('admin/questions.php' . (isset($_POST['quiz_id']) ? '?quiz_id=' . (int)$_POST['quiz_id'] : '')));
    exit;
}

$quizzes = $db->query("SELECT id, title, quiz_type FROM quizzes ORDER BY (quiz_type = 'final') ASC, id ASC")->fetchAll();
$sessions = $db->query("SELECT id, session_code, title FROM sessions ORDER BY id ASC")->fetchAll();

$selectedQuizId = (int)($_GET['quiz_id'] ?? ($quizzes[0]['id'] ?? 1));

// Fetch questions for selected quiz
$questionsStmt = $db->prepare("
    SELECT qq.*, s.session_code, s.title as session_title
    FROM quiz_questions qq
    LEFT JOIN sessions s ON qq.revision_session_id = s.id
    WHERE qq.quiz_id = ?
    ORDER BY qq.sort_order ASC, qq.id ASC
");
$questionsStmt->execute([$selectedQuizId]);
$questions = $questionsStmt->fetchAll();

$allOptions = [];
foreach ($questions as $q) {
    $optStmt = $db->prepare("SELECT * FROM quiz_options WHERE question_id = ?");
    $optStmt->execute([$q['id']]);
    $allOptions[$q['id']] = $optStmt->fetchAll();
}

$pageTitle = "Question Bank — Admin";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= url('admin/index.php') ?>">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Question Bank</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Quiz Question Bank &amp; Explanations</h3>
            <p class="text-secondary small mb-0">Manage MCQs, options, answer keys, and remediation references</p>
        </div>
        <div>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newQuestionModal">
                <i class="fa-solid fa-plus me-1"></i> Add Question
            </button>
        </div>
    </div>

    <?= display_alerts() ?>

    <!-- Quiz Selector Dropdown -->
    <div class="cyber-card p-3 mb-4">
        <form method="GET" action="<?= url('admin/questions.php') ?>" class="row g-2 align-items-center">
            <div class="col-md-5">
                <select name="quiz_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <?php foreach ($quizzes as $qz): ?>
                        <option value="<?= $qz['id'] ?>" <?= ($selectedQuizId == $qz['id']) ? 'selected' : '' ?>>
                            <?= e($qz['title']) ?> (<?= $qz['quiz_type'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>

    <!-- Questions List -->
    <div class="d-flex flex-column gap-3 mb-5">
        <?php if (!empty($questions)): ?>
            <?php foreach ($questions as $idx => $q): 
                $opts = $allOptions[$q['id']] ?? [];
            ?>
                <div class="quiz-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge bg-primary font-mono fw-bold">Q<?= $idx + 1 ?></span>
                        <div class="d-flex align-items-center gap-2">
                            <?php if (!empty($q['session_code'])): ?>
                                <span class="badge bg-secondary-subtle text-secondary small">Revise: Session <?= e($q['session_code']) ?></span>
                            <?php endif; ?>
                            <form method="POST" action="<?= url('admin/questions.php') ?>" onsubmit="return confirm('Delete this question?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_question">
                                <input type="hidden" name="id" value="<?= $q['id'] ?>">
                                <input type="hidden" name="quiz_id" value="<?= $selectedQuizId ?>">
                                <button type="submit" class="btn btn-xs btn-outline-danger py-0 px-2">Delete</button>
                            </form>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3"><?= e($q['question_text']) ?></h5>

                    <!-- Options -->
                    <div class="row g-2 mb-3">
                        <?php foreach ($opts as $opt): ?>
                            <div class="col-md-6">
                                <div class="p-2 rounded border small <?= $opt['is_correct'] ? 'bg-success-subtle border-success text-success fw-bold' : 'bg-secondary-subtle text-secondary' ?>">
                                    <i class="fa-solid <?= $opt['is_correct'] ? 'fa-check-circle text-success' : 'fa-circle-dot text-muted' ?> me-2"></i>
                                    <?= e($opt['option_text']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Explanation -->
                    <div class="p-2 rounded bg-secondary-subtle small font-sans border text-secondary">
                        <strong class="text-primary"><i class="fa-solid fa-lightbulb me-1"></i> Explanation:</strong> <?= e($q['explanation']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="cyber-card p-5 text-center text-muted">
                <i class="fa-solid fa-circle-question fs-1 mb-2"></i>
                <p>No questions in this quiz yet. Click "Add Question" above.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal: Add New Question -->
<div class="modal fade" id="newQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-card border">
            <form method="POST" action="<?= url('admin/questions.php') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create_question">
                <input type="hidden" name="quiz_id" value="<?= $selectedQuizId ?>">

                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Add Question to Quiz</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Question Text *</label>
                        <textarea name="question_text" class="form-control" rows="2" required placeholder="Enter the question..."></textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Question Type</label>
                            <select name="question_type" class="form-select form-select-sm">
                                <option value="mcq">Multiple Choice (4 Options)</option>
                                <option value="true_false">True / False</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Revision Session Reference</label>
                            <select name="revision_session_id" class="form-select form-select-sm">
                                <option value="">None / General</option>
                                <?php foreach ($sessions as $s): ?>
                                    <option value="<?= $s['id'] ?>">Session <?= e($s['session_code']) ?>: <?= e($s['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Options &amp; Correct Answer *</label>
                        <div class="d-flex flex-column gap-2">
                            <?php for ($i = 0; $i < 4; $i++): ?>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-text bg-secondary-subtle">
                                        <input class="form-check-input mt-0" type="radio" name="correct_option" value="<?= $i ?>" <?= $i === 0 ? 'checked' : '' ?> title="Mark as correct">
                                    </div>
                                    <input type="text" name="options[]" class="form-control" placeholder="Option <?= chr(65 + $i) ?>" <?= $i < 2 ? 'required' : '' ?>>
                                </div>
                            <?php endfor; ?>
                        </div>
                        <small class="text-muted">Select the radio button next to the correct option.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Technical Explanation *</label>
                        <textarea name="explanation" class="form-control" rows="3" required placeholder="Explain why the correct answer is right and why distractors are wrong..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm px-3">Save Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
