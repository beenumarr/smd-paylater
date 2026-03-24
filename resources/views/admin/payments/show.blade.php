@extends('layouts.admin')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')

<style>
    :root {
        --primary: #0F3D2E;
        --border-color: #E2E8F0;
        --text-main: #1E293B;
        --text-muted: #64748B;
    }

    .detail-container { max-width: 700px; margin: 0 auto; padding: 32px; }

    .detail-card {
        background: white;
        border-radius: 16px;
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        padding: 32px;
    }

    .payment-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 32px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--border-color);
    }

    .payment-title { font-size: 20px; font-weight: 800; color: var(--text-main); margin: 0; }
    .payment-date { color: var(--text-muted); font-size: 13px; margin-top: 4px; }

    .payment-amount {
        font-size: 28px;
        font-weight: 800;
        color: var(--primary);
    }

    .detail-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }

    .detail-field { }
    .detail-label { font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
    .detail-value { font-size: 15px; color: var(--text-main); line-height: 1.5; }

    .detail-value a {
        color: #0369A1;
        text-decoration: none;
        font-weight: 600;
    }

    .detail-value a:hover { text-decoration: underline; }

    .detail-value pre {
        background: #F8FAFC;
        padding: 12px;
        border-radius: 8px;
        overflow-x: auto;
        font-size: 12px;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .proof-download {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0369A1;
        text-decoration: none;
        font-weight: 600;
        padding: 8px 12px;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .proof-download:hover {
        background: #EFF6FF;
    }

    .btn-group { display: flex; gap: 12px; margin-top: 32px; }
    .btn-primary {
        background: var(--primary);
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        border: none;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
    }

    .btn-primary:hover { background: #0a2d22; box-shadow: 0 4px 12px rgba(15, 61, 46, 0.2); }

    .btn-danger {
        background: #FEE2E2;
        color: #991B1B;
        padding: 10px 20px;
        border-radius: 8px;
        border: 1px solid #FECACA;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
    }

    .btn-danger:hover { background: #FCA5A5; }

    @media (max-width: 768px) {
        .detail-container { padding: 16px; }
        .detail-card { padding: 24px; }
        .payment-header { flex-direction: column; }
        .detail-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="detail-container">
    <div class="detail-card">
        <div class="payment-header">
            <div>
                <h2 class="payment-title">Payment #{{ $payment->id }}</h2>
                <div class="payment-date">{{ $payment->created_at ? $payment->created_at->format('d M, Y H:i') : '' }}</div>
            </div>
            <div class="payment-amount">₦{{ number_format($payment->amount, 0) }}</div>
        </div>

        <div class="detail-grid">
            <div class="detail-field">
                <div class="detail-label">Order</div>
                <div class="detail-value">
                    @if($payment->order)
                        <a href="{{ route('admin.orders.show', $payment->order) }}">Order #{{ $payment->order->id }}</a>
                    @else
                        —
                    @endif
                </div>
            </div>

            <div class="detail-field">
                <div class="detail-label">Teacher</div>
                <div class="detail-value">{{ $payment->order && $payment->order->teacher ? $payment->order->teacher->name : '—' }}</div>
            </div>

            <div class="detail-field">
                <div class="detail-label">School</div>
                <div class="detail-value">{{ $payment->order && $payment->order->teacher && $payment->order->teacher->school ? $payment->order->teacher->school->name : '—' }}</div>
            </div>

            <div class="detail-field">
                <div class="detail-label">Product</div>
                <div class="detail-value">{{ $payment->order && $payment->order->product ? $payment->order->product->name : '—' }}</div>
            </div>

            <div class="detail-field">
                <div class="detail-label">Payment Method</div>
                <div class="detail-value">{{ $payment->method ?? 'Manual' }}</div>
            </div>

            <div class="detail-field">
                <div class="detail-label">Transaction ID</div>
                <div class="detail-value">{{ $payment->transaction_id ?? '—' }}</div>
            </div>

            <div class="detail-field">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 12px; background: #ECFDF5; color: #065F46; font-weight: 700; font-size: 12px;">
                        <svg fill="currentColor" viewBox="0 0 24 24" width="14" height="14">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>
            </div>

            @if($payment->proof_description)
                <div class="detail-field" style="grid-column: 1 / -1;">
                    <div class="detail-label">Proof / Notes</div>
                    <div class="detail-value">{{ $payment->proof_description }}</div>
                </div>
            @endif

            @if($payment->proof_file)
                <div class="detail-field" style="grid-column: 1 / -1;">
                    <div class="detail-label">Proof File</div>
                    <div class="detail-value">
                        <a href="{{ asset('storage/' . $payment->proof_file) }}" target="_blank" class="proof-download">
                            <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                            </svg>
                            Download Proof File
                        </a>
                    </div>
                </div>
            @endif

            @if($payment->metadata)
                <div class="detail-field" style="grid-column: 1 / -1;">
                    <div class="detail-label">Additional Information</div>
                    <div class="detail-value">
                        <pre>{{ json_encode($payment->metadata, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
            @endif
        </div>

        <div class="btn-group">
            <a href="{{ route('admin.payments.index') }}" class="btn-primary">
                <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                    <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                </svg>
                Back to Payments
            </a>
            <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this payment?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">
                    <svg fill="currentColor" viewBox="0 0 24 24" width="18" height="18">
                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-9l-1 1H5v2h14V4z"/>
                    </svg>
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
