@extends('layouts.admin')

@section('title', 'Edit Profile - SMD PAYLATER')

@section('content')
<style>
    .form-wrapper { max-width: 1000px; margin: 0 auto; padding: 40px 20px; }
    
    /* Header Style - Matching Create Page Design */
    .view-header { background: #065F46; border-radius: 16px; padding: 32px; color: white; margin-bottom: 32px; box-shadow: 0 10px 15px -3px rgba(6, 95, 70, 0.1); display: flex; align-items: center; justify-content: space-between; }
    
    /* Profile Summary Card */
    .profile-summary { background: white; border-radius: 20px; border: 1px solid #E5E7EB; padding: 24px; margin-bottom: 24px; display: flex; align-items: center; gap: 20px; }
    .avatar-circle { width: 64px; height: 64px; background: #D1FAE5; color: #065F46; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 900; }
    
    /* Card Logic */
    .modern-card { background: white; border-radius: 20px; border: 1px solid #E5E7EB; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; }
    .form-section { padding: 32px; border-bottom: 1px solid #F3F4F6; }
    .form-section:last-child { border-bottom: none; }
    
    .section-head { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
    .section-icon { width: 40px; height: 40px; background: #D1FAE5; color: #065F46; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
    .section-title { font-size: 18px; font-weight: 800; color: #111827; margin: 0; }
    
    /* Form Elements */
    .input-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .full-width { grid-column: span 2; }
    
    .input-group { display: flex; flex-direction: column; gap: 8px; }
    .input-label { font-size: 13px; font-weight: 700; color: #4B5563; }
    .required { color: #EF4444; margin-left: 2px; }
    
    .form-control { width: 100%; padding: 14px 16px; border: 1.5px solid #E5E7EB; border-radius: 12px; font-size: 15px; background: #F9FAFB; transition: all 0.2s; outline: none; color: #111827; }
    .form-control:focus { border-color: #065F46; background: white; box-shadow: 0 0 0 4px rgba(6, 95, 70, 0.08); }
    .form-control.is-invalid { border-color: #EF4444; background: #FFF5F5; }
    .form-control:disabled { background: #F3F4F6; color: #6B7280; cursor: not-allowed; border-style: dashed; }
    
    /* Buttons */
    .actions-bar { padding: 24px 32px; background: #F9FAFB; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #E5E7EB; }
    .btn-save { background: #065F46; color: white; padding: 16px 32px; border-radius: 12px; font-weight: 800; border: none; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; }
    .btn-save:hover { background: #044d39; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(6, 95, 70, 0.2); }
    .btn-back { background: white; color: #4B5563; padding: 16px 32px; border-radius: 12px; font-weight: 700; text-decoration: none; border: 1px solid #E5E7EB; transition: all 0.2s; }
</style>

<div class="form-wrapper">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.teachers.index') }}" style="color: #6B7280; text-decoration: none; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 6px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back to Directory
        </a>
    </div>

    <div class="view-header">
        <div>
            <h1 style="font-size: 28px; font-weight: 900; letter-spacing: -0.03em;">✏️ Edit Teacher Profile</h1>
            <p style="opacity: 0.9; font-weight: 500; margin-top: 4px;">Update personal details and system assignments for this educator.</p>
        </div>
        <div style="padding: 12px; background: rgba(255,255,255,0.1); border-radius: 14px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </div>
    </div>

    <div class="profile-summary">
        <div class="avatar-circle">
            {{ strtoupper(substr($teacher->name, 0, 1)) }}
        </div>
        <div>
            <h3 style="font-size: 18px; font-weight: 800; color: #111827; margin: 0;">{{ $teacher->name }}</h3>
            <p style="font-size: 13px; color: #6B7280; font-weight: 600; margin-top: 2px;">
                Staff ID: <span style="color: #065F46;">{{ $teacher->staff_id }}</span> • Joined {{ $teacher->created_at->format('M d, Y') }}
            </p>
        </div>
    </div>

    <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modern-card">
            <!-- Section 1: Identity Info -->
            <div class="form-section">
                <div class="section-head">
                    <div class="section-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <h2 class="section-title">Teacher Identity</h2>
                </div>

                <div class="input-grid">
                    <div class="input-group full-width">
                        <label class="input-label">Full Legal Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $teacher->name) }}" required placeholder="e.g. John Doe">
                        @error('name') <span style="color:#EF4444; font-size:12px; font-weight:600;">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-group">
                        <label class="input-label">System Staff ID (Read-only)</label>
                        <input type="text" class="form-control" value="{{ $teacher->staff_id }}" disabled>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Mobile Contact</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $teacher->phone_number) }}" placeholder="+234 ...">
                    </div>
                </div>
            </div>

            <!-- Section 2: Professional Details -->
            <div class="form-section" style="background: #FAFBFC;">
                <div class="section-head">
                    <div class="section-icon" style="background: #E0F2FE; color: #0369A1;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <h2 class="section-title">Assignment & Access</h2>
                </div>

                <div class="input-grid">
                    <div class="input-group">
                        <label class="input-label">Professional Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $teacher->email) }}" required>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Current School <span class="required">*</span></label>
                        <select name="school_id" class="form-control @error('school_id') is-invalid @enderror" required>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ old('school_id', $teacher->school_id) == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group full-width">
                        <label class="input-label">Administrative Notes</label>
                        <textarea name="notes" rows="4" class="form-control" placeholder="Update notes regarding teacher status or eligibility...">{{ old('notes', $teacher->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="actions-bar">
                <a href="{{ route('admin.teachers.index') }}" class="btn-back">Discard Changes</a>
                <button type="submit" class="btn-save">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    Save Teacher Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
