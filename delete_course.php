<?php

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM courses WHERE course_id='$id'";

    if ($conn->query($sql)) {

        header("Location: manage_courses.php");
        exit();

    } else {

        echo "Error: " . $conn->error;

    }

} else {

    echo "Invalid Request";

}

$conn->close();

?>