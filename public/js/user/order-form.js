// Load order summary from sessionStorage
document.addEventListener('DOMContentLoaded', function() {
    // Add current item to accumulated items when page loads
    addCurrentItemToAccumulated();
    
    loadOrderSummary();
    
    // Handle form submission
    const form = document.getElementById('orderForm');
    form.addEventListener('submit', handleFormSubmit);
});

// Add current item to accumulated items
function addCurrentItemToAccumulated() {
    const orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
    
    // Only add if there's actual order data
    if (!orderData || Object.keys(orderData).length === 0 || !orderData.serviceType) {
        return;
    }
    
    // Get accumulated items
    let accumulatedItems = [];
    const storedItems = sessionStorage.getItem('accumulatedItems');
    if (storedItems) {
        accumulatedItems = JSON.parse(storedItems);
    }
    
    // Add current item to accumulated items
    accumulatedItems.push({ ...orderData });
    
    // Save back to sessionStorage
    sessionStorage.setItem('accumulatedItems', JSON.stringify(accumulatedItems));
    
    // Clear current orderData so it doesn't get added again
    sessionStorage.removeItem('orderData');
}

// Load and display order summary
function loadOrderSummary() {
    const summaryContainer = document.getElementById('orderSummary');
    
    // Get accumulated items
    let accumulatedItems = [];
    const storedItems = sessionStorage.getItem('accumulatedItems');
    if (storedItems) {
        accumulatedItems = JSON.parse(storedItems);
    }
    
    if (accumulatedItems.length === 0) {
        summaryContainer.innerHTML = `
            <div class="empty-summary">
                <p>No order information found.</p>
                <p><a href="explore-services.html">Return to Services</a></p>
            </div>
        `;
        return;
    }
    
    let summaryHTML = '';
    
    // Display each accumulated item
    accumulatedItems.forEach((item, index) => {
        summaryHTML += `<div style="border: 1px solid #E94E9F; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #f9f9f9;">`;
        summaryHTML += `<div style="font-weight: bold; margin-bottom: 10px; color: #E94E9F; font-size: 16px;">Item ${index + 1}: ${item.serviceType || 'Service'}</div>`;
        
        // Display all stored selections for this item
        for (const [key, value] of Object.entries(item)) {
            if (key === 'serviceType') continue; // Already displayed as header
            if (!value || value === '') continue;
            
            const label = formatLabel(key);
            summaryHTML += `
                <div class="summary-item">
                    <span class="summary-label">${label}:</span>
                    <span class="summary-value">${value}</span>
                </div>
            `;
        }
        
        summaryHTML += `</div>`;
    });
    
    summaryContainer.innerHTML = summaryHTML;
}

// Format key to readable label
function formatLabel(key) {
    const labels = {
        'serviceType': 'Service Type',
        'size': 'Size',
        'printCoverage': 'Print Coverage',
        'width': 'Width',
        'height': 'Height',
        'commonSize': 'Common Size',
        'materialUsed': 'Material Used',
        'materialType': 'Material Type',
        'stickerUsed': 'Sticker Used',
        'commonStickers': 'Common Stickers',
        'commonSizes': 'Common Sizes',
        'plaquesOption': 'Plaques Option',
        'customSize': 'Custom Size',
        'customCoverage': 'Custom Coverage'
    };
    
    return labels[key] || key.replace(/([A-Z])/g, ' $1').replace(/^./, str => str.toUpperCase());
}

// Handle form submission
function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    
    // Get form values
    const formData = {
        name: form.querySelector('#customerName').value.trim(),
        email: form.querySelector('#customerEmail').value.trim(),
        phone: form.querySelector('#customerPhone').value.trim(),
        quantity: form.querySelector('#quantity').value,
        notes: form.querySelector('#additionalNotes').value.trim()
    };
    
    // Validate required fields
    if (!formData.name || !formData.email || !formData.phone || !formData.quantity) {
        alert('Please fill in all required fields.');
        return;
    }
    
    // Get accumulated items
    let accumulatedItems = [];
    const storedItems = sessionStorage.getItem('accumulatedItems');
    if (storedItems) {
        accumulatedItems = JSON.parse(storedItems);
    }
    
    if (accumulatedItems.length === 0) {
        alert('No items to order. Please add items first.');
        return;
    }
    
    // Add quantity and notes to each item (or use form values for all items)
    const itemsWithDetails = accumulatedItems.map((item, index) => ({
        ...item,
        quantity: formData.quantity,
        notes: formData.notes,
        itemDate: new Date().toISOString()
    }));
    
    // Check if customer has an existing order (matching name, email, and phone)
    let existingOrder = findCustomerOrder(formData.name, formData.email, formData.phone);
    
    if (existingOrder) {
        // Convert old format to new format if needed
        if (!existingOrder.items) {
            // Old format: convert single item to items array
            const oldItem = { ...existingOrder };
            // Remove customerInfo and order metadata from old item
            delete oldItem.customerInfo;
            delete oldItem.orderId;
            delete oldItem.orderDate;
            existingOrder.items = [oldItem];
        }
        
        // Add all new items to existing order
        existingOrder.items.push(...itemsWithDetails);
        existingOrder.orderDate = new Date().toISOString(); // Update order date
        
        // Update order in history
        updateOrderInHistory(existingOrder);
        
        // Store in sessionStorage for success page
        sessionStorage.setItem('lastOrder', JSON.stringify(existingOrder));
        
        // Show success message
        showSuccessMessage(existingOrder);
    } else {
        // Create new order with all accumulated items
        const completeOrder = {
            customerInfo: formData,
            orderDate: new Date().toISOString(),
            orderId: 'ORD-' + Date.now(),
            items: itemsWithDetails
        };
        
        // Log the complete order (in a real app, this would be sent to a server)
        console.log('Complete Order:', completeOrder);
        
        // Store in sessionStorage for success page
        sessionStorage.setItem('lastOrder', JSON.stringify(completeOrder));
        
        // Save to localStorage for order history
        saveOrderToHistory(completeOrder);
        
        // Show success message
        showSuccessMessage(completeOrder);
    }
    
    // Clear order data and accumulated items from sessionStorage
    sessionStorage.removeItem('orderData');
    sessionStorage.removeItem('accumulatedItems');
    
    // Disable form
    form.querySelectorAll('input, textarea, button').forEach(el => {
        el.disabled = true;
    });
}

