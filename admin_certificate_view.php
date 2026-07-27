<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_name'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed"); }

$roleQuery = $conn->prepare("SELECT role FROM users WHERE user_name=?");
$roleQuery->bind_param("s", $_SESSION['user_name']);
$roleQuery->execute();
if ($roleQuery->get_result()->fetch_assoc()['role'] != "Admin") { header("Location:student_dashboard.php"); exit(); }

require_once "classes/Certificate.php";

$certificate_id = (int) ($_GET['id'] ?? 0);
if ($certificate_id <= 0) { header("Location:admin_certificates.php"); exit(); }

$cert = (new Certificate($conn))->getById($certificate_id);
if (!$cert) { header("Location:admin_certificates.php"); exit(); }

$issued = date('d F Y', strtotime($cert['issued_at']));

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Certificate Preview</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  .certificate-box {
    border: 8px double #198754; padding: 60px 40px; text-align: center;
    background: #fff; max-width: 780px; margin: 40px auto;
    box-shadow: 0 0 30px rgba(0,0,0,.15);
  }
  .cert-name   { font-size: 2rem; font-weight: 700; color: #0d6efd; margin: 20px 0; }
  .cert-course { font-size: 1.4rem; color: #333; }
  .cert-number { font-size: .85rem; color: #888; margin-top: 30px; }
</style>
</head>
<body class="bg-light">
<div class="container">
<div class="certificate-box">
  <h2 class="text-success">🎓 Certificate of Completion</h2>
  <hr>
  <p class="text-muted">This is to certify that</p>
  <div class="cert-name"><?php echo htmlspecialchars($cert['user_name']); ?></div>
  <p class="text-muted">has successfully completed the course</p>
  <div class="cert-course"><strong><?php echo htmlspecialchars($cert['course_title']); ?></strong></div>
  <hr class="my-4">
  <p class="text-muted">Issued on: <strong><?php echo $issued; ?></strong></p>
  <p class="cert-number">Certificate No: <?php echo htmlspecialchars($cert['certificate_number']); ?></p>
</div>
<div class="text-center mb-5">
  <a href="admin_certificates.php" class="btn btn-secondary btn-lg">Back to Certificates</a>
</div>
</div>
</body>
</html>
