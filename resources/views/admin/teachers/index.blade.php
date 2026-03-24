@extends('layouts.admin')

@section('title', 'Teachers Management')

@section('content')
<div style="padding: 32px; max-width: 1400px; margin: 0 auto;">
    <!-- Page Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px;">
        <div>
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                <div style="padding: 10px; background: #ECFDF5; color: #065F46; border-radius: 12px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h1 style="font-size: 28px; font-weight: 800; color: #111827; letter-spacing: -0.02em;">Teachers</h1>
            </div>
            <p style="color: #6B7280; font-size: 15px;">Manage all registered teachers and their school assignments</p>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('admin.teachers.import.form') }}" style="display: flex; align-items: center; gap: 8px; background: #F59E0B; color: white; padding: 12px 20px; border-radius: 10px; font-weight: 700; text-decoration: none; transition: all 0.2s; box-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Import CSV
            </a>
            <a href="{{ route('admin.teachers.create') }}" style="display: flex; align-items: center; gap: 8px; background: #065F46; color: white; padding: 12px 20px; border-radius: 10px; font-weight: 700; text-decoration: none; transition: all 0.2s; box-shadow: 0 2px 4px rgba(6, 95, 70, 0.2);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Teacher
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div style="background: #ECFDF5; border: 1px solid #10B981; color: #065F46; padding: 16px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span style="font-weight: 600;">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Teachers List Card -->
    <div style="background: white; border-radius: 16px; border: 1px solid #E5E7EB; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); overflow: hidden;">
        <div style="padding: 24px; border-bottom: 1px solid #F3F4F6; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-weight: 700; color: #111827;">Teachers List <span style="margin-left: 8px; padding: 2px 10px; background: #F3F4F6; color: #6B7280; border-radius: 20px; font-size: 12px;">{{ $teachers->total() }} Total</span></h3>
            
            <form action="{{ route('admin.teachers.index') }}" method="GET" style="position: relative; width: 300px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or staff ID..." style="width: 100%; padding: 10px 16px 10px 40px; background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 14px; outline: none; transition: border-color 0.2s;">
                <svg style="position: absolute; left: 14px; top: 12px; color: #9CA3AF;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #F9FAFB; border-bottom: 1px solid #E5E7EB;">
                        <th style="padding: 16px 24px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">Name & Email</th>
                        <th style="padding: 16px 24px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">Staff ID</th>
                        <th style="padding: 16px 24px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">Contact</th>
                        <th style="padding: 16px 24px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em;">School</th>
                        <th style="padding: 16px 24px; font-size: 12px; font-weight: 700; color: #6B7280; text-transform: uppercase; letter-spacing: 0.05em; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody style="background: white;">
                    @forelse($teachers as $t)
                        <tr style="border-bottom: 1px solid #F3F4F6; transition: background 0.2s;" onmouseover="this.style.background='#F9FAFB'" onmouseout="this.style.background='white'">
                            <td style="padding: 16px 24px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #ECFDF5; color: #065F46; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                        {{ strtoupper(substr($t->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: #111827; font-size: 14px;">{{ $t->name }}</div>
                                        <div style="color: #6B7280; font-size: 12px;">{{ $t->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 16px 24px;">
                                <span style="font-family: monospace; background: #F3F4F6; padding: 4px 8px; border-radius: 6px; font-weight: 600; color: #374151; font-size: 13px;">{{ $t->staff_id }}</span>
                            </td>
                            <td style="padding: 16px 24px; font-size: 14px; color: #4B5563; font-weight: 500;">
                                <a href="tel:{{ $t->phone }}" style="display: flex; align-items: center; gap: 6px; text-decoration: none; color: #0F3D2E; font-weight: 600; transition: all 0.2s;">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    {{ $t->phone ?? '—' }}
                                </a>
                            </td>
                            <td style="padding: 16px 24px;">
                                <span style="padding: 4px 12px; background: #EFF6FF; color: #1D4ED8; border-radius: 20px; font-size: 12px; font-weight: 700; border: 1px solid #DBEAFE;">
                                    {{ $t->school ? $t->school->name : 'No Assignment' }}
                                </span>
                            </td>
                            <td style="padding: 16px 24px; text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    <a href="{{ route('admin.teachers.show', $t->id) }}" style="padding: 8px; color: #3B82F6; background: #EFF6FF; border-radius: 8px; transition: all 0.2s;" title="View Profile">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    <a href="{{ route('admin.teachers.edit', $t->id) }}" style="padding: 8px; color: #F59E0B; background: #FFFBEB; border-radius: 8px; transition: all 0.2s;" title="Edit">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.teachers.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Delete teacher profile? This cannot be undone.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" style="padding: 8px; color: #EF4444; background: #FEF2F2; border-radius: 8px; border: none; cursor: pointer; transition: all 0.2s;" title="Delete">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 80px 24px; text-align: center;">
                                <div style="color: #9CA3AF; margin-bottom: 16px;">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto; opacity: 0.5;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </div>
                                <h4 style="font-weight: 700; color: #374151; font-size: 18px;">No Teachers Found</h4>
                                <p style="color: #6B7280; font-size: 14px; margin-top: 8px;">Try adjusting your search or create a new teacher.</p>
                                <a href="{{ route('admin.teachers.create') }}" style="display: inline-block; margin-top: 24px; color: #065F46; font-weight: 700; text-decoration: none;">+ Add your first teacher</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($teachers->hasPages())
            <div style="padding: 24px; background: #F9FAFB; border-top: 1px solid #E5E7EB;">
                {{ $teachers->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
