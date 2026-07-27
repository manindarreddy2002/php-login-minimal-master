<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user_name'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed : " . $conn->connect_error); }

// Admin check
$roleQuery = $conn->prepare("SELECT role FROM users WHERE user_name=?");
$roleQuery->bind_param("s", $_SESSION['user_name']);
$roleQuery->execute();
$userRole = $roleQuery->get_result()->fetch_assoc();
if ($userRole['role'] != "Admin") { header("Location:student_dashboard.php"); exit(); }

$quiz_id = (int) ($_GET['id'] ?? 0);
if ($quiz_id <= 0) { header("Location:manage_quizzes.php"); exit(); }

$stmt = $conn->prepare("DELETE FROM quizzes WHERE quiz_id=?");
$stmt->bind_param("i", $quiz_id);

if ($stmt->execute()) {
    echo "<script>alert('Quiz deleted.');window.location='manage_quizzes.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
