<?php
// save_recipe.php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in to save recipes"
    ]);
    exit;
}

include 'db_connection.php';

// Get the JSON data from the request
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['recipe_id']) || !isset($data['recipe_title'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required data"
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = $data['recipe_id'];
$recipe_title = $data['recipe_title'];
$recipe_image = $data['recipe_image'] ?? '';

// Check if recipe is already saved
$checkQuery = "SELECT * FROM saved_recipes WHERE user_id = ? AND recipe_id = ?";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bind_param("ii", $user_id, $recipe_id);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    // Recipe already saved, so remove it
    $deleteQuery = "DELETE FROM saved_recipes WHERE user_id = ? AND recipe_id = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bind_param("ii", $user_id, $recipe_id);
    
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
    // Save the recipe
    $insertQuery = "INSERT INTO saved_recipes (user_id, recipe_id, recipe_title, recipe_image) VALUES (?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bind_param("iiss", $user_id, $recipe_id, $recipe_title, $recipe_image);
    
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

$checkStmt->close();
$conn->close();
?>

<?php
// rate_recipe.php
session_start();
include 'db_connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Please log in to rate recipes"
    ]);
    exit;
}

// Get the JSON data from the request
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['recipe_id']) || !isset($data['rating']) || !isset($data['recipe_title'])) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required data"
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];
$recipe_id = $data['recipe_id'];
$rating = $data['rating'];
$recipe_title = $data['recipe_title'];

// Validate rating
if ($rating < 1 || $rating > 5) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid rating. Must be between 1 and 5."
    ]);
    exit;
}

// Check if user has already rated this recipe
$checkQuery = "SELECT * FROM recipe_ratings WHERE user_id = ? AND recipe_id = ?";
$checkStmt = $conn->prepare($checkQuery);
$checkStmt->bind_param("ii", $user_id, $recipe_id);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    // Update existing rating
    $updateQuery = "UPDATE recipe_ratings SET rating = ?, rated_date = CURRENT_TIMESTAMP WHERE user_id = ? AND recipe_id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("iii", $rating, $user_id, $recipe_id);
    
    if ($updateStmt->execute()) {
        $success = true;
        $message = "Rating updated successfully";
    } else {
        $success = false;
        $message = "Error updating rating: " . $conn->error;
    }
    $updateStmt->close();
} else {
    // Insert new rating
    $insertQuery = "INSERT INTO recipe_ratings (user_id, recipe_id, recipe_title, rating) VALUES (?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bind_param("iisi", $user_id, $recipe_id, $recipe_title, $rating);
    
    if ($insertStmt->execute()) {
        $success = true;
        $message = "Rating submitted successfully";
    } else {
        $success = false;
        $message = "Error submitting rating: " . $conn->error;
    }
    $insertStmt->close();
}

// Get average rating for this recipe
$avgQuery = "SELECT AVG(rating) as average_rating FROM recipe_ratings WHERE recipe_id = ?";
$avgStmt = $conn->prepare($avgQuery);
$avgStmt->bind_param("i", $recipe_id);
$avgStmt->execute();
$avgResult = $avgStmt->get_result();
$avgRow = $avgResult->fetch_assoc();
$averageRating = $avgRow['average_rating'];

echo json_encode([
    "success" => $success,
    "message" => $message,
    "average_rating" => $averageRating
]);

$checkStmt->close();
$avgStmt->close();
$conn->close();
?>

<?php
// check_saved.php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "is_saved" => false
    ]);
    exit;
}

if (!isset($_GET['recipe_id'])) {
    echo json_encode([
        "error" => "Missing recipe ID"
    ]);
    exit;
}

include 'db_connection.php';

$user_id = $_SESSION['user_id'];
$recipe_id = $_GET['recipe_id'];

$query = "SELECT * FROM saved_recipes WHERE user_id = ? AND recipe_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

echo json_encode([
    "is_saved" => ($result->num_rows > 0)
]);

$stmt->close();
$conn->close();
?>

<?php
// check_rating.php
session_start();
header('Content-Type: application/json');

if (!isset($_GET['recipe_id'])) {
    echo json_encode([
        "error" => "Missing recipe ID"
    ]);
    exit;
}

include 'db_connection.php';

$recipe_id = $_GET['recipe_id'];
$response = array();

// Get user's rating if logged in
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $userQuery = "SELECT rating FROM recipe_ratings WHERE user_id = ? AND recipe_id = ?";
    $userStmt = $conn->prepare($userQuery);
    $userStmt->bind_param("ii", $user_id, $recipe_id);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    
    if ($userRow = $userResult->fetch_assoc()) {
        $response['user_rating'] = $userRow['rating'];
    }
    
    $userStmt->close();
}

// Get average rating
$avgQuery = "SELECT AVG(rating) as average_rating FROM recipe_ratings WHERE recipe_id = ?";
$avgStmt = $conn->prepare($avgQuery);
$avgStmt->bind_param("i", $recipe_id);
$avgStmt->execute();
$avgResult = $avgStmt->get_result();

if ($avgRow = $avgResult->fetch_assoc()) {
    $response['average_rating'] = $avgRow['average_rating'];
}

$avgStmt->close();
$conn->close();

echo json_encode($response);
?>