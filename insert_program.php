<?php


$conn=new mysqli(
"localhost",
"root",
"",
"login"
);



$name=$_POST['program_name'];

$description=$_POST['program_description'];

$duration=$_POST['duration'];

$level=$_POST['level'];



$sql="INSERT INTO programs

(program_name,program_description,duration,level)

VALUES

('$name','$description','$duration','$level')";



if($conn->query($sql))
{

header("Location:manage_programs.php");

}

else

{

echo $conn->error;

}


?>