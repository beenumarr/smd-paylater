@extends('layouts.admin')

@section('title', 'Products')
@section('page-title', 'Product Management')

@section('content')

<style>
/* Direct UI Mirror from dashboard.blade.php */
.catalog-header {
display: flex;
justify-content: space-between;
align-items: center;
margin-bottom: 2rem;
}

.catalog-title h1 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.25rem;
}

.catalog-title p {
    color: #6B7280;
    font-size: 0.875rem;
}

/* Enhanced Primary Button */
.btn-primary-action {
    background: #065F46;
    color: white;
    padding: 0.75rem 1.25rem;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s ease;
    border: none;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.btn-primary-action:hover {
    background: #047857;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

/* Mirroring Dashboard Stat Cards */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card-modern {
    background: white;
    padding: 1.5rem;
    border-radius: 16px;
    border: 1px solid #E5E7EB;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
}

.stat-card-modern:hover {
    border-color: #065F46;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
}

.icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-green { background: #ECFDF5; color: #059669; }
.icon-blue { background: #EFF6FF; color: #2563EB; }
.icon-orange { background: #FFFBEB; color: #D97706; }

.stat-info .label {
    font-size: 0.875rem;
    color: #6B7280;
    font-weight: 500;
}

.stat-info .value {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
    margin-top: 0.125rem;
}

/* Premium Table Styling from Dashboard */
.premium-table-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #E5E7EB;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

thead th {
    background: #F9FAFB;
    padding: 1rem 1.5rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #4B5563;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    border-bottom: 1px solid #E5E7EB;
}

tbody tr {
    border-bottom: 1px solid #F3F4F6;
    transition: background 0.2s;
}

tbody tr:hover {
    background: #F9FAFB;
}

tbody td {
    padding: 1rem 1.5rem;
    vertical-align: middle;
}

.product-name {
    font-weight: 600;
    color: #111827;
    display: block;
}

.product-sku {
    font-size: 0.75rem;
    color: #9CA3AF;
}

/* Status Badges */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-active { background: #ECFDF5; color: #065F46; }
.status-low { background: #FFFBEB; color: #92400E; }
.status-out { background: #FEF2F2; color: #991B1B; }

.dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

/* Action Buttons */
.actions {
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
}

.btn-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: 1px solid #E5E7EB;
    color: #4B5563;
    transition: all 0.2s;
    background: white;
}

.btn-icon:hover {
    background: #F3F4F6;
    color: #111827;
    border-color: #D1D5DB;
}

.btn-delete:hover {
    background: #FEF2F2;
    color: #DC2626;
    border-color: #FCA5A5;
}

/* Filter State Styling */
.stat-card-modern.active {
    background: #F0FDF4;
    border-color: #065F46;
    box-shadow: 0 10px 15px -3px rgba(6, 95, 70, 0.15);
}

.stat-card-modern.clickable {
    cursor: pointer;
    position: relative;
}

.stat-card-modern.clickable:hover {
    border-color: #065F46;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

.filter-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #065F46;
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-left: 12px;
}

.filter-badge-btn {
    background: none;
    border: none;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    opacity: 0.8;
    transition: opacity 0.2s;
}

.filter-badge-btn:hover {
    opacity: 1;
}

/* Responsive */
@media (max-width: 768px) {
    .stats-container {
        grid-template-columns: 1fr;
    }
    
    table {
        font-size: 0.875rem;
    }
    
    thead th, tbody td {
        padding: 0.75rem 1rem;
    }
}
</style>

<div class="catalog-header">
<div class="catalog-title">
<h1>Product Catalog</h1>
<p>Manage your inventory and store prices</p>
</div>
<div class="catalog-actions">
<a href="{{ route('admin.products.create') }}" class="btn-primary-action">
<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
</svg>
Add New Product
</a>
</div>
</div>

<div class="stats-container">
<div class="stat-card-modern clickable" onclick="filterProducts('all')" id="filter-all">
<div class="icon-wrapper icon-blue">
<svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
</svg>
</div>
<div class="stat-info">
<div class="label">Total Catalog</div>
<div class="value">{{ $products->count() }} Items</div>
</div>
</div>

<div class="stat-card-modern clickable" onclick="filterProducts('healthy')" id="filter-healthy">
    <div class="icon-wrapper icon-green">
        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>
    <div class="stat-info">
        <div class="label">Healthy Stock</div>
        <div class="value">{{ $products->where('stock', '>', 5)->count() }} Products</div>
    </div>
</div>

<div class="stat-card-modern clickable" onclick="filterProducts('alert')" id="filter-alert">
    <div class="icon-wrapper icon-orange">
        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    </div>
    <div class="stat-info">
        <div class="label">Inventory Alerts</div>
        <div class="value">{{ $products->where('stock', '<=', 5)->count() }} Low/Out</div>
    </div>
</div>

<div id="active-filter-badge" style="display: none;">
    <span class="filter-badge">
        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z"/></svg>
        <span id="filter-text">All Products</span>
        <button class="filter-badge-btn" onclick="clearFilter()">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
        </button>
    </span>
</div>

</div>

<div class="premium-table-card">
<div class="table-responsive">
<table>
<thead>
<tr>
<th>Product Details</th>
<th>Price (NGN)</th>
<th>Inventory</th>
<th>Status</th>
<th style="text-align: right;">Actions</th>
</tr>
</thead>
<tbody>
@forelse($products as $product)
<tr data-product-id="{{ $product->id }}" data-stock="{{ $product->stock }}" data-status="{{ $product->stock > 5 ? 'healthy' : ($product->stock > 0 ? 'alert' : 'out') }}">
<td>
<span class="product-name">{{ $product->name }}</span>
<span class="product-sku">ID: #PROD-{{ $product->id }}</span>
</td>
<td>
<span style="font-family: 'Inter'; font-weight: 600; color: #111827;">
₦{{ number_format($product->price, 2) }}
</span>
</td>
<td>
<span style="color: #4B5563; font-weight: 500;">{{ $product->stock }} Units</span>
</td>
<td>
@if($product->stock > 5)
<span class="status-pill status-active"><span class="dot"></span>In Stock</span>
@elseif($product->stock > 0)
<span class="status-pill status-low"><span class="dot"></span>Low Stock</span>
@else
<span class="status-pill status-out"><span class="dot"></span>Out of Stock</span>
@endif
</td>
<td>
<div class="actions">
<a href="{{ route('admin.products.edit', $product->id) }}" class="btn-icon" title="Edit">
<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
</svg>
</a>
<form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Archive this product?');">
@csrf
@method('DELETE')
<button type="submit" class="btn-icon btn-delete" title="Delete">
<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
</svg>
</button>
</form>
</div>
</td>
</tr>
@empty
<tr>
<td colspan="5" style="padding: 4rem 0; text-align: center;">
<div style="color: #9CA3AF; margin-bottom: 1rem;">
<svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto;">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
</svg>
</div>
<h3 style="color: #111827; font-weight: 600;">No Products Found</h3>
<p style="color: #6B7280; font-size: 0.875rem;">Get started by creating your first catalog item.</p>
<a href="{{ route('admin.products.create') }}" class="btn-primary-action" style="display: inline-flex; margin-top: 1.5rem;">Create Product</a>
</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>

<script>
    let currentFilter = 'all';

    function filterProducts(filterType) {
        currentFilter = filterType;
        const rows = document.querySelectorAll('tbody tr[data-product-id]');
        const statCards = document.querySelectorAll('.stat-card-modern.clickable');
        const filterBadge = document.getElementById('active-filter-badge');
        const filterText = document.getElementById('filter-text');
        
        let visibleCount = 0;
        let filterLabel = 'All Products';

        // Update stat card styling
        statCards.forEach(card => {
            card.classList.remove('active');
        });

        // Determine filter criteria
        let filterCriteria = {};
        if (filterType === 'healthy') {
            filterCriteria.status = 'healthy';
            filterLabel = 'Healthy Stock (>5 units)';
            document.getElementById('filter-healthy').classList.add('active');
        } else if (filterType === 'alert') {
            filterCriteria.status = ['alert', 'out'];
            filterLabel = 'Low & Out of Stock (≤5 units)';
            document.getElementById('filter-alert').classList.add('active');
        } else if (filterType === 'out') {
            filterCriteria.stock = 0;
            filterLabel = 'Out of Stock (0 units)';
        } else {
            document.getElementById('filter-all').classList.add('active');
            filterLabel = 'All Products';
        }

        // Apply filter
        rows.forEach(row => {
            let show = false;
            const status = row.getAttribute('data-status');
            const stock = parseInt(row.getAttribute('data-stock'));

            if (filterType === 'all') {
                show = true;
            } else if (filterType === 'healthy') {
                show = status === 'healthy';
            } else if (filterType === 'alert') {
                show = status === 'alert' || status === 'out';
            } else if (filterType === 'out') {
                show = stock === 0;
            }

            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        // Update filter badge
        if (filterType !== 'all') {
            filterText.textContent = filterLabel;
            filterBadge.style.display = 'inline-flex';
        } else {
            filterBadge.style.display = 'none';
        }

        // Show "no products" if needed
        updateEmptyState(visibleCount, filterLabel);
    }

    function clearFilter() {
        currentFilter = 'all';
        filterProducts('all');
        document.querySelectorAll('.stat-card-modern.clickable').forEach(card => {
            card.classList.remove('active');
        });
    }

    function updateEmptyState(visibleCount, filterLabel) {
        const tbody = document.querySelector('tbody');
        let emptyRow = tbody.querySelector('tr.no-results');
        
        if (visibleCount === 0) {
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.className = 'no-results';
                emptyRow.innerHTML = `
                    <td colspan="5" style="padding: 4rem 0; text-align: center;">
                        <div style="color: #9CA3AF; margin-bottom: 1rem;">
                            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin: 0 auto;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                        </div>
                        <h3 style="color: #111827; font-weight: 600;">No Products Found</h3>
                        <p style="color: #6B7280; font-size: 0.875rem;">No products match "${filterLabel}" filter.</p>
                        <button onclick="clearFilter()" style="display: inline-block; margin-top: 1.5rem; background: #065F46; color: white; padding: 0.75rem 1.25rem; border-radius: 10px; border: none; font-weight: 600; cursor: pointer;">Clear Filter</button>
                    </td>
                `;
                tbody.appendChild(emptyRow);
            }
            emptyRow.style.display = '';
        } else if (emptyRow) {
            emptyRow.style.display = 'none';
        }
    }

    // Initialize
    filterProducts('all');
</script>

@endsection