// Show success message
function showSuccessMessage(order) {
    const formSection = document.querySelector('.form-section');
    const itemCount = order.items ? order.items.length : 1;
    
    const successHTML = `
        <div class="success-message">
            <h3>✓ Order Submitted Successfully!</h3>
            <p>Thank you, <strong>${order.customerInfo.name}</strong>!</p>
            <p>Your order request has been submitted successfully.</p>
            <p>Order ID: <strong>${order.orderId}</strong></p>
            <p>Total Items in Order: <strong>${itemCount}</strong></p>
            <p>We will contact you at <strong>${order.customerInfo.email}</strong> soon.</p>
            <div style="margin-top: 20px;">
                <button onclick="window.location.href='order-history.html'" class="btn-primary" style="margin-right: 10px;">View Order History</button>
                <button onclick="window.location.href='explore-services.html'" class="btn-secondary" style="margin-right: 10px;">Browse More Services</button>
                <button onclick="window.location.href='index.html'" class="btn-secondary" style="margin-right: 10px;">Return to Home</button>
                <button onclick="window.location.href='logout.html'" class="btn-secondary" style="background: #dc3545; color: white; border-color: #dc3545;">Logout</button>
            </div>
        </div>
    `;
    
    formSection.innerHTML = successHTML;
}

// Find existing order for a customer by name, email, and phone
function findCustomerOrder(name, email, phone) {
    try {
        const orderHistory = localStorage.getItem('orderHistory');
        if (orderHistory) {
            const history = JSON.parse(orderHistory);
            // Find order with matching name, email, and phone
            return history.find(order => 
                order.customerInfo && 
                order.customerInfo.name &&
                order.customerInfo.email && 
                order.customerInfo.phone &&
                order.customerInfo.name.toLowerCase() === name.toLowerCase() &&
                order.customerInfo.email.toLowerCase() === email.toLowerCase() &&
                order.customerInfo.phone === phone
            );
        }
    } catch (e) {
        console.error('Error finding customer order:', e);
    }
    return null;
}

// Update existing order in history
function updateOrderInHistory(updatedOrder) {
    try {
        const orderHistory = localStorage.getItem('orderHistory');
        if (orderHistory) {
            const history = JSON.parse(orderHistory);
            const index = history.findIndex(order => order.orderId === updatedOrder.orderId);
            if (index !== -1) {
                history[index] = updatedOrder;
                localStorage.setItem('orderHistory', JSON.stringify(history));
                localStorage.setItem('lastOrder', JSON.stringify(updatedOrder));
            }
        }
    } catch (e) {
        console.error('Error updating order in history:', e);
    }
}

// Save order to history in localStorage
function saveOrderToHistory(order) {
    try {
        // Get existing order history
        let orderHistory = [];
        const storedHistory = localStorage.getItem('orderHistory');
        if (storedHistory) {
            orderHistory = JSON.parse(storedHistory);
        }

        // Add new order to history
        orderHistory.push(order);

        // Save back to localStorage
        localStorage.setItem('orderHistory', JSON.stringify(orderHistory));
        
        // Also save as lastOrder for quick access
        localStorage.setItem('lastOrder', JSON.stringify(order));
    } catch (e) {
        console.error('Error saving order to history:', e);
    }
}

// Go back to add more items
function goBackToAddMore() {
    // Save accumulated items before going back
    const summaryContainer = document.getElementById('orderSummary');
    const storedItems = sessionStorage.getItem('accumulatedItems');
    
    // Navigate back to explore services
    window.location.href = 'explore-services.html';
}

