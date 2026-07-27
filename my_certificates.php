<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

require_once "classes/Certificate.php";

$student_id  = (int) $_SESSION['user_id'];
$certHelper  = new Certificate($conn);
$certificates = $certHelper->getByStudent($student_id);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Certificates</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="card shadow-lg">
<div class="card-header bg-success text-white">
<h2>🎓 My Certificates</h2>
</div>
<div class="card-body">

<a href="student_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<?php if (empty($certificates)): ?>
<div class="alert alert-info">No certificates earned yet. Complete a course to earn your certificate!</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>#</th>
<th>Course</th>
<th>Certificate Number</th>
<th>Issued On</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($certificates as $i => $cert): ?>
<tr>
<td><?php echo $i + 1; ?></td>
<td><?php echo htmlspecialchars($cert['course_title']); ?></td>
<td><code><?php echo htmlspecialchars($cert['certificate_number']); ?></code></td>
<td><?php echo date('d M Y', strtotime($cert['issued_at'])); ?></td>
<td>
<a href="certificate_detail.php?id=<?php echo $cert['certificate_id']; ?>" class="btn btn-primary btn-sm">View</a>
<a href="download_certificate.php?id=<?php echo $cert['certificate_id']; ?>" class="btn btn-success btn-sm">Download PDF</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php endif; ?>

</div>
</div>
</div>
</body>
</html>
