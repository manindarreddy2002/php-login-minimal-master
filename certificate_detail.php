<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

require_once "classes/Certificate.php";

$student_id    = (int) $_SESSION['user_id'];
$certificate_id = (int) ($_GET['id'] ?? 0);
if ($certificate_id <= 0) { header("Location:my_certificates.php"); exit(); }

$certHelper = new Certificate($conn);
$cert       = $certHelper->getById($certificate_id);

// Ownership check — students can only view their own certificates
if (!$cert || (int) $cert['student_id'] !== $student_id) {
    header("Location:my_certificates.php");
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Certificate — <?php echo htmlspecialchars($cert['course_title']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  .certificate-box {
    border: 8px double #198754;
    padding: 60px 40px;
    text-align: center;
    background: #fff;
    max-width: 780px;
    margin: 40px auto;
    box-shadow: 0 0 30px rgba(0,0,0,.15);
  }
  .cert-title  { font-size: 2.4rem; font-weight: 700; color: #198754; }
  .cert-name   { font-size: 2rem;   font-weight: 700; color: #0d6efd; margin: 20px 0; }
  .cert-course { font-size: 1.4rem; color: #333; }
  .cert-number { font-size: .85rem; color: #888; margin-top: 30px; }
</style>
</head>
<body class="bg-light">
<div class="container">

<div class="certificate-box" id="cert-print">
  <p class="text-muted mb-1" style="font-size:1rem;">This is to certify that</p>
  <div class="cert-name"><?php echo htmlspecialchars($cert['user_name']); ?></div>
  <p class="text-muted mb-1">has successfully completed the course</p>
  <div class="cert-course"><strong><?php echo htmlspecialchars($cert['course_title']); ?></strong></div>
  <hr class="my-4">
  <p class="text-muted">Issued on: <strong><?php echo date('d F Y', strtotime($cert['issued_at'])); ?></strong></p>
  <p class="cert-number">Certificate No: <?php echo htmlspecialchars($cert['certificate_number']); ?></p>
</div>

<div class="text-center mb-5">
  <a href="download_certificate.php?id=<?php echo $cert['certificate_id']; ?>" class="btn btn-success btn-lg me-2">⬇ Download PDF</a>
  <a href="my_certificates.php" class="btn btn-secondary btn-lg">Back to My Certificates</a>
</div>

</div>
</body>
</html>
