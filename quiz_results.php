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

$filter_course = (int) ($_GET['course_id'] ?? 0);
$filter_module = (int) ($_GET['module_id'] ?? 0);
$filter_quiz   = (int) ($_GET['quiz_id'] ?? 0);

$where  = [];
$params = [];
$types  = "";

if ($filter_course > 0) { $where[] = "q.course_id=?";  $params[] = $filter_course; $types .= "i"; }
if ($filter_module > 0) { $where[] = "q.module_id=?";  $params[] = $filter_module; $types .= "i"; }
if ($filter_quiz   > 0) { $where[] = "qa.quiz_id=?";   $params[] = $filter_quiz;   $types .= "i"; }

$whereSQL = count($where) ? "WHERE " . implode(" AND ", $where) : "";

$sql = "SELECT qa.score, qa.total_questions, qa.percentage, qa.passed, qa.attempted_at,
               u.user_name, u.user_email,
               q.quiz_title, q.pass_marks,
               cm.module_title, c.course_title
        FROM quiz_attempts qa
        INNER JOIN users u ON qa.student_id = u.user_id
        INNER JOIN quizzes q ON qa.quiz_id = q.quiz_id
        INNER JOIN course_modules cm ON q.module_id = cm.module_id
        INNER JOIN courses c ON q.course_id = c.course_id
        $whereSQL
        ORDER BY qa.attempted_at DESC";

$stmt = $conn->prepare($sql);
if ($types) { $stmt->bind_param($types, ...$params); }
$stmt->execute();
$results = $stmt->get_result();

$courses = $conn->query("SELECT course_id, course_title FROM courses ORDER BY course_title");
$modules = $conn->query("SELECT cm.module_id, cm.module_title, c.course_title FROM course_modules cm INNER JOIN courses c ON cm.course_id=c.course_id ORDER BY c.course_title");
$quizzes = $conn->query("SELECT quiz_id, quiz_title FROM quizzes ORDER BY quiz_title");

?>
<!DOCTYPE html>
<html>
<head>
<title>Quiz Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg">
<div class="card-header bg-dark text-white">
<h2>Quiz Results — All Students</h2>
</div>
<div class="card-body">

<a href="admin_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<form method="GET" class="row g-2 mb-4">
<div class="col-md-3">
<select name="course_id" class="form-control">
<option value="">All Courses</option>
<?php while ($row = $courses->fetch_assoc()): ?>
<option value="<?php echo $row['course_id']; ?>" <?php echo ($filter_course == $row['course_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($row['course_title']); ?>
</option>
<?php endwhile; ?>
</select>
</div>
<div class="col-md-3">
<select name="module_id" class="form-control">
<option value="">All Modules</option>
<?php while ($row = $modules->fetch_assoc()): ?>
<option value="<?php echo $row['module_id']; ?>" <?php echo ($filter_module == $row['module_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($row['course_title']); ?> - <?php echo htmlspecialchars($row['module_title']); ?>
</option>
<?php endwhile; ?>
</select>
</div>
<div class="col-md-3">
<select name="quiz_id" class="form-control">
<option value="">All Quizzes</option>
<?php while ($row = $quizzes->fetch_assoc()): ?>
<option value="<?php echo $row['quiz_id']; ?>" <?php echo ($filter_quiz == $row['quiz_id']) ? 'selected' : ''; ?>>
<?php echo htmlspecialchars($row['quiz_title']); ?>
</option>
<?php endwhile; ?>
</select>
</div>
<div class="col-md-3">
<button type="submit" class="btn btn-primary w-100">Filter</button>
</div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Student</th>
<th>Email</th>
<th>Course</th>
<th>Module</th>
<th>Quiz</th>
<th>Score</th>
<th>Percentage</th>
<th>Status</th>
<th>Date</th>
</tr>
</thead>
<tbody>
<?php if ($results->num_rows > 0): while ($row = $results->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['user_name']); ?></td>
<td><?php echo htmlspecialchars($row['user_email']); ?></td>
<td><?php echo htmlspecialchars($row['course_title']); ?></td>
<td><?php echo htmlspecialchars($row['module_title']); ?></td>
<td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
<td><?php echo $row['score']; ?>/<?php echo $row['total_questions']; ?></td>
<td><?php echo number_format($row['percentage'], 1); ?>%</td>
<td>
<?php if ($row['passed']): ?>
<span class="badge bg-success">Pass</span>
<?php else: ?>
<span class="badge bg-danger">Fail</span>
<?php endif; ?>
</td>
<td><?php echo $row['attempted_at']; ?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="9" class="text-center">No Results Found</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

</div>
</div>
</div>
</body>
</html>
