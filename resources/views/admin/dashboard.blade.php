<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ $appSettings['app_name'] ?? config('app.name', 'SMD PAYLATER') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; width: 100%; }
        body { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #F9FAFB; color: #111827; }
        
        /* Layout */
        .app-wrapper { display: flex; height: 100vh; }
        .sidebar { background: white; border-right: 1px solid #E5E7EB; width: 256px; display: flex; flex-direction: column; overflow-y: auto; transition: all 0.3s ease; z-index: 50; position: fixed; left: 0; top: 0; height: 100vh; }
        .sidebar.collapsed { margin-left: -256px; }
        .main-content { flex: 1; margin-left: 256px; display: flex; flex-direction: column; min-width: 0; }
        .sidebar.collapsed ~ .main-content { margin-left: 0; }
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 40; }
        .sidebar-overlay.active { display: block; }
        
        /* Sidebar */
        .sidebar-header { padding: 24px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #F3F4F6; }
        .sidebar-logo { width: 32px; height: 32px; background: #065F46; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .sidebar-title { font-weight: bold; font-size: 20px; letter-spacing: -0.02em; color: #065F46; }
        
        .sidebar-nav { flex: 1; padding: 16px; margin-top: 16px; }
        .nav-item { width: 100%; display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; transition: all 0.2s; border: none; background: none; cursor: pointer; color: #6B7280; font-size: 14px; font-weight: 500; text-align: left; }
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
        
        .search-box { display: flex; align-items: center; background: #F3F4F6; border-radius: 8px; padding: 8px 12px; width: 256px; border: 1px solid transparent; transition: all 0.3s; }
        .search-box:focus-within { border-color: #065F46; }
        .search-box input { background: transparent; border: none; outline: none; margin-left: 8px; flex: 1; font-size: 14px; }
        .search-box svg { width: 16px; height: 16px; color: #9CA3AF; }
        
        @media (max-width: 1024px) {
            .search-box { display: none; }
        }
        
        .bell-btn { position: relative; background: none; border: none; cursor: pointer; padding: 8px; color: #6B7280; transition: all 0.2s; }
        .bell-btn:hover { background: #F3F4F6; border-radius: 8px; }
        .bell-notification { position: absolute; top: 6px; right: 6px; width: 8px; height: 8px; background: #EF4444; border-radius: 50%; border: 2px solid white; }
        
        .user-info { display: flex; align-items: center; gap: 12px; padding-left: 16px; border-left: 1px solid #E5E7EB; }
        .user-text { text-align: right; }
        .user-name { font-size: 14px; font-weight: bold; line-height: 1; }
        .user-role { font-size: 12px; color: #6B7280; margin-top: 4px; }
        .user-avatar { width: 36px; height: 36px; background: #D1FAE5; color: #065F46; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; }
        
        @media (max-width: 1024px) {
            .user-text { display: none; }
            .user-info { gap: 8px; padding-left: 8px; border-left: none; }
        }
        
        @media (max-width: 768px) {
            .user-info { display: none; }
        }
        
        /* Content */
        .content { flex: 1; overflow-y: auto; padding: 32px; }
        .content-space { display: flex; flex-direction: column; gap: 32px; }
        
        /* Top Actions */
        .top-actions { display: flex; flex-direction: column; gap: 16px; }
        .top-actions-text h2 { font-size: 24px; font-weight: bold; color: #111827; margin: 0; }
        .top-actions-text p { color: #6B7280; font-size: 14px; margin-top: 4px; }
        .top-actions-buttons { display: flex; gap: 12px; position: absolute; top: 32px; right: 32px; }
        
        .top-actions { position: relative; }
        
        @media (max-width: 1024px) {
            .top-actions-buttons { position: static; flex-wrap: wrap; margin-top: 16px; }
        }
        
        .btn { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 16px; border-radius: 8px; font-weight: 600; font-size: 14px; border: none; cursor: pointer; transition: all 0.3s; }
        .btn-primary { background: #065F46; color: white; }
        .btn-primary:hover { background: #054D38; box-shadow: 0 4px 12px rgba(6, 95, 70, 0.3); }
        .btn-secondary { background: white; color: #374151; border: 1px solid #E5E7EB; }
        .btn-secondary:hover { background: #F9FAFB; }
        
        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; }
        .stat-card { background: white; padding: 24px; border-radius: 12px; border: 1px solid #F3F4F6; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s; cursor: pointer; }
        .stat-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.08); transform: translateY(-2px); }
        
        .stat-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
        .stat-icon { width: 44px; height: 44px; background: #F3F4F6; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #065F46; }
        .stat-icon svg { width: 22px; height: 22px; }
        
        .trend { display: flex; align-items: center; gap: 4px; font-size: 12px; font-weight: 600; padding: 4px 8px; border-radius: 20px; }
        .trend.up { background: #ECFDF5; color: #065F46; }
        .trend.down { background: #FEE2E2; color: #EF4444; }
        .trend svg { width: 14px; height: 14px; }
        
        .stat-label { font-size: 14px; color: #6B7280; font-weight: 500; margin-bottom: 4px; }
        .stat-value { font-size: 28px; font-weight: bold; color: #111827; letter-spacing: -0.01em; }
        
        /* Main Grid */
        .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 32px; }
        
        /* Orders Table */
        .table-card { background: white; border-radius: 12px; border: 1px solid #F3F4F6; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; }
        .table-header { padding: 24px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center; }
        .table-header h3 { font-size: 18px; font-weight: bold; margin: 0; }
        .view-all-link { color: #065F46; font-size: 14px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease; padding: 8px 12px; border-radius: 8px; }
        .view-all-link:hover { background: #ECFDF5; color: #054D38; transform: translateX(2px); }
        
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #F9FAFB; }
        th { padding: 12px 24px; font-size: 12px; color: #6B7280; font-weight: 600; text-align: left; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 16px 24px; border-top: 1px solid #F3F4F6; }
        tr:hover { background: #F9FAFB; }
        
        .teacher-info { font-weight: 600; font-size: 14px; color: #111827; }
        .teacher-school { font-size: 12px; color: #6B7280; margin-top: 4px; }
        .order-id { font-size: 11px; color: #9CA3AF; font-family: monospace; margin-top: 4px; }
        
        .amount-cell { text-align: right; }
        .amount-main { font-weight: bold; color: #111827; font-size: 14px; }
        .amount-date { font-size: 11px; color: #9CA3AF; margin-top: 4px; }
        
        .status-paid { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; background: #ECFDF5; color: #065F46; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid #A7F3D0; }
        .status-paid::before { content: ''; width: 6px; height: 6px; background: #10B981; border-radius: 50%; }
        
        .status-unpaid { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; background: #FEF3C7; color: #B45309; border-radius: 20px; font-size: 12px; font-weight: 600; border: 1px solid #FCD34D; }
        .status-unpaid::before { content: ''; width: 6px; height: 6px; background: #F59E0B; border-radius: 50%; }
        
        .menu-btn { background: none; border: none; cursor: pointer; color: #9CA3AF; padding: 4px; position: relative; }
        .menu-btn:hover { color: #6B7280; }
        
        /* Menu Dropdown */
        .menu-dropdown { display: none; position: absolute; top: 100%; right: 0; background: white; border: 1px solid #E5E7EB; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 160px; z-index: 100; }
        .menu-dropdown.active { display: block; }
        .menu-dropdown-item { display: flex; align-items: center; gap: 8px; padding: 12px 16px; color: #374151; text-decoration: none; font-size: 14px; cursor: pointer; background: none; border: none; width: 100%; text-align: left; transition: all 0.2s; }
        .menu-dropdown-item:hover { background: #F9FAFB; color: #065F46; }
        .menu-dropdown-item:first-child { border-radius: 8px 8px 0 0; }
        .menu-dropdown-item:last-child { border-radius: 0 0 8px 8px; }
        .menu-dropdown-item svg { width: 16px; height: 16px; }
        
        /* Status Badge Clickable */
        .status-unpaid { cursor: pointer; transition: all 0.2s; }
        .status-unpaid:hover { background: #FEE2E2; transform: translateY(-2px); box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2); }
        
        /* Side Panels */
        .side-panels { display: flex; flex-direction: column; gap: 32px; }
        
        /* Alerts Card */
        .alerts-card { background: white; border-radius: 12px; border: 1px solid #F3F4F6; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; }
        .alerts-header { padding: 24px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center; }
        .alerts-header h3 { font-size: 18px; font-weight: bold; margin: 0; }
        .alert-badge { background: #FEE2E2; color: #DC2626; font-size: 10px; font-weight: bold; padding: 4px 8px; border-radius: 12px; }
        
        .alerts-content { padding: 8px; }
        .alert-item { display: flex; align-items: center; justify-content: space-between; padding: 16px; border-radius: 8px; margin-bottom: 4px; transition: all 0.2s; }
        .alert-item:last-child { margin-bottom: 0; }
        .alert-item.critical { background: #FEF2F2; }
        .alert-item:hover { background: #F9FAFB; }
        
        .alert-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-right: 12px; }
        .alert-item.critical .alert-icon { background: #FEE2E2; color: #DC2626; }
        .alert-item:not(.critical) .alert-icon { background: #F3F4F6; color: #6B7280; }
        .alert-icon svg { width: 18px; height: 18px; }
        
        .alert-body { flex: 1; }
        .alert-name { font-size: 14px; font-weight: bold; color: #111827; line-height: 1; }
        .alert-sku { font-size: 11px; color: #6B7280; margin-top: 4px; text-transform: uppercase; font-family: monospace; }
        
        .alert-stock { text-align: right; }
        .alert-stock-value { font-size: 14px; font-weight: bold; }
        .alert-item.critical .alert-stock-value { color: #DC2626; }
        .alert-stock-label { font-size: 10px; color: #9CA3AF; text-transform: uppercase; font-weight: 500; margin-top: 2px; }
        
        .alerts-footer { padding: 16px; border-top: 1px solid #F3F4F6; text-align: center; }
        .alerts-footer button { background: none; border: none; cursor: pointer; color: #6B7280; font-size: 14px; font-weight: 600; width: 100%; padding: 12px; border-radius: 8px; transition: all 0.2s; }
        .alerts-footer button:hover { background: #F9FAFB; color: #065F46; }
        
        /* Monthly Target Card */
        .target-card { background: linear-gradient(135deg, #065F46 0%, #054D38 100%); border-radius: 12px; padding: 24px; color: white; position: relative; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .target-decoration { position: absolute; border-radius: 50%; opacity: 0.1; }
        .target-deco-1 { width: 128px; height: 128px; background: #ECFDF5; bottom: -24px; right: -24px; }
        .target-deco-2 { width: 160px; height: 160px; background: #ECFDF5; top: -40px; left: -40px; }
        
        .target-content { position: relative; z-index: 1; }
        .target-title { font-size: 18px; font-weight: bold; margin: 0; margin-bottom: 8px; }
        .target-desc { color: #A7F3D0; font-size: 14px; margin: 0; margin-bottom: 24px; }
        
        .progress-bar { width: 100%; height: 8px; background: #1F2937; border-radius: 12px; overflow: hidden; margin-bottom: 8px; }
        .progress-fill { height: 100%; background: #10B981; border-radius: 12px; width: 85%; box-shadow: 0 0 10px rgba(16, 185, 129, 0.5); }
        
        .progress-text { display: flex; justify-content: space-between; font-size: 12px; font-weight: 600; color: #A7F3D0; }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .main-grid { grid-template-columns: 1fr; }
            .search-box { display: none; }
            .header { padding: 0 16px; }
            .content { padding: 16px; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
            .content-space { gap: 16px; }
            .main-grid { gap: 16px; }
            .side-panels { gap: 16px; }
            .sidebar { position: fixed; width: 100%; max-height: 80vh; top: 64px; left: 0; right: 0; transform: translateY(-100%); transition: transform 0.3s ease, opacity 0.3s ease; opacity: 0; visibility: hidden; border-right: none; border-bottom: 1px solid #E5E7EB; z-index: 40; }
            .sidebar.mobile-open { transform: translateY(0); opacity: 1; visibility: visible; }
            .main-content { margin-left: 0; }
            .sidebar.collapsed { margin-left: 0; }
            .menu-icon { display: block !important; }
            .user-info { border-left: none; padding-left: 0; }
        }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: fixed; border-right: none; border-bottom: 1px solid #E5E7EB; }
            .sidebar.collapsed { margin-left: 0; }
            .main-content { margin-left: 0; }
            .user-info { display: none; }
            .header-left { gap: 8px; }
            .stats-grid { grid-template-columns: 1fr; }
            .table-wrapper { font-size: 13px; }
            th, td { padding: 12px 16px; }
            .top-actions-buttons { flex-direction: column; }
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
        <aside class="sidebar" id="sidebar">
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
                <span class="sidebar-title">{{ $appSettings['app_name'] ?? config('app.name', 'PAYLATER') }}</span>
            </div>
            
            <nav class="sidebar-nav">
                <button class="nav-item active" data-page="dashboard">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                    </svg>
                    <span>Dashboard</span>
                </button>
                <button class="nav-item" data-page="teachers" onclick="navigateTo('{{ route('admin.teachers.index') }}')">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                    <span>Teachers</span>
                </button>
                <button class="nav-item" data-page="schools" onclick="navigateTo('{{ route('admin.schools.index') }}')">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>
                    <span>Schools</span>
                </button>
                <button class="nav-item" data-page="products" onclick="navigateTo('{{ route('admin.products.index') }}')">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-0.9-2-2-2z"/>
                    </svg>
                    <span>Products</span>
                </button>
                <button class="nav-item" data-page="orders" onclick="navigateTo('{{ route('admin.orders.index') }}')">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-0.9-2-2-2z"/>
                    </svg>
                    <span>Orders</span>
                </button>
                <button class="nav-item" data-page="payments" onclick="navigateTo('{{ route('admin.payments.index') }}')">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 8H4V6h16m0 12H4v-6h16m0-8H4c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
                    </svg>
                    <span>Payments</span>
                </button>
                <button class="nav-item" data-page="reports" onclick="navigateTo('{{ route('admin.reports.index') }}')">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/>
                    </svg>
                    <span>Reports</span>
                </button>
                <button class="nav-item" data-page="settings" onclick="navigateTo('{{ route('admin.settings.index') }}')">
                    <svg fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l1.72-1.34c.15-.12.19-.34.09-.51l-1.63-2.83c-.12-.22-.36-.26-.54-.15l-2.03 1.58c-.42-.32-.87-.58-1.35-.78L14.5 2.81c-.03-.25-.24-.43-.49-.43h-3.26c-.25 0-.46.18-.49.43l-.3 2.34c-.48.2-.94.47-1.35.78L6.96 3.94c-.18-.13-.42-.08-.54.15L3.79 6.94c-.1.17-.05.39.09.51l1.72 1.34c-.05.3-.07.62-.07.94s.02.64.07.94l-1.72 1.34c-.15.12-.19.34-.09.51l1.63 2.83c.12.22.36.26.54.15l2.03-1.58c.42.32.87.58 1.35.78l.3 2.34c.03.25.24.43.49.43h3.26c.25 0 .46-.18.49-.43l.3-2.34c.48-.2.94-.47 1.35-.78l2.03 1.58c.18.13.42.08.54-.15l1.63-2.83c.1-.17.05-.39-.09-.51l-1.72-1.34zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
                    </svg>
                    <span>Settings</span>
                </button>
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
                    <h1 class="header-title">Dashboard</h1>
                </div>
                
                <div class="header-right">
                    <div class="search-box">
                        <svg fill="currentColor" viewBox="0 0 24 24">
                            <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                        </svg>
                        <input type="text" id="search-orders" placeholder="Search orders..." onkeyup="filterOrders(this.value)">
                    </div>
                    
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
                            {{-- Help & Support removed from profile menu per request --}}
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
                <div class="content-space">
                    
                    <!-- Top Actions -->
                    <div class="top-actions">
                        <div class="top-actions-text">
                            <h2>Welcome back, Admin</h2>
                            <p>Here's what's happening with Paylater today.</p>
                        </div>
                        <div class="top-actions-buttons">
                            <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                    <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-0.9-2-2-2z"/>
                                </svg>
                                Create Order
                            </a>
                            <a href="{{ route('admin.teachers.create') }}" class="btn btn-secondary">
                                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                                </svg>
                                Add Teacher
                            </a>
                        </div>
                    </div>
                    
                    <!-- Stats Grid -->
                    <div class="stats-grid">
                        <div class="stat-card" onclick="navigateTo('{{ route('admin.payments.index') }}')">
                            <div class="stat-header">
                                <div class="stat-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20 8H4V6h16m0 12H4v-6h16m0-8H4c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/>
                                    </svg>
                                </div>
                                <div class="trend up">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 6l2.29 2.29-4.29 4.29-4-4L2 16.59 3.41 18 10 11.41l4 4 5.88-5.88L22 12V6z"/>
                                    </svg>
                                    +12.5%
                                </div>
                            </div>
                            <div class="stat-label">Total Paid</div>
                            <div class="stat-value">₦{{ number_format($stats['total_paid'] ?? 0, 0) }}</div>
                        </div>
                        
                        <div class="stat-card" onclick="navigateTo('{{ route('admin.orders.index') }}')">
                            <div class="stat-header">
                                <div class="stat-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                                    </svg>
                                </div>
                                <div class="trend down">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 18l2.29-2.29-4.29-4.29-4 4L2 7.41 3.41 6 10 12.59l4-4 5.88 5.88L22 12v6z"/>
                                    </svg>
                                    -2.4%
                                </div>
                            </div>
                            <div class="stat-label">Total Outstanding</div>
                            <div class="stat-value">₦{{ number_format($stats['total_outstanding'] ?? 0, 0) }}</div>
                        </div>
                        
                        <div class="stat-card" onclick="navigateTo('{{ route('admin.teachers.index') }}')">
                            <div class="stat-header">
                                <div class="stat-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                    </svg>
                                </div>
                                <div class="trend up">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 6l2.29 2.29-4.29 4.29-4-4L2 16.59 3.41 18 10 11.41l4 4 5.88-5.88L22 12V6z"/>
                                    </svg>
                                    +84
                                </div>
                            </div>
                            <div class="stat-label">Active Teachers</div>
                            <div class="stat-value">{{ $stats['active_teachers'] ?? 0 }}</div>
                        </div>
                        
                        <div class="stat-card" onclick="navigateTo('{{ route('admin.orders.index') }}')">
                            <div class="stat-header">
                                <div class="stat-icon">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-0.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-0.9-2-2-2z"/>
                                    </svg>
                                </div>
                                <div class="trend up">
                                    <svg fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 6l2.29 2.29-4.29 4.29-4-4L2 16.59 3.41 18 10 11.41l4 4 5.88-5.88L22 12V6z"/>
                                    </svg>
                                    +12%
                                </div>
                            </div>
                            <div class="stat-label">Total Orders</div>
                            <div class="stat-value">{{ $stats['total_orders'] ?? 0 }}</div>
                        </div>
                    </div>
                    
                    <!-- Main Grid -->
                    <div class="main-grid">
                        
                        <!-- Recent Orders Table -->
                        <div class="table-card">
                            <div class="table-header">
                                <h3>Recent Orders</h3>
                                <a href="{{ route('admin.orders.index') }}" class="view-all-link">
                                    View all
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="16" height="16">
                                        <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
                                    </svg>
                                </a>
                            </div>
                            <div class="table-wrapper">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Teacher / School</th>
                                            <th>Product</th>
                                            <th style="text-align: right;">Amount</th>
                                            <th>Status</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recent_orders as $order)
                                            <tr>
                                                <td>
                                                    <div class="teacher-info">{{ $order->teacher?->name ?? 'Unknown' }}</div>
                                                    <div class="teacher-school">{{ $order->teacher?->school?->name ?? 'No school' }}</div>
                                                </td>
                                                <td>
                                                    <div style="font-size: 14px; color: #111827;">
                                                        {{ $order->items->first()?->product?->name ?? 'Multiple items' }}
                                                    </div>
                                                    <div class="order-id">ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                                                </td>
                                                <td class="amount-cell">
                                                    <div class="amount-main">₦{{ number_format($order->total_amount ?? 0, 0) }}</div>
                                                    <div class="amount-date">{{ $order->created_at?->format('M d, Y') ?? '—' }}</div>
                                                </td>
                                                <td>
                                                    @php
                                                        $isPaid = $order->payments && $order->payments->contains(fn($p) => $p->status === 'paid');
                                                    @endphp
                                                    @if($isPaid)
                                                        <span class="status-paid">Paid</span>
                                                    @else
                                                        <a href="{{ route('admin.payments.index') }}" style="text-decoration: none;">
                                                            <span class="status-unpaid">Unpaid</span>
                                                        </a>
                                                    @endif
                                                </td>
                                                <td style="position: relative;">
                                                    <button class="menu-btn" onclick="toggleOrderMenu(event, {{ $order->id }})">
                                                        <svg fill="currentColor" viewBox="0 0 24 24" width="20" height="20">
                                                            <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                                                        </svg>
                                                    </button>
                                                    <div class="menu-dropdown" id="menu-{{ $order->id }}">
                                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="menu-dropdown-item">
                                                            <svg fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                                            </svg>
                                                            <span>View Details</span>
                                                        </a>
                                                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="menu-dropdown-item">
                                                            <svg fill="currentColor" viewBox="0 0 24 24">
                                                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25z"/>
                                                                <path d="M20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                                                            </svg>
                                                            <span>Edit Order</span>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" style="text-align: center; padding: 32px; color: #9CA3AF;">No orders yet</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Side Panels -->
                        <div class="side-panels">
                            
                            <!-- Inventory Alerts -->
                            <div class="alerts-card">
                                <div class="alerts-header">
                                    <h3>Inventory Alerts</h3>
                                    <span class="alert-badge">{{ $low_stock_count ?? 0 }} LOW STOCK</span>
                                </div>
                                <div class="alerts-content">
                                    @forelse($low_stock_products as $product)
                                        <a href="{{ route('admin.products.edit', $product) }}" class="alert-item {{ $product->stock < 20 ? 'critical' : '' }}" title="Manage {{ $product->name }} stock" style="text-decoration: none; color: inherit; display: flex; align-items: center;">
                                            <div class="alert-icon">
                                                <svg fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                                                </svg>
                                            </div>
                                            <div class="alert-body" style="flex:1;">
                                                <div class="alert-name">{{ $product->name }}</div>
                                                <div class="alert-sku">SKU: {{ $product->sku ?? 'N/A' }}</div>
                                            </div>
                                            <div class="alert-stock" style="text-align: right;">
                                                <div class="alert-stock-value" style="color: {{ $product->stock < 20 ? '#DC2626' : '#F59E0B' }};">{{ $product->stock }}</div>
                                                <div class="alert-stock-label">{{ $product->stock === 1 ? 'Unit' : 'Units' }} Left</div>
                                                <div style="margin-top:8px; font-size:12px; color:var(--muted);">Manage</div>
                                            </div>
                                        </a>
                                    @empty
                                        <div style="padding: 24px; text-align: center; color: #10B981; font-size: 14px;">
                                            <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24" style="display: inline-block; margin-bottom: 8px;">
                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                            </svg>
                                            <div>All products well stocked</div>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="alerts-footer">
                                    <a href="{{ route('admin.products.index') }}" style="text-decoration: none;">
                                        <button>Manage Inventory</button>
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Monthly Target Card -->
                            <div class="target-card">
                                <div class="target-decoration target-deco-1"></div>
                                <div class="target-decoration target-deco-2"></div>
                                
                                <div class="target-content">
                                    <h4 class="target-title">Monthly Target</h4>
                                    <p class="target-desc">You've reached {{ $target_percentage ?? 85 }}% of your disbursement goal this month.</p>
                                    
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: {{ $target_percentage ?? 85 }}%;"></div>
                                    </div>
                                    <div class="progress-text">
                                        <span>₦{{ number_format($target_achieved ?? 425000, 0) }} / ₦{{ number_format($target_goal ?? 500000, 0) }}</span>
                                        <span>{{ $target_percentage ?? 85 }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
        
        function toggleOrderMenu(event, orderId) {
            event.stopPropagation();
            // Close all other menus
            document.querySelectorAll('.menu-dropdown.active').forEach(menu => {
                if (menu.id !== 'menu-' + orderId) {
                    menu.classList.remove('active');
                }
            });
            // Toggle current menu
            const menu = document.getElementById('menu-' + orderId);
            menu.classList.toggle('active');
        }
        
        function navigateTo(url) {
            window.location.href = url;
        }
        
        function filterOrders(searchTerm) {
            const query = searchTerm.toLowerCase().trim();
            const tableRows = document.querySelectorAll('tbody tr');
            let visibleCount = 0;
            
            tableRows.forEach(row => {
                // Get text from all cells in the row
                const teacherName = row.querySelector('.teacher-info')?.textContent.toLowerCase() || '';
                const product = row.cells[1]?.textContent.toLowerCase() || '';
                const orderId = row.querySelector('.order-id')?.textContent.toLowerCase() || '';
                const amount = row.cells[2]?.textContent.toLowerCase() || '';
                
                // Check if any field matches the search term
                const matches = 
                    teacherName.includes(query) || 
                    product.includes(query) || 
                    orderId.includes(query) || 
                    amount.includes(query);
                
                if (matches || query === '') {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Show "no results" message if needed
            if (visibleCount === 0 && query !== '') {
                let noResultsRow = document.querySelector('.no-results-row');
                if (!noResultsRow) {
                    noResultsRow = document.createElement('tr');
                    noResultsRow.className = 'no-results-row';
                    noResultsRow.innerHTML = `<td colspan="5" style="text-align: center; padding: 32px; color: #9CA3AF;">No orders found matching "${searchTerm}"</td>`;
                    document.querySelector('tbody').appendChild(noResultsRow);
                } else {
                    noResultsRow.querySelector('td').textContent = `No orders found matching "${searchTerm}"`;
                    noResultsRow.style.display = '';
                }
            } else {
                const noResultsRow = document.querySelector('.no-results-row');
                if (noResultsRow) {
                    noResultsRow.style.display = 'none';
                }
            }
        }
        
        // Close menus when clicking outside
        document.addEventListener('click', function(event) {
            const profileMenu = document.getElementById('profile-menu');
            const userProfile = document.getElementById('user-profile');
            
            if (!userProfile.contains(event.target)) {
                profileMenu.style.display = 'none';
            }
            
            // Close order menus if clicking outside
            if (!event.target.closest('.menu-btn') && !event.target.closest('.menu-dropdown')) {
                document.querySelectorAll('.menu-dropdown.active').forEach(menu => {
                    menu.classList.remove('active');
                });
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuIcon = event.target.closest('.menu-icon');
            
            if (!menuIcon && !sidebar.contains(event.target)) {
                sidebar.classList.remove('mobile-open');
            }
        });
        
        // Update active nav item
        const currentPage = 'dashboard';
        document.querySelectorAll('.nav-item[data-page]').forEach(item => {
            if (item.dataset.page === currentPage) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
    </script>
</body>
</html>
