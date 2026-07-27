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





if(!isset($_GET['id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}



$assignment_id=(int)$_GET['id'];







// CHECK INSTRUCTOR ACCESS


$check=$conn->prepare("


SELECT 

a.assignment_title,
a.module_id


FROM assignments a


INNER JOIN course_modules cm

ON a.module_id=cm.module_id


INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id



WHERE a.assignment_id=?

AND ci.instructor_id=?



");



$check->bind_param(

"ii",

$assignment_id,

$instructor_id

);



$check->execute();



$assignment=$check->get_result();




if($assignment->num_rows==0)
{
    die("Access Denied");
}



$assignment_data=$assignment->fetch_assoc();






// GET SUBMISSIONS


$stmt=$conn->prepare("


SELECT


assignment_submissions.*,


users.user_name,

users.user_email,


assignments.assignment_title



FROM assignment_submissions



INNER JOIN users


ON assignment_submissions.student_id=users.user_id



INNER JOIN assignments


ON assignment_submissions.assignment_id=assignments.assignment_id




WHERE assignment_submissions.assignment_id=?



ORDER BY submission_date DESC



");




$stmt->bind_param(

"i",

$assignment_id

);



$stmt->execute();



$result=$stmt->get_result();




?>



<!DOCTYPE html>

<html>


<head>


<title>Assignment Submissions</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">



<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



</head>



<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-primary text-white">


<h2>

<i class="bi bi-people-fill"></i>

Student Submissions

</h2>


<h5>

<?= htmlspecialchars($assignment_data['assignment_title']); ?>

</h5>


</div>






<div class="card-body">






<table class="table table-bordered table-striped">



<thead class="table-dark">


<tr>


<th>
Student
</th>


<th>
Email
</th>


<th>
File
</th>


<th>
Submitted Date
</th>


<th>
Status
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

<?= htmlspecialchars($row['user_name']); ?>

</td>




<td>

<?= htmlspecialchars($row['user_email']); ?>

</td>





<td>


<a href="<?= $row['submitted_file']; ?>"

target="_blank"

class="btn btn-success btn-sm">


<i class="bi bi-download"></i>

View File


</a>


</td>






<td>

<?= $row['submission_date']; ?>

</td>






<td>


<span class="badge bg-warning">


<?= $row['status']; ?>


</span>


</td>







<td>


<?= $row['marks'] ?? 'Not Graded'; ?>


</td>






<td>


<a href="grade_assignment.php?id=<?= $row['submission_id']; ?>"

class="btn btn-info btn-sm">


<i class="bi bi-check-circle"></i>

Grade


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


No Assignment Submissions Found


</td>


</tr>


<?php

}


?>



</tbody>


</table>






<a href="instructor_assignments.php?module_id=<?= $assignment_data['module_id']; ?>"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back


</a>





</div>


</div>


</div>


</body>


</html>