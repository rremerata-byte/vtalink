@extends('layouts.admin')

@section('title', 'Settings - User Management')

@section('content')
<link rel="stylesheet" href="{{ asset('css/admin/settings.css') }}">

<div class="dashboard-card">
    <h2 class="dashboard-title">User Management</h2>
    
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-{{ $user->role === 'admin' ? 'success' : 'info' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info">View</a>
                        <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="pagination-container">
        {{ $users->links() }}
    </div>
</div>

@push('styles')
<style>
    .table-container {
        overflow-x: auto;
        margin-top: 20px;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }
    
    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    
    .data-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }
    
    .badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .badge-success {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .btn {
        padding: 6px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        margin: 2px;
    }
    
    .btn-sm {
        font-size: 12px;
        padding: 4px 8px;
    }
    
    .btn-info {
        background: #0dcaf0;
        color: white;
    }
    
    .role-select {
        padding: 6px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        cursor: pointer;
    }
</style>
@endpush
@endsection
