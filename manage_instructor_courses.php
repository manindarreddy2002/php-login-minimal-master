<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Check login

if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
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
    header("Location: student_dashboard.php");
    exit();
}



// Get all courses

$result = $conn->query(
    "SELECT * FROM courses ORDER BY course_id DESC"
);


?>


<!DOCTYPE html>
<html>

<head>

<title>Manage Instructor Courses</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">



<div class="container mt-5">


<div class="card shadow-lg">



<div class="card-header bg-success text-white">

<h2>
Manage Courses
</h2>

</div>




<div class="card-body">



<a href="add_course.php" class="btn btn-primary mb-3">

+ Add New Course

</a>


<a href="admin_dashboard.php" class="btn btn-secondary mb-3">

Back to Dashboard

</a>




<div class="table-responsive">


<table class="table table-bordered table-striped">



<thead class="table-dark">


<tr>


<th>ID</th>

<th>Course Title</th>

<th>Category</th>

<th>Level</th>

<th>Description</th>

<th>Duration</th>

<th>Prerequisites</th>

<th>Learning Outcomes</th>

<th>Status</th>

<th>Action</th>


</tr>


</thead>



<tbody>



<?php


if($result->num_rows > 0)

{


while($row = $result->fetch_assoc())

{


?>


<tr>


<td>
<?php echo $row['course_id']; ?>
</td>



<td>
<?php echo htmlspecialchars($row['course_title']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['course_category']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['course_level']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['course_description']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['duration']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['prerequisites']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['learning_outcomes']); ?>
</td>



<td>

<span class="badge bg-success">

<?php echo $row['course_status']; ?>

</span>

</td>




<td>



<a href="manage_modules.php?course_id=<?php echo $row['course_id']; ?>" 
class="btn btn-info btn-sm mb-1">

Modules

</a>




<a href="edit_course.php?id=<?php echo $row['course_id']; ?>" 
class="btn btn-warning btn-sm mb-1">

Edit

</a>




<a href="delete_course.php?id=<?php echo $row['course_id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this course?')">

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

<td colspan="10" class="text-center">

No Courses Found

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


</div>



</body>

</html>