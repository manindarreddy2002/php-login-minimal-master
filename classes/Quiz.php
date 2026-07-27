<?php

/**
 * Class Quiz
 * Shared helper for quiz-related DB operations
 */
class Quiz
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    /** Check if a student has already attempted a quiz */
    public function hasAttempted($quiz_id, $student_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT attempt_id FROM quiz_attempts WHERE quiz_id=? AND student_id=?"
        );
        $stmt->bind_param("ii", $quiz_id, $student_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    /** Check if student is enrolled in the course that owns this quiz */
    public function isEnrolled($quiz_id, $student_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT e.enrollment_id
             FROM enrollments e
             INNER JOIN quizzes q ON e.course_id = q.course_id
             WHERE q.quiz_id=? AND e.student_id=?"
        );
        $stmt->bind_param("ii", $quiz_id, $student_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    /** Get all questions for a quiz */
    public function getQuestions($quiz_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM quiz_questions WHERE quiz_id=? ORDER BY question_id ASC"
        );
        $stmt->bind_param("i", $quiz_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    /** Get a single quiz with course/module info */
    public function getQuizWithDetails($quiz_id)
    {
        $stmt = $this->conn->prepare(
            "SELECT q.*, cm.module_title, c.course_title
             FROM quizzes q
             INNER JOIN course_modules cm ON q.module_id = cm.module_id
             INNER JOIN courses c ON q.course_id = c.course_id
             WHERE q.quiz_id=?"
        );
        $stmt->bind_param("i", $quiz_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
