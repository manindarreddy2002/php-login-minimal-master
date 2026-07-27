<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}


$conn=new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}



$result=$conn->query("

SELECT 
ic.id,
u.user_name,
c.course_title,
ic.assigned_date

FROM instructor_courses ic


INNER JOIN users u

ON ic.instructor_id=u.user_id


INNER JOIN courses c

ON ic.course_id=c.course_id


ORDER BY ic.id DESC


");


?>


<!DOCTYPE html>

<html>

<head>

<title>Assigned Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>



<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-success text-white">

<h2>

Instructor Assigned Courses

</h2>

</div>


<div class="card-body">



<a href="assign_course.php" class="btn btn-primary mb-3">

Assign New Course

</a>



<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>ID</th>

<th>Instructor</th>

<th>Course</th>

<th>Date</th>


</tr>


</thead>


<tbody>


<?php while($row=$result->fetch_assoc()){ ?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['user_name']; ?>
</td>


<td>
<?php echo $row['course_title']; ?>
</td>


<td>
<?php echo $row['assigned_date']; ?>
</td>



</tr>


<?php } ?>


</tbody>


</table>



<a href="admin_dashboard.php" class="btn btn-secondary">

Back Dashboard

</a>


</div>


</div>


</div>



</body>

</html>