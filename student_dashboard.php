<?php

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_login_status'])) { header("Location: index.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "login");
if ($conn->connect_error) { die("Connection Failed: " . $conn->connect_error); }

$user_id = $_SESSION['user_id'];

// Data Fetching
$enrolled = $conn->query("SELECT COUNT(*) AS t FROM enrollments WHERE student_id='$user_id'")->fetch_assoc()['t'];

$total_lessons = $conn->query("
    SELECT COUNT(*) AS t FROM learning_content lc
    INNER JOIN course_modules cm ON lc.module_id = cm.module_id
    INNER JOIN enrollments e ON e.course_id = cm.course_id
    WHERE e.student_id='$user_id'
")->fetch_assoc()['t'];

$completed_lessons = $conn->query("
    SELECT COUNT(*) AS t FROM lesson_completion lc
    INNER JOIN learning_content l ON lc.content_id = l.content_id
    INNER JOIN course_modules cm ON l.module_id = cm.module_id
    INNER JOIN enrollments e ON e.course_id = cm.course_id
    WHERE lc.student_id='$user_id' AND e.student_id='$user_id'
")->fetch_assoc()['t'];

$progress = ($total_lessons > 0) ? round(($completed_lessons / $total_lessons) * 100) : 0;

$pending_assignments = $conn->query("
    SELECT COUNT(*) AS t FROM assignments a
    INNER JOIN course_modules cm ON a.module_id = cm.module_id
    INNER JOIN enrollments e ON e.course_id = cm.course_id
    WHERE e.student_id='$user_id'
    AND a.assignment_id NOT IN (
        SELECT assignment_id FROM assignment_submissions WHERE student_id='$user_id'
    )
")->fetch_assoc()['t'];

$submitted_assignments = $conn->query("
    SELECT COUNT(*) AS t FROM assignment_submissions WHERE student_id='$user_id'
")->fetch_assoc()['t'];

$available_quizzes = $conn->query("
    SELECT COUNT(*) AS t FROM quizzes q
    INNER JOIN enrollments e ON e.course_id = q.course_id
    WHERE e.student_id='$user_id'
    AND q.quiz_id NOT IN (
        SELECT quiz_id FROM quiz_attempts WHERE student_id='$user_id'
    )
")->fetch_assoc()['t'];

$completed_quizzes = $conn->query("
    SELECT COUNT(*) AS t FROM quiz_attempts WHERE student_id='$user_id'
")->fetch_assoc()['t'];

$completed_courses = $conn->query("
    SELECT COUNT(*) AS t FROM course_completions WHERE student_id='$user_id'
")->fetch_assoc()['t'];

require_once "classes/Notification.php";
$unread_notifications = (new Notification($conn))->countUnread($user_id);

?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Portal | LMS</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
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

        /* App Wrapper Layout */
        .app-wrapper {
            display: flex;
            width: 100%;
        }

        /* Sidebar Styling */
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

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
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

        /* Main Content Container */
        .app-main {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Top Header Navbar */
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

        /* Content Area */
        .app-content {
            padding: 32px;
            flex-grow: 1;
        }

        /* Welcome Banner Card */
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
            right: -30px;
            bottom: -30px;
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.3) 0%, transparent 70%);
            border-radius: 50%;
        }

        /* Metric Box Modern */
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

        /* Color Variants */
        .icon-blue { background: #EFF6FF; color: #2563EB; }
        .icon-emerald { background: #ECFDF5; color: #10B981; }
        .icon-amber { background: #FFFBEB; color: #F59E0B; }
        .icon-purple { background: #F3E8FF; color: #9333EA; }

        /* Modern Table / List Styles */
        .dashboard-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 24px;
            height: 100%;
        }

        /* Action Buttons Grid */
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
                <i class="bi bi-mortarboard-fill me-2"></i> LMS Portal
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link-custom active">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="my_courses.php" class="nav-link-custom">
                    <i class="bi bi-journal-bookmark-fill"></i> My Courses
                </a>
                <a href="my_assignments.php" class="nav-link-custom">
                    <i class="bi bi-file-earmark-text-fill"></i> Assignments
                    <?php if($pending_assignments > 0): ?>
                        <span class="badge bg-warning text-dark ms-auto"><?php echo $pending_assignments; ?></span>
                    <?php endif; ?>
                </a>
                <a href="my_quizzes.php" class="nav-link-custom">
                    <i class="bi bi-patch-question-fill"></i> Quizzes
                </a>
                <a href="student_results.php" class="nav-link-custom">
                    <i class="bi bi-bar-chart-fill"></i> Gradebook
                </a>
                <a href="my_certificates.php" class="nav-link-custom">
                    <i class="bi bi-award-fill"></i> Certificates
                </a>

                <div class="my-3 border-top"></div>

                <a href="profile.php" class="nav-link-custom">
                    <i class="bi bi-person-fill"></i> Profile Settings
                </a>
                <a href="index.php?logout" class="nav-link-custom text-danger">
                    <i class="bi bi-box-arrow-right"></i> Sign Out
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
                        <input type="text" class="form-control" placeholder="Search courses, assignments...">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Theme Toggle Button -->
                    <button class="btn btn-icon btn-light rounded-circle" id="themeToggle" onclick="toggleTheme()" title="Toggle Theme">
                        <i class="bi bi-moon-stars" id="themeIcon"></i>
                    </button>

                    <!-- Notification Drawer Trigger -->
                    <a href="my_notifications.php" class="btn btn-icon btn-light rounded-circle position-relative">
                        <i class="bi bi-bell"></i>
                        <?php if($unread_notifications > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                        <?php endif; ?>
                    </a>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-reset" data-bs-toggle="dropdown">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 38px; height: 38px;">
                                <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                            </div>
                            <div class="d-none d-sm-block text-start">
                                <div class="fw-bold fs-6 leading-tight"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                                <div class="text-muted small">Student</div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="my_notifications.php"><i class="bi bi-bell me-2"></i> Notifications</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="index.php?logout"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Page Body Content -->
            <div class="app-content">

                <!-- Welcome Banner -->
                <div class="hero-banner mb-4">
                    <div class="row align-items-center position-relative" style="z-index: 1;">
                        <div class="col-md-8">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill mb-2">
                                LMS Dashboard
                            </span>
                            <h2 class="fw-extrabold mb-1">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
                            <p class="text-white-50 mb-0">You're making great progress this week. Continue where you left off!</p>
                        </div>
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">
                            <a href="my_courses.php" class="btn btn-primary btn-lg rounded-pill px-4">
                                Resume Learning
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Top Metrics Bar -->
                <div class="row g-3 mb-4">
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-blue"><i class="bi bi-book"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Enrolled Courses</div>
                                <div class="fs-4 fw-bold"><?php echo $enrolled; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-emerald"><i class="bi bi-trophy"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Overall Progress</div>
                                <div class="fs-4 fw-bold"><?php echo $progress; ?>%</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-amber"><i class="bi bi-hourglass-split"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Pending Tasks</div>
                                <div class="fs-4 fw-bold"><?php echo $pending_assignments; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6">
                        <div class="metric-box">
                            <div class="metric-icon icon-purple"><i class="bi bi-patch-question"></i></div>
                            <div>
                                <div class="text-muted small fw-semibold">Quizzes Remaining</div>
                                <div class="fs-4 fw-bold"><?php echo $available_quizzes; ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics & Quick Action Section -->
                <div class="row g-4 mb-4">
                    <!-- Progress Tracker Card -->
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Learning Progress Analytics</h5>
                                <span class="badge bg-light text-muted border"><?php echo date("F Y"); ?></span>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between text-sm fw-semibold mb-2">
                                    <span>Course Modules Completed</span>
                                    <span class="text-primary"><?php echo $progress; ?>%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-primary" style="width: <?php echo $progress; ?>%"></div>
                                </div>
                            </div>

                            <?php
                            $totalAssignment = $pending_assignments + $submitted_assignments;
                            $assignmentProgress = ($totalAssignment > 0) ? round(($submitted_assignments / $totalAssignment) * 100) : 0;
                            ?>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between text-sm fw-semibold mb-2">
                                    <span>Assignment Submissions</span>
                                    <span class="text-success"><?php echo $assignmentProgress; ?>%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-success" style="width: <?php echo $assignmentProgress; ?>%"></div>
                                </div>
                            </div>

                            <?php
                            $totalQuiz = $available_quizzes + $completed_quizzes;
                            $quizProgress = ($totalQuiz > 0) ? round(($completed_quizzes / $totalQuiz) * 100) : 0;
                            ?>
                            <div>
                                <div class="d-flex justify-content-between text-sm fw-semibold mb-2">
                                    <span>Quiz Accomplishments</span>
                                    <span class="text-warning"><?php echo $quizProgress; ?>%</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-warning" style="width: <?php echo $quizProgress; ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Quick Overview Card -->
                    <div class="col-lg-4">
                        <div class="dashboard-card text-center d-flex flex-column justify-content-center align-items-center">
                            <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($_SESSION['user_name']); ?></h5>
                            <p class="text-muted small mb-3"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i> Student Account Active
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Quick Shortcuts Grid -->
                <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill me-2 text-warning"></i>Quick Launchpad</h5>
                <div class="row g-3">
                    <div class="col-md-4 col-sm-6">
                        <a href="view_courses.php" class="quick-action-btn">
                            <i class="bi bi-search text-primary fs-5"></i> Browse New Courses
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <a href="my_courses.php" class="quick-action-btn">
                            <i class="bi bi-journal-check text-success fs-5"></i> My Enrolled Courses
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <a href="my_assignments.php" class="quick-action-btn">
                            <i class="bi bi-file-earmark-arrow-up text-warning fs-5"></i> Pending Assignments
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <a href="my_quizzes.php" class="quick-action-btn">
                            <i class="bi bi-patch-question text-info fs-5"></i> Take Quizzes
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <a href="student_results.php" class="quick-action-btn">
                            <i class="bi bi-award text-purple fs-5"></i> View Exam Results
                        </a>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <a href="my_certificates.php" class="quick-action-btn">
                            <i class="bi bi-award-fill text-danger fs-5"></i> Download Certificates
                        </a>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle for Mobile Devices
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        // Dark / Light Theme Switcher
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