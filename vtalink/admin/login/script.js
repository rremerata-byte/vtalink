// Store valid credentials
const VALID_EMAIL = 'pcompe@ssct.edu.ph';
const VALID_PASSWORD = 'lykaapple02';

// Get form elements
const loginForm = document.getElementById('loginForm');
const emailInput = document.getElementById('email');
const passwordInput = document.getElementById('password');
const rememberMeCheckbox = document.getElementById('rememberMe');

// Handle form submission
loginForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = emailInput.value.trim();
    const password = passwordInput.value;
    
    // Remove any existing error/success messages
    removeMessage();
    
    // Allow login without validation
    // Successful login
    showMessage('Login successful! Redirecting...', 'success');
    
    // Set authentication flag
    sessionStorage.setItem('isLoggedIn', 'true');
    sessionStorage.setItem('userEmail', email || 'admin@vtalink.com');
    
    // Handle remember me functionality
    if (rememberMeCheckbox.checked) {
        localStorage.setItem('rememberedEmail', email);
    } else {
        localStorage.removeItem('rememberedEmail');
    }
    
    // Redirect to dashboard after 1.5 seconds
    setTimeout(() => {
        window.location.href = '../dashboard/index.html';
    }, 1500);
});

// Function to show error or success messages
function showMessage(message, type) {
    const messageDiv = document.createElement('div');
    messageDiv.className = type === 'error' ? 'error-message' : 'success-message';
    messageDiv.textContent = message;
    
    // Insert message after the form
    loginForm.parentNode.insertBefore(messageDiv, loginForm.nextSibling);
}

// Function to remove messages
function removeMessage() {
    const existingMessage = loginForm.parentNode.querySelector('.error-message, .success-message');
    if (existingMessage) {
        existingMessage.remove();
    }
}

// Check if there's a remembered email on page load
window.addEventListener('load', function() {
    const rememberedEmail = localStorage.getItem('rememberedEmail');
    if (rememberedEmail) {
        emailInput.value = rememberedEmail;
        rememberMeCheckbox.checked = true;
    }
});
