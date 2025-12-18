// Initialize order data
let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
if (!orderData.serviceType) {
    orderData.serviceType = 'Photo Print';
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
    if (dimension === 'material-used') {
        showMaterialUsedOptions();
    } else if (dimension === 'common-sizes') {
        showCommonSizesOptions();
    }
}

// Show material used options
function showMaterialUsedOptions() {
    const modal = document.createElement('div');
    modal.id = 'materialModal';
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
            Material Used
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Acrylic
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Tarpaulin/Canvas
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Plaques
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Photo Paper
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Canvas
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Vinyl
            </button>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button 
                type="button" 
                onclick="closeMaterialModal()" 
                class="btn-cancel"
                style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;"
            >
                Cancel
            </button>
        </div>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    const materialOptions = modalContent.querySelectorAll('.material-option');
    materialOptions.forEach(option => {
        option.addEventListener('mouseenter', function() {
            this.style.background = '#f5f5f5';
            this.style.borderColor = '#E94E9F';
        });
        option.addEventListener('mouseleave', function() {
            this.style.background = 'white';
            this.style.borderColor = '#ddd';
        });
        option.addEventListener('click', function() {
            const selectedMaterial = this.textContent;
            orderData.materialUsed = selectedMaterial;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('material-used', selectedMaterial);
            checkAndShowContinue();
            closeMaterialModal();
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeMaterialModal();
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
            Common Sizes
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                4x6 inches
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                5x7 inches
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                8x10 inches
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                11x14 inches
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                16x20 inches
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
            orderData.commonSizes = selectedSize;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('common-sizes', selectedSize);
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
function closeMaterialModal() {
    const modal = document.getElementById('materialModal');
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
    if (orderData.materialUsed) {
        updateDimensionBox('material-used', orderData.materialUsed);
    }
    if (orderData.commonSizes) {
        updateDimensionBox('common-sizes', orderData.commonSizes);
    }
    checkAndShowContinue();
}

// Check if selections are made and show continue button
function checkAndShowContinue() {
    const continueSection = document.getElementById('continueSection');
    if (orderData.materialUsed || orderData.commonSizes) {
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
        // Fallback to photo-print page if no referrer
        window.location.href = 'photo-print.html';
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

