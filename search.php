<?php
header('Content-Type: application/json');
$apiKey = "e1fb39e09c5645cca1e4bc92b2e3a3c8";

if (isset($_GET['ingredients'])) {
    $ingredients = urlencode($_GET['ingredients']);
    $apiUrl = "https://api.spoonacular.com/recipes/findByIngredients?ingredients=$ingredients&number=5&apiKey=$apiKey";

    $response = file_get_contents($apiUrl);

    if ($response === FALSE) {
        echo json_encode(["error" => "Failed to fetch data from API"]);
        exit;
    }

    $data = json_decode($response, true);

    if (!is_array($data)) {
        echo json_encode(["error" => "Invalid response from API"]);
        exit;
    }

    echo json_encode($data);
    exit;
}

// Fetch full recipe details
if (isset($_GET['recipeId'])) {
    $recipeId = $_GET['recipeId'];
$apiUrl = "https://api.spoonacular.com/recipes/$recipeId/information?includeNutrition=false&apiKey=$apiKey";

    $response = file_get_contents($apiUrl);
    if ($response === FALSE) {
        echo json_encode(["error" => "Failed to fetch recipe"]);
        exit;
    }

    echo $response;
    exit;
}
?>
