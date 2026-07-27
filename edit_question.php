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




// GET ROLE

$roleQuery=$conn->prepare("

SELECT role

FROM users

WHERE user_id=?

");


$roleQuery->bind_param(
"i",
$user_id
);


$roleQuery->execute();



$userRole=$roleQuery->get_result()->fetch_assoc();





if(
!$userRole ||
($userRole['role']!="Instructor" &&
$userRole['role']!="Admin")
)

{

header("Location:student_dashboard.php");

exit();

}






$question_id=(int)($_GET['id'] ?? 0);

$quiz_id=(int)($_GET['quiz_id'] ?? 0);



if($question_id<=0 || $quiz_id<=0)
{
    header("Location:instructor_quizzes.php");
    exit();
}







// CHECK QUIZ ACCESS


if($userRole['role']=="Instructor")
{


$access=$conn->prepare("


SELECT q.quiz_id


FROM quizzes q


INNER JOIN course_instructors ci


ON q.course_id=ci.course_id



WHERE q.quiz_id=?


AND ci.instructor_id=?


");



$access->bind_param(

"ii",

$quiz_id,

$user_id

);



$access->execute();



$accessResult=$access->get_result();



if($accessResult->num_rows==0)
{
    die("Access Denied");
}


}







// GET QUESTION


$qQuery=$conn->prepare("


SELECT *


FROM quiz_questions


WHERE question_id=?


AND quiz_id=?


");



$qQuery->bind_param(

"ii",

$question_id,

$quiz_id

);



$qQuery->execute();



$q=$qQuery->get_result()->fetch_assoc();





if(!$q)
{
    die("Question Not Found");
}



?>