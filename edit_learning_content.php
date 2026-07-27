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



$conn = new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}



$instructor_id = $_SESSION['user_id'];



if(!isset($_GET['id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}


$content_id = (int)$_GET['id'];





// GET CONTENT + CHECK INSTRUCTOR ACCESS


$stmt = $conn->prepare("

SELECT lc.*

FROM learning_content lc

INNER JOIN course_modules cm

ON lc.module_id = cm.module_id

INNER JOIN course_instructors ci

ON cm.course_id = ci.course_id

WHERE lc.content_id = ?

AND ci.instructor_id = ?

");



$stmt->bind_param("ii",$content_id,$instructor_id);


$stmt->execute();


$result = $stmt->get_result();



if($result->num_rows==0)
{
    die("Access Denied");
}



$data = $result->fetch_assoc();







// UPDATE CONTENT


if(isset($_POST['update']))
{


$title = $_POST['title'];

$description = $_POST['description'];

$content_type = $_POST['content_type'];

$display_order = $_POST['display_order'];



$file_path = $data['file_path'];

$video_url = $_POST['video_url'];

$external_link = $_POST['external_link'];





// FILE UPDATE


if(isset($_FILES['file']) && $_FILES['file']['name']!="")
{


$upload_dir="uploads/learning_content/";



if(!is_dir($upload_dir))
{
    mkdir($upload_dir,0777,true);
}




$file_name=time()."_".basename($_FILES['file']['name']);



$target=$upload_dir.$file_name;



if(move_uploaded_file($_FILES['file']['tmp_name'],$target))
{

    $file_path=$target;

}


}







$update = $conn->prepare("


UPDATE learning_content SET


title=?,

description=?,

content_type=?,

file_path=?,

video_url=?,

external_link=?,

display_order=?


WHERE content_id=?


");



$update->bind_param(

"ssssssii",

$title,
$description,
$content_type,
$file_path,
$video_url,
$external_link,
$display_order,
$content_id

);




if($update->execute())
{

header("Location:learning_content.php?module_id=".$data['module_id']);

exit();

}

else
{

echo "Error : ".$update->error;

}


}



?>



<!DOCTYPE html>

<html>

<head>


<title>Edit Learning Content</title>



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



<style>


body{

background:#f4f7fc;

}


.card{

border-radius:18px;

border:none;

box-shadow:0 5px 15px rgba(0,0,0,.1);

}


.header{

background:linear-gradient(135deg,#0d6efd,#6610f2);

color:white;

padding:25px;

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

<i class="bi bi-pencil-square"></i>

Edit Learning Content

</h2>


</div>




<div class="card-body">


<form method="POST" enctype="multipart/form-data">





<div class="mb-3">


<label class="fw-bold">

Title

</label>


<input type="text"

name="title"

class="form-control"

value="<?= htmlspecialchars($data['title']); ?>"

required>


</div>





<div class="mb-3">


<label class="fw-bold">

Description

</label>


<textarea name="description"

class="form-control"

rows="4"><?= htmlspecialchars($data['description']); ?></textarea>


</div>





<div class="mb-3">


<label class="fw-bold">

Content Type

</label>


<select name="content_type"

class="form-select">



<option value="PDF"
<?= $data['content_type']=="PDF"?'selected':''; ?>>

PDF

</option>



<option value="Video URL"
<?= $data['content_type']=="Video URL"?'selected':''; ?>>

Video URL

</option>



<option value="Image"
<?= $data['content_type']=="Image"?'selected':''; ?>>

Image

</option>



<option value="Document"
<?= $data['content_type']=="Document"?'selected':''; ?>>

Document

</option>



<option value="External Link"
<?= $data['content_type']=="External Link"?'selected':''; ?>>

External Link

</option>



</select>


</div>







<div class="mb-3">


<label class="fw-bold">

Replace File

</label>


<input type="file"

name="file"

class="form-control">


</div>






<div class="mb-3">


<label class="fw-bold">

Video URL

</label>


<input type="text"

name="video_url"

class="form-control"

value="<?= htmlspecialchars($data['video_url']); ?>">


</div>






<div class="mb-3">


<label class="fw-bold">

External Link

</label>


<input type="text"

name="external_link"

class="form-control"

value="<?= htmlspecialchars($data['external_link']); ?>">


</div>






<div class="mb-3">


<label class="fw-bold">

Display Order

</label>


<input type="number"

name="display_order"

class="form-control"

value="<?= $data['display_order']; ?>">


</div>





<button name="update"

class="btn btn-success">


<i class="bi bi-save"></i>

Update Content


</button>



<a href="learning_content.php?module_id=<?= $data['module_id']; ?>"

class="btn btn-secondary">


Back


</a>




</form>


</div>


</div>


</div>


</body>

</html>