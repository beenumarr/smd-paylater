<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - {{ $appSettings['app_name'] ?? 'SMD PAYLATER' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --primary-brand: {{ $appSettings['primary_color'] ?? '#065F46' }}; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; width: 100%; }
        body { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #F9FAFB; color: #111827; }
        
        /* Layout */
        .app-wrapper { display: flex; height: 100vh; }
        .sidebar-modern { background: white; border-right: 1px solid #E5E7EB; width: 256px; display: flex; flex-direction: column; overflow-y: auto; transition: all 0.3s ease; z-index: 50; position: fixed; left: 0; top: 0; height: 100vh; }
        .sidebar-modern.collapsed { margin-left: -256px; }
        .main-content { flex: 1; margin-left: 256px; display: flex; flex-direction: column; min-width: 0; }
        .sidebar-modern.collapsed ~ .main-content { margin-left: 0; }
        
        /* Sidebar */
        .sidebar-header { padding: 24px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #F3F4F6; }
        .sidebar-logo { width: 32px; height: 32px; background: var(--primary-brand); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .sidebar-title { font-weight: bold; font-size: 20px; letter-spacing: -0.02em; color: var(--primary-brand); }
        
        .sidebar-nav { flex: 1; padding: 16px; margin-top: 16px; }
        .nav-item { width: 100%; display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; transition: all 0.2s; border: none; background: none; cursor: pointer; color: #6B7280; font-size: 14px; font-weight: 500; text-align: left; text-decoration: none; }
        .nav-item:hover { background: #F3F4F6; color: #374151; }
        .nav-item.active { background: #1F2937; color: white; }
        .nav-item svg { width: 20px; height: 20px; flex-shrink: 0; }
        
        .sidebar-footer { padding: 16px; border-top: 1px solid #F3F4F6; }
        .sidebar-footer .nav-item { color: #EF4444; }
        .sidebar-footer .nav-item:hover { background: #FEE2E2; color: #EF4444; }
        
        /* Header */
        .header { height: 64px; background: white; border-bottom: 1px solid #E5E7EB; display: flex; justify-content: space-between; align-items: center; padding: 0 32px; position: sticky; top: 0; z-index: 40; }
        .header-left { display: flex; align-items: center; gap: 16px; }
        .header-title { font-size: 18px; font-weight: bold; color: #111827; }
        .header-right { display: flex; align-items: center; gap: 24px; }
        
        .bell-btn { position: relative; background: none; border: none; cursor: pointer; padding: 8px; color: #6B7280; transition: all 0.2s; }
        .bell-btn:hover { background: #F3F4F6; border-radius: 8px; }
        .bell-notification { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; background: #EF4444; border-radius: 50%; border: 2px solid white; }
        
        .user-info { display: flex; align-items: center; gap: 12px; padding-left: 16px; border-left: 1px solid #E5E7EB; }
        .user-text { text-align: right; }
        .user-name { font-size: 14px; font-weight: bold; line-height: 1; }
        .user-role { font-size: 12px; color: #6B7280; margin-top: 4px; }
        .user-avatar { width: 36px; height: 36px; background: #D1FAE5; color: var(--primary-brand); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; }
        
        @media (max-width: 1024px) {
            .user-text { display: none; }
            .user-info { gap: 8px; padding-left: 8px; border-left: none; }
        }
        
        @media (max-width: 768px) {
            .user-info { display: none; }
        }
        
        /* Content */
        .content { flex: 1; overflow-y: auto; padding: 32px; }
    .btn-back { display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; background: #F3F4F6; color: #374151; border-radius: 8px; text-decoration: none; border: 1px solid #E5E7EB; font-weight: 700; }
    .btn-back:hover { background: #E9EEF2; color: #0F172A; }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .header { padding: 0 16px; }
            .content { padding: 16px; }
            .sidebar-modern { position: fixed; width: 100%; max-height: 80vh; top: 64px; left: 0; right: 0; transform: translateY(-100%); transition: transform 0.3s ease, opacity 0.3s ease; opacity: 0; visibility: hidden; border-right: none; border-bottom: 1px solid #E5E7EB; z-index: 40; }
            .sidebar-modern.mobile-open { transform: translateY(0); opacity: 1; visibility: visible; }
            .main-content { margin-left: 0; }
            .sidebar-modern.collapsed { margin-left: 0; }
            .menu-icon { display: block !important; }
            .user-info { border-left: none; padding-left: 0; }
        }
        
        @media (max-width: 768px) {
            .sidebar-modern { width: 100%; height: auto; position: fixed; border-right: none; border-bottom: 1px solid #E5E7EB; }
            .sidebar-modern.collapsed { margin-left: 0; }
            .main-content { margin-left: 0; }
            .user-info { display: none; }
            .header-left { gap: 8px; }
        }
        
        .menu-icon { width: 20px; height: 20px; cursor: pointer; display: none; }
        @media (max-width: 1024px) {
            .menu-icon { display: block; }
        }
    </style>
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar-modern" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    @if(!empty($appSettings['logo_path']))
                        <img src="{{ asset('storage/' . $appSettings['logo_path']) }}" alt="Logo" style="width: 32px; height: 32px; border-radius: 8px; object-fit: cover;" />
                    @else
                        <svg fill="white" viewBox="0 0 24 24" width="18" height="18">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                        </svg>
                    @endif
                </div>
                <span class="sidebar-title">{{ $appSettings['app_name'] ?? 'PAYLATER' }}</span>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.teachers.index') }}" class="nav-item {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                    <span>Teachers</span>
                </a>
                <a href="{{ route('admin.schools.index') }}" class="nav-item {{ request()->routeIs('admin.schools.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>
                    <span>Schools</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-0.9-2-2-2z"/>
                    </svg>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-0.9-2-2-2z"/>
                    </svg>
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.payments.index') }}" class="nav-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 8H4V6h16m0 12H4v-6h16m0-8H4c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
                    </svg>
                    <span>Payments</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/>
                    </svg>
                    <span>Reports</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l1.72-1.34c.15-.12.19-.34.09-.51l-1.63-2.83c-.12-.22-.36-.26-.54-.15l-2.03 1.58c-.42-.32-.87-.58-1.35-.78L14.5 2.81c-.03-.25-.24-.43-.49-.43h-3.26c-.25 0-.46.18-.49.43l-.3 2.34c-.48.2-.94.47-1.35.78L6.96 3.94c-.18-.13-.42-.08-.54.15L3.79 6.94c-.1.17-.05.39.09.51l1.72 1.34c-.05.3-.07.62-.07.94s.02.64.07.94l-1.72 1.34c-.15.12-.19.34-.09.51l1.63 2.83c.12.22.36.26.54.15l2.03-1.58c.42.32.87.58 1.35.78l.3 2.34c.03.25.24.43.49.43h3.26c.25 0 .46-.18.49-.43l.3-2.34c.48-.2.94-.47 1.35-.78l2.03 1.58c.18.13.42.08.54-.15l1.63-2.83c.1-.17.05-.39-.09-.51l-1.72-1.34zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
                    </svg>
                    <span>Settings</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}" style="display: block;">
                    @csrf
                    <button type="submit" class="nav-item" style="width: 100%;">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <header class="header">
                <div class="header-left">
                    <button class="menu-icon" onclick="toggleSidebar()">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/>
                        </svg>
                    </button>
                    <h1 class="header-title">@yield('page-title', 'Dashboard')</h1>
                </div>
                
                <div class="header-right">
                    <button class="bell-btn">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                        </svg>
                        <span class="bell-notification"></span>
                    </button>
                    
                    <div class="user-info" id="user-profile" onclick="toggleProfileMenu(event)" style="cursor: pointer; position: relative;">
                        <div class="user-text">
                            <div class="user-name">{{ auth()->user()->name ?? 'Admin User' }}</div>
                            <div class="user-role">Finance Dept</div>
                        </div>
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
                        
                        <!-- Profile Dropdown Menu -->
                        <div id="profile-menu" style="display: none; position: absolute; top: 100%; right: -16px; background: white; border: 1px solid #E5E7EB; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 200px; z-index: 1000; margin-top: 8px;">
                            <div style="padding: 12px 16px; border-bottom: 1px solid #F3F4F6;">
                                <div style="font-size: 13px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Account</div>
                            </div>
                            <a href="javascript:void(0)" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #374151; text-decoration: none; font-size: 14px; transition: all 0.2s; border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='white'">
                                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                                <span>My Profile</span>
                            </a>
                            <a href="javascript:void(0)" style="display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #374151; text-decoration: none; font-size: 14px; transition: all 0.2s; border-bottom: 1px solid #F3F4F6;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='white'">
                                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                    <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l1.72-1.34c.15-.12.19-.34.09-.51l-1.63-2.83c-.12-.22-.36-.26-.54-.15l-2.03 1.58c-.42-.32-.87-.58-1.35-.78L14.5 2.81c-.03-.25-.24-.43-.49-.43h-3.26c-.25 0-.46.18-.49.43l-.3 2.34c-.48.2-.94.47-1.35.78L6.96 3.94c-.18-.13-.42-.08-.54.15L3.79 6.94c-.1.17-.05.39.09.51l1.72 1.34c-.05.3-.07.62-.07.94s.02.64.07.94l-1.72 1.34c-.15.12-.19.34-.09.51l1.63 2.83c.12.22.36.26.54.15l2.03-1.58c.42.32.87.58 1.35.78l.3 2.34c.03.25.24.43.49.43h3.26c.25 0 .46-.18.49-.43l.3-2.34c.48-.2.94-.47 1.35-.78l2.03 1.58c.18.13.42.08.54-.15l1.63-2.83c.1-.17.05-.39-.09-.51l-1.72-1.34zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
                                </svg>
                                <span>Settings</span>
                            </a>
                            {{-- Help & Support link removed per request --}}
                            <form method="POST" action="{{ route('logout') }}" style="display: block;">
                                @csrf
                                <button type="submit" style="width: 100%; display: flex; align-items: center; gap: 12px; padding: 12px 16px; color: #EF4444; background: none; border: none; text-decoration: none; font-size: 14px; transition: all 0.2s; cursor: pointer; text-align: left;" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='white'">
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                        <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Content -->
            <div class="content">
                {{-- Back button: show on all admin pages except the dashboard. Falls back to admin.dashboard when previous URL is same as current or missing. --}}
                @unless(request()->routeIs('admin.dashboard'))
                    @php
                        $previous = url()->previous();
                        $current = url()->current();
                        $backUrl = ($previous && $previous !== $current) ? $previous : route('admin.dashboard');
                    @endphp
                    <div style="margin-bottom: 18px;">
                        <a href="{{ $backUrl }}" class="btn-back">&larr; Back</a>
                    </div>
                @endunless

                @yield('content')
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }
        
        function toggleProfileMenu(event) {
            event.stopPropagation();
            const menu = document.getElementById('profile-menu');
            menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
        }
        
        // Close profile menu when clicking outside
        document.addEventListener('click', function(event) {
            const profileMenu = document.getElementById('profile-menu');
            const userProfile = document.getElementById('user-profile');
            
            if (!userProfile.contains(event.target)) {
                profileMenu.style.display = 'none';
            }
        });
        
        // Update active nav item based on current route
        const currentRoute = '{{ request()->route()->getName() }}';
        document.querySelectorAll('.sidebar-modern .nav-item').forEach(item => {
            const href = item.getAttribute('href');
            if (href && currentRoute.includes(href.split('/').pop())) {
                item.classList.add('active');
            }
        });
    </script>
</body>
</html>
