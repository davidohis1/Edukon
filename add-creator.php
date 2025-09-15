<?php
include_once 'logic/secure.php';
include_once 'logic/db.php';

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = $_SESSION['userid']; // Get userid from the session
    $category = $_POST['category'] ?? '';

    if (empty($category)) {
        $error_message = "Please select a course category.";
    } else {
        // Check if a request from this user already exists
        $stmt = $conn->prepare("SELECT id FROM creator_requests WHERE userid = ?");
        $stmt->bind_param("s", $userid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error_message = "You have already submitted a creator request.";
        } else {
            // Insert the new request into the database
            $stmt = $conn->prepare("INSERT INTO creator_requests (userid, category) VALUES (?, ?)");
            $stmt->bind_param("ss", $userid, $category);

            if ($stmt->execute()) {
                $success_message = "Your application has been submitted successfully!";
            } else {
                $error_message = "Error submitting your request: " . $conn->error;
            }
            header("Location: confirmation.php");
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Creator - Edukon</title>
    <link rel="stylesheet" href="css/add-creator.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <a href="index.php" class="logo">Edukon</a>
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="#">About</a>
            <a href="courses.php">Courses</a>
            <a href="#">Blog</a>
            <a href="#">Pages</a>
            <a href="#">Contact</a>
        </nav>
        <div class="header-buttons">
            <?php if(isset($_SESSION['userid'])): ?>
                <a href="dashboard.php" class="login">Dashboard</a>
                <a href="logout.php" class="signup">Logout</a>
            <?php else: ?>
                <a href="login.php" class="login">Login</a>
                <a href="register.php" class="signup">Sign Up</a>
            <?php endif; ?>
        </div>
        <div class="hamburger">
            <div class="bar"></div>
            <div class="bar"></div>
            <div class="bar"></div>
        </div>
    </header>

    <main class="creator-main">
        <section class="creator-container">
            <h1>Become a Creator on Edukon</h1>
            <p class="intro-text">Share your knowledge with the world and get paid for your expertise. Join our community of passionate educators and inspire the next generation.</p>

            <div class="benefits-section">
                <h2>Why Teach on Edukon?</h2>
                <div class="benefit-cards">
                    <div class="card">
                        <i class='bx bx-cloud-upload'></i>
                        <h3>Upload Courses</h3>
                        <p>Easily upload your video lessons, course materials, and quizzes using our intuitive platform.</p>
                    </div>
                    <div class="card">
                        <i class='bx bx-dollar'></i>
                        <h3>Earn Revenue</h3>
                        <p>Get paid for every student who enrolls in your courses. We handle all the payments and transactions.</p>
                    </div>
                    <div class="card">
                        <i class='bx bx-group'></i>
                        <h3>Reach a Global Audience</h3>
                        <p>Connect with thousands of students from all over the world eager to learn what you have to teach.</p>
                    </div>
                </div>
            </div>

            <div class="creator-form-section">
                <h2>Join as a Creator</h2>
                <?php if (!empty($error_message)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success_message); ?></div>
                <?php endif; ?>

                <form action="add-creator.php" method="post" class="creator-form">
                    <div class="form-group">
                        <label for="category">Course Category</label>
                        <select id="category" name="category" required>
                            <option value="" disabled selected>Select a category</option>
                            <option value="development">Development</option>
                            <option value="design">Design</option>
                            <option value="marketing">Marketing</option>
                            <option value="data-science">Data Science</option>
                            <option value="business">Business</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <button type="submit" class="submit-btn">Apply to be a Creator</button>
                </form>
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