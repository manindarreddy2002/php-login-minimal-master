<?php

$conn = new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed");
}


$id = $_GET['id'];


// delete record

$sql = "DELETE FROM learning_content 
WHERE content_id='$id'";


if($conn->query($sql))
{

    header("Location: manage_learning_content.php");

}
else
{

    echo $conn->error;

}


$conn->close();

?>