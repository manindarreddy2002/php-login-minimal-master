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



$user_id=$_SESSION['user_id'];



// Check Role

$roleQuery=$conn->prepare("
SELECT role
FROM users
WHERE user_id=?
");


$roleQuery->bind_param("i",$user_id);

$roleQuery->execute();


$userRole=$roleQuery->get_result()->fetch_assoc();



if(
$userRole['role']!="Admin" &&
$userRole['role']!="Instructor"
)
{
    header("Location:student_dashboard.php");
    exit();
}





$id=(int)($_GET['id'] ?? 0);


if($id<=0)
{
    header("Location:manage_class_schedules.php");
    exit();
}





// Get Schedule Details

$stmt=$conn->prepare("

SELECT *

FROM class_schedules

WHERE schedule_id=?

");


$stmt->bind_param("i",$id);

$stmt->execute();


$schedule=$stmt->get_result()->fetch_assoc();



if(!$schedule)
{
    die("Schedule Not Found");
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


<title>Edit Class Schedule</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>



<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-warning">


<h2>Edit Class Schedule</h2>


</div>



<div class="card-body">



<form action="update_class_schedule.php" method="POST">



<input type="hidden"
name="schedule_id"
value="<?php echo $schedule['schedule_id']; ?>">





<div class="row">


<div class="col-md-6 mb-3">


<label>Program</label>


<select name="program_id"
class="form-control"
required>


<?php while($row=$programs->fetch_assoc()){ ?>


<option value="<?php echo $row['program_id']; ?>"
<?php
if($row['program_id']==$schedule['program_id'])
echo "selected";
?>>

<?php echo htmlspecialchars($row['program_name']); ?>

</option>


<?php } ?>


</select>


</div>







<div class="col-md-6 mb-3">


<label>Course</label>


<select name="course_id"
class="form-control"
required>


<?php while($row=$courses->fetch_assoc()){ ?>


<option value="<?php echo $row['course_id']; ?>"
<?php
if($row['course_id']==$schedule['course_id'])
echo "selected";
?>>

<?php echo htmlspecialchars($row['course_title']); ?>

</option>


<?php } ?>


</select>


</div>


</div>







<div class="mb-3">


<label>Module</label>


<select name="module_id"
class="form-control"
required>


<?php while($row=$modules->fetch_assoc()){ ?>


<option value="<?php echo $row['module_id']; ?>"
<?php
if($row['module_id']==$schedule['module_id'])
echo "selected";
?>>

<?php echo htmlspecialchars($row['course_title']); ?>

-

<?php echo htmlspecialchars($row['module_title']); ?>


</option>


<?php } ?>


</select>


</div>







<div class="mb-3">


<label>Class Title</label>


<input type="text"
name="class_title"
class="form-control"
value="<?php echo htmlspecialchars($schedule['class_title']); ?>"
required>


</div>







<div class="mb-3">


<label>Instructor</label>


<select name="instructor_id"
class="form-control"
required>


<?php while($row=$instructors->fetch_assoc()){ ?>


<option value="<?php echo $row['user_id']; ?>"
<?php
if($row['user_id']==$schedule['instructor_id'])
echo "selected";
?>>

<?php echo htmlspecialchars($row['user_name']); ?>


</option>


<?php } ?>


</select>


</div>







<div class="row">


<div class="col-md-4 mb-3">


<label>Date</label>


<input type="date"
name="class_date"
class="form-control"
value="<?php echo $schedule['class_date']; ?>"
required>


</div>




<div class="col-md-4 mb-3">


<label>Start Time</label>


<input type="time"
name="start_time"
class="form-control"
value="<?php echo $schedule['start_time']; ?>"
required>


</div>





<div class="col-md-4 mb-3">


<label>End Time</label>


<input type="time"
name="end_time"
class="form-control"
value="<?php echo $schedule['end_time']; ?>"
required>


</div>


</div>







<div class="mb-3">


<label>Meeting Platform</label>


<select name="meeting_platform"
class="form-control">


<option value="Zoom"
<?php if($schedule['meeting_platform']=="Zoom") echo "selected"; ?>>
Zoom
</option>


<option value="Google Meet"
<?php if($schedule['meeting_platform']=="Google Meet") echo "selected"; ?>>
Google Meet
</option>


<option value="Microsoft Teams"
<?php if($schedule['meeting_platform']=="Microsoft Teams") echo "selected"; ?>>
Microsoft Teams
</option>


</select>


</div>







<div class="mb-3">


<label>Meeting Link</label>


<input type="url"
name="meeting_link"
class="form-control"
value="<?php echo htmlspecialchars($schedule['meeting_link']); ?>"
required>


</div>







<div class="mb-3">


<label>Description</label>


<textarea name="description"
class="form-control"
rows="4"><?php echo htmlspecialchars($schedule['description']); ?></textarea>


</div>







<div class="mb-3">


<label>Status</label>


<select name="status"
class="form-control">


<option value="Scheduled"
<?php if($schedule['status']=="Scheduled") echo "selected"; ?>>
Scheduled
</option>


<option value="Completed"
<?php if($schedule['status']=="Completed") echo "selected"; ?>>
Completed
</option>


<option value="Cancelled"
<?php if($schedule['status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>


</select>


</div>







<button class="btn btn-success">

Update Schedule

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


</html>