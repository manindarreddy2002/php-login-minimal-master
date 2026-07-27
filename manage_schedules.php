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



$sql=$conn->query("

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


ORDER BY cs.class_date ASC, cs.start_time ASC


");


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



<div class="card-header bg-primary text-white">


<h2>

<i class="bi bi-calendar-event"></i>

Class Scheduling

</h2>


</div>




<div class="card-body">



<a href="create_schedule.php"

class="btn btn-success mb-3">


<i class="bi bi-plus-circle"></i>

Create Class


</a>





<table class="table table-bordered table-striped">



<thead class="table-dark">


<tr>


<th>
Program
</th>


<th>
Course
</th>


<th>
Module
</th>


<th>
Title
</th>


<th>
Instructor
</th>


<th>
Date
</th>


<th>
Time
</th>


<th>
Platform
</th>


<th>
Status
</th>


<th>
Action
</th>


</tr>


</thead>




<tbody>



<?php


if($sql->num_rows>0)

{


while($row=$sql->fetch_assoc())

{


$current=date("Y-m-d");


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

<?php echo $row['meeting_platform']; ?>

</span>

</td>




<td>


<?php


if($row['status']=="Scheduled")

{


?>

<span class="badge bg-success">

Scheduled

</span>


<?php


}

elseif($row['status']=="Completed")

{


?>

<span class="badge bg-primary">

Completed

</span>


<?php


}

else

{


?>

<span class="badge bg-danger">

Cancelled

</span>


<?php

}


?>



</td>





<td>



<a href="edit_schedule.php?id=<?php echo $row['schedule_id']; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil"></i>


</a>





<a href="delete_schedule.php?id=<?php echo $row['schedule_id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete this class?')">


<i class="bi bi-trash"></i>


</a>




<a href="<?php echo $row['meeting_link']; ?>"

target="_blank"

class="btn btn-success btn-sm">


<i class="bi bi-camera-video"></i>


Join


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

<td colspan="10" class="text-center text-danger">

No Classes Scheduled

</td>

</tr>


<?php

}


?>



</tbody>



</table>




<a href="admin_dashboard.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Dashboard


</a>




</div>


</div>


</div>



</body>


</html>