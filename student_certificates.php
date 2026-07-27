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


$certificate=new Certificate($conn);


$certificates=$certificate->getByStudent($student_id);


?>


<!DOCTYPE html>

<html>

<head>

<title>My Certificates</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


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

background:linear-gradient(135deg,#ffc107,#ff9800);

color:white;

padding:30px;

border-radius:18px 18px 0 0;

}


</style>


</head>


<body>


<div class="container mt-5">


<div class="card">


<div class="header">


<h2>

<i class="bi bi-award-fill"></i>

My Certificates

</h2>


<p>

Completed course certificates

</p>


</div>



<div class="card-body">



<?php


if(count($certificates)>0)

{


foreach($certificates as $cert)

{


?>


<div class="card mb-3">


<div class="card-body">


<h4>

<i class="bi bi-book-fill text-primary"></i>

<?php echo htmlspecialchars($cert['course_title']); ?>

</h4>



<p>

<b>Certificate Number:</b>

<?php echo htmlspecialchars($cert['certificate_number']); ?>

</p>



<p>

<b>Issued Date:</b>

<?php echo htmlspecialchars($cert['issued_at']); ?>

</p>



<a href="download_certificate.php?id=<?php echo $cert['certificate_id']; ?>"
class="btn btn-primary">

<i class="bi bi-download"></i>

Download PDF

</a>


<i class="bi bi-eye-fill"></i>

View Certificate


</a>


</div>


</div>


<?php


}


}

else

{


?>


<div class="alert alert-warning text-center">


<i class="bi bi-info-circle"></i>


No Certificates Available Yet


</div>


<?php


}


?>



<a href="student_dashboard.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back Dashboard


</a>



</div>


</div>


</div>


</body>

</html>