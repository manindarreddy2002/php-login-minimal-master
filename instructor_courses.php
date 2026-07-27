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
    die("Connection Failed : ".$conn->connect_error);
}



$instructor_id=$_SESSION['user_id'];




// Get Instructor Assigned Courses


$sql=$conn->prepare("

SELECT 

c.course_id,
c.course_title,
c.course_category,
c.course_level,
c.duration,
c.course_description


FROM instructor_courses ic


INNER JOIN courses c

ON ic.course_id = c.course_id


WHERE ic.instructor_id = ?


ORDER BY c.course_id DESC


");



$sql->bind_param("i",$instructor_id);


$sql->execute();


$result=$sql->get_result();



?>



<!DOCTYPE html>

<html>

<head>


<title>
My Assigned Courses
</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

}


.course-card{

border:none;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

transition:.3s;

}


.course-card:hover{

transform:translateY(-5px);

}



</style>


</head>



<body>




<div class="container mt-5">



<div class="card shadow-lg">



<div class="card-header bg-primary text-white">


<h2>

<i class="bi bi-book-fill"></i>

My Assigned Courses

</h2>


</div>





<div class="card-body">



<div class="row g-4">





<?php


if($result->num_rows > 0)

{


while($course=$result->fetch_assoc())

{


?>



<div class="col-md-4">



<div class="card course-card h-100">



<div class="card-body">



<h4 class="fw-bold">

<?php echo htmlspecialchars($course['course_title']); ?>

</h4>




<hr>



<p>

<i class="bi bi-grid-fill text-primary"></i>

<b>Category:</b>

<?php echo htmlspecialchars($course['course_category']); ?>

</p>




<p>

<i class="bi bi-bar-chart-fill text-success"></i>

<b>Level:</b>

<?php echo htmlspecialchars($course['course_level']); ?>

</p>




<p>

<i class="bi bi-clock-fill text-warning"></i>

<b>Duration:</b>

<?php echo htmlspecialchars($course['duration']); ?>

</p>




<p>

<?php echo htmlspecialchars($course['course_description']); ?>

</p>




<a href="instructor_course_details.php?id=<?php echo $course['course_id']; ?>"

class="btn btn-success">


<i class="bi bi-eye-fill"></i>

View Course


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



<div class="alert alert-warning text-center">


<i class="bi bi-exclamation-triangle-fill"></i>

No Courses Assigned Yet


</div>



<?php

}


?>




</div>





<br>



<a href="instructor_dashboard.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back Dashboard


</a>




</div>


</div>



</div>




</body>


</html>