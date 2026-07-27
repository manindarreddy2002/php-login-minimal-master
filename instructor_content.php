<?php

require_once("config/db.php");

session_start();


if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}


$instructor_id = $_SESSION['user_id'];



// Get instructor assigned courses

$sql = "

SELECT c.course_id, c.course_title

FROM courses c

INNER JOIN course_instructors ci

ON c.course_id = ci.course_id

WHERE ci.instructor_id = ?

GROUP BY c.course_id

ORDER BY c.course_title ASC

";


$stmt = $conn->prepare($sql);


if(!$stmt){

    die("SQL Error: " . $conn->error);

}


$stmt->bind_param("i", $instructor_id);


$stmt->execute();


$result = $stmt->get_result();



?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Instructor Content Management</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>


body{

    background:#f4f7fb;

}


.page-title{

    font-weight:700;

    color:#1d3557;

}


.course-card{

    border:none;

    border-radius:15px;

    transition:0.3s;

}


.course-card:hover{

    transform:translateY(-5px);

    box-shadow:0 10px 25px rgba(0,0,0,0.15);

}


.course-icon{

    font-size:40px;

    color:#0d6efd;

}



</style>


</head>



<body>


<div class="container mt-5">



<div class="d-flex justify-content-between align-items-center mb-4">


<h2 class="page-title">

<i class="bi bi-journal-bookmark-fill"></i>

Manage Learning Content

</h2>


<a href="instructor_dashboard.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Dashboard

</a>


</div>





<div class="row">



<?php


if($result->num_rows == 0)

{


?>


<div class="alert alert-warning">

<i class="bi bi-exclamation-triangle"></i>

No courses assigned to you.

</div>


<?php


}



while($course = $result->fetch_assoc())


{


?>



<div class="col-md-4 mb-4">



<div class="card course-card shadow h-100">


<div class="card-body text-center">



<div class="course-icon mb-3">

<i class="bi bi-book"></i>

</div>




<h4 class="card-title">

<?= htmlspecialchars($course['course_title']); ?>

</h4>



<p class="text-muted">

Course ID:

<?= $course['course_id']; ?>

</p>




<a href="instructor_modules.php?course_id=<?= $course['course_id']; ?>"


class="btn btn-primary w-100">


<i class="bi bi-folder2-open"></i>

Manage Content


</a>



</div>


</div>


</div>



<?php


}


?>



</div>



</div>



</body>

</html>