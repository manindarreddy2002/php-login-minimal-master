<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_name'])) {
    header("Location:index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed : " . $conn->connect_error);
}

// Check Admin
$user_name = $_SESSION['user_name'];

$check = $conn->prepare("SELECT role FROM users WHERE user_name=?");
$check->bind_param("s", $user_name);
$check->execute();

$resultRole = $check->get_result();
$user = $resultRole->fetch_assoc();

if ($user['role'] != "Admin") {
    header("Location:student_dashboard.php");
    exit();
}

// Fetch Programs
$sql = "SELECT * FROM programs ORDER BY program_id DESC";
$result = $conn->query($sql);
$totalPrograms = $result ? $result->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Programs | Academic Portal</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts (Inter) -->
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
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
        }

        .program-icon-box {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: #ffffff;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .table-custom {
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .table-custom tbody tr {
            background-color: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .table-custom tbody tr:hover {
            background-color: #f8fafc;
            transform: scale(1.001);
        }

        .table-custom td {
            padding: 16px 18px;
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

        .badge-level {
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            font-weight: 500;
        }

        .badge-duration {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            font-weight: 500;
        }

        .desc-truncate {
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>

<body>

    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 sticky-top shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="admin_dashboard.php">
                <i class="bi bi-diagram-3-fill text-primary"></i>
                <span>AcademicPortal Admin</span>
            </a>
            <div class="d-flex align-items-center text-light gap-3">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill">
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
                <h2 class="h3 fw-bold mb-1">Academic Programs Directory</h2>
                <p class="text-muted mb-0 small">Create, update, and organize academic degree offerings and curriculum courses.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="add_program.php" class="btn btn-success btn-sm rounded-2 d-flex align-items-center gap-1.5 px-3 py-2">
                    <i class="bi bi-plus-circle fs-6"></i> Add New Program
                </a>
                <a href="admin_dashboard.php" class="btn btn-outline-secondary btn-sm rounded-2 d-flex align-items-center gap-1.5 px-3 py-2">
                    <i class="bi bi-arrow-left fs-6"></i> Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Live Real-Time Analytics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-medium text-uppercase">Total Programs</span>
                            <h3 class="fw-bold my-1 text-dark"><?php echo $totalPrograms; ?></h3>
                            <span class="text-success small fw-medium"><i class="bi bi-check-circle"></i> Active Directory</span>
                        </div>
                        <div class="bg-primary-subtle p-3 rounded-3 text-primary">
                            <i class="bi bi-journal-bookmark-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-medium text-uppercase">Curriculum Sync</span>
                            <h3 class="fw-bold my-1 text-dark">Up to Date</h3>
                            <span class="text-info small fw-medium"><i class="bi bi-arrow-repeat"></i> Connected</span>
                        </div>
                        <div class="bg-info-subtle p-3 rounded-3 text-info">
                            <i class="bi bi-layers-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-medium text-uppercase">Catalog Status</span>
                            <h3 class="fw-bold my-1 text-dark">Published</h3>
                            <span class="text-success small fw-medium"><i class="bi bi-globe"></i> Student Visible</span>
                        </div>
                        <div class="bg-success-subtle p-3 rounded-3 text-success">
                            <i class="bi bi-eye-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small fw-medium text-uppercase">Access Mode</span>
                            <h3 class="fw-bold my-1 text-dark">Full Control</h3>
                            <span class="text-muted small"><i class="bi bi-lock-fill"></i> Secured Role</span>
                        </div>
                        <div class="bg-warning-subtle p-3 rounded-3 text-warning">
                            <i class="bi bi-shield-lock-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Data Table Container -->
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">

                <!-- Real-Time Search & Stats Header -->
                <div class="row g-3 mb-4 align-items-center justify-content-between">
                    <div class="col-md-6 col-lg-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Type to filter programs by name or level...">
                        </div>
                    </div>
                    <div class="col-auto text-muted small">
                        Showing <span id="visibleCount" class="fw-bold text-dark"><?php echo $totalPrograms; ?></span> of <?php echo $totalPrograms; ?> entries
                    </div>
                </div>

                <!-- Custom Table -->
                <div class="table-responsive">
                    <table class="table table-custom align-middle" id="programsTable">
                        <thead>
                            <tr class="text-uppercase text-muted small fw-bold">
                                <th scope="col" class="border-0 ps-3" style="width: 80px;">S.No</th>
                                <th scope="col" class="border-0">Program Name</th>
                                <th scope="col" class="border-0">Description</th>
                                <th scope="col" class="border-0">Duration</th>
                                <th scope="col" class="border-0">Level</th>
                                <th scope="col" class="border-0 text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && $result->num_rows > 0): ?>
                                <?php
                                $serial = 1;
                                while ($row = $result->fetch_assoc()):
                                    $p_id = $row['program_id'];
                                    $p_name = htmlspecialchars($row['program_name']);
                                    $p_desc = htmlspecialchars($row['program_description']);
                                    $p_duration = htmlspecialchars($row['duration']);
                                    $p_level = htmlspecialchars($row['level']);
                                ?>
                                    <tr>
                                        <!-- Serial Number (Clean Number) -->
                                        <td class="ps-3 fw-bold text-muted"><?php echo $serial++; ?></td>

                                        <!-- Program Name with Icon -->
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="program-icon-box me-3 shadow-sm">
                                                    <i class="bi bi-journal-code"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark"><?php echo $p_name; ?></div>
                                                    <span class="text-muted small">PRG-<?php echo sprintf('%04d', $p_id); ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Description (Truncated for clean look) -->
                                        <td>
                                            <div class="desc-truncate text-secondary" title="<?php echo $p_desc; ?>">
                                                <?php echo !empty($p_desc) ? $p_desc : '<span class="text-muted italic">No description provided</span>'; ?>
                                            </div>
                                        </td>

                                        <!-- Duration Badge -->
                                        <td>
                                            <span class="badge badge-duration px-2.5 py-1.5 rounded-2">
                                                <i class="bi bi-clock me-1"></i><?php echo $p_duration; ?>
                                            </span>
                                        </td>

                                        <!-- Level Badge -->
                                        <td>
                                            <span class="badge badge-level px-3 py-1.5 rounded-pill">
                                                <i class="bi bi-mortarboard me-1"></i><?php echo $p_level; ?>
                                            </span>
                                        </td>

                                        <!-- Action Buttons -->
                                        <td class="text-end pe-3">
                                            <div class="btn-group gap-1" role="group">
                                                <a href="manage_program_courses.php?id=<?php echo $p_id; ?>" class="btn btn-sm btn-outline-primary rounded-2" title="Manage Associated Courses">
                                                    <i class="bi bi-book me-1"></i> Courses
                                                </a>
                                                <a href="edit_program.php?id=<?php echo $p_id; ?>" class="btn btn-sm btn-outline-warning rounded-2 text-dark" title="Edit Program Details">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="delete_program.php?id=<?php echo $p_id; ?>" onclick="return confirm('Are you sure you want to delete this program?')" class="btn btn-sm btn-outline-danger rounded-2" title="Delete Program">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-diagram-3 display-5 d-block mb-2 text-secondary opacity-50"></i>
                                        No programs found in the system catalog.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Client-Side Real-Time Filter Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.getElementById("searchInput");
            const tableRows = document.querySelectorAll("#programsTable tbody tr");
            const visibleCount = document.getElementById("visibleCount");

            // Real-time filter mechanism
            searchInput.addEventListener("keyup", function() {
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

                if (visibleCount) {
                    visibleCount.textContent = matches;
                }
            });
        });
    </script>

</body>

</html>