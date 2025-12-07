<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MealMatch Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
       /* Styles for user profile in header */
.user-profile-container {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.user-profile-pic {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background-color: #e0e0e0;
    background-position: center;
    background-size: cover;
}

.user-name {
    color: black;
    font-weight: bold;
}
    </style>
</head>
<body>

   <!-- Header -->
   <header>
        <div class="logo"><img src="logo.png" alt="MealMatch Logo">
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </nav>
        <!-- Login button is shown by default -->
        <div id="auth-container">
            <button id="login-btn" class="contact-btn" onclick="navigateTo('login.html')">LOGIN</button>
        </div>
    </header>

    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-content">
            <h1>WhatCanIEat</h1>
            <p>Find recipes with what you have!</p>
            <a href="#services" class="btn">View Services</a>
        </div>
    </div>

    <!-- White Background to Separate Sections -->
    <section class="content-section"></section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <h2>Our Services</h2>
        <div class="services-container">
            <!-- Service Card 1: Ingredient Matcher -->
            <a href="search.html" class="service-card">
                <img src="ingredient_matcher.jpg" alt="Ingredient Matcher">
                <h3>Ingredient Matcher</h3>
                <p>Find recipes based on your available ingredients.</p>
            </a>

            <!-- Service Card 2: User Profile -->
            <a href="profile.html" class="service-card">
                <img src="cook.jpg" alt="User Profile">
                <h3>User Profile</h3>
                <p>Manage your saved recipes and preferences.</p>
            </a>

            <!-- Service Card 3: Most-Rated Recipes -->
            <a href="top_recipes.html" class="service-card">
                <img src="chefs_kiss.jpg" alt="Most-Rated Recipes">
                <h3>Most-Rated Recipes</h3>
                <p>Explore the top-rated recipes by other users.</p>
            </a>
        </div>
    </section>

    <!-- JavaScript -->
    <script>
        // Function to navigate to different pages
        function navigateTo(page) {
            window.location.href = page;
        }
        
        // Check if user is logged in and update the header on page load
        document.addEventListener('DOMContentLoaded', function() {
            checkUserLogin();
        });
        
        // Function to check user login status
        function checkUserLogin() {
            fetch("fetch_profile.php")
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Create profile elements
                        const authContainer = document.getElementById('auth-container');
                        
                        // Clear the container
                        authContainer.innerHTML = '';
                        
                        // Create the profile container
                        const profileContainer = document.createElement('div');
                        profileContainer.className = 'user-profile-container';
                        profileContainer.onclick = () => navigateTo('profile.html');
                        
                        // Create profile picture
                        const profilePic = document.createElement('div');
                        profilePic.className = 'user-profile-pic';
                        profilePic.style.backgroundImage = `url('${data.profile_pic || "default-avatar.png"}')`;
                        
                        // Create username element
                        const userName = document.createElement('span');
                        userName.className = 'user-name';
                        userName.textContent = data.name;
                        
                        // Add elements to the DOM
                        profileContainer.appendChild(profilePic);
                        profileContainer.appendChild(userName);
                        authContainer.appendChild(profileContainer);
                    }
                })
                .catch(error => {
                    console.error("Error fetching profile:", error);
                });
        }
        
        // Smooth scrolling for "View Services" button
        document.querySelector(".btn").addEventListener("click", function(event) {
            event.preventDefault();
            document.querySelector("#services").scrollIntoView({ behavior: "smooth" });
        });
    </script>

    <footer>
        <p>&copy; 2025 MealMatch. All rights reserved.</p>
    </footer>

</body>
</html>