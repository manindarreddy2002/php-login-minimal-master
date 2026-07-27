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




// Check Role

$role=$conn->prepare("
SELECT role FROM users WHERE user_id=?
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





// Get Assigned Courses

$courses=$conn->prepare("

SELECT DISTINCT

c.course_id,

c.course_title


FROM courses c


INNER JOIN course_instructors ci

ON c.course_id=ci.course_id


WHERE ci.instructor_id=?


ORDER BY c.course_title


");



$courses->bind_param(
"i",
$instructor_id
);


$courses->execute();


$courseResult=$courses->get_result();



?>



<!DOCTYPE html>

<html>


<head>


<title>Create Quiz</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">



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


.header{

background:linear-gradient(135deg,#198754,#20c997);

color:white;

padding:25px;

border-radius:18px 18px 0 0;

}


.btn{

border-radius:10px;

}


</style>


</head>



<body>



<div class="container mt-5">


<div class="card">


<div class="header">


<h2>

<i class="bi bi-question-circle-fill"></i>

Create Quiz

</h2>


<p>

Add quiz for assigned courses

</p>


</div>





<div class="card-body">



<form action="insert_quiz.php" method="POST">





<div class="mb-3">


<label class="fw-bold">

Course

</label>


<select

name="course_id"

id="course_id"

class="form-select"

onchange="loadModules()"

required>



<option value="">

Select Course

</option>



<?php

while($row=$courseResult->fetch_assoc())

{

?>


<option value="<?= $row['course_id']; ?>">


<?= htmlspecialchars($row['course_title']); ?>


</option>


<?php

}

?>


</select>


</div>








<div class="mb-3">


<label class="fw-bold">

Module

</label>



<select

name="module_id"

id="module_id"

class="form-select"

required>


<option>

Select Module

</option>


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

rows="4"></textarea>


</div>







<div class="row">


<div class="col-md-6">


<label>

Pass Marks

</label>


<input type="number"

name="pass_marks"

class="form-control"

value="50"

required>


</div>





<div class="col-md-6">


<label>

Passing Percentage

</label>


<input type="number"

name="passing_percentage"

class="form-control"

value="50"

max="100"

required>


</div>


</div>






<br>



<button class="btn btn-success">


<i class="bi bi-save"></i>

Save Quiz


</button>



<a href="instructor_quizzes.php"

class="btn btn-secondary">


Back

</a>



</form>



</div>


</div>


</div>







<script>


function loadModules()

{


let course=document.getElementById("course_id").value;



fetch("get_modules.php?course_id="+course)

.then(response=>response.text())

.then(data=>{


document.getElementById("module_id").innerHTML=data;


});


}



</script>




</body>

</html>