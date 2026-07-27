<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location:index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed"); }

require_once "classes/Completion.php";
require_once "classes/Certificate.php";
require_once "classes/Notification.php";

$student_id = (int) $_SESSION['user_id'];
$content_id = (int) ($_GET['content_id'] ?? 0);
if ($content_id <= 0) { header("Location:my_courses.php"); exit(); }

// Prevent duplicate completion
$check = $conn->prepare("SELECT id FROM lesson_completion WHERE student_id=? AND content_id=?");
$check->bind_param("ii", $student_id, $content_id);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    $ins = $conn->prepare("INSERT INTO lesson_completion (student_id, content_id, completed_at) VALUES (?,?,NOW())");
    $ins->bind_param("ii", $student_id, $content_id);
    $ins->execute();

    // Notify: new lesson completed
    $lcRow = $conn->query("SELECT lc.title, cm.course_id FROM learning_content lc INNER JOIN course_modules cm ON lc.module_id=cm.module_id WHERE lc.content_id=$content_id")->fetch_assoc();
    if ($lcRow) {
        $notif = new Notification($conn);
        $notif->send($student_id, "You completed the lesson: " . $lcRow['title'], 'lesson');

        // Check course completion
        $completion = new Completion($conn);
        if ($completion->checkAndComplete($student_id, (int) $lcRow['course_id'])) {
            $cert = new Certificate($conn);
            $cert->issue($student_id, (int) $lcRow['course_id']);
            $notif->send($student_id, "🎉 Congratulations! You completed the course. Your certificate is ready.", 'certificate');
        }
    }
}

header("Location:" . ($_SERVER['HTTP_REFERER'] ?? 'my_courses.php'));
exit();
