<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php';

// Default response if not logged in
$response = ["is_saved" => false];

// Check if user is logged in
if (isset($_SESSION['user_id']) && isset($_GET['recipe_id'])) {
    $userId = $_SESSION['user_id'];
    $recipeId = $_GET['recipe_id'];
    
    // Check if recipe is saved by this user
    $query = "SELECT id FROM saved_recipes WHERE user_id = ? AND recipe_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $userId, $recipeId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $response["is_saved"] = true;
    }
    
    $stmt->close();
}

echo json_encode($response);
$conn->close();
?>