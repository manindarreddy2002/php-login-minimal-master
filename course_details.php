<?php

session_start();


$conn = new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed");
}



if(!isset($_SESSION['user_id']))
{
    header("Location:index.php");
    exit();
}



if(!isset($_GET['id']))
{
    die("Course ID Missing");
}



$student_id = $_SESSION['user_id'];

$course_id = $_GET['id'];



// Get Course Details

$course = $conn->query("SELECT * FROM courses WHERE course_id='$course_id'");



if($course->num_rows == 0)
{
    die("Course Not Found");
}



$courseRow = $course->fetch_assoc();



// Get Modules

$modules = $conn->query("SELECT * FROM course_modules

WHERE course_id='$course_id'

ORDER BY module_order ASC");



?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>
<?php echo htmlspecialchars($courseRow['course_title']); ?>
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>


body{

background:#f4f7fc;

font-family:Arial,Helvetica,sans-serif;

}



.course-banner{

background:linear-gradient(135deg,#0d6efd,#6610f2);

color:white;

padding:40px;

border-radius:20px;

margin-bottom:30px;

}



.course-banner h1{

font-weight:bold;

}



.info-card{

border:none;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}



.module-card{

border:none;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

margin-bottom:20px;

}



.content-card{

background:#f8f9fa;

border-radius:12px;

padding:15px;

margin-bottom:15px;

}



.badge{

font-size:14px;

}


</style>


</head>


<body>


<div class="container-fluid px-4 py-4">


<!-- Course Header -->


<div class="course-banner">


<div class="row align-items-center">


<div class="col-md-8">


<h1>

<i class="bi bi-book-fill"></i>

<?php echo htmlspecialchars($courseRow['course_title']); ?>

</h1>



<p class="mt-3">

<?php echo htmlspecialchars($courseRow['course_description']); ?>

</p>



<span class="badge bg-light text-dark me-2">

<?php echo htmlspecialchars($courseRow['course_category']); ?>

</span>



<span class="badge bg-warning text-dark">

<?php echo htmlspecialchars($courseRow['course_level']); ?>

</span>


</div>



<div class="col-md-4 text-center">


<i class="bi bi-mortarboard-fill"

style="font-size:120px;">

</i>


</div>


</div>


</div>




<!-- Course Information -->


<div class="card info-card mb-4">


<div class="card-body">


<h3 class="fw-bold">

<i class="bi bi-info-circle-fill"></i>

Course Information

</h3>


<hr>


<div class="row g-3">


<div class="col-md-3">


<div class="p-3 bg-light rounded text-center">


<h5>

<i class="bi bi-clock-fill text-primary"></i>

Duration

</h5>


<p class="fw-bold">

<?php echo htmlspecialchars($courseRow['duration']); ?>

</p>


</div>


</div>



<div class="col-md-3">


<div class="p-3 bg-light rounded text-center">


<h5>

<i class="bi bi-bar-chart-fill text-success"></i>

Level

</h5>


<p class="fw-bold">

<?php echo htmlspecialchars($courseRow['course_level']); ?>

</p>


</div>


</div>



<div class="col-md-3">


<div class="p-3 bg-light rounded text-center">


<h5>

<i class="bi bi-tag-fill text-warning"></i>

Category

</h5>


<p class="fw-bold">

<?php echo htmlspecialchars($courseRow['course_category']); ?>

</p>


</div>


</div>



<div class="col-md-3">


<div class="p-3 bg-light rounded text-center">


<h5>

<i class="bi bi-check-circle-fill text-success"></i>

Status

</h5>


<p class="fw-bold">

<?php echo htmlspecialchars($courseRow['course_status']); ?>

</p>


</div>


</div>


</div>


</div>


</div>

<!-- Prerequisites and Learning Outcomes -->

<div class="row g-4 mb-4">


<div class="col-lg-6">


<div class="card info-card h-100">


<div class="card-body">


<h4 class="fw-bold">

<i class="bi bi-list-check text-primary"></i>

Prerequisites

</h4>


<hr>


<p>

<?php 

echo nl2br(htmlspecialchars($courseRow['prerequisites'])); 

?>

</p>


</div>


</div>


</div>



<div class="col-lg-6">


<div class="card info-card h-100">


<div class="card-body">


<h4 class="fw-bold">


<i class="bi bi-lightbulb-fill text-warning"></i>

Learning Outcomes


</h4>


<hr>


<p>

<?php

echo nl2br(htmlspecialchars($courseRow['learning_outcomes']));

?>

</p>


</div>


</div>


</div>


</div>





<!-- Course Curriculum -->


<div class="card info-card mb-4">


<div class="card-body">


<h3 class="fw-bold mb-4">


<i class="bi bi-journal-text"></i>

Course Curriculum


</h3>



<?php


if($modules->num_rows > 0)

{


while($row = $modules->fetch_assoc())

{


?>


<div class="card module-card">


<div class="card-body">


<h5 class="fw-bold">


<i class="bi bi-folder-fill text-primary"></i>


Module <?php echo $row['module_order']; ?> :

<?php echo htmlspecialchars($row['module_title']); ?>


</h5>



<p class="text-muted">


<?php echo htmlspecialchars($row['module_description']); ?>


</p>



<hr>



<h6 class="fw-bold">


<i class="bi bi-play-circle-fill"></i>

Learning Content

</h6>




<?php


$content = $conn->query("

SELECT * FROM learning_content

WHERE module_id='".$row['module_id']."'

ORDER BY display_order ASC

");




if($content->num_rows > 0)


{


while($c = $content->fetch_assoc())

{


?>



<div class="content-card">


<h6 class="fw-bold">


<i class="bi bi-file-earmark-text-fill text-primary"></i>


<?php echo htmlspecialchars($c['title']); ?>


</h6>



<p class="text-muted">


<?php echo htmlspecialchars($c['description']); ?>


</p>





<!-- Content Buttons -->


<?php


if($c['content_type']=="PDF")

{


?>

<a href="<?php echo $c['file_path']; ?>"

target="_blank"

class="btn btn-success btn-sm">


<i class="bi bi-file-pdf-fill"></i>

Open PDF


</a>


<?php


}



else if($c['content_type']=="Video URL")

{


?>


<a href="<?php echo $c['video_url']; ?>"

target="_blank"

class="btn btn-danger btn-sm">


<i class="bi bi-play-fill"></i>

Watch Video


</a>


<?php


}



else if($c['content_type']=="External Link")

{


?>


<a href="<?php echo $c['external_link']; ?>"

target="_blank"

class="btn btn-primary btn-sm">


<i class="bi bi-link-45deg"></i>

Open Link


</a>


<?php


}


else


{


?>


<a href="<?php echo $c['file_path']; ?>"

target="_blank"

class="btn btn-secondary btn-sm">


<i class="bi bi-file-earmark"></i>

Open File


</a>


<?php


}


?>





<?php


$check = $conn->query("

SELECT * FROM lesson_completion

WHERE student_id='$student_id'

AND content_id='".$c['content_id']."'

");




if($check->num_rows > 0)

{


?>


<span class="badge bg-success ms-2">


<i class="bi bi-check-circle-fill"></i>

Completed


</span>



<?php


}

else

{


?>


<a href="mark_complete.php?content_id=<?php echo $c['content_id']; ?>"

class="btn btn-warning btn-sm ms-2">


<i class="bi bi-check2-square"></i>

Mark Complete


</a>



<?php


}


?>


</div>



<?php


}


}


else

{


?>


<p class="text-muted">

No Learning Content Added

</p>


<?php


}


?>


</div>


</div>



<?php


}


}


else

{


?>


<div class="alert alert-warning">


No Modules Available


</div>


<?php


}


?>


</div>


</div>





<!-- Back Button -->


<div class="text-center mt-4">


<a href="my_courses.php"

class="btn btn-secondary btn-lg">


<i class="bi bi-arrow-left"></i>


Back To My Courses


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

Course Details Page

</small>


</p>


</div>



</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>