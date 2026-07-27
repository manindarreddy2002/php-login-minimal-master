<?php

$conn=new mysqli("localhost","root","","login");

if($conn->connect_error)
{
die("Connection Failed");
}

$id=$_GET['id'];

$conn->query("DELETE FROM assignments WHERE assignment_id='$id'");

header("Location:manage_assignments.php");

exit();

?>