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
    die("Database Error : ".$conn->connect_error);
}



if(!isset($_GET['module_id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}



$module_id=(int)$_GET['module_id'];

$instructor_id=$_SESSION['user_id'];





// Get Course ID from Module

$moduleQuery=$conn->prepare("

SELECT course_id

FROM course_modules

WHERE module_id=?

");


$moduleQuery->bind_param("i",$module_id);

$moduleQuery->execute();


$moduleResult=$moduleQuery->get_result();



if($moduleResult->num_rows==0)
{
    die("Module Not Found");
}


$moduleData=$moduleResult->fetch_assoc();


$course_id=$moduleData['course_id'];







// Check instructor access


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







// Get Learning Content


$content=$conn->prepare("

SELECT *

FROM learning_content

WHERE module_id=?

ORDER BY display_order ASC

");


$content->bind_param("i",$module_id);


$content->execute();


$contentResult=$content->get_result();



?>



<!DOCTYPE html>

<html>

<head>


<title>
Learning Content
</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


</head>




<body class="bg-light">



<div class="container mt-5">



<div class="card shadow">



<div class="card-header bg-success text-white">


<h2>

<i class="bi bi-journal-text"></i>

Learning Content

</h2>


</div>






<div class="card-body">





<a href="add_learning_content.php?module_id=<?php echo $module_id; ?>"

class="btn btn-primary mb-3">


<i class="bi bi-plus-circle"></i>

Add Content


</a>








<table class="table table-bordered table-striped">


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
Action
</th>


</tr>


</thead>





<tbody>




<?php


if($contentResult->num_rows>0)

{


while($row=$contentResult->fetch_assoc())

{


?>



<tr>



<td>

<?php echo htmlspecialchars($row['title']); ?>

</td>





<td>


<span class="badge bg-info">


<?php echo htmlspecialchars($row['content_type']); ?>


</span>


</td>







<td>



<?php


if(!empty($row['file_path']))

{


?>


<a href="<?php echo htmlspecialchars($row['file_path']); ?>"

target="_blank"

class="btn btn-primary btn-sm">


<i class="bi bi-file-earmark"></i>

Open File


</a>


<?php

}


elseif(!empty($row['video_url']))

{


?>


<a href="<?php echo htmlspecialchars($row['video_url']); ?>"

target="_blank"

class="btn btn-danger btn-sm">


<i class="bi bi-play-circle"></i>

Watch Video


</a>


<?php

}


elseif(!empty($row['external_link']))

{


?>


<a href="<?php echo htmlspecialchars($row['external_link']); ?>"

target="_blank"

class="btn btn-secondary btn-sm">


<i class="bi bi-link"></i>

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



<a href="edit_learning_content.php?id=<?php echo $row['content_id']; ?>"

class="btn btn-warning btn-sm">


<i class="bi bi-pencil"></i>

Edit


</a>






<a href="delete_learning_content.php?id=<?php echo $row['content_id']; ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Delete this content?')">


<i class="bi bi-trash"></i>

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

<td colspan="4" class="text-center text-danger">

No Learning Content Added

</td>

</tr>



<?php

}


?>





</tbody>


</table>








<!-- Correct Back Button -->


<a href="instructor_course_details.php?id=<?php echo $course_id; ?>"

class="btn btn-secondary">


<i class="bi bi-arrow-left"></i>

Back To Course


</a>





</div>


</div>


</div>



</body>


</html>