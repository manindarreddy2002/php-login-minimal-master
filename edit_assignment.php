<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}

if(!isset($_SESSION['user_name']))
{
    header("Location:index.php");
    exit();
}

$conn=new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}

$id=$_GET['id'];

$assignment=$conn->query("SELECT * FROM assignments WHERE assignment_id='$id'");
$row=$assignment->fetch_assoc();

$modules=$conn->query("
SELECT
course_modules.module_id,
course_modules.module_title,
courses.course_title

FROM course_modules

INNER JOIN courses

ON course_modules.course_id=courses.course_id

ORDER BY courses.course_title
");

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Assignment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">

<h2>Edit Assignment</h2>

</div>

<div class="card-body">

<form action="update_assignment.php" method="POST">

<input
type="hidden"
name="assignment_id"
value="<?php echo $row['assignment_id']; ?>">

<div class="mb-3">

<label>Module</label>

<select
name="module_id"
class="form-control"
required>

<?php

while($m=$modules->fetch_assoc())
{

?>

<option
value="<?php echo $m['module_id']; ?>"

<?php

if($m['module_id']==$row['module_id'])
{
echo "selected";
}

?>

>

<?php echo $m['course_title']; ?>

-

<?php echo $m['module_title']; ?>

</option>

<?php

}

?>

</select>

</div>

<div class="mb-3">

<label>Assignment Title</label>

<input
type="text"
name="assignment_title"
class="form-control"
value="<?php echo $row['assignment_title']; ?>"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="assignment_description"
class="form-control"
rows="5"
required><?php echo $row['assignment_description']; ?></textarea>

</div>

<div class="mb-3">

<label>Due Date</label>

<input
type="date"
name="due_date"
class="form-control"
value="<?php echo $row['due_date']; ?>"
required>

</div>

<div class="mb-3">

<label>Maximum Marks</label>

<input
type="number"
name="max_marks"
class="form-control"
value="<?php echo $row['max_marks']; ?>"
required>

</div>

<div class="mb-3">

<label>Allowed File Types</label>

<input
type="text"
name="allowed_file_types"
class="form-control"
value="<?php echo $row['allowed_file_types']; ?>">

</div>

<div class="mb-3">

<label>Maximum File Size (MB)</label>

<input
type="number"
name="max_file_size"
class="form-control"
value="<?php echo $row['max_file_size']; ?>">

</div>

<button
type="submit"
class="btn btn-success">

Update Assignment

</button>

<a
href="manage_assignments.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</body>

</html>