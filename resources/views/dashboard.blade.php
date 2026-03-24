<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to Dashboard...</title>
    <script>
        window.location.href = '{{ route('admin.dashboard') }}';
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #F5F6F8; }
        .sidebar { background: linear-gradient(135deg, #0F3D2E 0%, #1a5c43 100%); color: white; }
        .nav-link { transition: all 0.3s ease; position: relative; padding-left: 1rem; }
        .nav-link::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: #F4B400; transform: scaleY(0); transition: transform 0.3s ease; }
        .nav-link:hover { padding-left: 1.5rem; background: rgba(255,255,255,0.1); }
        .nav-link.active::before { transform: scaleY(1); }
        .nav-link.active { background: rgba(244, 180, 0, 0.1); }
        .stat-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
        .stat-card.primary { border-top: 4px solid #0F3D2E; }
        .stat-card.warning { border-top: 4px solid #F4B400; }
        .stat-card.success { border-top: 4px solid #10B981; }
        .stat-card.danger { border-top: 4px solid #EF4444; }
        .stat-value { font-size: 28px; font-weight: 700; color: #0F3D2E; margin: 12px 0; }
        .stat-label { font-size: 13px; color: #6B7280; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-icon { font-size: 32px; margin-bottom: 12px; }
        .btn-primary { background: #0F3D2E; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; transition: all 0.3s; display: inline-block; border: none; cursor: pointer; }
        .btn-primary:hover { background: #0d2f25; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(15,61,46,0.3); }
        .btn-secondary { background: #F4B400; color: #0F3D2E; padding: 10px 20px; border-radius: 8px; text-decoration: none; transition: all 0.3s; display: inline-block; border: none; cursor: pointer; font-weight: 600; }
        .btn-secondary:hover { background: #e8a800; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(244,180,0,0.3); }
        .table-card { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .table-header { border-bottom: 2px solid #E5E7EB; padding-bottom: 12px; margin-bottom: 16px; }
        .table-row { border-bottom: 1px solid #E5E7EB; padding: 16px 0; display: grid; grid-template-columns: 1fr 2fr 2fr 1.5fr 1fr; gap: 16px; align-items: center; }
        .table-row:last-child { border-bottom: none; }
        .table-row:hover { background: #F9FAFB; margin: 0 -24px; padding: 16px 24px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #D1FAE5; color: #065F46; }
        .badge-danger { background: #FEE2E2; color: #991B1B; }
        .badge-warning { background: #FEF3C7; color: #92400E; }
        .low-stock-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #E5E7EB; }
        .low-stock-item:last-child { border-bottom: none; }
        .low-stock-item .stock-count { background: #FEE2E2; color: #991B1B; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600; }
        .header-top { background: white; border-bottom: 1px solid #E5E7EB; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .header-left { display: flex; align-items: center; gap: 16px; }
        .header-right { display: flex; align-items: center; gap: 24px; }
        .logout-btn { color: #EF4444; font-weight: 600; text-decoration: none; transition: all 0.3s; }
        .logout-btn:hover { opacity: 0.8; }
        .empty-state { text-align: center; padding: 40px 24px; color: #9CA3AF; }
        .empty-state-icon { font-size: 48px; margin-bottom: 16px; }
        .action-card { transition: all 0.3s ease; }
        .action-card:hover { transform: translateY(-6px); box-shadow: 0 12px 24px rgba(0,0,0,0.12) !important; }
        @media (max-width: 1024px) {
            .sidebar { position: fixed; left: 0; top: 60px; height: calc(100vh - 60px); width: 250px; overflow-y: auto; z-index: 40; }
            .main-wrapper { margin-left: 250px; }
        }
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; }
            .table-row { grid-template-columns: 1fr; gap: 8px; }
        }
    </style>
</head>
<body>
    <!-- Top Header -->
    <div class="header-top">
        <div class="header-left">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="background: linear-gradient(135deg, #0F3D2E 0%, #1a5c43 100%); color: white; padding: 8px 12px; border-radius: 8px; font-weight: 800; font-size: 18px; letter-spacing: -0.5px;">SMD</div>
                <div>
                    <h1 style="color: #0F3D2E; font-size: 20px; font-weight: 700; margin: 0;">PAYLATER</h1>
                    <span style="color: #6B7280; font-size: 11px; font-weight: 600;">Salary-Based Access</span>
                </div>
            </div>
            <span style="color: #6B7280; margin-left: 16px; padding-left: 16px; border-left: 2px solid #E5E7EB;">Admin Dashboard</span>
        </div>
        <div class="header-right">
            <div style="font-size: 14px; color: #6B7280;">
                <span id="current-time">{{ now()->format('F j, Y - H:i') }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div style="display: flex; height: calc(100vh - 60px);">
        <!-- Sidebar -->
        <aside class="sidebar" style="width: 280px; overflow-y: auto; padding: 24px 0;">
            <div style="padding: 0 24px; margin-bottom: 32px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; background: rgba(255,255,255,0.08); padding: 12px; border-radius: 10px;">
                    <div style="background: linear-gradient(135deg, #F4B400 0%, #ffcc33 100%); color: #0F3D2E; padding: 10px 12px; border-radius: 8px; font-weight: 900; font-size: 16px; letter-spacing: -0.5px; min-width: 44px; text-align: center;">�</div>
                    <div>
                        <h2 style="font-size: 16px; font-weight: 800; margin: 0; letter-spacing: -0.5px;">PAYLATER</h2>
                        <p style="font-size: 11px; opacity: 0.85; margin: 2px 0 0 0; font-weight: 600;">Salary Access</p>
                    </div>
                </div>
                <div style="background: rgba(255,255,255,0.12); padding: 10px; border-radius: 8px; font-size: 12px; text-align: center; border: 1px solid rgba(255,255,255,0.1);">
                    <strong style="font-weight: 700;">👤 Admin Panel</strong>
                </div>
            </div>

            <nav style="padding: 0;">
                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: white; text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">🏠</span>
                        <span>Dashboard</span>
                    </a>
                </div>

                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="{{ route('admin.teachers.index') }}" class="nav-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">👤</span>
                        <span>Teachers</span>
                    </a>
                </div>

                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="{{ route('admin.products.index') }}" class="nav-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">📦</span>
                        <span>Products</span>
                    </a>
                </div>

                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="{{ route('admin.orders.index') }}" class="nav-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">🛒</span>
                        <span>Orders</span>
                    </a>
                </div>

                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="{{ route('admin.schools.index') }}" class="nav-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">🏫</span>
                        <span>Schools</span>
                    </a>
                </div>

                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="{{ route('admin.payments.index') }}" class="nav-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">💰</span>
                        <span>Payments</span>
                    </a>
                </div>

                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="{{ route('admin.reports.index') }}" class="nav-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">📊</span>
                        <span>Reports</span>
                    </a>
                </div>

                <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.2); margin: 16px 0;">

                <div style="padding: 0 12px; margin-bottom: 8px;">
                    <a href="#" class="nav-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: rgba(255,255,255,0.8); text-decoration: none; font-size: 15px;">
                        <span style="font-size: 18px;">⚙</span>
                        <span>Settings</span>
                    </a>
                </div>
            </nav>

            <div style="padding: 24px 12px; font-size: 11px; color: rgba(255,255,255,0.6); text-align: center; border-top: 1px solid rgba(255,255,255,0.2); margin-top: 24px;">
                © {{ date('Y') }} SMD PAYLATER<br>Salary-Based Product Access System
            </div>
        </aside>

        <!-- Main Content -->
        <main style="flex: 1; padding: 32px; overflow-y: auto;">
            <!-- Summary Cards Row 1 -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 32px;">
                <a href="{{ route('admin.teachers.index') }}" style="text-decoration: none; cursor: pointer;">
                    <div class="stat-card primary">
                        <div class="stat-icon">👤</div>
                        <div class="stat-label">Total Teachers</div>
                        <div class="stat-value">{{ $teachers ?? 0 }}</div>
                    </div>
                </a>

                <a href="{{ route('admin.products.index') }}" style="text-decoration: none; cursor: pointer;">
                    <div class="stat-card primary">
                        <div class="stat-icon">📦</div>
                        <div class="stat-label">Available Products</div>
                        <div class="stat-value">{{ $products ?? 0 }}</div>
                    </div>
                </a>

                <a href="{{ route('admin.schools.index') }}" style="text-decoration: none; cursor: pointer;">
                    <div class="stat-card warning">
                        <div class="stat-icon">🏫</div>
                        <div class="stat-label">Schools Served</div>
                        <div class="stat-value">{{ $schools ?? 0 }}</div>
                    </div>
                </a>

                <a href="{{ route('admin.orders.index') }}" style="text-decoration: none; cursor: pointer;">
                    <div class="stat-card success">
                        <div class="stat-icon">🛒</div>
                        <div class="stat-label">Total Orders</div>
                        <div class="stat-value">{{ $orders ?? 0 }}</div>
                    </div>
                </a>
            </div>

            <!-- Summary Cards Row 2 (Financial) -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 32px;">
                <div class="stat-card success">
                    <div class="stat-icon">💵</div>
                    <div class="stat-label">Total Paid</div>
                    <div class="stat-value" style="color: #10B981;">₦{{ number_format($paid ?? 0, 0) }}</div>
                </div>

                <div class="stat-card danger">
                    <div class="stat-icon">💰</div>
                    <div class="stat-label">Total Outstanding</div>
                    <div class="stat-value" style="color: #EF4444;">₦{{ number_format($unpaid ?? 0, 0) }}</div>
                </div>
            </div>

            <!-- Quick Action Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 32px;">
                <a href="{{ route('admin.teachers.create') }}" style="text-decoration: none;">
                    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s ease; border-left: 4px solid #0F3D2E; cursor: pointer; display: flex; flex-direction: column; align-items: center; text-align: center;" class="action-card">
                        <div style="font-size: 40px; margin-bottom: 12px;">👤</div>
                        <div style="font-size: 16px; font-weight: 700; color: #0F3D2E; margin-bottom: 8px;">Add Teacher</div>
                        <div style="font-size: 13px; color: #6B7280;">Create new teacher account</div>
                    </div>
                </a>

                <a href="{{ route('admin.products.create') }}" style="text-decoration: none;">
                    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s ease; border-left: 4px solid #F4B400; cursor: pointer; display: flex; flex-direction: column; align-items: center; text-align: center;" class="action-card">
                        <div style="font-size: 40px; margin-bottom: 12px;">📦</div>
                        <div style="font-size: 16px; font-weight: 700; color: #F4B400; margin-bottom: 8px;">Add Product</div>
                        <div style="font-size: 13px; color: #6B7280;">Add new product to catalog</div>
                    </div>
                </a>

                <a href="{{ route('admin.orders.create') }}" style="text-decoration: none;">
                    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s ease; border-left: 4px solid #10B981; cursor: pointer; display: flex; flex-direction: column; align-items: center; text-align: center;" class="action-card">
                        <div style="font-size: 40px; margin-bottom: 12px;">🛒</div>
                        <div style="font-size: 16px; font-weight: 700; color: #10B981; margin-bottom: 8px;">Create Order</div>
                        <div style="font-size: 13px; color: #6B7280;">Record new order</div>
                    </div>
                </a>
            </div>

            <!-- Main Content Grid -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
                <!-- Recent Orders Table -->
                <div class="table-card">
                    <div class="table-header">
                        <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #111827;">Recent Orders (Last 10)</h3>
                    </div>

                    @if($recentOrders->count() > 0)
                        <div style="display: grid; grid-template-columns: 1fr 2fr 2fr 1.5fr 1fr; gap: 16px; color: #6B7280; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid #E5E7EB;">
                            <div>Date</div>
                            <div>Teacher</div>
                            <div>School</div>
                            <div>Amount</div>
                            <div>Status</div>
                        </div>

                        @foreach($recentOrders as $order)
                            <div class="table-row">
                                <div>{{ $order->created_at ? $order->created_at->format('d/m/y') : '—' }}</div>
                                <div style="font-weight: 600; color: #111827;">{{ $order->teacher ? $order->teacher->name : '—' }}</div>
                                <div style="color: #6B7280;">{{ ($order->teacher && $order->teacher->school) ? $order->teacher->school->name : '—' }}</div>
                                <div style="font-weight: 600; color: #111827;">₦{{ number_format($order->total_amount ?? 0, 0) }}</div>
                                <div>
                                    @if(isset($order->status) && $order->status === 'paid')
                                        <span class="badge badge-success">✓ Paid</span>
                                    @else
                                        <span class="badge badge-danger">⚠ Unpaid</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p>No orders yet. Create your first order to get started.</p>
                        </div>
                    @endif
                </div>

                <!-- Right Sidebar Panel -->
                <div style="display: flex; flex-direction: column; gap: 24px;">
                    <!-- Low Stock Alert -->
                    <div class="table-card">
                        <div class="table-header">
                            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #111827;">⚠ Low Stock Alert</h3>
                        </div>

                        @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
                            @foreach($lowStockProducts as $product)
                                <div class="low-stock-item">
                                    <div>
                                        <div style="font-weight: 600; color: #111827; margin-bottom: 4px;">{{ $product->name }}</div>
                                        <div style="font-size: 12px; color: #6B7280;">SKU: {{ $product->sku ?? '—' }}</div>
                                    </div>
                                    <div class="stock-count">{{ $product->stock }} left</div>
                                </div>
                            @endforeach
                        @else
                            <div class="empty-state" style="padding: 24px;">
                                <div style="font-size: 24px; margin-bottom: 8px;">✓</div>
                                <p style="font-size: 13px;">All products in good stock.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Monthly Summary -->
                    <div class="table-card">
                        <div class="table-header">
                            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #111827;">Monthly Summary</h3>
                        </div>

                        <div style="space-y: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E5E7EB;">
                                <span style="color: #6B7280; font-size: 14px;">Total Issued</span>
                                <span style="font-weight: 700; color: #111827; font-size: 16px;">₦{{ number_format($orders ? $paid + $unpaid : 0, 0) }}</span>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E5E7EB;">
                                <span style="color: #6B7280; font-size: 14px;">✓ Received</span>
                                <span style="font-weight: 700; color: #10B981; font-size: 16px;">₦{{ number_format($paid ?? 0, 0) }}</span>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="color: #6B7280; font-size: 14px;">⚠ Outstanding</span>
                                <span style="font-weight: 700; color: #EF4444; font-size: 16px;">₦{{ number_format($unpaid ?? 0, 0) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Update time every minute
        setInterval(() => {
            const now = new Date();
            const formatted = now.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' }) + 
                            ' - ' + now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('current-time').textContent = formatted;
        }, 60000);
    </script>
</body>
</html>
