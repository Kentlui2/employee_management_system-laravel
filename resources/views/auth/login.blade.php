<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in — {{ config('app.name', 'Emplo') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: #f5f5f2;
            color: #1a1a18;
            -webkit-font-smoothing: antialiased;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Left panel ── */
        .login-left {
            background: #1a1a18;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px 48px;
            position: relative;
            overflow: hidden;
        }

        /* Subtle grid texture */
        .login-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        /* Accent circle */
        .login-left::after {
            content: '';
            position: absolute;
            bottom: -120px;
            right: -80px;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            border: 0.5px solid rgba(255,255,255,0.06);
            pointer-events: none;
        }

        .left-logo {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #fff;
            letter-spacing: -0.01em;
            position: relative;
            z-index: 1;
        }
        .left-logo span {
            display: block;
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            font-weight: 400;
            margin-top: 3px;
        }

        .left-body {
            position: relative;
            z-index: 1;
        }
        .left-headline {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 16px;
        }
        .left-headline em {
            font-style: italic;
            color: rgba(255,255,255,0.45);
        }
        .left-desc {
            font-size: 13px;
            color: rgba(255,255,255,0.4);
            line-height: 1.7;
            max-width: 300px;
        }

        .left-stats {
            display: flex;
            gap: 32px;
            position: relative;
            z-index: 1;
        }
        .left-stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: #fff;
        }
        .left-stat-label {
            font-size: 11px;
            color: rgba(255,255,255,0.35);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        /* ── Right panel ── */
        .login-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 48px;
            background: #f5f5f2;
        }

        .login-form-wrap {
            width: 100%;
            max-width: 360px;
        }

        .form-eyebrow {
            font-size: 11px;
            color: #b4b2a9;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: #1a1a18;
            margin-bottom: 6px;
        }
        .form-subtitle {
            font-size: 13px;
            color: #888780;
            margin-bottom: 32px;
            line-height: 1.5;
        }

        /* Session status */
        .session-status {
            background: #E1F5EE;
            border-left: 3px solid #1D9E75;
            border-radius: 0 8px 8px 0;
            padding: 10px 14px;
            font-size: 13px;
            color: #0F6E56;
            margin-bottom: 20px;
        }

        /* Fields */
        .field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 18px; }
        .field-label { font-size: 12px; font-weight: 500; color: #5F5E5A; letter-spacing: 0.03em; }
        .field-input {
            height: 42px;
            border-radius: 8px;
            border: 0.5px solid #d3d1c7;
            background: #fff;
            padding: 0 14px;
            font-size: 14px;
            color: #1a1a18;
            font-family: 'DM Sans', sans-serif;
            outline: none;
            width: 100%;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .field-input:hover  { border-color: #b4b2a9; }
        .field-input:focus  { border-color: #378ADD; box-shadow: 0 0 0 3px #E6F1FB; }
        .field-input.is-invalid { border-color: #E24B4A; box-shadow: 0 0 0 3px #FCEBEB; }
        .field-input::placeholder { color: #b4b2a9; }
        .field-error { font-size: 11px; color: #A32D2D; }

        /* Remember + forgot row */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .remember-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
            color: #888780;
            cursor: pointer;
        }
        .remember-label input[type="checkbox"] {
            width: 14px;
            height: 14px;
            accent-color: #185FA5;
            cursor: pointer;
            border-radius: 3px;
        }
        .forgot-link {
            font-size: 12px;
            color: #888780;
            text-decoration: none;
            transition: color 0.12s;
        }
        .forgot-link:hover { color: #185FA5; text-decoration: none; }

        /* Submit button */
        .btn-login {
            width: 100%;
            height: 42px;
            border-radius: 8px;
            border: none;
            background: #185FA5;
            color: #E6F1FB;
            font-size: 14px;
            font-weight: 500;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            transition: background 0.15s;
            letter-spacing: 0.01em;
        }
        .btn-login:hover { background: #0C447C; }
        .btn-login:active { transform: scale(0.99); }

        /* Footer note */
        .form-footer-note {
            margin-top: 24px;
            text-align: center;
            font-size: 11px;
            color: #b4b2a9;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .login-shell { grid-template-columns: 1fr; }
            .login-left  { display: none; }
            .login-right { padding: 40px 24px; background: #f5f5f2; }
        }
    </style>
</head>
<body>

<div class="login-shell">

    {{-- ── Left decorative panel ── --}}
    <div class="login-left">
        <div class="left-logo">
            Emplo
            <span>HR Management</span>
        </div>

        <div class="left-body">
            <div class="left-headline">
                Your team,<br>
                <em>all in one place.</em>
            </div>
            <p class="left-desc">
                A clean, minimal workspace for HR teams to manage employees, track attendance, and run payroll — without the clutter.
            </p>
        </div>

        <div class="left-stats">
            <div>
                <div class="left-stat-value">100%</div>
                <div class="left-stat-label">Web-based</div>
            </div>
            <div>
                <div class="left-stat-value">Fast</div>
                <div class="left-stat-label">& Lightweight</div>
            </div>
            <div>
                <div class="left-stat-value">Secure</div>
                <div class="left-stat-label">Role-based access</div>
            </div>
        </div>
    </div>

    {{-- ── Right form panel ── --}}
    <div class="login-right">
        <div class="login-form-wrap">

            <div class="form-eyebrow">Welcome back</div>
            <div class="form-title">Sign in</div>
            <div class="form-subtitle">Enter your credentials to access the dashboard.</div>

            {{-- Session status (e.g. password reset link sent) --}}
            @if (session('status'))
                <div class="session-status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="field">
                    <label for="email" class="field-label">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="field-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                        placeholder="you@company.com"
                        required
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
                
                {{-- Password --}}
                <div class="field">
                    <label for="password" class="field-label">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="field-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-meta">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" id="remember_me">
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">Sign in</button>

            </form>

            <div class="form-footer-note">
                {{ config('app.name', 'Emplo') }} &mdash; HR Management System
            </div>

        </div>
    </div>

</div>

</body>
</html>