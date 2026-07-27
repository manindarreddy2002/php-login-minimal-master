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







// GET CONTENT DETAILS AND CHECK ACCESS


$check = $conn->prepare("

SELECT lc.file_path,
       lc.module_id

FROM learning_content lc

INNER JOIN course_modules cm

ON lc.module_id = cm.module_id

INNER JOIN course_instructors ci

ON cm.course_id = ci.course_id

WHERE lc.content_id = ?

AND ci.instructor_id = ?

");



if(!$check)
{
    die("SQL Error : ".$conn->error);
}



$check->bind_param("ii",$content_id,$instructor_id);


$check->execute();


$result = $check->get_result();




if($result->num_rows==0)
{
    die("Access Denied");
}



$content = $result->fetch_assoc();







// DELETE FILE FROM FOLDER


if(!empty($content['file_path']) && file_exists($content['file_path']))
{

    unlink($content['file_path']);

}







// DELETE DATABASE RECORD


$delete = $conn->prepare("

DELETE FROM learning_content

WHERE content_id = ?

");



$delete->bind_param("i",$content_id);




if($delete->execute())
{

header("Location:learning_content.php?module_id=".$content['module_id']);

exit();

}

else
{

echo "Delete Error : ".$delete->error;

}



$conn->close();


?>