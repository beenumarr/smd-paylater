@extends('layouts.admin')

@section('title', 'Register Teacher - SMD PAYLATER')

@section('content')
<style>
    .form-wrapper { max-width: 1000px; margin: 0 auto; padding: 40px 20px; }
    
    /* Header Style */
    .view-header { background: #065F46; border-radius: 16px; padding: 32px; color: white; margin-bottom: 32px; box-shadow: 0 10px 15px -3px rgba(6, 95, 70, 0.1); display: flex; align-items: center; justify-content: space-between; }
    
    /* Card Logic */
    .modern-card { background: white; border-radius: 20px; border: 1px solid #E5E7EB; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; }
    .form-section { padding: 32px; border-bottom: 1px solid #F3F4F6; }
    .form-section:last-child { border-bottom: none; }
    
    .section-head { display: flex; align-items: center; gap: 12px; margin-bottom: 24px; }
    .section-icon { width: 40px; height: 40px; background: #ECFDF5; color: #065F46; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
    .section-title { font-size: 18px; font-weight: 800; color: #111827; margin: 0; }
    
    /* Form Elements */
    .input-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .full-width { grid-column: span 2; }
    
    .input-group { display: flex; flex-direction: column; gap: 8px; }
    .input-label { font-size: 13px; font-weight: 700; color: #4B5563; }
    .required { color: #EF4444; margin-left: 2px; }
    
    .form-control { width: 100%; padding: 14px 16px; border: 1.5px solid #E5E7EB; border-radius: 12px; font-size: 15px; background: #F9FAFB; transition: all 0.2s; outline: none; }
    .form-control:focus { border-color: #065F46; background: white; box-shadow: 0 0 0 4px rgba(6, 95, 70, 0.08); }
    .form-control.is-invalid { border-color: #EF4444; background: #FFF5F5; }
    
    /* Buttons */
    .actions-bar { padding: 24px 32px; background: #F9FAFB; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid #E5E7EB; }
    .btn-save { background: #065F46; color: white; padding: 16px 32px; border-radius: 12px; font-weight: 800; border: none; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 8px; }
    .btn-save:hover { background: #054D38; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(6, 95, 70, 0.2); }
    .btn-back { background: white; color: #4B5563; padding: 16px 32px; border-radius: 12px; font-weight: 700; text-decoration: none; border: 1px solid #E5E7EB; transition: all 0.2s; }
</style>

<div class="form-wrapper">
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.teachers.index') }}" style="color: #6B7280; text-decoration: none; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 6px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back to Teachers
        </a>
    </div>

    <div class="view-header">
        <div>
            <h1 style="font-size: 28px; font-weight: 900; letter-spacing: -0.03em;">New Teacher Account</h1>
            <p style="opacity: 0.8; font-weight: 500; margin-top: 4px;">Initialize a new educator profile for salary deduction services.</p>
        </div>
        <div style="padding: 12px; background: rgba(255,255,255,0.1); border-radius: 14px;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="16" y1="11" x2="22" y2="11"/></svg>
        </div>
    </div>

    <form action="{{ route('admin.teachers.store') }}" method="POST">
        @csrf
        <div class="modern-card">
            <!-- Section 1: Personal Profile -->
            <div class="form-section">
                <div class="section-head">
                    <div class="section-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <h2 class="section-title">Personal Identity</h2>
                </div>

                <div class="input-grid">
                    <div class="input-group full-width">
                        <label class="input-label">Legal Full Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="As it appears on payroll" required>
                        @error('name') <span style="color:#EF4444; font-size:12px; font-weight:600;">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-group">
                        <label class="input-label">Staff Identification ID <span class="required">*</span></label>
                        <input type="text" name="staff_id" class="form-control @error('staff_id') is-invalid @enderror" value="{{ old('staff_id') }}" placeholder="ID Number" required>
                        @error('staff_id') <span style="color:#EF4444; font-size:12px; font-weight:600;">{{ $message }}</span> @enderror
                    </div>

                    <div class="input-group">
                        <label class="input-label">Mobile Contact</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" placeholder="+234...">
                    </div>
                </div>
            </div>

            <!-- Section 2: Work Assignment -->
            <div class="form-section" style="background: #FAFBFC;">
                <div class="section-head">
                    <div class="section-icon" style="background: #E0F2FE; color: #0369A1;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </div>
                    <h2 class="section-title">Professional Placement</h2>
                </div>

                <div class="input-grid">
                    <div class="input-group">
                        <label class="input-label">Work Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@school.com" required>
                    </div>

                    <div class="input-group">
                        <label class="input-label">Assigned School <span class="required">*</span></label>
                        <select name="school_id" class="form-control @error('school_id') is-invalid @enderror" required>
                            <option value="">Select institution</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ old('school_id') == $school->id ? 'selected' : '' }}>{{ $school->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group full-width">
                        <label class="input-label">Administrative Remarks (Internal)</label>
                        <textarea name="notes" rows="4" class="form-control" placeholder="Optional notes for payroll reference...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="actions-bar">
                <a href="{{ route('admin.teachers.index') }}" class="btn-back">Discard</a>
                <button type="submit" class="btn-save">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    Create Account
                </button>
            </div>
        </div>
    </form>
</div>
@endsection