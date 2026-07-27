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



$sql="

SELECT 

u.user_name,
u.user_email,
c.course_title


FROM instructor_courses ic


INNER JOIN courses c

ON ic.course_id=c.course_id



INNER JOIN enrollments e

ON c.course_id=e.course_id



INNER JOIN users u

ON e.student_id=u.user_id



WHERE ic.instructor_id='$instructor_id'


ORDER BY c.course_title


";



$result=$conn->query($sql);


?>



<!DOCTYPE html>

<html>

<head>

<title>My Students</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-success text-white">

<h2>

My Students

</h2>

</div>



<div class="card-body">



<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>Student Name</th>

<th>Email</th>

<th>Course</th>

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

<?php echo $row['user_name']; ?>

</td>


<td>

<?php echo $row['user_email']; ?>

</td>


<td>

<?php echo $row['course_title']; ?>

</td>


</tr>



<?php

}

}

else

{

?>


<tr>

<td colspan="3" class="text-center">

No Students Found

</td>

</tr>


<?php

}

?>


</tbody>


</table>



<a href="instructor_dashboard.php" class="btn btn-secondary">

Back Dashboard

</a>


</div>


</div>


</div>


</body>

</html>