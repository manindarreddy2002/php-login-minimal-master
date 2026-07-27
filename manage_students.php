<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check login
if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Check Admin role
$user_name = $_SESSION['user_name'];

$roleQuery = $conn->prepare("SELECT role FROM users WHERE user_name = ?");
$roleQuery->bind_param("s", $user_name);
$roleQuery->execute();
$roleResult = $roleQuery->get_result();
$user = $roleResult->fetch_assoc();

if (!$user || $user['role'] !== "Admin") {
    header("Location: student_dashboard.php");
    exit();
}

// Fetch all student records
$sql = "SELECT user_id, user_name, user_email, role FROM users WHERE role = 'Student' ORDER BY user_id DESC";
$result = $conn->query($sql);
$totalStudents = $result ? $result->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | Real-Time Portal</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
            color: #334155;
        }
        .navbar-custom {
            background: #1e293b;
            border-bottom: 1px solid #334155;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
        }
        .avatar-circle {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            color: #fff;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .table-custom {
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        .table-custom tbody tr {
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: all 0.2s ease;
        }
        .table-custom tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.002);
        }
        .table-custom td {
            padding: 14px 18px;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-custom td:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            border-left: 1px solid #f1f5f9;
        }
        .table-custom td:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            border-right: 1px solid #f1f5f9;
        }
        .badge-active {
            background-color: #dcfce7;
            color: #15803d;
        }
    </style>
</head>

