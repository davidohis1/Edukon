<?php
include_once 'logic/db.php';
include_once 'logic/auth1.php';
include_once 'logic/course_logic.php';

// Fetch all courses from the database
// We assume you have a function named getAllCourses() in your course_logic.php
$courses = getAllCourses();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Courses - Edukon</title>
    <link rel="stylesheet" href="css/courses.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include_once 'header.php'; ?>


    <main>
        <section class="page-header">
            <div class="header-content">
                <h1>Our Courses</h1>
                <p>Browse through our extensive catalog of courses and find the perfect one for you.</p>
            </div>
        </section>

        <section class="all-courses">
            <div class="course-grid">
                <div class="course-card">
                    <img src="img2.jpg" alt="Fundamentals of Adobe 3D Theory">
                    <div class="card-content">
                        <h3>Fundamentals of Adobe 3D Theory</h3>
                        <p class="instructor">By John Smith</p>
                        <div class="course-meta">
                            <span class="rating">⭐⭐⭐⭐☆</span>
                            <span class="price">$49</span>
                        </div>
                        <a href="#" class="read-more">Read More <i class='bx bx-right-arrow-alt'></i></a>
                    </div>
                </div>
                <?php if ($courses): ?>
                <?php foreach ($courses as $course): ?>
                <div class="course-card">
                    <img src="<?php echo htmlspecialchars($course['thumbnail_url']); ?>" alt="Blockchain Development">
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                        <p class="instructor">By <?php echo htmlspecialchars($course['creator_name']); ?></p>
                        <div class="course-meta">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <span class="price">$<?php echo htmlspecialchars($course['price']); ?></span>
                        </div>
                        <a href="viewcourses.php?courseid=<?php echo htmlspecialchars($course['id']); ?>" class="read-more">Read More <i class='bx bx-right-arrow-alt'></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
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

    <script src="js/courses.js"></script>
</body>
</html>