// Initialize order data
let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
if (!orderData.serviceType) {
    orderData.serviceType = 'Tarpaulin/Canvas Printing';
    sessionStorage.setItem('orderData', JSON.stringify(orderData));
}

// Dimension box click handler
document.addEventListener('DOMContentLoaded', function() {
    const dimensionBoxes = document.querySelectorAll('.dimension-box');
    
    dimensionBoxes.forEach(box => {
        box.addEventListener('click', function() {
            const dimension = this.getAttribute('data-dimension');
            const dimensionText = this.querySelector('.dimension-text').textContent;
            
            handleDimensionClick(dimension, dimensionText);
        });
    });

    // Load existing selections
    loadSelections();
    
    // Add animation on page load
    animatePageLoad();
});

// Handle dimension click
function handleDimensionClick(dimension, dimensionText) {
    if (dimension === 'width') {
        showDimensionInput('Width', 'Enter width in inches or centimeters');
    } else if (dimension === 'height') {
        showDimensionInput('Height', 'Enter height in inches or centimeters');
    } else if (dimension === 'common-size') {
        showCommonSizesOptions();
    }
}

// Show dimension input modal
function showDimensionInput(title, placeholder) {
    const modal = document.createElement('div');
    modal.id = 'dimensionModal';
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

    const modalContent = document.createElement('div');
    modalContent.style.cssText = `
        background: white;
        padding: 30px;
        border-radius: 15px;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
    `;

    modalContent.innerHTML = `
        <h2 style="margin-bottom: 20px; color: #333; font-size: 24px; font-weight: bold;">
            ${title}
        </h2>
        <form id="dimensionForm">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 5px; color: #333; font-weight: 500;">
                    Enter ${title.toLowerCase()}:
                </label>
                <input 
                    type="text" 
                    placeholder="${placeholder}"
                    required 
                    class="form-input"
                    style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; font-family: Arial, sans-serif;"
                >
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button 
                    type="button" 
                    onclick="closeDimensionModal()" 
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
                    Confirm
                </button>
            </div>
        </form>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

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

    const form = document.getElementById('dimensionForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const value = form.querySelector('input').value;
        if (value) {
            const key = title.toLowerCase();
            orderData[key] = value;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox(key, value);
            checkAndShowContinue();
        }
        closeDimensionModal();
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeDimensionModal();
        }
    });
}

// Show common sizes options
function showCommonSizesOptions() {
    const modal = document.createElement('div');
    modal.id = 'commonSizesModal';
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
            Common Size
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                8x10 inches
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                12x16 inches
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                16x20 inches
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                24x36 inches
            </button>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button 
                type="button" 
                onclick="closeCommonSizesModal()" 
                class="btn-cancel"
                style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;"
            >
                Cancel
            </button>
        </div>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    const sizeOptions = modalContent.querySelectorAll('.size-option');
    sizeOptions.forEach(option => {
        option.addEventListener('mouseenter', function() {
            this.style.background = '#f5f5f5';
            this.style.borderColor = '#E94E9F';
        });
        option.addEventListener('mouseleave', function() {
            this.style.background = 'white';
            this.style.borderColor = '#ddd';
        });
        option.addEventListener('click', function() {
            const selectedSize = this.textContent;
            orderData.commonSize = selectedSize;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('common-size', selectedSize);
            checkAndShowContinue();
            closeCommonSizesModal();
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeCommonSizesModal();
        }
    });
}

// Close modals
function closeDimensionModal() {
    const modal = document.getElementById('dimensionModal');
    if (modal) {
        modal.remove();
    }
}

function closeCommonSizesModal() {
    const modal = document.getElementById('commonSizesModal');
    if (modal) {
        modal.remove();
    }
}

// Update dimension box to show selected value
function updateDimensionBox(dimension, value) {
    const box = document.querySelector(`[data-dimension="${dimension}"]`);
    if (box) {
        const textSpan = box.querySelector('.dimension-text');
        textSpan.textContent = value;
        box.style.background = '#f0f8ff';
        box.style.borderColor = '#E94E9F';
    }
}

// Load existing selections
function loadSelections() {
    if (orderData.width) {
        updateDimensionBox('width', orderData.width);
    }
    if (orderData.height) {
        updateDimensionBox('height', orderData.height);
    }
    if (orderData.commonSize) {
        updateDimensionBox('common-size', orderData.commonSize);
    }
    checkAndShowContinue();
}

// Check if selections are made and show continue button
function checkAndShowContinue() {
    const continueSection = document.getElementById('continueSection');
    // Show continue if at least one selection is made
    if (orderData.width || orderData.height || orderData.commonSize) {
        continueSection.style.display = 'block';
    } else {
        continueSection.style.display = 'none';
    }
}

// Proceed to order form
function proceedToOrder() {
    window.location.href = 'order-form.html';
}

// Go back function
function goBack() {
    if (document.referrer && document.referrer !== window.location.href) {
        window.history.back();
    } else {
        // Fallback to tarpaulin-canvas page if no referrer
        window.location.href = 'tarpaulin-canvas.html';
    }
}

// Animate page elements on load
function animatePageLoad() {
    const dimensionBoxes = document.querySelectorAll('.dimension-box');
    
    dimensionBoxes.forEach((box, index) => {
        box.style.opacity = '0';
        box.style.transform = 'translateY(20px)';
        box.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        
        setTimeout(() => {
            box.style.opacity = '1';
            box.style.transform = 'translateY(0)';
        }, index * 150);
    });

    const personIllustration = document.querySelector('.person-illustration');
    if (personIllustration) {
        personIllustration.style.opacity = '0';
        personIllustration.style.transition = 'opacity 0.8s ease';
        setTimeout(() => {
            personIllustration.style.opacity = '1';
        }, 600);
    }
}

