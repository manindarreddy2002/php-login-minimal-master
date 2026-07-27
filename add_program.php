<?php

session_start();

if(!isset($_SESSION['user_name']))
{
header("Location:index.php");
exit();
}

?>


<!DOCTYPE html>

<html>

<head>

<title>Add Program</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow p-4">


<h2>Add New Program</h2>


<form action="insert_program.php" method="POST">


<div class="mb-3">

<label>Program Name</label>

<input type="text"
name="program_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Program Level</label>

<select name="program_level" class="form-control">

<option value="Beginner">
Beginner
</option>

<option value="Intermediate">
Intermediate
</option>

<option value="Advanced">
Advanced
</option>

</select>

</div>


<div class="mb-3">

<label>Description</label>

<textarea name="program_description"
class="form-control"></textarea>

</div>


<div class="mb-3">

<label>Duration</label>

<input type="text"
name="duration"
class="form-control">

</div>


<div class="mb-3">

<label>Level</label>

<select name="level"
class="form-control">

<option>Beginner</option>

<option>Intermediate</option>

<option>Advanced</option>

</select>

</div>


<button class="btn btn-success">

Save Program

</button>


</form>


</div>


</div>


</body>

</html>