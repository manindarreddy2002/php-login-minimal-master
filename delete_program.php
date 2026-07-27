<?php


$conn=new mysqli("localhost","root","","login");


if(isset($_GET['id']))
{

$id=$_GET['id'];


$conn->query(
"DELETE FROM programs WHERE program_id='$id'"
);


}


header("Location:manage_programs.php");


?>