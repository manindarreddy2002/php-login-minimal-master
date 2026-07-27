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



$programs=$conn->query("

SELECT *

FROM programs

ORDER BY program_id DESC

");


?>


<!DOCTYPE html>

<html>

<head>

<title>Available Programs</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>


body{

background:#f4f7fc;

}


.program-card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

transition:.3s;

}



.program-card:hover{

transform:translateY(-8px);

}



.header{

background:linear-gradient(135deg,#198754,#20c997);

color:white;

padding:35px;

border-radius:20px;

}



</style>


</head>



<body>



<div class="container mt-5">


<div class="header mb-5">


<h1>

<i class="bi bi-mortarboard-fill"></i>

Available Programs

</h1>


<p class="fs-5">

Choose a learning path and start your journey.

</p>


</div>



<div class="row g-4">



<?php


if($programs->num_rows>0)

{


while($row=$programs->fetch_assoc())

{


?>



<div class="col-md-4">


<div class="card program-card p-4 h-100">


<h3>

<?php echo htmlspecialchars($row['program_name']); ?>

</h3>



<p class="text-muted">

<?php echo htmlspecialchars($row['program_description']); ?>

</p>



<hr>



<p>

<strong>Level:</strong>

<?php echo $row['program_level']; ?>

</p>



<p>

<strong>Duration:</strong>

<?php echo $row['duration']; ?>

</p>




<a href="program_details.php?id=<?php echo $row['program_id']; ?>"

class="btn btn-primary">


View Program


</a>



</div>


</div>



<?php

}

}

else

{

?>


<div class="alert alert-warning">

No Programs Available

</div>


<?php

}

?>


</div>




<br>


<a href="student_dashboard.php"

class="btn btn-secondary">

Back Dashboard

</a>



</div>


</body>


</html>