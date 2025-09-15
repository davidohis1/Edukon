<?php
include_once 'logic/db.php';
include_once 'logic/secure.php';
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
    <title>Edukon - Online Education</title>
    <link rel="stylesheet" href="css/index.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    
    <header class="header">
        <a href="#" class="logo">Edukon</a>
        <h3>Take a tech course</h3>
        <div class="header-buttons">
            <a href="login.php" class="login">Login</a>
            <a href="register.php" class="signup">Signup</a>
        </div>
    </header>

    <main>
        <section class="hero-section">
            <div class="hero-content">
                <h1>Learn The Skills You Need To Succeed</h1>
                <p>Find the right path for your career and enhance your skills with our top-notch courses. Join 15k+ skilled learners today.</p>
                <div class="hero-cta">
                    <a href="#" class="btn">Explore Courses</a>
                    <a href="#" class="btn-secondary">Learn More</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="img1.jpg" alt="Student studying with a laptop and a book">
            </div>
        </section>

        <section class="partner-logos">
            <img src="img11.jpg" alt="Company Logo 1">
            <img src="img12.jpg" alt="Company Logo 2">
            <img src="img13.jpg" alt="Company Logo 3">
            <img src="img14.jpg" alt="Company Logo 4">
            <img src="img15.jpg" alt="Company Logo 5">
            <img src="img10.jpg" alt="Company Logo 6">
        </section>

        <section class="popular-categories">
            <h2>Popular Category For Learn</h2>
            <p>Choose from a wide variety of subjects and start learning today.</p>
            <div class="category-grid">
                <div class="category-item">
                    <i class='bx bx-laptop'></i>
                    <h3>Computer Science</h3>
                    <p>15 courses</p>
                </div>
                <div class="category-item">
                    <i class='bx bx-brain'></i>
                    <h3>AI Engineering</h3>
                    <p>12 courses</p>
                </div>
                <div class="category-item">
                    <i class='bx bx-chart'></i>
                    <h3>Business Analysis</h3>
                    <p>8 courses</p>
                </div>
                <div class="category-item">
                    <i class='bx bx-data'></i>
                    <h3>Data Science</h3>
                    <p>10 courses</p>
                </div>
                <div class="category-item">
                    <i class='bx bx-camera'></i>
                    <h3>Graphic Design</h3>
                    <p>15 courses</p>
                </div>
                <div class="category-item">
                    <i class='bx bx-code-alt'></i>
                    <h3>Software Engineering</h3>
                    <p>20 courses</p>
                </div>
            </div>
        </section>

        <section class="featured-courses">
            <h2>Pick A Course To Get Started</h2>
            <p>Our most popular courses, hand-picked for you.</p>
            <div class="course-grid">
                <div class="course-card">
                    <img src="img2.jpg" alt="Fundamentals of Adobe 3D course">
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
                <div class="course-card">
                    <img src="img3.jpg" alt="Data Analytics course">
                    <div class="card-content">
                        <h3>Data Analytics: Guide with Live</h3>
                        <p class="instructor">By Sarah Khan</p>
                        <div class="course-meta">
                            <span class="rating">⭐⭐⭐⭐⭐</span>
                            <span class="price">$79</span>
                        </div>
                        <a href="#" class="read-more">Read More <i class='bx bx-right-arrow-alt'></i></a>
                    </div>
                </div>
                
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
</body>
</html>