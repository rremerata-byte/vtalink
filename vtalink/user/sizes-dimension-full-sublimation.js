// Initialize order data
let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
if (!orderData.serviceType) {
    orderData.serviceType = 'Full Sublimation';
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
    if (dimension === 'size') {
        showSizeOptions();
    } else if (dimension === 'print-coverage') {
        showPrintCoverageOptions();
    }
}

// Show size options
function showSizeOptions() {
    const modal = document.createElement('div');
    modal.id = 'sizeModal';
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
            Size
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                XS (Extra Small)
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                S (Small)
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                M (Medium)
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                L (Large)
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                XL (Extra Large)
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                XXL (2X Large)
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Custom Size
            </button>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button 
                type="button" 
                onclick="closeSizeModal()" 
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
            let selectedSize = this.textContent;
            if (selectedSize === 'Custom Size') {
                const size = prompt('Enter custom size:');
                if (size) {
                    selectedSize = `Custom: ${size}`;
                    orderData.customSize = size;
                } else {
                    return;
                }
            }
            orderData.size = selectedSize;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('size', selectedSize);
            checkAndShowContinue();
            closeSizeModal();
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeSizeModal();
        }
    });
}

// Show print coverage options
function showPrintCoverageOptions() {
    const modal = document.createElement('div');
    modal.id = 'printCoverageModal';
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
            Print Coverage
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="coverage-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Full Front
            </button>
            <button class="coverage-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Full Back
            </button>
            <button class="coverage-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Full Front & Back
            </button>
            <button class="coverage-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Sleeves Only
            </button>
            <button class="coverage-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Full Body (All Over)
            </button>
            <button class="coverage-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Custom Coverage
            </button>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button 
                type="button" 
                onclick="closePrintCoverageModal()" 
                class="btn-cancel"
                style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;"
            >
                Cancel
            </button>
        </div>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    const coverageOptions = modalContent.querySelectorAll('.coverage-option');
    coverageOptions.forEach(option => {
        option.addEventListener('mouseenter', function() {
            this.style.background = '#f5f5f5';
            this.style.borderColor = '#E94E9F';
        });
        option.addEventListener('mouseleave', function() {
            this.style.background = 'white';
            this.style.borderColor = '#ddd';
        });
        option.addEventListener('click', function() {
            let selectedCoverage = this.textContent;
            if (selectedCoverage === 'Custom Coverage') {
                const coverage = prompt('Enter custom print coverage details:');
                if (coverage) {
                    selectedCoverage = `Custom: ${coverage}`;
                    orderData.customCoverage = coverage;
                } else {
                    return;
                }
            }
            orderData.printCoverage = selectedCoverage;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('print-coverage', selectedCoverage);
            checkAndShowContinue();
            closePrintCoverageModal();
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closePrintCoverageModal();
        }
    });
}

// Close modals
function closeSizeModal() {
    const modal = document.getElementById('sizeModal');
    if (modal) {
        modal.remove();
    }
}

function closePrintCoverageModal() {
    const modal = document.getElementById('printCoverageModal');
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
    if (orderData.size) {
        updateDimensionBox('size', orderData.size);
    }
    if (orderData.printCoverage) {
        updateDimensionBox('print-coverage', orderData.printCoverage);
    }
    checkAndShowContinue();
}

// Check if selections are made and show continue button
function checkAndShowContinue() {
    const continueSection = document.getElementById('continueSection');
    if (orderData.size && orderData.printCoverage) {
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
        // Fallback to full-sublimation page if no referrer
        window.location.href = 'full-sublimation.html';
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

