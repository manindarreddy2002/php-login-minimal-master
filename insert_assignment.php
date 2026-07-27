<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_name'])) {
    header("Location:index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed : " . $conn->connect_error);
}

// Get Form Data

$module_id = $_POST['module_id'];
$assignment_title = $_POST['assignment_title'];
$assignment_description = $_POST['assignment_description'];
$due_date = $_POST['due_date'];
$max_marks = $_POST['max_marks'];
$allowed_file_types = $_POST['allowed_file_types'];
$max_file_size = $_POST['max_file_size'];

// Insert Assignment

$stmt = $conn->prepare("
INSERT INTO assignments
(
module_id,
assignment_title,
assignment_description,
due_date,
max_marks,
allowed_file_types,
max_file_size
)
VALUES
(?,?,?,?,?,?,?)
");

$stmt->bind_param(
"isssisi",
$module_id,
$assignment_title,
$assignment_description,
$due_date,
$max_marks,
$allowed_file_types,
$max_file_size
);

if($stmt->execute())
{
    echo "
    <script>
    alert('Assignment Added Successfully');
    window.location='manage_assignments.php';
    </script>";
}
else
{
    echo "Error : " . $stmt->error;
}

$stmt->close();
$conn->close();

?>