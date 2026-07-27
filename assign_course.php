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


// Admin Check

$user_name=$_SESSION['user_name'];


$check=$conn->prepare("SELECT role FROM users WHERE user_name=?");
$check->bind_param("s",$user_name);
$check->execute();


$user=$check->get_result()->fetch_assoc();


if($user['role']!="Admin")
{
    header("Location:index.php");
    exit();
}



// Get Instructors

$instructors=$conn->query("
SELECT user_id,user_name 
FROM users 
WHERE role='Instructor'
");


// Get Courses

$courses=$conn->query("
SELECT course_id,course_title
FROM courses
ORDER BY course_title
");


?>


<!DOCTYPE html>
<html>

<head>

<title>Assign Course</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-primary text-white">

<h2>
Assign Course To Instructor
</h2>

</div>


<div class="card-body">



<form action="insert_assigned_course.php" method="POST">



<div class="mb-3">

<label class="form-label">

Select Instructor

</label>


<select name="instructor_id" class="form-control" required>


<option value="">

Choose Instructor

</option>


<?php while($row=$instructors->fetch_assoc()) { ?>

<option value="<?php echo $row['user_id']; ?>">

<?php echo $row['user_name']; ?>

</option>


<?php } ?>


</select>


</div>





<div class="mb-3">


<label class="form-label">

Select Course

</label>


<select name="course_id" class="form-control" required>


<option value="">

Choose Course

</option>


<?php while($row=$courses->fetch_assoc()) { ?>


<option value="<?php echo $row['course_id']; ?>">


<?php echo $row['course_title']; ?>


</option>


<?php } ?>


</select>


</div>



<button class="btn btn-success">

Assign Course

</button>



<a href="admin_dashboard.php" class="btn btn-secondary">

Back

</a>



</form>



</div>

</div>


</div>


</body>

</html>