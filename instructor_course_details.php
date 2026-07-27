<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}


if(!isset($_SESSION['user_id']))
{
    header("Location:index.php");
    exit();
}



$conn=new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Database Connection Failed : ".$conn->connect_error);
}



if(!isset($_GET['id']))
{
    header("Location:instructor_courses.php");
    exit();
}




$course_id=(int)$_GET['id'];

$instructor_id=$_SESSION['user_id'];







// Check Instructor Course Assignment

$check=$conn->prepare("

SELECT id

FROM course_instructors

WHERE instructor_id=?

AND course_id=?

");


$check->bind_param("ii",$instructor_id,$course_id);

$check->execute();


$assigned=$check->get_result();



if($assigned->num_rows==0)
{
    die("Access Denied. Course not assigned to this instructor.");
}







// Get Course Details


$courseQuery=$conn->prepare("

SELECT *

FROM courses

WHERE course_id=?

");


$courseQuery->bind_param("i",$course_id);


$courseQuery->execute();


$course=$courseQuery->get_result()->fetch_assoc();




if(!$course)
{
    die("Course Not Found");
}








// Get Modules


$moduleQuery=$conn->prepare("

SELECT *

FROM course_modules

WHERE course_id=?

ORDER BY module_order ASC

");


$moduleQuery->bind_param("i",$course_id);


$moduleQuery->execute();


$modules=$moduleQuery->get_result();



?>



<!DOCTYPE html>

<html>

<head>


<title>

<?php echo htmlspecialchars($course['course_title']); ?>

</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

}


.card{

border-radius:18px;

border:none;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}


.btn{

border-radius:10px;

}


</style>



</head>




<body>




<div class="container mt-5">





<div class="card shadow-lg">



<div class="card-header bg-success text-white">


<h2>


<i class="bi bi-book-fill"></i>


<?php echo htmlspecialchars($course['course_title']); ?>


</h2>


</div>







<div class="card-body">





<h4>

<i class="bi bi-info-circle"></i>

Course Information

</h4>



<hr>





<p>

<b>Category :</b>

<?php echo htmlspecialchars($course['course_category']); ?>


</p>






<p>

<b>Level :</b>

<?php echo htmlspecialchars($course['course_level']); ?>


</p>







<p>

<b>Description :</b>

<?php echo htmlspecialchars($course['course_description']); ?>


</p>







<hr>







<h4>


<i class="bi bi-folder-fill"></i>


Course Modules


</h4>








<?php


if($modules->num_rows>0)

{


while($module=$modules->fetch_assoc())

{


?>





<div class="card mb-3">


<div class="card-body">



<h5 class="fw-bold">


<i class="bi bi-journal-text"></i>


<?php echo htmlspecialchars($module['module_title']); ?>


</h5>





<p class="text-muted">


<?php echo htmlspecialchars($module['module_description']); ?>


</p>







<div class="d-flex gap-2">


<a href="instructor_learning_content.php?module_id=<?php echo $module['module_id']; ?>"

class="btn btn-primary">

<i class="bi bi-book"></i>

Manage Content

</a>




<a href="instructor_assignments.php?module_id=<?php echo $module['module_id']; ?>"

class="btn btn-success">

<i class="bi bi-file-earmark-check"></i>

Manage Assignments

</a>



</div>





</div>


</div>







<?php


}


}

else

{


?>



<div class="alert alert-warning">


No Modules Available For This Course


</div>



<?php

}


?>








<a href="instructor_courses.php"

class="btn btn-secondary mt-3">


<i class="bi bi-arrow-left"></i>


Back To Courses


</a>






</div>


</div>


</div>





</body>

</html>