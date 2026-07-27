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



$student_id=$_SESSION['user_id'];




$query=$conn->prepare("

SELECT

assignment_marks.marks_obtained,

assignment_marks.feedback,

assignment_marks.status,

assignment_marks.created_at,


assignments.assignment_title,

assignments.max_marks,


courses.course_title,


course_modules.module_title



FROM assignment_marks



INNER JOIN assignment_submissions

ON assignment_marks.submission_id =
assignment_submissions.submission_id



INNER JOIN assignments

ON assignment_submissions.assignment_id =
assignments.assignment_id



INNER JOIN course_modules

ON assignments.module_id =
course_modules.module_id



INNER JOIN courses

ON course_modules.course_id =
courses.course_id



WHERE assignment_submissions.student_id=?



ORDER BY assignment_marks.created_at DESC


");



$query->bind_param("i",$student_id);


$query->execute();


$result=$query->get_result();




function getGrade($marks,$max)
{

    if($max==0)
    {
        return "N/A";
    }


    $percentage=($marks/$max)*100;


    if($percentage>=90)
        return "A+";

    elseif($percentage>=80)
        return "A";

    elseif($percentage>=70)
        return "B";

    elseif($percentage>=60)
        return "C";

    else
        return "Needs Improvement";

}



function gradeColor($marks,$max)
{

    if($max==0)
    {
        return "secondary";
    }


    $percentage=($marks/$max)*100;


    if($percentage>=80)
        return "success";

    elseif($percentage>=60)
        return "warning";

    else
        return "danger";

}



?>



<!DOCTYPE html>

<html>

<head>


<title>
My Results
</title>


<meta name="viewport" content="width=device-width,initial-scale=1">



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body
{

background:#f4f7fc;

font-family:Arial,Helvetica,sans-serif;

}



.card
{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

}



.header
{

background:linear-gradient(135deg,#198754,#20c997);

color:white;

padding:30px;

border-radius:18px 18px 0 0;

}



.badge
{

font-size:14px;

padding:8px 12px;

}



.btn
{

border-radius:12px;

}


.table td
{

vertical-align:middle;

}



</style>



</head>



<body>



<div class="container mt-5">



<div class="card">



<div class="header">


<h2>

<i class="bi bi-award-fill"></i>

My Assignment Results

</h2>


<p class="mb-0">

View marks, feedback and performance

</p>


</div>






<div class="card-body">





<div class="table-responsive">


<table class="table table-bordered table-striped">



<thead class="table-dark">


<tr>


<th>
Assignment
</th>


<th>
Course
</th>


<th>
Module
</th>


<th>
Marks
</th>


<th>
Grade
</th>


<th>
Feedback
</th>


<th>
Status
</th>


<th>
Evaluated Date
</th>



</tr>


</thead>




<tbody>



<?php


if($result->num_rows>0)

{


while($row=$result->fetch_assoc())

{


$grade=getGrade(
$row['marks_obtained'],
$row['max_marks']
);


$color=gradeColor(
$row['marks_obtained'],
$row['max_marks']
);



?>



<tr>


<td>


<strong>

<?php echo htmlspecialchars($row['assignment_title']); ?>

</strong>


</td>





<td>

<?php echo htmlspecialchars($row['course_title']); ?>

</td>





<td>

<?php echo htmlspecialchars($row['module_title']); ?>

</td>





<td>


<span class="badge bg-primary">


<?php echo $row['marks_obtained']; ?>


/


<?php echo $row['max_marks']; ?>


</span>


</td>





<td>


<span class="badge bg-<?php echo $color; ?>">


<?php echo $grade; ?>


</span>


</td>





<td>


<?php 


if(!empty($row['feedback']))
{

echo htmlspecialchars($row['feedback']);

}

else

{

echo "No Feedback";

}


?>


</td>





<td>


<span class="badge bg-success">


<i class="bi bi-check-circle"></i>


<?php echo htmlspecialchars($row['status']); ?>


</span>


</td>






<td>


<?php echo htmlspecialchars($row['created_at']); ?>


</td>




</tr>



<?php


}


}

else

{


?>



<tr>


<td colspan="8" class="text-center text-danger p-4">


<h5>


<i class="bi bi-exclamation-triangle"></i>


No Results Available


</h5>


<p>

Your assignments are not evaluated yet.

</p>


</td>


</tr>



<?php

}


?>



</tbody>



</table>



</div>






<a href="student_dashboard.php"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>


Back To Dashboard


</a>





</div>


</div>


</div>





</body>

</html>