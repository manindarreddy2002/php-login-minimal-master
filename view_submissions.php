<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}

if(!isset($_SESSION['user_name']))
{
    header("Location:index.php");
    exit();
}

$conn = new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}

$sql = "

SELECT

assignment_submissions.*,

users.user_name,

users.user_email,

assignments.assignment_title,

course_modules.module_title,

courses.course_title

FROM assignment_submissions

INNER JOIN users

ON assignment_submissions.student_id = users.user_id

INNER JOIN assignments

ON assignment_submissions.assignment_id = assignments.assignment_id

INNER JOIN course_modules

ON assignments.module_id = course_modules.module_id

INNER JOIN courses

ON course_modules.course_id = courses.course_id

ORDER BY assignment_submissions.submission_date DESC

";

$result = $conn->query($sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Assignment Submissions</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4">Assignment Submissions</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Student</th>

<th>Email</th>

<th>Course</th>

<th>Module</th>

<th>Assignment</th>

<th>Submission Date</th>

<th>Download</th>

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

<td><?php echo $row['user_name']; ?></td>

<td><?php echo $row['user_email']; ?></td>

<td><?php echo $row['course_title']; ?></td>

<td><?php echo $row['module_title']; ?></td>

<td><?php echo $row['assignment_title']; ?></td>

<td><?php echo $row['submission_date']; ?></td>

<td>

<a
href="<?php echo $row['submitted_file']; ?>"
class="btn btn-success btn-sm"
target="_blank">

Download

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

<td colspan="7" class="text-center">

No Assignment Submissions Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<a href="admin_dashboard.php" class="btn btn-secondary">

Back

</a>

</div>

</body>

</html>