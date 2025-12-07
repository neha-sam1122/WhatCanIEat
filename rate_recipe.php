<?php
session_start();
require 'db_connection.php'; // Ensure this file contains correct DB connection setup

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['recipe_id'], $data['rating'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$recipe_id = intval($data['recipe_id']);
$user_id = $_SESSION['user_id'] ?? null; // Ensure session is started
$rating = floatval($data['rating']);



// Insert or update the rating
$stmt = $conn->prepare("INSERT INTO ratings (user_id, recipe_id, rating) VALUES (?, ?, ?) 
                        ON DUPLICATE KEY UPDATE rating = VALUES(rating)");
$stmt->bind_param("iid", $user_id, $recipe_id, $rating);
if ($stmt->execute()) {
    // Calculate new average rating
    $result = $conn->query("SELECT AVG(rating) AS avg_rating FROM ratings WHERE recipe_id = $recipe_id");
    $avg_rating = $result->fetch_assoc()['avg_rating'];

    echo json_encode(['success' => true, 'average_rating' => number_format($avg_rating, 1)]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
$stmt->close();
$conn->close();
?>
