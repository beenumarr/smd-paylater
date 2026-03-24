<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders Report</title>
    <style>
        @page { margin: 16mm 12mm 14mm 12mm; }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #111827;
            margin: 0;
            line-height: 1.4;
        }
        .header {
            border-bottom: 2px solid #111827;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .title {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0;
            color: #111827;
        }
        .meta {
            margin-top: 4px;
            color: #374151;
            font-size: 9px;
        }
        .meta-line { margin: 1px 0; }
        .period-box {
            border: 1px solid #D1D5DB;
            background: #F9FAFB;
            padding: 7px 8px;
            margin-bottom: 10px;
            font-size: 9.5px;
            color: #1F2937;
        }
        .section-title {
            margin: 0 0 5px 0;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #4B5563;
            letter-spacing: 0.6px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 10px 0;
            table-layout: fixed;
        }
        .summary-table td {
            border: 1px solid #E5E7EB;
            background: #FFFFFF;
            padding: 6px 7px;
            vertical-align: top;
        }
        .summary-label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6B7280;
            margin-bottom: 2px;
        }
        .summary-value {
            font-size: 12px;
            font-weight: 700;
            color: #111827;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .report-table thead th {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #111827;
            background: #F3F4F6;
            border: 1px solid #D1D5DB;
            padding: 6px 6px;
            text-align: left;
            font-weight: 700;
        }
        .report-table tbody td {
            border: 1px solid #E5E7EB;
            padding: 6px 6px;
            color: #1F2937;
            vertical-align: top;
            word-wrap: break-word;
        }
        .report-table tbody tr:nth-child(even) td { background: #FAFAFA; }
        .num {
            text-align: right;
            white-space: nowrap;
        }
        .status {
            font-weight: 600;
            white-space: nowrap;
        }
        .empty {
            border: 1px solid #E5E7EB;
            background: #FAFAFA;
            padding: 12px;
            text-align: center;
            color: #6B7280;
            font-size: 9px;
        }
        .footer {
            margin-top: 8px;
            font-size: 8px;
            color: #6B7280;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Orders Report</h1>
        <div class="meta">
            <p class="meta-line">Generated: {{ $generatedAt->format('Y-m-d H:i:s') }}</p>
        </div>
    </div>

    <div class="period-box">
        <strong>Period:</strong> {{ $dateFrom->format('Y-m-d') }} to {{ $dateTo->format('Y-m-d') }}
    </div>

    <p class="section-title">Summary</p>
    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Orders</div>
                <div class="summary-value">{{ $summary['total_orders'] }}</div>
            </td>
            <td>
                <div class="summary-label">Paid Orders</div>
                <div class="summary-value">{{ $summary['paid_orders'] }}</div>
            </td>
            <td>
                <div class="summary-label">Unpaid Orders</div>
                <div class="summary-value">{{ $summary['unpaid_orders'] }}</div>
            </td>
            <td>
                <div class="summary-label">Total Revenue</div>
                <div class="summary-value">{{ $summary['total_revenue'] }}</div>
            </td>
            <td>
                <div class="summary-label">Outstanding</div>
                <div class="summary-value">{{ $summary['outstanding'] }}</div>
            </td>
        </tr>
    </table>

    @if($rows->count() > 0)
        <p class="section-title">Order Details</p>
        <table class="report-table">
            <thead>
            <tr>
                @foreach($selectedReportFields as $field)
                    <th>{{ $reportFields[$field] ?? $field }}</th>
                @endforeach
            </tr>
            </thead>
            <tbody>
            @foreach($rows as $row)
                <tr>
                    @foreach($selectedReportFields as $field)
                        <td class="{{ in_array($field, ['amount'], true) ? 'num' : '' }} {{ in_array($field, ['status'], true) ? 'status' : '' }}">
                            {{ $row[$field] ?? '—' }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    @else
        <div class="empty">No orders found for the selected filters.</div>
    @endif

    <div class="footer">PAYLATER | Admin Report</div>
</body>
</html>
