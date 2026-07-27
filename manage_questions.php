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




// Allow only Instructor/Admin

if(
    $_SESSION['user_role']!="Instructor" &&
    $_SESSION['user_role']!="Admin"
)
{
    header("Location:student_dashboard.php");
    exit();
}




if(!isset($_GET['quiz_id']))
{
    header("Location:instructor_quizzes.php");
    exit();
}



$quiz_id=(int)$_GET['quiz_id'];




// Get Quiz Details

$quizQuery=$conn->prepare("

SELECT 

q.quiz_title,
c.course_title,
cm.module_title

FROM quizzes q

INNER JOIN courses c

ON q.course_id=c.course_id


INNER JOIN course_modules cm

ON q.module_id=cm.module_id


WHERE q.quiz_id=?

");


$quizQuery->bind_param("i",$quiz_id);

$quizQuery->execute();


$quiz=$quizQuery->get_result()->fetch_assoc();



if(!$quiz)
{
    die("Quiz Not Found");
}





// Get Questions


$questions=$conn->prepare("

SELECT *

FROM quiz_questions

WHERE quiz_id=?

ORDER BY question_id DESC

");


$questions->bind_param("i",$quiz_id);

$questions->execute();


$result=$questions->get_result();



?>



<!DOCTYPE html>

<html>

<head>

<title>
Manage Questions
</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


</head>



<body class="bg-light">


<div class="container mt-5">


<div class="card shadow">


<div class="card-header bg-primary text-white">


<h2>

<i class="bi bi-question-circle-fill"></i>

Manage Questions

</h2>


</div>




<div class="card-body">



<h4>

Quiz :

<?php echo htmlspecialchars($quiz['quiz_title']); ?>

</h4>


<p>

<b>Course:</b>

<?php echo htmlspecialchars($quiz['course_title']); ?>


<br>


<b>Module:</b>

<?php echo htmlspecialchars($quiz['module_title']); ?>


</p>



<hr>




<a href="add_question.php?quiz_id=<?php echo $quiz_id; ?>"

class="btn btn-success mb-3">


<i class="bi bi-plus-circle"></i>

Add Question


</a>




<a href="instructor_quizzes.php"

class="btn btn-secondary mb-3">


<i class="bi bi-arrow-left"></i>

Back


</a>






<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>
No
</th>


<th>
Question
</th>


<th>
Options
</th>


<th>
Correct Option
</th>


<th>
Action
</th>


</tr>


</thead>



<tbody>



<?php


if($result->num_rows>0)

{


$count=1;


while($row=$result->fetch_assoc())

{


?>


<tr>


<td>

<?php echo $count++; ?>

</td>



<td>

<?php echo htmlspecialchars($row['question']); ?>

</td>




<td>


1.
<?php echo htmlspecialchars($row['option1']); ?>

<br>


2.
<?php echo htmlspecialchars($row['option2']); ?>

<br>


3.
<?php echo htmlspecialchars($row['option3']); ?>

<br>


4.
<?php echo htmlspecialchars($row['option4']); ?>


</td>





<td>

Option 

<?php echo $row['correct_option']; ?>


</td>





<td>


<a href="delete_question.php?id=<?php echo $row['question_id']; ?>&quiz_id=<?php echo $quiz_id; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete this question?')">


<i class="bi bi-trash"></i>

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

<td colspan="5" class="text-center text-danger">

No Questions Added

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