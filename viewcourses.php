<?php
include_once 'logic/db.php';
include_once 'logic/auth1.php';
include_once 'logic/course_logic.php';

// Check if a course ID is provided in the URL
if (!isset($_GET['courseid'])) {
    // Redirect or show an error if no course ID is provided
    header("Location: courses.php");
    exit();
}

$courseId = $_GET['courseid'];
$course = getCourseDetails($courseId);

// Check if the course was found
if (!$course) {
    die("Error: Course not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course['title']); ?> - Edukon</title>
    <link rel="stylesheet" href="css/viewcourses.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include_once 'header.php'; ?>

    <main>
        <section class="course-header" >
            <div class="course-info">
                <span class="category"><?php echo htmlspecialchars(ucwords(str_replace('-', ' ', $course['category']))); ?></span>
                <h1><?php echo htmlspecialchars($course['title']); ?></h1>
                <div class="course-meta">
                    <p class="instructor">By <?php echo htmlspecialchars($course['first_name'] . ' ' . $course['last_name']); ?></p>
                    <div class="rating">
                        <?php 
                        $rating = $course['average_rating'] ?? 0;
                        for ($i = 0; $i < 5; $i++) {
                            echo ($i < floor($rating)) ? '⭐' : '☆';
                        }
                        echo ' (' . number_format($rating, 1) . ')';
                        ?>
                    </div>
                    <span class="students"><?php echo number_format($course['enrollments'] ?? 0); ?> students enrolled</span>
                </div>
            </div>
        </section>

        <section class="course-content">
            <div class="course-main">
                <div class="course-video">
                    <?php if (!empty($course['trailer_url'])): ?>
                        <video controls style="width: 100%;">
                            <source src="<?php echo htmlspecialchars($course['trailer_url']); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    <?php else: ?>
                        <img src="<?php echo htmlspecialchars($course['thumbnail_url']); ?>" alt="Course video thumbnail">
                        <div class="play-btn"><i class='bx bx-play-circle'></i></div>
                    <?php endif; ?>
                </div>
                
                <div class="course-description">
                    <h2>About this Course</h2>
                    <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
                </div>

                <div class="course-outline">
                    <h2>Course Outline</h2>
                    <ul class="outline-list">
                        <?php if (!empty($course['modules'])): ?>
                            <?php foreach ($course['modules'] as $module): ?>
                                <li>
                                    <div class="module-title"><?php echo htmlspecialchars($module['module_name']); ?></div>
                                    <ul class="lesson-list">
                                        <?php if (!empty($module['submodules'])): ?>
                                            <?php foreach ($module['submodules'] as $i => $submodule): ?>
                                                <li>
                                                    <span><?php echo htmlspecialchars($i + 1); ?>.</span> <?php echo htmlspecialchars($submodule['submodule_name']); ?> 
                                                    <?php if (!empty($submodule['video_url'])): ?>
                                                        <span class="lesson-status"> <a href="#">View</a></span>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </ul>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>No modules found for this course.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <aside class="course-sidebar">
                <div class="course-enroll">
                    <div class="price">$<?php echo number_format($course['price'], 2); ?></div>
                    <button class="enroll-btn">Enroll Now</button>
                    <div class="guarantee"><i class='bx bx-check-shield'></i> 30-Day Money-Back Guarantee</div>
                </div>
                <div class="course-features">
                    <h3>Course Features</h3>
                    <ul>
                        <li><i class='bx bx-time'></i> <span>Duration:</span> <?php echo htmlspecialchars($course['duration'] ?? 'N/A'); ?></li>
                        <li><i class='bx bx-book'></i> <span>Lectures:</span> <?php echo count($course['modules']); ?> lectures</li>
                        <li><i class='bx bx-user'></i> <span>Level:</span> <?php echo htmlspecialchars($course['level'] ?? 'All Levels'); ?></li>
                        <li><i class='bx bx-cloud-download'></i> <span>Resources:</span> Downloadable files</li>
                        <li><i class='bx bx-badge-check'></i> <span>Certificate:</span> Certificate of completion</li>
                    </ul>
                </div>
            </aside>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section about">
                <h3>Edukon</h3>
                <p>Edukon is an online learning platform that provides high-quality tech and creative courses taught by industry experts.</p>
                <div class="social-links">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-linkedin'></i></a>
                </div>
            </div>
            <div class="footer-section links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
            <div class="footer-section courses">
                <h3>Courses</h3>
                <ul>
                    <li><a href="#">Development</a></li>
                    <li><a href="#">Design</a></li>
                    <li><a href="#">Marketing</a></li>
                    <li><a href="#">Data Science</a></li>
                </ul>
            </div>
            <div class="footer-section contact">
                <h3>Contact Info</h3>
                <p><i class='bx bx-phone'></i> +1 234 567 890</p>
                <p><i class='bx bx-envelope'></i> info@edukon.com</p>
                <p><i class='bx bx-map'></i> 123 Learning Lane, Tech City, 54321</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Edukon. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>