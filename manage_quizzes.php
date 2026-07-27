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



$user_id=$_SESSION['user_id'];



// Get user role

$roleQuery=$conn->prepare("

SELECT role 

FROM users 

WHERE user_id=?

");


$roleQuery->bind_param("i",$user_id);

$roleQuery->execute();


$userRole=$roleQuery->get_result()->fetch_assoc()['role'];





/*
ADMIN  -> View all quizzes
INSTRUCTOR -> View assigned course quizzes
*/


if($userRole=="Admin")
{


$result=$conn->query("

SELECT 

q.*,

cm.module_title,

c.course_title


FROM quizzes q


INNER JOIN course_modules cm

ON q.module_id=cm.module_id


INNER JOIN courses c

ON q.course_id=c.course_id


ORDER BY q.quiz_id DESC


");


}


elseif($userRole=="Instructor")
{


$stmt=$conn->prepare("

SELECT 

q.*,

cm.module_title,

c.course_title


FROM quizzes q


INNER JOIN course_modules cm

ON q.module_id=cm.module_id


INNER JOIN courses c

ON q.course_id=c.course_id


INNER JOIN course_instructors ci

ON c.course_id=ci.course_id


WHERE ci.instructor_id=?


ORDER BY q.quiz_id DESC


");


$stmt->bind_param("i",$user_id);

$stmt->execute();


$result=$stmt->get_result();



}

else
{

header("Location:student_dashboard.php");

exit();

}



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



<div class="card shadow-lg">



<div class="card-header bg-dark text-white">


<h2>

<i class="bi bi-question-circle-fill"></i>

Manage Quizzes

</h2>


</div>





<div class="card-body">



<a href="add_quiz.php"

class="btn btn-primary mb-3">


<i class="bi bi-plus-circle"></i>

Add New Quiz

</a>





<?php

if($userRole=="Admin")
{

?>

<a href="admin_dashboard.php"

class="btn btn-secondary mb-3">

Back Dashboard

</a>


<?php

}

else

{

?>


<a href="instructor_dashboard.php"

class="btn btn-secondary mb-3">

Back Dashboard

</a>



<?php

}

?>







<div class="table-responsive">


<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>ID</th>

<th>Course</th>

<th>Module</th>

<th>Quiz Title</th>

<th>Pass Marks</th>

<th>Questions</th>

<th>Action</th>


</tr>


</thead>



<tbody>



<?php


if($result && $result->num_rows>0)

{


while($row=$result->fetch_assoc())

{


$qid=$row['quiz_id'];



$count=$conn->query("

SELECT COUNT(*) AS total

FROM quiz_questions

WHERE quiz_id=$qid

")->fetch_assoc()['total'];



?>


<tr>


<td>

<?php echo $qid; ?>

</td>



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

<span class="badge bg-success">

<?php echo $row['pass_marks']; ?>%

</span>

</td>



<td>

<?php echo $count; ?>

</td>




<td>


<a href="manage_questions.php?quiz_id=<?php echo $qid; ?>"

class="btn btn-info btn-sm">


<i class="bi bi-list-check"></i>

Questions

</a>




<a href="edit_quiz.php?id=<?php echo $qid; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil"></i>

Edit

</a>




<a href="delete_quiz.php?id=<?php echo $qid; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete this quiz?')">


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

<td colspan="7"

class="text-center text-danger">

No Quizzes Found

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


</div>



</body>


</html>