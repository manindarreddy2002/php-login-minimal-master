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




// Get Form Data

$program_id       = $_POST['program_id'];
$course_id        = $_POST['course_id'];
$module_id        = $_POST['module_id'];
$instructor_id    = $_POST['instructor_id'];

$class_title      = $_POST['class_title'];

$class_date       = $_POST['class_date'];

$start_time       = $_POST['start_time'];

$end_time         = $_POST['end_time'];

$meeting_platform = $_POST['meeting_platform'];

$meeting_link     = $_POST['meeting_link'];

$description      = $_POST['description'];





// Validate

if(
empty($program_id) ||
empty($course_id) ||
empty($module_id) ||
empty($instructor_id) ||
empty($class_title) ||
empty($class_date) ||
empty($start_time) ||
empty($end_time) ||
empty($meeting_platform) ||
empty($meeting_link)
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

window.location='manage_schedules.php';

</script>

";

}

else
{

echo "

<script>

alert('Error Creating Schedule');

history.back();

</script>

";

}



$stmt->close();

$conn->close();


?>