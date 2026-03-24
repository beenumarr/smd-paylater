@extends('layouts.admin')

@section('title', 'Create New Order')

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
    --warning: #F59E0B;
    --error: #EF4444;
}

.dashboard-container { padding: 32px; background: var(--bg-gray); min-height: 100vh; }

.form-card { 
    background: white; 
    border-radius: 20px; 
    border: 1px solid var(--border-color); 
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
    max-width: 1000px;
    margin: 0 auto;
    overflow: hidden;
}

.form-header { 
    padding: 32px; 
    background: linear-gradient(135deg, var(--primary) 0%, #1a5c43 100%); 
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.form-header h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.form-body { padding: 40px; }

.form-section { 
    border-bottom: 1px solid var(--border-color);
    padding-bottom: 32px;
    margin-bottom: 32px;
}

.form-section:last-child { border-bottom: none; }

.section-title { 
    font-size: 16px; 
    text-transform: uppercase; 
    letter-spacing: 0.08em; 
    color: var(--primary); 
    font-weight: 700; 
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-group { margin-bottom: 24px; }

.label { 
    display: block; 
    font-size: 14px; 
    font-weight: 600; 
    color: var(--text-main); 
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.required { color: var(--error); font-weight: 700; }

.input, .select { 
    width: 100%; 
    padding: 12px 16px; 
    border: 1px solid var(--border-color); 
    border-radius: 10px; 
    font-size: 14px; 
    font-family: inherit;
    transition: all 0.3s; 
    color: var(--text-main);
}

.input:focus, .select:focus { 
    outline: none; 
    border-color: var(--primary); 
    box-shadow: 0 0 0 3px rgba(15, 61, 46, 0.1); 
}

.input::placeholder {
    color: var(--text-muted);
}

.input-wrapper {
    position: relative;
}

.dropdown-results {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid var(--border-color);
    border-top: none;
    border-radius: 0 0 10px 10px;
    max-height: 320px;
    overflow-y: auto;
    display: none;
    z-index: 50;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.dropdown-item {
    padding: 14px 16px;
    border-bottom: 1px solid var(--border-color);
    cursor: pointer;
    transition: background 0.2s;
}

.dropdown-item:last-child {
    border-bottom: none;
}

.dropdown-item:hover {
    background: var(--bg-gray);
}

.dropdown-item-main {
    font-weight: 600;
    color: var(--text-main);
    margin-bottom: 4px;
}

.dropdown-item-sub {
    font-size: 12px;
    color: var(--text-muted);
}

.no-results {
    padding: 20px;
    text-align: center;
    color: var(--text-muted);
    font-size: 14px;
}

/* Items Grid */
.items-container {
    background: var(--bg-gray);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
}

.item-row {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 18px;
    display: grid;
    grid-template-columns: 1fr 120px 140px 140px 60px;
    gap: 16px;
    align-items: end;
    margin-bottom: 12px;
}

.item-row:last-child {
    margin-bottom: 0;
}

.item-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    margin-bottom: 8px;
    letter-spacing: 0.05em;
}

.item-display {
    padding: 12px 16px;
    background: var(--bg-gray);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    font-weight: 600;
    color: var(--text-main);
    font-size: 14px;
}

.info-box {
    background: linear-gradient(135deg, #EFF6FF 0%, #F0F9FF 100%);
    border: 1px solid #BFDBFE;
    border-left: 4px solid #3B82F6;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 24px;
}

.info-box-title {
    font-size: 12px;
    font-weight: 700;
    color: #1E40AF;
    text-transform: uppercase;
    margin-bottom: 8px;
    letter-spacing: 0.05em;
}

.info-box-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.info-box-label {
    color: #0C4A6E;
    font-weight: 600;
    font-size: 14px;
}

.info-box-value {
    font-size: 32px;
    font-weight: 800;
    color: var(--primary);
}

.currency {
    font-size: 18px;
    margin-right: 4px;
}

.alert-warning {
    background: #FFFBEB;
    border: 1px solid #FEE3B1;
    border-left: 4px solid var(--warning);
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 24px;
}

.alert-warning-title {
    color: #92400E;
    font-weight: 600;
    margin-bottom: 6px;
}

.alert-warning-text {
    color: #78350F;
    font-size: 13px;
    line-height: 1.6;
    margin: 0;
}

.action-buttons {
    display: flex;
    gap: 12px;
    border-top: 1px solid var(--border-color);
    padding-top: 28px;
    margin-top: 28px;
}

.btn-submit {
    background: var(--primary);
    color: white;
    padding: 14px 28px;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-submit:hover {
    background: #0a2d22;
    box-shadow: 0 8px 20px rgba(15, 61, 46, 0.2);
    transform: translateY(-2px);
}

.btn-cancel {
    background: white;
    color: var(--text-muted);
    padding: 14px 28px;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-cancel:hover {
    background: var(--bg-gray);
    border-color: var(--primary);
    color: var(--primary);
}

.btn-add-item {
    background: #3B82F6;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-add-item:hover {
    background: #2563EB;
}

.btn-remove-item {
    background: #FEE2E2;
    color: var(--error);
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
}

.btn-remove-item:hover {
    background: #FCA5A5;
}

.error-box {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    border-left: 4px solid var(--error);
    padding: 16px;
    border-radius: 10px;
    margin-bottom: 24px;
}

.error-title {
    color: #7F1D1D;
    font-weight: 700;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.error-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.error-list li {
    color: #991B1B;
    font-size: 13px;
    padding: 4px 0;
}

@media (max-width: 1024px) {
    .item-row {
        grid-template-columns: 1fr;
    }
    
    .form-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
}

@media (max-width: 768px) {
    .dashboard-container { padding: 16px; }
    .form-body { padding: 24px; }
    
    .item-row {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-submit, .btn-cancel {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="dashboard-container">
    @if($errors->any())
        <div class="error-box">
            <div class="error-title">
                <span>⚠️</span> Validation Errors
            </div>
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <!-- Form Header -->
        <div class="form-header">
            <h1>
                <span>🛒</span> Create New Order
            </h1>
            <a href="{{ route('admin.orders.index') }}" style="color: white; text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 6px; font-size: 14px;">
                ← Back to Orders
            </a>
        </div>

        <!-- Form Body -->
        <div class="form-body">
            <form method="POST" action="{{ route('admin.orders.store') }}">
                @csrf

                <!-- Teacher Selection -->
                <div class="form-section">
                    <div class="section-title">
                        <span>👤</span> Select Teacher
                    </div>

                    <div class="form-group">
                        <label class="label">
                            Teacher <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                id="teacher-search" 
                                class="input" 
                                placeholder="Search by name or staff ID..." 
                                autocomplete="off" 
                                required
                            >
                            <input type="hidden" id="teacher-id" name="teacher_id" required>
                            <div id="teacher-results" class="dropdown-results"></div>
                        </div>
                        @error('teacher_id')<span style="color: var(--error); font-size: 12px; margin-top: 6px; display: block;">{{ $message }}</span>@enderror
                    </div>

                    <div style="background: var(--bg-gray); padding: 16px; border-radius: 10px; display: none;" id="selected-teacher-info">
                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 4px;">SELECTED TEACHER</div>
                        <div style="font-weight: 700; color: var(--text-main);" id="selected-teacher-name"></div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="form-section">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                        <div class="section-title" style="margin-bottom: 0;">
                            <span>📦</span> Order Items
                        </div>
                    </div>

                    <div class="items-container">
                        <div id="items"></div>
                    </div>

                    <button type="button" onclick="addItem()" class="btn-add-item">
                        <span>+</span> Add Product
                    </button>
                    @error('items')<span style="color: var(--error); font-size: 12px; margin-top: 6px; display: block;">{{ $message }}</span>@enderror
                </div>

                <!-- Order Summary -->
                <div class="info-box">
                    <div class="info-box-title">💰 Order Summary</div>
                    <div class="info-box-content">
                        <span class="info-box-label">Total Amount:</span>
                        <div class="info-box-value">
                            <span class="currency">₦</span><span id="total">0</span>
                        </div>
                    </div>
                </div>

                <!-- Important Info -->
                <div class="alert-warning">
                    <div class="alert-warning-title">ℹ️ Important Information</div>
                    <p class="alert-warning-text">
                        Product stock will be automatically reduced when this order is created. You can modify the order status (unpaid/paid) after creation. This order will be associated with the selected teacher and their school.
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <button type="submit" class="btn-submit">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" style="display: inline; margin-right: 6px;">
                            <path d="M13.78 4.22a.75.75 0 010 1.06l-7.25 7.25a.75.75 0 11-1.06-1.06l7.25-7.25a.75.75 0 011.06 0z"/>
                            <path d="M2 8a.75.75 0 01.75-.75h8.5a.75.75 0 010 1.5h-8.5A.75.75 0 012 8z"/>
                        </svg> Create Order
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="btn-cancel">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" style="display: inline; margin-right: 6px;">
                            <path d="M3.72 3.72a.75.75 0 011.06 0L8 6.94l3.22-3.22a.75.75 0 111.06 1.06L9.06 8l3.22 3.22a.75.75 0 11-1.06 1.06L8 9.06l-3.22 3.22a.75.75 0 01-1.06-1.06L6.94 8 3.72 4.78a.75.75 0 010-1.06z"/>
                        </svg> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Load data from controller
    const allTeachers = {{ Illuminate\Support\Js::from($teachers->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'staff_id' => $t->staff_id, 'school' => $t->school?->name ?? 'No school'])->toArray()) }};
    const allProducts = {{ Illuminate\Support\Js::from($products->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'sku' => $p->sku, 'price' => (float)$p->price, 'stock' => $p->stock])->toArray()) }};

    // Initialize first item on page load
    document.addEventListener('DOMContentLoaded', () => {
        addItem();
        initializeTeacherSearch();
        setupClickOutside();
    });

    // Teacher Search
    function initializeTeacherSearch() {
        const teacherSearch = document.getElementById('teacher-search');
        
        teacherSearch.addEventListener('input', (e) => {
            const query = e.target.value.trim().toLowerCase();
            const filtered = allTeachers.filter(t => 
                t.name.toLowerCase().includes(query) || 
                (t.staff_id && t.staff_id.toLowerCase().includes(query))
            );
            renderTeachers(filtered);
        });

        teacherSearch.addEventListener('focus', () => {
            renderTeachers(allTeachers);
        });
    }

    function renderTeachers(teachers) {
        const resultsDiv = document.getElementById('teacher-results');
        
        if (!teachers || teachers.length === 0) {
            resultsDiv.innerHTML = '<div class="no-results">No teachers found</div>';
            resultsDiv.style.display = 'block';
            return;
        }

        resultsDiv.innerHTML = teachers.map(t => `
            <div class="dropdown-item" onclick="selectTeacher(${t.id}, '${t.name.replace(/'/g, "\\'")}', '${(t.staff_id || '').replace(/'/g, "\\'")}', '${t.school.replace(/'/g, "\\'")}')">
                <div class="dropdown-item-main">${t.name}</div>
                <div class="dropdown-item-sub">
                    ${t.staff_id ? 'Staff ID: ' + t.staff_id + ' • ' : ''}School: ${t.school}
                </div>
            </div>
        `).join('');
        
        resultsDiv.style.display = 'block';
    }

    function selectTeacher(id, name, staffId, school) {
        document.getElementById('teacher-search').value = name + (staffId ? ` (${staffId})` : '');
        document.getElementById('teacher-id').value = id;
        document.getElementById('teacher-results').style.display = 'none';

        const info = document.getElementById('selected-teacher-info');
        info.style.display = 'block';
        document.getElementById('selected-teacher-name').textContent = `${name} • ${school}`;
    }

    // Product Search & Selection
    function setupProductSearch(searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.trim().toLowerCase();
            const filtered = allProducts.filter(p => 
                p.name.toLowerCase().includes(query) || 
                (p.sku && p.sku.toLowerCase().includes(query))
            );
            renderProducts(filtered, searchInput);
        });

        searchInput.addEventListener('focus', () => {
            renderProducts(allProducts, searchInput);
        });
    }

    function renderProducts(products, searchInput) {
        const resultsDiv = searchInput.parentElement.querySelector('.dropdown-results');
        
        if (!products || products.length === 0) {
            resultsDiv.innerHTML = '<div class="no-results">No products found</div>';
            resultsDiv.style.display = 'block';
            return;
        }

        resultsDiv.innerHTML = products.map(p => `
            <div class="dropdown-item" onclick="selectProduct(this, ${p.id}, '${p.name.replace(/'/g, "\\'")}', ${p.price}, ${p.stock})">
                <div class="dropdown-item-main">${p.name}</div>
                <div class="dropdown-item-sub">
                    ${p.sku ? 'SKU: ' + p.sku + ' • ' : ''}Stock: ${p.stock} • Price: ₦${new Intl.NumberFormat('en-NG').format(Math.round(p.price))}
                </div>
            </div>
        `).join('');

        resultsDiv.style.display = 'block';
    }

    function selectProduct(element, productId, productName, price, stock) {
        const container = element.closest('.item-row');
        const searchInput = container.querySelector('.product-search');
        const productIdInput = container.querySelector('[name*="[product_id]"]');
        const priceDisplay = container.querySelector('.product-price');
        
        searchInput.value = productName;
        productIdInput.value = productId;
        priceDisplay.textContent = new Intl.NumberFormat('en-NG').format(Math.round(price));
        
        container.dataset.price = price;
        container.dataset.stock = stock;
        
        container.querySelector('.dropdown-results').style.display = 'none';
        calculateTotal();
    }

    // Add Item
    let itemIndex = 1;
    function addItem() {
        const itemsContainer = document.getElementById('items');
        const row = document.createElement('div');
        row.className = 'item-row';
        
        const currentIndex = itemIndex;
        
        row.innerHTML = `
            <div class="input-wrapper">
                <div class="item-label">Product Name <span class="required">*</span></div>
                <input 
                    type="text" 
                    class="input product-search" 
                    placeholder="Search products..." 
                    autocomplete="off" 
                    required
                >
                <input type="hidden" name="items[${currentIndex}][product_id]" class="product-id" required>
                <div class="dropdown-results"></div>
            </div>
            <div>
                <div class="item-label">Quantity <span class="required">*</span></div>
                <input 
                    type="number" 
                    name="items[${currentIndex}][quantity]" 
                    min="1" 
                    value="1" 
                    class="input" 
                    required 
                    onchange="calculateTotal()"
                >
            </div>
            <div>
                <div class="item-label">Unit Price</div>
                <div class="item-display">₦<span class="product-price">0</span></div>
            </div>
            <div>
                <div class="item-label">Subtotal</div>
                <div class="item-display">₦<span class="subtotal">0</span></div>
            </div>
            <div>
                <button type="button" class="btn-remove-item" onclick="removeItem(this)" style="display: none;">✕</button>
            </div>
        `;
        
        itemsContainer.appendChild(row);
        
        const searchInput = row.querySelector('.product-search');
        setupProductSearch(searchInput);
        
        itemIndex++;
        updateRemoveButtons();
        calculateTotal();
    }

    function removeItem(btn) {
        btn.closest('.item-row').remove();
        updateRemoveButtons();
        calculateTotal();
    }

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.item-row');
        rows.forEach((row, index) => {
            const btn = row.querySelector('.btn-remove-item');
            btn.style.display = rows.length > 1 ? 'block' : 'none';
        });
    }

    // Calculate Total
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseInt(row.querySelector('[name*="[quantity]"]').value) || 0;
            const price = parseFloat(row.dataset.price) || 0;
            const subtotal = price * qty;
            
            row.querySelector('.subtotal').textContent = new Intl.NumberFormat('en-NG').format(Math.round(subtotal));
            total += subtotal;
        });
        
        document.getElementById('total').textContent = new Intl.NumberFormat('en-NG').format(Math.round(total));
    }

    // Close dropdowns when clicking outside
    function setupClickOutside() {
        document.addEventListener('click', (e) => {
            if (!e.target.matches('.input')) {
                document.querySelectorAll('.dropdown-results').forEach(r => r.style.display = 'none');
            }
        });
    }
</script>

@endsection