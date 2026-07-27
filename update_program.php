<?php


$conn=new mysqli("localhost","root","","login");


$id=$_POST['program_id'];

$name=$_POST['program_name'];

$description=$_POST['program_description'];

$duration=$_POST['duration'];

$level=$_POST['level'];



$sql="
UPDATE programs SET

program_name='$name',

program_description='$description',

duration='$duration',

level='$level'

WHERE program_id='$id'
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