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



// Check module id

if(!isset($_GET['module_id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}


$module_id=(int)$_GET['module_id'];





// Check instructor access


$access=$conn->prepare("

SELECT cm.module_id

FROM course_modules cm


INNER JOIN course_instructors ci

ON cm.course_id = ci.course_id


WHERE cm.module_id=?

AND ci.instructor_id=?

");


$access->bind_param("ii",$module_id,$instructor_id);


$access->execute();


$accessResult=$access->get_result();



if($accessResult->num_rows==0)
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



if(!$module)
{
    die("Module Not Found");
}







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


<title>
Instructor Assignments
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


</head>



<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-warning">


<h2>

<i class="bi bi-pencil-square"></i>

Manage Assignments

</h2>


<p class="mb-0">

Module :

<b>

<?php echo htmlspecialchars($module['module_title']); ?>

</b>

</p>


</div>






<div class="card-body">





<a href="instructor_add_assignment.php?module_id=<?php echo $module_id; ?>"

class="btn btn-success mb-3">


<i class="bi bi-plus-circle"></i>

Add Assignment


</a>







<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>
Assignment
</th>


<th>
Due Date
</th>


<th>
Maximum Marks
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

<?php echo htmlspecialchars($row['due_date']); ?>

</td>



<td>

<?php echo htmlspecialchars($row['max_marks']); ?>

</td>




<td>



<a href="instructor_edit_assignment.php?id=<?php echo $row['assignment_id']; ?>"

class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

Edit

</a>





<a href="instructor_delete_assignment.php?id=<?php echo $row['assignment_id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete Assignment?')">

<i class="bi bi-trash"></i>

Delete

</a>





<a href="view_submissions.php?id=<?php echo $row['assignment_id']; ?>"

class="btn btn-primary btn-sm">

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

No Assignments Created

</td>

</tr>


<?php

}


?>



</tbody>


</table>







<a href="instructor_course_details.php?id=<?php echo $module['course_id'] ?? ''; ?>"

class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back To Course

</a>




</div>


</div>


</div>



</body>

</html>