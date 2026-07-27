<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if(!isset($_SESSION['user_id']))
{
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];


$sql = "SELECT courses.*
FROM enrollments
INNER JOIN courses
ON enrollments.course_id = courses.course_id
WHERE enrollments.student_id = '$user_id'";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">


<title>My Courses</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

font-family:Arial,Helvetica,sans-serif;

}



.course-header{


background:linear-gradient(135deg,#198754,#20c997);

color:white;

padding:35px;

border-radius:18px;

margin-bottom:35px;


}



.course-card{


border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

transition:.3s;

height:100%;


}



.course-card:hover{


transform:translateY(-8px);

box-shadow:0 12px 25px rgba(0,0,0,.15);


}



.course-icon{


font-size:70px;

color:#198754;


}



.progress{


height:15px;

border-radius:20px;


}



.badge{


font-size:13px;


}



.btn{


border-radius:12px;


}



</style>



</head>



<body>



<div class="container-fluid px-4 py-4">



<!-- Header -->


<div class="course-header">


<div class="row align-items-center">


<div class="col-md-8">


<h1>


<i class="bi bi-journal-bookmark-fill"></i>


My Courses


</h1>


<p class="mb-0 fs-5">


Continue learning and complete your enrolled courses.


</p>


</div>



<div class="col-md-4 text-center">


<i class="bi bi-mortarboard-fill"

style="font-size:110px;">

</i>


</div>


</div>


</div>





<!-- Course Cards -->


<div class="row g-4">



<?php



while($row = $result->fetch_assoc())


{


?>



<div class="col-lg-4 col-md-6">



<div class="card course-card">



<div class="card-body">



<div class="text-center">


<i class="bi bi-book-fill course-icon"></i>


</div>



<h3 class="fw-bold text-center mt-3">


<?php echo htmlspecialchars($row['course_title']); ?>


</h3>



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




<div class="mb-3">


<strong>


<i class="bi bi-clock-fill"></i>


Duration:


</strong>


<?php echo htmlspecialchars($row['duration']); ?>


</div>



<div class="mb-3">


<strong>


<i class="bi bi-activity"></i>


Status:


</strong>



<span class="badge bg-info text-dark">


<?php echo htmlspecialchars($row['course_status']); ?>


</span>



</div>



<?php


$total_content = $conn->query("


SELECT COUNT(*) AS total

FROM learning_content

INNER JOIN course_modules

ON learning_content.module_id = course_modules.module_id

WHERE course_modules.course_id='".$row['course_id']."'


")->fetch_assoc()['total'];





$completed_content = $conn->query("


SELECT COUNT(*) AS completed

FROM lesson_completion

INNER JOIN learning_content

ON lesson_completion.content_id = learning_content.content_id

INNER JOIN course_modules

ON learning_content.module_id = course_modules.module_id


WHERE lesson_completion.student_id='$user_id'

AND course_modules.course_id='".$row['course_id']."'


")->fetch_assoc()['completed'];




if($total_content > 0)

{


$progress = ($completed_content/$total_content)*100;


}

else

{


$progress = 0;


}



?>


<h6>

Course Progress

</h6>



<div class="progress mb-2">


<div class="progress-bar bg-success"

style="width:<?php echo $progress;?>%">


</div>


</div>


<p class="text-muted">


<?php echo round($progress); ?>% Completed


</p>

<!-- Course Details Buttons -->

<div class="d-flex justify-content-between mt-4">


<a href="course_details.php?id=<?php echo $row['course_id']; ?>"

class="btn btn-primary">


<i class="bi bi-eye-fill"></i>

Continue Learning


</a>



<span class="badge bg-success align-self-center">


<i class="bi bi-check-circle-fill"></i>


Enrolled


</span>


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


Back To Dashboard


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


My Courses Page


</small>


</p>


</div>



</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>


</html>