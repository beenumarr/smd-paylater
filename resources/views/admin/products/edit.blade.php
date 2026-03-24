@extends('layouts.admin')

@section('title', 'Edit Product')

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

/* Form Layout Structure matching the create/edit pattern */
.edit-layout {
display: grid;
grid-template-columns: 1fr 320px;
gap: 32px;
max-width: 1200px;
margin: 0 auto;
}

.form-card {
background: var(--white);
border-radius: 24px;
border: 1px solid var(--border-color);
box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
overflow: hidden;
}

.form-header {
padding: 32px 40px;
background: linear-gradient(135deg, var(--primary) 0%, #1a5c43 100%);
color: white;
}

.form-header h2 { font-size: 24px; font-weight: 800; margin: 0; }
.form-header p { color: rgba(255,255,255,0.7); margin-top: 4px; font-size: 14px; }

.form-body { padding: 40px; }

.section-title {
font-size: 13px;
text-transform: uppercase;
letter-spacing: 0.1em;
color: var(--accent);
font-weight: 800;
margin-bottom: 24px;
padding-bottom: 12px;
border-bottom: 1px solid var(--border-color);
}

.form-grid {
display: grid;
grid-template-columns: 1fr 1fr;
gap: 24px;
margin-bottom: 32px;
}

.form-group { margin-bottom: 24px; }

.label {
display: block;
font-size: 12px;
font-weight: 800;
color: var(--primary);
margin-bottom: 8px;
text-transform: uppercase;
letter-spacing: 0.05em;
}

.input {
width: 100%;
padding: 12px 16px;
border-radius: 12px;
border: 2px solid #F1F5F9;
background: #F8FAFC;
font-size: 15px;
transition: all 0.3s;
color: var(--text-main);
}

.input:focus {
outline: none;
border-color: var(--primary);
background: var(--white);
box-shadow: 0 0 0 4px rgba(15, 61, 46, 0.08);
}

.textarea { min-height: 120px; resize: vertical; }

/* Sidebar Styling */
.sidebar-card {
background: var(--white);
border-radius: 24px;
border: 1px solid var(--border-color);
padding: 24px;
height: fit-content;
position: sticky;
top: 32px;
}

.sidebar-title {
font-size: 14px;
font-weight: 800;
color: var(--primary);
margin-bottom: 20px;
text-transform: uppercase;
display: flex;
align-items: center;
gap: 8px;
}

.info-item { margin-bottom: 20px; }
.info-label { font-size: 11px; color: var(--text-muted); text-transform: uppercase; font-weight: 700; }
.info-value { font-size: 14px; color: var(--text-main); font-weight: 600; margin-top: 2px; }

/* Status Badges */
.badge {
padding: 6px 12px;
border-radius: 8px;
font-size: 11px;
font-weight: 800;
text-transform: uppercase;
}
.badge-success { background: #DCFCE7; color: #166534; }
.badge-danger { background: #FEE2E2; color: #991B1B; }

/* Action Buttons */
.btn-save {
background: var(--accent);
color: var(--primary);
padding: 14px 28px;
border-radius: 12px;
font-weight: 800;
border: none;
cursor: pointer;
transition: all 0.3s;
box-shadow: 0 4px 0px #C69200;
text-transform: uppercase;
letter-spacing: 0.05em;
display: inline-flex;
align-items: center;
gap: 8px;
}

.btn-save:hover { transform: translateY(-2px); box-shadow: 0 6px 0px #C69200; }
.btn-save:active { transform: translateY(2px); box-shadow: 0 0px 0px #C69200; }

.btn-cancel {
color: var(--text-muted);
font-weight: 700;
text-decoration: none;
font-size: 14px;
padding: 10px;
}

.btn-cancel:hover { color: #EF4444; }

@media (max-width: 1024px) {
.edit-layout { grid-template-columns: 1fr; }
}
</style>

<div class="dashboard-container">
<div class="edit-layout">
<!-- Main Form Column -->
<div class="form-card">
<div class="form-header">
<h2>Modify Product Record</h2>
<p>Updating technical and inventory details for: <strong>{{ $product->name }}</strong></p>
</div>

        <div class="form-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="section-title">Record Specifications</div>
                
                <div class="form-group">
                    <label class="label">Official Item Designation</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="input @error('name') input-error @enderror" placeholder="Enter product name">
                    @error('name')<span style="color: #EF4444; font-size: 12px; font-weight: 600;">{{ $message }}</span>@enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="label">Unit Valuation (₦)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" class="input @error('price') input-error @enderror" placeholder="0.00">
                        @error('price')<span style="color: #EF4444; font-size: 12px; font-weight: 600;">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="label">Current Stock Count</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="input @error('stock') input-error @enderror" placeholder="Quantity">
                        @error('stock')<span style="color: #EF4444; font-size: 12px; font-weight: 600;">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="section-title">Control & Logistics</div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="label">Identification SKU</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="input @error('sku') input-error @enderror" placeholder="SKU-REF">
                        @error('sku')<span style="color: #EF4444; font-size: 12px; font-weight: 600;">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="label">Critical Alert Level</label>
                        <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" class="input">
                    </div>
                </div>

                <div class="section-title">Institutional Documentation</div>
                <div class="form-group">
                    <label class="label">Product Narrative / Notes</label>
                    <textarea name="description" class="input textarea" placeholder="Add usage instructions or sizing details...">{{ old('description', $product->description) }}</textarea>
                </div>

                <div style="margin-top: 40px; padding-top: 24px; border-top: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between;">
                    <a href="{{ route('admin.products.index') }}" class="btn-cancel">Discard Changes</a>
                    <button type="submit" class="btn-save">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path></svg>
                        Apply Updates
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sidebar Summary Column -->
    <div class="sidebar-column">
        <div class="sidebar-card">
            <div class="sidebar-title">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                Asset Metadata
            </div>
            
            <div class="info-item">
                <div class="info-label">Record Created</div>
                <div class="info-value">{{ $product->created_at->format('M d, Y') }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Last Synchronization</div>
                <div class="info-value">{{ $product->updated_at->format('M d, Y') }}</div>
            </div>

            <div class="info-item">
                <div class="info-label">Availability Status</div>
                <div style="margin-top: 6px;">
                    @if($product->stock > ($product->low_stock_threshold ?? 5))
                        <span class="badge badge-success">Sufficient Stock</span>
                    @else
                        <span class="badge badge-danger">Attention Required</span>
                    @endif
                </div>
            </div>

            <div style="margin-top: 24px; padding: 16px; background: #F0FDF4; border-radius: 12px; border: 1px solid #DCFCE7;">
                <p style="font-size: 12px; color: #166534; line-height: 1.5; margin: 0;">
                    <strong>Audit Trail:</strong> Every update to this record is logged in the administrative audit log for security compliance.
                </p>
            </div>
        </div>
    </div>
</div>


</div>

@endsection