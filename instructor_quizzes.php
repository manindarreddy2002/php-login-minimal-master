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



$instructor_id=$_SESSION['user_id'];



$sql=$conn->prepare("

SELECT

quizzes.*,

courses.course_title,

course_modules.module_title


FROM quizzes


INNER JOIN courses

ON quizzes.course_id=courses.course_id


INNER JOIN course_modules

ON quizzes.module_id=course_modules.module_id


INNER JOIN course_instructors

ON courses.course_id=course_instructors.course_id



WHERE course_instructors.instructor_id=?



ORDER BY quizzes.created_at DESC


");



$sql->bind_param("i",$instructor_id);


$sql->execute();


$result=$sql->get_result();



?>


<!DOCTYPE html>

<html>

<head>

<title>
Manage Quizzes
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

Manage Quizzes

</h2>


</div>



<div class="card-body">



<a href="add_quiz.php"

class="btn btn-success mb-3">


<i class="bi bi-plus-circle"></i>

Add Quiz


</a>



<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>


<th>
Course
</th>


<th>
Module
</th>


<th>
Quiz Title
</th>


<th>
Pass Marks
</th>


<th>
Passing %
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

<?php echo htmlspecialchars($row['quiz_title']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['pass_marks']); ?>

</td>


<td>

<?php echo htmlspecialchars($row['passing_percentage']); ?>%

</td>



<td>



<a href="add_quiz_questions.php?id=<?php echo $row['quiz_id']; ?>"

class="btn btn-info btn-sm">


<i class="bi bi-list-check"></i>

Questions


</a>



<a href="edit_quiz.php?id=<?php echo $row['quiz_id']; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil"></i>

Edit


</a>




<a href="delete_quiz.php?id=<?php echo $row['quiz_id']; ?>"

onclick="return confirm('Delete Quiz?')"

class="btn btn-danger btn-sm">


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

<td colspan="6" class="text-center text-danger">

No Quizzes Found

</td>

</tr>


<?php

}

?>


</tbody>


</table>



<a href="instructor_dashboard.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back Dashboard


</a>




</div>


</div>


</div>



</body>

</html>