<?php

/**
 * Class Completion
 * Handles automatic course-completion logic.
 * Checks lessons, assignments, and quizzes; marks completion once; prevents duplicates.
 */
class Completion
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    /**
     * Check all criteria and mark the course complete if met.
     * Called after any lesson/assignment/quiz status change.
     *
     * @param int $student_id
     * @param int $course_id
     * @return bool  true if newly completed, false otherwise
     */
    public function checkAndComplete(int $student_id, int $course_id): bool
    {
        // Already completed — prevent duplicate
        if ($this->isCompleted($student_id, $course_id)) {
            return false;
        }

        if (!$this->allLessonsDone($student_id, $course_id)) return false;
        if (!$this->allAssignmentsSubmitted($student_id, $course_id)) return false;
        if (!$this->allQuizzesPassed($student_id, $course_id)) return false;

        // Mark complete
        $stmt = $this->conn->prepare(
            "INSERT INTO course_completions (student_id, course_id) VALUES (?, ?)"
        );
        $stmt->bind_param("ii", $student_id, $course_id);
        $stmt->execute();

        return true;
    }

    /** Return true if the student has already completed this course */
    public function isCompleted(int $student_id, int $course_id): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT completion_id FROM course_completions WHERE student_id=? AND course_id=?"
        );
        $stmt->bind_param("ii", $student_id, $course_id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    // ── Private criteria checks ───────────────────────────────────────────────

    private function allLessonsDone(int $student_id, int $course_id): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total
             FROM learning_content lc
             INNER JOIN course_modules cm ON lc.module_id = cm.module_id
             WHERE cm.course_id = ?"
        );
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        if ($total === 0) return false;

        $stmt2 = $this->conn->prepare(
            "SELECT COUNT(*) AS done
             FROM lesson_completion lc2
             INNER JOIN learning_content lc ON lc2.content_id = lc.content_id
             INNER JOIN course_modules cm ON lc.module_id = cm.module_id
             WHERE cm.course_id = ? AND lc2.student_id = ?"
        );
        $stmt2->bind_param("ii", $course_id, $student_id);
        $stmt2->execute();
        $done = (int) $stmt2->get_result()->fetch_assoc()['done'];

        return $done >= $total;
    }

    private function allAssignmentsSubmitted(int $student_id, int $course_id): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total
             FROM assignments a
             INNER JOIN course_modules cm ON a.module_id = cm.module_id
             WHERE cm.course_id = ?"
        );
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        if ($total === 0) return true; // no assignments required

        $stmt2 = $this->conn->prepare(
            "SELECT COUNT(*) AS submitted
             FROM assignment_submissions asub
             INNER JOIN assignments a ON asub.assignment_id = a.assignment_id
             INNER JOIN course_modules cm ON a.module_id = cm.module_id
             WHERE cm.course_id = ? AND asub.student_id = ?"
        );
        $stmt2->bind_param("ii", $course_id, $student_id);
        $stmt2->execute();
        $submitted = (int) $stmt2->get_result()->fetch_assoc()['submitted'];

        return $submitted >= $total;
    }

    private function allQuizzesPassed(int $student_id, int $course_id): bool
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM quizzes WHERE course_id = ?"
        );
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_assoc()['total'];
        if ($total === 0) return true; // no quizzes required

        $stmt2 = $this->conn->prepare(
            "SELECT COUNT(*) AS passed
             FROM quiz_attempts qa
             INNER JOIN quizzes q ON qa.quiz_id = q.quiz_id
             WHERE q.course_id = ? AND qa.student_id = ? AND qa.passed = 1"
        );
        $stmt2->bind_param("ii", $course_id, $student_id);
        $stmt2->execute();
        $passed = (int) $stmt2->get_result()->fetch_assoc()['passed'];

        return $passed >= $total;
    }
}
