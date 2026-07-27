<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_name'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

$roleQuery = $conn->prepare("SELECT role, user_id FROM users WHERE user_name=?");
$roleQuery->bind_param("s", $_SESSION['user_name']);
$roleQuery->execute();
$adminUser = $roleQuery->get_result()->fetch_assoc();
if ($adminUser['role'] != "Admin") { header("Location:student_dashboard.php"); exit(); }

require_once "classes/Notification.php";

// Delete
if (isset($_GET['delete'])) {
    $did = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM announcements WHERE announcement_id=?");
    $stmt->bind_param("i", $did);
    $stmt->execute();
    header("Location:manage_announcements.php?msg=deleted");
    exit();
}

// Send Now (dispatch notifications immediately)
if (isset($_GET['send'])) {
    $sid  = (int) $_GET['send'];
    $aStmt = $conn->prepare("SELECT * FROM announcements WHERE announcement_id=?");
    $aStmt->bind_param("i", $sid);
    $aStmt->execute();
    $ann = $aStmt->get_result()->fetch_assoc();
    if ($ann) {
        $notif = new Notification($conn);
        $notif->dispatch(
            $ann['announcement_id'],
            "📢 " . $ann['title'] . ": " . $ann['body'],
            $ann['target_type'],
            (int) ($ann['target_course_id'] ?? 0)
        );
    }
    header("Location:manage_announcements.php?msg=sent");
    exit();
}

$msg = $_GET['msg'] ?? '';

$announcements = $conn->query("
    SELECT a.*, c.course_title, u.user_name AS created_by_name
    FROM announcements a
    LEFT JOIN courses c ON a.target_course_id = c.course_id
    INNER JOIN users u ON a.created_by = u.user_id
    ORDER BY a.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Announcements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg">
<div class="card-header bg-dark text-white">
<h2>📢 Manage Announcements</h2>
</div>
<div class="card-body">

<a href="add_announcement.php" class="btn btn-primary mb-3">+ New Announcement</a>
<a href="admin_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<?php if ($msg === 'deleted'): ?>
<div class="alert alert-warning">Announcement deleted.</div>
<?php elseif ($msg === 'saved'): ?>
<div class="alert alert-success">Announcement saved and notifications sent.</div>
<?php elseif ($msg === 'sent'): ?>
<div class="alert alert-success">Notifications sent successfully to all target students.</div>
<?php endif; ?>

<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Title</th>
<th>Target</th>
<th>Scheduled</th>
<th>Created</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if (empty($announcements)): ?>
<tr><td colspan="6" class="text-center">No announcements yet.</td></tr>
<?php else: ?>
<?php foreach ($announcements as $i => $ann): ?>
<tr>
<td><?php echo $i + 1; ?></td>
<td><?php echo htmlspecialchars($ann['title']); ?></td>
<td>
<?php if ($ann['target_type'] === 'course'): ?>
<span class="badge bg-info text-dark">Course: <?php echo htmlspecialchars($ann['course_title'] ?? 'N/A'); ?></span>
<?php else: ?>
<span class="badge bg-secondary">All Students</span>
<?php endif; ?>
</td>
<td><?php echo $ann['scheduled_at'] ? date('d M Y H:i', strtotime($ann['scheduled_at'])) : '<span class="text-muted">Immediate</span>'; ?></td>
<td><?php echo date('d M Y', strtotime($ann['created_at'])); ?></td>
<td>
<a href="edit_announcement.php?id=<?php echo $ann['announcement_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="manage_announcements.php?send=<?php echo $ann['announcement_id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Send notifications to all target students now?')">Send Now</a>
<a href="manage_announcements.php?delete=<?php echo $ann['announcement_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this announcement?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>
</div>

</div>
</div>
</div>
</body>
</html>
