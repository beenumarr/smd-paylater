@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')

<!-- Custom Styles to match Dashboard UI -->

<style>
:root {
--primary-green: #0F3D2E;
--accent-yellow: #F4B400;
--bg-light: #F9FAFB;
--text-dark: #111827;
--text-muted: #6B7280;
--border-color: #E5E7EB;
--success: #10B981;
--danger: #EF4444;
--warning: #F59E0B;
}

.details-container {
    padding: 24px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Action Bar */
.action-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.page-title-section h1 {
    font-size: 24px;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 4px;
}

.breadcrumb {
    color: var(--text-muted);
    font-size: 14px;
}

.action-buttons {
    display: flex;
    gap: 12px;
}

.btn-action {
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
}

.btn-secondary { background: white; border-color: var(--border-color); color: var(--text-dark); }
.btn-secondary:hover { background: #f3f4f6; }

.btn-primary { background: var(--primary-green); color: white; }
.btn-primary:hover { opacity: 0.9; }

.btn-danger { background: #fee2e2; color: var(--danger); border: none; }
.btn-danger:hover { background: #fecaca; }

/* Info Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-bottom: 24px;
}

.card {
    background: white;
    border-radius: 12px;
    border: 1px solid var(--border-color);
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.card-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.025em;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-item {
    margin-bottom: 12px;
}

.info-label {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 2px;
}

.info-value {
    font-size: 15px;
    font-weight: 600;
    color: var(--text-dark);
}

/* Status Badges */
.badge {
    padding: 4px 10px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
}

.badge-success { background: #ecfdf5; color: #059669; }
.badge-pending { background: #fffbeb; color: #d97706; }
.badge-danger { background: #fef2f2; color: #dc2626; }

/* Table Section */
.table-container {
    margin-top: 24px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
}

.data-table th {
    background: #F9FAFB;
    padding: 12px 16px;
    text-align: left;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    border-bottom: 1px solid var(--border-color);
}

.data-table td {
    padding: 16px;
    font-size: 14px;
    color: var(--text-dark);
    border-bottom: 1px solid var(--border-color);
}

/* Summary Section */
.summary-section {
    margin-top: 24px;
    display: flex;
    justify-content: flex-end;
}

.summary-card {
    width: 100%;
    max-width: 350px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 14px;
}

.summary-total {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 2px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    font-weight: 700;
    font-size: 18px;
    color: var(--primary-green);
}

@media (max-width: 1024px) {
    .info-grid { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .info-grid { grid-template-columns: 1fr; }
    .action-header { flex-direction: column; align-items: flex-start; }
    .action-buttons { width: 100%; overflow-x: auto; padding-bottom: 8px; }
    .summary-card { max-width: 100%; }
}

@media print {
    .action-header, .sidebar, header, .action-buttons { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
    body { background: white; }
    .details-container { padding: 0; }
}


</style>

<div class="details-container">
<!-- Header with Actions -->
<div class="action-header">
<div class="page-title-section">
<div class="breadcrumb">Orders / Details</div>
<h1>Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h1>
</div>

    <div class="action-buttons">
        <a href="{{ route('admin.orders.index') }}" class="btn-action btn-secondary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back
        </a>
        <a href="{{ route('admin.orders.receipt', $order) }}" target="_blank" class="btn-action btn-secondary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Thermal Receipt
        </a>
        <button onclick="window.print()" class="btn-action btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Print Invoice
        </button>
        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete this order permanently?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-action btn-danger">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Delete
            </button>
        </form>
    </div>
</div>

<!-- Info Grid -->
<div class="info-grid">
    <!-- Customer Details -->
    <div class="card">
        <div class="card-title">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Customer Info
        </div>
        <div class="info-item">
            <div class="info-label">Name</div>
            <div class="info-value">{{ $order->teacher?->name ?? 'N/A' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Phone Number</div>
            <div class="info-value">{{ $order->teacher?->phone ?? 'N/A' }}</div>
        </div>
    </div>

    <!-- Order Summary Card -->
    <div class="card">
        <div class="card-title">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Order Details
        </div>
        <div class="info-item">
            <div class="info-label">Date & Time</div>
            <div class="info-value">{{ $order->created_at->format('M d, Y h:i A') }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Payment Status</div>
            <div class="info-value">
                <span class="badge {{ $order->status === 'paid' || $order->status === 'completed' ? 'badge-success' : ($order->status === 'unpaid' ? 'badge-danger' : 'badge-pending') }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Seller/Staff Details -->
    <div class="card">
        <div class="card-title">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5"/></svg>
            Staff Info
        </div>
        <div class="info-item">
            <div class="info-label">Sold By</div>
            <div class="info-value">{{ $order->user->name ?? 'Admin' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Order Type</div>
            <div class="info-value">POS Sale</div>
        </div>
    </div>
</div>

<!-- Items Table -->
<div class="card table-container">
    <div class="card-title">Items Ordered</div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th style="text-align: center;">Quantity</th>
                    <th style="text-align: right;">Unit Price</th>
                    <th style="text-align: right;">Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $item->product->name ?? 'Deleted Product' }}</div>
                        <div style="font-size: 12px; color: var(--text-muted);">SKU: {{ $item->product->sku ?? 'N/A' }}</div>
                    </td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">₦{{ number_format($item->unit_price, 0) }}</td>
                    <td style="text-align: right; font-weight: 600;">₦{{ number_format($item->line_total, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totals Summary -->
    <div class="summary-section">
        <div class="summary-card">
            <div class="summary-row">
                <span style="color: var(--text-muted)">Total Items:</span>
                <span>{{ $order->items->sum('quantity') }}</span>
            </div>
            <div class="summary-row">
                <span style="color: var(--text-muted)">Subtotal:</span>
                <span>₦{{ number_format($order->total_amount, 0) }}</span>
            </div>
            <div class="summary-row">
                <span style="color: var(--text-muted)">Tax (0%):</span>
                <span>₦0</span>
            </div>
            <div class="summary-total">
                <span>Grand Total:</span>
                <span>₦{{ number_format($order->total_amount, 0) }}</span>
            </div>
        </div>
    </div>
</div>


</div>

@endsection