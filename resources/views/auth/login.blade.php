<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="{{ $appSettings['primary_color'] ?? '#065F46' }}">
<title>{{ $appSettings['app_name'] ?? config('app.name', 'SMD PAYLATER') }} - Admin Login</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
/* Shared Dashboard Design Tokens */
:root {
--primary: {{ $appSettings['primary_color'] ?? '#065F46' }};
--primary-hover: {{ $appSettings['primary_color'] ?? '#054D38' }};
--bg-gray: #F3F4F6;
--text-main: #111827;
--text-muted: #6B7280;
--border-color: #E5E7EB;
--white: #ffffff;
--accent: #10B981;
}

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background-color: var(--bg-gray);
        color: var(--text-main);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        background-image: radial-gradient(circle at top right, rgba(6, 95, 70, 0.05), transparent),
                          radial-gradient(circle at bottom left, rgba(6, 95, 70, 0.05), transparent);
    }

    .login-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        max-width: 1050px;
        width: 100%;
        border: 1px solid var(--border-color);
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.98) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    /* Restructured Brand Side with Image */
    .login-brand-side {
        background: linear-gradient(to bottom right, rgba(6, 95, 70, 0.92), rgba(5, 77, 56, 0.95)), 
                    url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&q=80&w=1000');
        background-size: cover;
        background-position: center;
        padding: 5rem 4rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: var(--white);
        position: relative;
    }

    .brand-logo-container {
        width: 64px;
        height: 64px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 2rem;
    }

    .brand-content {
        z-index: 2;
    }

    .brand-headline {
        font-size: 3rem;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 1.5rem;
        letter-spacing: -0.04em;
        text-transform: uppercase;
    }

    .brand-headline span {
        color: var(--accent);
    }

    .brand-description {
        font-size: 1.1rem;
        color: #D1FAE5;
        line-height: 1.7;
        font-weight: 400;
        max-width: 400px;
    }

    .brand-footer {
        font-size: 0.875rem;
        color: rgba(255, 255, 255, 0.6);
        margin-top: auto;
    }

    /* Clean Form Area */
    .login-form-side {
        padding: 5rem;
        background: var(--white);
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-header { margin-bottom: 3rem; }
    .form-title { font-size: 1.875rem; font-weight: 800; color: var(--text-main); letter-spacing: -0.02em; }
    .form-subtitle { font-size: 1rem; color: var(--text-muted); margin-top: 0.75rem; }

    .form-group { margin-bottom: 1.75rem; }
    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #4B5563;
        margin-bottom: 0.625rem;
    }

    .input-wrapper {
        position: relative;
    }

    .form-input {
        width: 100%;
        padding: 0.875rem 1.25rem;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        background-color: #F9FAFB;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        background-color: var(--white);
        transform: translateY(-1px);
    }

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 0.625rem;
        font-size: 0.875rem;
        color: #4B5563;
        cursor: pointer;
        font-weight: 500;
    }

    .remember-me input {
        accent-color: var(--primary);
        width: 18px;
        height: 18px;
        border-radius: 4px;
    }

    .btn-login {
        width: 100%;
        padding: 1rem;
        background: var(--primary);
        color: var(--white);
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn-login::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(rgba(255,255,255,0.1), transparent);
        opacity: 0;
        transition: opacity 0.3s;
        z-index: -1;
    }

    .btn-login:hover {
        background: var(--primary-hover);
        box-shadow: 0 10px 20px -5px rgba(6, 95, 70, 0.4);
        transform: translateY(-2px);
    }

    .btn-login:hover::before {
        opacity: 1;
    }

    .btn-login:active {
        transform: translateY(0);
        box-shadow: 0 5px 10px -3px rgba(6, 95, 70, 0.3);
    }

    .forgot-link {
        font-size: 0.875rem;
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s;
    }

    .forgot-link:hover { color: var(--accent); }

    /* Status Alerts */
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        font-size: 0.95rem;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        border: 1px solid transparent;
    }
    .alert-danger { background-color: #FEF2F2; border-color: #FEE2E2; color: #B91C1C; }
    .alert-success { background-color: #ECFDF5; border-color: #D1FAE5; color: #065F46; }

    @media (max-width: 1024px) {
        .login-card { grid-template-columns: 1fr; max-width: 500px; }
        .login-brand-side { display: none; }
        .login-form-side { padding: 3rem 2rem; }
    }

    .offline-badge {
        position: fixed;
        top: 24px;
        left: 50%;
        transform: translateX(-50%);
        background: #EF4444;
        color: white;
        padding: 10px 24px;
        border-radius: 100px;
        font-size: 0.875rem;
        font-weight: 700;
        z-index: 1000;
        display: none;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }
    .offline-badge.show { display: block; }
</style>


</head>
<body>
<div id="offlineIndicator" class="offline-badge">Network connection lost. Please check your internet.</div>

<div class="login-card">
    <!-- Brand Side with Background Photo -->
    <div class="login-brand-side">
        <div class="brand-content">
            <div class="brand-logo-container">
                @if(!empty($appSettings['logo_path']))
                    <img src="{{ asset('storage/' . $appSettings['logo_path']) }}" alt="Logo" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover;">
                @else
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                    </svg>
                @endif
            </div>
            
            <h1 class="brand-headline">{{ $appSettings['app_name'] ?? config('app.name', 'SMD PAYLATER') }}</h1>
            <p class="brand-description">
                {{ $appSettings['tagline'] ?? 'Empowering education through flexible payment solutions. Manage your institutional finances with precision and ease.' }}
            </p>
        </div>
        
        <div class="brand-footer">
            {{ $appSettings['footer_text'] ?? ('© ' . date('Y') . ' ' . ($appSettings['app_name'] ?? 'SMD Paylater') . '. All rights reserved.') }}
        </div>
    </div>

    <!-- Clean Form Side -->
    <div class="login-form-side">
        <div class="form-header">
            <h2 class="form-title">Administrator Login</h2>
            <p class="form-subtitle">Welcome back! Please enter your details.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <svg width="20" height="20" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                <ul style="list-style: none;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="login">Email or Username</label>
                <div class="input-wrapper">
                    <input type="text" id="login" name="login" class="form-input" placeholder="name@company.com or username" required autofocus value="{{ old('login') }}">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
            </div>

            <div class="remember-forgot">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span>Keep me signed in</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                @endif
            </div>

            <button type="submit" class="btn-login">
                <span>Login to Dashboard</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </form>
    </div>
</div>

<script>
    function updateOnlineStatus() {
        const el = document.getElementById('offlineIndicator');
        if (el) navigator.onLine ? el.classList.remove('show') : el.classList.add('show');
    }
    window.addEventListener('online', updateOnlineStatus);
    window.addEventListener('offline', updateOnlineStatus);
    updateOnlineStatus();

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }
</script>


</body>
</html>
