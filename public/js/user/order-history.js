// Load and display order history
document.addEventListener('DOMContentLoaded', function() {
    loadOrderHistory();
});

// Load order history from localStorage
function loadOrderHistory() {
    // Get all orders from localStorage
    const orders = getAllOrders();
    const container = document.getElementById('orderHistoryContainer');
    const emptyState = document.getElementById('emptyState');

    if (orders.length === 0) {
        container.style.display = 'none';
        emptyState.style.display = 'block';
        return;
    }

    emptyState.style.display = 'none';
    container.style.display = 'flex';
    container.innerHTML = '';

    // Sort orders by date (newest first)
    orders.sort((a, b) => new Date(b.orderDate) - new Date(a.orderDate));

    // Display each order
    orders.forEach(order => {
        const orderCard = createOrderCard(order);
        container.appendChild(orderCard);
    });
}

// Get all orders from localStorage
function getAllOrders() {
    const orders = [];
    
    // Get order from lastOrder (most recent)
    const lastOrder = localStorage.getItem('lastOrder');
    if (lastOrder) {
        try {
            const order = JSON.parse(lastOrder);
            if (order.customerInfo && order.customerInfo.email) {
                orders.push(order);
            }
        } catch (e) {
            console.error('Error parsing lastOrder:', e);
        }
    }

    // Get all orders from orderHistory array
    const orderHistory = localStorage.getItem('orderHistory');
    if (orderHistory) {
        try {
            const history = JSON.parse(orderHistory);
            history.forEach(order => {
                if (order.customerInfo && order.customerInfo.email) {
                    // Avoid duplicates
                    if (!orders.find(o => o.orderId === order.orderId)) {
                        orders.push(order);
                    }
                }
            });
        } catch (e) {
            console.error('Error parsing orderHistory:', e);
        }
    }

    return orders;
}

// Create order card element
function createOrderCard(order) {
    const card = document.createElement('div');
    card.className = 'order-card';

    const orderDate = new Date(order.orderDate);
    const formattedDate = orderDate.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });

    // Handle multiple items per order
    let itemsHTML = '';
    const items = order.items || [order]; // Support both new structure (items array) and old structure (single item)
    
    items.forEach((item, index) => {
        let itemDetailsHTML = '';
        
        // Display service-specific details for this item
        if (item.serviceType) itemDetailsHTML += `<div style="font-weight: bold; margin-top: 10px; color: #E94E9F;">Item ${index + 1}: ${item.serviceType}</div>`;
        if (item.size) itemDetailsHTML += createDetailItem('Size', item.size);
        if (item.printCoverage) itemDetailsHTML += createDetailItem('Print Coverage', item.printCoverage);
        if (item.width) itemDetailsHTML += createDetailItem('Width', item.width);
        if (item.height) itemDetailsHTML += createDetailItem('Height', item.height);
        if (item.commonSize) itemDetailsHTML += createDetailItem('Common Size', item.commonSize);
        if (item.materialUsed) itemDetailsHTML += createDetailItem('Material Used', item.materialUsed);
        if (item.materialType) itemDetailsHTML += createDetailItem('Material Type', item.materialType);
        if (item.stickerUsed) itemDetailsHTML += createDetailItem('Sticker Used', item.stickerUsed);
        if (item.commonStickers) itemDetailsHTML += createDetailItem('Common Stickers', item.commonStickers);
        if (item.commonSizes) itemDetailsHTML += createDetailItem('Common Sizes', item.commonSizes);
        if (item.plaquesOption) itemDetailsHTML += createDetailItem('Option', item.plaquesOption);
        if (item.quantity) itemDetailsHTML += createDetailItem('Quantity', item.quantity);
        if (item.notes) itemDetailsHTML += `<div style="margin-top: 5px; margin-bottom: 10px;"><strong>Notes:</strong> <span style="color: #666;">${item.notes}</span></div>`;
        
        itemsHTML += `<div style="border-left: 3px solid #E94E9F; padding-left: 15px; margin-bottom: 15px;">${itemDetailsHTML}</div>`;
    });

    // Customer info
    let customerHTML = '';
    if (order.customerInfo) {
        customerHTML = `
            <div class="customer-info">
                <div class="customer-info-title">Customer Information</div>
                <div class="customer-details">
                    ${order.customerInfo.name ? createDetailItem('Name', order.customerInfo.name) : ''}
                    ${order.customerInfo.email ? createDetailItem('Email', order.customerInfo.email) : ''}
                    ${order.customerInfo.phone ? createDetailItem('Phone', order.customerInfo.phone) : ''}
                </div>
            </div>
        `;
    }

    // Determine order status (you can customize this logic)
    const status = determineOrderStatus(order);
    const statusClass = `status-${status.toLowerCase()}`;
    
    const itemCount = items.length;
    const serviceType = items[0]?.serviceType || order.serviceType || 'Various Services';

    card.innerHTML = `
        <div class="order-header">
            <div>
                <div class="order-id">${order.orderId || 'N/A'}</div>
                <div class="order-date">${formattedDate}</div>
                <span class="service-badge">${itemCount} Item(s)</span>
            </div>
            <span class="order-status ${statusClass}">${status}</span>
        </div>
        <div class="order-details">
            ${itemsHTML}
        </div>
        ${customerHTML}
    `;

    return card;
}

// Create detail item HTML
function createDetailItem(label, value) {
    return `
        <div class="detail-item">
            <span class="detail-label">${label}</span>
            <span class="detail-value">${value}</span>
        </div>
    `;
}

// Determine order status (customize based on your logic)
function determineOrderStatus(order) {
    // You can add logic here to determine status based on order date, etc.
    // For now, we'll use a simple logic
    const orderDate = new Date(order.orderDate);
    const daysSinceOrder = (new Date() - orderDate) / (1000 * 60 * 60 * 24);
    
    if (daysSinceOrder < 1) {
        return 'Pending';
    } else if (daysSinceOrder < 7) {
        return 'Processing';
    } else {
        return 'Completed';
    }
}

