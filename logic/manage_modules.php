<?php
// Set the content type header before any output
header('Content-Type: application/json');

include_once 'db.php';

// Ensure the database connection is successful
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit();
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method.');
    }

    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'save_module':
            saveModule($conn);
            break;
        case 'save_submodule':
            saveSubmodule($conn);
            break;
        case 'delete_module':
            deleteModule($conn);
            break;
        case 'delete_submodule':
            deleteSubmodule($conn);
            break;
        default:
            throw new Exception('Invalid action.');
    }

} catch (Exception $e) {
    // Catch all exceptions and return a JSON error
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    // You can also log the error to a file for debugging
    // error_log($e->getMessage(), 3, 'error.log');
    exit();
}

function saveModule($conn) {
    $courseId = $_POST['course_id'] ?? null;
    $moduleId = $_POST['module_id'] ?? 'new';
    $title = $_POST['title'] ?? '';

    if (empty($courseId) || empty($title)) {
        echo json_encode(['success' => false, 'message' => 'Missing required data.']);
        exit();
    }

    if ($moduleId === 'new') {
        // Find the next available order for the new module
        $sqlOrder = "SELECT COALESCE(MAX(module_order), 0) + 1 AS next_order FROM modules WHERE course_id = ?";
        $stmtOrder = $conn->prepare($sqlOrder);
        $stmtOrder->bind_param("i", $courseId);
        $stmtOrder->execute();
        $resultOrder = $stmtOrder->get_result()->fetch_assoc();
        $nextOrder = $resultOrder['next_order'];

        $sql = "INSERT INTO modules (course_id, module_name, module_order) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isi", $courseId, $title, $nextOrder);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'new_id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add new module.']);
        }
    } else {
        $sql = "UPDATE modules SET title = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $title, $moduleId);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update module.']);
        }
    }
}

function saveSubmodule($conn) {
    $moduleId = $_POST['module_id'] ?? null;
    $submoduleId = $_POST['submodule_id'] ?? 'new';
    $title = $_POST['title'] ?? '';
    $videoUrl = null;

    if (empty($moduleId) || empty($title)) {
        echo json_encode(['success' => false, 'message' => 'Missing required data.']);
        exit();
    }
    
    // Handle video upload
    if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/videos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $fileName = uniqid() . '-' . basename($_FILES['video_file']['name']);
        $filePath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['video_file']['tmp_name'], $filePath)) {
            $videoUrl = 'uploads/videos/' . $fileName;
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload video file.']);
            exit();
        }
    }

    if ($submoduleId === 'new') {
        $sqlOrder = "SELECT COALESCE(MAX(submodule_order), 0) + 1 AS next_order FROM submodules WHERE module_id = ?";
        $stmtOrder = $conn->prepare($sqlOrder);
        $stmtOrder->bind_param("i", $moduleId);
        $stmtOrder->execute();
        $resultOrder = $stmtOrder->get_result()->fetch_assoc();
        $nextOrder = $resultOrder['next_order'];

        $sql = "INSERT INTO submodules (module_id, submodule_name, video_url, submodule_order) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issi", $moduleId, $title, $videoUrl, $nextOrder);
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'new_id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add new submodule.']);
        }
    } else {
        $sql = "UPDATE submodules SET submodule_name = ?";
        $params = ["s", $title];
        if (!empty($videoUrl)) {
            $sql .= ", video_url = ?";
            $params[0] .= "s";
            $params[] = $videoUrl;
        }
        $sql .= " WHERE id = ?";
        $params[0] .= "i";
        $params[] = $submoduleId;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(...$params);
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update submodule.']);
        }
    }
}

function deleteModule($conn) {
    $moduleId = $_POST['module_id'] ?? null;
    if (empty($moduleId)) {
        echo json_encode(['success' => false, 'message' => 'No module ID provided.']);
        exit();
    }
    
    $conn->begin_transaction();
    try {
        $sqlSub = "DELETE FROM submodules WHERE module_id = ?";
        $stmtSub = $conn->prepare($sqlSub);
        $stmtSub->bind_param("i", $moduleId);
        $stmtSub->execute();
        
        $sqlMod = "DELETE FROM modules WHERE id = ?";
        $stmtMod = $conn->prepare($sqlMod);
        $stmtMod->bind_param("i", $moduleId);
        $stmtMod->execute();

        $conn->commit();
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'Failed to delete module: ' . $e->getMessage()]);
    }
}

function deleteSubmodule($conn) {
    $submoduleId = $_POST['submodule_id'] ?? null;
    if (empty($submoduleId)) {
        echo json_encode(['success' => false, 'message' => 'No submodule ID provided.']);
        exit();
    }
    $sql = "DELETE FROM submodules WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $submoduleId);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete submodule.']);
    }
}
?>