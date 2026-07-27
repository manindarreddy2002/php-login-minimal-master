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
    die("Database Connection Failed : ".$conn->connect_error);
}



$instructor_id=$_SESSION['user_id'];





$sql=$conn->prepare("

SELECT

assignment_submissions.submission_id,

assignment_submissions.submitted_file,

assignment_submissions.submission_date,

assignment_submissions.status,


assignments.assignment_title,


course_modules.module_title,


courses.course_title,


users.user_name,


assignment_marks.marks_obtained



FROM assignment_submissions



INNER JOIN assignments

ON assignment_submissions.assignment_id=assignments.assignment_id



INNER JOIN course_modules

ON assignments.module_id=course_modules.module_id



INNER JOIN courses

ON course_modules.course_id=courses.course_id



INNER JOIN course_instructors

ON courses.course_id=course_instructors.course_id



INNER JOIN users

ON assignment_submissions.student_id=users.user_id



LEFT JOIN assignment_marks

ON assignment_submissions.submission_id=assignment_marks.submission_id



WHERE course_instructors.instructor_id=?



ORDER BY assignment_submissions.submission_date DESC



");



$sql->bind_param("i",$instructor_id);


$sql->execute();


$result=$sql->get_result();



?>



<!DOCTYPE html>

<html>

<head>

<title>
Assignment Submissions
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

<i class="bi bi-file-earmark-check"></i>

Assignment Submissions

</h2>


</div>





<div class="card-body">





<table class="table table-bordered table-striped">



<thead class="table-dark">


<tr>


<th>
Student
</th>


<th>
Course
</th>


<th>
Module
</th>


<th>
Assignment
</th>


<th>
File
</th>


<th>
Submitted Date
</th>


<th>
Marks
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

<?php echo htmlspecialchars($row['user_name']); ?>

</td>





<td>

<?php echo htmlspecialchars($row['course_title']); ?>

</td>





<td>

<?php echo htmlspecialchars($row['module_title']); ?>

</td>





<td>

<?php echo htmlspecialchars($row['assignment_title']); ?>

</td>






<td>


<a href="<?php echo htmlspecialchars($row['submitted_file']); ?>"

target="_blank"

class="btn btn-success btn-sm">


<i class="bi bi-download"></i>

Open File


</a>


</td>







<td>

<?php echo htmlspecialchars($row['submission_date']); ?>

</td>







<td>


<?php


if($row['marks_obtained']!==NULL)

{


?>


<span class="badge bg-success">


<?php echo $row['marks_obtained']; ?>

Marks


</span>



<?php


}

else

{


?>


<span class="badge bg-danger">


Not Checked


</span>



<?php

}


?>


</td>








<td>


<a href="evaluate_assignment.php?id=<?php echo $row['submission_id']; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil-square"></i>

Evaluate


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

<td colspan="8" class="text-center text-danger">


No Submissions Found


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