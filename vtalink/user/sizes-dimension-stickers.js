// Initialize order data
let orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
if (!orderData.serviceType) {
    orderData.serviceType = 'Stickers';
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
    if (dimension === 'sticker-used') {
        showStickerUsedOptions();
    } else if (dimension === 'common-stickers') {
        showCommonStickersOptions();
    } else if (dimension === 'material-type') {
        showMaterialTypeOptions();
    } else if (dimension === 'common-sizes') {
        showCommonSizesOptions();
    }
}

// Show sticker used options
function showStickerUsedOptions() {
    const modal = document.createElement('div');
    modal.id = 'stickerUsedModal';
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
            Sticker Used
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Branding & Marketing
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Packaging
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Decorative
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Informational
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Promotional
            </button>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button 
                type="button" 
                onclick="closeStickerUsedModal()" 
                class="btn-cancel"
                style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;"
            >
                Cancel
            </button>
        </div>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    const stickerOptions = modalContent.querySelectorAll('.sticker-option');
    stickerOptions.forEach(option => {
        option.addEventListener('mouseenter', function() {
            this.style.background = '#f5f5f5';
            this.style.borderColor = '#007bff';
        });
        option.addEventListener('mouseleave', function() {
            this.style.background = 'white';
            this.style.borderColor = '#ddd';
        });
        option.addEventListener('click', function() {
            const selectedSticker = this.textContent;
            orderData.stickerUsed = selectedSticker;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('sticker-used', selectedSticker);
            checkAndShowContinue();
            closeStickerUsedModal();
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeStickerUsedModal();
        }
    });
}

// Show common stickers options
function showCommonStickersOptions() {
    const modal = document.createElement('div');
    modal.id = 'commonStickersModal';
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
            Common Sticker
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Square
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Rectangle
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Circle
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Oval
            </button>
            <button class="sticker-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Custom / Die-cut (your own shape or logo)
            </button>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button 
                type="button" 
                onclick="closeCommonStickersModal()" 
                class="btn-cancel"
                style="padding: 12px 24px; background: #f5f5f5; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; color: #333; transition: all 0.3s ease;"
            >
                Cancel
            </button>
        </div>
    `;

    modal.appendChild(modalContent);
    document.body.appendChild(modal);

    const stickerOptions = modalContent.querySelectorAll('.sticker-option');
    stickerOptions.forEach(option => {
        option.addEventListener('mouseenter', function() {
            this.style.background = '#f5f5f5';
            this.style.borderColor = '#007bff';
        });
        option.addEventListener('mouseleave', function() {
            this.style.background = 'white';
            this.style.borderColor = '#ddd';
        });
        option.addEventListener('click', function() {
            const selectedSticker = this.textContent;
            orderData.commonStickers = selectedSticker;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('common-stickers', selectedSticker);
            checkAndShowContinue();
            closeCommonStickersModal();
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeCommonStickersModal();
        }
    });
}

// Show material type options
function showMaterialTypeOptions() {
    const modal = document.createElement('div');
    modal.id = 'materialTypeModal';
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
            Material Type
        </h2>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Paper Sticker
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Vinyl Sticker
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Transparent (Clear) Sticker
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Matte Sticker
            </button>
            <button class="material-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                Glossy Sticker
            </button>
        </div>
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
            <button 
                type="button" 
                onclick="closeMaterialTypeModal()" 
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
            this.style.borderColor = '#007bff';
        });
        option.addEventListener('mouseleave', function() {
            this.style.background = 'white';
            this.style.borderColor = '#ddd';
        });
        option.addEventListener('click', function() {
            const selectedMaterial = this.textContent;
            orderData.materialType = selectedMaterial;
            sessionStorage.setItem('orderData', JSON.stringify(orderData));
            updateDimensionBox('material-type', selectedMaterial);
            checkAndShowContinue();
            closeMaterialTypeModal();
        });
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeMaterialTypeModal();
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
                4 × 6 in
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                5 × 7 in
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                6 × 8 in
            </button>
            <button class="size-option" style="padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: white; cursor: pointer; text-align: left; font-size: 16px; transition: all 0.3s ease;">
                7 × 9 in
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
            this.style.borderColor = '#007bff';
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
function closeStickerUsedModal() {
    const modal = document.getElementById('stickerUsedModal');
    if (modal) {
        modal.remove();
    }
}

function closeCommonStickersModal() {
    const modal = document.getElementById('commonStickersModal');
    if (modal) {
        modal.remove();
    }
}

function closeMaterialTypeModal() {
    const modal = document.getElementById('materialTypeModal');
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
    if (orderData.stickerUsed) {
        updateDimensionBox('sticker-used', orderData.stickerUsed);
    }
    if (orderData.commonStickers) {
        updateDimensionBox('common-stickers', orderData.commonStickers);
    }
    if (orderData.materialType) {
        updateDimensionBox('material-type', orderData.materialType);
    }
    if (orderData.commonSizes) {
        updateDimensionBox('common-sizes', orderData.commonSizes);
    }
    checkAndShowContinue();
}

// Check if selections are made and show continue button
function checkAndShowContinue() {
    const continueSection = document.getElementById('continueSection');
    if (orderData.stickerUsed || orderData.commonStickers || orderData.materialType || orderData.commonSizes) {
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
        // Fallback to stickers page if no referrer
        window.location.href = 'stickers.html';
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

