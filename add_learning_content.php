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




// CHECK INSTRUCTOR ACCESS

$check=$conn->prepare("

SELECT cm.module_id

FROM course_modules cm

INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id

WHERE cm.module_id=?

AND ci.instructor_id=?

");


if(!$check)
{
    die("SQL Error : ".$conn->error);
}



$check->bind_param("ii",$module_id,$instructor_id);

$check->execute();


$access=$check->get_result();



if($access->num_rows==0)
{
    die("Access Denied");
}





// MODULE DETAILS

$moduleQuery=$conn->prepare("

SELECT module_title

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







// SAVE CONTENT


if(isset($_POST['submit']))
{


$title=$_POST['title'];

$description=$_POST['description'];

$content_type=$_POST['content_type'];

$display_order=$_POST['display_order'];



$file_path="";

$video_url="";

$external_link="";





// FILE UPLOAD


if(
($content_type=="PDF" ||
$content_type=="Image" ||
$content_type=="Document")
&&
isset($_FILES['file'])
&&
$_FILES['file']['name']!=""
)

{


$upload_dir="uploads/learning_content/";



if(!is_dir($upload_dir))
{
    mkdir($upload_dir,0777,true);
}




$file_ext=strtolower(
pathinfo($_FILES['file']['name'],PATHINFO_EXTENSION)
);



$allowed=[
"pdf",
"jpg",
"jpeg",
"png",
"doc",
"docx"
];



if(!in_array($file_ext,$allowed))
{
    die("Invalid file type");
}





$file_name=time()."_".basename($_FILES['file']['name']);



$target=$upload_dir.$file_name;



if(move_uploaded_file($_FILES['file']['tmp_name'],$target))
{

$file_path=$target;

}



}







// VIDEO URL

if($content_type=="Video URL")
{

$video_url=$_POST['video_url'];

}







// EXTERNAL LINK

if($content_type=="External Link")
{

$external_link=$_POST['external_link'];

}








// INSERT DATABASE


$insert=$conn->prepare("

INSERT INTO learning_content

(
module_id,
title,
description,
content_type,
file_path,
video_url,
external_link,
display_order
)

VALUES(?,?,?,?,?,?,?,?)

");



if(!$insert)
{
    die("SQL Error : ".$conn->error);
}



$insert->bind_param(

"issssssi",

$module_id,
$title,
$description,
$content_type,
$file_path,
$video_url,
$external_link,
$display_order

);





if($insert->execute())
{

header("Location:learning_content.php?module_id=".$module_id);

exit();

}

else
{

echo "Error : ".$insert->error;

}



}



?>



<!DOCTYPE html>

<html>

<head>


<title>
Add Learning Content
</title>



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

}



.header{

background:linear-gradient(135deg,#198754,#20c997);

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

<i class="bi bi-plus-circle-fill"></i>

Add Learning Content

</h2>


<p>

Module :

<b>

<?= htmlspecialchars($module['module_title']); ?>

</b>

</p>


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
required>

</div>





<div class="mb-3">

<label class="fw-bold">

Description

</label>


<textarea name="description"
class="form-control"></textarea>


</div>





<div class="mb-3">


<label class="fw-bold">

Content Type

</label>


<select name="content_type"
id="content_type"
class="form-select"
onchange="showFields()">



<option value="PDF">PDF</option>

<option value="Video URL">Video URL</option>

<option value="Image">Image</option>

<option value="Document">Document</option>

<option value="External Link">External Link</option>


</select>


</div>







<div id="file_box" class="mb-3">


<label class="fw-bold">

Upload File

</label>


<input type="file"
name="file"
class="form-control">


</div>





<div id="video_box" class="mb-3" style="display:none;">


<label class="fw-bold">

Video URL

</label>


<input type="text"
name="video_url"
class="form-control">


</div>







<div id="link_box" class="mb-3" style="display:none;">


<label class="fw-bold">

External Link

</label>


<input type="text"
name="external_link"
class="form-control">


</div>






<div class="mb-3">


<label class="fw-bold">

Display Order

</label>


<input type="number"
name="display_order"
value="1"
class="form-control">


</div>






<button name="submit"
class="btn btn-success">


<i class="bi bi-save"></i>

Save Content


</button>



<a href="learning_content.php?module_id=<?= $module_id; ?>"
class="btn btn-secondary">


Back

</a>




</form>



</div>

</div>


</div>







<script>


function showFields()

{


let type=document.getElementById("content_type").value;


document.getElementById("file_box").style.display="none";

document.getElementById("video_box").style.display="none";

document.getElementById("link_box").style.display="none";




if(type=="PDF" || type=="Image" || type=="Document")
{

document.getElementById("file_box").style.display="block";

}


else if(type=="Video URL")
{

document.getElementById("video_box").style.display="block";

}


else if(type=="External Link")
{

document.getElementById("link_box").style.display="block";

}


}



</script>




</body>

</html>