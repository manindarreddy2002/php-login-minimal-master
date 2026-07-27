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


// Check Role

$roleQuery=$conn->prepare("
SELECT role 
FROM users 
WHERE user_id=?
");


$roleQuery->bind_param("i",$user_id);

$roleQuery->execute();


$user=$roleQuery->get_result()->fetch_assoc();



if(!$user || 
($user['role']!="Admin" && $user['role']!="Instructor"))
{
    header("Location:student_dashboard.php");
    exit();
}





// Programs

$programs=$conn->query("
SELECT program_id,program_name
FROM programs
ORDER BY program_name
");



// Courses

$courses=$conn->query("
SELECT course_id,course_title
FROM courses
ORDER BY course_title
");



// Modules

$modules=$conn->query("
SELECT 
cm.module_id,
cm.module_title,
c.course_title

FROM course_modules cm

INNER JOIN courses c

ON cm.course_id=c.course_id

ORDER BY c.course_title
");




// Instructors

$instructors=$conn->query("
SELECT user_id,user_name
FROM users
WHERE role='Instructor'
ORDER BY user_name
");


?>

<!DOCTYPE html>

<html>

<head>

<title>Add Class Schedule</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>

body{
background:#f4f7fc;
}


.card{

border:none;
border-radius:18px;
box-shadow:0 5px 15px rgba(0,0,0,.1);

}


.card-header{

background:linear-gradient(135deg,#198754,#20c997);

border-radius:18px 18px 0 0;

}

</style>


</head>



<body>


<div class="container mt-5">


<div class="card">


<div class="card-header text-white">


<h2>

<i class="bi bi-calendar-plus"></i>

Create Class Schedule

</h2>


</div>



<div class="card-body p-4">



<form action="insert_class_schedule.php" method="POST">



<div class="row">


<div class="col-md-6 mb-3">

<label>
Program
</label>


<select name="program_id"
class="form-control"
required>


<option value="">
Select Program
</option>


<?php

while($row=$programs->fetch_assoc())
{

?>

<option value="<?php echo $row['program_id']; ?>">

<?php echo htmlspecialchars($row['program_name']); ?>

</option>


<?php } ?>


</select>

</div>





<div class="col-md-6 mb-3">

<label>
Course
</label>


<select name="course_id"
class="form-control"
required>


<option>
Select Course
</option>


<?php

while($row=$courses->fetch_assoc())
{

?>

<option value="<?php echo $row['course_id']; ?>">

<?php echo htmlspecialchars($row['course_title']); ?>

</option>


<?php } ?>


</select>

</div>


</div>







<div class="mb-3">

<label>
Module
</label>


<select name="module_id"
class="form-control"
required>


<option>
Select Module
</option>


<?php

while($row=$modules->fetch_assoc())
{

?>

<option value="<?php echo $row['module_id']; ?>">

<?php echo htmlspecialchars($row['course_title']); ?>

-

<?php echo htmlspecialchars($row['module_title']); ?>


</option>


<?php } ?>


</select>


</div>






<div class="mb-3">

<label>
Class Title
</label>


<input type="text"
name="class_title"
class="form-control"
required>

</div>







<div class="mb-3">

<label>
Instructor
</label>


<select name="instructor_id"
class="form-control"
required>


<option>
Select Instructor
</option>


<?php

while($row=$instructors->fetch_assoc())
{

?>


<option value="<?php echo $row['user_id']; ?>">

<?php echo htmlspecialchars($row['user_name']); ?>

</option>


<?php } ?>


</select>

</div>







<div class="row">


<div class="col-md-4 mb-3">

<label>
Date
</label>


<input type="date"
name="class_date"
class="form-control"
required>


</div>



<div class="col-md-4 mb-3">

<label>
Start Time
</label>


<input type="time"
name="start_time"
class="form-control"
required>


</div>



<div class="col-md-4 mb-3">

<label>
End Time
</label>


<input type="time"
name="end_time"
class="form-control"
required>


</div>


</div>








<div class="row">


<div class="col-md-6 mb-3">


<label>
Meeting Platform
</label>


<select name="meeting_platform"
class="form-control"
required>


<option value="Zoom">
Zoom
</option>


<option value="Google Meet">
Google Meet
</option>


<option value="Microsoft Teams">
Microsoft Teams
</option>


</select>


</div>





<div class="col-md-6 mb-3">

<label>
Meeting Link
</label>


<input type="url"
name="meeting_link"
class="form-control"
required>


</div>


</div>







<div class="mb-3">

<label>
Description
</label>


<textarea name="description"
class="form-control"
rows="4"></textarea>


</div>






<button class="btn btn-success">

<i class="bi bi-save"></i>

Save Schedule

</button>



<a href="manage_class_schedules.php"
class="btn btn-secondary">

Back

</a>




</form>


</div>


</div>


</div>


</body>
