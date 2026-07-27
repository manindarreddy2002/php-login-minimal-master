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





// Get Data

$schedule_id       = $_POST['schedule_id'];

$program_id        = $_POST['program_id'];

$course_id         = $_POST['course_id'];

$module_id         = $_POST['module_id'];

$instructor_id     = $_POST['instructor_id'];

$class_title       = $_POST['class_title'];

$class_date        = $_POST['class_date'];

$start_time        = $_POST['start_time'];

$end_time          = $_POST['end_time'];

$meeting_platform  = $_POST['meeting_platform'];

$meeting_link      = $_POST['meeting_link'];

$description       = $_POST['description'];

$status            = $_POST['status'];







// Update Query


$stmt=$conn->prepare("

UPDATE class_schedules

SET

program_id=?,

course_id=?,

module_id=?,

instructor_id=?,

class_title=?,

class_date=?,

start_time=?,

end_time=?,

meeting_platform=?,

meeting_link=?,

description=?,

status=?


WHERE schedule_id=?

");




$stmt->bind_param(

"iiiissssssssi",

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

$description,

$status,

$schedule_id

);






if($stmt->execute())
{

echo "

<script>

alert('Schedule Updated Successfully');

window.location='manage_schedules.php';

</script>

";

}

else
{

echo "

<script>

alert('Update Failed');

history.back();

</script>

";


}





$stmt->close();

$conn->close();


?>