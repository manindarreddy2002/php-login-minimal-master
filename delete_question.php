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







// CHECK INSTRUCTOR ACCESS


if($userRole['role']=="Instructor")
{


$access=$conn->prepare("


SELECT qq.question_id


FROM quiz_questions qq



INNER JOIN quizzes q


ON qq.quiz_id=q.quiz_id



INNER JOIN course_instructors ci


ON q.course_id=ci.course_id



WHERE qq.question_id=?


AND qq.quiz_id=?


AND ci.instructor_id=?


");



$access->bind_param(

"iii",

$question_id,

$quiz_id,

$user_id

);



$access->execute();



$result=$access->get_result();




if($result->num_rows==0)
{

die("Access Denied");

}


}







// DELETE QUESTION


$stmt=$conn->prepare("


DELETE FROM quiz_questions


WHERE question_id=?


AND quiz_id=?


");



$stmt->bind_param(

"ii",

$question_id,

$quiz_id

);





if($stmt->execute())
{


echo "

<script>

alert('Question Deleted Successfully');

window.location='manage_questions.php?quiz_id=$quiz_id';

</script>

";


}

else

{

echo "

<script>

alert('Delete Failed');

history.back();

</script>

";

}




$stmt->close();

$conn->close();


?>