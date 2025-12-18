<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Request - VTA LINK PRINTING SERVICES</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #333333;
            background: linear-gradient(to bottom, 
                #ff00ff 0%,
                #ff00ff 20%,
                #e0b0ff 40%,
                #b0e0ff 60%,
                #ffff00 100%
            );
            min-height: 100vh;
            padding: 0;
        }

        .order-form-header {
            background: white;
            padding: 15px 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .order-form-header .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-to-services {
            color: #666666;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .back-to-services:hover {
            color: #E94E9F;
        }

        .header-links {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .contact-link-header, .view-history-link, .logout-link-header {
            background: #E94E9F;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 8px rgba(233, 78, 159, 0.3);
        }

        .logout-link-header {
            background: #dc3545;
        }

        .contact-link-header:hover, .view-history-link:hover {
            background: #d13d8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.4);
        }

        .logout-link-header:hover {
            background: #c82333;
        }

        .main-content {
            max-width: 800px;
            margin: 0 auto 40px;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .header-section {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .page-title {
            font-size: 32px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 10px;
        }

        .page-subtitle {
            font-size: 16px;
            color: #666666;
        }

        .order-summary-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 24px;
            font-weight: bold;
            color: #333333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #E94E9F;
        }

        .order-summary {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 20px;
            border: 1px solid #e0e0e0;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-weight: 600;
            color: #555555;
            flex: 1;
        }

        .summary-value {
            color: #333333;
            flex: 2;
            text-align: right;
        }

        .service-type {
            background: #E94E9F;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-block;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .form-section {
            margin-top: 30px;
        }

        .order-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 600;
            color: #333333;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #E94E9F;
            box-shadow: 0 0 0 3px rgba(233, 78, 159, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .btn-primary,
        .btn-secondary {
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #E94E9F;
            color: white;
        }

        .btn-primary:hover {
            background: #d13d8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 78, 159, 0.3);
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #333333;
            border: 2px solid #e0e0e0;
        }

        .btn-secondary:hover {
            background: #e8e8e8;
            border-color: #d0d0d0;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-group input[type="file"] {
            padding: 10px;
            border: 2px dashed #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            background: #f9f9f9;
            transition: all 0.3s ease;
        }

        .form-group input[type="file"]:hover {
            border-color: #E94E9F;
            background: white;
        }

        .form-group input[type="file"]:focus {
            outline: none;
            border-color: #E94E9F;
            background: white;
            box-shadow: 0 0 0 3px rgba(233, 78, 159, 0.1);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .order-form-header .header-content {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .header-links {
                width: 100%;
                flex-direction: column;
                gap: 10px;
            }

            .contact-link-header,
            .view-history-link,
            .logout-link-header {
                width: 100%;
                justify-content: center;
            }

            .main-content {
                padding: 30px 20px;
            }

            .page-title {
                font-size: 28px;
            }

            .section-title {
                font-size: 20px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
            }

            .summary-item {
                flex-direction: column;
                gap: 5px;
            }

            .summary-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <header class="order-form-header">
        <div class="header-content">
            <a href="{{ route('services') }}" class="back-to-services">← Back to Services</a>
            <div class="header-links">
                <a href="{{ route('contact') }}" class="contact-link-header">📞 Contact</a>
                <a href="{{ route('order.history') }}" class="view-history-link">📦 View Order History</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-link-header" style="border: none; font-family: inherit;">🚪 Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="main-content">
        <div class="header-section">
            <h1 class="page-title">Complete Your Order</h1>
            <p class="page-subtitle">Review your selections and provide your details</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="order-summary-section">
            <h2 class="section-title">Order Summary</h2>
            <div class="order-summary" id="orderSummaryContent">
                @if(isset($service))
                    <span class="service-type" id="serviceTypeBadge">Loading...</span>
                    <div class="summary-item">
                        <span class="summary-label">Service:</span>
                        <span class="summary-value" id="serviceNameValue">Loading...</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Description:</span>
                        <span class="summary-value">{{ $service->description }}</span>
                    </div>
                    @if($service->price)
                        <div class="summary-item">
                            <span class="summary-label">Base Price (per unit):</span>
                            <span class="summary-value" id="basePriceDisplay">₱{{ number_format($service->price, 2) }}</span>
                        </div>
                        <div class="summary-item" style="background: #fff3e0; margin-top: 10px; padding: 15px; border-radius: 8px;">
                            <span class="summary-label" style="font-size: 18px; color: #e65100;">Total Price:</span>
                            <span class="summary-value" id="totalPriceDisplay" style="font-size: 20px; font-weight: bold; color: #e65100;">₱{{ number_format($service->price, 2) }}</span>
                        </div>
                    @endif
                @endif
                <!-- Additional selections from sessionStorage will be added here -->
                <div id="additionalSelections"></div>
                
                <!-- Hidden input to store base price for JavaScript calculation -->
                <input type="hidden" id="basePrice" value="{{ $service->price ?? 0 }}">
            </div>
        </div>

        <div class="form-section">
            <h2 class="section-title">Order Details</h2>
            <form id="orderForm" class="order-form" method="POST" action="{{ route('order.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="service_id" value="{{ $service->id ?? '' }}">
                <input type="hidden" name="service_name" id="service_name" value="">

                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" required min="1" placeholder="Enter quantity" value="{{ old('quantity', 1) }}" onchange="updateTotalPrice()" oninput="updateTotalPrice()">
                    <small style="color: #666; font-size: 13px; margin-top: 5px; display: block;">Total price will update automatically based on quantity</small>
                </div>

                <div class="form-group">
                    <label for="design_image">Upload Your Design (Optional)</label>
                    <input type="file" id="design_image" name="design_image" accept="image/*" onchange="previewImage(event)">
                    <small style="color: #666; font-size: 13px; margin-top: 5px; display: block;">Supported formats: JPG, PNG, GIF (Max 5MB)</small>
                    <div id="imagePreview" style="margin-top: 15px; display: none;">
                        <img id="previewImg" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 2px solid #e0e0e0;">
                        <button type="button" onclick="removeImage()" style="margin-top: 10px; padding: 8px 16px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">Remove Image</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="notes">Additional Notes / Special Instructions</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="Any special instructions or additional details...">{{ old('notes') }}</textarea>
                </div>

                <div class="form-actions">
                    <a href="{{ route('exploreservices') }}" class="btn-secondary">← Back to Explore services</a>
                    <button type="submit" class="btn-primary">Submit Order</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Update total price based on quantity
        function updateTotalPrice() {
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            const basePrice = parseFloat(document.getElementById('basePrice').value) || 0;
            const totalPrice = basePrice * quantity;
            
            const totalPriceDisplay = document.getElementById('totalPriceDisplay');
            if (totalPriceDisplay) {
                totalPriceDisplay.textContent = '₱' + totalPrice.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }
        }
        
        // Image preview functions
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                // Check file size (5MB = 5 * 1024 * 1024 bytes)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB');
                    event.target.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }
        
        function removeImage() {
            document.getElementById('design_image').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('previewImg').src = '';
        }
        
        // Load order data from sessionStorage
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize total price on page load
            updateTotalPrice();
            
            const orderData = JSON.parse(sessionStorage.getItem('orderData') || '{}');
            
            console.log('Order Data from sessionStorage:', orderData); // Debug log
            
            const serviceTypeBadge = document.getElementById('serviceTypeBadge');
            const serviceNameValue = document.getElementById('serviceNameValue');
            const serviceNameInput = document.getElementById('service_name');
            
            // Update service type badge and service name if sessionStorage has it
            if (orderData.serviceType) {
                console.log('Updating service type to:', orderData.serviceType); // Debug log
                
                // Set the hidden input value to submit with the form
                if (serviceNameInput) {
                    serviceNameInput.value = orderData.serviceType;
                    console.log('Hidden input set to:', orderData.serviceType); // Debug log
                }
                
                // Update the service type badge
                if (serviceTypeBadge) {
                    serviceTypeBadge.textContent = orderData.serviceType;
                    console.log('Badge updated to:', orderData.serviceType); // Debug log
                }
                
                // Update the service name value in summary
                if (serviceNameValue) {
                    serviceNameValue.textContent = orderData.serviceType;
                    console.log('Service name value updated to:', orderData.serviceType); // Debug log
                }
            } else {
                console.log('No serviceType found in sessionStorage'); // Debug log
                
                // Fallback to database service name if no sessionStorage
                const defaultServiceName = '{{ $service->name ?? "Service" }}';
                if (serviceTypeBadge) {
                    serviceTypeBadge.textContent = defaultServiceName;
                }
                if (serviceNameValue) {
                    serviceNameValue.textContent = defaultServiceName;
                }
                if (serviceNameInput) {
                    serviceNameInput.value = defaultServiceName;
                }
            }
            
            if (Object.keys(orderData).length > 1) { // More than just empty object
                const additionalSelectionsDiv = document.getElementById('additionalSelections');
                let html = '<div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #e0e0e0;">';
                html += '<h3 style="font-size: 18px; font-weight: bold; color: #333; margin-bottom: 15px;">Your Selections</h3>';
                
                // Display all selections (skip serviceType as it's already shown above)
                if (orderData.serviceType) {
                    // Already updated the main service display above
                }
                if (orderData.width) {
                    html += `<div class="summary-item"><span class="summary-label">Width:</span><span class="summary-value">${orderData.width}</span></div>`;
                }
                if (orderData.height) {
                    html += `<div class="summary-item"><span class="summary-label">Height:</span><span class="summary-value">${orderData.height}</span></div>`;
                }
                if (orderData.commonSize) {
                    html += `<div class="summary-item"><span class="summary-label">Size:</span><span class="summary-value">${orderData.commonSize}</span></div>`;
                }
                if (orderData.commonSizes) {
                    html += `<div class="summary-item"><span class="summary-label">Size:</span><span class="summary-value">${orderData.commonSizes}</span></div>`;
                }
                if (orderData.plaquesOption) {
                    html += `<div class="summary-item"><span class="summary-label">Custom Dimension:</span><span class="summary-value">${orderData.plaquesOption}</span></div>`;
                }
                if (orderData.materialUsed) {
                    html += `<div class="summary-item"><span class="summary-label">Material:</span><span class="summary-value">${orderData.materialUsed}</span></div>`;
                }
                if (orderData.materialType) {
                    html += `<div class="summary-item"><span class="summary-label">Material Type:</span><span class="summary-value">${orderData.materialType}</span></div>`;
                }
                if (orderData.commonStickers) {
                    html += `<div class="summary-item"><span class="summary-label">Sticker Shape:</span><span class="summary-value">${orderData.commonStickers}</span></div>`;
                }
                if (orderData.stickerUsed) {
                    html += `<div class="summary-item"><span class="summary-label">Sticker Use:</span><span class="summary-value">${orderData.stickerUsed}</span></div>`;
                }
                if (orderData.size) {
                    html += `<div class="summary-item"><span class="summary-label">Size:</span><span class="summary-value">${orderData.size}</span></div>`;
                }
                if (orderData.customSize) {
                    html += `<div class="summary-item"><span class="summary-label">Custom Size:</span><span class="summary-value">${orderData.customSize}</span></div>`;
                }
                if (orderData.printCoverage) {
                    html += `<div class="summary-item"><span class="summary-label">Print Coverage:</span><span class="summary-value">${orderData.printCoverage}</span></div>`;
                }
                if (orderData.customCoverage) {
                    html += `<div class="summary-item"><span class="summary-label">Custom Coverage:</span><span class="summary-value">${orderData.customCoverage}</span></div>`;
                }
                
                html += '</div>';
                additionalSelectionsDiv.innerHTML = html;
                
                // Also add all selections to the notes field for reference
                const notesTextarea = document.getElementById('notes');
                let orderDetails = 'Order Details:\n';
                orderDetails += `Service: ${orderData.serviceType || 'N/A'}\n`;
                if (orderData.width) orderDetails += `Width: ${orderData.width}\n`;
                if (orderData.height) orderDetails += `Height: ${orderData.height}\n`;
                if (orderData.commonSize) orderDetails += `Size: ${orderData.commonSize}\n`;
                if (orderData.commonSizes) orderDetails += `Size: ${orderData.commonSizes}\n`;
                if (orderData.plaquesOption) orderDetails += `Custom: ${orderData.plaquesOption}\n`;
                if (orderData.materialUsed) orderDetails += `Material: ${orderData.materialUsed}\n`;
                if (orderData.materialType) orderDetails += `Material Type: ${orderData.materialType}\n`;
                if (orderData.commonStickers) orderDetails += `Sticker Shape: ${orderData.commonStickers}\n`;
                if (orderData.stickerUsed) orderDetails += `Sticker Use: ${orderData.stickerUsed}\n`;
                if (orderData.size) orderDetails += `Size: ${orderData.size}\n`;
                if (orderData.printCoverage) orderDetails += `Print Coverage: ${orderData.printCoverage}\n`;
                
                if (notesTextarea.value.trim() === '') {
                    notesTextarea.value = orderDetails + '\nAdditional Notes:\n';
                }
            }
        });
    </script>
</body>
</html>
