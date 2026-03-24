@extends('layouts.admin')

@section('title', 'Create Payment')
@section('page-title', 'Record Payment')

@section('content')

<style>
    :root {
        --primary: #0F3D2E;
        --accent: #F4B400;
        --bg-gray: #F8FAFC;
        --border-color: #E2E8F0;
        --text-main: #1E293B;
        --text-muted: #64748B;
        --success: #10B981;
        --danger: #EF4444;
    }

    .payment-container {
        padding: 32px;
        background: var(--bg-gray);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .form-container {
        max-width: 700px;
        margin: 0 auto;
        width: 100%;
        padding: 32px;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 40px;
    }

    .form-card h2 {
        font-size: 24px;
        font-weight: 800;
        color: var(--text-main);
        margin: 0 0 24px 0;
    }

    /* Error Alert */
    .error-alert {
        background: #FEE2E2;
        border: 1px solid #FECACA;
        border-left: 4px solid var(--danger);
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 24px;
        color: #991B1B;
    }

    .error-alert strong {
        display: block;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .error-alert ul {
        margin: 0;
        padding-left: 20px;
        font-size: 14px;
    }

    .error-alert li {
        margin-bottom: 6px;
    }

    /* Form Group */
    .form-group {
        margin-bottom: 24px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--text-main);
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        background: white;
        color: var(--text-main);
        transition: all 0.3s;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(15, 61, 46, 0.1);
        background: #FAFBFC;
    }

    .form-group small {
        color: var(--text-muted);
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }

    /* Info Box */
    .info-box {
        background: #EFF6FF;
        border: 1px solid #BAE6FD;
        border-left: 4px solid #0284C7;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 24px;
        color: #0369A1;
        font-size: 14px;
    }

    .info-box strong {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .info-box div {
        padding: 6px 0;
        border-bottom: 1px solid rgba(3, 105, 161, 0.1);
    }

    .info-box div:last-child {
        border-bottom: none;
    }

    /* Button Group */
    .btn-group {
        display: flex;
        gap: 12px;
        margin-top: 32px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), #0d2e25);
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        border: none;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
        min-height: 48px;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0a2d22, #081d19);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(15, 61, 46, 0.3);
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    .btn-primary svg {
        flex-shrink: 0;
    }

    .btn-cancel {
        background: #E9EEF2;
        color: var(--text-main);
        padding: 12px 24px;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        min-height: 48px;
    }

    .btn-cancel:hover {
        background: #D9DFE6;
        border-color: #CBD5E1;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-container {
            padding: 20px 16px;
        }

        .form-card {
            padding: 24px 20px;
        }

        .btn-group {
            flex-direction: column;
            gap: 8px;
        }

        .btn-cancel {
            flex: 1;
        }
    }

    @media (max-width: 480px) {
        .form-container {
            padding: 16px 12px;
        }

        .form-card {
            padding: 20px 16px;
        }

        .form-card h2 {
            font-size: 20px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 11px 12px;
            font-size: 16px;
        }
    }
</style>

<div class="form-container">
    <div class="form-card">
        <h2>Record Payment</h2>

        @if($errors->any())
            <div class="error-alert">
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.payments.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="order_id">Order to Mark Paid *</label>
                <select name="order_id" id="order_id" required onchange="syncOrderInfo()">
                    <option value="">-- Select unpaid order --</option>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" 
                            data-amount="{{ $order->total_amount }}" 
                            data-products="{{ $order->items && $order->items->count() > 0 ? implode(', ', $order->items->map(fn($item) => ($item->product?->name ?? 'Unknown') . ' (x' . $item->quantity . ')')->toArray()) : 'No Products' }}" 
                            data-teacher="{{ $order->teacher ? $order->teacher->name : '—' }}"
                            @selected(request('order_id') == $order->id)>
                            ID{{ str_pad($order->created_at->format('Y'), 4, '0', STR_PAD_LEFT) }}{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} — {{ $order->teacher ? $order->teacher->name : '—' }} — ₦{{ number_format($order->total_amount, 0) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="order-info" class="info-box" style="display: none;">
                <strong>Order Details</strong>
                <div>Teacher: <span id="info-teacher">—</span></div>
                <div>Products: <span id="info-products">—</span></div>
                <div style="margin-top: 8px; font-weight: 700;">Amount: <span id="info-amount">₦0</span></div>
            </div>

            <div class="form-group">
                <label for="amount">Amount to Record *</label>
                <input type="number" step="0.01" name="amount" id="amount" placeholder="Enter payment amount" required />
            </div>

            <div class="form-group">
                <label for="method">Payment Method (Optional)</label>
                <input type="text" name="method" id="method" placeholder="e.g., manual, card, bank_transfer" />
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-primary">
                    <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                    Record Payment & Mark Paid
                </button>
                <a href="{{ route('admin.payments.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    function syncOrderInfo() {
        const select = document.getElementById('order_id');
        const option = select.options[select.selectedIndex];
        const infoBox = document.getElementById('order-info');
        const amountInput = document.getElementById('amount');

        if (option.value) {
            document.getElementById('info-teacher').textContent = option.getAttribute('data-teacher') || '—';
            document.getElementById('info-products').textContent = option.getAttribute('data-products') || '—';
            const amount = parseFloat(option.getAttribute('data-amount')) || 0;
            document.getElementById('info-amount').textContent = '₦' + amount.toLocaleString('en-NG');
            amountInput.value = amount;
            infoBox.style.display = 'block';
        } else {
            infoBox.style.display = 'none';
        }
    }

    // Initialize on page load
    window.addEventListener('load', syncOrderInfo);
</script>

@endsection
