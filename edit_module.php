<?php

$conn = new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed");
}

$id = $_GET['id'];

if(isset($_POST['update_module']))
{
    $module_title = $_POST['module_title'];
    $module_description = $_POST['module_description'];
    $module_order = $_POST['module_order'];

    $sql = "UPDATE course_modules
            SET
            module_title='$module_title',
            module_description='$module_description',
            module_order='$module_order'
            WHERE module_id='$id'";

    if($conn->query($sql))
    {
        $result = $conn->query("SELECT course_id FROM course_modules WHERE module_id='$id'");
        $row = $result->fetch_assoc();

        header("Location: manage_modules.php?course_id=".$row['course_id']);
        exit();
    }
    else
    {
        echo $conn->error;
    }
}

$result = $conn->query("SELECT * FROM course_modules WHERE module_id='$id'");
$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Module</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h2>Edit Module</h2>

<form method="POST">

<div class="mb-3">

<label>Module Title</label>

<input
type="text"
name="module_title"
class="form-control"
value="<?php echo $row['module_title']; ?>"
required>

</div>

<div class="mb-3">

<label>Module Description</label>

<textarea
name="module_description"
class="form-control"
rows="4"
required><?php echo $row['module_description']; ?></textarea>

</div>

<div class="mb-3">

<label>Module Order</label>

<input
type="number"
name="module_order"
class="form-control"
value="<?php echo $row['module_order']; ?>"
required>

</div>

<button
type="submit"
name="update_module"
class="btn btn-primary">

Update Module

</button>

<a href="manage_courses.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</body>

</html>