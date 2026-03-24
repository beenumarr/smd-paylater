@extends('layouts.admin')

@section('title', 'Teacher Profile')

@section('content')
<div style="padding: 32px; max-width: 1000px; margin: 0 auto;">
    <div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <a href="{{ route('admin.teachers.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #6B7280; font-weight: 600; text-decoration: none; margin-bottom: 16px; font-size: 14px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Teachers
            </a>
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 72px; height: 72px; border-radius: 20px; background: #065F46; color: white; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 800; box-shadow: 0 10px 15px -3px rgba(6, 95, 70, 0.2);">
                    {{ strtoupper(substr($teacher->name, 0, 1)) }}
                </div>
                <div>
                    <h1 style="font-size: 32px; font-weight: 800; color: #111827; letter-spacing: -0.02em;">{{ $teacher->name }}</h1>
                    <p style="color: #6B7280; font-weight: 500;">{{ $teacher->school ? $teacher->school->name : 'Unassigned School' }}</p>
                </div>
            </div>
        </div>
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('admin.teachers.edit', $teacher->id) }}" style="display: flex; align-items: center; gap: 8px; background: white; color: #111827; border: 1px solid #E5E7EB; padding: 12px 20px; border-radius: 10px; font-weight: 700; text-decoration: none;">
                Edit Profile
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
        <div style="grid-column: span 2; display: flex; flex-direction: column; gap: 24px;">
            <!-- Personal Info -->
            <div style="background: white; border-radius: 16px; border: 1px solid #E5E7EB; padding: 32px;">
                <h3 style="font-weight: 800; color: #111827; margin-bottom: 24px; font-size: 18px; display: flex; align-items: center; gap: 10px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#065F46" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Profile Details
                </h3>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px;">
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Staff Identification</label>
                        <p style="font-weight: 700; color: #111827; font-size: 16px;">{{ $teacher->staff_id }}</p>
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Email Address</label>
                        <p style="font-weight: 700; color: #111827; font-size: 16px;">{{ $teacher->email }}</p>
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Contact Number</label>
                        <p style="font-weight: 700; color: #111827; font-size: 16px;">{{ $teacher->phone_number ?? 'Not Provided' }}</p>
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px;">Assigned School</label>
                        <p style="font-weight: 700; color: #111827; font-size: 16px;">{{ $teacher->school->name ?? '—' }}</p>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div style="background: white; border-radius: 16px; border: 1px solid #E5E7EB; padding: 32px;">
                <h3 style="font-weight: 800; color: #111827; margin-bottom: 16px; font-size: 18px;">Additional Notes</h3>
                <p style="color: #4B5563; line-height: 1.6;">{{ $teacher->notes ?? 'No additional notes provided for this teacher.' }}</p>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 24px;">
            <div style="background: #065F46; border-radius: 16px; padding: 24px; color: white;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span style="font-weight: 700; text-transform: uppercase; font-size: 11px; letter-spacing: 0.05em; opacity: 0.8;">Account Status</span>
                </div>
                <div style="font-size: 20px; font-weight: 800;">Active Account</div>
                <p style="font-size: 13px; opacity: 0.7; margin-top: 8px;">Authorized for credit collections via salary deduction.</p>
            </div>

            <div style="background: white; border-radius: 16px; border: 1px solid #E5E7EB; padding: 24px;">
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; margin-bottom: 4px;">Created Date</label>
                    <p style="font-weight: 700; color: #111827;">{{ $teacher->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 700; color: #9CA3AF; text-transform: uppercase; margin-bottom: 4px;">Last Updated</label>
                    <p style="font-weight: 700; color: #111827;">{{ $teacher->updated_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
