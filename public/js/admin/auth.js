// Authentication check - redirect to login if not authenticated
(function() {
    // Check if user is logged in
    const isLoggedIn = sessionStorage.getItem('isLoggedIn');
    
    if (!isLoggedIn || isLoggedIn !== 'true') {
        // User is not logged in, redirect to login page
        window.location.href = '../login/index.html';
    }
})();
