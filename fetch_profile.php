<?php
session_start();
header('Content-Type: application/json');

error_log("Fetching profile for User ID: " . ($_SESSION['user_id'] ?? 'Not Set'));

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "User not logged in"]);
    exit;
}

include 'db_connection.php';

$user_id = $_SESSION['user_id'];

// Updated query to include profile_pic
$query = "SELECT name, email, profile_pic FROM users WHERE id = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die(json_encode(["success" => false, "message" => "Query preparation failed"]));
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode([
        "success" => true, 
        "name" => $user['name'], 
        "email" => $user['email'],
        "profile_pic" => $user['profile_pic'] ? $user['profile_pic'] : 'default-avatar.png'
    ]);
} else {
    error_log("User not found in database.");
    echo json_encode(["success" => false, "message" => "User not found"]);
}

$stmt->close();
$conn->close();
?>