<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#667eea">
    <title>{{ config('app.name', 'SMD PAYLATER') }} - Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            background: #f8f9fa;
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 2rem;
        }

        .sidebar-logo {
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-logo-icon {
            font-size: 2rem;
        }

        .sidebar-nav {
            list-style: none;
        }

        .sidebar-nav-item {
            margin: 0;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.875rem 1.5rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: white;
            color: white;
        }

        .sidebar-nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            border-left-color: white;
            color: white;
            font-weight: 600;
        }

        .sidebar-nav-icon {
            font-size: 1.25rem;
            min-width: 1.25rem;
        }

        /* Main Content Wrapper */
        .main-wrapper {
            display: flex;
            flex: 1;
            margin-left: 280px;
            flex-direction: column;
        }

        /* Header Styles */
        .header {
            background: white;
            padding: 1.5rem 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1f2937;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .header-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .header-user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
        }

        .header-user-name {
            font-size: 0.9rem;
            color: #6b7280;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-card-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-card-icon {
            font-size: 1.5rem;
            opacity: 0.7;
        }

        .stat-card-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .stat-card-description {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        /* Accent colors for stat cards */
        .stat-card.schools {
            border-top: 3px solid #667eea;
        }

        .stat-card.teachers {
            border-top: 3px solid #764ba2;
        }

        .stat-card.products {
            border-top: 3px solid #f59e0b;
        }

        .stat-card.low-stock {
            border-top: 3px solid #ef4444;
        }

        .stat-card.stock-value {
            border-top: 3px solid #10b981;
        }

        .stat-card.admins {
            border-top: 3px solid #3b82f6;
        }

        /* Section Title */
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title-icon {
            font-size: 1.75rem;
        }

        /* Products Grid */
        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .product-card {
            background: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .product-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
        }

        .product-sku {
            font-size: 0.75rem;
            font-weight: 600;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .product-name {
            font-size: 1.125rem;
            font-weight: 700;
            margin-top: 0.5rem;
        }

        .product-card-body {
            padding: 1.5rem;
            flex: 1;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .product-stock-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .product-stock-label {
            font-size: 0.875rem;
            color: #6b7280;
            font-weight: 500;
        }

        .product-stock-value {
            font-size: 1rem;
            font-weight: 700;
            color: #1f2937;
        }

        .product-stock-bar {
            width: 100%;
            height: 0.5rem;
            background: #e5e7eb;
            border-radius: 9999px;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .product-stock-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s ease;
        }

        .product-status {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .status-in-stock {
            background: #d1fae5;
            color: #065f46;
        }

        .status-low-stock {
            background: #fef3c7;
            color: #92400e;
        }

        .status-out-of-stock {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            background: white;
            border-radius: 0.75rem;
            color: #6b7280;
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .empty-state-description {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        /* Footer */
        .footer {
            background: #1f2937;
            color: #e5e7eb;
            padding: 2rem;
            text-align: center;
            border-top: 1px solid #374151;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-text {
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .footer-link {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 1rem;
            }

            .main-wrapper {
                margin-left: 0;
            }

            .sidebar-header {
                display: none;
            }

            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .sidebar-nav-link {
                flex: 1 1 calc(50% - 0.25rem);
                padding: 0.75rem;
                font-size: 0.875rem;
            }

            .header-title {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 1rem;
            }

            .stat-card {
                padding: 1rem;
            }

            .stat-card-value {
                font-size: 1.875rem;
            }

            .products-container {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 1rem;
            }
        }

        /* Scrollbar Styles */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <span class="sidebar-logo-icon">📦</span>
                <span>SMD PAYLATER</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="sidebar-nav-icon">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>

            @if(Auth::user() && Auth::user()->is_admin)
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.schools.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.schools.*') ? 'active' : '' }}">
                        <span class="sidebar-nav-icon">🏫</span>
                        <span>Schools</span>
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.teachers.import.form') }}" class="sidebar-nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                        <span class="sidebar-nav-icon">👨‍🏫</span>
                        <span>Teachers</span>
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="#products" class="sidebar-nav-link">
                        <span class="sidebar-nav-icon">📦</span>
                        <span>Products</span>
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="#orders" class="sidebar-nav-link">
                        <span class="sidebar-nav-icon">🛒</span>
                        <span>Orders</span>
                    </a>
                </li>

                <li class="sidebar-nav-item">
                    <a href="#reports" class="sidebar-nav-link">
                        <span class="sidebar-nav-icon">📈</span>
                        <span>Reports</span>
                    </a>
                </li>
            @endif

            <li class="sidebar-nav-item">
                <a href="{{ route('profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <span class="sidebar-nav-icon">⚙️</span>
                    <span>Settings</span>
                </a>
            </li>

            <li class="sidebar-nav-item" style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1rem;">
                <form method="POST" action="{{ route('logout') }}" style="width: 100%;">
                    @csrf
                    <button type="submit" class="sidebar-nav-link" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; padding-right: 1.5rem;">
                        <span class="sidebar-nav-icon">🚪</span>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Header -->
        <header class="header">
            <h1 class="header-title">Dashboard</h1>
            <div class="header-actions">
                <div class="header-user">
                    <div class="header-user-avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
                    <div>
                        <div style="font-weight: 600; color: #1f2937;">{{ Auth::user()->name }}</div>
                        <div class="header-user-name">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Stats Section -->
            <div class="stats-grid">
                <div class="stat-card schools">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Schools</div>
                        <div class="stat-card-icon">🏫</div>
                    </div>
                    <div class="stat-card-value">{{ $schools ?? 0 }}</div>
                    <div class="stat-card-description">Total registered schools</div>
                </div>

                <div class="stat-card teachers">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Teachers</div>
                        <div class="stat-card-icon">👨‍🏫</div>
                    </div>
                    <div class="stat-card-value">{{ $teachers ?? 0 }}</div>
                    <div class="stat-card-description">Total imported teachers</div>
                </div>

                <div class="stat-card products">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Products</div>
                        <div class="stat-card-icon">📦</div>
                    </div>
                    <div class="stat-card-value">{{ $products->count() ?? 0 }}</div>
                    <div class="stat-card-description">Total products in stock</div>
                </div>

                <div class="stat-card low-stock">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Low Stock</div>
                        <div class="stat-card-icon">⚠️</div>
                    </div>
                    <div class="stat-card-value">{{ $lowStockProducts ?? 0 }}</div>
                    <div class="stat-card-description">Products below threshold</div>
                </div>

                <div class="stat-card stock-value">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Stock Value</div>
                        <div class="stat-card-icon">💰</div>
                    </div>
                    <div class="stat-card-value">${{ number_format($totalStockValue, 2) }}</div>
                    <div class="stat-card-description">Total inventory value</div>
                </div>

                <div class="stat-card admins">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Admins</div>
                        <div class="stat-card-icon">👤</div>
                    </div>
                    <div class="stat-card-value">{{ $adminUsers ?? 0 }}</div>
                    <div class="stat-card-description">Total admin accounts</div>
                </div>
            </div>

            <!-- Products Section -->
            <div id="products" style="scroll-margin-top: 80px;">
                <div class="section-title">
                    <span class="section-title-icon">📦</span>
                    <span>Inventory Overview</span>
                </div>

                @if($products && $products->count() > 0)
                    <div class="products-container">
                        @foreach($products as $product)
                            @php
                                $stockPercentage = min(100, ($product->stock / max($product->low_stock_threshold * 2, 1)) * 100);
                                if ($product->stock == 0) {
                                    $statusClass = 'status-out-of-stock';
                                    $statusLabel = 'Out of Stock';
                                } elseif ($product->isLowStock()) {
                                    $statusClass = 'status-low-stock';
                                    $statusLabel = 'Low Stock';
                                } else {
                                    $statusClass = 'status-in-stock';
                                    $statusLabel = 'In Stock';
                                }
                            @endphp
                            <div class="product-card">
                                <div class="product-card-header">
                                    <div class="product-sku">{{ $product->sku }}</div>
                                    <div class="product-name">{{ $product->name }}</div>
                                </div>
                                <div class="product-card-body">
                                    <div class="product-price">{{ '$' . number_format($product->price, 2) }}</div>

                                    <div class="product-stock-row">
                                        <span class="product-stock-label">Stock Level</span>
                                        <span class="product-stock-value">{{ $product->stock }}</span>
                                    </div>

                                    <div class="product-stock-bar">
                                        <div class="product-stock-fill" style="width: {{ $stockPercentage }}%;"></div>
                                    </div>

                                    <div class="product-stock-row">
                                        <span class="product-stock-label">Threshold</span>
                                        <span class="product-stock-value">{{ $product->low_stock_threshold }}</span>
                                    </div>

                                    <div style="margin-top: 1rem;">
                                        <span class="product-status {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </div>

                                    @if($product->description)
                                        <p style="margin-top: 1rem; font-size: 0.875rem; color: #6b7280;">{{ Str::limit($product->description, 100) }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">📦</div>
                        <div class="empty-state-title">No Products Found</div>
                        <div class="empty-state-description">Start by adding products to your inventory.</div>
                    </div>
                @endif
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <div class="footer-text">
                    © {{ date('Y') }} SMD PAYLATER - Salary-Based Product Access System. All rights reserved.
                </div>
                <div class="footer-links">
                    <a href="#" class="footer-link">Documentation</a>
                    <a href="#" class="footer-link">Support</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                    <a href="#" class="footer-link">Terms of Service</a>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Close dropdown on logout click (optional enhancement)
        document.addEventListener('DOMContentLoaded', function() {
            const logoutForm = document.querySelector('form[action="{{ route("logout") }}"]');
            if (logoutForm) {
                logoutForm.addEventListener('submit', function() {
                    console.log('Logging out...');
                });
            }
        });
    </script>
</body>
</html>
