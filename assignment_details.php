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

$assignment_id=$_GET['id'];
$user_id=$_SESSION['user_id'];

$sql="SELECT
assignments.*,
course_modules.module_title,
courses.course_title

FROM assignments

INNER JOIN course_modules
ON assignments.module_id=course_modules.module_id

INNER JOIN courses
ON course_modules.course_id=courses.course_id

WHERE assignment_id='$assignment_id'";

$result=$conn->query($sql);

$row=$result->fetch_assoc();

$submission=$conn->query("
SELECT *
FROM assignment_submissions
WHERE assignment_id='$assignment_id'
AND student_id='$user_id'
");

$submitted=false;

if($submission->num_rows>0)
{
    $submitted=true;
    $submissionRow=$submission->fetch_assoc();
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">


<title>Assignment Details</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>


body{

background:#f4f7fc;

font-family:Arial,Helvetica,sans-serif;

}



.assignment-header{

background:linear-gradient(135deg,#198754,#20c997);

color:white;

padding:35px;

border-radius:18px;

}



.info-card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}



.info-box{

background:#f8f9fa;

padding:15px;

border-radius:12px;

margin-bottom:15px;

}



.icon{

font-size:22px;

color:#198754;

}



.btn{

border-radius:12px;

}



</style>


</head>



<body>



<div class="container-fluid px-4 py-4">


<!-- Header -->

<div class="assignment-header mb-4">


<div class="row align-items-center">


<div class="col-md-8">


<h1>


<i class="bi bi-file-earmark-text-fill"></i>


Assignment Details


</h1>


<p class="mb-0 fs-5">

Complete and submit your assignment before the deadline.

</p>


</div>



<div class="col-md-4 text-center">


<i class="bi bi-cloud-upload-fill"

style="font-size:100px;"></i>


</div>



</div>


</div>





<div class="card info-card">


<div class="card-body p-4">


<h2 class="fw-bold mb-4">


<?php echo htmlspecialchars($row['assignment_title']); ?>


</h2>



<div class="mb-4">


<span class="badge bg-primary fs-6 me-2">


<i class="bi bi-book-fill"></i>

<?php echo htmlspecialchars($row['course_title']); ?>


</span>



<span class="badge bg-success fs-6">


<i class="bi bi-folder-fill"></i>

<?php echo htmlspecialchars($row['module_title']); ?>


</span>


</div>



<hr>





<div class="info-box">


<h5>

<i class="bi bi-card-text icon"></i>

Description

</h5>


<p class="mb-0">

<?php echo nl2br(htmlspecialchars($row['assignment_description'])); ?>

</p>


</div>





<div class="row">


<div class="col-md-4">


<div class="info-box">


<h6>

<i class="bi bi-calendar-event icon"></i>

Due Date

</h6>


<p class="mb-0 fw-bold">

<?php echo htmlspecialchars($row['due_date']); ?>

</p>


</div>


</div>





<div class="col-md-4">


<div class="info-box">


<h6>

<i class="bi bi-award icon"></i>

Maximum Marks

</h6>


<p class="mb-0 fw-bold">

<?php echo htmlspecialchars($row['max_marks']); ?>

</p>


</div>


</div>





<div class="col-md-4">


<div class="info-box">


<h6>

<i class="bi bi-file-earmark icon"></i>

Allowed Files

</h6>


<p class="mb-0 fw-bold">

<?php echo htmlspecialchars($row['allowed_file_types']); ?>

</p>


</div>


</div>


</div>
<!-- File Size Information -->

<div class="info-box mt-3">


<h6>

<i class="bi bi-hdd-fill icon"></i>

Maximum File Size

</h6>


<p class="mb-0 fw-bold">

<?php echo htmlspecialchars($row['max_file_size']); ?> MB

</p>


</div>





<hr class="my-4">






<!-- Submission Status -->


<?php

if($submitted)

{

?>


<div class="alert alert-success d-flex align-items-center">


<i class="bi bi-check-circle-fill fs-3 me-3"></i>


<div>


<h5 class="mb-1">

Assignment Submitted Successfully

</h5>


<p class="mb-0">

Submission Date :

<strong>

<?php echo htmlspecialchars($submissionRow['submission_date']); ?>

</strong>

</p>


</div>


</div>



<?php

}

else

{


?>


<div class="alert alert-warning d-flex align-items-center">


<i class="bi bi-clock-fill fs-3 me-3"></i>


<div>


<h5 class="mb-1">

Assignment Pending

</h5>


<p class="mb-0">

Upload your assignment file before the due date.

</p>


</div>


</div>



<?php

}

?>







<!-- Upload Section -->


<div class="card border-0 bg-light p-4 mt-4">


<h4 class="fw-bold mb-4">


<i class="bi bi-upload text-success"></i>


Submit Assignment


</h4>




<form

action="submit_assignment.php"

method="POST"

enctype="multipart/form-data">



<input

type="hidden"

name="assignment_id"

value="<?php echo $assignment_id; ?>">





<div class="mb-4">


<label class="form-label fw-bold">


<i class="bi bi-paperclip"></i>

Select Assignment File

</label>



<input

type="file"

name="assignment_file"

class="form-control form-control-lg"

required>


<small class="text-muted">

Allowed:

<?php echo htmlspecialchars($row['allowed_file_types']); ?>

|

Maximum Size:

<?php echo htmlspecialchars($row['max_file_size']); ?> MB

</small>



</div>





<div class="d-flex gap-3">


<button

type="submit"

class="btn btn-success btn-lg">


<i class="bi bi-cloud-arrow-up-fill"></i>


Upload Assignment


</button>





<a

href="my_assignments.php"

class="btn btn-secondary btn-lg">


<i class="bi bi-arrow-left"></i>


Back


</a>



</div>




</form>



</div>





</div>

</div>







<!-- Footer -->


<div class="text-center mt-5">


<hr>


<p class="text-muted">


© <?php echo date("Y"); ?>

Learning Management System


<br>

Assignment Details


</p>


</div>





</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>