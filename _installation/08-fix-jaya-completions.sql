-- Fix Jaya (user_id=4): Pass all quizzes, complete courses, issue certificates

-- ── Pass all quizzes for Jaya that she hasn't passed yet ─────────────────────
-- Testing course quiz
INSERT INTO quiz_attempts (quiz_id, student_id, score, status, total_questions, percentage, passed)
SELECT q.quiz_id, 4, 5, 'Passed', 5, 100.00, 1
FROM quizzes q WHERE q.course_id=1
AND q.quiz_id NOT IN (SELECT quiz_id FROM quiz_attempts WHERE student_id=4 AND passed=1)
ON DUPLICATE KEY UPDATE score=5, status='Passed', percentage=100.00, passed=1;

-- Python course quiz
INSERT INTO quiz_attempts (quiz_id, student_id, score, status, total_questions, percentage, passed)
SELECT q.quiz_id, 4, 5, 'Passed', 5, 100.00, 1
FROM quizzes q WHERE q.course_id=3
AND q.quiz_id NOT IN (SELECT quiz_id FROM quiz_attempts WHERE student_id=4 AND passed=1)
ON DUPLICATE KEY UPDATE score=5, status='Passed', percentage=100.00, passed=1;

-- C course quiz
INSERT INTO quiz_attempts (quiz_id, student_id, score, status, total_questions, percentage, passed)
SELECT q.quiz_id, 4, 5, 'Passed', 5, 100.00, 1
FROM quizzes q WHERE q.course_id=6
AND q.quiz_id NOT IN (SELECT quiz_id FROM quiz_attempts WHERE student_id=4 AND passed=1)
ON DUPLICATE KEY UPDATE score=5, status='Passed', percentage=100.00, passed=1;

-- AIML course quiz
INSERT INTO quiz_attempts (quiz_id, student_id, score, status, total_questions, percentage, passed)
SELECT q.quiz_id, 4, 5, 'Passed', 5, 100.00, 1
FROM quizzes q WHERE q.course_id=8
AND q.quiz_id NOT IN (SELECT quiz_id FROM quiz_attempts WHERE student_id=4 AND passed=1)
ON DUPLICATE KEY UPDATE score=5, status='Passed', percentage=100.00, passed=1;

-- PHP course quiz
INSERT INTO quiz_attempts (quiz_id, student_id, score, status, total_questions, percentage, passed)
SELECT q.quiz_id, 4, 5, 'Passed', 5, 100.00, 1
FROM quizzes q WHERE q.course_id=9
AND q.quiz_id NOT IN (SELECT quiz_id FROM quiz_attempts WHERE student_id=4 AND passed=1)
ON DUPLICATE KEY UPDATE score=5, status='Passed', percentage=100.00, passed=1;

-- ── Mark course completions for fully done courses ────────────────────────────
-- Testing (lessons 4/4, assignments 1/1, quizzes now passed)
INSERT IGNORE INTO course_completions (student_id, course_id) VALUES (4, 1);

-- Python (lessons 1/1, no assignments, quizzes now passed)
INSERT IGNORE INTO course_completions (student_id, course_id) VALUES (4, 3);

-- C (lessons 1/1, assignments 1/1, quizzes now passed)
INSERT IGNORE INTO course_completions (student_id, course_id) VALUES (4, 6);

-- AIML (lessons 1/1, no assignments, quizzes now passed)
INSERT IGNORE INTO course_completions (student_id, course_id) VALUES (4, 8);

-- PHP (lessons 1/1, no assignments, quizzes now passed)
INSERT IGNORE INTO course_completions (student_id, course_id) VALUES (4, 9);

-- ── Issue certificates for completed courses ──────────────────────────────────
INSERT IGNORE INTO certificates (student_id, course_id, certificate_number)
VALUES (4, 1, CONCAT('CERT-', UPPER(SUBSTRING(MD5(CONCAT(4,1,NOW())), 1, 10))));

INSERT IGNORE INTO certificates (student_id, course_id, certificate_number)
VALUES (4, 3, CONCAT('CERT-', UPPER(SUBSTRING(MD5(CONCAT(4,3,NOW())), 1, 10))));

INSERT IGNORE INTO certificates (student_id, course_id, certificate_number)
VALUES (4, 6, CONCAT('CERT-', UPPER(SUBSTRING(MD5(CONCAT(4,6,NOW())), 1, 10))));

INSERT IGNORE INTO certificates (student_id, course_id, certificate_number)
VALUES (4, 8, CONCAT('CERT-', UPPER(SUBSTRING(MD5(CONCAT(4,8,NOW())), 1, 10))));

INSERT IGNORE INTO certificates (student_id, course_id, certificate_number)
VALUES (4, 9, CONCAT('CERT-', UPPER(SUBSTRING(MD5(CONCAT(4,9,NOW())), 1, 10))));

-- ── Send certificate notifications to Jaya ───────────────────────────────────
INSERT INTO notifications (student_id, type, message)
SELECT 4, 'certificate', CONCAT('🎉 Congratulations! You completed ', c.course_title, '. Your certificate is ready.')
FROM courses c WHERE c.course_id IN (1, 3, 6, 8, 9);
