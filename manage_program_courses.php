<?php

session_start();


if(!isset($_SESSION['user_name']))
{
    header("Location:index.php");
    exit();
}


$conn=new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed");
}


if(!isset($_GET['id']))
{
    header("Location:manage_programs.php");
    exit();
}


$program_id=$_GET['id'];



// Get Program

$program=$conn->query(
"SELECT * FROM programs WHERE program_id='$program_id'"
)->fetch_assoc();



// Get Courses

$courses=$conn->query(
"SELECT * FROM courses"
);



?>


<!DOCTYPE html>

<html>

<head>

<title>Manage Program Courses</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow p-4">


<h2>

Assign Courses to:

<?php echo $program['program_name']; ?>

</h2>


<hr>


<form action="assign_program_course.php" method="POST">


<input type="hidden"
name="program_id"
value="<?php echo $program_id; ?>">



<div class="mb-3">


<label>Select Course</label>


<select name="course_id"

class="form-control">


<?php


while($row=$courses->fetch_assoc())

{


?>


<option value="<?php echo $row['course_id']; ?>">


<?php echo $row['course_title']; ?>


</option>


<?php

}

?>


</select>


</div>




<button class="btn btn-success">

Assign Course

</button>


<a href="manage_programs.php"

class="btn btn-secondary">

Back

</a>



</form>


</div>


</div>


</body>


</html>