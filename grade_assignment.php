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




$submission_id=(int)$_GET['id'];







// GET SUBMISSION AND CHECK ACCESS


$stmt=$conn->prepare("


SELECT


s.*,


u.user_name,


u.user_email,


a.assignment_title,


cm.module_id,


cm.course_id


FROM assignment_submissions s


INNER JOIN users u

ON s.student_id=u.user_id


INNER JOIN assignments a

ON s.assignment_id=a.assignment_id


INNER JOIN course_modules cm

ON a.module_id=cm.module_id


INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id



WHERE s.submission_id=?

AND ci.instructor_id=?


");




$stmt->bind_param(

"ii",

$submission_id,

$instructor_id

);



$stmt->execute();



$result=$stmt->get_result();





if($result->num_rows==0)
{
    die("Access Denied");
}



$data=$result->fetch_assoc();








// UPDATE GRADE


if(isset($_POST['submit']))
{


$marks=(int)$_POST['marks'];

$feedback=$_POST['feedback'];

$status="Reviewed";





$update=$conn->prepare("


UPDATE assignment_submissions


SET


marks=?,

feedback=?,

status=?


WHERE submission_id=?


");




$update->bind_param(

"issi",

$marks,

$feedback,

$status,

$submission_id

);





if($update->execute())
{


echo "

<script>

alert('Grade Updated Successfully');

window.location='view_submissions.php?id=".$data['assignment_id']."';

</script>

";


exit();

}

else

{

echo "Error : ".$update->error;

}



}



?>





<!DOCTYPE html>

<html>


<head>


<title>Grade Assignment</title>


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

background:linear-gradient(135deg,#0d6efd,#6610f2);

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

<i class="bi bi-check-circle-fill"></i>

Grade Assignment

</h2>



<p>

Assignment:

<b>

<?= htmlspecialchars($data['assignment_title']); ?>

</b>

</p>


</div>







<div class="card-body">





<div class="alert alert-info">


<h5>

Student Details

</h5>


<p>

<b>Name:</b>

<?= htmlspecialchars($data['user_name']); ?>


</p>



<p>

<b>Email:</b>

<?= htmlspecialchars($data['user_email']); ?>


</p>



<p>

<b>Submitted Date:</b>

<?= $data['submission_date']; ?>


</p>



<a href="<?= $data['submitted_file']; ?>"

target="_blank"

class="btn btn-success btn-sm">


<i class="bi bi-download"></i>

View Submitted File


</a>


</div>







<form method="POST">







<div class="mb-3">


<label class="fw-bold">

Marks

</label>


<input type="number"

name="marks"

class="form-control"

value="<?= $data['marks']; ?>"

min="0"

required>


</div>







<div class="mb-3">


<label class="fw-bold">

Feedback

</label>


<textarea

name="feedback"

class="form-control"

rows="5"

placeholder="Enter feedback for student"><?= htmlspecialchars($data['feedback']); ?></textarea>


</div>







<button name="submit"

class="btn btn-primary">


<i class="bi bi-save"></i>

Save Grade


</button>





<a href="view_submissions.php?id=<?= $data['assignment_id']; ?>"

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