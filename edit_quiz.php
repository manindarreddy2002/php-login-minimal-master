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

$quiz_id = (int) ($_GET['id'] ?? 0);
if ($quiz_id <= 0) { header("Location:manage_quizzes.php"); exit(); }

$quizQuery = $conn->prepare("SELECT * FROM quizzes WHERE quiz_id=?");
$quizQuery->bind_param("i", $quiz_id);
$quizQuery->execute();
$quiz = $quizQuery->get_result()->fetch_assoc();
if (!$quiz) { echo "Quiz not found."; exit(); }

$courses = $conn->query("SELECT course_id, course_title FROM courses ORDER BY course_title");
$modules = $conn->query("
    SELECT cm.module_id, cm.module_title, c.course_title
    FROM course_modules cm
    INNER JOIN courses c ON cm.course_id = c.course_id
    ORDER BY c.course_title, cm.module_order
");

?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Quiz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-warning">
<h2>Edit Quiz</h2>
</div>
<div class="card-body">

<form action="update_quiz.php" method="POST">
<input type="hidden" name="quiz_id" value="<?php echo $quiz['quiz_id']; ?>">

<div class="mb-3">
<label class="form-label">Course</label>
<select name="course_id" class="form-control" required>
<option value="">Select Course</option>
<?php while ($row = $courses->fetch_assoc()): ?>
<option value="<?php echo $row['course_id']; ?>" <?php echo ($row['course_id'] == $quiz['course_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($row['course_title']); ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Module</label>
<select name="module_id" class="form-control" required>
<option value="">Select Module</option>
<?php while ($row = $modules->fetch_assoc()): ?>
<option value="<?php echo $row['module_id']; ?>" <?php echo ($row['module_id'] == $quiz['module_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($row['course_title']); ?> - <?php echo htmlspecialchars($row['module_title']); ?>
</option>
<?php endwhile; ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Quiz Title</label>
<input type="text" name="quiz_title" class="form-control" value="<?php echo htmlspecialchars($quiz['quiz_title']); ?>" required maxlength="255">
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="quiz_description" class="form-control" rows="3"><?php echo htmlspecialchars($quiz['quiz_description']); ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Pass Marks (%)</label>
<input type="number" name="pass_marks" class="form-control" value="<?php echo $quiz['pass_marks']; ?>" min="1" max="100" required>
</div>

<button type="submit" class="btn btn-warning">Update Quiz</button>
<a href="manage_quizzes.php" class="btn btn-secondary">Back</a>

</form>

</div>
</div>
</div>
</body>
</html>
