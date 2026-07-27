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



if(!isset($_GET['module_id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}



$module_id=(int)$_GET['module_id'];

$instructor_id=$_SESSION['user_id'];




// Check Instructor Access

$check=$conn->prepare("

SELECT cm.module_id

FROM course_modules cm

INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id

WHERE cm.module_id=?

AND ci.instructor_id=?

");


$check->bind_param("ii",$module_id,$instructor_id);

$check->execute();


$result=$check->get_result();



if($result->num_rows==0)
{
    die("Access Denied");
}






// Get Module Details

$moduleQuery=$conn->prepare("

SELECT module_title

FROM course_modules

WHERE module_id=?

");


$moduleQuery->bind_param("i",$module_id);

$moduleQuery->execute();


$module=$moduleQuery->get_result()->fetch_assoc();







// Get Assignments

$assignmentQuery=$conn->prepare("

SELECT *

FROM assignments

WHERE module_id=?

ORDER BY assignment_id DESC

");


$assignmentQuery->bind_param("i",$module_id);

$assignmentQuery->execute();


$assignments=$assignmentQuery->get_result();



?>



<!DOCTYPE html>

<html>

<head>


<title>Manage Assignments</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


</head>



<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-success text-white">


<h2>

<i class="bi bi-file-earmark-check"></i>

Manage Assignments

</h2>


<p>

Module :

<b>

<?php echo htmlspecialchars($module['module_title']); ?>

</b>

</p>


</div>





<div class="card-body">





<a href="add_assignment.php?module_id=<?php echo $module_id; ?>"

class="btn btn-primary mb-3">


<i class="bi bi-plus-circle"></i>

Add Assignment


</a>







<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>
Title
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


if($assignments->num_rows>0)

{


while($row=$assignments->fetch_assoc())

{


?>


<tr>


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


<a href="edit_assignment.php?id=<?php echo $row['assignment_id']; ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

Edit

</a>





<a href="delete_assignment.php?id=<?php echo $row['assignment_id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete Assignment?')">


<i class="bi bi-trash"></i>

Delete

</a>




<a href="view_submissions.php?id=<?php echo $row['assignment_id']; ?>"

class="btn btn-info btn-sm">


<i class="bi bi-people"></i>

Submissions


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

<td colspan="4" class="text-center text-danger">

No Assignments Added

</td>

</tr>


<?php

}

?>



</tbody>


</table>







<?php

$courseQuery=$conn->prepare("

SELECT course_id

FROM course_modules

WHERE module_id=?

");


$courseQuery->bind_param("i",$module_id);

$courseQuery->execute();


$courseData=$courseQuery->get_result()->fetch_assoc();


$course_id=$courseData['course_id'];

?>



<a href="instructor_course_details.php?id=<?php echo $course_id; ?>"

class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back To Course

</a>




</div>


</div>


</div>



</body>


</html>