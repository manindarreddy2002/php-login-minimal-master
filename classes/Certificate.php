<?php

/**
 * Class Certificate
 * Handles certificate generation, retrieval, and reissue.
 * Table columns confirmed: certificate_id, student_id, course_id,
 *                          certificate_number, issued_at, certificate_date
 */
class Certificate
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    /**
     * Issue a certificate for a student/course pair.
     * Prevents duplicates unless $reissue = true.
     *
     * @param int  $student_id
     * @param int  $course_id
     * @param bool $reissue  Delete existing and reissue
     * @return int|false  certificate_id on success, false on duplicate
     */
    public function issue(int $student_id, int $course_id, bool $reissue = false)
    {
        $existing = $this->getByStudentCourse($student_id, $course_id);

        if ($existing) {
            if (!$reissue) return false;
            $del = $this->conn->prepare(
                "DELETE FROM certificates WHERE student_id=? AND course_id=?"
            );
            $del->bind_param("ii", $student_id, $course_id);
            $del->execute();
        }

        $cert_number = $this->generateNumber($student_id, $course_id);
        $stmt = $this->conn->prepare(
            "INSERT INTO certificates (student_id, course_id, certificate_number) VALUES (?,?,?)"
        );
        $stmt->bind_param("iis", $student_id, $course_id, $cert_number);
        $stmt->execute();
        return $this->conn->insert_id;
    }

    /** Get certificate by student + course */
    public function getByStudentCourse(int $student_id, int $course_id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT cert.certificate_id, cert.student_id, cert.course_id,
                    cert.certificate_number, cert.issued_at,
                    u.user_name, c.course_title
             FROM certificates cert
             INNER JOIN users u ON cert.student_id = u.user_id
             INNER JOIN courses c ON cert.course_id = c.course_id
             WHERE cert.student_id=? AND cert.course_id=?"
        );
        $stmt->bind_param("ii", $student_id, $course_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    /** Get certificate by ID */
    public function getById(int $certificate_id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT cert.certificate_id, cert.student_id, cert.course_id,
                    cert.certificate_number, cert.issued_at,
                    u.user_name, c.course_title
             FROM certificates cert
             INNER JOIN users u ON cert.student_id = u.user_id
             INNER JOIN courses c ON cert.course_id = c.course_id
             WHERE cert.certificate_id=?"
        );
        $stmt->bind_param("i", $certificate_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    /** Get all certificates for a student */
    public function getByStudent(int $student_id): array
    {
        $stmt = $this->conn->prepare(
            "SELECT cert.certificate_id, cert.student_id, cert.course_id,
                    cert.certificate_number, cert.issued_at, c.course_title
             FROM certificates cert
             INNER JOIN courses c ON cert.course_id = c.course_id
             WHERE cert.student_id=?
             ORDER BY cert.issued_at DESC"
        );
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /** Get all certificates (admin), with optional search */
    public function getAll(string $search = ''): array
    {
        $sql = "SELECT cert.certificate_id, cert.student_id, cert.course_id,
                       cert.certificate_number, cert.issued_at,
                       u.user_name, c.course_title
                FROM certificates cert
                INNER JOIN users u ON cert.student_id = u.user_id
                INNER JOIN courses c ON cert.course_id = c.course_id";

        if ($search !== '') {
            $s    = '%' . $this->conn->real_escape_string($search) . '%';
            $sql .= " WHERE u.user_name LIKE '$s' OR c.course_title LIKE '$s'";
        }
        $sql .= " ORDER BY cert.issued_at DESC";

        $result = $this->conn->query($sql);
        if (!$result) {
            return [];
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Generate a unique certificate number */
    private function generateNumber(int $student_id, int $course_id): string
    {
        return 'CERT-' . strtoupper(substr(md5($student_id . $course_id . time()), 0, 10));
    }
}
