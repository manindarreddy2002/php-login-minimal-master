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



$instructor_id=$_SESSION['user_id'];



if(!isset($_GET['id']))
{
    header("Location:instructor_assignment_submissions.php");
    exit();
}



$submission_id=(int)$_GET['id'];





// Get Submission Details


$query=$conn->prepare("

SELECT

assignment_submissions.*,

assignments.assignment_title,

users.user_name,

courses.course_title


FROM assignment_submissions


INNER JOIN assignments

ON assignment_submissions.assignment_id=assignments.assignment_id


INNER JOIN users

ON assignment_submissions.student_id=users.user_id


INNER JOIN course_modules

ON assignments.module_id=course_modules.module_id


INNER JOIN courses

ON course_modules.course_id=courses.course_id


WHERE assignment_submissions.submission_id=?


");



$query->bind_param("i",$submission_id);

$query->execute();


$submission=$query->get_result()->fetch_assoc();



if(!$submission)
{
    die("Submission Not Found");
}






// Save Marks


if(isset($_POST['submit']))
{


$marks=$_POST['marks'];

$feedback=$_POST['feedback'];





$check=$conn->prepare("

SELECT mark_id

FROM assignment_marks

WHERE submission_id=?

");


$check->bind_param("i",$submission_id);

$check->execute();


$result=$check->get_result();





if($result->num_rows>0)

{


$update=$conn->prepare("

UPDATE assignment_marks

SET

marks_obtained=?,

feedback=?,

status='Checked'

WHERE submission_id=?

");


$update->bind_param(

"isi",

$marks,

$feedback,

$submission_id

);


$update->execute();



}

else

{


$insert=$conn->prepare("

INSERT INTO assignment_marks

(

submission_id,

marks_obtained,

feedback,

status

)

VALUES

(?,?,?,'Checked')

");



$insert->bind_param(

"iis",

$submission_id,

$marks,

$feedback

);



$insert->execute();


}





echo "

<script>

alert('Assignment Evaluated Successfully');

window.location='instructor_assignment_submissions.php';

</script>

";


}



?>



<!DOCTYPE html>

<html>

<head>

<title>
Evaluate Assignment
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


</head>



<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-success text-white">


<h2>

<i class="bi bi-check-circle-fill"></i>

Evaluate Assignment

</h2>


</div>





<div class="card-body">



<h4>

Student:

<?php echo htmlspecialchars($submission['user_name']); ?>

</h4>


<p>

<b>Course:</b>

<?php echo htmlspecialchars($submission['course_title']); ?>

</p>


<p>

<b>Assignment:</b>

<?php echo htmlspecialchars($submission['assignment_title']); ?>

</p>




<p>

<b>Submitted File:</b>


<a href="<?php echo $submission['submitted_file']; ?>"

target="_blank"

class="btn btn-primary btn-sm">

Open File

</a>


</p>



<hr>





<form method="POST">



<div class="mb-3">


<label class="form-label fw-bold">

Marks Obtained

</label>


<input type="number"

name="marks"

class="form-control"

required>


</div>





<div class="mb-3">


<label class="form-label fw-bold">

Feedback

</label>


<textarea

name="feedback"

class="form-control"

rows="5"

placeholder="Enter feedback">

</textarea>


</div>





<button name="submit"

class="btn btn-success">


<i class="bi bi-save"></i>

Save Evaluation

</button>




<a href="instructor_assignment_submissions.php"

class="btn btn-secondary">


Back

</a>



</form>




</div>


</div>


</div>



</body>

</html>