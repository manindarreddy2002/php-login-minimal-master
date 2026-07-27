<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_name'])) {
    header("Location:index.php");
    exit();
}


$conn = new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}


// Check Admin

$user_name = $_SESSION['user_name'];


$roleQuery = $conn->prepare(
    "SELECT role FROM users WHERE user_name=?"
);


$roleQuery->bind_param("s",$user_name);

$roleQuery->execute();


$roleResult = $roleQuery->get_result();


$userRole = $roleResult->fetch_assoc();



if($userRole['role'] != "Admin")
{
    header("Location:student_dashboard.php");
    exit();
}




$sql = "SELECT 
learning_content.*,
course_modules.module_title

FROM learning_content

JOIN course_modules

ON learning_content.module_id = course_modules.module_id

ORDER BY content_id ASC";


$result = $conn->query($sql);


?>


<!DOCTYPE html>
<html>

<head>

<title>Manage Learning Content</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>


<body class="bg-light">


<div class="container-fluid mt-5">


<div class="card shadow">


<div class="card-header bg-warning">


<h2>
Manage Learning Content
</h2>


</div>



<div class="card-body">



<a href="add_learning_content.php" 
class="btn btn-success mb-3">

+ Add Learning Content

</a>



<a href="admin_dashboard.php"
class="btn btn-secondary mb-3">

Back Dashboard

</a>




<div class="table-responsive">


<table class="table table-bordered table-striped">


<thead class="table-dark">


<tr>

<th>ID</th>

<th>Module</th>

<th>Title</th>

<th>Description</th>

<th>Type</th>

<th>Content</th>

<th>Order</th>

<th>Action</th>

</tr>


</thead>



<tbody>



<?php


if($result->num_rows > 0)

{


while($row=$result->fetch_assoc())

{


?>


<tr>


<td>
<?php echo $row['content_id']; ?>
</td>



<td>
<?php echo htmlspecialchars($row['module_title']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['title']); ?>
</td>



<td>
<?php echo htmlspecialchars($row['description']); ?>
</td>



<td>
<?php echo $row['content_type']; ?>
</td>




<td>


<?php


if($row['content_type']=="PDF")

{

?>


<a href="<?php echo $row['file_path']; ?>"
target="_blank"
class="btn btn-success btn-sm">

View PDF

</a>


<?php

}


elseif($row['content_type']=="Video URL")

{

?>


<a href="<?php echo $row['video_url']; ?>"
target="_blank"
class="btn btn-primary btn-sm">

Watch Video

</a>


<?php

}



elseif($row['content_type']=="External Link")

{

?>


<a href="<?php echo $row['external_link']; ?>"
target="_blank"
class="btn btn-info btn-sm">

Open Link

</a>


<?php

}


?>


</td>




<td>
<?php echo $row['display_order']; ?>
</td>



<td>


<a href="edit_learning_content.php?id=<?php echo $row['content_id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>



<a href="delete_learning_content.php?id=<?php echo $row['content_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this content?')">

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

<td colspan="8" class="text-center">

No Learning Content Found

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