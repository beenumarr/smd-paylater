@extends('layouts.admin')

@section('title', 'Orders Management')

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

/* Summary Cards */
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; margin-bottom: 32px; }
.stat-card { 
    background: white; 
    border-radius: 20px; 
    padding: 24px; 
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
    border: 1px solid var(--border-color);
    transition: transform 0.2s, box-shadow 0.2s;
}
.stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
.stat-icon { 
    width: 52px; height: 52px; border-radius: 14px; 
    display: flex; align-items: center; justify-content: center; 
    margin-bottom: 16px; font-size: 24px;
}
.icon-green { background: #E8F0ED; color: var(--primary); }
.icon-gold { background: #FFF9E6; color: var(--accent); }

.stat-label { color: var(--text-muted); font-size: 14px; font-weight: 600; }
.stat-value { color: var(--text-main); font-size: 32px; font-weight: 800; margin-top: 4px; }

/* Table Design */
.table-container { background: white; border-radius: 20px; border: 1px solid var(--border-color); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); overflow: hidden; }
.table-header { padding: 20px 32px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; gap: 24px; }
.table-title { font-size: 20px; font-weight: 800; color: var(--text-main); margin: 0; white-space: nowrap; }
.table-filters-group { display: flex; gap: 10px; align-items: center; margin-left: auto; }

.filter-input, .filter-select { 
    padding: 10px 14px; 
    border: 1px solid var(--border-color); 
    border-radius: 10px; 
    background: white;
    color: var(--text-main);
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
.filter-input::placeholder { color: var(--text-muted); font-weight: 400; }
.filter-input:focus, .filter-select:focus { 
    outline: none; 
    border-color: var(--primary); 
    box-shadow: 0 0 0 3px rgba(15, 61, 46, 0.1), 0 1px 3px rgba(0, 0, 0, 0.05);
}
.filter-select { cursor: pointer; min-width: 135px; appearance: none; background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231E293B' stroke-width='2'%3e%3cpath d='M6 9l6 6 6-6'%3e%3c/path%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 8px center; background-size: 18px; padding-right: 32px; }
.filter-input { min-width: 220px; }
.filter-btn-clear { padding: 9px 12px; border: 1px solid var(--border-color); border-radius: 10px; background: white; color: var(--text-muted); font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.2s; }

table { width: 100%; border-collapse: collapse; }
th { background: #F8FAFC; padding: 16px 32px; text-align: left; color: var(--text-muted); font-size: 12px; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; }
td { padding: 20px 32px; border-bottom: 1px solid var(--border-color); color: var(--text-main); font-size: 14px; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #F1F5F9; }

.badge { padding: 6px 14px; border-radius: 30px; font-size: 12px; font-weight: 800; }
.badge-paid { background: #ECFDF5; color: #065F46; }
.badge-unpaid { background: #FFF7ED; color: #C2410C; }

.btn-create { background: var(--primary); color: white; padding: 12px 24px; border-radius: 12px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 8px; transition: all 0.3s; }
.btn-create:hover { background: #0a2d22; box-shadow: 0 8px 15px rgba(15, 61, 46, 0.2); }

.action-link { 
    width: 36px; height: 36px; border-radius: 10px; 
    display: inline-flex; align-items: center; justify-content: center; 
    background: #F8FAFC; color: var(--text-muted); border: 1px solid var(--border-color); 
    transition: all 0.2s; text-decoration: none;
}
.action-link:hover { background: var(--primary); color: white; border-color: var(--primary); }
.action-delete:hover { background: #DC2626; border-color: #DC2626; }

/* Responsive Design */
@media (max-width: 1200px) {
    .table-header { flex-wrap: wrap; }
    .table-filters-group { width: 100%; margin-top: 12px; }
}

@media (max-width: 768px) {
    .dashboard-container { padding: 20px 16px; }
    .table-header { padding: 16px 20px; flex-direction: column; }
    .table-filters-group { width: 100%; flex-wrap: wrap; }
    th, td { padding: 14px 16px; font-size: 13px; }
    .stat-grid { grid-template-columns: 1fr; }
    .filter-input, .filter-select { min-width: 100%; }
    .filter-btn-clear { width: 100%; justify-content: center; }
    .btn-create { width: 100%; justify-content: center; }
    .table-title { font-size: 18px; }
}

@media (max-width: 480px) {
    table { font-size: 12px; }
    th, td { padding: 12px 12px; }
    .filter-input { min-width: unset; }
    .action-link { width: 32px; height: 32px; }
    .table-filters-group { flex-direction: column; }
    .filter-input, .filter-select, .filter-btn-clear { width: 100%; }
}

</style>

<div class="dashboard-container">
    <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end; gap:16px; flex-wrap:wrap;">
    <div>
    <h1 style="font-size: 34px; font-weight: 900; color: var(--primary); margin: 0; letter-spacing: -1px;">Orders Tracking</h1>
    <p style="color: var(--text-muted); margin-top: 6px; font-size: 16px;">Monitor and manage distributions to your educational staff.</p>
    </div>

    <a href="{{ route('admin.orders.create') }}" class="btn-create">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 4v16M20 12H4" stroke-linecap="round" stroke-linejoin="round"></path></svg>
        Create New Order
    </a>
    </div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon icon-green">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="7" width="18" height="13" rx="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 3v4M8 3v4" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="stat-label">Total Transactions</div>
        <div class="stat-value">{{ $orders->total() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon icon-gold">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 1v22" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="8" r="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="stat-label">Total Volume</div>
        <div class="stat-value">₦{{ number_format($orders->sum('total_amount'), 0) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #FEF2F2; color: #DC2626;">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 8v4l3 3" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div class="stat-label">Awaiting Payment</div>
        <div class="stat-value">{{ $orders->where('status', 'unpaid')->count() }}</div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h3 class="table-title">Recent Transactions</h3>
        <div class="table-filters-group">
            <input id="order-search" type="text" class="filter-input" placeholder="🔍 Search orders...">
            <select id="filter-school" class="filter-select">
                <option value="">School</option>
            </select>
            <select id="filter-teacher" class="filter-select">
                <option value="">Teacher</option>
            </select>
            <button id="clear-filters" class="filter-btn-clear" title="Clear all filters">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" style="display:inline; margin-right:4px;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>Clear
            </button>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Ref #</th>
                <th>Teacher & Institution</th>
                <th>Value</th>
                <th>Payment Status</th>
                <th>Date</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            @php
                $teacherName = $order->teacher?->name ?? 'N/A';
                $schoolName = $order->teacher?->school?->name ?? 'No School';
                $teacherId = $order->teacher?->id ?? '';
                $schoolId = $order->teacher?->school?->id ?? '';
            @endphp
            <tr data-teacher-id="{{ $teacherId }}" data-school-id="{{ $schoolId }}" data-school-display="{{ $schoolName }}" data-teacher-name="{{ strtolower($teacherName) }}" data-school-name="{{ strtolower($schoolName) }}">
                <td><strong style="font-family: monospace; color: var(--primary);">#ORD-{{ $order->id }}</strong></td>
                <td>
                    <div style="font-weight: 700; color: var(--text-main);">{{ $teacherName }}</div>
                    <div style="font-size: 12px; color: var(--text-muted);">{{ $schoolName }}</div>
                </td>
                <td><span style="font-weight: 800; color: var(--primary);">₦{{ number_format($order->total_amount, 2) }}</span></td>
                <td>
                    <span class="badge {{ $order->status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                        {{ strtoupper($order->status) }}
                    </span>
                </td>
                <td style="color: var(--text-muted);">{{ $order->created_at?->format('d M, Y') ?? '—' }}</td>
                <td style="text-align: right;">
                    <div style="display: flex; gap: 8px; justify-content: flex-end;">
                        <a href="{{ route('admin.orders.show', $order) }}" class="action-link" title="View Details">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </a>
                        @if($order->status !== 'paid')
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?');" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-link action-delete" title="Delete">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 48px; color: var(--text-muted);">
                    No orders found. Create one to get started.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($orders->hasPages())
    <div style="padding: 24px 32px; border-top: 1px solid var(--border-color);">
        {{ $orders->links() }}
    </div>
    @endif
</div>


</div>
@endsection

@section('scripts')
<script>
    // Advanced Report-Style Filtering System
    (function(){
        const rows = Array.from(document.querySelectorAll('tbody tr[data-teacher-id]'));
        const schools = new Map();
        const teachers = new Map();
        const filterState = { search: '', school: '', teacher: '' };

        // Collect unique schools and teachers
        rows.forEach(r => {
            const sid = r.getAttribute('data-school-id') || '';
            const sname = r.getAttribute('data-school-display') || ''; // Use display name instead of lowercase
            const tid = r.getAttribute('data-teacher-id') || '';
            const tname = r.getAttribute('data-teacher-name') || '';
            if (sid && !schools.has(sid)) schools.set(sid, sname);
            if (tid && !teachers.has(tid)) teachers.set(tid, tname);
        });

        const searchInput = document.getElementById('order-search');
        const schoolSelect = document.getElementById('filter-school');
        const teacherSelect = document.getElementById('filter-teacher');
        const clearBtn = document.getElementById('clear-filters');

        // Populate school dropdown with proper names
        schools.forEach((name, id) => {
            const opt = document.createElement('option');
            opt.value = id;
            opt.textContent = name; // Display the full original name
            schoolSelect.appendChild(opt);
        });

        // Populate teacher dropdown
        teachers.forEach((name, id) => {
            const opt = document.createElement('option');
            opt.value = id;
            // Capitalize first letter of each word
            opt.textContent = name.split(' ').map(s => s.charAt(0).toUpperCase() + s.slice(1)).join(' ');
            teacherSelect.appendChild(opt);
        });

        // When school changes, update teacher options dynamically
        schoolSelect.addEventListener('change', function(){
            filterState.school = this.value;
            updateTeacherOptions();
            applyFilters();
        });

        teacherSelect.addEventListener('change', function(){
            filterState.teacher = this.value;
            applyFilters();
        });

        searchInput.addEventListener('input', function(){
            filterState.search = this.value.toLowerCase().trim();
            applyFilters();
        });

        clearBtn.addEventListener('click', function(){
            filterState.search = '';
            filterState.school = '';
            filterState.teacher = '';
            searchInput.value = '';
            schoolSelect.value = '';
            teacherSelect.value = '';
            updateTeacherOptions();
            applyFilters();
        });

        function updateTeacherOptions(){
            const sid = filterState.school;
            teacherSelect.innerHTML = '<option value="">Teacher</option>';
            const tSeen = new Set();
            
            rows.forEach(r => {
                if (!sid || r.getAttribute('data-school-id') === sid) {
                    const tid = r.getAttribute('data-teacher-id');
                    const tname = r.getAttribute('data-teacher-name');
                    if (tid && !tSeen.has(tid)) {
                        tSeen.add(tid);
                        const opt = document.createElement('option');
                        opt.value = tid;
                        opt.textContent = tname.split(' ').map(s=>s.charAt(0).toUpperCase()+s.slice(1)).join(' ');
                        teacherSelect.appendChild(opt);
                    }
                }
            });
        }

        function applyFilters(){
            const { search, school, teacher } = filterState;
            let visible = 0;

            rows.forEach(r => {
                const tName = (r.getAttribute('data-teacher-name') || '').toLowerCase();
                const sName = (r.getAttribute('data-school-name') || '').toLowerCase();
                const ref = (r.cells[0]?.textContent || '').toLowerCase();
                const info = (r.cells[1]?.textContent || '').toLowerCase();
                const amount = (r.cells[2]?.textContent || '').toLowerCase();
                const status = (r.cells[3]?.textContent || '').toLowerCase();
                const date = (r.cells[4]?.textContent || '').toLowerCase();

                let match = true;

                // Apply school filter
                if (school && r.getAttribute('data-school-id') !== school) {
                    match = false;
                }

                // Apply teacher filter
                if (teacher && r.getAttribute('data-teacher-id') !== teacher) {
                    match = false;
                }

                // Apply search filter (searches across multiple fields)
                if (search && match) {
                    const searchableText = `${ref} ${tName} ${sName} ${info} ${amount} ${status} ${date}`;
                    if (!searchableText.includes(search)) {
                        match = false;
                    }
                }

                r.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            // Show/hide "No results" message
            const tbody = document.querySelector('tbody');
            let noRow = document.querySelector('.no-results-row');
            
            if (visible === 0 && rows.length > 0) {
                if (!noRow) {
                    noRow = document.createElement('tr');
                    noRow.className = 'no-results-row';
                    noRow.innerHTML = `<td colspan="6" style="text-align:center;padding:40px 32px;color:var(--text-muted);font-size:14px;font-weight:500;">
                        <svg width="32" height="32" fill="currentColor" viewBox="0 0 24 24" style="opacity:0.4;margin-bottom:12px;display:block;margin-left:auto;margin-right:auto;"><path d="M9 2C5.13 2 2 5.13 2 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                        No orders match your filters. Try adjusting your search criteria.
                    </td>`;
                    tbody.appendChild(noRow);
                }
                noRow.style.display = '';
            } else if (noRow) {
                noRow.style.display = 'none';
            }

            // Update result count indicator
            updateResultsInfo(visible);
        }

        function updateResultsInfo(count){
            let infoDiv = document.querySelector('.results-info');
            if (!infoDiv) {
                infoDiv = document.createElement('div');
                infoDiv.className = 'results-info';
                document.querySelector('.table-header').appendChild(infoDiv);
            }
            const total = rows.length;
            infoDiv.innerHTML = `<span style="font-size:13px;color:var(--text-muted);font-weight:600;">Showing <strong style="color:var(--text-main);">${count}</strong> of <strong style="color:var(--text-main);">${total}</strong> orders</span>`;
        }

        // Initialize
        updateResultsInfo(rows.length);

    })();
</script>
@endsection