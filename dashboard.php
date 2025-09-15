<?php
include_once 'logic/secure.php'; // Ensures only logged-in users can access this page
include_once 'logic/db.php';
include_once 'logic/dashboard_logic.php'; // A new file for dashboard logic

// Fetch creator's user ID from the session
$userid = $_SESSION['userid'];

// Fetch dashboard summary data
$summary_data = getDashboardSummary($userid);

// Fetch the list of creator's courses
$courses = getCreatorCourses($userid);

// Fetch user's first name for a personalized greeting
$first_name = getCreatorFirstName($userid);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creator Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <a href="#">Edukon</a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li class="active"><a href="dashboard.php"><i class='bx bxs-dashboard'></i> Dashboard</a></li>
                    <li><a href="add-courses.php"><i class='bx bx-plus-circle'></i> Add Course</a></li>
                    <li><a href="manage-courses.php"><i class='bx bx-book-content'></i> Manage Courses</a></li>
                    <li><a href="statistics.php"><i class='bx bx-bar-chart-alt'></i> Statistics</a></li>
                    <li><a href="payments.php"><i class='bx bx-wallet'></i> Payments</a></li>
                    <li><a href="logout.php"><i class='bx bx-log-out-circle'></i> Logout</a></li>
                </ul>
            </nav>
        </aside>
        <div class="hamburger" onclick="toggle1()">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>

        <div class="main-content">
            <header class="dashboard-header">
                <h1>Welcome, <?php echo htmlspecialchars($first_name); ?>!</h1>
                <div class="user-profile">
                    <img src="user-placeholder.jpg" alt="User Profile">
                </div>
            </header>

            <section class="summary-cards">
                <div class="card">
                    <i class='bx bx-book'></i>
                    <div class="card-details">
                        <span class="card-title">Total Courses</span>
                        <span class="card-value"><?php echo $summary_data['total_courses']; ?></span>
                    </div>
                </div>
                <div class="card">
                    <i class='bx bx-user-plus'></i>
                    <div class="card-details">
                        <span class="card-title">Enrolled Students</span>
                        <span class="card-value"><?php echo number_format($summary_data['total_students']); ?></span>
                    </div>
                </div>
                <div class="card">
                    <i class='bx bx-dollar-circle'></i>
                    <div class="card-details">
                        <span class="card-title">Total Revenue</span>
                        <span class="card-value">$<?php echo number_format($summary_data['total_revenue']); ?></span>
                    </div>
                </div>
                <div class="card pending">
                    <i class='bx bx-hourglass'></i>
                    <div class="card-details">
                        <span class="card-title">Pending Courses</span>
                        <span class="card-value"><?php echo $summary_data['pending_courses']; ?></span>
                    </div>
                </div>
            </section>

            <section class="course-list">
                <h2>Your Courses</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Course Title</th>
                            <th>Status</th>
                            <th>Students</th>
                            <th>Revenue</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($courses): ?>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['title']); ?></td>
                                    <td class="status-<?php echo strtolower($course['status']); ?>">
                                        <?php echo htmlspecialchars(ucfirst($course['status'])); ?>
                                    </td>
                                    <td><?php echo number_format($course['total_students']); ?></td>
                                    <td>$<?php echo number_format($course['total_revenue'], 2); ?></td>
                                    <td class="actions">
                                        <a href="edit-course.php?id=<?php echo $course['id']; ?>" class="edit-btn"><i class='bx bx-edit'></i></a>
                                        <a href="view-course.php?id=<?php echo $course['id']; ?>" class="view-btn"><i class='bx bx-show'></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">You have not created any courses yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </div>
    </div>
    <script src="js/dashboard.js"></script>
</body>
</html>