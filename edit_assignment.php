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





if(!isset($_GET['id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}




$assignment_id=(int)$_GET['id'];






// GET ASSIGNMENT AND CHECK ACCESS


$stmt=$conn->prepare("


SELECT a.*,
cm.module_title,
cm.course_id


FROM assignments a


INNER JOIN course_modules cm

ON a.module_id=cm.module_id


INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id


WHERE a.assignment_id=?

AND ci.instructor_id=?


");



$stmt->bind_param("ii",$assignment_id,$instructor_id);



$stmt->execute();



$result=$stmt->get_result();




if($result->num_rows==0)
{
    die("Access Denied");
}



$row=$result->fetch_assoc();







// GET ONLY INSTRUCTOR COURSES MODULES


$modules=$conn->prepare("


SELECT

cm.module_id,

cm.module_title,

c.course_title


FROM course_modules cm


INNER JOIN courses c

ON cm.course_id=c.course_id



INNER JOIN course_instructors ci

ON c.course_id=ci.course_id



WHERE ci.instructor_id=?


ORDER BY c.course_title



");



$modules->bind_param("i",$instructor_id);



$modules->execute();



$moduleResult=$modules->get_result();





?>



<!DOCTYPE html>

<html>

<head>


<title>Edit Assignment</title>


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

background:linear-gradient(135deg,#ffc107,#fd7e14);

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

<i class="bi bi-pencil-square"></i>

Edit Assignment

</h2>


</div>





<div class="card-body">



<form action="update_assignment.php" method="POST">



<input type="hidden"

name="assignment_id"

value="<?= $row['assignment_id']; ?>">






<div class="mb-3">


<label class="fw-bold">

Module

</label>



<select name="module_id"

class="form-select"

required>



<?php

while($m=$moduleResult->fetch_assoc())

{


?>


<option value="<?= $m['module_id']; ?>"


<?= ($m['module_id']==$row['module_id'])?'selected':''; ?>

>


<?= htmlspecialchars($m['course_title']); ?>

-

<?= htmlspecialchars($m['module_title']); ?>


</option>



<?php

}

?>



</select>


</div>








<div class="mb-3">


<label class="fw-bold">

Assignment Title

</label>



<input type="text"

name="assignment_title"

class="form-control"

value="<?= htmlspecialchars($row['assignment_title']); ?>"

required>


</div>







<div class="mb-3">


<label class="fw-bold">

Description

</label>



<textarea

name="assignment_description"

class="form-control"

rows="5"

required><?= htmlspecialchars($row['assignment_description']); ?></textarea>


</div>







<div class="mb-3">


<label class="fw-bold">

Due Date

</label>



<input type="date"

name="due_date"

class="form-control"

value="<?= $row['due_date']; ?>"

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

value="<?= $row['max_marks']; ?>"

required>


</div>







<div class="mb-3">


<label class="fw-bold">

Allowed File Types

</label>



<input type="text"

name="allowed_file_types"

class="form-control"

value="<?= htmlspecialchars($row['allowed_file_types']); ?>">



</div>







<div class="mb-3">


<label class="fw-bold">

Maximum File Size (MB)

</label>



<input type="number"

name="max_file_size"

class="form-control"

value="<?= $row['max_file_size']; ?>">


</div>








<button class="btn btn-success">


<i class="bi bi-save"></i>

Update Assignment


</button>





<a href="instructor_assignments.php?module_id=<?= $row['module_id']; ?>"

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