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



// Check User Role

$roleQuery=$conn->prepare("
SELECT role 
FROM users 
WHERE user_id=?
");


$roleQuery->bind_param("i",$user_id);

$roleQuery->execute();


$userRole=$roleQuery->get_result()->fetch_assoc();



if(!$userRole || 
   ($userRole['role']!="Instructor" && $userRole['role']!="Admin"))
{

header("Location:student_dashboard.php");

exit();

}



$instructor_id=$user_id;




// Get Form Data

$course_id          =(int)($_POST['course_id'] ?? 0);
$module_id          =(int)($_POST['module_id'] ?? 0);
$quiz_title         =trim($_POST['quiz_title'] ?? '');
$quiz_description   =trim($_POST['quiz_description'] ?? '');
$pass_marks         =(int)($_POST['pass_marks'] ?? 0);
$passing_percentage =(int)($_POST['passing_percentage'] ?? 0);






// Validate Input


if(
$course_id<=0 ||
$module_id<=0 ||
$quiz_title=="" ||
$pass_marks<1 ||
$pass_marks>100 ||
$passing_percentage<1 ||
$passing_percentage>100
)
{

echo "

<script>

alert('Invalid Input');

history.back();

</script>

";

exit();

}







// Check Instructor Course Access


$check=$conn->prepare("

SELECT course_id

FROM course_instructors

WHERE course_id=?

AND instructor_id=?

");



$check->bind_param(
"ii",
$course_id,
$instructor_id
);



$check->execute();



$result=$check->get_result();




if($result->num_rows==0)
{

echo "

<script>

alert('Access Denied. This course is not assigned to you.');

history.back();

</script>

";


exit();

}







// Check Module Belongs To Course


$moduleCheck=$conn->prepare("

SELECT module_id

FROM course_modules

WHERE module_id=?

AND course_id=?

");



$moduleCheck->bind_param(
"ii",
$module_id,
$course_id
);



$moduleCheck->execute();



$moduleResult=$moduleCheck->get_result();



if($moduleResult->num_rows==0)
{

echo "

<script>

alert('Invalid Module Selected');

history.back();

</script>

";


exit();

}







// Insert Quiz


$stmt=$conn->prepare("

INSERT INTO quizzes

(
course_id,
module_id,
quiz_title,
quiz_description,
pass_marks,
passing_percentage
)

VALUES

(?,?,?,?,?,?)

");




$stmt->bind_param(

"iissii",

$course_id,
$module_id,
$quiz_title,
$quiz_description,
$pass_marks,
$passing_percentage

);






if($stmt->execute())

{


$new_id=$stmt->insert_id;



echo "

<script>

alert('Quiz Added Successfully');


window.location='manage_questions.php?quiz_id=$new_id';


</script>

";


}

else

{

echo "

<script>

alert('Quiz Insert Failed');

history.back();

</script>

";

}




$stmt->close();

$conn->close();


?>