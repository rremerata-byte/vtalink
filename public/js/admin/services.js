// Services Page JavaScript

// Functions to manage services in localStorage
function getSavedServices() {
    const saved = localStorage.getItem('addedServices');
    return saved ? JSON.parse(saved) : [];
}

function saveServices(services) {
    localStorage.setItem('addedServices', JSON.stringify(services));
}

function addServiceToStorage(name, description) {
    const services = getSavedServices();
    services.push({ name: name.trim(), description: description.trim() });
    saveServices(services);
}

function removeServiceFromStorage(name, description) {
    const services = getSavedServices();
    const filtered = services.filter(service => 
        service.name !== name || service.description !== description
    );
    saveServices(filtered);
}

function createServiceCard(name, description) {
    const servicesGrid = document.querySelector('.services-grid');
    if (!servicesGrid) return null;
    
    const newCard = document.createElement('div');
    newCard.className = 'service-card';
    newCard.innerHTML = `
        <button class="close-btn" aria-label="Remove service">×</button>
        <h3 class="service-title">${name}</h3>
        <p class="service-description">${description}</p>
        <div class="service-actions">
            <button class="btn-view-orders">View Orders</button>
            <button class="btn-edit-service">Edit Service</button>
        </div>
    `;
    
    servicesGrid.appendChild(newCard);
    attachEventListeners(newCard);
    return newCard;
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('Services page loaded');
    
    // Load saved services from localStorage
    const savedServices = getSavedServices();
    savedServices.forEach(service => {
        createServiceCard(service.name, service.description);
    });
    
    // Add interactivity to sidebar links
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Don't prevent default for navigation links
            if (this.textContent === 'Dashboard' || this.textContent === 'Orders' || this.textContent === 'Messages' || this.textContent === 'Services' || this.textContent === 'Recent Activities' || this.textContent === 'Settings') {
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
            // Allow navigation for Orders, Messages, Services, Activities, Settings, and Logout
            if (this.href.includes('index.html') || this.href.includes('orders.html') || this.href.includes('messages.html') || this.href.includes('services.html') || this.href.includes('activities.html') || this.href.includes('settings.html') || this.href.includes('logout.html')) {
                // Allow navigation
                return;
            }
            e.preventDefault();
            console.log('Navigating to:', this.textContent);
        });
    });
    
    // Close button functionality
    const closeButtons = document.querySelectorAll('.close-btn');
    console.log('Found close buttons:', closeButtons.length);
    
    closeButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const serviceCard = this.closest('.service-card');
            if (serviceCard && confirm('Are you sure you want to remove this service?')) {
                // Get service details before removing
                const serviceTitle = serviceCard.querySelector('.service-title').textContent;
                const serviceDescription = serviceCard.querySelector('.service-description').textContent;
                
                // Remove from localStorage
                removeServiceFromStorage(serviceTitle, serviceDescription);
                
                // Animate removal
                serviceCard.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                serviceCard.style.opacity = '0';
                serviceCard.style.transform = 'scale(0.9)';
                
                setTimeout(() => {
                    serviceCard.remove();
                }, 300);
            }
        });
    });

    // View Orders button functionality
    const viewOrdersButtons = document.querySelectorAll('.btn-view-orders');
    console.log('Found view orders buttons:', viewOrdersButtons.length);
    
    viewOrdersButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const serviceCard = this.closest('.service-card');
            if (serviceCard) {
                const serviceTitle = serviceCard.querySelector('.service-title').textContent;
                // Redirect to orders page with filter for this service
                window.location.href = 'orders.html?service=' + encodeURIComponent(serviceTitle);
            }
        });
    });

    // Edit Service button functionality
    const editServiceButtons = document.querySelectorAll('.btn-edit-service');
    console.log('Found edit service buttons:', editServiceButtons.length);
    
    editServiceButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const serviceCard = this.closest('.service-card');
            if (serviceCard) {
                const serviceTitle = serviceCard.querySelector('.service-title').textContent;
                const serviceDescription = serviceCard.querySelector('.service-description').textContent;
                
                // Show edit modal or navigate to edit page
                // For now, we'll show an alert - you can implement a modal later
                alert('Edit Service: ' + serviceTitle + '\nDescription: ' + serviceDescription);
                
                // You can implement a modal here or navigate to an edit page
                // Example: window.location.href = 'edit-service.html?id=' + serviceId;
            }
        });
    });

    // Add Service button functionality
    const addServiceButton = document.querySelector('.btn-add-service');
    console.log('Add service button found:', !!addServiceButton);
    
    if (addServiceButton) {
        addServiceButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Prompt for service name
            const serviceName = prompt('Enter service name:');
            if (!serviceName || serviceName.trim() === '') {
                return; // User cancelled or entered empty name
            }
            
            // Prompt for service description
            const serviceDescription = prompt('Enter service description:');
            if (!serviceDescription || serviceDescription.trim() === '') {
                return; // User cancelled or entered empty description
            }
            
            // Get the services grid container
            const servicesGrid = document.querySelector('.services-grid');
            if (!servicesGrid) {
                console.error('Services grid not found');
                return;
            }
            
            // Save service to localStorage
            addServiceToStorage(serviceName, serviceDescription);
            
            // Create new service card element
            const newCard = createServiceCard(serviceName.trim(), serviceDescription.trim());
            
            if (newCard) {
                // Scroll to the new card so user can see it
                newCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    }

    // Function to attach event listeners to a service card
    function attachEventListeners(card) {
        const closeBtn = card.querySelector('.close-btn');
        const viewOrdersBtn = card.querySelector('.btn-view-orders');
        const editServiceBtn = card.querySelector('.btn-edit-service');
        
        if (closeBtn) {
            closeBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const serviceCard = this.closest('.service-card');
                if (serviceCard && confirm('Are you sure you want to remove this service?')) {
                    // Get service details before removing
                    const serviceTitle = serviceCard.querySelector('.service-title').textContent;
                    const serviceDescription = serviceCard.querySelector('.service-description').textContent;
                    
                    // Remove from localStorage
                    removeServiceFromStorage(serviceTitle, serviceDescription);
                    
                    // Animate removal
                    serviceCard.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    serviceCard.style.opacity = '0';
                    serviceCard.style.transform = 'scale(0.9)';
                    
                    setTimeout(() => {
                        serviceCard.remove();
                    }, 300);
                }
            });
        }
        
        if (viewOrdersBtn) {
            viewOrdersBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const serviceTitle = card.querySelector('.service-title').textContent;
                window.location.href = 'orders.html?service=' + encodeURIComponent(serviceTitle);
            });
        }
        
        if (editServiceBtn) {
            editServiceBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const serviceTitle = card.querySelector('.service-title').textContent;
                const serviceDescription = card.querySelector('.service-description').textContent;
                alert('Edit Service: ' + serviceTitle + '\nDescription: ' + serviceDescription);
            });
        }
    }
});

