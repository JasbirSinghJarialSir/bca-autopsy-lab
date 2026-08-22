<?php
/**
 * Quiz Result & Performance Remediation Page
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$quizId = (int)($_GET['id'] ?? 1);
$attemptId = (int)($_GET['attempt_id'] ?? 0);
$userId = current_user_id();
$db = get_db();

// Fetch Quiz
$qStmt = $db->prepare("
    SELECT q.*, m.title as module_title, m.id as mod_id
    FROM quizzes q
    LEFT JOIN modules m ON q.module_id = m.id
    WHERE q.id = ?
");
$qStmt->execute([$quizId]);
$quiz = $qStmt->fetch();

if (!$quiz) {
    set_flash('danger', 'Quiz not found.');
    header("Location: " . url('quiz/index.php'));
    exit;
}

// Fetch Attempt Data
$attempt = null;
if ($attemptId && $userId) {
    $aStmt = $db->prepare("SELECT * FROM quiz_attempts WHERE id = ? AND user_id = ?");
    $aStmt->execute([$attemptId, $userId]);
    $attempt = $aStmt->fetch();
} elseif ($userId) {
    $aStmt = $db->prepare("SELECT * FROM quiz_attempts WHERE quiz_id = ? AND user_id = ? ORDER BY attempted_at DESC LIMIT 1");
    $aStmt->execute([$quizId, $userId]);
    $attempt = $aStmt->fetch();
} else {
    // Guest from session
    $attempt = $_SESSION['guest_quiz_result_' . $quizId] ?? null;
}

if (!$attempt) {
    header("Location: " . url('quiz/take.php?id=' . $quizId));
    exit;
}

$answersData = is_array($attempt['answers_data']) ? $attempt['answers_data'] : json_decode($attempt['answers_data'] ?? '[]', true);

// Fetch all questions and options for review
$questionsStmt = $db->prepare("
    SELECT qq.*, s.title as revision_title, s.session_code as revision_code, s.id as revision_id
    FROM quiz_questions qq
    LEFT JOIN sessions s ON qq.revision_session_id = s.id
    WHERE qq.quiz_id = ?
    ORDER BY qq.sort_order ASC, qq.id ASC
");
$questionsStmt->execute([$quizId]);
$questions = $questionsStmt->fetchAll();

$allOptions = [];
foreach ($questions as $q) {
    $optStmt = $db->prepare("SELECT * FROM quiz_options WHERE question_id = ?");
    $optStmt->execute([$q['id']]);
    $allOptions[$q['id']] = $optStmt->fetchAll();
}

$pageTitle = "Quiz Results: " . $quiz['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Result Summary Banner -->
    <div class="cyber-card p-4 p-md-5 mb-5 text-center <?= $attempt['is_passed'] ? 'border-success' : 'border-danger' ?>" style="background: radial-gradient(circle at center, <?= $attempt['is_passed'] ? 'rgba(52, 211, 153, 0.1)' : 'rgba(239, 68, 68, 0.1)' ?>, transparent 70%), var(--bg-card);">
        <div class="rounded-circle <?= $attempt['is_passed'] ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?> mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px; font-size: 2rem;">
            <i class="fa-solid <?= $attempt['is_passed'] ? 'fa-circle-check' : 'fa-circle-xmark' ?>"></i>
        </div>

        <span class="badge <?= $attempt['is_passed'] ? 'bg-success' : 'bg-danger' ?> fs-6 px-3 py-2 text-uppercase mb-2">
            <?= $attempt['is_passed'] ? 'Assessment Passed' : 'Needs Revision' ?>
        </span>

        <h2 class="fw-bold mb-1"><?= e($quiz['title']) ?></h2>
        <p class="text-secondary small mb-4">Passing Requirement: <?= $quiz['pass_percentage'] ?>%</p>

        <!-- Stats Grid -->
        <div class="row g-3 justify-content-center max-w-700 mx-auto mb-4">
            <div class="col-4">
                <div class="p-3 rounded bg-secondary-subtle border">
                    <div class="fs-3 fw-bold text-primary"><?= $attempt['score'] ?> / <?= $attempt['total_questions'] ?></div>
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.75rem;">Score</div>
                </div>
            </div>
            <div class="col-4">
                <div class="p-3 rounded bg-secondary-subtle border">
                    <div class="fs-3 fw-bold <?= $attempt['is_passed'] ? 'text-success' : 'text-danger' ?>"><?= round($attempt['percentage']) ?>%</div>
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.75rem;">Percentage</div>
                </div>
            </div>
            <div class="col-4">
                <div class="p-3 rounded bg-secondary-subtle border">
                    <div class="fs-3 fw-bold text-info"><?= $attempt['total_questions'] - $attempt['score'] ?></div>
                    <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.75rem;">Incorrect</div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="<?= url('quiz/take.php?id=' . $quizId) ?>" class="btn btn-outline-secondary cyber-card px-4">
                <i class="fa-solid fa-rotate-left me-1"></i> Retake Quiz
            </a>
            <a href="<?= url('quiz/index.php') ?>" class="btn btn-primary px-4">
                <i class="fa-solid fa-list me-1"></i> Quizzes Hub
            </a>
        </div>
    </div>

    <!-- Detailed Question-by-Question Breakdown -->
    <h4 class="fw-bold mb-4"><i class="fa-solid fa-list-check me-2 text-primary"></i> Detailed Question Breakdown &amp; Explanations</h4>

    <div class="d-flex flex-column gap-4">
        <?php foreach ($questions as $idx => $q): 
            $opts = $allOptions[$q['id']] ?? [];
            $ans = $answersData[$q['id']] ?? null;
            $isCorrect = $ans['is_correct'] ?? false;
            $selectedOptId = $ans['selected_option_id'] ?? null;
            $correctOptId = $ans['correct_option_id'] ?? null;
        ?>
            <div class="quiz-card border <?= $isCorrect ? 'border-success' : 'border-danger' ?>">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge <?= $isCorrect ? 'bg-success' : 'bg-danger' ?> font-mono fw-bold px-2 py-1">
                        Question <?= $idx + 1 ?> — <?= $isCorrect ? 'Correct' : 'Incorrect' ?>
                    </span>
                    <?php if (!empty($q['revision_title']) && !$isCorrect): ?>
                        <a href="<?= url('modules/session.php?id=' . $q['revision_id']) ?>" class="badge bg-warning-subtle text-warning text-decoration-none">
                            <i class="fa-solid fa-book me-1"></i> Revise Session <?= e($q['revision_code']) ?>
                        </a>
                    <?php endif; ?>
                </div>

                <h5 class="fw-bold mb-3"><?= e($q['question_text']) ?></h5>

                <!-- Options Display with Correct/Incorrect Badges -->
                <div class="quiz-options-list mb-3">
                    <?php foreach ($opts as $opt): 
                        $isThisSelected = ($selectedOptId == $opt['id']);
                        $isThisCorrect = (bool)$opt['is_correct'];

                        $optClass = '';
                        if ($isThisCorrect) {
                            $optClass = 'correct';
                        } elseif ($isThisSelected && !$isThisCorrect) {
                            $optClass = 'incorrect';
                        }
                    ?>
                        <div class="quiz-option-label <?= $optClass ?> d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <?php if ($isThisCorrect): ?>
                                    <i class="fa-solid fa-circle-check text-success fs-5"></i>
                                <?php elseif ($isThisSelected): ?>
                                    <i class="fa-solid fa-circle-xmark text-danger fs-5"></i>
                                <?php else: ?>
                                    <i class="fa-regular fa-circle text-muted"></i>
                                <?php endif; ?>
                                <span><?= e($opt['option_text']) ?></span>
                            </div>
                            <?php if ($isThisSelected): ?>
                                <span class="badge bg-secondary font-mono" style="font-size: 0.7rem;">Your Answer</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Explanation Box -->
                <div class="quiz-explanation">
                    <strong class="text-primary"><i class="fa-solid fa-lightbulb me-1"></i> Technical Explanation:</strong>
                    <p class="mb-0 mt-1 text-secondary"><?= nl2br(e($q['explanation'])) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
