@extends('layouts.admin')

@section('title', 'Services Management')

@section('content')
<div class="services-container">
    <h2 class="services-title">SERVICES</h2>
    
    <div class="services-grid">
        @forelse($services as $index => $service)
            @php
                $cardClass = 'service-card';
                // Alternate between left and right columns
                $position = ($index % 2 == 0) ? 'left' : 'right';
                $row = floor($index / 2) + 1;
                $cardClass .= " card-{$position}-{$row}";
            @endphp
            
            <div class="{{ $cardClass }}">
                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to remove this service?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="close-btn" aria-label="Remove service">×</button>
                </form>
                <h3 class="service-title">{{ $service->name }}</h3>
                <p class="service-description">{{ $service->description ?? 'No description available' }}</p>
                <p class="service-price">₱{{ number_format($service->price, 2) }}</p>
                <span class="service-status {{ $service->is_active ? 'status-active' : 'status-inactive' }}">
                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                </span>
                <div class="service-actions">
                    <a href="{{ route('admin.services.show', $service) }}" class="btn-view-orders">View Details</a>
                    <a href="{{ route('admin.services.edit', $service) }}" class="btn-edit-service">Edit Service</a>
                </div>
            </div>
        @empty
            <div class="no-services">
                <p>No services found. Add your first service to get started!</p>
            </div>
        @endforelse
    </div>

    <!-- Add Service Button -->
</div>
@push('styles')
<style>
    .services-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px;
    }

    .services-title {
        font-size: 32px;
        font-weight: bold;
        color: #000000;
        margin-bottom: 40px;
        text-align: center;
        font-family: sans-serif;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    /* Specific card positioning for 2-column layout */
    .card-left-1 {
        grid-column: 1;
        grid-row: 1;
    }

    .card-right-1 {
        grid-column: 2;
        grid-row: 1;
    }

    .card-left-2 {
        grid-column: 1;
        grid-row: 2;
    }

    .card-right-2 {
        grid-column: 2;
        grid-row: 2;
    }

    .card-left-3 {
        grid-column: 1;
        grid-row: 3;
    }

    .service-card {
        background-color: #FFFFFF;
        border-radius: 15px;
        padding: 25px;
        border: 1px solid #E0E0E0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .close-btn {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: #d9d2d2;
        border: none;
        color: #FFFFFF;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        line-height: 1;
        transition: transform 0.2s ease;
        z-index: 10;
    }

    .close-btn:hover {
        transform: scale(1.2);
    }

    .service-title {
        font-size: 20px;
        font-weight: bold;
        color: #000000;
        margin-bottom: 12px;
        margin-right: 30px;
    }

    .service-description {
        font-size: 14px;
        color: #000000;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .service-price {
        font-size: 16px;
        font-weight: 600;
        color: #000000;
        margin-bottom: 10px;
    }

    .service-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 15px;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .service-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-view-orders,
    .btn-edit-service {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-view-orders {
        background-color: #FFD700;
        color: #000000;
    }

    .btn-view-orders:hover {
        background-color: #FFC107;
        transform: translateY(-2px);
    }

    .btn-edit-service {
        background-color: #E0E0E0;
        color: #000000;
    }

    .btn-edit-service:hover {
        background-color: #D0D0D0;
        transform: translateY(-2px);
    }

    .btn-add-service {
        display: block;
        margin-left: auto;
        margin-top: 20px;
        padding: 12px 30px;
        background-color: #FFD700;
        color: #000000;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.2s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-decoration: none;
    }

    .btn-add-service:hover {
        background-color: #FFC107;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .no-services {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        color: #666;
        font-size: 18px;
        background-color: #FFFFFF;
        border-radius: 15px;
        border: 1px solid #E0E0E0;
    }

    @media (max-width: 768px) {
        .services-grid {
            grid-template-columns: 1fr;
        }

        .service-card {
            grid-column: 1 !important;
        }
    }
</style>
@endpush
@endsection
