// Service click handler
document.addEventListener('DOMContentLoaded', function() {
    const serviceItems = document.querySelectorAll('.service-item');
    
    serviceItems.forEach(item => {
        item.addEventListener('click', function() {
            const service = this.getAttribute('data-service');
            handleServiceClick(service);
        });
    });

    // Search functionality
    const searchBar = document.getElementById('searchBar');
    if (searchBar) {
        searchBar.addEventListener('input', function() {
            handleSearch(this.value);
        });

        searchBar.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                handleSearch(this.value);
            }
        });
    }

    // Add animation on page load
    animateServices();
});

// Handle service click
function handleServiceClick(service) {
    const serviceNames = {
        'tarpaulin': 'Tarpaulin/Canvass Printing',
        'plaques': 'Plaques',
        'photo-print': 'Photo Print',
        'stickers': 'Stickers',
        'full-sublimation': 'Full Sublimation'
    };

    const serviceName = serviceNames[service] || service;
    
    // Redirect to tarpaulin-canvas page if tarpaulin service is clicked
    if (service === 'tarpaulin') {
        window.location.href = 'tarpaulin-canvas.html';
        return;
    }
    
    // Redirect to plaques page if plaques service is clicked
    if (service === 'plaques') {
        window.location.href = 'plaques.html';
        return;
    }
    
    // Redirect to photo-print page if photo-print service is clicked
    if (service === 'photo-print') {
        window.location.href = 'photo-print.html';
        return;
    }
    
    // Redirect to stickers page if stickers service is clicked
    if (service === 'stickers') {
        window.location.href = 'stickers.html';
        return;
    }
    
    // Redirect to full-sublimation page if full-sublimation service is clicked
    if (service === 'full-sublimation') {
        window.location.href = 'full-sublimation.html';
        return;
    }
    
    // Show confirmation or navigate for other services
    const confirmed = confirm(`You selected: ${serviceName}\n\nWould you like to proceed with this service?`);
    
    if (confirmed) {
        // You can add navigation logic here
        // For example, redirect to a service details page or show a form
        console.log(`Selected service: ${serviceName}`);
        
        // Example: Show service details or redirect
        // window.location.href = `service-details.html?service=${service}`;
        
        // Or show a modal/form for the selected service
        showServiceForm(service, serviceName);
    }
}

// Handle search
function handleSearch(query) {
    const serviceItems = document.querySelectorAll('.service-item');
    const searchTerm = query.toLowerCase().trim();
    
    if (searchTerm === '') {
        // Show all services
        serviceItems.forEach(item => {
            item.style.display = 'flex';
            item.style.opacity = '1';
        });
        return;
    }

    // Filter services based on search
    serviceItems.forEach(item => {
        const serviceName = item.querySelector('.service-name').textContent.toLowerCase();
        
        if (serviceName.includes(searchTerm)) {
            item.style.display = 'flex';
            item.style.opacity = '1';
            item.style.transform = 'scale(1)';
        } else {
            item.style.display = 'none';
            item.style.opacity = '0';
            item.style.transform = 'scale(0.8)';
        }
    });
}

// Show service form/modal
function showServiceForm(service, serviceName) {
    // Create a simple form/modal
    const formHTML = `
        <div id="serviceModal" style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        ">
            <div style="
                background: white;
                padding: 30px;
                border-radius: 10px;
                max-width: 500px;
                width: 90%;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            ">
                <h2 style="margin-bottom: 20px; color: #333;">Service Request: ${serviceName}</h2>
                <form id="serviceRequestForm">
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; color: #333;">Your Name:</label>
                        <input type="text" required style="
                            width: 100%;
                            padding: 10px;
                            border: 1px solid #ddd;
                            border-radius: 5px;
                            font-size: 14px;
                        ">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; color: #333;">Contact Email:</label>
                        <input type="email" required style="
                            width: 100%;
                            padding: 10px;
                            border: 1px solid #ddd;
                            border-radius: 5px;
                            font-size: 14px;
                        ">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; color: #333;">Details/Requirements:</label>
                        <textarea rows="4" style="
                            width: 100%;
                            padding: 10px;
                            border: 1px solid #ddd;
                            border-radius: 5px;
                            font-size: 14px;
                            font-family: Arial, sans-serif;
                        "></textarea>
                    </div>
                    <div style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button type="button" onclick="closeServiceModal()" style="
                            padding: 10px 20px;
                            background: #f5f5f5;
                            border: 1px solid #ddd;
                            border-radius: 5px;
                            cursor: pointer;
                            font-size: 14px;
                        ">Cancel</button>
                        <button type="submit" style="
                            padding: 10px 20px;
                            background: #E94E9F;
                            color: white;
                            border: none;
                            border-radius: 5px;
                            cursor: pointer;
                            font-size: 14px;
                        ">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    `;

    // Remove existing modal if any
    const existingModal = document.getElementById('serviceModal');
    if (existingModal) {
        existingModal.remove();
    }

    // Add modal to page
    document.body.insertAdjacentHTML('beforeend', formHTML);

    // Handle form submission
    const form = document.getElementById('serviceRequestForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Service request submitted successfully! We will contact you soon.');
        closeServiceModal();
    });
}

// Close service modal
function closeServiceModal() {
    const modal = document.getElementById('serviceModal');
    if (modal) {
        modal.remove();
    }
}

// Animate services on page load
function animateServices() {
    const serviceItems = document.querySelectorAll('.service-item');
    
    serviceItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('serviceModal');
    if (modal && e.target === modal) {
        closeServiceModal();
    }
});

