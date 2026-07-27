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





if(!isset($_POST['assignment_id']))
{
    header("Location:instructor_dashboard.php");
    exit();
}





$assignment_id=(int)$_POST['assignment_id'];

$module_id=(int)$_POST['module_id'];

$title=$_POST['assignment_title'];

$description=$_POST['assignment_description'];

$due_date=$_POST['due_date'];

$marks=(int)$_POST['max_marks'];

$file_types=$_POST['allowed_file_types'];

$file_size=(int)$_POST['max_file_size'];






// CHECK INSTRUCTOR ACCESS


$check=$conn->prepare("


SELECT a.assignment_id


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







// VALIDATION


if($marks<=0)
{

die("Invalid Marks");

}



if(strtotime($due_date)<strtotime(date("Y-m-d")))
{

die("Due date cannot be in the past");

}








// UPDATE


$stmt=$conn->prepare("


UPDATE assignments

SET

module_id=?,

assignment_title=?,

assignment_description=?,

due_date=?,

max_marks=?,

allowed_file_types=?,

max_file_size=?


WHERE assignment_id=?


");




if(!$stmt)
{
    die("SQL Error : ".$conn->error);
}




$stmt->bind_param(

"isssissi",

$module_id,

$title,

$description,

$due_date,

$marks,

$file_types,

$file_size,

$assignment_id

);






if($stmt->execute())
{


echo "

<script>

alert('Assignment Updated Successfully');

window.location='instructor_assignments.php?module_id=$module_id';

</script>

";


}

else

{

echo "Update Error : ".$stmt->error;

}




$conn->close();


?>