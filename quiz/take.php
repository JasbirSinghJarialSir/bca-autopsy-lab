<?php
/**
 * Interactive Quiz Player Engine
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$quizId = (int)($_GET['id'] ?? 1);
$userId = current_user_id();
$db = get_db();

// Fetch Quiz Details
$qStmt = $db->prepare("
    SELECT q.*, m.title as module_title, s.title as session_title
    FROM quizzes q
    LEFT JOIN modules m ON q.module_id = m.id
    LEFT JOIN sessions s ON q.session_id = s.id
    WHERE q.id = ? AND q.is_published = 1
");
$qStmt->execute([$quizId]);
$quiz = $qStmt->fetch();

if (!$quiz) {
    set_flash('danger', 'Quiz not found.');
    header("Location: " . url('quiz/index.php'));
    exit;
}

// Fetch Questions and Options
$questionsStmt = $db->prepare("
    SELECT qq.*, s.title as revision_title, s.session_code as revision_code
    FROM quiz_questions qq
    LEFT JOIN sessions s ON qq.revision_session_id = s.id
    WHERE qq.quiz_id = ?
    ORDER BY qq.sort_order ASC, qq.id ASC
");
$questionsStmt->execute([$quizId]);
$questions = $questionsStmt->fetchAll();

$totalQuestions = count($questions);

// Fetch Options for each question
$allOptions = [];
foreach ($questions as $q) {
    $optStmt = $db->prepare("SELECT * FROM quiz_options WHERE question_id = ? ORDER BY id ASC");
    $optStmt->execute([$q['id']]);
    $allOptions[$q['id']] = $optStmt->fetchAll();
}

// Process Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!verify_csrf()) {
        set_flash('danger', 'Security token expired. Please retake the quiz.');
        header("Location: " . url('quiz/take.php?id=' . $quizId));
        exit;
    }

    $submittedAnswers = $_POST['answers'] ?? [];
    $score = 0;
    $answersData = [];

    foreach ($questions as $q) {
        $qId = $q['id'];
        $selectedOptId = isset($submittedAnswers[$qId]) ? (int)$submittedAnswers[$qId] : null;

        // Check correct option
        $correctOptId = null;
        foreach ($allOptions[$qId] as $opt) {
            if ($opt['is_correct']) {
                $correctOptId = (int)$opt['id'];
                break;
            }
        }

        $isCorrect = ($selectedOptId !== null && $selectedOptId === $correctOptId);
        if ($isCorrect) {
            $score++;
        }

        $answersData[$qId] = [
            'selected_option_id' => $selectedOptId,
            'correct_option_id' => $correctOptId,
            'is_correct' => $isCorrect,
            'explanation' => $q['explanation'],
            'revision_session_id' => $q['revision_session_id']
        ];
    }

    $percentage = $totalQuestions > 0 ? round(($score / $totalQuestions) * 100, 2) : 0;
    $isPassed = ($percentage >= $quiz['pass_percentage']) ? 1 : 0;

    $attemptId = 0;
    if ($userId) {
        $attStmt = $db->prepare("
            INSERT INTO quiz_attempts (user_id, quiz_id, score, total_questions, percentage, is_passed, answers_data, attempted_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        $attStmt->execute([
            $userId, $quizId, $score, $totalQuestions, $percentage, $isPassed, json_encode($answersData)
        ]);
        $attemptId = (int)$db->lastInsertId();

        log_user_activity($userId, 'quiz_attempt', "Attempted quiz: {$quiz['title']} with score {$score}/{$totalQuestions} ({$percentage}%)");
    } else {
        // Store in session for guest
        $_SESSION['guest_quiz_result_' . $quizId] = [
            'score' => $score,
            'total_questions' => $totalQuestions,
            'percentage' => $percentage,
            'is_passed' => $isPassed,
            'answers_data' => $answersData
        ];
    }

    header("Location: " . url('quiz/result.php?id=' . $quizId . ($attemptId ? '&attempt_id=' . $attemptId : '')));
    exit;
}

$pageTitle = "Take Quiz: " . $quiz['title'];
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 my-2">
    <!-- Header -->
    <div class="cyber-card p-4 mb-4 border-primary">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <span class="badge bg-secondary-subtle text-secondary font-mono mb-2">
                    <?= e($quiz['module_title'] ?: 'Comprehensive Assessment') ?>
                </span>
                <h3 class="fw-bold mb-1"><?= e($quiz['title']) ?></h3>
                <div class="text-secondary small">
                    Answer all <?= $totalQuestions ?> questions. Passing score requirement: <strong><?= $quiz['pass_percentage'] ?>%</strong>.
                </div>
            </div>

            <!-- Quiz Progress Pill -->
            <div class="d-flex flex-column align-items-md-end">
                <span id="quiz-progress-count" class="badge bg-primary fs-6 px-3 py-2 font-mono mb-1">
                    0 / <?= $totalQuestions ?> Answered
                </span>
                <div class="progress-cyber" style="width: 140px; height: 6px;">
                    <div id="quiz-progress-bar" class="progress-cyber-bar" style="width: 0%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quiz Form -->
    <form id="quiz-player-form" method="POST" action="<?= url('quiz/take.php?id=' . $quizId) ?>" data-total-questions="<?= $totalQuestions ?>">
        <?= csrf_field() ?>

        <?php foreach ($questions as $idx => $q): 
            $opts = $allOptions[$q['id']] ?? [];
        ?>
            <div class="quiz-card" id="q-card-<?= $q['id'] ?>">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-primary font-mono fw-bold px-2 py-1">Question <?= $idx + 1 ?> of <?= $totalQuestions ?></span>
                    <span class="badge bg-secondary-subtle text-muted text-uppercase" style="font-size: 0.7rem;"><?= $q['question_type'] === 'true_false' ? 'True / False' : 'Multiple Choice' ?></span>
                </div>

                <h5 class="fw-bold mb-4"><?= e($q['question_text']) ?></h5>

                <div class="quiz-options-list">
                    <?php foreach ($opts as $opt): ?>
                        <label class="quiz-option-label" for="opt-<?= $opt['id'] ?>">
                            <div class="d-flex align-items-center gap-3">
                                <input class="form-check-input mt-0" type="radio" name="answers[<?= $q['id'] ?>]" id="opt-<?= $opt['id'] ?>" value="<?= $opt['id'] ?>" required>
                                <span><?= e($opt['option_text']) ?></span>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Submit Bar -->
        <div class="cyber-card p-4 text-center mt-4 border-primary">
            <h5 class="fw-bold mb-2">Ready to Submit Your Answers?</h5>
            <p class="text-secondary small mb-3">
                Review your selections before submitting. Detailed explanations and score breakdown will be displayed immediately.
            </p>
            <button type="submit" name="submit_quiz" class="btn btn-primary btn-lg px-5 shadow">
                <i class="fa-solid fa-paper-plane me-2"></i> Submit Quiz &amp; View Results
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
