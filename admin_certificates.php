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

require_once "classes/Certificate.php";

$certHelper = new Certificate($conn);
$search     = trim($_GET['search'] ?? '');
$certificates = $certHelper->getAll($search);

// Handle reissue
if (isset($_GET['reissue'])) {
    $rid = (int) $_GET['reissue'];
    $target = $certHelper->getById($rid);
    if ($target) {
        $certHelper->issue((int) $target['student_id'], (int) $target['course_id'], true);
        header("Location:admin_certificates.php?msg=reissued");
        exit();
    }
}

$msg = $_GET['msg'] ?? '';

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Certificates</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg">
<div class="card-header bg-dark text-white">
<h2>🎓 Manage Certificates</h2>
</div>
<div class="card-body">

<a href="admin_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<?php if ($msg === 'reissued'): ?>
<div class="alert alert-success">Certificate reissued successfully.</div>
<?php endif; ?>

<form method="GET" class="d-flex gap-2 mb-3">
<input type="text" name="search" class="form-control" placeholder="Search by student or course..." value="<?php echo htmlspecialchars($search); ?>">
<button class="btn btn-primary">Search</button>
<?php if ($search): ?><a href="admin_certificates.php" class="btn btn-outline-secondary">Clear</a><?php endif; ?>
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Student</th>
<th>Course</th>
<th>Certificate Number</th>
<th>Issued On</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if (empty($certificates)): ?>
<tr><td colspan="6" class="text-center">No certificates found.</td></tr>
<?php else: ?>
<?php foreach ($certificates as $i => $cert): ?>
<tr>
<td><?php echo $i + 1; ?></td>
<td><?php echo htmlspecialchars($cert['user_name']); ?></td>
<td><?php echo htmlspecialchars($cert['course_title']); ?></td>
<td><code><?php echo htmlspecialchars($cert['certificate_number']); ?></code></td>
<td><?php echo date('d M Y', strtotime($cert['issued_at'])); ?></td>
<td>
<a href="admin_certificate_view.php?id=<?php echo $cert['certificate_id']; ?>" class="btn btn-primary btn-sm">View</a>
<a href="admin_certificates.php?reissue=<?php echo $cert['certificate_id']; ?>" class="btn btn-warning btn-sm" onclick="return confirm('Reissue this certificate? The old one will be replaced.')">Reissue</a>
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
