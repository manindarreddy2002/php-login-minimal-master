<?php

$conn = new mysqli("localhost","root","","login");

if($conn->connect_error)
{
    die("Connection Failed");
}

$course_id = $_POST['course_id'];
$module_title = $_POST['module_title'];
$module_description = $_POST['module_description'];
$module_order = $_POST['module_order'];

$sql = "INSERT INTO course_modules
(course_id,module_title,module_description,module_order)
VALUES
('$course_id','$module_title','$module_description','$module_order')";

if($conn->query($sql))
{
    header("Location: manage_modules.php?course_id=".$course_id);
}
else
{
    echo $conn->error;
}

$conn->close();

?>