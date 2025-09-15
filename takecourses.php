<?php
// Start the session to check if the user is logged in
session_start();
include_once 'logic/db.php';
include_once 'logic/auth1.php';
include_once 'logic/course_logic.php';

// Check if the user is logged in
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit();
// }

// Check if courseid is provided in the URL
if (!isset($_GET['courseid'])) {
    die("Error: Course ID is missing.");
}

$courseId = $_GET['courseid'];

// Fetch the course details, modules, and submodules
$course = getCourseDetails($courseId);

if (!$course) {
    die("Error: Course not found.");
}

// Check if the course has any modules and submodules
$currentSubmodule = null;
if (!empty($course['modules'])) {
    // If submoduleid is provided, find it
    if (isset($_GET['submoduleid'])) {
        foreach ($course['modules'] as $module) {
            foreach ($module['submodules'] as $submodule) {
                if ($submodule['id'] == $_GET['submoduleid']) {
                    $currentSubmodule = $submodule;
                    break 2; // Exit both loops
                }
            }
        }
    }
    
    // If no submodule is selected or the provided ID is invalid,
    // default to the first submodule of the first module
    if (!$currentSubmodule && !empty($course['modules'][0]['submodules'][0])) {
        $currentSubmodule = $course['modules'][0]['submodules'][0];
    }
}

if (!$currentSubmodule) {
    // This will happen if the course has no lessons at all
    $currentSubmodule = [
        'title' => 'No Lessons Available',
        'video_url' => 'https://www.youtube.com/embed/',
        'description' => 'This course does not have any lessons available yet.',
        'id' => null // Set ID to null since there is no submodule
    ];
}

// Find the current module number and submodule number for display
$currentModuleNumber = 0;
$currentSubmoduleNumber = 0;
foreach ($course['modules'] as $modIndex => $module) {
    foreach ($module['submodules'] as $subIndex => $submodule) {
        if ($submodule['id'] === $currentSubmodule['id']) {
            $currentModuleNumber = $modIndex + 1;
            $currentSubmoduleNumber = $subIndex + 1;
            break 2;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Course - <?php echo htmlspecialchars($course['title']); ?></title>
    <link rel="stylesheet" href="css/takecourses.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include_once 'header.php'; ?>


    <main class="take-course-main">
        <section class="course-player-container">
            <div class="video-player">
                <?php if (!empty($currentSubmodule['video_url'])): ?>
                    <?php
                    // Get the base YouTube embed URL
                    $videoUrl = htmlspecialchars($currentSubmodule['video_url']);
                    
                    // Add parameters to prevent sharing and downloading
                    // The 'rel=0' parameter prevents related videos from showing
                    // The 'fs=0' parameter disables the fullscreen button
                    // 'controls=0' will remove all controls, including play/pause
                    // 'modestbranding=1' removes the YouTube logo
                    $updatedVideoUrl = $videoUrl . '?rel=0&fs=0&modestbranding=1';
                    ?>
                    <iframe width="100%" height="auto" src="<?php echo $updatedVideoUrl; ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                <?php else: ?>
                    <p>No video available for this lesson.</p>
                <?php endif; ?>
                <div class="video-info">
                    <h1>Lesson <?php echo htmlspecialchars($currentModuleNumber); ?>.<?php echo htmlspecialchars($currentSubmoduleNumber); ?>: <?php echo htmlspecialchars($currentSubmodule['submodule_name']); ?></h1>
                    <p><?php echo htmlspecialchars($currentSubmodule['description'] ?? ''); ?></p>
                </div>
            </div>
            <div class="course-outline-sidebar">
                <h2>Course Content</h2>
                <ul class="outline-list">
                    <?php foreach ($course['modules'] as $modIndex => $module): ?>
                        <li class="module-item">
                            <div class="module-title">
                                <span>Module <?php echo htmlspecialchars($modIndex + 1); ?>: <?php echo htmlspecialchars($module['module_name']); ?></span>
                                <i class='bx bx-chevron-down toggle-icon'></i>
                            </div>
                            <ul class="lesson-list">
                                <?php foreach ($module['submodules'] as $subIndex => $submodule): ?>
                                    <li class="lesson-item <?php if ($submodule['id'] == $currentSubmodule['id']) echo 'active'; ?>">
                                        <a href="takecourses.php?courseid=<?php echo htmlspecialchars($courseId); ?>&submoduleid=<?php echo htmlspecialchars($submodule['id']); ?>">
                                            <span><?php echo htmlspecialchars($modIndex + 1); ?>.<?php echo htmlspecialchars($subIndex + 1); ?></span> <?php echo htmlspecialchars($submodule['submodule_name']); ?>
                                            <span class="lesson-duration"><?php echo htmlspecialchars($submodule['duration'] ?? ''); ?></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php endforeach; ?>
                </ul>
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
    <script src="js/takecourses.js"></script>
</body>
</html>