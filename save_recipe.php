<?php
session_start();
header('Content-Type: application/json');
include 'db_connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "You must be logged in to save recipes"
    ]);
    exit;
}

// Get the request body
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['recipe_id']) || !isset($data['recipe_title'])) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request data"
    ]);
    exit;
}

$userId = $_SESSION['user_id'];
$recipeId = $data['recipe_id'];
$recipeTitle = $data['recipe_title'];
$recipeImage = isset($data['recipe_image']) ? $data['recipe_image'] : '';

// Check if recipe exists in database
$recipeCheckQuery = "SELECT recipe_id FROM saved_recipes WHERE user_id = ? AND recipe_id = ?";
$recipeCheckStmt = $conn->prepare($recipeCheckQuery);
$recipeCheckStmt->bind_param("ii", $userId, $recipeId);
$recipeCheckStmt->execute();
$recipeCheckResult = $recipeCheckStmt->get_result();

if ($recipeCheckResult->num_rows > 0) {
    // Recipe is already saved, remove it
    $deleteQuery = "DELETE FROM saved_recipes WHERE user_id = ? AND recipe_id = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bind_param("ii", $userId, $recipeId);

    if ($deleteStmt->execute()) {
        echo json_encode([
            "success" => true,
            "action" => "removed",
            "message" => "Recipe removed from saved items"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Error removing recipe: " . $conn->error
        ]);
    }
    $deleteStmt->close();
} else {
    // Recipe is not saved, so save it
    $insertQuery = "INSERT INTO saved_recipes (user_id, recipe_id, recipe_title, recipe_image, saved_date) VALUES (?, ?, ?, ?, NOW())";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bind_param("iiss", $userId, $recipeId, $recipeTitle, $recipeImage);

    if ($insertStmt->execute()) {
        echo json_encode([
            "success" => true,
            "action" => "saved",
            "message" => "Recipe saved successfully"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Error saving recipe: " . $conn->error
        ]);
    }
    $insertStmt->close();
}

$recipeCheckStmt->close();
$conn->close();
?>
