<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed : " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Student';

// Prepared Statement for Secure Fetching
$sql = "SELECT 
            assignments.*, 
            course_modules.module_title, 
            courses.course_title 
        FROM enrollments 
        INNER JOIN courses 
            ON enrollments.course_id = courses.course_id 
        INNER JOIN course_modules 
            ON courses.course_id = course_modules.course_id 
        INNER JOIN assignments 
            ON course_modules.module_id = assignments.module_id 
        WHERE enrollments.student_id = ? 
        ORDER BY assignments.due_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$statusStmt = $conn->prepare("SELECT status FROM assignment_submissions WHERE assignment_id = ? AND student_id = ?");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Assignments | LMS</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Direct Embedded Styles for Guaranteed Application Rendering -->
    <style>
        body {
            background-color: #f1f5f9 !important;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
            color: #0f172a !important;
        }

        .navbar-custom {
            background-color: #0f172a !important;
            border-bottom: 1px solid #1e293b !important;
        }

        .app-hero-card {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4338ca 100%) !important;
            color: #ffffff !important;
            border-radius: 16px !important;
            padding: 28px 32px !important;
            box-shadow: 0 10px 20px rgba(67, 56, 202, 0.2) !important;
        }

        .assignment-card {
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
            background: #ffffff !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease !important;
            overflow: hidden !important;
        }

        .assignment-card:hover {
            transform: translateY(-4px) !important;
            box-shadow: 0 12px 20px rgba(15, 23, 42, 0.08) !important;
        }

        .card-header-course {
            background-color: #f8fafc !important;
            border-bottom: 1px solid #f1f5f9 !important;
            padding: 12px 18px !important;
        }

        .info-pill {
            background: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 8px !important;
            padding: 8px 12px !important;
        }

        .filter-btn.active {
            background-color: #4338ca !important;
            color: #ffffff !important;
            border-color: #4338ca !important;
        }
    </style>
</head>

