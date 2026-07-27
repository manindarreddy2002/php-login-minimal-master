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





$sql=$conn->prepare("


SELECT


q.*,


c.course_title,


cm.module_title



FROM quizzes q



INNER JOIN courses c

ON q.course_id=c.course_id



INNER JOIN course_modules cm

ON q.module_id=cm.module_id



INNER JOIN course_instructors ci

ON c.course_id=ci.course_id



WHERE ci.instructor_id=?



GROUP BY q.quiz_id



ORDER BY q.created_at DESC



");



$sql->bind_param(

"i",

$instructor_id

);



$sql->execute();



$result=$sql->get_result();



?>