@extends('layouts.admin')

@section('title', 'Add New Product')

@section('content')

<style>
:root {
--primary: #0F3D2E;
--accent: #F4B400;
--bg-gray: #F8FAFC;
--border-color: #E2E8F0;
--text-main: #1E293B;
--text-muted: #64748B;
--white: #FFFFFF;
}

.dashboard-container { padding: 32px; background: var(--bg-gray); min-height: 100vh; }

.form-card {
background: var(--white);
border-radius: 20px;
border: 1px solid var(--border-color);
box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
max-width: 900px;
margin: 0 auto;
overflow: hidden;
}

.form-header {
padding: 32px;
background: linear-gradient(135deg, var(--primary) 0%, #1a5c43 100%);
color: white;
}

.form-header h2 { font-size: 24px; font-weight: 800; margin: 0; }
.form-header p { color: rgba(255,255,255,0.7); margin-top: 4px; font-size: 14px; }

.form-body { padding: 40px; }

.section-title {
font-size: 14px;
text-transform: uppercase;
letter-spacing: 0.05em;
color: var(--accent);
font-weight: 700;
margin-bottom: 24px;
display: flex;
align-items: center;
gap: 12px;
}

.section-title::after {
content: "";
height: 1px;
background: var(--border-color);
flex: 1;
}

.form-grid {
display: grid;
grid-template-columns: 1fr 1fr;
gap: 24px;
margin-bottom: 24px;
}

.form-group { margin-bottom: 24px; }

.label {
display: block;
font-size: 13px;
font-weight: 700;
color: var(--text-main);
margin-bottom: 8px;
text-transform: uppercase;
letter-spacing: 0.02em;
}

.input {
width: 100%;
padding: 12px 16px;
border-radius: 12px;
border: 1px solid var(--border-color);
background: #F9FAFB;
font-size: 15px;
transition: all 0.3s;
color: var(--text-main);
}

.input:focus {
outline: none;
border-color: var(--primary);
background: var(--white);
box-shadow: 0 0 0 4px rgba(15, 61, 46, 0.1);
}

.textarea { min-height: 120px; resize: vertical; }

.input-error { border-color: #EF4444 !important; background: #FEF2F2 !important; }
.error-msg { color: #EF4444; font-size: 12px; font-weight: 600; margin-top: 6px; display: block; }

.btn-save {
background: var(--accent);
color: var(--primary);
padding: 14px 28px;
border-radius: 12px;
font-weight: 800;
border: none;
cursor: pointer;
transition: all 0.3s;
font-size: 15px;
box-shadow: 0 4px 0px #C69200;
text-transform: uppercase;
letter-spacing: 0.05em;
}

.btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 0px #C69200; }
.btn-save:active { transform: translateY(2px); box-shadow: 0 0px 0px #C69200; }

.btn-cancel {
color: var(--text-muted);
font-weight: 700;
text-decoration: none;
font-size: 14px;
transition: color 0.2s;
}

.btn-cancel:hover { color: var(--primary); }

.info-banner {
background: #F0FDF4;
border: 1px solid #DCFCE7;
border-radius: 12px;
padding: 16px;
margin-top: 32px;
display: flex;
gap: 12px;
color: #166534;
font-size: 14px;
line-height: 1.5;
}
</style>

<div class="dashboard-container">
<div class="form-card">
<div class="form-header">
<h2>New Product Entry</h2>
<p>Complete the details below to add a new item to the institutional catalog.</p>
</div>

    <div class="form-body">
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf

            <div class="section-title">Essential Information</div>
            
            <div class="form-group">
                <label class="label">Product Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="input @error('name') input-error @enderror" placeholder="e.g. Standard School Uniform (Large)">
                @error('name')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="label">Unit Price (₦)</label>
                    <input type="number" name="price" value="{{ old('price') }}" class="input @error('price') input-error @enderror" placeholder="0.00">
                    @error('price')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="label">Initial Stock Level</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" class="input @error('stock') input-error @enderror" placeholder="Quantity on hand">
                    @error('stock')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="section-title">Classification & Logistics</div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="label">SKU / Product Code</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" class="input @error('sku') input-error @enderror" placeholder="REF-001">
                    @error('sku')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="label">Stock Warning Threshold</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 5) }}" class="input" placeholder="Notify when below...">
                </div>
            </div>

            <div class="section-title">Administrative Remarks</div>
            <div class="form-group">
                <label class="label">Product Description / Notes</label>
                <textarea name="description" class="input textarea" placeholder="Internal notes or detailed product description...">{{ old('description') }}</textarea>
            </div>

            <div class="info-banner">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20" style="flex-shrink: 0;"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <div>
                    <strong>Institutional Record Tip:</strong> Ensure the SKU is unique to avoid inventory conflicts. Stock levels below the threshold will trigger an alert in the management dashboard.
                </div>
            </div>

            <div style="margin-top: 48px; padding-top: 32px; border-top: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between;">
                <a href="{{ route('admin.products.index') }}" class="btn-cancel">Discard and Go Back</a>
                <button type="submit" class="btn-save">Create Product Record</button>
            </div>
        </form>
    </div>
</div>


</div>

@endsection