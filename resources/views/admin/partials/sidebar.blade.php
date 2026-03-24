<!-- Sidebar -->
<aside class="sidebar" style="width: 280px; overflow-y: auto; padding: 24px 0;">
    <div style="padding: 0 24px; margin-bottom: 32px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
            <div style="font-size: 36px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                @if(!empty($appSettings['logo_path']))
                    <img src="{{ asset('storage/' . $appSettings['logo_path']) }}" alt="Logo" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover;">
                @else
                    📦
                @endif
            </div>
            <div>
                <h2 style="font-size: 18px; font-weight: 700; margin: 0;">{{ $appSettings['app_name'] ?? config('app.name', 'SMD PAYLATER') }}</h2>
                <p style="font-size: 12px; opacity: 0.8; margin: 4px 0 0 0;">Salary-Based Access</p>
            </div>
        </div>
        <div style="background: rgba(255,255,255,0.1); padding: 12px; border-radius: 8px; font-size: 12px; text-align: center;">
            <strong>Admin User</strong>
        </div>
    </div>

    <nav style="padding: 0;">
        <!-- Dashboard -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('dashboard') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">🏠</span>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Teachers -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.teachers.index') }}" class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('admin.teachers.*') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">👤</span>
                <span>Teachers</span>
            </a>
        </div>

        <!-- Products -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('admin.products.*') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">📦</span>
                <span>Products</span>
            </a>
        </div>

        <!-- Orders -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('admin.orders.*') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">🛒</span>
                <span>Orders</span>
            </a>
        </div>

        <!-- Schools -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.schools.index') }}" class="nav-link {{ request()->routeIs('admin.schools.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('admin.schools.*') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">🏫</span>
                <span>Schools</span>
            </a>
        </div>

        <!-- Payments -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('admin.payments.*') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">💰</span>
                <span>Payments</span>
            </a>
        </div>

        <!-- Reports -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('admin.reports.*') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">📊</span>
                <span>Reports</span>
            </a>
        </div>

        <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.2); margin: 16px 0;">

        <!-- Settings -->
        <div style="padding: 0 12px; margin-bottom: 8px;">
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" style="display: flex; align-items: center; gap: 12px; padding: 12px 12px; padding-left: 16px; border-radius: 8px; color: {{ request()->routeIs('admin.settings.*') ? 'white' : 'rgba(255,255,255,0.8)' }}; text-decoration: none; font-size: 15px;">
                <span style="font-size: 18px;">⚙</span>
                <span>Settings</span>
            </a>
        </div>
    </nav>

    <div style="padding: 24px 12px; font-size: 11px; color: rgba(255,255,255,0.6); text-align: center; border-top: 1px solid rgba(255,255,255,0.2); margin-top: 24px;">
        © {{ date('Y') }} {{ $appSettings['app_name'] ?? config('app.name', 'SMD PAYLATER') }}<br>Salary-Based Product Access System
    </div>
</aside>