<body>

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-2.5 shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="student_dashboard.php">
                <i class="bi bi-mortarboard-fill text-primary fs-4"></i>
                <span>EduPortal</span>
            </a>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <div class="d-flex align-items-center text-light gap-2 pe-3 border-end border-secondary">
                    <i class="bi bi-person-circle fs-5 text-secondary"></i>
                    <span class="fw-medium small"><?php echo htmlspecialchars($user_name); ?></span>
                </div>
                <a href="logout.php" class="btn btn-outline-light btn-sm px-3 rounded-2">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Workspace -->
    <div class="container-fluid px-4 my-4">

        <!-- Header Actions -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small text-muted">
                    <li class="breadcrumb-item"><a href="student_dashboard.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Assignments</li>
                </ol>
            </nav>
            <a href="student_dashboard.php" class="btn btn-outline-secondary btn-sm rounded-2 d-inline-flex align-items-center gap-1.5">
                <i class="bi bi-arrow-left"></i> Dashboard
            </a>
        </div>

        <!-- Banner -->
        <div class="app-hero-card mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-white bg-opacity-20 text-white px-3 py-1.5 rounded-pill mb-2 fw-normal">
                        <i class="bi bi-calendar2-check me-1"></i> Coursework Overview
                    </span>
                    <h2 class="fw-bold text-white mb-1">My Assignments</h2>
                    <p class="text-white-50 mb-0">Track due dates, upload files, and review module status.</p>
                </div>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="btn-group shadow-sm" role="group">
                <button type="button" class="btn btn-outline-secondary filter-btn active px-3 py-1.5 small" data-filter="all">All Tasks</button>
                <button type="button" class="btn btn-outline-secondary filter-btn px-3 py-1.5 small" data-filter="pending">Pending</button>
                <button type="button" class="btn btn-outline-secondary filter-btn px-3 py-1.5 small" data-filter="submitted">Submitted</button>
            </div>
        </div>

        <!-- Grid -->
        <div class="row g-4" id="assignmentGrid">
            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $aid = $row['assignment_id'];

                    $statusStmt->bind_param("ii", $aid, $user_id);
                    $statusStmt->execute();
                    $statusResult = $statusStmt->get_result();

                    $status = "Not Submitted";
                    if ($statusResult->num_rows > 0) {
                        $statusRow = $statusResult->fetch_assoc();
                        $status = $statusRow['status'];
                    }

                    $dueDate = strtotime($row['due_date']);
                    $today = strtotime(date("Y-m-d"));
                    $isOverdue = ($dueDate < $today) && ($status !== "Submitted");
                    $filterCategory = ($status === "Submitted") ? "submitted" : "pending";
            ?>

                    <div class="col-12 col-md-6 col-xl-4 assignment-item" data-status="<?php echo $filterCategory; ?>">
                        <div class="card assignment-card h-100 shadow-sm">
                            <div class="card-header-course d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-2 px-2.5 py-1 fw-medium small">
                                    <i class="bi bi-journal-bookmark me-1"></i> <?php echo htmlspecialchars($row['course_title']); ?>
                                </span>

                                <?php if ($status === "Submitted"): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1">
                                        <i class="bi bi-check-circle-fill me-1"></i> Submitted
                                    </span>
                                <?php elseif ($isOverdue): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Overdue
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1">
                                        <i class="bi bi-clock me-1"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="card-body p-4 d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="fw-bold text-dark mb-3">
                                        <?php echo htmlspecialchars($row['assignment_title']); ?>
                                    </h5>

                                    <div class="d-flex align-items-center gap-2 text-muted small mb-3">
                                        <i class="bi bi-folder2-open text-warning fs-6"></i>
                                        <span class="fw-medium text-dark"><?php echo htmlspecialchars($row['module_title']); ?></span>
                                    </div>

                                    <div class="row g-2 mb-3">
                                        <div class="col-6">
                                            <div class="info-pill">
                                                <span class="text-uppercase text-muted d-block fw-semibold mb-1" style="font-size: 0.68rem;">Due Date</span>
                                                <span class="fw-semibold small <?php echo $isOverdue ? 'text-danger' : 'text-dark'; ?>">
                                                    <i class="bi bi-calendar3 me-1"></i> <?php echo date("M d, Y", strtotime($row['due_date'])); ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="info-pill">
                                                <span class="text-uppercase text-muted d-block fw-semibold mb-1" style="font-size: 0.68rem;">Max Score</span>
                                                <span class="fw-semibold small text-dark">
                                                    <i class="bi bi-award me-1 text-success"></i> <?php echo htmlspecialchars($row['max_marks']); ?> Pts
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-2">
                                    <?php if ($status === "Submitted"): ?>
                                        <a href="assignment_details.php?id=<?php echo $row['assignment_id']; ?>" class="btn btn-light border text-secondary w-100 py-2 rounded-2 fw-medium">
                                            <i class="bi bi-eye me-1"></i> View Details
                                        </a>
                                    <?php else: ?>
                                        <a href="assignment_details.php?id=<?php echo $row['assignment_id']; ?>" class="btn btn-primary w-100 py-2 rounded-2 fw-medium">
                                            <i class="bi bi-upload me-1"></i> Submit Assignment
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php
                }
            } else {
                ?>
                <div class="col-12">
                    <div class="card card-body text-center p-5 border-0 shadow-sm rounded-4">
                        <i class="bi bi-journal-x display-3 text-secondary opacity-50 mb-3"></i>
                        <h4 class="fw-bold text-dark">No Assignments Found</h4>
                        <p class="text-muted mb-0">You currently have no assignments linked to your active enrollments.</p>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Client-Side Filter Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const filterButtons = document.querySelectorAll(".filter-btn");
            const assignmentItems = document.querySelectorAll(".assignment-item");

            filterButtons.forEach(button => {
                button.addEventListener("click", function () {
                    filterButtons.forEach(btn => btn.classList.remove("active"));
                    this.classList.add("active");

                    const selectedFilter = this.getAttribute("data-filter");

                    assignmentItems.forEach(item => {
                        if (selectedFilter === "all" || item.getAttribute("data-status") === selectedFilter) {
                            item.style.display = "";
                        } else {
                            item.style.display = "none";
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>