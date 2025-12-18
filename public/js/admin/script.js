// Dashboard functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard loaded');
    
    // Add interactivity to sidebar links - let them navigate naturally
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Don't prevent default for Dashboard, Orders, Messages, Services, User Settings, Recent Activity links
            if (this.textContent === 'Dashboard' || this.textContent === 'Orders' || this.textContent === 'Messages' || this.textContent === 'Services' || this.textContent === 'Settings' || this.textContent === 'User Settings' || this.textContent === 'Recent Activity') {
                // Allow navigation
                return;
            }
            e.preventDefault();
        });
    });
    
    // Add interactivity to header navigation - let them navigate naturally
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Allow navigation for Orders, Messages, Services, Settings, Activities, and Logout
            if (this.href.includes('index.html') || this.href.includes('orders.html') || this.href.includes('messages.html') || this.href.includes('services.html') || this.href.includes('settings.html') || this.href.includes('activities.html') || this.href.includes('logout.html') || this.href.includes('login/index.html')) {
                // Allow navigation
                return;
            }
            e.preventDefault();
            console.log('Navigating to:', this.textContent);
        });
    });
    
    // Filter functionality
    const filterSelect = document.querySelector('.filter-select');
    filterSelect.addEventListener('change', function() {
        console.log('Filter changed to:', this.value);
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-input');
    searchInput.addEventListener('input', function(e) {
        if (e.target.value.length >= 3) {
            console.log('Searching for:', e.target.value);
        }
    });
    
    // Reset button functionality
    const resetButton = document.querySelector('.reset-button');
    resetButton.addEventListener('click', function() {
        filterSelect.value = 'All';
        searchInput.value = '';
        console.log('Filters reset');
    });
});
