<?php
header('Content-Type: application/json');
include 'db_connection.php';

if (!isset($_GET['type']) || ($_GET['type'] !== 'most-rated' && $_GET['type'] !== 'most-saved')) {
    echo json_encode([
        "error" => "Invalid request type"
    ]);
    exit;
}

$type = $_GET['type'];
$result = [];

if ($type === 'most-rated') {
    // Get most rated recipes
    $query = "SELECT 
                recipe_id, 
                recipe_title, 
                COUNT(*) as rating_count, 
                AVG(rating) as average_rating,
                MAX(recipe_image) as recipe_image
              FROM recipe_ratings 
              GROUP BY recipe_id, recipe_title
              ORDER BY rating_count DESC, average_rating DESC
              LIMIT 10";
              
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    // Get most saved recipes
    $query = "SELECT 
                recipe_id, 
                recipe_title, 
                COUNT(*) as save_count,
                MAX(recipe_image) as recipe_image
              FROM saved_recipes 
              GROUP BY recipe_id, recipe_title
              ORDER BY save_count DESC
              LIMIT 10";
              
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

echo json_encode($result);
$stmt->close();
$conn->close();
?>