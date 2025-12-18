@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-card">
    
    <div class="dashboard-controls">
        
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">{{ $newOrders }}</div>
            <div class="stat-label">New Orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $pendingOrders }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $inProcessOrders }}</div>
            <div class="stat-label">In Process</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $completedOrders }}</div>
            <div class="stat-label">Completed</div>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="recent-orders-section">
        <h3 class="section-title">Recent Orders</h3>
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $recentOrders = \App\Models\Order::with('user', 'service')->latest()->take(5)->get();
                    @endphp
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->service_name ?? ($order->service ? $order->service->name : 'N/A') }}</td>
                        <td>₱{{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->diffForHumans() }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn-view-small">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 20px;">No recent orders</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('admin.orders.index') }}" class="view-all-btn">View All Orders →</a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="quick-stats-section">
        <h3 class="section-title">Quick Statistics</h3>
        <div class="quick-stats-grid">
            @php
                $totalOrders = \App\Models\Order::count();
                $totalCustomers = \App\Models\User::where('role', 'user')->count();
                $todayOrders = \App\Models\Order::whereDate('created_at', today())->count();
            @endphp
            <div class="quick-stat-card">
                <div class="quick-stat-icon" style="background: #e74c3c;">📦</div>
                <div class="quick-stat-details">
                    <div class="quick-stat-value">{{ $totalOrders }}</div>
                    <div class="quick-stat-label">Total Orders</div>
                </div>
            </div>
            <div class="quick-stat-card">
                <div class="quick-stat-icon" style="background: #9b59b6;">👥</div>
                <div class="quick-stat-details">
                    <div class="quick-stat-value">{{ $totalCustomers }}</div>
                    <div class="quick-stat-label">Total Customers</div>
                </div>
            </div>
            <div class="quick-stat-card">
                <div class="quick-stat-icon" style="background: #f39c12;">📅</div>
                <div class="quick-stat-details">
                    <div class="quick-stat-value">{{ $todayOrders }}</div>
                    <div class="quick-stat-label">Today's Orders</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Services -->
    <div class="popular-services-section">
        <h3 class="section-title">Popular Services</h3>
        <div class="services-grid">
            @php
                $popularServices = \App\Models\Order::select('service_name', \DB::raw('count(*) as total'))
                    ->whereNotNull('service_name')
                    ->groupBy('service_name')
                    ->orderBy('total', 'desc')
                    ->take(4)
                    ->get();
            @endphp
            @forelse($popularServices as $service)
            <div class="service-stat-card">
                <div class="service-stat-count">{{ $service->total }}</div>
                <div class="service-stat-name">{{ $service->service_name }}</div>
                <div class="service-stat-label">Orders</div>
            </div>
            @empty
            <p style="text-align: center; color: #999;">No service data available</p>
            @endforelse
        </div>
    </div>
</div>

<style>
/* Recent Orders Section */
.recent-orders-section {
    margin-top: 40px;
}

.section-title {
    font-size: 20px;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #ea2083;
}

.table-container {
    overflow-x: auto;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th,
.data-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #f0f0f0;
}

.data-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.data-table td {
    color: #666;
    font-size: 14px;
}

.data-table tbody tr:hover {
    background-color: #f9f9f9;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    display: inline-block;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-processing {
    background: #cfe2ff;
    color: #084298;
}

.status-completed {
    background: #d1e7dd;
    color: #0f5132;
}

.status-cancelled {
    background: #f8d7da;
    color: #842029;
}

.btn-view-small {
    padding: 6px 12px;
    background: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 12px;
    display: inline-block;
    transition: background 0.3s ease;
}

.btn-view-small:hover {
    background: #2980b9;
}

.view-all-btn {
    padding: 10px 24px;
    background: #ea2083;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    display: inline-block;
    transition: background 0.3s ease;
}

.view-all-btn:hover {
    background: #c01a6a;
}

/* Quick Stats Section */
.quick-stats-section {
    margin-top: 40px;
}

.quick-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.quick-stat-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.3s ease;
}

.quick-stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
}

.quick-stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.quick-stat-details {
    flex: 1;
}

.quick-stat-value {
    font-size: 24px;
    font-weight: bold;
    color: #333;
    margin-bottom: 5px;
}

.quick-stat-label {
    font-size: 14px;
    color: #666;
}

/* Popular Services Section */
.popular-services-section {
    margin-top: 40px;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.service-stat-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 30px;
    border-radius: 12px;
    text-align: center;
    color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.service-stat-card:hover {
    transform: translateY(-5px);
}

.service-stat-count {
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 10px;
}

.service-stat-name {
    font-size: 16px;
    font-weight: 500;
    margin-bottom: 5px;
}

.service-stat-label {
    font-size: 12px;
    opacity: 0.8;
}

/* Responsive */
@media (max-width: 768px) {
    .quick-stats-grid {
        grid-template-columns: 1fr;
    }
    
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endsection
