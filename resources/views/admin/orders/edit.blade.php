@extends('layouts.admin')

@section('title', 'Edit Order')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/orders.css') }}">
@endpush

@section('content')
<div class="dashboard-card">
    <h2 class="dashboard-title">Edit Order #{{ $order->id }}</h2>
    
    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="order-form" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        
        <div class="form-grid">
            <!-- Customer Information -->
            <div class="form-section">
                <h3 class="section-title">Customer Information</h3>
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" value="{{ $order->user->name }}" disabled class="form-control">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" value="{{ $order->user->email }}" disabled class="form-control">
                </div>
            </div>

            <!-- Order Details -->
            <div class="form-section">
                <h3 class="section-title">Order Details</h3>
                <div class="form-group">
                    <label>Service</label>
                    <input type="text" value="{{ $order->service_name }}" disabled class="form-control">
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" value="{{ $order->quantity }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Total Price</label>
                    <input type="number" name="total_price" value="{{ $order->total_price }}" step="0.01" class="form-control" required>
                </div>
            </div>

            <!-- Additional Details -->
            <div class="form-section full-width">
                <h3 class="section-title">Additional Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>Width</label>
                        <input type="text" name="width" value="{{ $order->width }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Height</label>
                        <input type="text" name="height" value="{{ $order->height }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Material</label>
                        <input type="text" name="material_used" value="{{ $order->material_used }}" class="form-control">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Order Details</label>
                    <textarea name="order_details" rows="4" class="form-control">{{ $order->order_details }}</textarea>
                </div>

                <div class="form-group">
                    <label>Order Notes</label>
                    <textarea name="notes" rows="4" class="form-control" placeholder="Special instructions or additional notes">{{ $order->notes }}</textarea>
                </div>
            </div>

            <!-- Current Design Image -->
            <div class="form-section full-width">
                <h3 class="section-title">Customer Design Image</h3>
                
                @if($order->image)
                <div style="margin-bottom: 20px; padding: 20px; background: #f9f9f9; border-radius: 8px;">
                    <p style="margin-bottom: 10px; color: #666; font-size: 14px; font-weight: 600;">Current Image:</p>
                    <img src="{{ asset('storage/' . $order->image) }}" 
                         alt="Current Design" 
                         id="currentImage"
                         style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 2px solid #e0e0e0; cursor: pointer; display: block; margin-bottom: 10px;"
                         onclick="window.open('{{ asset('storage/' . $order->image) }}', '_blank')">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <a href="{{ asset('storage/' . $order->image) }}" target="_blank" style="color: #E94E9F; text-decoration: none; font-size: 14px;">📥 View Full Size</a>
                        <label>
                            <input type="checkbox" name="remove_image" value="1" id="removeImageCheckbox" onchange="toggleImageRemoval()">
                            <span style="color: #dc3545; font-size: 14px; margin-left: 5px;">Remove this image</span>
                        </label>
                    </div>
                </div>
                @endif

                <div class="form-group">
                    <label>{{ $order->image ? 'Replace with New Image' : 'Upload Design Image' }} (Optional)</label>
                    <input type="file" 
                           id="design_image" 
                           name="design_image" 
                           accept="image/*" 
                           class="form-control"
                           onchange="previewNewImage(event)"
                           style="padding: 10px; border: 2px dashed #ddd; cursor: pointer;">
                    <small style="color: #666; font-size: 12px; display: block; margin-top: 5px;">Supported formats: JPG, PNG, GIF (Max 5MB)</small>
                    
                    <div id="newImagePreview" style="margin-top: 15px; display: none;">
                        <p style="margin-bottom: 10px; color: #666; font-size: 14px; font-weight: 600;">New Image Preview:</p>
                        <img id="previewImg" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 2px solid #28a745;">
                        <button type="button" onclick="cancelNewImage()" style="margin-top: 10px; padding: 8px 16px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">Cancel</button>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="form-section full-width">
                <h3 class="section-title">Order Status</h3>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Order</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('styles')
<style>
    .order-form {
        margin-top: 30px;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
    
    .form-section {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .form-section.full-width {
        grid-column: 1 / -1;
    }
    
    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ea2083;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #555;
        font-size: 14px;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #ea2083;
    }
    
    .form-control:disabled {
        background-color: #f5f5f5;
        cursor: not-allowed;
    }
    
    .form-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }
    
    .form-actions {
        margin-top: 30px;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }
    
    .btn {
        padding: 10px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .btn-primary {
        background: #ea2083;
        color: white;
    }
    
    .btn-primary:hover {
        background: #c01a6a;
    }
    
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #5a6268;
    }
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    function previewNewImage(event) {
        const file = event.target.files[0];
        if (file) {
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB');
                event.target.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('newImagePreview').style.display = 'block';
                
                // Hide current image when new one is selected
                const currentImg = document.getElementById('currentImage');
                if (currentImg) {
                    currentImg.parentElement.style.opacity = '0.5';
                }
            };
            reader.readAsDataURL(file);
        }
    }
    
    function cancelNewImage() {
        document.getElementById('design_image').value = '';
        document.getElementById('newImagePreview').style.display = 'none';
        document.getElementById('previewImg').src = '';
        
        // Restore current image opacity
        const currentImg = document.getElementById('currentImage');
        if (currentImg) {
            currentImg.parentElement.style.opacity = '1';
        }
    }
    
    function toggleImageRemoval() {
        const checkbox = document.getElementById('removeImageCheckbox');
        const currentImg = document.getElementById('currentImage');
        
        if (currentImg) {
            if (checkbox.checked) {
                currentImg.parentElement.style.opacity = '0.3';
                currentImg.style.filter = 'grayscale(100%)';
            } else {
                currentImg.parentElement.style.opacity = '1';
                currentImg.style.filter = 'none';
            }
        }
    }
</script>
@endpush
@endsection
