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
    die("Database Connection Failed : ".$conn->connect_error);
}



$user_id=$_SESSION['user_id'];



// Check Admin / Instructor Role

$roleQuery=$conn->prepare("
SELECT role
FROM users
WHERE user_id=?
");


$roleQuery->bind_param("i",$user_id);

$roleQuery->execute();


$userRole=$roleQuery->get_result()->fetch_assoc();



if(
!$userRole ||
($userRole['role']!="Admin" && $userRole['role']!="Instructor")
)
{

header("Location:student_dashboard.php");

exit();

}





// Get Form Data


$program_id       =(int)($_POST['program_id'] ?? 0);

$course_id        =(int)($_POST['course_id'] ?? 0);

$module_id        =(int)($_POST['module_id'] ?? 0);

$class_title      =trim($_POST['class_title'] ?? '');

$instructor_id    =(int)($_POST['instructor_id'] ?? 0);

$class_date       =$_POST['class_date'] ?? '';

$start_time       =$_POST['start_time'] ?? '';

$end_time         =$_POST['end_time'] ?? '';

$meeting_platform =$_POST['meeting_platform'] ?? '';

$meeting_link     =trim($_POST['meeting_link'] ?? '');

$description      =trim($_POST['description'] ?? '');





// Validation


if(
$program_id<=0 ||
$course_id<=0 ||
$module_id<=0 ||
$instructor_id<=0 ||
$class_title=="" ||
$class_date=="" ||
$start_time=="" ||
$end_time=="" ||
$meeting_platform=="" ||
$meeting_link==""
)
{

echo "

<script>

alert('Please fill all required fields');

history.back();

</script>

";

exit();

}







// Check Course and Module Relation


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



if($moduleCheck->get_result()->num_rows==0)
{

echo "

<script>

alert('Selected module does not belong to course');

history.back();

</script>

";


exit();

}







// Insert Schedule


$stmt=$conn->prepare("

INSERT INTO class_schedules

(

program_id,

course_id,

module_id,

instructor_id,

class_title,

class_date,

start_time,

end_time,

meeting_platform,

meeting_link,

description

)

VALUES

(?,?,?,?,?,?,?,?,?,?,?)

");





$stmt->bind_param(

"iiiisssssss",

$program_id,

$course_id,

$module_id,

$instructor_id,

$class_title,

$class_date,

$start_time,

$end_time,

$meeting_platform,

$meeting_link,

$description

);







if($stmt->execute())
{


echo "

<script>

alert('Class Schedule Created Successfully');


window.location='manage_class_schedules.php';


</script>

";


}
else
{


echo "

<script>

alert('Schedule Creation Failed');

history.back();

</script>

";


}




$stmt->close();

$conn->close();


?>