<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}

if(!isset($_SESSION['user_id']))
{
    header("Location:index.php");
    exit();
}

$conn=new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}

$student_id=$_SESSION['user_id'];


// Check Student Role

$role=$conn->prepare("
SELECT role
FROM users
WHERE user_id=?
");

$role->bind_param("i",$student_id);
$role->execute();

$userRole=$role->get_result()->fetch_assoc();

if(!$userRole || $userRole['role']!="Student")
{
    header("Location:index.php");
    exit();
}


// Get Student Quizzes

$sql=$conn->prepare("

SELECT

q.quiz_id,
q.quiz_title,
q.quiz_description,
q.pass_marks,
q.passing_percentage,

c.course_title,

cm.module_title,

qa.score,
qa.status,
qa.percentage,
qa.passed

FROM enrollments e

INNER JOIN courses c

ON e.course_id=c.course_id

INNER JOIN quizzes q

ON c.course_id=q.course_id

INNER JOIN course_modules cm

ON q.module_id=cm.module_id

LEFT JOIN quiz_attempts qa

ON q.quiz_id=qa.quiz_id
AND qa.student_id=?

WHERE e.student_id=?

ORDER BY c.course_title,
cm.module_title,
q.quiz_title

");

$sql->bind_param("ii",$student_id,$student_id);

$sql->execute();

$result=$sql->get_result();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Student Quizzes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
background:#f4f7fc;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.table td,
.table th{
vertical-align:middle;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary text-white">

<h2>

<i class="bi bi-question-circle-fill"></i>

Available Quizzes

</h2>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Course</th>

<th>Module</th>

<th>Quiz</th>

<th>Pass Marks</th>

<th>Passing %</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows>0)
{

while($row=$result->fetch_assoc())
{

?>

<tr>

<td>

<?php echo htmlspecialchars($row['course_title']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['module_title']); ?>

</td>

<td>

<b><?php echo htmlspecialchars($row['quiz_title']); ?></b>

<br>

<small>

<?php echo htmlspecialchars($row['quiz_description']); ?>

</small>

</td>

<td>

<?php echo $row['pass_marks']; ?>

</td>

<td>

<?php echo $row['passing_percentage']; ?>%

</td>

<td>

<?php

if($row['status']=="Completed")
{

if($row['passed'])
{

echo "<span class='badge bg-success'>Passed</span>";

}
else
{

echo "<span class='badge bg-danger'>Failed</span>";

}

}
else
{

echo "<span class='badge bg-warning text-dark'>Not Attempted</span>";

}

?>

</td>

<td>

<?php

if($row['status']=="Completed")
{

?>

<a href="quiz_result.php?quiz_id=<?php echo $row['quiz_id']; ?>"

class="btn btn-info btn-sm">

<i class="bi bi-eye"></i>

View Result

</a>

<?php

}
else
{

?>

<a href="attempt_quiz.php?quiz_id=<?php echo $row['quiz_id']; ?>"

class="btn btn-success btn-sm">

<i class="bi bi-play-circle"></i>

Start Quiz

</a>

<?php

}

?>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="7" class="text-center text-danger">

No Quizzes Available

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<a href="student_dashboard.php"

class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back Dashboard

</a>

</div>

</div>

</div>

</body>

</html>