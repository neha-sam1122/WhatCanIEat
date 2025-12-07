<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "User not logged in"]);
    exit;
}

include 'db_connection.php';

$user_id = $_SESSION['user_id'];

// Check if file was uploaded
if (!isset($_FILES['profile_pic']) || $_FILES['profile_pic']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(["success" => false, "message" => "No file uploaded or upload error"]);
    exit;
}

// Validate file type
$allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$file_type = $_FILES['profile_pic']['type'];

if (!in_array($file_type, $allowed_types)) {
    echo json_encode(["success" => false, "message" => "Invalid file type. Only JPEG, PNG, GIF, and WEBP are allowed."]);
    exit;
}

// Validate file size (max 2MB)
if ($_FILES['profile_pic']['size'] > 2 * 1024 * 1024) {
    echo json_encode(["success" => false, "message" => "File too large. Maximum size is 2MB."]);
    exit;
}

// Create uploads directory if it doesn't exist
$upload_dir = 'uploads/profile_pics/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Generate unique filename
$file_extension = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
$new_filename = 'user_' . $user_id . '_' . time() . '.' . $file_extension;
$upload_path = $upload_dir . $new_filename;

// Move uploaded file
if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path)) {
    // Delete old profile picture if exists
    $query = "SELECT profile_pic FROM users WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        echo json_encode(["success" => false, "message" => "Query preparation failed"]);
        exit;
    }
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $old_pic = $row['profile_pic'];
        if ($old_pic && file_exists($old_pic) && !strpos($old_pic, 'default-avatar.png')) {
            unlink($old_pic);
        }
    }
    
    // Update database with new profile picture path
    $update_query = "UPDATE users SET profile_pic = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    
    if (!$update_stmt) {
        echo json_encode(["success" => false, "message" => "Update query preparation failed"]);
        exit;
    }
    
    $update_stmt->bind_param("si", $upload_path, $user_id);
    
    if ($update_stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Profile picture updated successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Database update failed: " . $conn->error]);
    }
    
    $update_stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Failed to upload file"]);
}

$conn->close();
?>