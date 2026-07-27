<?php

session_start();

$conn = new mysqli("localhost","root","","login");

$result = $conn->query("SELECT * FROM courses");

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Available Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{

background:#f4f7fc;

}

.course-header{

background:linear-gradient(135deg,#0d6efd,#4f8dfd);

color:white;

padding:35px;

border-radius:18px;

margin-bottom:35px;

}

.course-card{

border:none;

border-radius:18px;

transition:.3s;

box-shadow:0 5px 15px rgba(0,0,0,.08);

height:100%;

}

.course-card:hover{

transform:translateY(-8px);

box-shadow:0 12px 25px rgba(0,0,0,.15);

}

.course-icon{

font-size:70px;

color:#0d6efd;

}

.badge{

font-size:.85rem;

}

</style>

</head>

<body>

<div class="container-fluid px-4 py-4">

<div class="course-header">

<div class="row align-items-center">

<div class="col-md-8">

<h2>

<i class="bi bi-book-half"></i>

Available Courses

</h2>

<p class="mb-0">

Browse and enroll in courses to continue your learning journey.

</p>

</div>

<div class="col-md-4">

<input

type="text"

class="form-control"

placeholder="Search Courses...">

</div>

</div>

</div>

<div class="row g-4">

<?php

while($row = $result->fetch_assoc())

{

?>

<div class="col-lg-4 col-md-6">

<div class="card course-card">

<div class="card-body">

<div class="text-center mb-3">

<i class="bi bi-journal-bookmark-fill course-icon"></i>

</div>

<h4 class="fw-bold text-center">

<?php echo htmlspecialchars($row['course_title']); ?>

</h4>

<div class="text-center mb-3">

<span class="badge bg-primary">

<?php echo htmlspecialchars($row['course_category']); ?>

</span>

<span class="badge bg-success">

<?php echo htmlspecialchars($row['course_level']); ?>

</span>

</div>

<p class="text-muted">

<?php echo htmlspecialchars($row['course_description']); ?>

</p>

<!-- Course Actions -->

<div class="d-flex justify-content-between mt-4">

<a href="enroll_course.php?id=<?php echo $row['course_id']; ?>"
class="btn btn-success">

<i class="bi bi-check-circle-fill"></i>

Enroll

</a>


<a href="course_details.php?id=<?php echo $row['course_id']; ?>"
class="btn btn-primary">

<i class="bi bi-eye-fill"></i>

View Details

</a>

</div>


</div>

</div>

</div>


<?php

}

?>


</div>


<!-- Back Button -->

<div class="text-center mt-5">

<a href="student_dashboard.php"
class="btn btn-secondary btn-lg">

<i class="bi bi-arrow-left"></i>

Back to Dashboard

</a>

</div>


<!-- Footer -->

<div class="text-center mt-5">

<hr>

<p class="text-muted">

© <?php echo date("Y"); ?>

Learning Management System

<br>

<small>

Course Listing Page

</small>

</p>

</div>


</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>