<?php
include_once 'db.php';

// Check for POST request and form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic validation
    $courseId = $_POST['course-id'] ?? null;
    $title = $_POST['course-title'] ?? null;
    $description = $_POST['course-description'] ?? null;
    $category = $_POST['category'] ?? null;
    $price = $_POST['price'] ?? null;

    if (!$courseId || !$title || !$description || !$category || !isset($price)) {
        header("Location: ../manage-courses.php?courseid=" . $courseId . "&status=error&message=Missing required fields.");
        exit();
    }

    // Initialize variables for file paths
    $thumbnail_url = null;
    $trailer_url = null;

    // Handle thumbnail upload
    if (isset($_FILES['course-thumbnail']) && $_FILES['course-thumbnail']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/thumbnails/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $thumbnail_name = uniqid() . '-' . basename($_FILES['course-thumbnail']['name']);
        $thumbnail_path = $uploadDir . $thumbnail_name;
        if (move_uploaded_file($_FILES['course-thumbnail']['tmp_name'], $thumbnail_path)) {
            $thumbnail_url = 'uploads/thumbnails/' . $thumbnail_name;
        }
    }

    // Handle video trailer upload
    if (isset($_FILES['video-trailer']) && $_FILES['video-trailer']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/videos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $trailer_name = uniqid() . '-' . basename($_FILES['video-trailer']['name']);
        $trailer_path = $uploadDir . $trailer_name;
        if (move_uploaded_file($_FILES['video-trailer']['tmp_name'], $trailer_path)) {
            $trailer_url = 'uploads/videos/' . $trailer_name;
        }
    }

    // Build the SQL query dynamically
    $sql = "UPDATE courses SET title = ?, description = ?, category = ?, price = ?";
    $params = ["sssi", $title, $description, $category, $price];

    if ($thumbnail_url) {
        $sql .= ", thumbnail_url = ?";
        $params[0] .= "s";
        $params[] = $thumbnail_url;
    }
    if ($trailer_url) {
        $sql .= ", trailer_url = ?";
        $params[0] .= "s";
        $params[] = $trailer_url;
    }

    $sql .= " WHERE id = ?";
    $params[0] .= "i";
    $params[] = $courseId;

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // Use call_user_func_array to bind parameters dynamically
        call_user_func_array([$stmt, 'bind_param'], refValues($params));
        
        if ($stmt->execute()) {
            header("Location: ../manage-courses.php?courseid=" . $courseId . "&status=success&message=Course updated successfully.");
        } else {
            header("Location: ../manage-courses.php?courseid=" . $courseId . "&status=error&message=Failed to update course in the database.");
        }
        $stmt->close();
    } else {
        header("Location: ../manage-courses.php?courseid=" . $courseId . "&status=error&message=Database statement failed.");
    }

    $conn->close();
} else {
    // Redirect if not a POST request
    header("Location: ../manage-courses.php");
    exit();
}

// Helper function for bind_param with dynamic parameters
function refValues($arr) {
    if (strnatcmp(phpversion(), '5.3') >= 0) {
        $refs = array();
        foreach ($arr as $key => $value) {
            $refs[$key] = &$arr[$key];
        }
        return $refs;
    }
    return $arr;
}
?>