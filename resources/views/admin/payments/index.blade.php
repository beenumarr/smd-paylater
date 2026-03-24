@extends('layouts.admin')

@section('title', 'Payments & Collections')
@section('page-title', 'Payments & Collections')

@section('content')

<style>
    :root {
        --primary-green: #0F3D2E;
        --accent-amber: #F4B400;
        --bg-soft: #F1F5F9;
        --text-dark: #1E293B;
        --text-gray: #64748B;
        --white: #ffffff;
    }

    .payments-dashboard {
        padding: 30px;
        animation: fadeIn 0.4s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Header & Icon */
    .modern-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 35px;
    }

    .icon-box-primary {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, var(--primary-green) 0%, #1a5c43 100%);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 15px -3px rgba(15, 61, 46, 0.2);
    }

    /* Stats Grid */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .stat-glass-card {
        background: var(--white);
        padding: 24px;
        border-radius: 20px;
        border: 1px solid #E2E8F0;
        position: relative;
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .stat-glass-card:hover {
        transform: scale(1.03);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .stat-glass-card::after {
        content: '';
        position: absolute;
        top: 0; left: 24px; right: 24px; height: 3px;
        border-radius: 0 0 10px 10px;
    }

    .card-unpaid::after { background: var(--accent-amber); }
    .card-paid::after { background: #3B82F6; }
    .card-total::after { background: #EF4444; }

    .stat-value-large {
        font-size: 32px;
        font-weight: 800;
        color: var(--text-dark);
        margin: 10px 0 5px;
    }

    /* Tabs Styling */
    .modern-tabs {
        display: flex;
        gap: 30px;
        border-bottom: 2px solid #E2E8F0;
        margin-bottom: 30px;
    }

    .tab-item {
        padding: 12px 5px;
        font-weight: 700;
        color: var(--text-gray);
        cursor: pointer;
        position: relative;
        transition: 0.3s;
    }

    .tab-item.active {
        color: var(--primary-green);
    }

    .tab-item.active::after {
        content: '';
        position: absolute;
        bottom: -2px; left: 0; width: 100%; height: 3px;
        background: var(--primary-green);
    }

    /* School Grouping Section */
    .school-card-group {
        background: var(--white);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #E2E8F0;
        margin-bottom: 25px;
    }

    .school-banner {
        background: #F8FAFC;
        padding: 15px 25px;
        border-bottom: 1px solid #E2E8F0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .school-title {
        font-weight: 800;
        color: var(--primary-green);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 14px;
    }

    .school-badge-info {
        background: var(--primary-green);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Table Improvements */
    .modern-table { width: 100%; border-collapse: collapse; }
    .modern-table th {
        text-align: left;
        padding: 15px 25px;
        font-size: 11px;
        text-transform: uppercase;
        color: var(--text-gray);
        background: #FDFDFD;
    }
    .modern-table td { padding: 18px 25px; border-bottom: 1px solid #F1F5F9; font-size: 14px; }

    .order-id {
        font-family: 'JetBrains Mono', 'Courier New', monospace;
        color: #6366F1;
        font-weight: 600;
        background: #EEF2FF;
        padding: 3px 8px;
        border-radius: 4px;
    }

    .btn-action-primary {
        background: var(--primary-green);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
        transition: 0.3s;
    }

    .btn-action-primary:hover {
        background: var(--accent-amber);
        color: var(--primary-green);
    }
</style>

<div class="payments-dashboard">
    
    <div class="modern-header">
        <div class="icon-box-primary">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5">
                <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
        </div>
        <div>
            <h1 style="font-size: 28px; font-weight: 900; color: var(--primary-green); margin: 0;">Collections Hub</h1>
            <p style="color: var(--text-gray); font-weight: 500;">Oversee teacher purchases and institutional settlements.</p>
        </div>
    </div>

    <div class="summary-grid">
        <div class="stat-glass-card card-unpaid">
            <span style="font-size: 12px; font-weight: 800; color: var(--text-gray); text-transform: uppercase;">Awaiting Payment</span>
            <div class="stat-value-large">{{ $unpaidOrders->count() }} Orders</div>
            <div style="font-size: 13px; color: #B45309;">● Pending Collection</div>
        </div>

        <div class="stat-glass-card card-paid">
            <span style="font-size: 12px; font-weight: 800; color: var(--text-gray); text-transform: uppercase;">Settled Records</span>
            <div class="stat-value-large">{{ $paidOrders->total() }} Orders</div>
            <div style="font-size: 13px; color: #2563EB;">● Payment Verified</div>
        </div>

        <div class="stat-glass-card card-total">
            <span style="font-size: 12px; font-weight: 800; color: var(--text-gray); text-transform: uppercase;">Exposure Volume</span>
            <div class="stat-value-large">₦{{ number_format($unpaidOrders->sum('total_amount'), 0) }}</div>
            <div style="font-size: 13px; color: #DC2626;">● Total Outstandings</div>
        </div>
    </div>

    <div class="modern-tabs" id="paymentTabs">
        <div class="tab-item active" onclick="toggleTab('unpaid-content', this)">
            Unpaid Collections ({{ $unpaidOrders->count() }})
        </div>
        <div class="tab-item" onclick="toggleTab('paid-content', this)">
            Payment History
        </div>
    </div>

    <div id="unpaid-content" class="tab-pane">
        @forelse($unpaidOrders->groupBy(fn($o) => $o->teacher->school->name ?? 'Direct Collections') as $schoolName => $orders)
            <div class="school-card-group">
                <div class="school-banner">
                    <div class="school-title">🏫 {{ $schoolName }}</div>
                    <div class="school-badge-info">
                        ₦{{ number_format($orders->sum('total_amount'), 0) }} Total
                    </div>
                </div>
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Teacher Name</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th style="text-align: right;">Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td><span class="order-id">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span></td>
                            <td><strong style="color: var(--text-dark);">{{ $order->teacher->name ?? 'N/A' }}</strong></td>
                            <td style="color: var(--text-gray); font-size: 13px;">
                                {{ $order->items->map(fn($i) => ($i->product->name ?? 'Item') . ' (x'.$i->quantity.')')->implode(', ') }}
                            </td>
                            <td><strong style="color: var(--primary-green);">₦{{ number_format($order->total_amount, 0) }}</strong></td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.payments.create', ['order_id' => $order->id]) }}" class="btn-action-primary">
                                    Process Payment
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <div style="text-align: center; padding: 60px; color: var(--text-gray);">
                <div style="font-size: 50px; margin-bottom: 10px;">🎉</div>
                <h3>All Clear!</h3>
                <p>No outstanding payments found in the system.</p>
            </div>
        @endforelse
    </div>

    <div id="paid-content" class="tab-pane" style="display: none;">
        <div class="school-card-group">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>Ref ID</th>
                        <th>Teacher</th>
                        <th>School</th>
                        <th>Settled Amount</th>
                        <th style="text-align: right;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paidOrders as $order)
                    <tr>
                        <td><span class="order-id">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</span></td>
                        <td>{{ $order->teacher->name ?? 'N/A' }}</td>
                        <td>{{ $order->teacher->school->name ?? 'N/A' }}</td>
                        <td>₦{{ number_format($order->total_amount, 0) }}</td>
                        <td style="text-align: right;">
                            <span style="background: #D1FAE5; color: #065F46; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700;">
                                COMPLETED
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($paidOrders->hasPages())
                <div style="padding: 20px;">{{ $paidOrders->links() }}</div>
            @endif
        </div>
    </div>

</div>

<script>
    function toggleTab(contentId, element) {
        // Hide all panes
        document.querySelectorAll('.tab-pane').forEach(pane => pane.style.display = 'none');
        // Deactivate all tab items
        document.querySelectorAll('.tab-item').forEach(tab => tab.classList.remove('active'));
        
        // Show selected
        document.getElementById(contentId).style.display = 'block';
        element.classList.add('active');
    }
</script>

@endsection