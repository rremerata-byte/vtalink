// Messages page functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('Messages page loaded');
    
    // Add interactivity to sidebar links
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Don't prevent default for navigation links
            if (this.textContent === 'Dashboard' || this.textContent === 'Orders' || this.textContent === 'Messages' || this.textContent === 'Services' || this.textContent === 'Settings' || this.textContent === 'Recent Activities') {
                // Allow navigation
                return;
            }
            e.preventDefault();
        });
    });
    
    // Add interactivity to header navigation
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Allow navigation for all valid pages
            if (this.href.includes('index.html') || this.href.includes('orders.html') || this.href.includes('messages.html') || this.href.includes('services.html') || this.href.includes('settings.html') || this.href.includes('activities.html') || this.href.includes('logout.html') || this.href.includes('login/index.html')) {
                // Allow navigation
                return;
            }
            e.preventDefault();
            console.log('Navigating to:', this.textContent);
        });
    });
});
