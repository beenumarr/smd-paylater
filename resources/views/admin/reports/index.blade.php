@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')

<style>
    :root {
        --primary: #0F3D2E;
        --accent: #F4B400;
        --bg-gray: #F8FAFC;
        --border-color: #E2E8F0;
        --text-main: #1E293B;
        --text-muted: #64748B;
    }

    .dashboard-container { padding: 32px; background: var(--bg-gray); min-height: 100vh; }

    /* Header */
    .page-header { margin-bottom: 40px; }
    .page-title { font-size: 34px; font-weight: 900; color: var(--primary); margin: 0; letter-spacing: -1px; }
    .page-subtitle { color: var(--text-muted); margin-top: 6px; font-size: 16px; }

    /* Filter Card */
    .filter-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 32px;
    }

    .filter-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }

    .filter-row > div { display: flex; flex-direction: column; gap: 8px; }
    .filter-row label { font-size: 13px; font-weight: 700; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em; }
    .filter-row input,
    .filter-row select {
        padding: 10px 12px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 14px;
        background: white;
        color: var(--text-main);
        transition: border-color 0.2s;
    }

    .filter-row input:focus,
    .filter-row select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(15, 61, 46, 0.1);
    }

    .filter-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 16px; }
    .btn-primary { background: var(--primary); color: white; padding: 10px 20px; border-radius: 8px; border: none; font-weight: 700; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px; text-decoration: none; }
    .btn-primary:hover { background: #0a2d22; box-shadow: 0 4px 12px rgba(15, 61, 46, 0.2); }
    .btn-secondary { background: #E9EEF2; color: var(--text-main); padding: 10px 20px; border-radius: 8px; border: 1px solid var(--border-color); font-weight: 700; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px; text-decoration: none; }
    .btn-secondary:hover { background: #D9DFE6; }
    .report-builder {
        display: none;
        margin-top: 16px;
        border: 1px solid var(--border-color);
        background: #F8FAFC;
        border-radius: 12px;
        padding: 16px;
    }
    .report-builder.open { display: block; }
    .report-builder-title { margin: 0 0 12px 0; font-weight: 700; color: var(--text-main); }
    .field-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 10px;
    }
    .field-option {
        display: flex;
        align-items: center;
        gap: 8px;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 10px 12px;
        color: var(--text-main);
        font-size: 14px;
    }
    .field-option input { width: 16px; height: 16px; accent-color: var(--primary); }
    .report-builder-actions { display: flex; gap: 12px; margin-top: 14px; flex-wrap: wrap; }

    /* Summary Stats */
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 32px; }
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .stat-icon-primary { background: #E8F0ED; color: var(--primary); }
    .stat-icon-success { background: #ECFDF5; color: #059669; }
    .stat-icon-danger { background: #FEF2F2; color: #DC2626; }
    .stat-icon-warning { background: #FFFBEB; color: #B45309; }

    .stat-label { color: var(--text-muted); font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
    .stat-value { font-size: 28px; font-weight: 800; color: var(--text-main); margin-top: 8px; }

    /* Table Card */
    .table-container {
        background: white;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 32px;
    }

    .table-header {
        padding: 24px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-title { font-size: 18px; font-weight: 800; color: var(--text-main); }

    table { width: 100%; border-collapse: collapse; }
    th {
        background: #F8FAFC;
        padding: 16px 24px;
        text-align: left;
        color: var(--text-muted);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        border-bottom: 1px solid var(--border-color);
    }

    td { padding: 16px 24px; border-bottom: 1px solid var(--border-color); color: var(--text-main); font-size: 14px; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: #F8FAFC; }

    .teacher-badge { display: flex; align-items: center; gap: 10px; }
    .teacher-avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary) 0%, #1a5c43 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-paid { background: #ECFDF5; color: #065F46; }
    .badge-unpaid { background: #FFF7ED; color: #C2410C; }

    .action-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #0369A1;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .action-link:hover { background: #EFF6FF; color: #0284C7; }

    .empty-state { text-align: center; padding: 48px 24px; color: var(--text-muted); }
    .empty-icon { font-size: 48px; margin-bottom: 16px; }

    @media (max-width: 768px) {
        .dashboard-container { padding: 16px; }
        .page-title { font-size: 24px; }
        .filter-row { grid-template-columns: 1fr; }
        .stat-grid { grid-template-columns: 1fr; }
        table { font-size: 12px; }
        th, td { padding: 12px 16px; }
    }
</style>

<div class="dashboard-container">
    <div class="page-header">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
            <svg fill="var(--primary)" viewBox="0 0 24 24" width="36" height="36">
                <path d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/>
            </svg>
            <h1 class="page-title">Reports & Analytics</h1>
        </div>
        <p class="page-subtitle">Track orders, payments, and revenue by school, teacher, or date range</p>
    </div>

    <!-- Filter Card -->
    <div class="filter-card">
        <form method="GET" action="{{ route('admin.reports.index') }}">
            <div class="filter-row">
                <div>
                    <label for="date_from">From Date</label>
                    <input type="date" name="date_from" id="date_from" value="{{ $dateFrom->format('Y-m-d') }}" />
                </div>
                <div>
                    <label for="date_to">To Date</label>
                    <input type="date" name="date_to" id="date_to" value="{{ $dateTo->format('Y-m-d') }}" />
                </div>
                <div>
                    <label for="school_id">School</label>
                    <select name="school_id" id="school_id">
                        <option value="">-- All Schools --</option>
                        @foreach($schools as $school)
                            <option value="{{ $school->id }}" @selected($schoolId == $school->id)>{{ $school->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="all" @selected($status === 'all' || !$status)>All Status</option>
                        <option value="paid" @selected($status === 'paid')>Paid Only</option>
                        <option value="unpaid" @selected($status === 'unpaid')>Unpaid Only</option>
                    </select>
                </div>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn-primary">
                    <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                        <path d="M15.5 1h-8C6.12 1 5 2.12 5 3.5v17C5 21.88 6.12 23 7.5 23h8c1.38 0 2.5-1.12 2.5-2.5v-17C18 2.12 16.88 1 15.5 1zm-4 21c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm4.5-4H7V4h9v14z"/>
                    </svg>
                    Filter
                </button>
                <button type="button" id="toggle-report-builder" class="btn-secondary">
                    <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                        <path d="M19 12v7H5v-7H3v7c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-7h-2z"/>
                        <path d="M11 3L5.5 8.5l1.42 1.42L11 5.84l4.08 4.08L16.5 8.5z"/>
                    </svg>
                    Generate Report
                </button>
                <a href="{{ route('admin.reports.index') }}" class="btn-secondary">
                    <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                        <path d="M7 10l5 5 5-5z"/>
                    </svg>
                    Reset
                </a>
            </div>

            <div id="report-builder" class="report-builder">
                <p class="report-builder-title">Choose what to include in the PDF report</p>
                <div class="field-grid">
                    @foreach($reportFields as $fieldKey => $fieldLabel)
                        <label class="field-option">
                            <input
                                type="checkbox"
                                name="fields[]"
                                value="{{ $fieldKey }}"
                                @checked(in_array($fieldKey, $selectedReportFields, true))
                            />
                            <span>{{ $fieldLabel }}</span>
                        </label>
                    @endforeach
                </div>
                <div class="report-builder-actions">
                    <button type="submit" name="export" value="pdf" class="btn-primary">
                        <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                            <path d="M19 12v7H5v-7H3v7c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-7h-2z"/>
                            <path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9l-6-6z"/>
                        </svg>
                        Generate PDF
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon stat-icon-primary">
                <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                </svg>
            </div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-value">{{ $totalOrders }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-success">
                <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                </svg>
            </div>
            <div class="stat-label">Paid Orders</div>
            <div class="stat-value" style="color: #059669;">{{ $paidOrders }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-danger">
                <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                </svg>
            </div>
            <div class="stat-label">Unpaid Orders</div>
            <div class="stat-value" style="color: #DC2626;">{{ $unpaidOrders }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-warning">
                <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M12 1C6.48 1 2 5.48 2 11s4.48 10 10 10 10-4.48 10-10S17.52 1 12 1zm1 16.5V19h-2v-1.5A3.5 3.5 0 019 14h2a1.5 1.5 0 003 0h2a3.5 3.5 0 01-3 3.5zM11 7h2v3h-2z"/>
                </svg>
            </div>
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value" style="color: #B45309;">₦{{ number_format($totalRevenue, 0) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-danger">
                <svg fill="currentColor" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                </svg>
            </div>
            <div class="stat-label">Outstanding</div>
            <div class="stat-value" style="color: #DC2626;">₦{{ number_format($totalOutstanding, 0) }}</div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="table-container">
        <div class="table-header">
            <h3 class="table-title">Orders List</h3>
            <div style="font-size: 14px; color: var(--text-muted);">
                @if($orders->count() > 0)
                    Showing {{ $orders->count() }} of {{ $orders->total() }} records
                @else
                    No orders found
                @endif
            </div>
        </div>

        @if($orders->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Teacher</th>
                        <th>School</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>
                                <div style="font-weight: 600; font-family: 'Monaco', monospace; color: var(--primary);">ID{{ str_pad($order->created_at->format('Y'), 4, '0', STR_PAD_LEFT) }}{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $order->created_at ? $order->created_at->format('d M, Y H:i') : '—' }}</div>
                            </td>
                            <td>
                                <div class="teacher-badge">
                                    <div class="teacher-avatar">
                                        {{ substr($order->teacher->name ?? 'U', 0, 1) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 600;">{{ $order->teacher ? $order->teacher->name : '—' }}</div>
                                        <div style="font-size: 12px; color: var(--text-muted);">ID: {{ $order->teacher ? $order->teacher->staff_id : '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="color: var(--text-muted);">{{ $order->teacher && $order->teacher->school ? $order->teacher->school->name : '—' }}</td>
                            <td style="font-weight: 700;">₦{{ number_format($order->total_amount, 0) }}</td>
                            <td>
                                @if($order->status === 'paid')
                                    <span class="badge badge-paid">
                                        <svg fill="currentColor" viewBox="0 0 24 24" width="14" height="14">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                        </svg>
                                        Paid
                                    </span>
                                @else
                                    <span class="badge badge-unpaid">
                                        <svg fill="currentColor" viewBox="0 0 24 24" width="14" height="14">
                                            <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                                        </svg>
                                        Unpaid
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.orders.show', $order) }}" class="action-link">
                                    <svg fill="currentColor" viewBox="0 0 24 24" width="16" height="16">
                                        <path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/>
                                    </svg>
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($orders->hasPages())
                <div style="padding: 24px; border-top: 1px solid var(--border-color);">
                    {{ $orders->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <svg fill="var(--text-muted)" viewBox="0 0 24 24" width="48" height="48">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                    </svg>
                </div>
                <p style="margin: 0;">No orders found for the selected filters.</p>
            </div>
        @endif
    </div>

    <!-- Payments Summary by School -->
    @if($paymentsBySchool->count() > 0)
        <div class="table-container">
            <div class="table-header">
                <h3 class="table-title">Payments by School</h3>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>School</th>
                        <th style="text-align: right;">Payment Count</th>
                        <th style="text-align: right;">Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentsBySchool as $school => $data)
                        <tr>
                            <td style="font-weight: 600;">{{ $school }}</td>
                            <td style="text-align: right; color: var(--text-muted);">{{ $data['count'] }}</td>
                            <td style="text-align: right; font-weight: 700;">₦{{ number_format($data['total'], 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleButton = document.getElementById('toggle-report-builder');
        const reportBuilder = document.getElementById('report-builder');

        if (!toggleButton || !reportBuilder) return;

        toggleButton.addEventListener('click', function () {
            reportBuilder.classList.toggle('open');
        });
    });
</script>

@endsection
