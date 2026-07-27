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



require_once "classes/Certificate.php";


$student_id=$_SESSION['user_id'];



if(!isset($_GET['id']))
{
    header("Location:student_certificates.php");
    exit();
}



$certificate_id=(int)$_GET['id'];



$certificate=new Certificate($conn);



$cert=$certificate->getById($certificate_id);



if(!$cert || $cert['student_id']!=$student_id)
{
    die("Certificate Not Found");
}



?>



<!DOCTYPE html>

<html>

<head>

<title>
Certificate
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>


body
{

background:#f4f7fc;

font-family:Georgia,serif;

}



.certificate
{

background:white;

border:10px solid #ffc107;

padding:50px;

margin-top:50px;

text-align:center;

box-shadow:0 10px 30px rgba(0,0,0,.2);

}



.title
{

font-size:45px;

font-weight:bold;

color:#198754;

}



.student
{

font-size:35px;

font-weight:bold;

margin:20px;

}



.course
{

font-size:30px;

color:#0d6efd;

font-weight:bold;

}



.number
{

margin-top:30px;

font-size:18px;

}



.btn
{

border-radius:12px;

}



</style>


</head>


<body>



<div class="container">


<div class="certificate">


<div class="title">

CERTIFICATE

</div>



<h4 class="mt-3">

OF COMPLETION

</h4>




<p class="mt-5">

This certificate is proudly presented to

</p>



<div class="student">

<?php echo htmlspecialchars($cert['user_name']); ?>

</div>




<p>

For successfully completing the course

</p>



<div class="course">

<?php echo htmlspecialchars($cert['course_title']); ?>

</div>




<p class="mt-4">

Certificate Number

</p>


<div class="number badge bg-primary">

<?php echo htmlspecialchars($cert['certificate_number']); ?>

</div>




<p class="mt-4">

Issued Date:

<b>

<?php echo htmlspecialchars($cert['issued_at']); ?>

</b>

</p>





<br>


<a href="student_certificates.php"

class="btn btn-secondary">


Back


</a>



<button onclick="window.print()"

class="btn btn-success">


<i class="bi bi-printer"></i>


Print Certificate


</button>



</div>


</div>



</body>


</html>