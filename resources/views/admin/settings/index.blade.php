@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')

<style>
/* Dashboard-aligned Styles */
.btn-primary {
background: #065F46;
color: white;
padding: 12px 24px;
border-radius: 8px;
text-decoration: none;
transition: all 0.3s;
border: none;
cursor: pointer;
font-weight: 600;
font-size: 14px;
display: inline-flex;
align-items: center;
gap: 8px;
}
.btn-primary:hover { background: #054D38; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(6, 95, 70, 0.2); }

.btn-secondary {
background: #F3F4F6;
color: #374151;
padding: 12px 24px;
border-radius: 8px;
text-decoration: none;
font-weight: 600;
font-size: 14px;
transition: all 0.3s;
}
.btn-secondary:hover { background: #E5E7EB; }

.content-wrapper { padding: 32px; max-width: 1100px; margin: 0 auto; }

.form-section-card {
background: white;
border-radius: 12px;
padding: 24px;
box-shadow: 0 1px 3px rgba(0,0,0,0.1);
margin-bottom: 24px;
border: 1px solid #E5E7EB;
}

.form-label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px; }

.form-input {
width: 100%;
padding: 12px 16px;
border: 1px solid #D1D5DB;
border-radius: 8px;
font-size: 14px;
transition: border-color 0.2s;
box-sizing: border-box;
background: #FFFFFF;
}
.form-input:focus { outline: none; border-color: #065F46; box-shadow: 0 0 0 3px rgba(6, 95, 70, 0.1); }

.section-icon {
width: 36px;
height: 36px;
background: #065F46;
color: white;
border-radius: 10px;
display: flex;
align-items: center;
justify-content: center;
font-size: 18px;
flex-shrink: 0;
box-shadow: 0 4px 6px -1px rgba(6, 95, 70, 0.2);
}

.alert-success {
background: #ECFDF5;
border-left: 4px solid #10B981;
color: #065F46;
padding: 16px;
border-radius: 8px;
margin-bottom: 24px;
font-weight: 500;
display: flex;
align-items: center;
gap: 12px;
}

.info-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
gap: 16px;
}

.system-info-box {
padding: 16px;
background: #F9FAFB;
border: 1px solid #E5E7EB;
border-radius: 8px;
transition: all 0.2s;
}
.system-info-box:hover { background: #F3F4F6; }

.tip-box {
background: #EFF6FF;
border-radius: 12px;
padding: 20px;
margin-top: 32px;
border: 1px solid #DBEAFE;
display: flex;
gap: 12px;
}

</style>

<div class="content-wrapper">
<!-- Header -->
<div style="margin-bottom: 32px; display: flex; justify-content: space-between; align-items: center;">
<div>
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
<div class="section-icon">
<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
</div>
<h1 style="font-size: 28px; font-weight: 800; color: #111827; margin: 0; letter-spacing: -0.5px;">System Settings</h1>
</div>
<p style="color: #6B7280; margin: 0; padding-left: 48px; font-size: 15px;">Configure your application preferences and environment.</p>
</div>
</div>

<script>
    // Logo preview for file input
    function previewLogo(event) {
        const input = event.target;
        const preview = document.getElementById('logo-preview');
        if (!input.files || !input.files[0]) {
            preview.style.display = 'none';
            preview.src = '';
            return;
        }

        const file = input.files[0];
        if (!file.type.startsWith('image/')) return;

        const url = URL.createObjectURL(file);
        preview.src = url;
        preview.style.display = 'block';
    }
</script>
@if(session('success'))
    <div class="alert-success">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
        {{ session('success') }}
    </div>
@endif
@if($errors->any())
    <div style="background:#FEF2F2; border-left:4px solid #EF4444; color:#991B1B; padding:16px; border-radius:8px; margin-bottom:24px;">
        <div style="font-weight:700; margin-bottom:8px;">Please fix these errors:</div>
        <ul style="margin:0; padding-left:18px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- General Settings Card -->
    <div class="form-section-card">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
            <div class="section-icon" style="background: rgba(6, 95, 70, 0.1); color: #065F46; box-shadow: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            </div>
            <h2 style="font-size: 18px; font-weight: 700; color: #111827; margin: 0;">General Configuration</h2>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <div class="form-group">
                <label class="form-label">Application Name</label>
                <input type="text" name="app_name" class="form-input" placeholder="e.g., SMD PAYLATER" value="{{ old('app_name', $settings['app_name'] ?? ($appSettings['app_name'] ?? 'SMD PAYLATER')) }}" />
                <p style="margin-top: 6px; font-size: 12px; color: #6B7280;">Displayed in browser tabs and emails.</p>
            </div>

            <div class="form-group">
                <label class="form-label">Currency Symbol</label>
                <input type="text" name="currency_symbol" class="form-input" placeholder="₦" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? ($appSettings['currency_symbol'] ?? '₦')) }}" />
                <p style="margin-top: 6px; font-size: 12px; color: #6B7280;">Symbol used for all financial records.</p>
            </div>
        </div>
    </div>

    <!-- Appearance & Branding Card -->
    <div class="form-section-card">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
            <div class="section-icon" style="background: rgba(6, 95, 70, 0.1); color: #065F46; box-shadow: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"></rect></svg>
            </div>
            <h2 style="font-size: 18px; font-weight: 700; color: #111827; margin: 0;">Appearance & Branding</h2>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start;">
            <div>
                <label class="form-label">Current Logo</label>
                <div style="display:flex; gap:12px; align-items:center;">
                    @if(!empty($settings['logo_path'] ?? $appSettings['logo_path'] ?? null))
                        <img src="{{ asset('storage/' . ($settings['logo_path'] ?? $appSettings['logo_path'])) }}" alt="logo" style="height:64px; border-radius:8px; border:1px solid #E5E7EB; background: white;" />
                    @else
                        <div style="height:64px; width:64px; display:flex; align-items:center; justify-content:center; background:#F3F4F6; border-radius:8px; border:1px dashed #E5E7EB; color:#6B7280;">No logo</div>
                    @endif

                    <div style="flex:1;">
                        <label class="form-label" style="margin-bottom:6px;">Upload New Logo</label>
                        <input type="file" name="logo" accept="image/*" class="form-input" onchange="previewLogo(event)" />
                        <p style="margin-top:6px; font-size:12px; color:#6B7280;">Recommended: PNG or SVG. Max 2MB.</p>
                        <div style="margin-top:10px; display:flex; gap:12px; align-items:center;">
                            <img id="logo-preview" src="" alt="Preview" style="display:none; height:64px; border-radius:8px; border:1px solid #E5E7EB; background:white;" />
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <label class="form-label">Site Tagline</label>
                <input type="text" name="tagline" class="form-input" placeholder="Short site tagline" value="{{ old('tagline', $settings['tagline'] ?? ($appSettings['tagline'] ?? '')) }}" />
                <p style="margin-top:6px; font-size:12px; color:#6B7280;">Displayed in header or marketing snippets.</p>

                <div style="height:12px;"></div>

                <label class="form-label">Footer Text</label>
                <input type="text" name="footer_text" class="form-input" placeholder="© Company 2026" value="{{ old('footer_text', $settings['footer_text'] ?? ($appSettings['footer_text'] ?? '')) }}" />

                <div style="height:12px;"></div>

                <label class="form-label">Primary Color</label>
                <input type="color" name="primary_color" class="form-input" value="{{ old('primary_color', $settings['primary_color'] ?? ($appSettings['primary_color'] ?? '#065F46')) }}" style="height:44px; padding:6px;" />
                <p style="margin-top:6px; font-size:12px; color:#6B7280;">Adjust the primary accent color used across the admin UI.</p>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px; margin-top:20px;">
            <div>
                <label class="form-label">Timezone</label>
                <select name="timezone" class="form-input">
                    @php($tz = old('timezone', $settings['timezone'] ?? ($appSettings['timezone'] ?? config('app.timezone'))))
                    <option value="Africa/Lagos" @selected($tz === 'Africa/Lagos')>Africa/Lagos</option>
                    <option value="UTC" @selected($tz === 'UTC')>UTC</option>
                    <option value="Europe/London" @selected($tz === 'Europe/London')>Europe/London</option>
                    <option value="America/New_York" @selected($tz === 'America/New_York')>America/New_York</option>
                    <option value="Asia/Kolkata" @selected($tz === 'Asia/Kolkata')>Asia/Kolkata</option>
                </select>
            </div>

            <div>
                <label class="form-label">Default Language</label>
                <select name="locale" class="form-input">
                    @php($loc = old('locale', $settings['locale'] ?? ($appSettings['locale'] ?? config('app.locale'))))
                    <option value="en" @selected($loc === 'en')>EN</option>
                    <option value="fr" @selected($loc === 'fr')>FR</option>
                    <option value="es" @selected($loc === 'es')>ES</option>
                </select>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:24px; margin-top:20px;">
            <div>
                <label class="form-label">Support Email</label>
                <input type="email" name="support_email" class="form-input" placeholder="support@example.com" value="{{ old('support_email', $settings['support_email'] ?? ($appSettings['support_email'] ?? (config('mail.from.address') ?? ''))) }}" />
            </div>
            <div>
                <label class="form-label">Support Phone</label>
                <input type="text" name="support_phone" class="form-input" placeholder="e.g., +2348012345678" value="{{ old('support_phone', $settings['support_phone'] ?? ($appSettings['support_phone'] ?? '')) }}" />
            </div>
        </div>
    </div>

    <!-- System Information Card -->
    <div class="form-section-card">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
            <div class="section-icon" style="background: rgba(6, 95, 70, 0.1); color: #065F46; box-shadow: none;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
            </div>
            <h2 style="font-size: 18px; font-weight: 700; color: #111827; margin: 0;">Environment Details</h2>
        </div>

        <div class="info-grid">
            <div class="system-info-box">
                <div style="font-size: 11px; color: #6B7280; margin-bottom: 4px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">PHP Version</div>
                <div style="font-size: 16px; font-weight: 700; color: #111827;">{{ phpversion() }}</div>
            </div>
            <div class="system-info-box">
                <div style="font-size: 11px; color: #6B7280; margin-bottom: 4px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Environment</div>
                <div style="font-size: 16px; font-weight: 700; color: #065F46;">{{ strtoupper(config('app.env')) }}</div>
            </div>
            <div class="system-info-box">
                <div style="font-size: 11px; color: #6B7280; margin-bottom: 4px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">Database</div>
                <div style="font-size: 16px; font-weight: 700; color: #111827;">{{ config('database.default') }}</div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div style="margin-top: 32px; display: flex; gap: 16px; justify-content: flex-end; align-items: center;">
        <a href="{{ route('admin.dashboard') }}" style="color: #6B7280; font-weight: 600; text-decoration: none; font-size: 14px;">Discard Changes</a>
        <button type="submit" class="btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            Save Settings
        </button>
    </div>
</form>

<!-- Help Tip -->
<div class="tip-box">
    <div style="color: #1E40AF; flex-shrink: 0;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
    </div>
    <p style="color: #1E40AF; font-size: 14px; margin: 0; line-height: 1.5;">
        <strong>Pro Tip:</strong> Ensure your environment is set to 'PRODUCTION' for live sites to enable performance optimizations and security hardening.
    </p>
</div>


</div>

@endsection
