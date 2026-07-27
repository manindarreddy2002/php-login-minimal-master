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



$user_id=$_SESSION['user_id'];





// CHECK ROLE

$role=$conn->prepare("

SELECT role

FROM users

WHERE user_id=?

");



$role->bind_param(
"i",
$user_id
);



$role->execute();



$userRole=$role->get_result()->fetch_assoc();





if(
!$userRole ||
($userRole['role']!="Instructor" &&
$userRole['role']!="Admin")
)

{

header("Location:student_dashboard.php");

exit();

}





if(!isset($_GET['quiz_id']))
{
    header("Location:instructor_quizzes.php");
    exit();
}



$quiz_id=(int)$_GET['quiz_id'];





// CHECK QUIZ ACCESS


$quizQuery=$conn->prepare("


SELECT


q.quiz_title,


q.course_id,


q.module_id,


c.course_title,


cm.module_title



FROM quizzes q



INNER JOIN courses c

ON q.course_id=c.course_id



INNER JOIN course_modules cm

ON q.module_id=cm.module_id



INNER JOIN course_instructors ci

ON c.course_id=ci.course_id



WHERE q.quiz_id=?

AND ci.instructor_id=?



");




$quizQuery->bind_param(

"ii",

$quiz_id,

$user_id

);



$quizQuery->execute();



$quizResult=$quizQuery->get_result();



if($quizResult->num_rows==0)
{
    die("Access Denied");
}



$quiz=$quizResult->fetch_assoc();






// GET QUESTIONS


$questions=$conn->prepare("


SELECT *


FROM quiz_questions


WHERE quiz_id=?


ORDER BY question_id DESC



");



$questions->bind_param(

"i",

$quiz_id

);



$questions->execute();



$result=$questions->get_result();



?>