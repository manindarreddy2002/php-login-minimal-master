<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_name'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

$roleQuery = $conn->prepare("SELECT role FROM users WHERE user_name=?");
$roleQuery->bind_param("s", $_SESSION['user_name']);
$roleQuery->execute();
$userRole = $roleQuery->get_result()->fetch_assoc();
if ($userRole['role'] != "Admin") { header("Location:student_dashboard.php"); exit(); }

$quiz_id          = (int) $_POST['quiz_id'];
$course_id        = (int) $_POST['course_id'];
$module_id        = (int) $_POST['module_id'];
$quiz_title       = trim($_POST['quiz_title']);
$quiz_description = trim($_POST['quiz_description']);
$pass_marks       = (int) $_POST['pass_marks'];

if ($quiz_id <= 0 || $course_id <= 0 || $module_id <= 0 || $quiz_title === '' || $pass_marks < 1 || $pass_marks > 100) {
    echo "<script>alert('Invalid input.');history.back();</script>";
    exit();
}

$stmt = $conn->prepare("UPDATE quizzes SET course_id=?, module_id=?, quiz_title=?, quiz_description=?, pass_marks=?, passing_percentage=? WHERE quiz_id=?");
$stmt->bind_param("iissiii", $course_id, $module_id, $quiz_title, $quiz_description, $pass_marks, $pass_marks, $quiz_id);

if ($stmt->execute()) {
    echo "<script>alert('Quiz updated successfully.');window.location='manage_quizzes.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
