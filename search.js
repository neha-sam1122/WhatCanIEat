function saveSearchHistory(searchTerm) {
    // Get current search history
    let searchHistory = JSON.parse(localStorage.getItem("searchHistory")) || [];
    
    // Only save unique search terms
    if (!searchHistory.includes(searchTerm)) {
        // Add to the beginning (most recent first)
        searchHistory.unshift(searchTerm);
        
        // Limit to 10 recent searches
        if (searchHistory.length > 10) {
            searchHistory = searchHistory.slice(0, 10);
        }
        
        // Save back to localStorage
        localStorage.setItem("searchHistory", JSON.stringify(searchHistory));
    } else {
        // If term is already in history, move it to the top (most recent)
        const index = searchHistory.indexOf(searchTerm);
        searchHistory.splice(index, 1);
        searchHistory.unshift(searchTerm);
        localStorage.setItem("searchHistory", JSON.stringify(searchHistory));
    }
    
    // Update search history display if it exists
    updateSearchHistoryDisplay();
}

function updateSearchHistoryDisplay() {
    const historyContainer = document.getElementById("searchHistory");
    if (!historyContainer) return;
    
    let searchHistory = JSON.parse(localStorage.getItem("searchHistory")) || [];
    
    // Clear current history
    historyContainer.innerHTML = "";
    
    if (searchHistory.length === 0) {
        historyContainer.innerHTML = "<p>No recent searches</p>";
        return;
    }
    
    // Create heading
    const heading = document.createElement("h3");
    heading.textContent = "Recent Searches";
    historyContainer.appendChild(heading);
    
    // Create list
    const list = document.createElement("ul");
    list.className = "search-history-list";
    
    searchHistory.forEach(term => {
        const item = document.createElement("li");
        item.className = "search-history-item";
        
        const termSpan = document.createElement("span");
        termSpan.textContent = term;
        termSpan.className = "search-term";
        
        const searchButton = document.createElement("button");
        searchButton.innerHTML = '<i class="fas fa-search"></i>';
        searchButton.className = "search-again-btn";
        searchButton.addEventListener("click", function() {
            document.getElementById("searchInput").value = term;
            document.getElementById("searchButton").click();
        });
        
        item.appendChild(termSpan);
        item.appendChild(searchButton);
        list.appendChild(item);
    });
    
    historyContainer.appendChild(list);
}

document.getElementById("searchButton").addEventListener("click", function () {
    let ingredients = document.getElementById("searchInput").value;
    if (!ingredients) {
        alert("Please enter ingredients!");
        return;
    }
    
    // Save search term to history
    saveSearchHistory(ingredients);

    // Show loading spinner
    const loader = document.getElementById("loader");
    loader.style.display = "block";
    
    // Clear previous results
    document.getElementById("results").innerHTML = "";

    fetch("search.php?ingredients=" + encodeURIComponent(ingredients))
        .then(response => response.json())
        .then(data => {
            console.log("API Response:", data);
            
            // Hide loading spinner
            loader.style.display = "none";

            if (!Array.isArray(data)) {
                console.error("Expected an array but got:", data);
                document.getElementById("results").innerHTML = "<p>No recipes found.</p>";
                return;
            }

            let resultsDiv = document.getElementById("results");
            resultsDiv.innerHTML = ""; // Clear previous results

            if (data.length === 0) {
                resultsDiv.innerHTML = "<p>No recipes found with those ingredients. Try different ingredients!</p>";
                return;
            }

            data.forEach(recipe => {
                let recipeDiv = document.createElement("div");
                recipeDiv.classList.add("recipe-card");
                recipeDiv.innerHTML = `
                    <h3>${recipe.title}</h3>
                    <img src="${recipe.image}" alt="${recipe.title}" width="200">
                    <br>
                    <button class="view-recipe" data-id="${recipe.id}">View Full Recipe</button>
                `;
                resultsDiv.appendChild(recipeDiv);
            });

            // Add event listeners for "View Full Recipe" buttons
            document.querySelectorAll(".view-recipe").forEach(button => {
                button.addEventListener("click", function () {
                    let recipeId = this.getAttribute("data-id");
                    window.location.href = `recipe.html?id=${recipeId}`;
                });
            });
        })
        .catch(error => {
            console.error("Error fetching recipes:", error);
            // Hide loading spinner
            loader.style.display = "none";
            document.getElementById("results").innerHTML = "<p>Error fetching recipes. Please try again later.</p>";
        });
});

// Initialize search history display when the page loads
document.addEventListener("DOMContentLoaded", function() {
    updateSearchHistoryDisplay();
});