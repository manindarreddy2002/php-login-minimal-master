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







// GET FORM DATA


$quiz_id        = (int)($_POST['quiz_id'] ?? 0);

$question       = trim($_POST['question'] ?? '');

$option1        = trim($_POST['option1'] ?? '');

$option2        = trim($_POST['option2'] ?? '');

$option3        = trim($_POST['option3'] ?? '');

$option4        = trim($_POST['option4'] ?? '');

$correct_option = (int)($_POST['correct_option'] ?? 0);







// VALIDATION


if(

$quiz_id<=0 ||

$question=="" ||

$option1=="" ||

$option2=="" ||

$option3=="" ||

$option4=="" ||

$correct_option<1 ||

$correct_option>4

)

{

echo "

<script>

alert('Please fill all fields correctly');

history.back();

</script>

";

exit();

}







// CHECK QUIZ ACCESS FOR INSTRUCTOR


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








// INSERT QUESTION


$stmt=$conn->prepare("


INSERT INTO quiz_questions


(

quiz_id,

question,

option1,

option2,

option3,

option4,

correct_option

)


VALUES(?,?,?,?,?,?,?)


");





$stmt->bind_param(

"isssssi",

$quiz_id,

$question,

$option1,

$option2,

$option3,

$option4,

$correct_option

);







if($stmt->execute())

{


echo "

<script>

alert('Question Added Successfully');

window.location='manage_questions.php?quiz_id=$quiz_id';

</script>

";


}

else

{

echo "

<script>

alert('Question Insert Failed');

history.back();

</script>

";

}





$stmt->close();

$conn->close();


?>