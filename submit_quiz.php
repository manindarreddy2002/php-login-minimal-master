<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

require_once "classes/Quiz.php";
require_once "classes/Completion.php";
require_once "classes/Certificate.php";
require_once "classes/Notification.php";

$quizHelper = new Quiz($conn);
$user_id    = (int) $_SESSION['user_id'];
$quiz_id    = (int) ($_POST['quiz_id'] ?? 0);
if ($quiz_id <= 0) { header("Location:my_quizzes.php"); exit(); }

if (!$quizHelper->isEnrolled($quiz_id, $user_id)) { header("Location:my_quizzes.php"); exit(); }

if ($quizHelper->hasAttempted($quiz_id, $user_id)) {
    echo "<script>alert('Already attempted.');window.location='my_quiz_results.php';</script>";
    exit();
}

$quiz = $quizHelper->getQuizWithDetails($quiz_id);
if (!$quiz) { echo "Quiz not found."; exit(); }

$questions    = $quizHelper->getQuestions($quiz_id);
$questionList = $questions->fetch_all(MYSQLI_ASSOC);
$total        = count($questionList);
if ($total == 0) { header("Location:my_quizzes.php"); exit(); }

// Grade
$score = 0;
foreach ($questionList as $q) {
    $key      = "answer_" . $q['question_id'];
    $selected = (int) ($_POST[$key] ?? 0);
    if ($selected < 1 || $selected > 4) {
        echo "<script>alert('Please answer all questions.');history.back();</script>";
        exit();
    }
    if ($selected === (int) $q['correct_option']) { $score++; }
}

$percentage = ($score / $total) * 100;
$passed     = ($percentage >= $quiz['pass_marks']) ? 1 : 0;
$status     = $passed ? 'Passed' : 'Failed';

// Persist attempt
$conn->begin_transaction();
try {
    $stmt = $conn->prepare("INSERT INTO quiz_attempts (quiz_id, student_id, score, status, total_questions, percentage, passed) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("iiisidi", $quiz_id, $user_id, $score, $status, $total, $percentage, $passed);
    $stmt->execute();

    $stmt2 = $conn->prepare("INSERT INTO quiz_results (student_id, quiz_id, score, total_questions) VALUES (?,?,?,?)");
    $stmt2->bind_param("iiii", $user_id, $quiz_id, $score, $total);
    $stmt2->execute();

    $conn->commit();
} catch (Exception $e) {
    $conn->rollback();
    echo "Error saving attempt: " . htmlspecialchars($e->getMessage());
    exit();
}

// Notifications
$notif     = new Notification($conn);
$course_id = (int) $quiz['course_id'];
$notif->send($user_id, "Quiz results published: " . $quiz['quiz_title'] . " — " . ($passed ? "Passed ✅" : "Failed ❌") . " (" . number_format($percentage, 1) . "%)", 'quiz');

// Course completion check
$completion = new Completion($conn);
if ($completion->checkAndComplete($user_id, $course_id)) {
    $cert = new Certificate($conn);
    $cert->issue($user_id, $course_id);
    $notif->send($user_id, "🎉 Congratulations! You completed the course. Your certificate is ready.", 'certificate');
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg">
<div class="card-header <?php echo $passed ? 'bg-success' : 'bg-danger'; ?> text-white text-center">
<h2><?php echo $passed ? '🎉 Congratulations! You Passed!' : '❌ You Did Not Pass'; ?></h2>
</div>
<div class="card-body text-center">

<h3 class="mt-3"><?php echo htmlspecialchars($quiz['quiz_title']); ?></h3>
<p class="text-muted"><?php echo htmlspecialchars($quiz['course_title']); ?> &rsaquo; <?php echo htmlspecialchars($quiz['module_title']); ?></p>
<hr>

<div class="row g-3 justify-content-center mt-2">
<div class="col-md-3">
<div class="card bg-primary text-white"><div class="card-body"><h5>Total Questions</h5><h2><?php echo $total; ?></h2></div></div>
</div>
<div class="col-md-3">
<div class="card bg-success text-white"><div class="card-body"><h5>Correct Answers</h5><h2><?php echo $score; ?></h2></div></div>
</div>
<div class="col-md-3">
<div class="card bg-info text-white"><div class="card-body"><h5>Score</h5><h2><?php echo number_format($percentage, 1); ?>%</h2></div></div>
</div>
<div class="col-md-3">
<div class="card <?php echo $passed ? 'bg-success' : 'bg-danger'; ?> text-white"><div class="card-body"><h5>Status</h5><h2><?php echo $passed ? 'PASS' : 'FAIL'; ?></h2></div></div>
</div>
</div>

<p class="mt-3 text-muted">Passing mark: <?php echo $quiz['pass_marks']; ?>%</p>

<?php if ($passed && (new Completion($conn))->isCompleted($user_id, $course_id)): ?>
<div class="alert alert-success mt-3">🎓 Course completed! <a href="my_certificates.php">View your certificate</a></div>
<?php endif; ?>

<div class="mt-4">
<a href="my_quizzes.php" class="btn btn-primary btn-lg">Back to Quizzes</a>
<a href="my_quiz_results.php" class="btn btn-secondary btn-lg">My Quiz History</a>
</div>

</div>
</div>
</div>
</body>
</html>
