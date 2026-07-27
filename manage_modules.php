<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Check login

if (!isset($_SESSION['user_name'])) {
    header("Location:index.php");
    exit();
}



$conn = new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}



// Check Admin role

$user_name = $_SESSION['user_name'];


$roleQuery = $conn->prepare(
    "SELECT role FROM users WHERE user_name=?"
);


$roleQuery->bind_param("s",$user_name);

$roleQuery->execute();


$roleResult = $roleQuery->get_result();


$userRole = $roleResult->fetch_assoc();



if($userRole['role'] != "Admin")
{
    header("Location:student_dashboard.php");
    exit();
}



// Check course id

if(!isset($_GET['course_id']))
{
    header("Location:manage_courses.php");
    exit();
}


$course_id = $_GET['course_id'];



// Get Course Details

$courseQuery = $conn->prepare(
    "SELECT course_title FROM courses WHERE course_id=?"
);


$courseQuery->bind_param("i",$course_id);

$courseQuery->execute();


$courseResult = $courseQuery->get_result();


$courseRow = $courseResult->fetch_assoc();



if(!$courseRow)
{
    echo "Course not found";
    exit();
}



// Get Modules

$moduleQuery = $conn->prepare(
    "SELECT * FROM course_modules 
     WHERE course_id=? 
     ORDER BY module_order ASC"
);


$moduleQuery->bind_param("i",$course_id);

$moduleQuery->execute();


$modules = $moduleQuery->get_result();



?>


<!DOCTYPE html>
<html>

<head>

<title>Course Modules</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow-lg">


<div class="card-header bg-primary text-white">


<h2>
Modules - <?php echo htmlspecialchars($courseRow['course_title']); ?>
</h2>


</div>



<div class="card-body">



<a href="add_module.php?course_id=<?php echo $course_id; ?>"
class="btn btn-success mb-3">

+ Add Module

</a>




<a href="manage_courses.php"
class="btn btn-secondary mb-3">

Back

</a>




<table class="table table-bordered table-striped">


<thead class="table-dark">

<tr>

<th>Order</th>

<th>Module Title</th>

<th>Description</th>

<th>Action</th>

</tr>


</thead>



<tbody>



<?php

if($modules->num_rows > 0)

{

while($row = $modules->fetch_assoc())

{

?>


<tr>


<td>
<?php echo $row['module_order']; ?>
</td>


<td>
<?php echo htmlspecialchars($row['module_title']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['module_description']); ?>
</td>



<td>


<a href="edit_module.php?id=<?php echo $row['module_id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>



<a href="delete_module.php?id=<?php echo $row['module_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Module?')">

Delete

</a>



</td>


</tr>


<?php

}

}

else

{

?>


<tr>

<td colspan="4" class="text-center">

No Modules Added

</td>

</tr>


<?php

}

?>


</tbody>


</table>


</div>


</div>


</div>


</body>

</html>