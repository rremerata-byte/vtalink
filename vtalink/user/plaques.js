// Service button click handler
document.addEventListener('DOMContentLoaded', function() {
    const serviceButtons = document.querySelectorAll('.service-button');
    
    serviceButtons.forEach(button => {
        button.addEventListener('click', function() {
            const plaqueType = this.getAttribute('data-plaque-type');
            const serviceName = this.querySelector('.service-name').textContent;
            
            handlePlaqueClick(plaqueType, serviceName);
        });
    });

    // Add animation on page load
    animatePageLoad();
});

// Handle plaque service click
function handlePlaqueClick(plaqueType, serviceName) {
    // Redirect to sizes & dimension page for plaques
    window.location.href = 'sizes-dimension-plaques.html';
}

// Show plaque request form
function showPlaqueForm(plaqueType, serviceName) {
    // Create modal overlay
    const modal = document.createElement('div');
    modal.id = 'plaqueModal';
    modal.style.cssText = `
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
        animation: fadeIn 0.3s ease;
    `;

    // Create modal content
    const modalContent = document.createElement('div');
    modalContent.style.cssText = `
        background: white;
        padding: 30px;
        border-radius: 15px;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
    `;

    modalContent.innerHTML = `
        <h2 style="margin-bottom: 20px; color: #333; font-size: 24px; font-weight: bold;">
            Request: ${serviceName}
        </h2>
        <form id="plaqueRequestForm">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Your Name:
                </label>
                <input 
                    type="text" 
                    required 
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Contact Email:
                </label>
                <input 
                    type="email" 
                    required 
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Contact Number:
                </label>
                <input 
                    type="tel" 
                    required 
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Plaque Size (optional):
                </label>
                <input 
                    type="text" 
                    placeholder="e.g., 12x8 inches"
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Details/Requirements:
                </label>
                <textarea 
                    rows="4" 
                    class="form-input"
                    placeholder="Please describe your plaque requirements, text to be engraved, design preferences, etc."
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif; resize: vertical;"
                ></textarea>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button 
                    type="button" 
                    onclick="closePlaqueModal()" 
                    class="btn-cancel"
                    style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;"
                >
                    Cancel
                </button>
                <button 
                    type="submit" 
                    class="btn-submit"
                    style="padding: 12px 24px; background: #E94E9F; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all 0.3s ease;"
                >
                    Submit Request
                </button>
            </div>
        </form>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .form-input:focus {
            outline: none;
            border-color: #E94E9F;
            box-shadow: 0 0 0 3px rgba(233, 78, 159, 0.1);
        }
        .btn-cancel:hover {
            background: #e0e0e0;
        }
        .btn-submit:hover {
            background: #d43d8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.3);
        }
    `;
    document.head.appendChild(style);

    // Handle form submission
    const form = document.getElementById('plaqueRequestForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const name = form.querySelector('input[type="text"]').value;
        const email = form.querySelector('input[type="email"]').value;
        const phone = form.querySelector('input[type="tel"]').value;
        const size = form.querySelector('input[placeholder*="inches"]').value;
        const details = form.querySelector('textarea').value;
        
        // Show success message
        alert(`Thank you, ${name}!\n\nYour request for "${serviceName}" plaque has been submitted successfully.\nWe will contact you at ${email} soon.`);
        
        // Close modal
        closePlaqueModal();
        
        // Log the request (in a real app, this would be sent to a server)
        console.log('Plaque Request:', {
            plaqueType: plaqueType,
            serviceName: serviceName,
            name: name,
            email: email,
            phone: phone,
            size: size,
            details: details
        });
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closePlaqueModal();
        }
    });
}

// Close plaque modal
function closePlaqueModal() {
    const modal = document.getElementById('plaqueModal');
    if (modal) {
        modal.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
}

// Animate page elements on load
function animatePageLoad() {
    const serviceButtons = document.querySelectorAll('.service-button');
    
    // Animate service buttons
    serviceButtons.forEach((button, index) => {
        button.style.opacity = '0';
        button.style.transform = 'translateY(30px)';
        button.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
            button.style.opacity = '1';
            button.style.transform = 'translateY(0)';
        }, index * 150);
    });
}

// Logo hover effect
document.addEventListener('DOMContentLoaded', function() {
    const logo = document.querySelector('.logo');
    if (logo) {
        logo.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.1)';
            this.style.transition = 'transform 0.3s ease';
        });
        
        logo.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    }
});

