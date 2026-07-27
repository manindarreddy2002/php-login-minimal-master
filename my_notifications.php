<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

require_once "classes/Notification.php";

$student_id = (int) $_SESSION['user_id'];
$notif      = new Notification($conn);

// Mark single as read
if (isset($_GET['read'])) {
    $notif->markRead((int) $_GET['read'], $student_id);
    header("Location:my_notifications.php");
    exit();
}

// Mark all as read
if (isset($_GET['read_all'])) {
    $notif->markAllRead($student_id);
    header("Location:my_notifications.php");
    exit();
}

$notifications = $notif->getByStudent($student_id);
$unread        = $notif->countUnread($student_id);

$typeIcons = [
    'lesson'       => '📖',
    'assignment'   => '📝',
    'quiz'         => '📊',
    'certificate'  => '🎓',
    'announcement' => '📢',
    'general'      => '🔔',
];

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Notifications</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg">
<div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
<h2>🔔 My Notifications <?php if ($unread > 0): ?><span class="badge bg-danger"><?php echo $unread; ?></span><?php endif; ?></h2>
<?php if ($unread > 0): ?>
<a href="my_notifications.php?read_all=1" class="btn btn-light btn-sm">Mark All as Read</a>
<?php endif; ?>
</div>
<div class="card-body">

<a href="student_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<?php if (empty($notifications)): ?>
<div class="alert alert-info">No notifications yet.</div>
<?php else: ?>
<ul class="list-group">
<?php foreach ($notifications as $n): ?>
<li class="list-group-item d-flex justify-content-between align-items-start <?php echo $n['is_read'] ? '' : 'list-group-item-warning'; ?>">
  <div>
    <span class="me-2"><?php echo $typeIcons[$n['type']] ?? '🔔'; ?></span>
    <?php echo htmlspecialchars($n['message']); ?>
    <br>
    <small class="text-muted"><?php echo date('d M Y H:i', strtotime($n['created_at'])); ?></small>
  </div>
  <?php if (!$n['is_read']): ?>
  <a href="my_notifications.php?read=<?php echo $n['notification_id']; ?>" class="btn btn-sm btn-outline-secondary ms-3 text-nowrap">Mark Read</a>
  <?php else: ?>
  <span class="badge bg-secondary ms-3">Read</span>
  <?php endif; ?>
</li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

</div>
</div>
</div>
</body>
</html>
