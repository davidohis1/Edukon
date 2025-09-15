<?php
// Function to get dashboard summary data
function getDashboardSummary($userid) {
    global $conn;
    $summary_data = [
        'total_courses' => 0,
        'total_students' => 0,
        'total_revenue' => 0,
        'pending_courses' => 0
    ];

    // Get total courses and pending courses
    $stmt = $conn->prepare("SELECT COUNT(id) AS total_courses, SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_courses FROM courses WHERE creator_id = (SELECT id FROM users WHERE userid = ?)");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $summary_data['total_courses'] = $row['total_courses'];
        $summary_data['pending_courses'] = $row['pending_courses'];
    }
    $stmt->close();

    // Get total enrolled students
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT uc.user_id) AS total_students FROM user_courses uc JOIN courses c ON uc.course_id = c.id WHERE c.creator_id = (SELECT id FROM users WHERE userid = ?)");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $summary_data['total_students'] = $row['total_students'];
    }
    $stmt->close();

    // Get total revenue
    $stmt = $conn->prepare("SELECT SUM(amount) AS total_revenue FROM transactions t JOIN courses c ON t.course_id = c.id WHERE c.creator_id = (SELECT id FROM users WHERE userid = ?)");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $summary_data['total_revenue'] = $row['total_revenue'] ?? 0;
    }
    $stmt->close();

    return $summary_data;
}

// Function to get a list of the creator's courses
function getCreatorCourses($userid) {
    global $conn;
    $courses = [];

    $stmt = $conn->prepare("SELECT c.id, c.title, c.status, 
                            COUNT(uc.id) AS total_students, 
                            SUM(t.amount) AS total_revenue
                            FROM courses c
                            LEFT JOIN user_courses uc ON c.id = uc.course_id
                            LEFT JOIN transactions t ON c.id = t.course_id AND t.transaction_type = 'purchase'
                            WHERE c.creator_id = (SELECT id FROM users WHERE userid = ?)
                            GROUP BY c.id
                            ORDER BY c.created_at DESC");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    $stmt->close();

    return $courses;
}

// Function to get the user's first name
function getCreatorFirstName($userid) {
    global $conn;
    $first_name = "User";

    $stmt = $conn->prepare("SELECT first_name FROM users WHERE userid = ?");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $first_name = $row['first_name'];
    }
    $stmt->close();

    return $first_name;
}

// Function to get the user's database ID from their unique userid
function getCreatorDbId($userid) {
    global $conn;
    $stmt = $conn->prepare("SELECT id FROM users WHERE userid = ?");
    $stmt->bind_param("s", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row['id'] ?? null;
}
?>