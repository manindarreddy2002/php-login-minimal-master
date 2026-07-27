<?php

/**
 * tests/run_tests.php
 *
 * Lightweight integration test runner — no external framework required.
 * Run via CLI:  php tests/run_tests.php
 *
 * Requires a running MySQL instance with the `login` database and all
 * migrations (01–06) applied.
 */

require_once __DIR__ . '/../classes/Completion.php';
require_once __DIR__ . '/../classes/Certificate.php';
require_once __DIR__ . '/../classes/Notification.php';

// ── Test harness ──────────────────────────────────────────────────────────────

$passed = 0;
$failed = 0;

function assert_true(bool $condition, string $label): void
{
    global $passed, $failed;
    if ($condition) {
        echo "\033[32m  ✔ PASS\033[0m  $label\n";
        $passed++;
    } else {
        echo "\033[31m  ✘ FAIL\033[0m  $label\n";
        $failed++;
    }
}

function assert_equals($expected, $actual, string $label): void
{
    assert_true($expected === $actual, "$label (expected: $expected, got: $actual)");
}

// ── DB connection ─────────────────────────────────────────────────────────────

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error . "\n");
}

// ── Seed: ensure test student and course exist ────────────────────────────────

// Use a dedicated test student (id = 9999) — insert if missing
$conn->query("INSERT IGNORE INTO users (user_id, user_name, user_password_hash, user_email, role)
              VALUES (9999, 'test_student_lms', 'hash', 'test_lms@test.com', 'Student')");

// Use course_id = 1 (assumed to exist from seed data)
$test_student = 9999;
$test_course  = 1;

// Clean up previous test data
$conn->query("DELETE FROM course_completions WHERE student_id=$test_student");
$conn->query("DELETE FROM certificates       WHERE student_id=$test_student");
$conn->query("DELETE FROM notifications      WHERE student_id=$test_student");

// ── Completion Tests ──────────────────────────────────────────────────────────

echo "\n\033[1m── Completion Tests ──\033[0m\n";

$completion = new Completion($conn);

assert_true(!$completion->isCompleted($test_student, $test_course), "isCompleted() returns false before completion");

// Manually insert a completion record
$conn->query("INSERT INTO course_completions (student_id, course_id) VALUES ($test_student, $test_course)");
assert_true($completion->isCompleted($test_student, $test_course), "isCompleted() returns true after insert");

// checkAndComplete() should return false (already completed)
$result = $completion->checkAndComplete($test_student, $test_course);
assert_true($result === false, "checkAndComplete() returns false when already completed (no duplicate)");

// Verify only one record exists
$count = (int) $conn->query("SELECT COUNT(*) AS c FROM course_completions WHERE student_id=$test_student AND course_id=$test_course")->fetch_assoc()['c'];
assert_equals(1, $count, "No duplicate completion records");

// ── Certificate Tests ─────────────────────────────────────────────────────────

echo "\n\033[1m── Certificate Tests ──\033[0m\n";

$cert = new Certificate($conn);

// Issue a certificate
$cert_id = $cert->issue($test_student, $test_course);
assert_true($cert_id !== false && $cert_id > 0, "issue() returns a valid certificate_id");

// Prevent duplicate
$dup = $cert->issue($test_student, $test_course);
assert_true($dup === false, "issue() returns false on duplicate (no reissue flag)");

// getByStudentCourse
$row = $cert->getByStudentCourse($test_student, $test_course);
assert_true($row !== null, "getByStudentCourse() returns a row");
assert_true(str_starts_with($row['certificate_number'], 'CERT-'), "Certificate number has correct prefix");

// getById
$byId = $cert->getById($cert_id);
assert_true($byId !== null, "getById() returns a row");
assert_equals($test_student, (int) $byId['student_id'], "getById() returns correct student_id");

// getByStudent
$list = $cert->getByStudent($test_student);
assert_true(count($list) === 1, "getByStudent() returns exactly 1 certificate");

// Reissue
$new_id = $cert->issue($test_student, $test_course, true);
assert_true($new_id !== false && $new_id > 0, "Reissue returns a new certificate_id");
$count_certs = (int) $conn->query("SELECT COUNT(*) AS c FROM certificates WHERE student_id=$test_student AND course_id=$test_course")->fetch_assoc()['c'];
assert_equals(1, $count_certs, "Only one certificate exists after reissue");

// getAll with search
$all = $cert->getAll('test_student_lms');
assert_true(count($all) >= 1, "getAll() with search returns at least 1 result");

// ── Notification Tests ────────────────────────────────────────────────────────

echo "\n\033[1m── Notification Tests ──\033[0m\n";

$notif = new Notification($conn);

// send
$notif->send($test_student, "Test notification 1", 'general');
$notif->send($test_student, "Test notification 2", 'quiz');

$unread = $notif->countUnread($test_student);
assert_equals(2, $unread, "countUnread() returns 2 after 2 sends");

$list = $notif->getByStudent($test_student);
assert_true(count($list) >= 2, "getByStudent() returns at least 2 notifications");

// markRead
$first_id = (int) $list[count($list) - 1]['notification_id']; // oldest
$notif->markRead($first_id, $test_student);
assert_equals(1, $notif->countUnread($test_student), "countUnread() returns 1 after markRead()");

// markAllRead
$notif->markAllRead($test_student);
assert_equals(0, $notif->countUnread($test_student), "countUnread() returns 0 after markAllRead()");

// dispatch to all students — just verify no exception thrown
try {
    $notif->dispatch(0, "Broadcast test", 'all');
    assert_true(true, "dispatch() to all students runs without error");
} catch (Exception $e) {
    assert_true(false, "dispatch() threw exception: " . $e->getMessage());
}

// ── Cleanup ───────────────────────────────────────────────────────────────────

$conn->query("DELETE FROM course_completions WHERE student_id=$test_student");
$conn->query("DELETE FROM certificates       WHERE student_id=$test_student");
$conn->query("DELETE FROM notifications      WHERE student_id=$test_student");
$conn->query("DELETE FROM users              WHERE user_id=$test_student");

// ── Summary ───────────────────────────────────────────────────────────────────

echo "\n\033[1m── Results ──\033[0m\n";
echo "\033[32mPassed: $passed\033[0m  |  \033[31mFailed: $failed\033[0m\n\n";
exit($failed > 0 ? 1 : 0);
