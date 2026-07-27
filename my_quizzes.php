<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

require_once "classes/Quiz.php";
$quizHelper = new Quiz($conn);

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT q.quiz_id, q.quiz_title, q.pass_marks, cm.module_title, c.course_title,
           (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.quiz_id) AS question_count
    FROM quizzes q
    INNER JOIN course_modules cm ON q.module_id = cm.module_id
    INNER JOIN courses c ON q.course_id = c.course_id
    INNER JOIN enrollments e ON e.course_id = q.course_id
    WHERE e.student_id = ?
    ORDER BY c.course_title, q.quiz_id
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$quizzes = $stmt->get_result();

?>
<!DOCTYPE html>

<html>

<head>

<title>My Quizzes</title>


<meta name="viewport" content="width=device-width, initial-scale=1">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">



<style>


body{

background:#f4f7fc;

font-family:Arial, Helvetica, sans-serif;

}



.quiz-header{

background:linear-gradient(135deg,#198754,#20c997);

color:white;

padding:35px;

border-radius:20px;

box-shadow:0 8px 20px rgba(0,0,0,.15);

}



.quiz-card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

transition:.3s;

height:100%;

}



.quiz-card:hover{

transform:translateY(-8px);

}



.quiz-icon{

width:65px;

height:65px;

border-radius:50%;

background:#198754;

color:white;

display:flex;

align-items:center;

justify-content:center;

font-size:30px;

}



</style>


</head>



<body>



<div class="container py-5">



<!-- HEADER -->


<div class="quiz-header mb-5">


<h1 class="fw-bold">

<i class="bi bi-patch-question-fill"></i>

My Quizzes

</h1>


<p class="mb-0 fs-5">

Test your knowledge and track your learning progress.

</p>


</div>



<a href="student_dashboard.php"

class="btn btn-secondary mb-4">


<i class="bi bi-arrow-left"></i>

Back Dashboard


</a>




<div class="row g-4">
    <?php

if ($quizzes->num_rows > 0):

while ($row = $quizzes->fetch_assoc()):


$attempted = $quizHelper->hasAttempted($row['quiz_id'], $user_id);

?>


<div class="col-lg-4 col-md-6">


<div class="card quiz-card p-4">


<div class="d-flex justify-content-between align-items-center mb-3">


<div class="quiz-icon">

<i class="bi bi-question-circle-fill"></i>

</div>



<?php if($attempted): ?>


<span class="badge bg-success fs-6">

Completed

</span>


<?php else: ?>


<span class="badge bg-warning text-dark fs-6">

Pending

</span>


<?php endif; ?>


</div>




<h4 class="fw-bold">

<?php echo htmlspecialchars($row['quiz_title']); ?>

</h4>



<hr>



<p>

<i class="bi bi-book-fill text-primary"></i>

<strong>Course:</strong>

<?php echo htmlspecialchars($row['course_title']); ?>

</p>



<p>

<i class="bi bi-journal-text text-success"></i>

<strong>Module:</strong>

<?php echo htmlspecialchars($row['module_title']); ?>

</p>



<p>

<i class="bi bi-list-check text-warning"></i>

<strong>Questions:</strong>

<?php echo $row['question_count']; ?>

</p>



<p>

<i class="bi bi-award-fill text-danger"></i>

<strong>Pass Marks:</strong>

<?php echo $row['pass_marks']; ?>%

</p>




<!-- Progress -->


<div class="mb-3">


<div class="d-flex justify-content-between">

<small>

Quiz Status

</small>


<small>


<?php echo $attempted ? "100%" : "0%"; ?>


</small>


</div>



<div class="progress mt-2" style="height:10px;">


<div class="progress-bar 
<?php echo $attempted ? 'bg-success':'bg-warning'; ?>"

style="width:<?php echo $attempted ? 100:0; ?>%">


</div>


</div>


</div>






<!-- ACTION BUTTONS -->


<div class="d-grid gap-2">


<?php if($attempted): ?>


<a href="my_quiz_results.php"

class="btn btn-info text-white">


<i class="bi bi-bar-chart-fill"></i>

View Result


</a>



<?php elseif($row['question_count'] > 0): ?>


<a href="take_quiz.php?id=<?php echo $row['quiz_id']; ?>"

class="btn btn-success">


<i class="bi bi-play-circle-fill"></i>

Start Quiz


</a>



<?php else: ?>


<button class="btn btn-secondary" disabled>

No Questions Available

</button>



<?php endif; ?>


</div>




</div>


</div>



<?php


endwhile;


else:


?>


<div class="col-12">


<div class="alert alert-warning text-center">


<i class="bi bi-exclamation-triangle-fill"></i>


No Quizzes Available


</div>


</div>


<?php

endif;


?>


</div>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>