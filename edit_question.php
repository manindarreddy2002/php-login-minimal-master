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

$question_id = (int) ($_GET['id'] ?? 0);
$quiz_id     = (int) ($_GET['quiz_id'] ?? 0);
if ($question_id <= 0 || $quiz_id <= 0) { header("Location:manage_quizzes.php"); exit(); }

$qQuery = $conn->prepare("SELECT * FROM quiz_questions WHERE question_id=?");
$qQuery->bind_param("i", $question_id);
$qQuery->execute();
$q = $qQuery->get_result()->fetch_assoc();
if (!$q) { echo "Question not found."; exit(); }

?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Question</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-warning">
<h2>Edit Question</h2>
</div>
<div class="card-body">

<form action="update_question.php" method="POST">
<input type="hidden" name="question_id" value="<?php echo $q['question_id']; ?>">
<input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">

<div class="mb-3">
<label class="form-label">Question</label>
<textarea name="question" class="form-control" rows="3" required><?php echo htmlspecialchars($q['question']); ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Option 1</label>
<input type="text" name="option1" class="form-control" value="<?php echo htmlspecialchars($q['option1']); ?>" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Option 2</label>
<input type="text" name="option2" class="form-control" value="<?php echo htmlspecialchars($q['option2']); ?>" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Option 3</label>
<input type="text" name="option3" class="form-control" value="<?php echo htmlspecialchars($q['option3']); ?>" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Option 4</label>
<input type="text" name="option4" class="form-control" value="<?php echo htmlspecialchars($q['option4']); ?>" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Correct Answer</label>
<select name="correct_option" class="form-control" required>
<?php for ($i = 1; $i <= 4; $i++): ?>
<option value="<?php echo $i; ?>" <?php echo ($q['correct_option'] == $i) ? 'selected' : ''; ?>>Option <?php echo $i; ?></option>
<?php endfor; ?>
</select>
</div>

<button type="submit" class="btn btn-warning">Update Question</button>
<a href="manage_questions.php?quiz_id=<?php echo $quiz_id; ?>" class="btn btn-secondary">Back</a>

</form>

</div>
</div>
</div>
</body>
</html>
