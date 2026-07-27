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



if(!isset($_GET['id']))
{
    header("Location:manage_schedules.php");
    exit();
}


$id=(int)$_GET['id'];




// Get Schedule Data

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





// Fetch Programs

$programs=$conn->query("

SELECT program_id,program_name

FROM programs

");




// Fetch Courses

$courses=$conn->query("

SELECT course_id,course_title

FROM courses

");




// Fetch Modules

$modules=$conn->query("

SELECT module_id,module_title

FROM course_modules

");




// Fetch Instructors

$instructors=$conn->query("

SELECT user_id,user_name

FROM users

WHERE role='Instructor'

");


?>



<!DOCTYPE html>

<html>

<head>

<title>Edit Schedule</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-warning">

<h2>

Edit Class Schedule

</h2>

</div>




<div class="card-body">



<form action="update_schedule.php" method="POST">


<input type="hidden"
name="schedule_id"
value="<?php echo $schedule['schedule_id']; ?>">





<div class="mb-3">

<label>Program</label>


<select name="program_id" class="form-control">


<?php while($row=$programs->fetch_assoc()){ ?>


<option value="<?php echo $row['program_id']; ?>"

<?php

if($row['program_id']==$schedule['program_id'])
{
echo "selected";
}

?>

>


<?php echo $row['program_name']; ?>


</option>


<?php } ?>


</select>


</div>






<div class="mb-3">

<label>Course</label>


<select name="course_id" class="form-control">


<?php while($row=$courses->fetch_assoc()){ ?>


<option value="<?php echo $row['course_id']; ?>"

<?php

if($row['course_id']==$schedule['course_id'])
{
echo "selected";
}

?>

>


<?php echo $row['course_title']; ?>


</option>


<?php } ?>


</select>


</div>






<div class="mb-3">

<label>Module</label>


<select name="module_id" class="form-control">


<?php while($row=$modules->fetch_assoc()){ ?>


<option value="<?php echo $row['module_id']; ?>"

<?php

if($row['module_id']==$schedule['module_id'])
{
echo "selected";
}

?>

>


<?php echo $row['module_title']; ?>


</option>


<?php } ?>


</select>


</div>






<div class="mb-3">

<label>Instructor</label>


<select name="instructor_id" class="form-control">


<?php while($row=$instructors->fetch_assoc()){ ?>


<option value="<?php echo $row['user_id']; ?>"

<?php

if($row['user_id']==$schedule['instructor_id'])
{
echo "selected";
}

?>

>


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

value="<?php echo htmlspecialchars($schedule['class_title']); ?>">


</div>






<div class="row">


<div class="col-md-4">

<label>Date</label>


<input type="date"

name="class_date"

class="form-control"

value="<?php echo $schedule['class_date']; ?>">


</div>



<div class="col-md-4">

<label>Start Time</label>


<input type="time"

name="start_time"

class="form-control"

value="<?php echo $schedule['start_time']; ?>">


</div>




<div class="col-md-4">

<label>End Time</label>


<input type="time"

name="end_time"

class="form-control"

value="<?php echo $schedule['end_time']; ?>">


</div>


</div>







<div class="mb-3 mt-3">

<label>Meeting Platform</label>


<select name="meeting_platform" class="form-control">


<option <?php if($schedule['meeting_platform']=="Google Meet") echo "selected"; ?>>

Google Meet

</option>


<option <?php if($schedule['meeting_platform']=="Zoom") echo "selected"; ?>>

Zoom

</option>


<option <?php if($schedule['meeting_platform']=="Microsoft Teams") echo "selected"; ?>>

Microsoft Teams

</option>


</select>


</div>







<div class="mb-3">

<label>Meeting Link</label>


<input type="text"

name="meeting_link"

class="form-control"

value="<?php echo htmlspecialchars($schedule['meeting_link']); ?>">


</div>






<div class="mb-3">

<label>Description</label>


<textarea name="description"

class="form-control"><?php echo htmlspecialchars($schedule['description']); ?></textarea>


</div>






<div class="mb-3">

<label>Status</label>


<select name="status" class="form-control">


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