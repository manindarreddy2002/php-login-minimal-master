<?php

$conn = new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed");
}

$id = $_GET['id'];

// Get course_id before deleting
$result = $conn->query("SELECT course_id FROM course_modules WHERE module_id='$id'");
$row = $result->fetch_assoc();

$course_id = $row['course_id'];

// Delete module
$conn->query("DELETE FROM course_modules WHERE module_id='$id'");

// Redirect back to module list
header("Location: manage_modules.php?course_id=".$course_id);
exit();

?>