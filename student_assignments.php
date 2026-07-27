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



$student_id=$_SESSION['user_id'];



// Get Enrolled Course Assignments


$sql=$conn->prepare("

SELECT

assignments.*,

course_modules.module_title,

courses.course_title


FROM assignments


INNER JOIN course_modules

ON assignments.module_id=course_modules.module_id


INNER JOIN courses

ON course_modules.course_id=courses.course_id


INNER JOIN enrollments

ON courses.course_id=enrollments.course_id


WHERE enrollments.student_id=?


ORDER BY assignment_id DESC


");


$sql->bind_param("i",$student_id);


$sql->execute();


$result=$sql->get_result();


?>



<!DOCTYPE html>

<html>

<head>


<title>My Assignments</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>



<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-primary text-white">


<h2>

My Assignments

</h2>


</div>




<div class="card-body">





<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>


<th>
Course
</th>


<th>
Module
</th>


<th>
Assignment
</th>


<th>
Due Date
</th>


<th>
Marks
</th>


<th>
Action
</th>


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

<?php echo htmlspecialchars($row['course_title']); ?>

</td>



<td>

<?php echo htmlspecialchars($row['module_title']); ?>

</td>



<td>

<?php echo htmlspecialchars($row['assignment_title']); ?>

</td>



<td>

<?php echo $row['due_date']; ?>

</td>



<td>

<?php echo $row['max_marks']; ?>

</td>



<td>


<a href="submit_assignment.php?id=<?php echo $row['assignment_id']; ?>"

class="btn btn-success btn-sm">


Submit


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

<td colspan="6" class="text-center">

No Assignments Available

</td>

</tr>


<?php

}


?>



</tbody>


</table>





<a href="student_dashboard.php"

class="btn btn-secondary">

Back Dashboard

</a>




</div>


</div>


</div>



</body>

</html>