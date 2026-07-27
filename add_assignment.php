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







// GET MODULE DETAILS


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







// INSERT ASSIGNMENT


if(isset($_POST['submit']))
{


$title=trim($_POST['assignment_title']);

$description=trim($_POST['assignment_description']);

$due_date=$_POST['due_date'];

$marks=(int)$_POST['max_marks'];

$file_types=trim($_POST['allowed_file_types']);

$size=(int)$_POST['max_file_size'];





// VALIDATION


if($marks<=0)
{
    die("Maximum marks must be greater than zero");
}



if(strtotime($due_date)<strtotime(date("Y-m-d")))
{
    die("Due date cannot be in the past");
}







$insert=$conn->prepare("

INSERT INTO assignments

(
module_id,
assignment_title,
assignment_description,
due_date,
max_marks,
allowed_file_types,
max_file_size

)

VALUES(?,?,?,?,?,?,?)

");



if(!$insert)
{
    die("SQL Error : ".$conn->error);
}





$insert->bind_param(

"isssisi",

$module_id,
$title,
$description,
$due_date,
$marks,
$file_types,
$size

);







if($insert->execute())
{

header("Location:instructor_assignments.php?module_id=".$module_id);

exit();

}

else

{

echo "Error : ".$insert->error;

}



}


?>



<!DOCTYPE html>

<html>

<head>


<title>Add Assignment</title>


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


</style>



</head>



<body>




<div class="container mt-5">



<div class="card">



<div class="header">


<h2>

<i class="bi bi-file-earmark-plus"></i>

Add Assignment

</h2>



<p>

Module :

<b>

<?= htmlspecialchars($module['module_title']); ?>

</b>

</p>


</div>







<div class="card-body">





<form method="POST">






<div class="mb-3">


<label class="fw-bold">

Assignment Title

</label>


<input type="text"

name="assignment_title"

class="form-control"

required>


</div>







<div class="mb-3">


<label class="fw-bold">

Description

</label>


<textarea name="assignment_description"

class="form-control"

rows="4"></textarea>


</div>







<div class="mb-3">


<label class="fw-bold">

Due Date

</label>


<input type="date"

name="due_date"

class="form-control"

required>


</div>







<div class="mb-3">


<label class="fw-bold">

Maximum Marks

</label>


<input type="number"

name="max_marks"

class="form-control"

min="1"

required>


</div>







<div class="mb-3">


<label class="fw-bold">

Allowed File Types

</label>


<input type="text"

name="allowed_file_types"

class="form-control"

placeholder="pdf,docx,jpg,png">


<small class="text-muted">

Example: pdf, docx, jpg

</small>


</div>







<div class="mb-3">


<label class="fw-bold">

Maximum File Size (MB)

</label>


<input type="number"

name="max_file_size"

class="form-control"

value="5"

min="1">


</div>








<button name="submit"

class="btn btn-success">


<i class="bi bi-save"></i>

Save Assignment


</button>




<a href="instructor_assignments.php?module_id=<?= $module_id; ?>"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back


</a>







</form>




</div>


</div>


</div>




</body>

</html>