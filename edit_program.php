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



$id=$_GET['id'];



$result=$conn->query(
"SELECT * FROM programs WHERE program_id='$id'"
);



$program=$result->fetch_assoc();



?>


<!DOCTYPE html>

<html>

<head>

<title>Edit Program</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow p-4">


<h2>Edit Program</h2>


<form action="update_program.php" method="POST">


<input type="hidden"
name="program_id"
value="<?php echo $program['program_id']; ?>">



<div class="mb-3">

<label>Program Name</label>


<input type="text"
name="program_name"
class="form-control"
value="<?php echo htmlspecialchars($program['program_name']); ?>"
required>

</div>




<div class="mb-3">

<label>Description</label>


<textarea
name="program_description"
class="form-control"><?php echo htmlspecialchars($program['program_description']); ?></textarea>


</div>




<div class="mb-3">

<label>Duration</label>


<input type="text"
name="duration"
class="form-control"
value="<?php echo htmlspecialchars($program['duration']); ?>">


</div>




<div class="mb-3">

<label>Level</label>


<select name="level" class="form-control">


<option 
<?php if($program['level']=="Beginner") echo "selected"; ?>>
Beginner
</option>


<option
<?php if($program['level']=="Intermediate") echo "selected"; ?>>
Intermediate
</option>


<option
<?php if($program['level']=="Advanced") echo "selected"; ?>>
Advanced
</option>


</select>


</div>



<button class="btn btn-success">

Update Program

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