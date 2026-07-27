<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$student_id = $_SESSION['user_id'];
$course_id = $_GET['id'];

// Check if already enrolled
$check = $conn->query("SELECT * FROM enrollments
WHERE student_id='$student_id'
AND course_id='$course_id'");

if ($check->num_rows > 0) {

    echo "<script>
    alert('You are already enrolled in this course.');
    window.location='view_courses.php';
    </script>";

    exit();

}

// Insert enrollment
$sql = "INSERT INTO enrollments(student_id, course_id)
VALUES('$student_id','$course_id')";

if ($conn->query($sql)) {

    echo "<script>
    alert('Course enrolled successfully.');
    window.location='my_courses.php';
    </script>";

} else {

    echo "Error : " . $conn->error;

}

$conn->close();

?>