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
    die("Database Connection Failed : ".$conn->connect_error);
}



$instructor_id=$_SESSION['user_id'];





if(!isset($_GET['module_id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}



$module_id=(int)$_GET['module_id'];







// CHECK INSTRUCTOR ACCESS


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



$access=$check->get_result();



if($access->num_rows==0)
{
    die("Access Denied");
}







// MODULE DETAILS


$moduleQuery=$conn->prepare("

SELECT module_title,course_id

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






// GET ASSIGNMENTS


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


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
rel="stylesheet">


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



.header{

background:linear-gradient(135deg,#198754,#20c997);

color:white;

padding:25px;

border-radius:18px 18px 0 0;

}



.btn{

border-radius:10px;

}


.table{

vertical-align:middle;

}


</style>


</head>




<body>



<div class="container mt-5">



<div class="card">



<div class="header">


<h2>

<i class="bi bi-file-earmark-check-fill"></i>

Manage Assignments

</h2>



<p>

Module :

<b>

<?= htmlspecialchars($module['module_title']); ?>

</b>

</p>



</div>







<div class="card-body">





<a href="add_assignment.php?module_id=<?= $module_id; ?>"

class="btn btn-success mb-4">


<i class="bi bi-plus-circle"></i>

Add Assignment


</a>







<div class="table-responsive">


<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>


<th>
Title
</th>


<th>
Description
</th>


<th>
Due Date
</th>


<th>
Marks
</th>


<th>
File Types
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

<?= htmlspecialchars($row['assignment_title']); ?>

</td>





<td>


<?= htmlspecialchars(substr($row['assignment_description'],0,50)); ?>


...


</td>






<td>


<span class="badge bg-danger">

<?= $row['due_date']; ?>

</span>


</td>





<td>

<?= $row['max_marks']; ?>

</td>






<td>


<?= htmlspecialchars($row['allowed_file_types']); ?>


</td>







<td>


<a href="edit_assignment.php?id=<?= $row['assignment_id']; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil"></i>

</a>






<a href="delete_assignment.php?id=<?= $row['assignment_id']; ?>"

onclick="return confirm('Delete this assignment?');"

class="btn btn-danger btn-sm">


<i class="bi bi-trash"></i>

</a>







<a href="view_submissions.php?id=<?= $row['assignment_id']; ?>"

class="btn btn-info btn-sm">


<i class="bi bi-people"></i>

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


<td colspan="6" class="text-center text-danger">


No Assignments Added


</td>


</tr>


<?php

}


?>




</tbody>



</table>


</div>







<a href="instructor_course_details.php?id=<?= $module['course_id']; ?>"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back To Course


</a>





</div>


</div>


</div>



</body>

</html>