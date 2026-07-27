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

$question_id    = (int) $_POST['question_id'];
$quiz_id        = (int) $_POST['quiz_id'];
$question       = trim($_POST['question']);
$option1        = trim($_POST['option1']);
$option2        = trim($_POST['option2']);
$option3        = trim($_POST['option3']);
$option4        = trim($_POST['option4']);
$correct_option = (int) $_POST['correct_option'];

if ($question_id <= 0 || $question === '' || $option1 === '' || $option2 === '' || $option3 === '' || $option4 === '' || $correct_option < 1 || $correct_option > 4) {
    echo "<script>alert('Please fill all fields correctly.');history.back();</script>";
    exit();
}

$stmt = $conn->prepare("UPDATE quiz_questions SET question=?, option1=?, option2=?, option3=?, option4=?, correct_option=? WHERE question_id=?");
$stmt->bind_param("sssssii", $question, $option1, $option2, $option3, $option4, $correct_option, $question_id);

if ($stmt->execute()) {
    echo "<script>alert('Question updated.');window.location='manage_questions.php?quiz_id=$quiz_id';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
