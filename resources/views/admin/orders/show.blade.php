@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="dashboard-card">
    <div class="order-header">
        <h2 class="dashboard-title">Order Details #{{ $order->id }}</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn-back">← Back to Orders</a>
    </div>

    <div class="order-details-grid">
        <!-- Customer Information -->
        <div class="detail-section">
            <h3 class="section-title">Customer Information</h3>
            <div class="detail-row">
                <span class="detail-label">Name:</span>
                <span class="detail-value">{{ $order->user->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value">{{ $order->user->email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Customer Since:</span>
                <span class="detail-value">{{ $order->user->created_at->format('M d, Y') }}</span>
            </div>
        </div>

        <!-- Order Information -->
        <div class="detail-section">
            <h3 class="section-title">Order Information</h3>
            <div class="detail-row">
                <span class="detail-label">Order ID:</span>
                <span class="detail-value">#{{ $order->id }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value">
                    <span class="status-badge status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Order Date:</span>
                <span class="detail-value">{{ $order->created_at->format('M d, Y h:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Last Updated:</span>
                <span class="detail-value">{{ $order->updated_at->diffForHumans() }}</span>
            </div>
        </div>

        <!-- Service Details -->
        <div class="detail-section">
            <h3 class="section-title">Service Details</h3>
            <div class="detail-row">
                <span class="detail-label">Service:</span>
                <span class="detail-value">{{ $order->service_name ?? ($order->service ? $order->service->name : 'N/A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Quantity:</span>
                <span class="detail-value">{{ $order->quantity }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Price:</span>
                <span class="detail-value total-price">₱{{ number_format($order->total_price, 2) }}</span>
            </div>
        </div>

        <!-- Specifications -->
        

        <!-- Order Notes/Description -->
        @if($order->notes)
        <div class="detail-section full-width">
            <h3 class="section-title">Order Notes / Special Instructions</h3>
            <div class="detail-content">
                {{ $order->notes }}
            </div>
        </div>
        @endif

        <!-- Additional Details -->
        @if($order->order_details)
        <div class="detail-section full-width">
            <h3 class="section-title">Additional Details</h3>
            <div class="detail-content">
                {{ $order->order_details }}
            </div>
        </div>
        @endif

        <!-- Uploaded Design Image -->
        @if($order->image)
        <div class="detail-section full-width">
            <h3 class="section-title">Customer Design Image</h3>
            <div class="image-container">
                <img src="{{ asset('storage/' . $order->image) }}" alt="Order Design" class="order-image">
                <p style="text-align: center; margin-top: 10px; color: #666; font-size: 14px;">
                    <a href="{{ asset('storage/' . $order->image) }}" target="_blank" style="color: #E94E9F; text-decoration: none;">View Full Size</a>
                </p>
            </div>
        </div>
        @endif
    </div>

    <!-- Action Buttons -->
    
</div>

<style>
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .btn-back {
        background: #6c757d;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.3s;
    }

    .btn-back:hover {
        background: #5a6268;
    }

    .order-details-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .detail-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }

    .detail-section.full-width {
        grid-column: 1 / -1;
    }

    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ddd;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e9ecef;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 500;
        color: #666;
    }

    .detail-value {
        font-weight: 400;
        color: #333;
        text-align: right;
    }

    .total-price {
        font-size: 18px;
        font-weight: 700;
        color: #2c3e50;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-new { background: #fff3cd; color: #856404; }
    .status-pending { background: #cfe2ff; color: #084298; }
    .status-in-process { background: #cff4fc; color: #055160; }
    .status-completed { background: #d1e7dd; color: #0a3622; }
    .status-cancelled { background: #f8d7da; color: #58151c; }

    .detail-content {
        background: white;
        padding: 15px;
        border-radius: 4px;
        line-height: 1.6;
        color: #555;
    }

    .image-container {
        text-align: center;
        background: white;
        padding: 20px;
        border-radius: 8px;
    }

    .order-image {
        max-width: 100%;
        max-height: 500px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 2px solid #e0e0e0;
    }

    .status-update-select {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        background: white;
    }

    .btn-edit {
        background: #ffc107;
        color: #000;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.3s;
    }

    .btn-edit:hover {
        background: #ffb300;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-delete:hover {
        background: #c82333;
    }
</style>
@endsection
