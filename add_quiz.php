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



// Check User Role

$role=$conn->prepare("
SELECT role 
FROM users 
WHERE user_id=?
");


$role->bind_param("i",$user_id);

$role->execute();


$userRole=$role->get_result()->fetch_assoc();



if($userRole['role']!="Instructor" && $userRole['role']!="Admin")
{
    header("Location:student_dashboard.php");
    exit();
}



$instructor_id=$user_id;





// Fetch assigned courses


$courses=$conn->prepare("

SELECT 

c.course_id,
c.course_title


FROM courses c


INNER JOIN course_instructors ci

ON c.course_id=ci.course_id


WHERE ci.instructor_id=?


ORDER BY c.course_title

");



$courses->bind_param("i",$instructor_id);

$courses->execute();


$courseResult=$courses->get_result();






// Fetch assigned modules


$modules=$conn->prepare("


SELECT

cm.module_id,
cm.module_title,
c.course_title


FROM course_modules cm


INNER JOIN courses c

ON cm.course_id=c.course_id



INNER JOIN course_instructors ci

ON c.course_id=ci.course_id



WHERE ci.instructor_id=?



ORDER BY c.course_title,cm.module_order



");



$modules->bind_param("i",$instructor_id);


$modules->execute();


$moduleResult=$modules->get_result();



?>



<!DOCTYPE html>

<html>

<head>


<title>Add Quiz</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

}


.card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

}


.card-header{

background:linear-gradient(135deg,#198754,#20c997);

border-radius:18px 18px 0 0;

}



.btn{

border-radius:12px;

}


</style>


</head>



<body>



<div class="container mt-5">



<div class="card">



<div class="card-header text-white">


<h2>

<i class="bi bi-question-circle-fill"></i>

Create Quiz

</h2>


<p class="mb-0">

Add quiz for your assigned courses

</p>


</div>





<div class="card-body p-4">



<form action="insert_quiz.php" method="POST">





<div class="mb-3">


<label class="fw-bold">

Course

</label>


<select name="course_id"

class="form-control"

required>



<option value="">

Select Course

</option>



<?php while($row=$courseResult->fetch_assoc()) { ?>


<option value="<?php echo $row['course_id']; ?>">


<?php echo htmlspecialchars($row['course_title']); ?>


</option>



<?php } ?>


</select>



</div>






<div class="mb-3">


<label class="fw-bold">

Module

</label>


<select name="module_id"

class="form-control"

required>


<option value="">

Select Module

</option>



<?php while($row=$moduleResult->fetch_assoc()) { ?>


<option value="<?php echo $row['module_id']; ?>">


<?php echo htmlspecialchars($row['course_title']); ?>

-

<?php echo htmlspecialchars($row['module_title']); ?>


</option>



<?php } ?>


</select>


</div>







<div class="mb-3">


<label class="fw-bold">

Quiz Title

</label>


<input type="text"

name="quiz_title"

class="form-control"

required>


</div>







<div class="mb-3">


<label class="fw-bold">

Description

</label>


<textarea

name="quiz_description"

class="form-control"

rows="4">

</textarea>


</div>







<div class="row">



<div class="col-md-6">


<label class="fw-bold">

Pass Marks

</label>


<input type="number"

name="pass_marks"

class="form-control"

value="50"

min="1"

required>


</div>






<div class="col-md-6">


<label class="fw-bold">

Passing Percentage

</label>


<input type="number"

name="passing_percentage"

class="form-control"

value="50"

min="1"

max="100"

required>


</div>



</div>





<br>



<button type="submit"

class="btn btn-success">


<i class="bi bi-save"></i>

Save Quiz


</button>





<a href="instructor_quizzes.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back


</a>



</form>




</div>


</div>


</div>



</body>


</html>