<body>

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 sticky-top shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="admin_dashboard.php">
            <i class="bi bi-mortarboard-fill me-2 text-primary"></i>
            <span>EduPortal Admin</span>
        </a>
        <div class="d-flex align-items-center text-light gap-3">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill">
                <i class="bi bi-shield-check me-1"></i> Administrator
            </span>
            <div class="vr bg-secondary opacity-50 d-none d-sm-block" style="height: 24px;"></div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-5 text-secondary"></i>
                <span class="fw-medium small"><?php echo htmlspecialchars($user_name); ?></span>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 my-4">
    
    <!-- Title & Action Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="h3 fw-bold mb-1">Student Management Directory</h2>
            <p class="text-muted mb-0 small">Real-time oversight of registered student profiles, statuses, and contact data.</p>
        </div>
        <div class="d-flex gap-2">
            <button onclick="exportTableToCSV('students_list.csv')" class="btn btn-outline-secondary btn-sm rounded-2">
                <i class="bi bi-download me-1"></i> Export CSV
            </button>
            <a href="admin_dashboard.php" class="btn btn-secondary btn-sm rounded-2">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>

    <!-- Live Real-Time Analytics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-medium text-uppercase">Total Students</span>
                        <h3 class="fw-bold my-1 text-dark" id="totalCount"><?php echo $totalStudents; ?></h3>
                        <span class="text-success small fw-medium"><i class="bi bi-arrow-up-right"></i> Active Directory</span>
                    </div>
                    <div class="bg-primary-subtle p-3 rounded-3 text-primary">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-medium text-uppercase">Active Status</span>
                        <h3 class="fw-bold my-1 text-dark"><?php echo $totalStudents; ?></h3>
                        <span class="text-success small fw-medium"><i class="bi bi-check-circle"></i> 100% Operational</span>
                    </div>
                    <div class="bg-success-subtle p-3 rounded-3 text-success">
                        <i class="bi bi-person-check-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-medium text-uppercase">Portal Access</span>
                        <h3 class="fw-bold my-1 text-dark">Enabled</h3>
                        <span class="text-info small fw-medium"><i class="bi bi-lock"></i> Secured Sessions</span>
                    </div>
                    <div class="bg-info-subtle p-3 rounded-3 text-info">
                        <i class="bi bi-shield-lock-fill fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-medium text-uppercase">System Sync</span>
                        <h3 class="fw-bold my-1 text-dark">Live</h3>
                        <span class="text-muted small"><i class="bi bi-clock-history"></i> Updated Instant</span>
                    </div>
                    <div class="bg-warning-subtle p-3 rounded-3 text-warning">
                        <i class="bi bi-arrow-repeat fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Data Table Container -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            
            <!-- Real-Time Filter Controls -->
            <div class="row g-3 mb-4 align-items-center justify-content-between">
                <div class="col-md-6 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Type to search by name or email...">
                    </div>
                </div>
                <div class="col-auto text-muted small">
                    Showing <span id="visibleCount" class="fw-bold text-dark"><?php echo $totalStudents; ?></span> of <?php echo $totalStudents; ?> records
                </div>
            </div>

            <!-- Custom Table -->
            <div class="table-responsive">
                <table class="table table-custom align-middle" id="studentsTable">
                    <thead>
                        <tr class="text-uppercase text-muted small fw-bold">
                            <th scope="col" class="border-0 ps-3" style="width: 70px;">S.No</th>
                            <th scope="col" class="border-0">Student Profile</th>
                            <th scope="col" class="border-0">Email Identity</th>
                            <th scope="col" class="border-0">Account Role</th>
                            <th scope="col" class="border-0">Status</th>
                            <th scope="col" class="border-0 text-end pe-3">Quick Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php 
                            $serial = 1;
                            while ($row = $result->fetch_assoc()): 
                                $name = htmlspecialchars($row['user_name']);
                                $email = htmlspecialchars($row['user_email']);
                                $id = $row['user_id'];
                                $initial = strtoupper(substr($name, 0, 1));
                        ?>
                            <tr>
                                <!-- Serial Number (Clean Number without #) -->
                                <td class="ps-3 fw-bold text-muted"><?php echo $serial++; ?></td>

                                <!-- Student Name with Initial Avatar -->
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3 shadow-sm">
                                            <?php echo $initial; ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo $name; ?></div>
                                            <span class="text-muted small">ID: STU-<?php echo sprintf('%04d', $id); ?></span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Email -->
                                <td>
                                    <a href="mailto:<?php echo $email; ?>" class="text-decoration-none text-slate-700">
                                        <i class="bi bi-envelope me-1.5 text-secondary"></i><?php echo $email; ?>
                                    </a>
                                </td>

                                <!-- Role -->
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                                        <i class="bi bi-person-badge me-1"></i><?php echo htmlspecialchars($row['role']); ?>
                                    </span>
                                </td>

                                <!-- Status Badge -->
                                <td>
                                    <span class="badge badge-active rounded-pill px-3 py-1 fw-medium">
                                        <i class="bi bi-dot"></i> Active
                                    </span>
                                </td>

                                <!-- Actions Dropdown & Quick Inspect Modal Trigger -->
                                <td class="text-end pe-3">
                                    <button class="btn btn-sm btn-outline-primary rounded-2 me-1" 
                                            onclick="openStudentModal('<?php echo $name; ?>', '<?php echo $email; ?>', 'STU-<?php echo sprintf('%04d', $id); ?>')">
                                        <i class="bi bi-eye"></i> View Details
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people display-5 d-block mb-2 text-secondary opacity-50"></i>
                                No student accounts detected in the directory.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Modal for Student Quick Inspection -->
<div class="modal fade" id="studentDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalStudentName">Student Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="avatar-circle fs-3 mb-2" style="width: 60px; height: 60px;" id="modalAvatar">S</div>
                    <h5 class="fw-bold mb-0" id="modalDetailName">-</h5>
                    <span class="badge bg-light text-dark border mt-1" id="modalStudentId">-</span>
                </div>
                <div class="list-group list-group-flush border-top border-bottom">
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-envelope me-2"></i>Email Address</span>
                        <span class="fw-medium" id="modalDetailEmail">-</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-shield-check me-2"></i>Account Status</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">Active</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <span class="text-muted"><i class="bi bi-clock-history me-2"></i>Last Active</span>
                        <span class="fw-medium text-dark">Today (Live)</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Real-Time Interactive JavaScript Logic -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const tableRows = document.querySelectorAll("#studentsTable tbody tr");
    const visibleCount = document.getElementById("visibleCount");

    // Real-Time Search Filtering
    searchInput.addEventListener("keyup", function () {
        const query = searchInput.value.toLowerCase().trim();
        let matches = 0;

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(query)) {
                row.style.display = "";
                matches++;
            } else {
                row.style.display = "none";
            }
        });

        visibleCount.textContent = matches;
    });
});

// Modal Detail Trigger
function openStudentModal(name, email, studentId) {
    document.getElementById("modalStudentName").textContent = name;
    document.getElementById("modalDetailName").textContent = name;
    document.getElementById("modalDetailEmail").textContent = email;
    document.getElementById("modalStudentId").textContent = studentId;
    document.getElementById("modalAvatar").textContent = name.charAt(0).toUpperCase();

    const myModal = new bootstrap.Modal(document.getElementById('studentDetailModal'));
    myModal.show();
}

// Client-Side CSV Exporter
function exportTableToCSV(filename) {
    let csv = [];
    const rows = document.querySelectorAll("#studentsTable tr");
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j < cols.length - 1; j++) { // Exclude actions column
            row.push('"' + cols[j].innerText.replace(/"/g, '""').trim() + '"');
        }
        if (row.length > 0) csv.push(row.join(","));
    }

    const csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
    const downloadLink = document.createElement("a");
    downloadLink.download = filename;
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
</script>

</body>
</html>