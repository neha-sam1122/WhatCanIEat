<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false, 
        "message" => "User not logged in"
    ]);
    exit;
}

include 'db_connection.php';

$user_id = $_SESSION['user_id'];

// Get user profile data
$query = "SELECT name, email, profile_pic FROM users WHERE id = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode([
        "success" => false, 
        "message" => "Query preparation failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Return user profile data including profile picture path
    echo json_encode([
        "success" => true,
        "name" => $row['name'],
        "email" => $row['email'],
        "profile_pic" => $row['profile_pic'] ? $row['profile_pic'] : null
    ]);
} else {
    echo json_encode([
        "success" => false, 
        "message" => "User not found"
    ]);
}

$stmt->close();
$conn->close();
?>