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


// Check student enrollment and load quiz

$quizQuery = $conn->prepare("

SELECT

q.*,
c.course_title,
cm.module_title

FROM quizzes q

INNER JOIN courses c
ON q.course_id=c.course_id

INNER JOIN course_modules cm
ON q.module_id=cm.module_id

INNER JOIN enrollments e
ON q.course_id=e.course_id

WHERE q.quiz_id=?
AND e.student_id=?

");

$quizQuery->bind_param("ii",$quiz_id,$student_id);
$quizQuery->execute();

$quiz = $quizQuery->get_result()->fetch_assoc();

if(!$quiz)
{
    die("Quiz not found or access denied.");
}



// Check if already passed

$attempt = $conn->prepare("

SELECT *

FROM quiz_attempts

WHERE quiz_id=?
AND student_id=?
AND passed=1

");

$attempt->bind_param("ii",$quiz_id,$student_id);
$attempt->execute();

if($attempt->get_result()->num_rows>0)
{
    echo "<script>
    alert('You have already passed this quiz.');
    window.location='student_quizzes.php';
    </script>";
    exit();
}



// Load Questions

$questionQuery = $conn->prepare("

SELECT *

FROM quiz_questions

WHERE quiz_id=?

ORDER BY question_id ASC

");

$questionQuery->bind_param("i",$quiz_id);
$questionQuery->execute();

$questions = $questionQuery->get_result();

if($questions->num_rows==0)
{
    die("No questions found for this quiz.");
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Attempt Quiz</title>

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

.question{
padding:20px;
margin-bottom:20px;
background:#fff;
border-radius:10px;
border-left:5px solid #0d6efd;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-primary text-white">

<h2>

<i class="bi bi-question-circle-fill"></i>

Attempt Quiz

</h2>

</div>

<div class="card-body">

<h4>

<?php echo htmlspecialchars($quiz['quiz_title']); ?>

</h4>

<p>

<b>Course :</b>

<?php echo htmlspecialchars($quiz['course_title']); ?>

<br>

<b>Module :</b>

<?php echo htmlspecialchars($quiz['module_title']); ?>

<br>

<b>Pass Marks :</b>

<?php echo $quiz['pass_marks']; ?>

<br>

<b>Passing Percentage :</b>

<?php echo $quiz['passing_percentage']; ?>%

</p>

<hr>

<form action="submit_quiz.php" method="POST">

<input
type="hidden"
name="quiz_id"
value="<?php echo $quiz_id; ?>">

<?php

$no=1;

while($row=$questions->fetch_assoc())
{

?>

<div class="question">

<h5>

Q<?php echo $no++; ?>

.

<?php echo htmlspecialchars($row['question']); ?>

</h5>

<div class="form-check mt-3">

<input
class="form-check-input"
type="radio"
name="answer[<?php echo $row['question_id']; ?>]"
value="1"
required>

<label class="form-check-label">

<?php echo htmlspecialchars($row['option1']); ?>

</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="answer[<?php echo $row['question_id']; ?>]"
value="2">

<label class="form-check-label">

<?php echo htmlspecialchars($row['option2']); ?>

</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="answer[<?php echo $row['question_id']; ?>]"
value="3">

<label class="form-check-label">

<?php echo htmlspecialchars($row['option3']); ?>

</label>

</div>

<div class="form-check">

<input
class="form-check-input"
type="radio"
name="answer[<?php echo $row['question_id']; ?>]"
value="4">

<label class="form-check-label">

<?php echo htmlspecialchars($row['option4']); ?>

</label>

</div>

</div>

<?php

}

?>

<button
type="submit"
class="btn btn-success">

<i class="bi bi-check-circle"></i>

Submit Quiz

</button>

<a
href="student_quizzes.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</div>

</body>

</html>