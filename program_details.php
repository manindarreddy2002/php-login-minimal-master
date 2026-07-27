<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}

$conn=new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}


if(!isset($_GET['id']))
{
    header("Location:view_programs.php");
    exit();
}


$program_id=$_GET['id'];

$user_id=$_SESSION['user_id'] ?? 0;



// Program Details

$programQuery=$conn->query("

SELECT *

FROM programs

WHERE program_id='$program_id'

");


if($programQuery->num_rows==0)
{
    die("Program Not Found");
}


$program=$programQuery->fetch_assoc();



// Courses Count

$countQuery=$conn->query("

SELECT COUNT(*) total

FROM program_courses

WHERE program_id='$program_id'

");


$total_courses=$countQuery->fetch_assoc()['total'];



// Courses

$courses=$conn->query("

SELECT courses.*

FROM program_courses

INNER JOIN courses

ON program_courses.course_id=courses.course_id

WHERE program_courses.program_id='$program_id'

");

?>


<!DOCTYPE html>

<html>

<head>

<title>
<?php echo htmlspecialchars($program['program_name']); ?>
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


<style>


body{

background:#f4f7fc;

font-family:Arial;

}


.program-banner{

background:linear-gradient(135deg,#0d6efd,#6610f2);

color:white;

padding:45px;

border-radius:25px;

box-shadow:0 10px 25px rgba(0,0,0,.15);

}


.info-card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

transition:.3s;

}


.info-card:hover{

transform:translateY(-5px);

}


.course-card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

transition:.3s;

height:100%;

}


.course-card:hover{

transform:translateY(-8px);

}


</style>


</head>


<body>


<div class="container py-5">


<!-- PROGRAM HEADER -->


<div class="program-banner">


<h1 class="fw-bold">

<i class="bi bi-mortarboard-fill"></i>

<?php echo htmlspecialchars($program['program_name']); ?>

</h1>


<p class="fs-5 mt-3">

<?php echo htmlspecialchars($program['program_description']); ?>

</p>



<div class="mt-3">


<span class="badge bg-light text-dark fs-6 me-2">

<i class="bi bi-bar-chart-fill"></i>

<?php echo $program['program_level']; ?>

</span>


<span class="badge bg-warning text-dark fs-6">

<i class="bi bi-clock"></i>

<?php echo $program['duration']; ?>

</span>


</div>


</div>

<!-- PROGRAM STATISTICS -->

<div class="row g-4 mt-4">


<div class="col-md-4">

<div class="card info-card">

<div class="card-body text-center">

<i class="bi bi-book-fill fs-1 text-primary"></i>

<h3 class="fw-bold mt-2">

<?php echo $total_courses; ?>

</h3>

<p class="text-muted mb-0">

Total Courses

</p>

</div>

</div>

</div>



<div class="col-md-4">

<div class="card info-card">

<div class="card-body text-center">

<i class="bi bi-person-check-fill fs-1 text-success"></i>

<h3 class="fw-bold mt-2">

Active Learning

</h3>

<p class="text-muted mb-0">

Track your progress

</p>

</div>

</div>

</div>




<div class="col-md-4">

<div class="card info-card">

<div class="card-body text-center">

<i class="bi bi-award-fill fs-1 text-warning"></i>

<h3 class="fw-bold mt-2">

Certificate

</h3>

<p class="text-muted mb-0">

Complete all courses

</p>

</div>

</div>

</div>



</div>




<!-- COURSES SECTION -->


<div class="mt-5">


<h2 class="fw-bold mb-4">

<i class="bi bi-journal-bookmark-fill text-primary"></i>

Included Courses

</h2>



<div class="row g-4">



<?php


if($courses->num_rows > 0)

{


while($course=$courses->fetch_assoc())

{


// Calculate Progress


$total=$conn->query("

SELECT COUNT(*) total

FROM learning_content lc

INNER JOIN course_modules cm

ON lc.module_id=cm.module_id

WHERE cm.course_id='".$course['course_id']."'

")->fetch_assoc()['total'];





$completed=$conn->query("

SELECT COUNT(*) completed

FROM lesson_completion l

INNER JOIN learning_content lc

ON l.content_id=lc.content_id

INNER JOIN course_modules cm

ON lc.module_id=cm.module_id

WHERE l.student_id='$user_id'

AND cm.course_id='".$course['course_id']."'

")->fetch_assoc()['completed'];




$progress=0;


if($total>0)

{

$progress=round(($completed/$total)*100);

}



?>



<div class="col-lg-4 col-md-6">


<div class="card course-card p-4">


<h4 class="fw-bold">

<i class="bi bi-book"></i>

<?php echo htmlspecialchars($course['course_title']); ?>

</h4>



<p class="text-muted">

<?php echo htmlspecialchars($course['course_category']); ?>

</p>




<hr>



<p>

<strong>Level:</strong>

<?php echo htmlspecialchars($course['course_level']); ?>

</p>




<p>

<strong>Status:</strong>

<span class="badge bg-success">

Available

</span>

</p>




<div class="d-flex justify-content-between">

<span>

Course Progress

</span>


<strong>

<?php echo $progress; ?>%

</strong>


</div>




<div class="progress mt-2 mb-3"

style="height:12px;">


<div class="progress-bar bg-success"

style="width:<?php echo $progress;?>%">

</div>


</div>





<a href="course_details.php?id=<?php echo $course['course_id']; ?>"

class="btn btn-primary w-100">


<i class="bi bi-eye-fill"></i>

View Course


</a>



</div>


</div>



<?php


}


}

else

{


?>


<div class="alert alert-warning">

No courses added to this program yet.

</div>


<?php

}

?>



</div>


</div>





<!-- BUTTONS -->


<div class="mt-5 d-flex gap-3 flex-wrap">


<a href="view_courses.php"

class="btn btn-success btn-lg">


<i class="bi bi-search"></i>

Explore Courses


</a>




<a href="student_dashboard.php"

class="btn btn-secondary btn-lg">


<i class="bi bi-arrow-left"></i>

Back Dashboard


</a>



</div>




<!-- FOOTER -->


<div class="text-center mt-5">


<hr>


<p class="text-muted">


Learning Management System |

Program Details

</p>


</div>



</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>