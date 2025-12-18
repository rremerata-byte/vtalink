<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - VTA LINK</title>
    <link rel="stylesheet" href="{{ asset('css/admin/style.css') }}">
    @stack('styles')
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <!-- Logo Section -->
            <div class="sidebar-logo">
                <div class="logo">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="40" height="40" fill="url(#gradient)"/>
                        <path d="M15 15 L20 10 L25 15 L25 20 L30 15 L20 5 L10 15 L15 20 Z" fill="#2196F3"/>
                        <path d="M10 30 L30 30 L25 25 L15 25 Z" fill="#FFC107"/>
                        <defs>
                            <linearGradient id="gradient" x1="0" y1="0" x2="40" y2="40">
                                <stop offset="0%" stop-color="#2196F3"/>
                                <stop offset="50%" stop-color="#FFC107"/>
                                <stop offset="100%" stop-color="#E91E63"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <h1 class="logo-text">VTA LINK</h1>
            </div>

            <!-- User Info -->
            <div class="user-info">
                <div class="user-icon">
                    <svg width="60" height="60" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="30" cy="30" r="30" fill="#D3D3D3"/>
                        <circle cx="30" cy="22" r="8" fill="#808080"/>
                        <path d="M15 48 Q15 38, 30 38 Q45 38, 45 48 Z" fill="#808080"/>
                    </svg>
                </div>
                <div class="user-details">
                    <p class="user-name">{{ Auth::user()->name }}</p>
                    <p class="user-email">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders</a>
                <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">Services</a>
                <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">Messages</a>
                <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">User Settings</a>
                <a href="{{ route('admin.recent.activity') }}" class="sidebar-link {{ request()->routeIs('admin.recent.activity') ? 'active' : '' }}">Recent Activity</a>
                
                <form method="POST" action="{{ route('logout') }}" style="width: 100%; margin-top: 10px;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 15L18 10L14 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M18 10H7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            <path d="M7 18H3C2.44772 18 2 17.5523 2 17V3C2 2.44772 2.44772 2 3 2H7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/admin/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
