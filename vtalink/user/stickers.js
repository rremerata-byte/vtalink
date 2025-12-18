// Sticker click handler
document.addEventListener('DOMContentLoaded', function() {
    const stickers = document.querySelectorAll('.sticker');
    const selectionBars = document.querySelectorAll('.selection-bar');
    
    stickers.forEach(sticker => {
        sticker.addEventListener('click', function() {
            const stickerType = this.getAttribute('data-sticker');
            const stickerText = this.querySelector('.sticker-content').textContent;
            
            handleStickerClick(stickerType, stickerText);
        });
    });

    selectionBars.forEach(bar => {
        bar.addEventListener('click', function() {
            const barType = this.getAttribute('data-type');
            handleSelectionBarClick(barType);
        });
    });

    // Add animation on page load
    animatePageLoad();
});

// Handle sticker click
function handleStickerClick(stickerType, stickerText) {
    // Redirect to sizes & dimension page for stickers
    window.location.href = 'sizes-dimension-stickers.html';
}

// Handle selection bar click
function handleSelectionBarClick(barType) {
    // Redirect to sizes & dimension page for stickers
    window.location.href = 'sizes-dimension-stickers.html';
}

// Show sticker request form
function showStickerForm(stickerType, stickerText) {
    // Create modal overlay
    const modal = document.createElement('div');
    modal.id = 'stickerModal';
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
            Custom Sticker Request
        </h2>
        <p style="margin-bottom: 20px; color: #666; font-size: 16px;">
            Sticker Design: <strong>${stickerText}</strong>
        </p>
        <form id="stickerRequestForm">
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
                    Quantity:
                </label>
                <input 
                    type="number" 
                    placeholder="Number of stickers needed"
                    min="1"
                    required
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Size (optional):
                </label>
                <input 
                    type="text" 
                    placeholder="e.g., 3x3 inches"
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Additional Details:
                </label>
                <textarea 
                    rows="4" 
                    class="form-input"
                    placeholder="Any specific requirements or customization requests"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif; resize: vertical;"
                ></textarea>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button 
                    type="button" 
                    onclick="closeStickerModal()" 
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
    const form = document.getElementById('stickerRequestForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form values
        const name = form.querySelector('input[type="text"]').value;
        const email = form.querySelector('input[type="email"]').value;
        const phone = form.querySelector('input[type="tel"]').value;
        const quantity = form.querySelector('input[type="number"]').value;
        const size = form.querySelector('input[placeholder*="inches"]').value;
        const details = form.querySelector('textarea').value;
        
        // Show success message
        alert(`Thank you, ${name}!\n\nYour request for "${stickerText}" stickers (Quantity: ${quantity}) has been submitted successfully.\nWe will contact you at ${email} soon.`);
        
        // Close modal
        closeStickerModal();
        
        // Log the request
        console.log('Sticker Request:', {
            stickerType: stickerType,
            stickerText: stickerText,
            name: name,
            email: email,
            phone: phone,
            quantity: quantity,
            size: size,
            details: details
        });
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeStickerModal();
        }
    });
}

// Show sticker type form (for selection bars)
function showStickerTypeForm(barType) {
    const typeNames = {
        'frosted': 'Frosted Stickers',
        'clear': 'Clear Stickers',
        'white': 'White Stickers'
    };

    const typeName = typeNames[barType] || barType;
    
    // Create modal overlay
    const modal = document.createElement('div');
    modal.id = 'stickerTypeModal';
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
            Request: ${typeName}
        </h2>
        <form id="stickerTypeRequestForm">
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
                    Quantity:
                </label>
                <input 
                    type="number" 
                    placeholder="Number of stickers needed"
                    min="1"
                    required
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Design Details:
                </label>
                <textarea 
                    rows="4" 
                    class="form-input"
                    placeholder="Describe your sticker design, text, colors, etc."
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif; resize: vertical;"
                ></textarea>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button 
                    type="button" 
                    onclick="closeStickerTypeModal()" 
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

    // Handle form submission
    const form = document.getElementById('stickerTypeRequestForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const name = form.querySelector('input[type="text"]').value;
        const email = form.querySelector('input[type="email"]').value;
        const phone = form.querySelector('input[type="tel"]').value;
        const quantity = form.querySelector('input[type="number"]').value;
        const details = form.querySelector('textarea').value;
        
        alert(`Thank you, ${name}!\n\nYour request for ${typeName} (Quantity: ${quantity}) has been submitted successfully.\nWe will contact you at ${email} soon.`);
        
        closeStickerTypeModal();
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeStickerTypeModal();
        }
    });
}

// Close sticker modal
function closeStickerModal() {
    const modal = document.getElementById('stickerModal');
    if (modal) {
        modal.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
}

// Close sticker type modal
function closeStickerTypeModal() {
    const modal = document.getElementById('stickerTypeModal');
    if (modal) {
        modal.style.animation = 'fadeOut 0.3s ease';
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
}

// Animate page elements on load
function animatePageLoad() {
    const stickers = document.querySelectorAll('.sticker');
    const selectionBars = document.querySelectorAll('.selection-bar');
    
    // Animate stickers
    stickers.forEach((sticker, index) => {
        sticker.style.opacity = '0';
        sticker.style.transform = 'scale(0.8)';
        sticker.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
            sticker.style.opacity = '1';
            sticker.style.transform = 'scale(1)';
        }, index * 50);
    });
    
    // Animate selection bars
    selectionBars.forEach((bar, index) => {
        bar.style.opacity = '0';
        bar.style.transform = 'translateY(20px)';
        bar.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
            bar.style.opacity = '1';
            bar.style.transform = 'translateY(0)';
        }, 600 + (index * 100));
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

