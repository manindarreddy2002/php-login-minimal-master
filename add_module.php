<?php

$conn = new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed");
}

$course_id = $_GET['course_id'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Module</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2>Add Course Module</h2>

<form action="insert_module.php" method="POST">

<input type="hidden" name="course_id" value="<?php echo $course_id; ?>">

<div class="mb-3">

<label>Module Title</label>

<input
type="text"
name="module_title"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Module Description</label>

<textarea
name="module_description"
class="form-control"
rows="4"
required></textarea>

</div>

<div class="mb-3">

<label>Module Order</label>

<input
type="number"
name="module_order"
class="form-control"
required>

</div>

<button
type="submit"
class="btn btn-success">

Save Module

</button>

<a href="manage_courses.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</body>

</html>