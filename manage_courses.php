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
$userRole = $roleResult->fetch_assoc();

if (!$userRole || $userRole['role'] !== "Admin") {
    header("Location: student_dashboard.php");
    exit();
}

// Fetch all courses
$query = "SELECT * FROM courses ORDER BY course_id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses | Admin Portal</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .truncate-text {
            max-width: 220px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .table-v-align td, .table-v-align th {
            vertical-align: middle;
        }
        .badge-status-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .badge-status-draft {
            background-color: #e2e3e5;
            color: #41464b;
        }
    </style>
</head>

<body>

<!-- Header Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="admin_dashboard.php">
            <i class="bi bi-mortarboard-fill me-2"></i>Admin Dashboard
        </a>
        <div class="d-flex align-items-center text-light">
            <i class="bi bi-person-circle me-2"></i>
            <span><?php echo htmlspecialchars($user_name); ?></span>
        </div>
    </div>
</nav>

<div class="container my-4">
    <!-- Header & Action Row -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h3 fw-bold mb-1">Manage Courses</h2>
            <p class="text-muted mb-0">Create, edit, and organize course catalog offerings and modules.</p>
        </div>
        <div>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>
            <a href="add_course.php" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Add New Course
            </a>
        </div>
    </div>

    <!-- Main Card Container -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            
            <!-- Dynamic Real-Time Search & Filter Bar -->
            <div class="row g-3 mb-4">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Search by title, category, or level...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select id="statusFilter" class="form-select">
                        <option value="">Filter by Status (All)</option>
                        <option value="Active">Active</option>
                        <option value="Draft">Draft / Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Table Container -->
            <div class="table-responsive">
                <table class="table table-hover table-v-align align-middle" id="coursesTable">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 60px;">S.No</th>
                            <th scope="col">Course Title & Description</th>
                            <th scope="col">Category</th>
                            <th scope="col">Level</th>
                            <th scope="col">Duration</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end" style="min-width: 250px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php 
                            $serial = 1; // Initialize Serial Number Counter
                            while ($row = $result->fetch_assoc()): 
                                $status = htmlspecialchars($row['course_status']);
                                $badgeClass = ($status === 'Active') ? 'badge-status-active' : 'badge-status-draft';
                        ?>
                            <tr>
                                <!-- DYNAMIC CONTINUOUS SERIAL NUMBER -->
                                <td class="fw-bold text-muted"><?php echo $serial++; ?></td>

                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['course_title']); ?></div>
                                    <small class="text-muted d-block truncate-text" title="<?php echo htmlspecialchars($row['course_description']); ?>">
                                        <?php echo htmlspecialchars($row['course_description']); ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?php echo htmlspecialchars($row['course_category']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($row['course_level']); ?></td>
                                <td><i class="bi bi-clock me-1 text-muted"></i><?php echo htmlspecialchars($row['duration']); ?></td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $badgeClass; ?> px-2 py-1">
                                        <?php echo $status; ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <!-- MODULES BUTTON -->
                                        <a href="manage_modules.php?course_id=<?php echo $row['course_id']; ?>" 
                                           class="btn btn-sm btn-info text-white fw-medium" 
                                           title="Manage Modules for this course">
                                            <i class="bi bi-journal-bookmark-fill me-1"></i> Modules
                                        </a>

                                        <!-- EDIT BUTTON -->
                                        <a href="edit_course.php?id=<?php echo $row['course_id']; ?>" 
                                           class="btn btn-sm btn-outline-warning" 
                                           title="Edit Course Details">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>

                                        <!-- DELETE BUTTON -->
                                        <a href="delete_course.php?id=<?php echo $row['course_id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this course?')" 
                                           title="Delete Course">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                                No courses found in the system.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Real-Time Client-Side Filter Script -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const statusFilter = document.getElementById("statusFilter");
    const tableRows = document.querySelectorAll("#coursesTable tbody tr");

    function filterTable() {
        const query = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value.toLowerCase();

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const statusCell = row.cells[5] ? row.cells[5].textContent.trim().toLowerCase() : "";

            const matchesSearch = text.includes(query);
            const matchesStatus = selectedStatus === "" || statusCell === selectedStatus;

            if (matchesSearch && matchesStatus) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }

    searchInput.addEventListener("keyup", filterTable);
    statusFilter.addEventListener("change", filterTable);
});
</script>

</body>
</html>