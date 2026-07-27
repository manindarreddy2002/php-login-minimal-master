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



if(!isset($_GET['module_id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}



$module_id=(int)$_GET['module_id'];




// CHECK INSTRUCTOR ACCESS


$check=$conn->prepare("

SELECT cm.module_id

FROM course_modules cm

INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id

WHERE cm.module_id=?

AND ci.instructor_id=?

");



$check->bind_param("ii",$module_id,$instructor_id);

$check->execute();


$access=$check->get_result();



if($access->num_rows==0)
{
    die("Access Denied");
}






// MODULE DETAILS


$moduleQuery=$conn->prepare("

SELECT module_title,course_id

FROM course_modules

WHERE module_id=?

");



$moduleQuery->bind_param("i",$module_id);


$moduleQuery->execute();


$module=$moduleQuery->get_result()->fetch_assoc();








// GET CONTENT


$contentQuery=$conn->prepare("

SELECT *

FROM learning_content

WHERE module_id=?

ORDER BY display_order ASC

");



$contentQuery->bind_param("i",$module_id);


$contentQuery->execute();


$contents=$contentQuery->get_result();



?>



<!DOCTYPE html>

<html>

<head>


<title>Learning Content</title>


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

transition:.3s;

}



.card:hover{

transform:translateY(-5px);

}



.header{

background:linear-gradient(135deg,#0d6efd,#6610f2);

color:white;

padding:25px;

border-radius:18px 18px 0 0;

}



</style>



</head>




<body>



<div class="container mt-5">





<div class="d-flex justify-content-between align-items-center mb-4">


<h2>

<i class="bi bi-folder-fill"></i>

<?= htmlspecialchars($module['module_title']); ?>

</h2>



<a href="instructor_modules.php?course_id=<?= $module['course_id']; ?>"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back

</a>


</div>







<a href="add_learning_content.php?module_id=<?= $module_id; ?>"

class="btn btn-success mb-4">


<i class="bi bi-plus-circle"></i>

Add Learning Content


</a>






<div class="row">





<?php


if($contents->num_rows==0)

{


?>


<div class="alert alert-warning">

No learning content available.

</div>



<?php


}



while($item=$contents->fetch_assoc())

{


?>





<div class="col-md-4 mb-4">



<div class="card h-100">


<div class="card-body">





<h5>

<?= htmlspecialchars($item['title']); ?>

</h5>





<p>

<?= htmlspecialchars($item['description']); ?>

</p>





<span class="badge bg-primary">

<?= htmlspecialchars($item['content_type']); ?>

</span>





<br><br>





<?php

if($item['content_type']=="PDF" ||
$item['content_type']=="Document")

{

?>

<a href="<?= $item['file_path']; ?>"

target="_blank"

class="btn btn-success btn-sm">


<i class="bi bi-file-earmark"></i>

View File

</a>


<?php

}

?>






<?php

if($item['content_type']=="Image")

{

?>


<img src="<?= $item['file_path']; ?>"

class="img-fluid rounded mb-2">


<?php

}

?>







<?php

if($item['content_type']=="Video URL")

{

?>

<a href="<?= $item['video_url']; ?>"

target="_blank"

class="btn btn-danger btn-sm">


<i class="bi bi-play-circle"></i>

Watch Video

</a>


<?php

}

?>







<?php

if($item['content_type']=="External Link")

{

?>

<a href="<?= $item['external_link']; ?>"

target="_blank"

class="btn btn-info btn-sm">


<i class="bi bi-link"></i>

Open Link

</a>


<?php

}

?>





<hr>





<a href="edit_learning_content.php?id=<?= $item['content_id']; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil"></i>

Edit

</a>





<a href="delete_learning_content.php?id=<?= $item['content_id']; ?>"

onclick="return confirm('Delete this content?');"

class="btn btn-danger btn-sm">


<i class="bi bi-trash"></i>

Delete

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