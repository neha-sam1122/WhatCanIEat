// Smooth scrolling for "View Services" button
document.addEventListener("DOMContentLoaded", function() {
    // Original code for view services button
    const viewServicesBtn = document.getElementById("viewServicesBtn");
    if (viewServicesBtn) {
        viewServicesBtn.addEventListener("click", function() {
            document.getElementById("services").scrollIntoView({ behavior: "smooth" });
        });
    }
    
    // Alternate button with class "btn" (from your index.php)
    const btnElement = document.querySelector(".btn");
    if (btnElement) {
        btnElement.addEventListener("click", function(event) {
            event.preventDefault();
            document.querySelector("#services").scrollIntoView({ behavior: "smooth" });
        });
    }

    // Services section animation
    const servicesSection = document.getElementById("services");
    if (servicesSection) {
        function revealServices() {
            const scrollPosition = window.scrollY + window.innerHeight;
            const sectionTop = servicesSection.offsetTop;

            if (scrollPosition > sectionTop + 100) {
                servicesSection.classList.add("show-services");
            }
        }

        window.addEventListener("scroll", revealServices);
        revealServices();
    }
    
    // Check user login status
    checkUserLogin();
});

// Function to navigate to different pages
function navigateTo(page) {
    window.location.href = page;
}

// Function to check user login status and update UI
function checkUserLogin() {
    fetch("fetch_profile.php")
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Create profile elements
                const authContainer = document.getElementById('auth-container');
                if (!authContainer) return;
                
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