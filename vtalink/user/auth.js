// Authentication utility functions
// Check if user is logged in
function isLoggedIn() {
    return localStorage.getItem('isLoggedIn') === 'true';
}

// Get logged in user email
function getUserEmail() {
    return localStorage.getItem('userEmail') || '';
}

// Update navigation based on login state
function updateNavigation() {
    const navLinks = document.querySelectorAll('.nav-links, .nav-list');
    
    navLinks.forEach(nav => {
        const loginLink = nav.querySelector('a[href="login.html"]');
        if (loginLink) {
            if (isLoggedIn()) {
                // Change LOG IN to LOG OUT
                loginLink.textContent = 'LOG OUT';
                loginLink.href = 'logout.html';
                loginLink.classList.add('logout-link');
            } else {
                // Keep LOG IN
                loginLink.textContent = 'LOG IN';
                loginLink.href = 'login.html';
                loginLink.classList.remove('logout-link');
            }
        }
    });

    // Show/hide logout buttons in headers
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutBtnHeader = document.getElementById('logoutBtnHeader');
    
    if (logoutBtn) {
        logoutBtn.style.display = isLoggedIn() ? 'flex' : 'none';
    }
    
    if (logoutBtnHeader) {
        logoutBtnHeader.style.display = isLoggedIn() ? 'flex' : 'none';
    }
}

// Initialize navigation on page load
document.addEventListener('DOMContentLoaded', function() {
    updateNavigation();
});

// Update navigation when DOM is ready (for pages that load scripts early)
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', updateNavigation);
} else {
    updateNavigation();
}

