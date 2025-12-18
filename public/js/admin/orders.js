// Orders page functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('Orders page loaded');
    
    // Add interactivity to sidebar links
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Don't prevent default for Dashboard, Orders, Messages, Services, Settings links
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
    
    // Action button handlers for Customer Orders table
    const actionButtons = document.querySelectorAll('.action-btn');
    actionButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const customer = row.querySelector('td').textContent;
            const action = this.textContent;
            
            console.log(`${action} clicked for ${customer}`);
            
            if (action === 'View') {
                alert(`Viewing details for: ${customer}`);
            } else if (action === 'Start') {
                alert(`Starting order for: ${customer}`);
                // Update status to "In Process"
                const statusCell = row.querySelector('.status-badge');
                if (statusCell) {
                    statusCell.textContent = 'In Process';
                    statusCell.className = 'status-badge status-process';
                }
            } else if (action === 'Completed') {
                alert(`Marking order as completed for: ${customer}`);
                // Update status to "Completed"
                const statusCell = row.querySelector('.status-badge');
                if (statusCell) {
                    statusCell.textContent = 'Completed';
                    statusCell.className = 'status-badge status-completed';
                }
            }
        });
    });
    
    // Service button handlers for Customer Services table
    const serviceButtons = document.querySelectorAll('.service-btn');
    serviceButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const customer = row.querySelector('td').textContent;
            const action = this.textContent;
            
            console.log(`${action} clicked for ${customer}`);
            
            if (action === 'View') {
                alert(`Viewing details for: ${customer}`);
            } else if (action === 'Start') {
                alert(`Starting order for: ${customer}`);
            } else if (action === 'Completed' || action === 'Mark Paid') {
                alert(`Marked as ${action.toLowerCase()} for: ${customer}`);
            } else if (action === 'Design Preview') {
                alert(`Opening design preview for: ${customer}`);
            } else if (action === 'Close') {
                if (confirm(`Are you sure you want to close this order for ${customer}?`)) {
                    alert(`Order closed for: ${customer}`);
                }
            }
        });
    });
});
