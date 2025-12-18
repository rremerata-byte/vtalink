@extends('layouts.admin')

@section('title', 'Service Details')

@section('content')
<div class="dashboard-card">
    <div class="service-header">
        <h2 class="dashboard-title">Service Details</h2>
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">← Back to Services</a>
    </div>
    
    <div class="service-details-grid">
        <!-- Service Information -->
        <div class="detail-section">
            <h3 class="section-title">Service Information</h3>
            <div class="detail-item">
                <span class="detail-label">ID:</span>
                <span class="detail-value">{{ $service->id }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Name:</span>
                <span class="detail-value">{{ $service->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Price:</span>
                <span class="detail-value price">₱{{ number_format($service->price, 2) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status:</span>
                <span class="badge badge-{{ $service->is_active ? 'success' : 'secondary' }}">
                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
        </div>

        
        
    </div>

</div>

@push('styles')
<style>
    .service-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .service-details-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
        margin-bottom: 30px;
    }

    .detail-section {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .detail-section.full-width {
        grid-column: 1 / -1;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #ea2083;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #555;
        font-size: 14px;
    }

    .detail-value {
        color: #333;
        font-size: 14px;
    }

    .detail-value.price {
        font-size: 20px;
        font-weight: bold;
        color: #ea2083;
    }

    .detail-content {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        color: #333;
        line-height: 1.6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 25px;
        border-radius: 10px;
        text-align: center;
        color: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .stat-number {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .stat-label {
        font-size: 14px;
        opacity: 0.9;
    }

    .timestamps-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .badge {
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        display: inline-block;
    }

    .badge-success {
        background: #d1e7dd;
        color: #0f5132;
    }

    .badge-secondary {
        background: #e2e3e5;
        color: #383d41;
    }

    .service-actions {
        display: flex;
        gap: 10px;
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #5a6268;
    }

    .btn-warning {
        background: #ffc107;
        color: #000;
    }

    .btn-warning:hover {
        background: #e0a800;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    @media (max-width: 768px) {
        .service-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }

        .service-details-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .timestamps-grid {
            grid-template-columns: 1fr;
        }

        .service-actions {
            flex-direction: column;
        }
    }
</style>
@endpush
@endsection
