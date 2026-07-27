<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


// Check login

if (!isset($_SESSION['user_name'])) {
    header("Location:index.php");
    exit();
}



$conn = new mysqli("localhost","root","","login");


if($conn->connect_error)
{
    die("Connection Failed : ".$conn->connect_error);
}



// Check Admin role

$user_name = $_SESSION['user_name'];


$roleQuery = $conn->prepare(
    "SELECT role FROM users WHERE user_name=?"
);


$roleQuery->bind_param("s",$user_name);

$roleQuery->execute();


$roleResult = $roleQuery->get_result();


$userRole = $roleResult->fetch_assoc();



if($userRole['role'] != "Admin")
{
    header("Location:student_dashboard.php");
    exit();
}




// Get Form Data

$course_title = $_POST['course_title'];

$course_category = $_POST['course_category'];

$course_level = $_POST['course_level'];

$course_description = $_POST['course_description'];

$duration = $_POST['duration'];

$prerequisites = $_POST['prerequisites'];

$learning_outcomes = $_POST['learning_outcomes'];

$course_status = $_POST['course_status'];




// Insert Course

$stmt = $conn->prepare(
"INSERT INTO courses
(
course_title,
course_category,
course_level,
course_description,
duration,
prerequisites,
learning_outcomes,
course_status
)

VALUES(?,?,?,?,?,?,?,?)"
);



$stmt->bind_param(
"ssssssss",
$course_title,
$course_category,
$course_level,
$course_description,
$duration,
$prerequisites,
$learning_outcomes,
$course_status
);



if($stmt->execute())
{
    header("Location: manage_courses.php");
    exit();
}

else
{
    echo "Error : ".$stmt->error;
}



$conn->close();


?>