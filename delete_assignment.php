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





if(!isset($_GET['id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}



$assignment_id=(int)$_GET['id'];







// CHECK INSTRUCTOR ACCESS


$check=$conn->prepare("


SELECT a.module_id


FROM assignments a


INNER JOIN course_modules cm

ON a.module_id=cm.module_id


INNER JOIN course_instructors ci

ON cm.course_id=ci.course_id


WHERE a.assignment_id=?

AND ci.instructor_id=?


");



$check->bind_param(

"ii",

$assignment_id,

$instructor_id

);



$check->execute();



$result=$check->get_result();




if($result->num_rows==0)
{

die("Access Denied");

}



$data=$result->fetch_assoc();





$module_id=$data['module_id'];







// DELETE RELATED SUBMISSIONS FIRST
// (only if assignment_submissions table exists)


$deleteSubmission=$conn->prepare("

DELETE FROM assignment_submissions

WHERE assignment_id=?

");


$deleteSubmission->bind_param(
"i",
$assignment_id
);


$deleteSubmission->execute();








// DELETE ASSIGNMENT


$delete=$conn->prepare("


DELETE FROM assignments

WHERE assignment_id=?


");



$delete->bind_param(

"i",

$assignment_id

);






if($delete->execute())
{


header("Location:instructor_assignments.php?module_id=".$module_id);

exit();


}

else

{

echo "Delete Error : ".$delete->error;

}





$conn->close();


?>