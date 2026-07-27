<?php

/**
 * Class Notification
 * Handles notification creation, retrieval, and read-status management.
 */
class Notification
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    /**
     * Send a notification to a single student.
     *
     * @param int    $student_id
     * @param string $message
     * @param string $type  e.g. 'lesson','assignment','quiz','certificate','announcement'
     */
    public function send(int $student_id, string $message, string $type = 'general'): void
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO notifications (student_id, type, message) VALUES (?,?,?)"
        );
        $stmt->bind_param("iss", $student_id, $type, $message);
        $stmt->execute();
    }

    /**
     * Dispatch an announcement to all students or students in a specific course.
     *
     * @param int    $announcement_id
     * @param string $message
     * @param string $target_type  'all' | 'course'
     * @param int    $course_id    Required when target_type = 'course'
     */
    public function dispatch(int $announcement_id, string $message, string $target_type, int $course_id = 0): void
    {
        if ($target_type === 'course' && $course_id > 0) {
            $stmt = $this->conn->prepare(
                "SELECT student_id FROM enrollments WHERE course_id=?"
            );
            $stmt->bind_param("i", $course_id);
            $stmt->execute();
            $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            $students = $this->conn->query(
                "SELECT user_id AS student_id FROM users WHERE role='Student'"
            )->fetch_all(MYSQLI_ASSOC);
        }

        foreach ($students as $s) {
            $this->send((int) $s['student_id'], $message, 'announcement');
        }
    }

    /** Get all notifications for a student, newest first */
    public function getByStudent(int $student_id): array
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM notifications WHERE student_id=? ORDER BY created_at DESC"
        );
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /** Count unread notifications for a student */
    public function countUnread(int $student_id): int
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS cnt FROM notifications WHERE student_id=? AND is_read=0"
        );
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        return (int) $stmt->get_result()->fetch_assoc()['cnt'];
    }

    /** Mark a single notification as read (ownership check included) */
    public function markRead(int $notification_id, int $student_id): void
    {
        $stmt = $this->conn->prepare(
            "UPDATE notifications SET is_read=1 WHERE notification_id=? AND student_id=?"
        );
        $stmt->bind_param("ii", $notification_id, $student_id);
        $stmt->execute();
    }

    /** Mark all notifications as read for a student */
    public function markAllRead(int $student_id): void
    {
        $stmt = $this->conn->prepare(
            "UPDATE notifications SET is_read=1 WHERE student_id=?"
        );
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
    }
}
