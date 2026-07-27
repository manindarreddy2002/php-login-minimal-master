<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Check login

if (!isset($_SESSION['user_name'])) {
    header("Location:index.php");
    exit();
}


// Database connection

$conn = new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}


// Check Admin role

$user_name = $_SESSION['user_name'];


$roleQuery = $conn->prepare(
    "SELECT role FROM users WHERE user_name=?"
);


$roleQuery->bind_param("s",$user_name);

$roleQuery->execute();


$roleResult = $roleQuery->get_result();


$userRole = $roleResult->fetch_assoc();



if($userRole['role'] != "Admin")
{
    header("Location:student_dashboard.php");
    exit();
}


?>


<!DOCTYPE html>
<html>

<head>

<title>Add New Course</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow-lg">


<div class="card-header bg-success text-white">

<h2>
Add New Course
</h2>

</div>



<div class="card-body">


<form action="insert_course.php" method="POST">



<div class="mb-3">

<label class="form-label">
Course Title
</label>

<input type="text" 
name="course_title"
class="form-control"
required>

</div>




<div class="mb-3">

<label class="form-label">
Course Category
</label>

<input type="text"
name="course_category"
class="form-control"
required>

</div>




<div class="mb-3">

<label class="form-label">
Course Level
</label>


<select name="course_level" class="form-control">

<option>Beginner</option>

<option>Intermediate</option>

<option>Advanced</option>

</select>


</div>




<div class="mb-3">

<label class="form-label">
Course Description
</label>


<textarea name="course_description"
class="form-control"
rows="4"
required></textarea>


</div>




<div class="mb-3">

<label class="form-label">
Duration
</label>


<input type="text"
name="duration"
class="form-control"
placeholder="Example: 3 Months">


</div>




<div class="mb-3">

<label class="form-label">
Prerequisites
</label>


<textarea name="prerequisites"
class="form-control"
rows="3"></textarea>


</div>




<div class="mb-3">

<label class="form-label">
Learning Outcomes
</label>


<textarea name="learning_outcomes"
class="form-control"
rows="3"></textarea>


</div>




<div class="mb-3">

<label class="form-label">
Course Status
</label>


<select name="course_status"
class="form-control">


<option value="Active">
Active
</option>


<option value="Inactive">
Inactive
</option>


</select>


</div>




<button type="submit" class="btn btn-success">

Add Course

</button>



<a href="manage_courses.php" class="btn btn-secondary">

Back

</a>



</form>


</div>


</div>


</div>


</body>

</html>