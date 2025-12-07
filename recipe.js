// Global variables
let currentRecipe = null;
let recipeIsSaved = false; // Track saved state globally

document.addEventListener("DOMContentLoaded", function () {
    let params = new URLSearchParams(window.location.search);
    let recipeId = params.get("id");

    if (!recipeId) {
        showMessage("Invalid recipe ID.", "error");
        return;
    }

    checkLoginStatus();

    document.getElementById('loadingIndicator').style.display = 'flex';
    document.getElementById('recipeContent').style.display = 'none';

    fetchRecipeDetails(recipeId);
    setupEventListeners();
});

function checkLoginStatus() {
    // Function code unchanged
}

function checkSavedStatus(recipeId) {
    fetch(`check_saved.php?recipeId=${recipeId}`)
        .then(response => response.json())
        .then(data => {
            recipeIsSaved = data.saved;
            updateSaveButtonState();
        })
        .catch(error => console.error("Error checking saved status:", error));
}

function setupEventListeners() {
    document.getElementById('saveRecipeBtn').addEventListener('click', function () {
        if (!currentRecipe) {
            showMessage("Recipe not loaded yet.", "error");
            return;
        }
        toggleSaveRecipe(currentRecipe.id, currentRecipe.title, currentRecipe.image);
    });
}

function saveViewedRecipe(recipe) {
    let viewedRecipes = JSON.parse(localStorage.getItem("viewedRecipes")) || [];
    if (!viewedRecipes.some(r => r.id === recipe.id)) {
        viewedRecipes.unshift({
            id: recipe.id,
            title: recipe.title,
            image: recipe.image,
            timestamp: new Date().toISOString()
        });
        if (viewedRecipes.length > 10) {
            viewedRecipes = viewedRecipes.slice(0, 10);
        }
        localStorage.setItem("viewedRecipes", JSON.stringify(viewedRecipes));
    }
}

function fetchRecipeDetails(recipeId) {
    if (!recipeId) {
        showMessage("Invalid recipe ID.", "error");
        return;
    }

    fetch(`search.php?recipeId=${recipeId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('loadingIndicator').style.display = 'none';
            document.getElementById('recipeContent').style.display = 'block';
            currentRecipe = data;

            document.getElementById("recipeImage").src = data.image || "placeholder.jpg";
            document.getElementById("recipeTitle").innerText = data.title || "No title available";
            
            let ingredientsList = document.getElementById("recipeIngredients");
            ingredientsList.innerHTML = "";
            if (Array.isArray(data.extendedIngredients)) {
                data.extendedIngredients.forEach(ingredient => {
                    let li = document.createElement("li");
                    li.innerText = ingredient.original;
                    ingredientsList.appendChild(li);
                });
            } else {
                ingredientsList.innerHTML = "<li>No ingredients provided.</li>";
            }

            document.getElementById("recipeInstructions").innerHTML = data.instructions || "No instructions provided.";

            // ✅ Show the action buttons (Save only)
            document.querySelector('.action-buttons').style.display = 'block';
            
            saveViewedRecipe(data);
            checkLoginStatus();
            checkSavedStatus(currentRecipe.id);
        })
        .catch(error => {
            console.error("Error fetching recipe:", error);
            document.getElementById('loadingIndicator').style.display = 'none';
            document.getElementById('recipeContent').style.display = 'block';
            showMessage("Error loading recipe. Please try again.", "error");
        });
}

function toggleSaveRecipe(recipeId, recipeTitle, recipeImage) {
    fetch('save_recipe.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ recipe_id: recipeId, recipe_title: recipeTitle, recipe_image: recipeImage })
    })
        .then(response => response.json())
        .then(data => {
            recipeIsSaved = (data.action === 'saved');
            updateSaveButtonState();
            showMessage(data.message, "success");
        })
        .catch(error => {
            showMessage("Error saving recipe. Please try again.", "error");
            updateSaveButtonState();
        });
}

function updateSaveButtonState() {
    const saveBtn = document.getElementById('saveRecipeBtn');
    if (recipeIsSaved) {
        saveBtn.innerHTML = '<i class="fas fa-bookmark"></i> Saved';
    } else {
        saveBtn.innerHTML = '<i class="far fa-bookmark"></i> Save Recipe';
    }
}

function showMessage(text, type) {
    const messageElement = document.getElementById('message');
    messageElement.textContent = text;
    messageElement.className = `message ${type}`;
    messageElement.style.display = 'block';

    clearTimeout(messageElement.timer);  // Clear existing timer
    messageElement.timer = setTimeout(() => {
        messageElement.style.display = 'none';
    }, 3000);
}

function goBack() {
    window.location.href = 'search.html';
}
