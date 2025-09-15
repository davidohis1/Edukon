<?php
// Database connection file
include_once 'db.php';

/**
 * Generates a unique user ID.
 * @return string
 */
function generateUserId() {
    return bin2hex(random_bytes(16)); // Generates a 32-character hexadecimal string
}

/**
 * Handles user registration.
 * @param string $first_name
 * @param string $last_name
 * @param string $email
 * @param string $password
 * @return string|bool
 */
function registerUser($first_name, $last_name, $email, $password) {
    global $conn;

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        return "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format.";
    }

    // Check if the email is already registered
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $stmt->close();
        return "An account with this email already exists.";
    }
    $stmt->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $userid = generateUserId();

    // Insert the new user into the database
    $stmt = $conn->prepare("INSERT INTO users (userid, first_name, last_name, email, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $userid, $first_name, $last_name, $email, $hashed_password);

    if ($stmt->execute()) {
        $stmt->close();
        return true;
    } else {
        $stmt->close();
        return "Error during registration: " . $stmt->error;
    }
}

/**
 * Handles user login.
 * @param string $email
 * @param string $password
 * @return string|bool
 */
function loginUser($email, $password) {
    global $conn;

    if (empty($email) || empty($password)) {
        return "Email and password are required.";
    }

    // Find the user by email
    $stmt = $conn->prepare("SELECT id, password, userid FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify the password
        if (password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['userid'] = $user['userid'];
            $_SESSION['name'] = $user['first_name'];
            $stmt->close();
            return true;
        } else {
            $stmt->close();
            return "Incorrect password.";
        }
    } else {
        $stmt->close();
        return "No account found with that email.";
    }
}

// Function to check if a user is logged in
function isUserLoggedIn() {
    // session_start();
    return isset($_SESSION['user_id']);
}