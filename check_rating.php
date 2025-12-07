<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php';

// Default response
$response = [
    "user_rating" => null,
    "average_rating" => null
];

// Check for recipe_id parameter
if (isset($_GET['recipe_id'])) {
    $recipeId = $_GET['recipe_id'];
    
    // Get average rating for this recipe
    $avgQuery = "SELECT AVG(rating) as average_rating FROM recipe_ratings WHERE recipe_id = ?";
    $avgStmt = $conn->prepare($avgQuery);
    $avgStmt->bind_param("i", $recipeId);
    $avgStmt->execute();
    $avgResult = $avgStmt->get_result()->fetch_assoc();
    
    if ($avgResult && $avgResult['average_rating']) {
        $response["average_rating"] = $avgResult['average_rating'];
    }
    $avgStmt->close();
    
    // If user is logged in, get their rating
    if (isset($_SESSION['user_id'])) {
        $userId = $_SESSION['user_id'];
        
        $userQuery = "SELECT rating FROM recipe_ratings WHERE user_id = ? AND recipe_id = ?";
        $userStmt = $conn->prepare($userQuery);
        $userStmt->bind_param("ii", $userId, $recipeId);
        $userStmt->execute();
        $userResult = $userStmt->get_result()->fetch_assoc();
        
        if ($userResult) {
            $response["user_rating"] = $userResult['rating'];
        }
        $userStmt->close();
    }
}

echo json_encode($response);
$conn->close();
?>