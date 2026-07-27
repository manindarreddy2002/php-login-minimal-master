<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "login");

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$user_name = $_SESSION['user_name'];

$userQuery = $conn->prepare("SELECT user_name, user_email FROM users WHERE user_name=?");
$userQuery->bind_param("s", $user_name);
$userQuery->execute();
$user = $userQuery->get_result()->fetch_assoc();

$user_email = $user['user_email'] ?? '';

// Database Analytics Queries
$total_students     = $conn->query("SELECT COUNT(*) AS t FROM users WHERE role='Student'")->fetch_assoc()['t'];
$total_courses      = $conn->query("SELECT COUNT(*) AS t FROM courses")->fetch_assoc()['t'];
$total_modules      = $conn->query("SELECT COUNT(*) AS t FROM course_modules")->fetch_assoc()['t'];
$total_enrollments  = $conn->query("SELECT COUNT(*) AS t FROM enrollments")->fetch_assoc()['t'];
$total_assignments  = $conn->query("SELECT COUNT(*) AS t FROM assignments")->fetch_assoc()['t'];
$total_quizzes      = $conn->query("SELECT COUNT(*) AS t FROM quizzes")->fetch_assoc()['t'];
$total_attempts     = $conn->query("SELECT COUNT(*) AS t FROM quiz_attempts")->fetch_assoc()['t'];
$total_certificates = $conn->query("SELECT COUNT(*) AS t FROM certificates")->fetch_assoc()['t'];

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Portal | LMS Control Center</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 270px;
            --topbar-height: 70px;
            --brand-primary: #2563EB;
            --brand-primary-rgb: 37, 99, 235;
            --bg-body: #F8FAFC;
            --card-bg: #FFFFFF;
            --border-color: #E2E8F0;
            --text-main: #0F172A;
            --text-muted: #64748B;
        }

        [data-bs-theme="dark"] {
            --bg-body: #0F172A;
            --card-bg: #1E293B;
            --border-color: #334155;
            --text-main: #F8FAFC;
            --text-muted: #94A3B8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* App Wrapper */
        .app-wrapper {
            display: flex;
            width: 100%;
        }

        /* Sidebar Navigation */
        .app-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            background-color: var(--card-bg);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            padding: 0 24px;
            font-weight: 800;
            font-size: 20px;
            color: var(--brand-primary);
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-nav {
            padding: 20px 12px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            padding: 12px 16px 6px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 14px;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }

        .nav-link-custom:hover {
            color: var(--brand-primary);
            background: rgba(var(--brand-primary-rgb), 0.08);
        }

        .nav-link-custom.active {
            color: #FFFFFF;
            background: var(--brand-primary);
            box-shadow: 0 8px 16px rgba(var(--brand-primary-rgb), 0.25);
        }

        /* Main Workspace */
        .app-main {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Top Bar Header */
        .app-header {
            height: var(--topbar-height);
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }

        .search-bar {
            width: 320px;
            position: relative;
        }

        .search-bar input {
            border-radius: 99px;
            padding-left: 40px;
            background: var(--bg-body);
            border: 1px solid var(--border-color);
            font-size: 13px;
        }

        .search-bar i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        /* Content Container */
        .app-content {
            padding: 32px;
            flex-grow: 1;
        }

        /* Banner Card */
        .hero-banner {
            background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%);
            color: white;
            border-radius: 24px;
            padding: 32px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            right: -20px;
            bottom: -20px;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.35) 0%, transparent 70%);
            border-radius: 50%;
        }

        /* Metric Boxes */
        .metric-box {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .metric-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 20px -5px rgba(0,0,0,0.06);
        }

        .metric-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        /* Color Icons */
        .icon-emerald { background: #ECFDF5; color: #10B981; }
        .icon-blue    { background: #EFF6FF; color: #2563EB; }
        .icon-cyan    { background: #E0F2FE; color: #0284C7; }
        .icon-amber   { background: #FFFBEB; color: #F59E0B; }
        .icon-slate   { background: #F1F5F9; color: #475569; }
        .icon-dark    { background: #F8FAFC; color: #0F172A; }
        .icon-purple  { background: #F3E8FF; color: #9333EA; }
        .icon-rose    { background: #FFE4E6; color: #E11D48; }

        /* Dashboard Cards */
        .dashboard-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            height: 100%;
        }

        /* Action Launchpad Buttons */
        .quick-action-btn {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .quick-action-btn:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px -3px rgba(0,0,0,0.05);
        }

        .quick-action-btn i {
            font-size: 20px;
        }

        /* Mobile Adjustments */
        @media (max-width: 992px) {
            .app-sidebar { transform: translateX(-100%); }
            .app-main { margin-left: 0; width: 100%; }
            .app-sidebar.show { transform: translateX(0); }
            .search-bar { display: none; }
        }
    </style>
</head>

<body>

    <div class="app-wrapper">

        <!-- Sidebar Navigation -->
        <aside class="app-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <i class="bi bi-speedometer2 me-2"></i> LMS Admin
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Core Management</div>
                <a href="admin_dashboard.php" class="nav-link-custom active">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="manage_students.php" class="nav-link-custom">
                    <i class="bi bi-people-fill"></i> Manage Students
                </a>
                <a href="manage_programs.php" class="nav-link-custom">
                    <i class="bi bi-diagram-3-fill"></i> Manage Programs
                </a>
                <a href="manage_courses.php" class="nav-link-custom">
                    <i class="bi bi-book-fill"></i> Manage Courses
                </a>
                <a href="manage_learning_content.php" class="nav-link-custom">
                    <i class="bi bi-journal-richtext"></i> Learning Content
                </a>

                <div class="nav-label">Assignments & Exams</div>
                <a href="manage_assignments.php" class="nav-link-custom">
                    <i class="bi bi-file-earmark-text-fill"></i> Assignments
                </a>
                <a href="view_submissions.php" class="nav-link-custom">
                    <i class="bi bi-upload"></i> Submissions
                </a>
                <a href="manage_quizzes.php" class="nav-link-custom">
                    <i class="bi bi-patch-question-fill"></i> Quizzes
                </a>
                <a href="quiz_results.php" class="nav-link-custom">
                    <i class="bi bi-graph-up"></i> Quiz Analytics
                </a>

                <div class="nav-label">Administration</div>
                <a href="assign_course_instructor.php" class="nav-link-custom">
                    <i class="bi bi-person-workspace"></i> Assign Instructors
                </a>
                <a href="assign_course.php" class="nav-link-custom">
                    <i class="bi bi-person-plus-fill"></i> Enroll Students
                </a>
                <a href="admin_certificates.php" class="nav-link-custom">
                    <i class="bi bi-award-fill"></i> Certificates
                </a>
                <a href="manage_announcements.php" class="nav-link-custom">
                    <i class="bi bi-megaphone-fill"></i> Announcements
                </a>

                <div class="my-3 border-top"></div>

                <div class="nav-label">Live Class Management</div>

<a href="create_schedule.php" class="nav-link-custom">
    <i class="bi bi-calendar-plus-fill"></i> Create Live Class
</a>

<a href="manage_schedules.php" class="nav-link-custom">
    <i class="bi bi-camera-video-fill"></i> Manage Live Classes
</a>

                <a href="profile.php" class="nav-link-custom">
                    <i class="bi bi-person-circle"></i> Profile Settings
                </a>
                <a href="index.php?logout" class="nav-link-custom text-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>

                
            </nav>
        </aside>

        <!-- Main Workspace -->
        <main class="app-main">

            <!-- Navbar -->
            <header class="app-header">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light d-lg-none" type="button" onclick="toggleSidebar()">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div class="search-bar">
                        <i class="bi bi-search"></i>
                        <input type="text" class="form-control" placeholder="Search system resources...">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Dark/Light Theme Switcher -->
                    <button class="btn btn-icon btn-light rounded-circle" id="themeToggle" onclick="toggleTheme()" title="Toggle Theme">
                        <i class="bi bi-moon-stars" id="themeIcon"></i>
                    </button>

                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-reset" data-bs-toggle="dropdown">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 38px; height: 38px;">
                                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                            </div>
                            <div class="d-none d-sm-block text-start">
                                <div class="fw-bold fs-6 leading-tight"><?php echo htmlspecialchars($user_name); ?></div>
                                <div class="text-muted small">Administrator</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="manage_announcements.php"><i class="bi bi-bell me-2"></i> System Alerts</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?logout"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Page Content Workspace -->
            <div class="app-content">

                <!-- Welcome Banner -->
                <div class="hero-banner mb-4">
                    <div class="row align-items-center position-relative" style="z-index: 1;">
                        <div class="col-md-8">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill mb-2">
                                System Administration
                            </span>
                            <h2 class="fw-extrabold mb-1">Welcome back, <?php echo htmlspecialchars($user_name); ?>! 👋</h2>
                            <p class="text-white-50 mb-0">Manage system settings, track student achievements, and maintain courses efficiently.</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="manage_courses.php" class="btn btn-primary btn-lg rounded-pill px-4">
                                + Create New Course
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Section: Analytical Metrics Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-emerald"><i class="bi bi-people-fill"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Total Students</div>
                                <div class="fs-4 fw-bold"><?php echo $total_students; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-blue"><i class="bi bi-book-fill"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Active Courses</div>
                                <div class="fs-4 fw-bold"><?php echo $total_courses; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-cyan"><i class="bi bi-journal-code"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Course Modules</div>
                                <div class="fs-4 fw-bold"><?php echo $total_modules; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-amber"><i class="bi bi-mortarboard-fill"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Total Enrollments</div>
                                <div class="fs-4 fw-bold"><?php echo $total_enrollments; ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-slate"><i class="bi bi-file-earmark-text-fill"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Assignments</div>
                                <div class="fs-4 fw-bold"><?php echo $total_assignments; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-dark"><i class="bi bi-patch-question-fill"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Active Quizzes</div>
                                <div class="fs-4 fw-bold"><?php echo $total_quizzes; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-purple"><i class="bi bi-clipboard-data-fill"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Quiz Attempts</div>
                                <div class="fs-4 fw-bold"><?php echo $total_attempts; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-rose"><i class="bi bi-award-fill"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Certificates Issued</div>
                                <div class="fs-4 fw-bold"><?php echo $total_certificates; ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Summary and Profile Card -->
                <div class="row g-4 mb-4">
                    <!-- Progress Analytics -->
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>System Health & Summary</h5>
                                <span class="badge bg-light text-muted border"><?php echo date("F Y"); ?></span>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between text-sm fw-semibold mb-2">
                                    <span>Student Platform Activity</span>
                                    <span class="text-success">85%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-success" style="width: 85%"></div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between text-sm fw-semibold mb-2">
                                    <span>Average Course Completion</span>
                                    <span class="text-primary">70%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-primary" style="width: 70%"></div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between text-sm fw-semibold mb-2">
                                    <span>Assignment Turn-in Rate</span>
                                    <span class="text-warning">60%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-warning" style="width: 60%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="d-flex justify-content-between text-sm fw-semibold mb-2">
                                    <span>Overall Quiz Performance</span>
                                    <span class="text-danger">78%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-danger" style="width: 78%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Administrator Status -->
                    <div class="col-lg-4">
                        <div class="dashboard-card text-center d-flex flex-column justify-content-center align-items-center">
                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                                <i class="bi bi-person-workspace"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($user_name); ?></h5>
                            <p class="text-muted small mb-3"><?php echo htmlspecialchars($user_email); ?></p>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-semibold">
                                <i class="bi bi-shield-check me-1"></i> System Active
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Launchpad Actions Grid -->
                <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Control Panel Actions</h5>
                <div class="row g-3">
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="manage_students.php" class="quick-action-btn">
                            <i class="bi bi-people-fill text-primary"></i> Manage Students
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="manage_courses.php" class="quick-action-btn">
                            <i class="bi bi-book-fill text-success"></i> Manage Courses
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="assign_course_instructor.php" class="quick-action-btn">
                            <i class="bi bi-person-workspace text-primary"></i> Assign Instructors
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="manage_assignments.php" class="quick-action-btn">
                            <i class="bi bi-file-earmark-text-fill text-secondary"></i> Assignments
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="assign_course.php" class="quick-action-btn">
                            <i class="bi bi-person-plus-fill text-primary"></i> Assign Courses
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="manage_quizzes.php" class="quick-action-btn">
                            <i class="bi bi-patch-question-fill text-dark"></i> Quizzes
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="view_submissions.php" class="quick-action-btn">
                            <i class="bi bi-upload text-warning"></i> View Submissions
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="quiz_results.php" class="quick-action-btn">
                            <i class="bi bi-graph-up text-info"></i> Quiz Analytics
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="manage_learning_content.php" class="quick-action-btn">
                            <i class="bi bi-journal-richtext text-primary"></i> Learning Content
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="admin_certificates.php" class="quick-action-btn">
                            <i class="bi bi-award-fill text-success"></i> Issue Certificates
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="manage_announcements.php" class="quick-action-btn">
                            <i class="bi bi-megaphone-fill text-warning"></i> Announcements
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="manage_programs.php" class="quick-action-btn">
                            <i class="bi bi-diagram-3-fill text-primary"></i> Manage Programs
                        </a>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle for Mobile Viewports
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        // Dark/Light Mode Theme Toggle
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            
            const themeIcon = document.getElementById('themeIcon');
            if (newTheme === 'dark') {
                themeIcon.classList.replace('bi-moon-stars', 'bi-sun');
            } else {
                themeIcon.classList.replace('bi-sun', 'bi-moon-stars');
            }
        }
    </script>
</body>
</html>