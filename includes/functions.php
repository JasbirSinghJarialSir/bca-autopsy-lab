<?php
/**
 * Utility Functions & Progress Engine
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

// Safe HTML output escape
function e(?string $string): string {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

// Format date in friendly format
function format_date(?string $datetime, string $format = 'd M Y, h:i A'): string {
    if (!$datetime) return 'N/A';
    try {
        $dt = new DateTime($datetime);
        return $dt->format($format);
    } catch (Exception $e) {
        return (string)$datetime;
    }
}

// CSRF Token Management
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            return false;
        }
    }
    return true;
}

// Activity Logger
function log_user_activity(int $userId, string $type, string $description): void {
    try {
        $db = get_db();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $stmt = $db->prepare("INSERT INTO activities (user_id, activity_type, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $type, $description, $ip]);
    } catch (Exception $e) {
        // fail silently for logs
    }
}

// Flash Notifications
function set_flash(string $type, string $message): void {
    $_SESSION['flash_' . $type] = $message;
}

function display_alerts(): string {
    $html = '';
    $types = ['success', 'danger', 'warning', 'info'];
    foreach ($types as $type) {
        $key = 'flash_' . $type;
        if (!empty($_SESSION[$key])) {
            $msg = $_SESSION[$key];
            unset($_SESSION[$key]);
            $icon = match($type) {
                'success' => 'fa-circle-check',
                'danger'  => 'fa-circle-exclamation',
                'warning' => 'fa-triangle-exclamation',
                'info'    => 'fa-circle-info',
            };
            $html .= "<div class='alert alert-{$type} alert-dismissible fade show cyber-alert d-flex align-items-center mb-4' role='alert'>"
                   . "<i class='fa-solid {$icon} me-2 fs-5'></i>"
                   . "<div class='flex-grow-1'>" . e($msg) . "</div>"
                   . "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>"
                   . "</div>";
        }
    }
    return $html;
}

// Student Progress Calculation
function get_student_progress(?int $userId = null): array {
    if (!$userId) {
        $userId = current_user_id();
    }
    if (!$userId) {
        return [
            'total_sessions' => 20,
            'completed_sessions' => 0,
            'session_percent' => 0,
            'total_practicals' => 10,
            'completed_practicals' => 0,
            'practical_percent' => 0,
            'total_quizzes' => 9,
            'attempted_quizzes' => 0,
            'passed_quizzes' => 0,
            'avg_quiz_score' => 0,
            'overall_percent' => 0,
            'learning_streak' => 1,
            'badges_earned' => 0,
            'total_badges' => 6
        ];
    }

    $db = get_db();

    // 1. Sessions
    $totalSessions = (int)$db->query("SELECT COUNT(*) FROM sessions WHERE is_published = 1")->fetchColumn();
    $completedSessionsStmt = $db->prepare("SELECT COUNT(*) FROM session_progress WHERE user_id = ? AND is_completed = 1");
    $completedSessionsStmt->execute([$userId]);
    $completedSessions = (int)$completedSessionsStmt->fetchColumn();
    $sessionPercent = $totalSessions > 0 ? round(($completedSessions / $totalSessions) * 100) : 0;

    // 2. Practicals
    $totalPracticals = (int)$db->query("SELECT COUNT(*) FROM practicals WHERE is_published = 1")->fetchColumn();
    $completedPracticalsStmt = $db->prepare("SELECT COUNT(*) FROM practical_submissions WHERE user_id = ? AND status IN ('submitted', 'evaluated')");
    $completedPracticalsStmt->execute([$userId]);
    $completedPracticals = (int)$completedPracticalsStmt->fetchColumn();
    $practicalPercent = $totalPracticals > 0 ? round(($completedPracticals / $totalPracticals) * 100) : 0;

    // 3. Quizzes
    $totalQuizzes = (int)$db->query("SELECT COUNT(*) FROM quizzes WHERE is_published = 1")->fetchColumn();
    $quizAttemptsStmt = $db->prepare("SELECT COUNT(DISTINCT quiz_id) FROM quiz_attempts WHERE user_id = ?");
    $quizAttemptsStmt->execute([$userId]);
    $attemptedQuizzes = (int)$quizAttemptsStmt->fetchColumn();

    $passedQuizzesStmt = $db->prepare("SELECT COUNT(DISTINCT quiz_id) FROM quiz_attempts WHERE user_id = ? AND is_passed = 1");
    $passedQuizzesStmt->execute([$userId]);
    $passedQuizzes = (int)$passedQuizzesStmt->fetchColumn();

    $avgScoreStmt = $db->prepare("SELECT AVG(percentage) FROM quiz_attempts WHERE user_id = ?");
    $avgScoreStmt->execute([$userId]);
    $avgScore = round((float)$avgScoreStmt->fetchColumn(), 1);

    // 4. Overall Progress (Weighted: 45% Sessions, 35% Practicals, 20% Quizzes)
    $quizWeightPercent = $totalQuizzes > 0 ? ($passedQuizzes / $totalQuizzes) * 100 : 0;
    $overallPercent = round(($sessionPercent * 0.45) + ($practicalPercent * 0.35) + ($quizWeightPercent * 0.20));

    // 5. Badges
    $totalBadges = (int)$db->query("SELECT COUNT(*) FROM badges")->fetchColumn();
    $userBadgesStmt = $db->prepare("SELECT COUNT(*) FROM user_badges WHERE user_id = ?");
    $userBadgesStmt->execute([$userId]);
    $badgesEarned = (int)$userBadgesStmt->fetchColumn();

    // Check & Award New Badges automatically
    check_and_award_badges($userId, $completedSessions, $completedPracticals, $passedQuizzes);

    return [
        'total_sessions' => $totalSessions,
        'completed_sessions' => $completedSessions,
        'session_percent' => $sessionPercent,
        'total_practicals' => $totalPracticals,
        'completed_practicals' => $completedPracticals,
        'practical_percent' => $practicalPercent,
        'total_quizzes' => $totalQuizzes,
        'attempted_quizzes' => $attemptedQuizzes,
        'passed_quizzes' => $passedQuizzes,
        'avg_quiz_score' => $avgScore,
        'overall_percent' => min(100, $overallPercent),
        'learning_streak' => max(1, min(7, (int)($completedSessions / 3) + 1)),
        'badges_earned' => $badgesEarned,
        'total_badges' => $totalBadges
    ];
}

// Badge Evaluation Engine
function check_and_award_badges(int $userId, int $completedSessions = 0, int $completedPracticals = 0, int $passedQuizzes = 0): void {
    $db = get_db();

    // Fetch existing badge IDs for user
    $stmt = $db->prepare("SELECT b.badge_key FROM user_badges ub JOIN badges b ON ub.badge_id = b.id WHERE ub.user_id = ?");
    $stmt->execute([$userId]);
    $earnedKeys = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $badgesToAward = [];

    // 1. Digital Evidence Beginner (Completed Sessions 0.1 to 1.3 -> at least 6 sessions)
    if (!in_array('digital_evidence_beginner', $earnedKeys) && $completedSessions >= 6) {
        $badgesToAward[] = 'digital_evidence_beginner';
    }

    // 2. Autopsy Explorer (Module 2 complete -> at least 9 sessions)
    if (!in_array('autopsy_explorer', $earnedKeys) && $completedSessions >= 9) {
        $badgesToAward[] = 'autopsy_explorer';
    }

    // 3. Artifact Investigator (Module 3 & 4 complete -> at least 15 sessions)
    if (!in_array('artifact_investigator', $earnedKeys) && $completedSessions >= 15) {
        $badgesToAward[] = 'artifact_investigator';
    }

    // 4. Keyword Detective (Module 5 complete -> at least 17 sessions)
    if (!in_array('keyword_detective', $earnedKeys) && $completedSessions >= 17) {
        $badgesToAward[] = 'keyword_detective';
    }

    // 5. Timeline Analyst (Module 6 complete -> at least 18 sessions)
    if (!in_array('timeline_analyst', $earnedKeys) && $completedSessions >= 18) {
        $badgesToAward[] = 'timeline_analyst';
    }

    // 6. Forensic Investigator (Final Assessment passed and at least 5 practicals submitted)
    if (!in_array('forensic_investigator', $earnedKeys)) {
        $finalPassedStmt = $db->prepare("SELECT COUNT(*) FROM quiz_attempts qa JOIN quizzes q ON qa.quiz_id = q.id WHERE qa.user_id = ? AND q.quiz_type = 'final' AND qa.is_passed = 1");
        $finalPassedStmt->execute([$userId]);
        if ($finalPassedStmt->fetchColumn() > 0 && $completedPracticals >= 5) {
            $badgesToAward[] = 'forensic_investigator';
        }
    }

    // Insert newly awarded badges
    foreach ($badgesToAward as $key) {
        $bStmt = $db->prepare("SELECT id FROM badges WHERE badge_key = ?");
        $bStmt->execute([$key]);
        $badgeId = $bStmt->fetchColumn();
        if ($badgeId) {
            $ins = $db->prepare("INSERT IGNORE INTO user_badges (user_id, badge_id) VALUES (?, ?)");
            $ins->execute([$userId, $badgeId]);
            log_user_activity($userId, 'badge_earned', "Earned badge: {$key}");
        }
    }
}

// Session completion checker
function is_session_completed(int $userId, int $sessionId): bool {
    $db = get_db();
    $stmt = $db->prepare("SELECT is_completed FROM session_progress WHERE user_id = ? AND session_id = ?");
    $stmt->execute([$userId, $sessionId]);
    return (bool)$stmt->fetchColumn();
}

// Next Recommended Session for a user
function get_next_recommended_session(int $userId): ?array {
    $db = get_db();
    $stmt = $db->prepare("
        SELECT s.*, m.title as module_title, m.module_number 
        FROM sessions s 
        JOIN modules m ON s.module_id = m.id 
        LEFT JOIN session_progress sp ON sp.session_id = s.id AND sp.user_id = ? 
        WHERE s.is_published = 1 AND (sp.is_completed IS NULL OR sp.is_completed = 0)
        ORDER BY m.sort_order ASC, s.sort_order ASC 
        LIMIT 1
    ");
    $stmt->execute([$userId]);
    $res = $stmt->fetch();
    return $res ?: null;
}
