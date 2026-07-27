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





// Instructor Details

$userQuery=$conn->prepare("

SELECT user_name,user_email

FROM users

WHERE user_id=?

");


$userQuery->bind_param("i",$instructor_id);


$userQuery->execute();


$user=$userQuery->get_result()->fetch_assoc();





// Total Assigned Courses

$courseCount=$conn->prepare("

SELECT COUNT(*) AS total

FROM course_instructors

WHERE instructor_id=?

");


$courseCount->bind_param("i",$instructor_id);


$courseCount->execute();


$totalCourses=$courseCount->get_result()->fetch_assoc()['total'];






// Total Students

$studentCount=$conn->prepare("

SELECT COUNT(DISTINCT e.student_id) AS total

FROM enrollments e


INNER JOIN course_instructors ci

ON e.course_id=ci.course_id


WHERE ci.instructor_id=?

");



$studentCount->bind_param("i",$instructor_id);


$studentCount->execute();


$totalStudents=$studentCount->get_result()->fetch_assoc()['total'];







// Student Activity Count

$activityCount=$conn->prepare("

SELECT COUNT(*) AS total

FROM lesson_completion lc


INNER JOIN learning_content l

ON lc.content_id=l.content_id


INNER JOIN course_modules cm

ON l.module_id=cm.module_id


INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id


WHERE ci.instructor_id=?

");



$activityCount->bind_param("i",$instructor_id);


$activityCount->execute();


$totalActivity=$activityCount->get_result()->fetch_assoc()['total'];







// Assigned Courses


$courses=$conn->prepare("

SELECT

c.course_id,

c.course_title,

c.course_category,

c.course_level


FROM course_instructors ci


INNER JOIN courses c


ON ci.course_id=c.course_id



WHERE ci.instructor_id=?

");



$courses->bind_param("i",$instructor_id);


$courses->execute();



$courseResult=$courses->get_result();



?>

<!DOCTYPE html>

<html>

<head>

<title>
Instructor Dashboard
</title>


<meta charset="UTF-8">


<meta name="viewport" content="width=device-width, initial-scale=1">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

font-family:Arial,Helvetica,sans-serif;

}



.card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}



.header{

background:linear-gradient(135deg,#0d6efd,#6610f2);

color:white;

padding:35px;

border-radius:18px 18px 0 0;

}



.stat-card{

transition:.3s;

}


.stat-card:hover{

transform:translateY(-5px);

}



.btn{

border-radius:10px;

}


</style>



</head>



<body>



<div class="container mt-5">



<div class="card">



<<div class="card-header bg-primary text-white">

<div class="d-flex justify-content-between align-items-center">


<div>

<h2>

<i class="bi bi-person-workspace"></i>

Welcome Instructor 

<?php echo htmlspecialchars($user['user_name']); ?>

</h2>


<p class="mb-0">

<?php echo htmlspecialchars($user['user_email']); ?>

</p>

</div>



<div>

<a href="logout.php" class="btn btn-danger">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>


</div>

</div>





<div class="card-body">





<!-- Dashboard Statistics -->


<div class="row mb-4">



<div class="col-md-4 mb-3">


<div class="card stat-card text-center">


<div class="card-body">


<i class="bi bi-book-fill text-primary fs-1"></i>



<h2>

<?php echo $totalCourses; ?>

</h2>



<p class="text-muted">

Assigned Courses

</p>


</div>


</div>


</div>







<div class="col-md-4 mb-3">


<div class="card stat-card text-center">


<div class="card-body">


<i class="bi bi-people-fill text-success fs-1"></i>



<h2>

<?php echo $totalStudents; ?>

</h2>



<p class="text-muted">

Total Students

</p>


</div>


</div>


</div>








<div class="col-md-4 mb-3">


<div class="card stat-card text-center">


<div class="card-body">


<i class="bi bi-activity text-warning fs-1"></i>



<h2>

<?php echo $totalActivity; ?>

</h2>



<p class="text-muted">

Student Activities

</p>


</div>


</div>


</div>



</div>







<!-- Buttons -->


<div class="mb-4">


<a href="instructor_courses.php"

class="btn btn-primary me-2">


<i class="bi bi-book-fill"></i>


My Courses


</a>





<a href="instructor_students.php"

class="btn btn-primary me-2">


<i class="bi bi-people-fill"></i>


View Students


</a>





<a href="instructor_assignment_submissions.php"

class="btn btn-primary me-2">


<i class="bi bi-file-earmark-check-fill"></i>


View Submissions


</a>





<a href="instructor_quizzes.php"

class="btn btn-primary">


<i class="bi bi-question-circle-fill"></i>


Manage Quizzes


</a>



</div>





<h4>

<i class="bi bi-journal-bookmark-fill"></i>


Assigned Courses

</h4>


<hr>







<div class="row">



<?php


if($courseResult->num_rows>0)

{


while($course=$courseResult->fetch_assoc())

{


?>



<div class="col-md-4 mb-4">


<div class="card h-100">



<div class="card-body">



<h5 class="fw-bold">


<i class="bi bi-book"></i>


<?php echo htmlspecialchars($course['course_title']); ?>


</h5>





<p>

<b>Category:</b>

<?php echo htmlspecialchars($course['course_category']); ?>


</p>





<p>

<b>Level:</b>

<?php echo htmlspecialchars($course['course_level']); ?>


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



<div class="alert alert-warning">


No Courses Assigned Yet


</div>



<?php

}


?>



</div>



</div>



</div>



</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>