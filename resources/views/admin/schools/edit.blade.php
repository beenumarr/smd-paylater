@extends('layouts.admin')

@section('title', 'Edit School')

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

.form-card { 
    background: white; 
    border-radius: 20px; 
    border: 1px solid var(--border-color); 
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
    max-width: 900px;
    margin: 0 auto;
    overflow: hidden;
}

.form-header { 
    padding: 32px; 
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); 
    color: white; 
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.form-body { padding: 40px; }

.section-title { 
    font-size: 14px; 
    text-transform: uppercase; 
    letter-spacing: 0.05em; 
    color: var(--primary); 
    font-weight: 700; 
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.section-title::after { content: &#39;&#39;; flex: 1; height: 1px; background: var(--border-color); }

.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px; }

.form-group { margin-bottom: 24px; }
.label { display: block; font-size: 14px; font-weight: 600; color: var(--text-main); margin-bottom: 8px; }
.input { 
    width: 100%; 
    padding: 12px 16px; 
    border: 1px solid var(--border-color); 
    border-radius: 10px; 
    font-size: 14px; 
    transition: all 0.2s; 
    color: var(--text-main);
}
.input:focus { outline: none; border-color: var(--primary); ring: 3px rgba(15, 61, 46, 0.1); }

.textarea { min-height: 100px; resize: vertical; }

.btn-update { background: var(--primary); color: white; padding: 14px 28px; border-radius: 12px; font-weight: 700; border: none; cursor: pointer; transition: all 0.3s; }
.btn-update:hover { background: #0a2d22; transform: translateY(-2px); }

.btn-cancel { color: var(--text-muted); font-weight: 600; text-decoration: none; padding: 14px 20px; }

.metadata-badge { background: #F1F5F9; color: var(--text-muted); padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }


</style>

<div class="dashboard-container">
<div style="max-width: 900px; margin: 0 auto 24px auto; display: flex; justify-content: space-between; align-items: center;">
<a href="{{ route('admin.schools.index') }}" style="color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 8px; font-weight: 600;">
<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
Back to Directory
</a>
<div style="display: flex; gap: 12px;">
<span class="metadata-badge">Created: {{ $school->created_at->format('M d, Y') }}</span>
<span class="metadata-badge">ID: #{{ $school->id }}</span>
</div>
</div>

<div class="form-card">
    <div class="form-header">
        <div>
            <h2 style="margin: 0; font-size: 24px; font-weight: 800;">Edit School Record</h2>
            <p style="margin: 8px 0 0 0; opacity: 0.8; font-size: 14px;">Updating details for: <strong>{{ $school->name }}</strong></p>
        </div>
        <div style="font-size: 32px;">✏️</div>
    </div>

    <div class="form-body">
        @if($errors->any())
            <div style="background: #FEF2F2; border-left: 4px solid #DC2626; padding: 16px; border-radius: 8px; margin-bottom: 32px; color: #991B1B;">
                <ul style="margin: 0; padding-left: 20px; font-size: 14px;">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.schools.update', $school) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="section-title">Institutional Identity</div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="label">School Name</label>
                    <input type="text" name="name" value="{{ old('name', $school->name) }}" class="input" required>
                </div>
                <div class="form-group">
                    <label class="label">School Code</label>
                    <input type="text" name="code" value="{{ old('code', $school->code) }}" class="input" required>
                </div>
            </div>

            <div class="form-group">
                <label class="label">Address</label>
                <textarea name="address" class="input textarea">{{ old('address', $school->address) }}</textarea>
            </div>

            <div class="section-title" style="margin-top: 40px;">Official Contact Details</div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="label">Contact Person</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $school->contact_person) }}" class="input">
                </div>
                <div class="form-group">
                    <label class="label">Contact Phone</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $school->contact_phone) }}" class="input">
                </div>
            </div>
            
            <div class="form-group">
                <label class="label">Contact Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $school->contact_email) }}" class="input">
            </div>

            <div class="section-title" style="margin-top: 40px;">Internal Records</div>
            <div class="form-group">
                <label class="label">Administrative Notes</label>
                <textarea name="notes" class="input textarea">{{ old('notes', $school->notes) }}</textarea>
            </div>

            <div style="margin-top: 48px; padding-top: 32px; border-top: 1px solid var(--border-color); display: flex; align-items: center; gap: 16px;">
                <button type="submit" class="btn-update">Save Changes</button>
                <a href="{{ route('admin.schools.index') }}" class="btn-cancel">Discard Updates</a>
            </div>
        </form>
    </div>
</div>


</div>
@endsection