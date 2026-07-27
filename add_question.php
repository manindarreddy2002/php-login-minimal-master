<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_name'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

$roleQuery = $conn->prepare("SELECT role FROM users WHERE user_name=?");
$roleQuery->bind_param("s", $_SESSION['user_name']);
$roleQuery->execute();
$userRole = $roleQuery->get_result()->fetch_assoc();
if ($userRole['role'] != "Admin") { header("Location:student_dashboard.php"); exit(); }

$quiz_id = (int) ($_GET['quiz_id'] ?? 0);
if ($quiz_id <= 0) { header("Location:manage_quizzes.php"); exit(); }

$quizQuery = $conn->prepare("SELECT quiz_title FROM quizzes WHERE quiz_id=?");
$quizQuery->bind_param("i", $quiz_id);
$quizQuery->execute();
$quiz = $quizQuery->get_result()->fetch_assoc();
if (!$quiz) { echo "Quiz not found."; exit(); }

?>
<!DOCTYPE html>
<html>
<head>
<title>Add Question</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-primary text-white">
<h2>Add Question — <?php echo htmlspecialchars($quiz['quiz_title']); ?></h2>
</div>
<div class="card-body">

<form action="insert_question.php" method="POST">
<input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">

<div class="mb-3">
<label class="form-label">Question</label>
<textarea name="question" class="form-control" rows="3" required></textarea>
</div>

<div class="mb-3">
<label class="form-label">Option 1</label>
<input type="text" name="option1" class="form-control" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Option 2</label>
<input type="text" name="option2" class="form-control" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Option 3</label>
<input type="text" name="option3" class="form-control" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Option 4</label>
<input type="text" name="option4" class="form-control" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Correct Answer</label>
<select name="correct_option" class="form-control" required>
<option value="">Select Correct Option</option>
<option value="1">Option 1</option>
<option value="2">Option 2</option>
<option value="3">Option 3</option>
<option value="4">Option 4</option>
</select>
</div>

<button type="submit" class="btn btn-success">Save Question</button>
<a href="manage_questions.php?quiz_id=<?php echo $quiz_id; ?>" class="btn btn-secondary">Back</a>

</form>

</div>
</div>
</div>
</body>
</html>
