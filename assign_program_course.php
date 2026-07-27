<?php


$conn=new mysqli("localhost","root","","login");



$program_id=$_POST['program_id'];

$course_id=$_POST['course_id'];



$sql="
INSERT INTO program_courses

(program_id,course_id)

VALUES

('$program_id','$course_id')
";



if($conn->query($sql))
{

header("Location:manage_programs.php");

}

else

{

echo $conn->error;

}


?>