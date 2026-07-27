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


if(!isset($_GET['id']))
{
    header("Location:student_certificates.php");
    exit();
}


$certificate_id=(int)$_GET['id'];

$student_id=$_SESSION['user_id'];



$sql=$conn->prepare("

SELECT 

cert.*,

u.user_name,

c.course_title

FROM certificates cert


INNER JOIN users u

ON cert.student_id=u.user_id


INNER JOIN courses c

ON cert.course_id=c.course_id


WHERE cert.certificate_id=?

AND cert.student_id=?

");



$sql->bind_param("ii",$certificate_id,$student_id);


$sql->execute();


$result=$sql->get_result();



$certificate=$result->fetch_assoc();



if(!$certificate)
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


body{

background:#f4f7fc;

}



.certificate{


width:90%;

max-width:900px;

margin:50px auto;

background:white;

padding:60px;

border:10px solid #ffc107;

border-radius:20px;

text-align:center;

box-shadow:0 10px 25px rgba(0,0,0,.15);


}



.title{


font-size:50px;

font-weight:bold;

color:#d39e00;


}



.name{


font-size:40px;

font-weight:bold;

color:#0d6efd;


}



.course{


font-size:30px;

font-weight:bold;

color:#198754;


}



.number{


margin-top:30px;

font-size:18px;

}


</style>


</head>



<body>



<div class="certificate">



<h1 class="title">

CERTIFICATE

</h1>


<h4>

OF COMPLETION

</h4>



<br><br>



<p>

This certificate is proudly presented to

</p>



<h2 class="name">

<?php echo htmlspecialchars($certificate['user_name']); ?>

</h2>



<p>

for successfully completing the course

</p>



<h2 class="course">

<?php echo htmlspecialchars($certificate['course_title']); ?>

</h2>



<br>



<p>

Certificate Number

</p>


<h5 class="number">

<?php echo htmlspecialchars($certificate['certificate_number']); ?>

</h5>



<p>

Issued Date :

<?php echo htmlspecialchars($certificate['issued_at']); ?>

</p>



<br><br>



<button onclick="window.print()"

class="btn btn-success btn-lg">


Print / Save PDF


</button>



<a href="student_certificates.php"

class="btn btn-secondary btn-lg">

Back

</a>



</div>



</body>

</html>