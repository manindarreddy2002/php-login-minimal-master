<?php

session_start();


$conn=new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Database Error");
}


// get instructors

$instructors=$conn->query("
SELECT user_id,user_name 
FROM users
WHERE role='Instructor'
");


// get courses

$courses=$conn->query("
SELECT course_id,course_title
FROM courses
");


if(isset($_POST['assign']))
{

$instructor=$_POST['instructor'];

$course=$_POST['course'];


$sql=$conn->prepare("
INSERT INTO course_instructors
(instructor_id,course_id)
VALUES(?,?)
");


$sql->bind_param(
"ii",
$instructor,
$course
);


$sql->execute();


echo "
<script>
alert('Course Assigned Successfully');
window.location='admin_dashboard.php';
</script>";

}

?>


<!DOCTYPE html>

<html>

<head>

<title>
Assign Course
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-primary text-white">

<h3>
Assign Course To Instructor
</h3>

</div>


<div class="card-body">


<form method="POST">


<label>
Select Instructor
</label>


<select name="instructor"
class="form-control mb-3">


<?php

while($i=$instructors->fetch_assoc())
{

?>


<option value="<?php echo $i['user_id']; ?>">

<?php echo $i['user_name']; ?>

</option>


<?php

}

?>


</select>



<label>
Select Course
</label>


<select name="course"
class="form-control mb-3">


<?php

while($c=$courses->fetch_assoc())
{

?>


<option value="<?php echo $c['course_id']; ?>">

<?php echo $c['course_title']; ?>

</option>


<?php

}

?>


</select>



<button
name="assign"
class="btn btn-success">

Assign Course

</button>


</form>


</div>


</div>


</div>


</body>

</html>