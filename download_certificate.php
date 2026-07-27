<?php

/**
 * download_certificate.php
 * Generates a printable HTML certificate page.
 * Uses browser print-to-PDF — no external library required.
 * Ownership enforced: students can only download their own certificates.
 */

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed"); }

require_once "classes/Certificate.php";

$student_id     = (int) $_SESSION['user_id'];
$certificate_id = (int) ($_GET['id'] ?? 0);
if ($certificate_id <= 0) { header("Location:my_certificates.php"); exit(); }

$certHelper = new Certificate($conn);
$cert       = $certHelper->getById($certificate_id);

if (!$cert || (int) $cert['student_id'] !== $student_id) {
    header("Location:my_certificates.php");
    exit();
}

$issued = date('d F Y', strtotime($cert['issued_at']));

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Certificate — <?php echo htmlspecialchars($cert['course_title']); ?></title>
<style>
  @page { size: A4 landscape; margin: 20mm; }
  body  { font-family: Georgia, serif; background: #fff; margin: 0; }
  .cert {
    border: 10px double #198754;
    padding: 60px 50px;
    text-align: center;
    max-width: 900px;
    margin: 30px auto;
  }
  h1  { font-size: 2.8rem; color: #198754; margin-bottom: 0; }
  h2  { font-size: 2.2rem; color: #0d6efd; margin: 20px 0 10px; }
  h3  { font-size: 1.6rem; color: #333; }
  p   { font-size: 1.1rem; color: #555; }
  hr  { border-color: #198754; margin: 30px 0; }
  .cert-num { font-size: .85rem; color: #999; margin-top: 20px; }
  .no-print { text-align: center; margin: 20px; }
  @media print { .no-print { display: none; } }
</style>
</head>
<body>

<div class="no-print">
  <button onclick="window.print()" style="padding:10px 30px;font-size:1rem;background:#198754;color:#fff;border:none;border-radius:5px;cursor:pointer;">
    🖨 Print / Save as PDF
  </button>
  &nbsp;
  <a href="my_certificates.php" style="font-size:1rem;">← Back</a>
</div>

<div class="cert">
  <h1>🎓 Certificate of Completion</h1>
  <hr>
  <p>This is to certify that</p>
  <h2><?php echo htmlspecialchars($cert['user_name']); ?></h2>
  <p>has successfully completed the course</p>
  <h3><?php echo htmlspecialchars($cert['course_title']); ?></h3>
  <hr>
  <p>Issued on: <strong><?php echo $issued; ?></strong></p>
  <p class="cert-num">Certificate No: <?php echo htmlspecialchars($cert['certificate_number']); ?></p>
</div>

<script>
  // Auto-trigger print dialog when page loads
  window.onload = function() {
    // Small delay so styles render first
    setTimeout(function(){ window.print(); }, 500);
  };
</script>
</body>
</html>
