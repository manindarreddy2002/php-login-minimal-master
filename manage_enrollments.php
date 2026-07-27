<?php

$conn = new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}

$sql = "SELECT
            enrollments.enrollment_id,
            users.user_name,
            users.user_email,
            courses.course_title,
            enrollments.enrolled_at
        FROM enrollments
        INNER JOIN users
            ON enrollments.student_id = users.user_id
        INNER JOIN courses
            ON enrollments.course_id = courses.course_id
        ORDER BY enrollments.enrolled_at DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Enrollments</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2>Manage Enrollments</h2>

<a href="admin_dashboard.php" class="btn btn-secondary mb-3">
Back
</a>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Student Name</th>

<th>Email</th>

<th>Course</th>

<th>Enrollment Date</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

while($row = $result->fetch_assoc())
{

?>

<tr>

<td><?php echo $row['enrollment_id']; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td><?php echo $row['user_email']; ?></td>

<td><?php echo $row['course_title']; ?></td>

<td><?php echo $row['enrolled_at']; ?></td>

<td>

<a href="delete_enrollment.php?id=<?php echo $row['enrollment_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Remove this enrollment?')">

Remove

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</body>

</html>