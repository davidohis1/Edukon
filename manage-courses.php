<?php
include_once 'logic/db.php';
include_once 'logic/course_logic.php';

$courseId = $_GET['courseid'] ?? null;
$course = null;

if ($courseId) {
    $course = getCourseDetails($courseId);
    if (!$course) {
        die("Error: Course not found.");
    }
} else {
    $allCourses = getAllCoursesForManagement();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Creator Dashboard</title>
    <link rel="stylesheet" href="css/manage-courses.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel='stylesheet'>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="logo">
                <a href="#">Edukon</a>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class='bx bxs-dashboard'></i> Dashboard</a></li>
                    <li><a href="addcourse.php"><i class='bx bx-plus-circle'></i> Add Course</a></li>
                    <li class="active"><a href="manage-courses.php"><i class='bx bx-book-content'></i> Manage Courses</a></li>
                    <li><a href="#"><i class='bx bx-bar-chart-alt'></i> Statistics</a></li>
                    <li><a href="#"><i class='bx bx-wallet'></i> Payments</a></li>
                    <li><a href="#"><i class='bx bx-log-out-circle'></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <div class="main-content">
            <header class="dashboard-header">
                <h1>Manage Courses</h1>
                <div class="user-profile">
                    <img src="user-placeholder.jpg" alt="User Profile">
                </div>
            </header>
            
            <section class="manage-course-container">
                <?php if (!$courseId): ?>
                    <div class="course-table-container">
                        <h2>All Courses</h2>
                        <table class="course-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (is_array($allCourses) && !empty($allCourses)): ?>
                                    <?php foreach ($allCourses as $c): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($c['title']); ?></td>
                                            <td><?php echo htmlspecialchars($c['category']); ?></td>
                                            <td>$<?php echo number_format($c['price'], 2); ?></td>
                                            <td><span class="status <?php echo strtolower(htmlspecialchars($c['status'])); ?>"><?php echo htmlspecialchars($c['status']); ?></span></td>
                                            <td class="action-buttons">
                                                <a href="manage-courses.php?courseid=<?php echo htmlspecialchars($c['id']); ?>" class="edit-btn"><i class='bx bx-edit'></i> Edit</a>
                                                <form action="logic/manage_modules.php" method="post" style="display:inline;">
                                                    <input type="hidden" name="action" value="delete_course">
                                                    <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($c['id']); ?>">
                                                    <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this course? This action cannot be undone.');"><i class='bx bx-trash'></i> Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5">No courses found. <a href="addcourse.php">Add a new course.</a></td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="edit-course-form">
                        <h2>Edit Course Details</h2>
                        <form id="edit-details-form" action="logic/update_course.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="course-id" value="<?php echo htmlspecialchars($course['id']); ?>">
                            <div class="form-group">
                                <label for="course-title">Course Title</label>
                                <input type="text" id="course-title" name="course-title" value="<?php echo htmlspecialchars($course['title']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="course-description">Course Description</label>
                                <textarea id="course-description" name="course-description" rows="5" required><?php echo htmlspecialchars($course['description']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select id="category" name="category" required>
                                    <option value="development" <?php if ($course['category'] == 'development') echo 'selected'; ?>>Development</option>
                                    <option value="design" <?php if ($course['category'] == 'design') echo 'selected'; ?>>Design</option>
                                    <option value="marketing" <?php if ($course['category'] == 'marketing') echo 'selected'; ?>>Marketing</option>
                                    <option value="data-science" <?php if ($course['category'] == 'data-science') echo 'selected'; ?>>Data Science</option>
                                    <option value="business" <?php if ($course['category'] == 'business') echo 'selected'; ?>>Business</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="price">Price ($)</label>
                                <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($course['price']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="course-thumbnail">Current Thumbnail</label>
                                <img src="<?php echo htmlspecialchars($course['thumbnail_url']); ?>" alt="Current Thumbnail" style="max-width: 200px; display: block; margin-bottom: 10px;">
                                <input type="file" id="course-thumbnail" name="course-thumbnail" accept="image/*">
                            </div>
                            <div class="form-group">
                                <label for="video-trailer">Current Video Trailer</label>
                                <?php if (!empty($course['trailer_url'])): ?>
                                    <video controls style="max-width: 100%; display: block; margin-bottom: 10px;">
                                        <source src="<?php echo htmlspecialchars($course['trailer_url']); ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                <?php else: ?>
                                    <p>No video trailer uploaded.</p>
                                <?php endif; ?>
                                <input type="file" id="video-trailer" name="video-trailer" accept="video/*">
                            </div>
                            <button type="submit" class="save-btn">Save Course Details</button>
                        </form>
                    </div>

                    <div class="manage-modules-section">
                        <h2>Course Modules</h2>
                        <div id="modules-container">
                            <?php foreach ($course['modules'] as $module): ?>
                                <div class="module">
                                    <form action="logic/manage_modules.php" method="post" enctype="multipart/form-data">
                                        <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course['id']); ?>">
                                        <input type="hidden" name="action" value="save_module">
                                        <input type="hidden" name="module_id" value="<?php echo htmlspecialchars($module['id']); ?>">
                                        <div class="module-header">
                                            <input type="text" class="module-title-input" name="title" value="<?php echo htmlspecialchars($module['module_name']); ?>" placeholder="Module Title">
                                            <div class="module-actions">
                                                <button type="submit" class="save-module-btn save-btn">Save Module</button>
                                                <button type="submit" formaction="logic/manage_modules.php" formmethod="post" class="remove-module remove-btn" name="action" value="delete_module" onclick="return confirm('Are you sure you want to delete this module? This cannot be undone.');"><i class='bx bx-trash'></i></button>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="submodules-list">
                                        <?php foreach ($module['submodules'] as $submodule): ?>
                                            <div class="submodule">
                                                <form action="logic/manage_modules.php" method="post" enctype="multipart/form-data">
                                                    <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course['id']); ?>">
                                                    <input type="hidden" name="module_id" value="<?php echo htmlspecialchars($module['id']); ?>">
                                                    <input type="hidden" name="action" value="save_submodule">
                                                    <input type="hidden" name="submodule_id" value="<?php echo htmlspecialchars($submodule['id']); ?>">
                                                    <div class="submodule-header">
                                                        <input type="text" class="submodule-title-input" name="title" value="<?php echo htmlspecialchars($submodule['submodule_name']); ?>" placeholder="Submodule Title">
                                                        <div class="submodule-actions">
                                                            <button type="submit" class="save-submodule-btn save-btn">Save Submodule</button>
                                                            <button type="submit" formaction="logic/manage_modules.php" formmethod="post" class="remove-submodule remove-btn" name="action" value="delete_submodule" onclick="return confirm('Are you sure you want to delete this submodule? This cannot be undone.');"><i class='bx bx-minus'></i></button>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Submodule Video</label>
                                                        <?php if (!empty($submodule['video_url'])): ?>
                                                            <a href="<?php echo htmlspecialchars($submodule['video_url']); ?>" target="_blank">View Current Video</a>
                                                        <?php endif; ?>
                                                        <input type="file" class="submodule-video-input" name="video_file" accept="video/*">
                                                    </div>
                                                </form>
                                            </div>
                                        <?php endforeach; ?>
                                        <form action="logic/manage_modules.php" method="post" enctype="multipart/form-data" class="add-submodule-form">
                                            <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course['id']); ?>">
                                            <input type="hidden" name="module_id" value="<?php echo htmlspecialchars($module['id']); ?>">
                                            <input type="hidden" name="action" value="save_submodule">
                                            <div class="submodule">
                                                <div class="submodule-header">
                                                    <input type="text" name="title" placeholder="New Submodule Title" required>
                                                    <div class="submodule-actions">
                                                        <button type="submit" class="add-btn"><i class='bx bx-plus'></i> Add Submodule</button>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label>Submodule Video</label>
                                                    <input type="file" name="video_file" accept="video/*" required>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <form action="logic/manage_modules.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course['id']); ?>">
                                <input type="hidden" name="action" value="save_module">
                                <div class="module">
                                    <div class="module-header">
                                        <input type="text" name="title" placeholder="New Module Title" required>
                                        <button type="submit" class="add-btn"><i class='bx bx-plus'></i> Add New Module</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
    
    <div class="hamburger">
        <div class="bar"></div>
        <div class="bar"></div>
        <div class="bar"></div>
    </div>
    
    </body>
</html>