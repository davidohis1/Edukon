<?php
// Function to fetch all active courses for the main course listing page
function getAllCourses() {
    global $conn;
    $courses = [];
    
    // SQL query to get all courses with 'active' status and their creator names
    $sql = "SELECT c.id, c.title, c.price, c.thumbnail_url, u.first_name, u.last_name 
            FROM courses c
            JOIN users u ON c.creator_id = u.id
            WHERE c.status = 'pending'";

    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['creator_name'] = $row['first_name'] . ' ' . $row['last_name'];
        $courses[] = $row;
    }

    $stmt->close();
    return $courses;
}

// Function to fetch all courses for the management table (including inactive ones)
function getAllCoursesForManagement() {
    global $conn;
    $courses = [];
    
    // SQL query to get all courses for management purposes
    $sql = "SELECT id, title, category, price, status FROM courses";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }

    $stmt->close();
    return $courses;
}

// Function to fetch a specific course with its modules and submodules
function getCourseDetails($courseId) {
    global $conn;
    $course = null;

    // Fetch the main course details with the creator's name
    $sqlCourse = "SELECT c.*, u.first_name, u.last_name 
                  FROM courses c
                  JOIN users u ON c.creator_id = u.id
                  WHERE c.id = ?";
    $stmtCourse = $conn->prepare($sqlCourse);
    $stmtCourse->bind_param("i", $courseId);
    $stmtCourse->execute();
    $resultCourse = $stmtCourse->get_result();

    if ($resultCourse->num_rows > 0) {
        $course = $resultCourse->fetch_assoc();
        $course['modules'] = [];

        // Fetch modules for the course
        $sqlModules = "SELECT * FROM modules WHERE course_id = ? ORDER BY module_order ASC";
        $stmtModules = $conn->prepare($sqlModules);
        $stmtModules->bind_param("i", $courseId);
        $stmtModules->execute();
        $resultModules = $stmtModules->get_result();

        while ($module = $resultModules->fetch_assoc()) {
            $module['submodules'] = [];
            $moduleId = $module['id'];

            // Fetch submodules for each module
            $sqlSubmodules = "SELECT * FROM submodules WHERE module_id = ? ORDER BY submodule_order ASC";
            $stmtSubmodules = $conn->prepare($sqlSubmodules);
            $stmtSubmodules->bind_param("i", $moduleId);
            $stmtSubmodules->execute();
            $resultSubmodules = $stmtSubmodules->get_result();

            while ($submodule = $resultSubmodules->fetch_assoc()) {
                $module['submodules'][] = $submodule;
            }

            $stmtSubmodules->close();
            $course['modules'][] = $module;
        }

        $stmtModules->close();
    }

    $stmtCourse->close();
    return $course;
}
?>
<hr>
