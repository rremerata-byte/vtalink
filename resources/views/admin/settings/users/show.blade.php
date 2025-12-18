@extends('layouts.admin')

@section('title', 'User Details')

@section('content')
<div class="dashboard-card">
    <div class="user-header">
        <h2 class="dashboard-title">User Details</h2>
        <a href="{{ route('admin.settings.index') }}" class="btn-back">← Back to User Management</a>
    </div>

    <div class="user-details-grid">
        <!-- User Information -->
        <div class="detail-section">
            <h3 class="section-title">User Information</h3>
            <div class="detail-row">
                <span class="detail-label">User ID:</span>
                <span class="detail-value">#{{ $user->id }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Name:</span>
                <span class="detail-value">{{ $user->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value">{{ $user->email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Role:</span>
                <span class="detail-value">
                    <span class="role-badge role-{{ $user->role }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </span>
            </div>
        </div>

        <!-- Account Status -->
        <div class="detail-section">
            <h3 class="section-title">Account Status</h3>
            <div class="detail-row">
                <span class="detail-label">Email Verified:</span>
                <span class="detail-value">
                    @if($user->email_verified_at)
                        <span class="status-badge status-verified">✓ Verified</span>
                    @else
                        <span class="status-badge status-unverified">✗ Not Verified</span>
                    @endif
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Registered:</span>
                <span class="detail-value">{{ $user->created_at->format('M d, Y h:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Account Age:</span>
                <span class="detail-value">{{ $user->created_at->diffForHumans() }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Last Updated:</span>
                <span class="detail-value">{{ $user->updated_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>

        <!-- User Activity -->
        <div class="detail-section full-width">
            <h3 class="section-title">User Activity Statistics</h3>
            <div class="stats-grid">
                @php
                    $totalOrders = \App\Models\Order::where('user_id', $user->id)->count();
                    $pendingOrders = \App\Models\Order::where('user_id', $user->id)->where('status', 'pending')->count();
                    $completedOrders = \App\Models\Order::where('user_id', $user->id)->where('status', 'completed')->count();
                    $totalSpent = \App\Models\Order::where('user_id', $user->id)->sum('total_price');
                @endphp
                <div class="stat-card">
                    <div class="stat-icon" style="background: #3498db;">📦</div>
                    <div class="stat-details">
                        <div class="stat-value">{{ $totalOrders }}</div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f39c12;">⏳</div>
                    <div class="stat-details">
                        <div class="stat-value">{{ $pendingOrders }}</div>
                        <div class="stat-label">Pending Orders</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #2ecc71;">✓</div>
                    <div class="stat-details">
                        <div class="stat-value">{{ $completedOrders }}</div>
                        <div class="stat-label">Completed Orders</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e74c3c;">₱</div>
                    <div class="stat-details">
                        <div class="stat-value">₱{{ number_format($totalSpent, 2) }}</div>
                        <div class="stat-label">Total Spent</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="detail-section full-width">
            <h3 class="section-title">Recent Orders</h3>
            <div class="table-container">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Service</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $recentOrders = \App\Models\Order::where('user_id', $user->id)->latest()->take(5)->get();
                        @endphp
                        @forelse($recentOrders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->service_name ?? 'N/A' }}</td>
                            <td>₱{{ number_format($order->total_price, 2) }}</td>
                            <td>
                                <span class="order-status status-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-view-order">View</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 20px; color: #999;">No orders yet</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" style="display: inline;">
            @csrf
            @method('PATCH')
            <select name="role" onchange="if(confirm('Change user role?')) this.form.submit();" class="role-update-select">
                <option value="">-- Change Role --</option>
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </form>
        
        <a href="mailto:{{ $user->email }}" class="btn-email">Send Email</a>
    </div>
</div>

<style>
    .user-header {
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

    .user-details-grid {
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

    .role-badge {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .role-admin {
        background: #d4edda;
        color: #155724;
    }

    .role-user {
        background: #d1ecf1;
        color: #0c5460;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-verified {
        background: #d1e7dd;
        color: #0a3622;
    }

    .status-unverified {
        background: #f8d7da;
        color: #58151c;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        background: white;
        padding: 15px;
        border-radius: 8px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .stat-details {
        flex: 1;
    }

    .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #2c3e50;
    }

    .stat-label {
        font-size: 12px;
        color: #666;
        margin-top: 2px;
    }

    .table-container {
        overflow-x: auto;
        background: white;
        padding: 15px;
        border-radius: 8px;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table th,
    .orders-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e9ecef;
    }

    .orders-table th {
        background: #f8f9fa;
        font-weight: 600;
        color: #333;
    }

    .order-status {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }

    .status-new { background: #fff3cd; color: #856404; }
    .status-pending { background: #cfe2ff; color: #084298; }
    .status-in-process { background: #cff4fc; color: #055160; }
    .status-completed { background: #d1e7dd; color: #0a3622; }
    .status-cancelled { background: #f8d7da; color: #58151c; }

    .btn-view-order {
        background: #0d6efd;
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 12px;
        transition: background 0.3s;
    }

    .btn-view-order:hover {
        background: #0b5ed7;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 2px solid #e0e0e0;
    }

    .role-update-select {
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        background: white;
    }

    .btn-email {
        background: #28a745;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.3s;
    }

    .btn-email:hover {
        background: #218838;
    }
</style>
@endsection
