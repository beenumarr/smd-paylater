<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Receipt #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{background:#fff;color:#000;font-family:'Courier New',monospace;font-size:11px}
        .receipt{width:80mm;margin:0 auto;padding:10px;border:2px solid #000}
        
        .header{text-align:center;border-bottom:2px solid #000;padding-bottom:8px;margin-bottom:8px}
        .logo{font-weight:700;font-size:13px;letter-spacing:2px;margin-bottom:2px}
        .date{font-size:9px}
        
        .section{margin-bottom:8px}
        .section-title{font-weight:700;font-size:10px;text-transform:uppercase;margin-bottom:4px;border-bottom:1px solid #000;padding-bottom:2px}
        .detail{font-size:10px;margin-bottom:2px;display:flex;justify-content:space-between}
        .label{font-weight:700}
        .value{text-align:right}
        
        .teacher-name{font-weight:700;font-size:12px;margin-bottom:3px}
        .teacher-info{font-size:9px;line-height:1.4}
        
        .items-table{width:100%;margin:6px 0}
        .items-header{display:flex;justify-content:space-between;font-weight:700;font-size:10px;border-top:1px solid #000;border-bottom:1px solid #000;padding:3px 0}
        .item-row{display:flex;justify-content:space-between;font-size:10px;padding:3px 0;border-bottom:1px dotted #000}
        .item-name{flex:1;word-break:break-word}
        .item-qty{width:25px;text-align:center}
        .item-price{width:50px;text-align:right}
        
        .footer-line{font-size:10px;margin:4px 0;display:flex;justify-content:space-between}
        .total-section{border-top:2px solid #000;border-bottom:2px solid #000;padding:6px 0;margin:6px 0}
        .total-row{display:flex;justify-content:space-between;font-weight:700;font-size:12px;margin:4px 0}
        
        .status{text-align:center;font-weight:700;font-size:11px;text-transform:uppercase;margin:6px 0;letter-spacing:1px}
        
        .footer{text-align:center;font-size:9px;padding-top:6px;border-top:1px dotted #000;margin-top:6px}
        
        @media print{body{margin:0;padding:0}.receipt{margin:0;box-shadow:none}@page{size:80mm auto;margin:0;padding:0}}
    </style>
</head>
<body>
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <div class="logo">RECEIPT</div>
            <div class="date">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }} | {{ $order->created_at?->format('d-M-Y H:i') ?? '—' }}</div>
        </div>

        <!-- Teacher Information -->
        <div class="section">
            <div class="section-title">Customer</div>
            <div class="teacher-name">{{ $order->teacher?->name ?? 'N/A' }}</div>
            <div class="teacher-info">
                @if($order->teacher?->staff_id)
                <strong>Staff ID:</strong> {{ $order->teacher->staff_id }}<br>
                @endif
                @if($order->teacher?->school)
                <strong>School:</strong> {{ $order->teacher->school->name }}<br>
                @endif
                @if($order->teacher?->phone)
                <strong>Phone:</strong> {{ $order->teacher->phone }}<br>
                @endif
            </div>
        </div>

        <!-- Items -->
        @if($order->items->isNotEmpty())
        <div class="section">
            <div class="section-title">Items</div>
            <div class="items-header">
                <div style="flex:1">Product</div>
                <div class="item-qty">Qty</div>
                <div class="item-price">Price</div>
            </div>
            @foreach($order->items as $item)
            <div class="item-row">
                <div class="item-name">{{ Str::limit($item->product?->name ?? '—', 35) }}</div>
                <div class="item-qty">{{ $item->quantity }}</div>
                <div class="item-price">₦{{ number_format($item->line_total, 0) }}</div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Summary -->
        <div class="section">
            <div class="footer-line">
                <span><strong>Total Items:</strong></span>
                <span>{{ $order->items->count() }}</span>
            </div>
            <div class="footer-line">
                <span><strong>Subtotal:</strong></span>
                <span>₦{{ number_format($order->total_amount, 0) }}</span>
            </div>
        </div>

        <!-- Total -->
        <div class="total-section">
            <div class="total-row">
                <span>GRAND TOTAL</span>
                <span>₦{{ number_format($order->total_amount, 0) }}</span>
            </div>
        </div>

        <!-- Status -->
        <div class="status">
            [{{ strtoupper($order->status ?? 'UNKNOWN') }}]
        </div>

        <!-- Footer -->
        <div class="footer">
            Thank you for your purchase<br>
            Keep this receipt for your records
        </div>
    </div>

    <script>
        // Uncomment to auto-print
        // window.print();
    </script>
</body>
</html>
