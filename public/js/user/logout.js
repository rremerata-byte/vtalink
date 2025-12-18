// Logout functionality
document.addEventListener('DOMContentLoaded', function() {
    performLogout();
});

// Perform logout operations
function performLogout() {
    // Clear session storage (order data, login state)
    sessionStorage.clear();
    
    // Clear login state from localStorage
    localStorage.removeItem('isLoggedIn');
    localStorage.removeItem('userEmail');
    
    // Note: We keep orderHistory in localStorage so users can still see their orders
    // If you want to clear order history too, uncomment the line below:
    // localStorage.removeItem('orderHistory');
    
    // Show logout animation
    animateLogout();
}

// Animate logout process
function animateLogout() {
    const logoutIcon = document.querySelector('.logout-icon');
    const logoutTitle = document.querySelector('.logout-title');
    
    // Animate icon
    if (logoutIcon) {
        logoutIcon.style.animation = 'wave 1s ease-in-out infinite';
    }
    
    // Show success checkmark after a moment
    setTimeout(() => {
        if (logoutTitle) {
            logoutTitle.textContent = 'Logged Out Successfully!';
            logoutTitle.style.color = '#28a745';
        }
    }, 1500);
}

