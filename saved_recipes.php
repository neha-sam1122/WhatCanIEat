<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db_connection.php'; // Include database connection

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM saved_recipes WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saved Recipes - WhatCanIEat</title>
    <link rel="stylesheet" href="search.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .saved-recipes-container {
            width: 90%;
            max-width: 1200px;
            margin: 100px auto 30px;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
            color: black;
        }

        .recipe-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .recipe-item {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        .recipe-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .recipe-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .recipe-info {
            padding: 15px;
        }

        .recipe-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            height: 44px;
        }

        .recipe-actions {
            display: flex;
            margin-top: 10px;
        }

        .view-button, .remove-button {
            flex: 1;
            text-align: center;
            padding: 8px 0;
            color: white;
            border: none;
            text-decoration: none;
            transition: background 0.3s ease;
            cursor: pointer;
        }

        .view-button {
            background: #4CAF50;
            border-radius: 0 0 0 8px;
        }

        .view-button:hover {
            background: #3d8b40;
        }

        .remove-button {
            background: #f44336;
            border-radius: 0 0 8px 0;
        }

        .remove-button:hover {
            background: #d32f2f;
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            padding: 10px 0;
            display: flex;
            justify-content: space-around;
            box-shadow: 0px -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }
        
        .nav-item {
            text-align: center;
            color: #000000;
            cursor: pointer;
            padding: 5px 10px;
        }
        
        .nav-item.active {
            font-weight: bold;
            color: #4CAF50;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .back-button {
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            display: flex;
            align-items: center;
            font-size: 16px;
        }

        .back-button i {
            margin-right: 5px;
        }
        
        .no-recipes {
            text-align: center;
            padding: 50px;
            color: #666;
        }

        .no-recipes i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .saved-recipes-container {
                width: 95%;
                padding: 20px;
                margin-top: 80px;
            }
            
            .recipe-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 15px;
            }
            
            .recipe-image {
                height: 140px;
            }
            
            .recipe-title {
                font-size: 14px;
                height: 38px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">WhatCanIEat</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#">How It Works</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </nav>
        <button id="authButton" class="contact-btn">LOGOUT</button>
    </header>

    <div class="saved-recipes-container">
        <div class="page-header">
            <button class="back-button" onclick="goBack()">
                <i class="fas fa-arrow-left"></i> Back
            </button>
            <h1>Your Saved Recipes</h1>
            <div></div> <!-- Empty div for flex spacing -->
        </div>

        <?php if ($result->num_rows > 0) { ?>
            <div class="recipe-grid">
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <div class="recipe-item" data-id="<?= $row['recipe_id'] ?>">
                        <img src="<?= htmlspecialchars($row['recipe_image']) ?>" alt="<?= htmlspecialchars($row['recipe_title']) ?>" class="recipe-image" onerror="this.src='default-recipe.jpg'">
                        <div class="recipe-info">
                            <div class="recipe-title"><?= htmlspecialchars($row['recipe_title']) ?></div>
                        </div>
                        <div class="recipe-actions">
                            <a href="recipe.html?id=<?= $row['recipe_id'] ?>" class="view-button">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <button class="remove-button" onclick="removeRecipe(<?= $row['recipe_id'] ?>)">
                                <i class="fas fa-trash-alt"></i> Remove
                            </button>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="no-recipes">
                <i class="fas fa-bookmark"></i>
                <p>You haven't saved any recipes yet!</p>
                <p>Start exploring and save recipes you love.</p>
                <a href="search.html" style="color: #4CAF50; text-decoration: none; display: inline-block; margin-top: 15px; font-weight: bold;">
                    <i class="fas fa-search"></i> Search Recipes
                </a>
            </div>
        <?php } ?>
    </div>

    <div class="bottom-nav">
        <div class="nav-item" onclick="window.location.href='index.php'">
            <i class="fas fa-home"></i> Home
        </div>
        <div class="nav-item" onclick="window.location.href='search.html'">
            <i class="fas fa-search"></i> Search
        </div>
        <div class="nav-item active" onclick="window.location.href='profile.html'">
            <i class="fas fa-user"></i> Profile
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
        
        function removeRecipe(recipeId) {
    if (confirm('Are you sure you want to remove this recipe from your saved list?')) {
        // Get the recipe title from the DOM
        const recipeElement = document.querySelector(`.recipe-item[data-id="${recipeId}"]`);
        const recipeTitle = recipeElement.querySelector('.recipe-title').textContent;
        
        fetch('save_recipe.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                recipe_id: recipeId,
                recipe_title: recipeTitle
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.action === "removed") {
                // Remove the recipe item from DOM
                if (recipeElement) {
                    recipeElement.remove();
                    
                    // Check if there are no more recipes
                    const recipeGrid = document.querySelector('.recipe-grid');
                    if (recipeGrid && recipeGrid.children.length === 0) {
                        const container = document.querySelector('.saved-recipes-container');
                        container.innerHTML = `
                            <div class="page-header">
                                <button class="back-button" onclick="goBack()">
                                    <i class="fas fa-arrow-left"></i> Back
                                </button>
                                <h1>Your Saved Recipes</h1>
                                <div></div>
                            </div>
                            <div class="no-recipes">
                                <i class="fas fa-bookmark"></i>
                                <p>You haven't saved any recipes yet!</p>
                                <p>Start exploring and save recipes you love.</p>
                                <a href="search.html" style="color: #4CAF50; text-decoration: none; display: inline-block; margin-top: 15px; font-weight: bold;">
                                    <i class="fas fa-search"></i> Search Recipes
                                </a>
                            </div>
                        `;
                    }
                }
            } else {
                alert(data.message || 'Error removing recipe');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error connecting to server');
        });
    }
}
    </script>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>