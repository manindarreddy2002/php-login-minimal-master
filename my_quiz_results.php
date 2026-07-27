<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT qa.score, qa.total_questions, qa.percentage, qa.passed, qa.status, qa.attempted_at,
           q.quiz_title, q.pass_marks, cm.module_title, c.course_title
    FROM quiz_attempts qa
    INNER JOIN quizzes q ON qa.quiz_id = q.quiz_id
    INNER JOIN course_modules cm ON q.module_id = cm.module_id
    INNER JOIN courses c ON q.course_id = c.course_id
    WHERE qa.student_id = ?
    ORDER BY qa.attempted_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$results = $stmt->get_result();

?>
<!DOCTYPE html>

<html lang="en">

<head>


<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">


<title>

My Quiz Results

</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">



<style>


body{

background:#f4f7fc;

font-family:Arial, Helvetica, sans-serif;

}



.result-header{

background:linear-gradient(135deg,#0d6efd,#6610f2);

color:white;

padding:40px;

border-radius:20px;

box-shadow:0 8px 20px rgba(0,0,0,.15);

}



.result-card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

transition:.3s;

}



.result-card:hover{

transform:translateY(-5px);

}



.icon-box{

width:65px;

height:65px;

border-radius:50%;

display:flex;

align-items:center;

justify-content:center;

font-size:30px;

background:#0d6efd;

color:white;

}



.progress{

height:12px;

border-radius:20px;

}


</style>



</head>



<body>


<div class="container py-5">



<!-- HEADER -->


<div class="result-header mb-5">


<div class="row align-items-center">


<div class="col-md-9">


<h1 class="fw-bold">


<i class="bi bi-bar-chart-fill"></i>

My Quiz Results


</h1>


<p class="fs-5 mb-0">


Review your quiz performance and learning progress.


</p>


</div>



<div class="col-md-3 text-center">


<i class="bi bi-award-fill"

style="font-size:100px">

</i>


</div>



</div>


</div>




<div class="mb-4">


<a href="student_dashboard.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Dashboard

</a>



<a href="my_quizzes.php"

class="btn btn-primary">


<i class="bi bi-question-circle"></i>

My Quizzes

</a>


</div>





<div class="row g-4">
    <?php

if($results->num_rows > 0):

while($row = $results->fetch_assoc()):

?>


<div class="col-lg-4 col-md-6">


<div class="card result-card p-4">


<div class="d-flex justify-content-between align-items-center mb-3">


<div class="icon-box">

<i class="bi bi-clipboard-check-fill"></i>

</div>




<?php if($row['passed']): ?>


<span class="badge bg-success fs-6">

PASS

</span>


<?php else: ?>


<span class="badge bg-danger fs-6">

FAIL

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

<i class="bi bi-folder-fill text-success"></i>

<strong>Module:</strong>

<?php echo htmlspecialchars($row['module_title']); ?>

</p>




<p>

<i class="bi bi-check-circle-fill text-warning"></i>

<strong>Score:</strong>

<?php echo $row['score']; ?>

/

<?php echo $row['total_questions']; ?>

</p>




<div class="d-flex justify-content-between">


<span>

Percentage

</span>


<strong>

<?php echo number_format($row['percentage'],1); ?>%

</strong>


</div>




<div class="progress mt-2 mb-3">


<div class="progress-bar 

<?php echo $row['passed'] ? 'bg-success':'bg-danger'; ?>"

style="width:<?php echo $row['percentage']; ?>%">


</div>


</div>





<p>

<i class="bi bi-award-fill text-warning"></i>

<strong>Required:</strong>

<?php echo $row['pass_marks']; ?>%

</p>





<p class="text-muted">


<i class="bi bi-calendar-event"></i>


<?php echo $row['attempted_at']; ?>


</p>




<?php if($row['passed']): ?>


<div class="alert alert-success text-center mb-0">


<i class="bi bi-trophy-fill"></i>


Congratulations!


</div>


<?php else: ?>


<div class="alert alert-danger text-center mb-0">


<i class="bi bi-x-circle-fill"></i>


Keep Practicing


</div>


<?php endif; ?>



</div>


</div>



<?php


endwhile;


else:


?>


<div class="col-12">


<div class="alert alert-warning text-center">


<i class="bi bi-exclamation-triangle-fill"></i>


No Quiz Attempts Yet


</div>


</div>


<?php

endif;

?>


</div>



<!-- FOOTER -->


<div class="text-center mt-5">


<hr>


<p class="text-muted">


© <?php echo date("Y"); ?>


Learning Management System


<br>


<small>

Quiz Results

</small>


</p>


</div>




</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>


</html>