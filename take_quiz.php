<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

require_once "classes/Quiz.php";
$quizHelper = new Quiz($conn);

$user_id = $_SESSION['user_id'];
$quiz_id = (int) ($_GET['id'] ?? 0);
if ($quiz_id <= 0) { header("Location:my_quizzes.php"); exit(); }

if (!$quizHelper->isEnrolled($quiz_id, $user_id)) {
    echo "<script>alert('You are not enrolled in this course.');window.location='my_quizzes.php';</script>";
    exit();
}

if ($quizHelper->hasAttempted($quiz_id, $user_id)) {
    echo "<script>alert('You have already attempted this quiz.');window.location='my_quiz_results.php';</script>";
    exit();
}

$quiz = $quizHelper->getQuizWithDetails($quiz_id);
if (!$quiz) { echo "Quiz not found."; exit(); }

$questions = $quizHelper->getQuestions($quiz_id);
if ($questions->num_rows == 0) {
    echo "<script>alert('This quiz has no questions yet.');history.back();</script>";
    exit();
}

$questionList = $questions->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">


<title>

<?php echo htmlspecialchars($quiz['quiz_title']); ?>

</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

font-family:Arial, Helvetica, sans-serif;

}



.quiz-header{


background:linear-gradient(135deg,#198754,#20c997);

color:white;

border-radius:18px;

padding:35px;

margin-bottom:30px;


}



.quiz-card{


border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

margin-bottom:25px;


}



.question-card{


border-left:5px solid #198754;

transition:.3s;


}



.question-card:hover{


transform:translateY(-3px);

box-shadow:0 8px 18px rgba(0,0,0,.12);


}



.option-box{


padding:12px;

border-radius:10px;

margin-bottom:10px;

background:#f8f9fa;


}



.option-box:hover{


background:#e9f7ef;


}



.progress{


height:15px;

border-radius:20px;


}



.btn{


border-radius:12px;


}



</style>


</head>


<body>



<div class="container-fluid px-4 py-4">



<!-- Quiz Header -->


<div class="quiz-header">


<div class="row align-items-center">


<div class="col-md-9">


<h1>


<i class="bi bi-pencil-square"></i>


<?php echo htmlspecialchars($quiz['quiz_title']); ?>


</h1>



<p class="mb-1 fs-5">


<i class="bi bi-book-fill"></i>


<?php echo htmlspecialchars($quiz['course_title']); ?>


</p>



<p class="mb-0">


<i class="bi bi-folder-fill"></i>


<?php echo htmlspecialchars($quiz['module_title']); ?>


</p>


</div>



<div class="col-md-3 text-center">


<i class="bi bi-question-circle-fill"

style="font-size:100px;">

</i>


</div>


</div>


</div>





<!-- Quiz Information -->


<div class="card quiz-card">


<div class="card-body">


<div class="row text-center">



<div class="col-md-4">


<h5>


<i class="bi bi-list-ol text-success"></i>


Questions


</h5>


<h2 class="fw-bold">


<?php echo count($questionList); ?>


</h2>


</div>



<div class="col-md-4">


<h5>


<i class="bi bi-clock-fill text-warning"></i>


Status


</h5>


<h2 class="fw-bold text-success">


Ready


</h2>


</div>



<div class="col-md-4">


<h5>


<i class="bi bi-check-circle-fill text-primary"></i>


Attempt


</h5>


<h2 class="fw-bold">


1


</h2>


</div>



</div>


</div>


</div>
<!-- Quiz Description -->

<?php if ($quiz['quiz_description']): ?>

<div class="card quiz-card">

<div class="card-body">


<h5 class="fw-bold">

<i class="bi bi-info-circle-fill text-primary"></i>

About This Quiz

</h5>


<hr>


<p class="text-muted">

<?php echo htmlspecialchars($quiz['quiz_description']); ?>

</p>


</div>

</div>

<?php endif; ?>





<!-- Question Form -->


<form action="submit_quiz.php" method="POST">


<input type="hidden"

name="quiz_id"

value="<?php echo $quiz_id; ?>">





<?php foreach ($questionList as $i => $q): ?>


<div class="card quiz-card question-card">


<div class="card-body">



<h5 class="fw-bold">


<span class="badge bg-success">


Question <?php echo ($i+1); ?>


</span>


</h5>



<hr>



<h5 class="mb-4">


<?php echo htmlspecialchars($q['question']); ?>


</h5>




<?php for ($opt = 1; $opt <=4; $opt++): ?>



<div class="option-box">


<div class="form-check">


<input class="form-check-input"

type="radio"

name="answer_<?php echo $q['question_id']; ?>"

value="<?php echo $opt; ?>"

id="q<?php echo $q['question_id']; ?>_<?php echo $opt; ?>"

required>



<label class="form-check-label"

for="q<?php echo $q['question_id']; ?>_<?php echo $opt; ?>">



<strong>

Option <?php echo $opt; ?>

</strong>


<br>


<?php echo htmlspecialchars($q['option'.$opt]); ?>



</label>


</div>


</div>



<?php endfor; ?>



</div>


</div>



<?php endforeach; ?>






<!-- Progress -->

<div class="card quiz-card">


<div class="card-body">


<h5 class="fw-bold">


<i class="bi bi-bar-chart-fill"></i>


Quiz Progress


</h5>



<div class="progress">


<div class="progress-bar bg-success"

style="width:100%">


All Questions Loaded


</div>


</div>



</div>


</div>






<!-- Buttons -->


<div class="text-center mb-5">


<button type="submit"

class="btn btn-success btn-lg me-3"

onclick="return confirm('Submit quiz? You cannot retake it.')">


<i class="bi bi-send-fill"></i>


Submit Quiz


</button>




<a href="my_quizzes.php"

class="btn btn-secondary btn-lg">


<i class="bi bi-arrow-left"></i>


Cancel


</a>



</div>



</form>





<!-- Footer -->


<div class="text-center mt-5">


<hr>


<p class="text-muted">


© <?php echo date("Y"); ?>


Learning Management System


<br>


<small>


Quiz Attempt Page


</small>


</p>


</div>



</div>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>


</html>