<?php
include_once 'logic/secure.php';
include_once 'logic/db.php';
include_once 'logic/dashboard_logic.php'; // Required to get the creator's ID

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_title = $_POST['course-title'] ?? '';
    $course_description = $_POST['course-description'] ?? '';
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? 0;
    
    // Get the creator's database ID using their session userid
    $creator_id = getCreatorDbId($_SESSION['userid']);

    // File upload logic
    $thumbnail_url = null;
    $trailer_url = null;

    $upload_dir = 'uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Handle thumbnail upload
    if (isset($_FILES['course-thumbnail']) && $_FILES['course-thumbnail']['error'] == 0) {
        $thumbnail_name = uniqid('thumb_', true) . '.' . pathinfo($_FILES['course-thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail_path = $upload_dir . $thumbnail_name;
        if (move_uploaded_file($_FILES['course-thumbnail']['tmp_name'], $thumbnail_path)) {
            $thumbnail_url = $thumbnail_path;
        }
    }

    // Handle trailer upload (optional)
    if (isset($_FILES['video-trailer']) && $_FILES['video-trailer']['error'] == 0) {
        $trailer_name = uniqid('trailer_', true) . '.' . pathinfo($_FILES['video-trailer']['name'], PATHINFO_EXTENSION);
        $trailer_path = $upload_dir . $trailer_name;
        if (move_uploaded_file($_FILES['video-trailer']['tmp_name'], $trailer_path)) {
            $trailer_url = $trailer_path;
        }
    }

    // Insert course data into the database
    if ($creator_id) {
        $stmt = $conn->prepare("INSERT INTO courses (creator_id, title, description, category, price, thumbnail_url, trailer_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("isssdss", $creator_id, $course_title, $course_description, $category, $price, $thumbnail_url, $trailer_url);

        if ($stmt->execute()) {
            $success_message = "Course added successfully! It is now pending admin review.";
        } else {
            $error_message = "Error adding course: " . $conn->error;
        }
        $stmt->close();
    } else {
        $error_message = "Creator not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course - Creator Dashboard</title>
    <link rel="stylesheet" href="css/add-courses.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel='stylesheet'>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <a href="#">Edukon</a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class='bx bxs-dashboard'></i> Dashboard</a></li>
                    <li class="active"><a href="add-course.php"><i class='bx bx-plus-circle'></i> Add Course</a></li>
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
                <h1>Add New Course</h1>
                <div class="user-profile">
                    <img src="user-placeholder.jpg" alt="User Profile">
                </div>
            </header>
            
            <section class="add-course-form">
                <?php if (!empty($error_message)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <?php if (!empty($success_message)): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>
                
                <form action="add-courses.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="course-title">Course Title</label>
                        <input type="text" id="course-title" name="course-title" required>
                    </div>
                    <div class="form-group">
                        <label for="course-description">Course Description</label>
                        <textarea id="course-description" name="course-description" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category" required>
                            <option value="" disabled selected>Select a category</option>
                            <option value="development">Development</option>
                            <option value="design">Design</option>
                            <option value="marketing">Marketing</option>
                            <option value="data-science">Data Science</option>
                            <option value="business">Business</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="price">Price ($)</label>
                        <input type="number" id="price" name="price" required>
                    </div>
                    <div class="form-group">
                        <label for="course-thumbnail">Course Thumbnail</label>
                        <input type="file" id="course-thumbnail" name="course-thumbnail" accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label for="video-trailer">Video Trailer (Optional)</label>
                        <input type="file" id="video-trailer" name="video-trailer" accept="video/*">
                    </div>
                    
                    <button type="submit" class="submit-btn">Submit Course</button>
                </form>
            </section>
        </div>
    </div>
    
    <div class="hamburger">
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
    </div>
    
    <script src="js/dashboard.js"></script>
</body>
</html>