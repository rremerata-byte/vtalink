// Logout Page JavaScript

document.addEventListener('DOMContentLoaded', function() {
    console.log('Logout page loaded');
    
    const logoutButton = document.querySelector('.logout-button');
    const yesButton = document.querySelector('.yes-btn');
    const noButton = document.querySelector('.no-btn');
    const logoutCard = document.querySelector('.logout-card');
    
    // Function to clear any stored session data
    function clearSession() {
        // Clear localStorage
        localStorage.removeItem('isLoggedIn');
        localStorage.removeItem('userEmail');
        localStorage.removeItem('rememberMe');
        
        // Clear sessionStorage
        sessionStorage.clear();
        
        console.log('Session cleared');
    }
    
    // LOG OUT button - highlights the confirmation buttons
    if (logoutButton) {
        logoutButton.addEventListener('click', function() {
            // Add visual feedback
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 150);
            
            // Highlight confirmation buttons
            if (yesButton && noButton) {
                yesButton.style.animation = 'pulse 0.5s ease';
                noButton.style.animation = 'pulse 0.5s ease';
            }
        });
    }
    
    // YES button - confirm logout and exit
    if (yesButton) {
        yesButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Show loading state
            this.textContent = 'LOGGING OUT...';
            this.disabled = true;
            noButton.disabled = true;
            logoutButton.disabled = true;
            
            // Add exit animation
            if (logoutCard) {
                logoutCard.style.animation = 'fadeOut 0.5s ease forwards';
            }
            
            // Clear session data
            clearSession();
            
            // Redirect to login page after a short delay
            setTimeout(() => {
                window.location.href = 'index.html';
            }, 500);
        });
    }
    
    // NO button - cancel logout and return to dashboard
    if (noButton) {
        noButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add cancel animation
            if (logoutCard) {
                logoutCard.style.animation = 'slideOut 0.3s ease forwards';
            }
            
            // Redirect back to dashboard after animation
            setTimeout(() => {
                window.location.href = 'dashboard/index.html';
            }, 300);
        });
    }
});

