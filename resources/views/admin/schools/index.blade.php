@extends('layouts.admin')

@section('title', 'Schools Management')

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

/* Stat Cards */
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 32px; }
.stat-card { 
    background: white; 
    border-radius: 16px; 
    padding: 24px; 
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
    border: 1px solid var(--border-color);
    transition: transform 0.2s;
}
.stat-card:hover { transform: translateY(-4px); }
.stat-icon { 
    width: 48px; height: 48px; border-radius: 12px; 
    display: flex; align-items: center; justify-content: center; 
    margin-bottom: 16px; font-size: 24px;
}
.stat-primary { background: #E8F0ED; color: var(--primary); }
.stat-gold { background: #FFF9E6; color: var(--accent); }
.stat-label { color: var(--text-muted); font-size: 14px; font-weight: 500; }
.stat-value { color: var(--text-main); font-size: 28px; font-weight: 700; margin-top: 4px; }

/* Main Table Card */
.table-card { background: white; border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); overflow: hidden; }
.card-header { padding: 24px 32px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; background: white; }
.card-title { font-size: 20px; font-weight: 700; color: var(--text-main); }

.table-responsive { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; text-align: left; }
th { background: #F8FAFC; padding: 16px 24px; color: var(--text-muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600; }
td { padding: 16px 24px; border-bottom: 1px solid var(--border-color); color: var(--text-main); font-size: 14px; vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #F1F5F9; }

/* UI Elements */
.school-avatar { width: 40px; height: 40px; border-radius: 10px; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; }
.badge-code { background: #F1F5F9; color: var(--text-main); padding: 4px 10px; border-radius: 6px; font-family: monospace; font-weight: 600; border: 1px solid var(--border-color); }

.btn-add { background: var(--primary); color: white; padding: 10px 20px; border-radius: 10px; font-weight: 600; display: flex; align-items: center; gap: 8px; transition: all 0.3s; text-decoration: none; }
.btn-add:hover { background: #0a2d22; box-shadow: 0 4px 12px rgba(15, 61, 46, 0.2); }

.btn-action { width: 36px; height: 36px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; border: 1px solid var(--border-color); background: white; color: var(--text-muted); }
.btn-edit:hover { background: #E0F2FE; color: #0284C7; border-color: #BAE6FD; }
.btn-delete:hover { background: #FEF2F2; color: #DC2626; border-color: #FECACA; }

.alert-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 16px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }


</style>

<div class="dashboard-container">
@if(session('success'))
<div class="alert-success">
<span>✨</span> {{ session('success') }}
</div>
@endif

<div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end;">
    <div>
        <h1 style="font-size: 32px; font-weight: 800; color: var(--primary); margin: 0;">School Directory</h1>
        <p style="color: var(--text-muted); margin-top: 4px;">Monitor and manage institutional records across the network.</p>
    </div>
    <a href="{{ route('admin.schools.create') }}" class="btn-add">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
        Add New School
    </a>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon stat-primary">🏫</div>
        <div class="stat-label">Total Schools</div>
        <div class="stat-value">{{ count($schools) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-gold">👥</div>
        <div class="stat-label">System Teachers</div>
        <div class="stat-value">{{ \App\Support\TeacherJsonStore::count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #EEF2FF; color: #4338CA;">📞</div>
        <div class="stat-label">Active Contacts</div>
        <div class="stat-value">{{ $schools->filter(fn($s) => $s->contact_email)->count() }}</div>
    </div>
</div>

<div class="table-card">
    <div class="card-header">
        <h3 class="card-title">All Schools</h3>
        <div style="display: flex; gap: 12px;">
            <!-- Potential Search/Filter placeholder -->
        </div>
    </div>
    
    <div class="table-responsive">
        @if(count($schools) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Institution</th>
                        <th>Code</th>
                        <th>Contact Person</th>
                        <th>Phone Number</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($schools as $school)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 16px;">
                                <div class="school-avatar">{{ strtoupper(substr($school->name, 0, 1)) }}</div>
                                <div>
                                    <div style="font-weight: 700; color: var(--text-main);">{{ $school->name }}</div>
                                    <div style="font-size: 12px; color: var(--text-muted);">{{ Str::limit($school->address, 30) }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge-code">{{ $school->code }}</span></td>
                        <td style="color: var(--text-main); font-weight: 500;">{{ $school->contact_person ?? '—' }}</td>
                        <td style="color: var(--text-muted);">{{ $school->contact_phone ?? '—' }}</td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                <a href="{{ route('admin.schools.edit', $school) }}" class="btn-action btn-edit" title="Edit">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.schools.destroy', $school) }}" method="POST" onsubmit="return confirm('Archive this school?');" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Delete">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="padding: 60px; text-align: center;">
                <div style="font-size: 48px; margin-bottom: 16px;">📁</div>
                <h4 style="color: var(--text-main); font-weight: 700;">No Schools Found</h4>
                <p style="color: var(--text-muted);">Your directory is currently empty.</p>
            </div>
        @endif
    </div>
</div>


</div>
@endsection
