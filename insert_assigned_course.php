<?php

if(session_status()==PHP_SESSION_NONE)
{
    session_start();
}


if(!isset($_SESSION['user_name']))
{
    header("Location:index.php");
    exit();
}


$conn=new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}



$instructor_id=$_POST['instructor_id'];

$course_id=$_POST['course_id'];





// Check duplicate

$check=$conn->prepare("
SELECT id 
FROM instructor_courses
WHERE instructor_id=? 
AND course_id=?
");


$check->bind_param("ii",$instructor_id,$course_id);

$check->execute();



if($check->get_result()->num_rows>0)
{

echo "<script>

alert('Course already assigned');

window.location='assign_course.php';

</script>";

exit();

}




// Insert


$stmt=$conn->prepare("
INSERT INTO instructor_courses
(instructor_id,course_id)
VALUES(?,?)
");


$stmt->bind_param("ii",$instructor_id,$course_id);


$stmt->execute();



echo "<script>

alert('Course Assigned Successfully');

window.location='view_assigned_courses.php';

</script>";

?>