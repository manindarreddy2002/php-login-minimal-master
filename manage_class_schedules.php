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

$role=$conn->prepare("
SELECT role 
FROM users 
WHERE user_id=?
");


$role->bind_param("i",$user_id);

$role->execute();


$userRole=$role->get_result()->fetch_assoc();



if(
$userRole['role']!="Admin" &&
$userRole['role']!="Instructor"
)
{
    header("Location:student_dashboard.php");
    exit();
}




if($userRole['role']=="Instructor")
{

$stmt=$conn->prepare("

SELECT

cs.*,

p.program_name,

c.course_title,

cm.module_title,

u.user_name


FROM class_schedules cs


INNER JOIN programs p
ON cs.program_id=p.program_id


INNER JOIN courses c
ON cs.course_id=c.course_id


INNER JOIN course_modules cm
ON cs.module_id=cm.module_id


INNER JOIN users u
ON cs.instructor_id=u.user_id


WHERE cs.instructor_id=?


ORDER BY cs.class_date,cs.start_time

");


$stmt->bind_param("i",$user_id);


}
else
{


$stmt=$conn->prepare("

SELECT

cs.*,

p.program_name,

c.course_title,

cm.module_title,

u.user_name


FROM class_schedules cs


INNER JOIN programs p
ON cs.program_id=p.program_id


INNER JOIN courses c
ON cs.course_id=c.course_id


INNER JOIN course_modules cm
ON cs.module_id=cm.module_id


INNER JOIN users u
ON cs.instructor_id=u.user_id


ORDER BY cs.class_date,cs.start_time

");


}



$stmt->execute();


$result=$stmt->get_result();



?>


<!DOCTYPE html>

<html>

<head>

<title>Manage Class Schedules</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


</head>



<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-success text-white">


<h2>

<i class="bi bi-calendar-event"></i>

Class Schedules

</h2>


</div>



<div class="card-body">



<a href="add_class_schedule.php"
class="btn btn-primary mb-3">

<i class="bi bi-plus-circle"></i>

Create Schedule

</a>




<table class="table table-bordered table-striped">


<thead class="table-dark">

<tr>

<th>Program</th>

<th>Course</th>

<th>Module</th>

<th>Class</th>

<th>Instructor</th>

<th>Date</th>

<th>Time</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>



<tbody>


<?php

if($result->num_rows>0)
{


while($row=$result->fetch_assoc())

{


?>


<tr>


<td>

<?php echo htmlspecialchars($row['program_name']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['course_title']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['module_title']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['class_title']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['user_name']); ?>

</td>


<td>

<?php echo $row['class_date']; ?>

</td>


<td>

<?php echo $row['start_time']; ?>

-

<?php echo $row['end_time']; ?>

</td>


<td>


<span class="badge bg-info">

<?php echo $row['status']; ?>

</span>


</td>


<td>


<a href="edit_class_schedule.php?id=<?php echo $row['schedule_id']; ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

</a>




<a href="delete_class_schedule.php?id=<?php echo $row['schedule_id']; ?>"

onclick="return confirm('Delete Schedule?')"

class="btn btn-danger btn-sm">

<i class="bi bi-trash"></i>

</a>




<a href="<?php echo $row['meeting_link']; ?>"

target="_blank"

class="btn btn-success btn-sm">

<i class="bi bi-camera-video"></i>

Start

</a>




<a href="schedule_students.php?id=<?php echo $row['schedule_id']; ?>"

class="btn btn-info btn-sm">

<i class="bi bi-people"></i>

Students

</a>



</td>



</tr>


<?php

}

}

else

{


?>

<tr>

<td colspan="9" class="text-center text-danger">

No Classes Found

</td>

</tr>


<?php

}

?>


</tbody>


</table>



<a href="instructor_dashboard.php"

class="btn btn-secondary">

Back Dashboard

</a>



</div>


</div>


</div>


</body>


</html>