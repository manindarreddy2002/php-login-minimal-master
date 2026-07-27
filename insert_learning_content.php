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




if(!isset($_GET['module_id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}



$module_id=(int)$_GET['module_id'];

$instructor_id=$_SESSION['user_id'];



/*
========================================
CHECK INSTRUCTOR MODULE ACCESS
========================================
*/


$check=$conn->prepare("

SELECT cm.module_id

FROM course_modules cm

INNER JOIN course_instructors ci

ON cm.course_id = ci.course_id

WHERE cm.module_id=?

AND ci.instructor_id=?

");



$check->bind_param("ii",$module_id,$instructor_id);


$check->execute();


$access=$check->get_result();



if($access->num_rows==0)
{

die("Access Denied. You cannot manage this module.");

}





/*
========================================
GET MODULE DETAILS
========================================
*/


$moduleQuery=$conn->prepare("

SELECT

module_title,

module_description,

course_id

FROM course_modules

WHERE module_id=?

");



$moduleQuery->bind_param("i",$module_id);


$moduleQuery->execute();



$module=$moduleQuery->get_result()->fetch_assoc();




if(!$module)
{

die("Module Not Found");

}







/*
========================================
GET LEARNING CONTENT
========================================
*/



$contentQuery=$conn->prepare("

SELECT *

FROM learning_content

WHERE module_id=?

ORDER BY display_order ASC

");



$contentQuery->bind_param("i",$module_id);



$contentQuery->execute();



$contentResult=$contentQuery->get_result();



?>



<!DOCTYPE html>

<html>

<head>


<title>
Manage Learning Content
</title>



<meta charset="UTF-8">


<meta name="viewport" content="width=device-width, initial-scale=1">



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">



<link rel="stylesheet"

href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

font-family:Arial,Helvetica,sans-serif;

}



.card{

border:none;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}



.header{

background:linear-gradient(135deg,#0d6efd,#6610f2);

color:white;

padding:30px;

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

<i class="bi bi-journal-text"></i>


Manage Learning Content

</h2>


<p class="mb-0">

Module :

<b>
<?php echo htmlspecialchars($module['module_title']); ?>
</b>

</p>


</div>



<div class="card-body">


<p class="text-muted">

<?php echo htmlspecialchars($module['module_description']); ?>

</p>


<hr>



<a href="add_learning_content.php?module_id=<?php echo $module_id; ?>"

class="btn btn-success mb-3">


<i class="bi bi-plus-circle-fill"></i>


Add Learning Content


</a>



<table class="table table-bordered table-hover">


<thead class="table-dark">


<tr>


<th>
Title
</th>


<th>
Type
</th>


<th>
File / Link
</th>


<th>
Order
</th>


<th>
Action
</th>


</tr>


</thead>



<tbody>
    <?php


if($contentResult->num_rows>0)

{


while($content=$contentResult->fetch_assoc())

{


?>



<tr>


<td>

<?php echo htmlspecialchars($content['title']); ?>

</td>




<td>

<span class="badge bg-info text-dark">

<?php echo htmlspecialchars($content['content_type']); ?>

</span>

</td>





<td>


<?php


if(!empty($content['file_path']))

{


?>


<a href="<?php echo htmlspecialchars($content['file_path']); ?>"

target="_blank"

class="btn btn-primary btn-sm">


<i class="bi bi-file-earmark"></i>

Open File


</a>


<?php

}



else if(!empty($content['video_url']))

{


?>


<a href="<?php echo htmlspecialchars($content['video_url']); ?>"

target="_blank"

class="btn btn-danger btn-sm">


<i class="bi bi-play-circle"></i>

Watch Video


</a>


<?php

}



else if(!empty($content['external_link']))

{


?>


<a href="<?php echo htmlspecialchars($content['external_link']); ?>"

target="_blank"

class="btn btn-secondary btn-sm">


<i class="bi bi-link-45deg"></i>

Open Link


</a>


<?php

}



else

{

echo "No File";

}



?>



</td>





<td>


<?php echo htmlspecialchars($content['display_order']); ?>


</td>





<td>


<a href="edit_learning_content.php?id=<?php echo $content['content_id']; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil-square"></i>

Edit


</a>





<a href="delete_learning_content.php?id=<?php echo $content['content_id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Are you sure you want to delete this content?');">


<i class="bi bi-trash-fill"></i>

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


<td colspan="5" class="text-center text-danger">


<i class="bi bi-exclamation-circle"></i>


No Learning Content Added Yet


</td>


</tr>


<?php


}


?>



</tbody>


</table>






<a href="instructor_course_details.php?id=<?php echo $module['course_id']; ?>"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>


Back To Course


</a>



</div>



</div>



</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>


</html>     