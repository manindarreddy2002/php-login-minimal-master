<?php

require_once("config/db.php");

session_start();


if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


$instructor_id = $_SESSION['user_id'];



// Check course id

if (!isset($_GET['course_id'])) {

    die("Course not selected");

}


$course_id = $_GET['course_id'];




// Check instructor access

$check = $conn->prepare("

SELECT id

FROM course_instructors

WHERE instructor_id = ?

AND course_id = ?

");


if(!$check){

    die("SQL Error: ".$conn->error);

}


$check->bind_param("ii",$instructor_id,$course_id);


$check->execute();


$access = $check->get_result();



if($access->num_rows == 0){

    die("Access Denied. This course is not assigned to you.");

}




// Get course details

$course = $conn->prepare("

SELECT course_title

FROM courses

WHERE course_id = ?

");


if(!$course){

    die("SQL Error: ".$conn->error);

}


$course->bind_param("i",$course_id);


$course->execute();


$course_result = $course->get_result();


$course_data = $course_result->fetch_assoc();





// Get modules

$stmt = $conn->prepare("

SELECT module_id,
       module_title,
       module_description,
       module_order

FROM course_modules

WHERE course_id = ?

ORDER BY module_order ASC

");


if(!$stmt){

    die("SQL Error: ".$conn->error);

}


$stmt->bind_param("i",$course_id);


$stmt->execute();


$modules = $stmt->get_result();



?>


<!DOCTYPE html>

<html lang="en">

<head>


<meta charset="UTF-8">


<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Course Modules</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

    background:#f4f7fb;

}



.module-card{

    border:none;

    border-radius:15px;

    transition:0.3s;

}



.module-card:hover{

    transform:translateY(-5px);

    box-shadow:0 10px 20px rgba(0,0,0,0.15);

}



.title{

    color:#1d3557;

    font-weight:700;

}


</style>


</head>



<body>


<div class="container mt-5">



<div class="d-flex justify-content-between align-items-center mb-4">



<h2 class="title">

<i class="bi bi-book-fill"></i>

<?= htmlspecialchars($course_data['course_title']); ?>

</h2>



<a href="instructor_content.php" class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back to Courses


</a>


</div>



<hr>



<h4 class="mb-4">

<i class="bi bi-list-ul"></i>

Course Modules

</h4>




<div class="row">



<?php


if($modules->num_rows == 0){


?>


<div class="alert alert-warning">


<i class="bi bi-exclamation-triangle"></i>

No modules available for this course.


</div>



<?php


}



while($module = $modules->fetch_assoc()){


?>



<div class="col-md-4 mb-4">



<div class="card module-card shadow h-100">


<div class="card-body">



<h5 class="card-title">


<i class="bi bi-folder"></i>

<?= htmlspecialchars($module['module_title']); ?>


</h5>



<p class="text-muted">


<?= htmlspecialchars($module['module_description']); ?>


</p>




<p>

<strong>Module Order:</strong>

<?= $module['module_order']; ?>


</p>




<a href="learning_content.php?module_id=<?= $module['module_id']; ?>"


class="btn btn-success w-100">


<i class="bi bi-folder-open"></i>

Manage Content


</a>



</div>


</div>


</div>



<?php


}


?>



</div>


</div>


</body>


</html>