<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_name'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

$roleQuery = $conn->prepare("SELECT role FROM users WHERE user_name=?");
$roleQuery->bind_param("s", $_SESSION['user_name']);
$roleQuery->execute();
if ($roleQuery->get_result()->fetch_assoc()['role'] != "Admin") { header("Location:student_dashboard.php"); exit(); }

$ann_id = (int) ($_GET['id'] ?? 0);
if ($ann_id <= 0) { header("Location:manage_announcements.php"); exit(); }

$annStmt = $conn->prepare("SELECT * FROM announcements WHERE announcement_id=?");
$annStmt->bind_param("i", $ann_id);
$annStmt->execute();
$ann = $annStmt->get_result()->fetch_assoc();
if (!$ann) { header("Location:manage_announcements.php"); exit(); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $body        = trim($_POST['body'] ?? '');
    $target_type = in_array($_POST['target_type'] ?? '', ['all', 'course']) ? $_POST['target_type'] : 'all';
    $course_id   = ($target_type === 'course') ? (int) ($_POST['target_course_id'] ?? 0) : null;
    $scheduled_at = trim($_POST['scheduled_at'] ?? '');

    if ($title === '') $errors[] = "Title is required.";
    if ($body  === '') $errors[] = "Body is required.";
    if ($target_type === 'course' && ($course_id === null || $course_id <= 0)) $errors[] = "Please select a course.";

    if (empty($errors)) {
        $sched = ($scheduled_at !== '') ? $scheduled_at : null;
        $upd   = $conn->prepare(
            "UPDATE announcements SET title=?, body=?, target_type=?, target_course_id=?, scheduled_at=? WHERE announcement_id=?"
        );
        $upd->bind_param("sssisi", $title, $body, $target_type, $course_id, $sched, $ann_id);
        $upd->execute();
        header("Location:manage_announcements.php?msg=saved");
        exit();
    }

    // Merge POST into $ann for re-display
    $ann = array_merge($ann, $_POST);
}

$courses = $conn->query("SELECT course_id, course_title FROM courses ORDER BY course_title ASC")->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Announcement</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg" style="max-width:700px;margin:auto;">
<div class="card-header bg-dark text-white">
<h2>✏️ Edit Announcement</h2>
</div>
<div class="card-body">

<a href="manage_announcements.php" class="btn btn-secondary mb-3">Back</a>

<?php foreach ($errors as $e): ?>
<div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div>
<?php endforeach; ?>

<form method="POST">
<div class="mb-3">
  <label class="form-label fw-bold">Title *</label>
  <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($ann['title']); ?>" required>
</div>

<div class="mb-3">
  <label class="form-label fw-bold">Body *</label>
  <textarea name="body" class="form-control" rows="4" required><?php echo htmlspecialchars($ann['body']); ?></textarea>
</div>

<div class="mb-3">
  <label class="form-label fw-bold">Send To</label>
  <select name="target_type" id="target_type" class="form-select" onchange="toggleCourse(this.value)">
    <option value="all" <?php echo $ann['target_type'] === 'all' ? 'selected' : ''; ?>>All Students</option>
    <option value="course" <?php echo $ann['target_type'] === 'course' ? 'selected' : ''; ?>>Students in a Course</option>
  </select>
</div>

<div class="mb-3" id="course_select" style="display:<?php echo $ann['target_type'] === 'course' ? 'block' : 'none'; ?>">
  <label class="form-label fw-bold">Select Course</label>
  <select name="target_course_id" class="form-select">
    <option value="">-- Select Course --</option>
    <?php foreach ($courses as $c): ?>
    <option value="<?php echo $c['course_id']; ?>" <?php echo ((int)$ann['target_course_id'] === (int)$c['course_id']) ? 'selected' : ''; ?>>
      <?php echo htmlspecialchars($c['course_title']); ?>
    </option>
    <?php endforeach; ?>
  </select>
</div>

<div class="mb-3">
  <label class="form-label fw-bold">Schedule (optional)</label>
  <input type="datetime-local" name="scheduled_at" class="form-control"
    value="<?php echo $ann['scheduled_at'] ? date('Y-m-d\TH:i', strtotime($ann['scheduled_at'])) : ''; ?>">
</div>

<button type="submit" class="btn btn-warning btn-lg w-100">Update Announcement</button>
</form>

</div>
</div>
</div>
<script>
function toggleCourse(val) {
  document.getElementById('course_select').style.display = val === 'course' ? 'block' : 'none';
}
</script>
</body>
</html>
