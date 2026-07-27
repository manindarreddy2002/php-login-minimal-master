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
    die("Database Connection Failed");
}


$user_id=$_SESSION['user_id'];



// Get Instructor List

$instructors=$conn->query("

SELECT user_id,user_name

FROM users

WHERE role='Instructor'

");




// Get Programs

$programs=$conn->query("

SELECT program_id,program_name

FROM programs

");



// Get Courses

$courses=$conn->query("

SELECT course_id,course_title

FROM courses

");



// Get Modules

$modules=$conn->query("

SELECT module_id,module_title

FROM course_modules

");

?>



<!DOCTYPE html>

<html>

<head>

<title>Create Class Schedule</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>



<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-primary text-white">

<h2>
Create Live Class Schedule
</h2>

</div>



<div class="card-body">


<form action="insert_schedule.php" method="POST">



<div class="mb-3">

<label>Program</label>

<select name="program_id" class="form-control" required>


<option value="">Select Program</option>


<?php while($row=$programs->fetch_assoc()){ ?>


<option value="<?php echo $row['program_id']; ?>">

<?php echo $row['program_name']; ?>

</option>


<?php } ?>


</select>

</div>





<div class="mb-3">

<label>Course</label>

<select name="course_id" class="form-control" required>


<option>Select Course</option>


<?php while($row=$courses->fetch_assoc()){ ?>


<option value="<?php echo $row['course_id']; ?>">

<?php echo $row['course_title']; ?>

</option>


<?php } ?>


</select>

</div>





<div class="mb-3">

<label>Module</label>


<select name="module_id" class="form-control" required>


<option>Select Module</option>


<?php while($row=$modules->fetch_assoc()){ ?>


<option value="<?php echo $row['module_id']; ?>">


<?php echo $row['module_title']; ?>


</option>


<?php } ?>


</select>


</div>






<div class="mb-3">

<label>Instructor</label>


<select name="instructor_id" class="form-control" required>


<option>Select Instructor</option>


<?php while($row=$instructors->fetch_assoc()){ ?>


<option value="<?php echo $row['user_id']; ?>">


<?php echo $row['user_name']; ?>


</option>


<?php } ?>


</select>


</div>






<div class="mb-3">

<label>Class Title</label>

<input type="text"
name="class_title"
class="form-control"
required>

</div>






<div class="row">


<div class="col-md-4">

<label>Date</label>

<input type="date"
name="class_date"
class="form-control"
required>

</div>



<div class="col-md-4">

<label>Start Time</label>

<input type="time"
name="start_time"
class="form-control"
required>

</div>



<div class="col-md-4">

<label>End Time</label>

<input type="time"
name="end_time"
class="form-control"
required>

</div>


</div>





<div class="mb-3 mt-3">

<label>Meeting Platform</label>


<select name="meeting_platform"
class="form-control"
required>


<option>Google Meet</option>

<option>Zoom</option>

<option>Microsoft Teams</option>


</select>


</div>





<div class="mb-3">

<label>Meeting Link</label>


<input type="text"
name="meeting_link"
class="form-control"
required>


</div>






<div class="mb-3">

<label>Description</label>


<textarea name="description"
class="form-control"></textarea>


</div>






<button class="btn btn-success">

Create Schedule

</button>


<a href="manage_schedules.php"
class="btn btn-secondary">

Back

</a>



</form>



</div>


</div>


</div>



</body>


</html>