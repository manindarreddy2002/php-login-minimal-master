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

$conn = new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}

$student_id = $_SESSION['user_id'];

if(!isset($_GET['quiz_id']))
{
    header("Location:student_quizzes.php");
    exit();
}

$quiz_id = (int)$_GET['quiz_id'];


// Get quiz and latest attempt details

$stmt = $conn->prepare("

SELECT

q.quiz_title,
q.pass_marks,
q.passing_percentage,

c.course_title,
cm.module_title,

qa.score,
qa.total_questions,
qa.percentage,
qa.status,
qa.attempted_at

FROM quiz_attempts qa

INNER JOIN quizzes q
ON qa.quiz_id=q.quiz_id

INNER JOIN courses c
ON q.course_id=c.course_id

INNER JOIN course_modules cm
ON q.module_id=cm.module_id

WHERE qa.quiz_id=?
AND qa.student_id=?

ORDER BY qa.attempted_at DESC

LIMIT 1

");

$stmt->bind_param("ii",$quiz_id,$student_id);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0)
{
    die("Quiz result not found.");
}

$row = $result->fetch_assoc();

?>

<!DOCTYPE html>

<html>

<head>

<title>Quiz Result</title>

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
box-shadow:0 5px 15px rgba(0,0,0,.15);
}

.result-box{
font-size:18px;
padding:12px;
margin-bottom:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header text-white <?php echo ($row['status']=="Passed") ? "bg-success" : "bg-danger"; ?>">

<h2>

<i class="bi bi-award-fill"></i>

Quiz Result

</h2>

</div>

<div class="card-body">

<h3>

<?php echo htmlspecialchars($row['quiz_title']); ?>

</h3>

<hr>

<div class="result-box">

<b>Course :</b>

<?php echo htmlspecialchars($row['course_title']); ?>

</div>

<div class="result-box">

<b>Module :</b>

<?php echo htmlspecialchars($row['module_title']); ?>

</div>

<div class="result-box">

<b>Total Questions :</b>

<?php echo $row['total_questions']; ?>

</div>

<div class="result-box">

<b>Correct Answers :</b>

<?php echo $row['score']; ?>

</div>

<div class="result-box">

<b>Percentage :</b>

<?php echo number_format($row['percentage'],2); ?>%

</div>

<div class="result-box">

<b>Passing Percentage :</b>

<?php echo $row['passing_percentage']; ?>%

</div>

<div class="result-box">

<b>Status :</b>

<?php

if($row['status']=="Passed")
{
    echo "<span class='badge bg-success'>Passed</span>";
}
else
{
    echo "<span class='badge bg-danger'>Failed</span>";
}

?>

</div>

<div class="result-box">

<b>Attempt Date :</b>

<?php echo $row['attempted_at']; ?>

</div>

<hr>

<?php

if($row['status']=="Passed")
{

?>

<div class="alert alert-success">

🎉 Congratulations! You have successfully passed this quiz.

</div>

<?php

}
else
{

?>

<div class="alert alert-danger">

You did not reach the required passing percentage. You may try again if your instructor allows another attempt.

</div>

<?php

}

?>

<a href="student_quizzes.php"

class="btn btn-primary">

<i class="bi bi-arrow-left"></i>

Back to My Quizzes

</a>

<a href="student_dashboard.php"

class="btn btn-secondary">

Dashboard

</a>

</div>

</div>

</div>

</body>

</html>