<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Warehouse &amp; Lab - TSTH2</title>

    @include('partials.pwa-head')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|outfit:600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.responsive-scale')

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            overflow-x: hidden;
        }
        .tsth-guest-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            background:
                radial-gradient(circle at top left, rgba(5, 68, 57, 0.11), transparent 42%),
                radial-gradient(circle at bottom right, rgba(192, 158, 92, 0.14), transparent 44%),
                #eef3f2;
        }
        .tsth-auth-card {
            width: 100%;
            max-width: 424px;
            background-color: #ffffff;
            padding: 1.75rem 1.5rem;
            border-radius: 1.25rem;
            border: 1px solid rgba(5, 68, 57, 0.10);
            box-shadow: 0 20px 45px -16px rgba(5, 68, 57, 0.16), 0 4px 12px -2px rgba(15, 23, 42, 0.05);
        }
        @media (min-width: 640px) {
            .tsth-guest-bg {
                padding: 2.5rem 1.5rem;
            }
            .tsth-auth-card {
                padding: 2rem 2.125rem;
            }
        }
        .tsth-brand-badge {
            width: 60px;
            height: 60px;
            border-radius: 1rem;
            overflow: hidden;
            margin: 0 auto;
            background: linear-gradient(135deg, #054439 0%, #0a6354 100%);
            box-shadow: 0 10px 22px -8px rgba(5, 68, 57, 0.42);
        }
        .tsth-brand-badge img {
            width: 100%;
            height: 100%;
            display: block;
        }
        .tsth-brand-title {
            font-family: 'Outfit', 'Figtree', sans-serif;
            margin-top: 0.875rem;
            margin-bottom: 0;
            font-size: 1.375rem;
            line-height: 1.25;
            font-weight: 700;
            color: #111827;
        }
        .tsth-brand-subtitle {
            margin-top: 0.35rem;
            margin-bottom: 0;
            font-size: 0.875rem;
            color: #6b7280;
        }
        .tsth-divider {
            border-top: 1px solid #f1f5f9;
        }
        .tsth-login-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .tsth-row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .tsth-remember-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
        }
        .tsth-input-wrap {
            position: relative;
            margin-top: 0.45rem;
            width: 100%;
        }
        .tsth-login-input {
            width: 100% !important;
            box-sizing: border-box !important;
            background-color: #ebf5f1 !important;
            border: 1.5px solid #7db5a5 !important;
            color: #111827 !important;
            border-radius: 0.75rem !important;
            padding: 0.68rem 1rem !important;
            font-size: 0.9rem !important;
            line-height: 1.4 !important;
            box-shadow: 0 1px 2px rgba(5, 68, 57, 0.06) !important;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .tsth-login-input.tsth-has-left-icon {
            padding-left: 2.65rem !important;
        }
        .tsth-login-input.tsth-has-right-icon {
            padding-right: 2.75rem !important;
        }
        .tsth-login-input::placeholder {
            color: #5b746d !important;
            opacity: 1 !important;
        }
        .tsth-login-input:hover {
            border-color: #085d4e !important;
            background-color: #e3f1eb !important;
            box-shadow: 0 0 0 3px rgba(5, 68, 57, 0.10) !important;
        }
        .tsth-login-input:focus {
            background-color: #f6fbf9 !important;
            border-color: #054439 !important;
            box-shadow: 0 0 0 4px rgba(5, 68, 57, 0.16) !important;
            outline: none !important;
        }
        input.tsth-login-input:-webkit-autofill,
        input.tsth-login-input:-webkit-autofill:hover {
            -webkit-box-shadow: 0 0 0 1000px #ebf5f1 inset !important;
            -webkit-text-fill-color: #111827 !important;
            caret-color: #111827 !important;
        }
        input.tsth-login-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #f6fbf9 inset, 0 0 0 4px rgba(5, 68, 57, 0.16) !important;
            -webkit-text-fill-color: #111827 !important;
            caret-color: #111827 !important;
        }
        .tsth-input-icon {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            align-items: center;
            padding-left: 0.85rem;
            pointer-events: none;
            color: #4f736a;
            transition: color 0.2s ease;
        }
        .tsth-input-icon svg,
        .tsth-eye-btn svg {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
        }
        .tsth-eye-btn svg.hidden {
            display: none !important;
        }
        .tsth-field-group:hover .tsth-input-icon,
        .tsth-field-group:focus-within .tsth-input-icon {
            color: #054439;
        }
        .tsth-link {
            color: #054439;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .tsth-link:hover {
            color: #0a6354;
            text-decoration: underline;
        }
        .tsth-eye-btn {
            position: absolute;
            top: 0;
            bottom: 0;
            right: 0;
            display: flex;
            align-items: center;
            padding-right: 0.85rem;
            background: transparent;
            border: none;
            cursor: pointer;
            color: #526b66;
            transition: color 0.2s ease;
        }
        .tsth-eye-btn:hover {
            color: #054439;
        }
        .tsth-btn-primary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            border: none;
            background: linear-gradient(135deg, #054439 0%, #085d4e 100%);
            color: #ffffff;
            font-size: 0.9375rem;
            font-weight: 600;
            border-radius: 0.75rem;
            cursor: pointer;
            box-shadow: 0 8px 18px -6px rgba(5, 68, 57, 0.45);
            transition: background 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease;
        }
        .tsth-btn-primary svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }
        .tsth-btn-primary:hover {
            background: linear-gradient(135deg, #04382f 0%, #064b3f 100%);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -6px rgba(5, 68, 57, 0.5);
        }
        .tsth-btn-primary:active {
            transform: translateY(0);
        }
        .tsth-btn-primary:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px rgba(5, 68, 57, 0.24);
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased">

    <div class="tsth-guest-bg">
        {{-- CARD UTAMA --}}
        <div class="tsth-auth-card">

            {{-- IDENTITAS SISTEM --}}
            <div class="text-center mb-5">
                <a href="{{ \App\Services\TsthUrl::pengunjung('/') }}" class="inline-flex flex-col items-center group" style="text-decoration:none;">
                    <div class="tsth-brand-badge flex items-center justify-center transition-transform duration-200 group-hover:scale-105" style="padding: 0;">
                        <img
                            src="{{ asset('assets/logo.png') }}"
                            alt="Logo TSTH2 Hub"
                            class="w-full h-full object-cover"
                            style="width: 100%; height: 100%; object-fit: cover; object-position: center 53%; transform: scale(1.20);"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                        >
                        <span class="text-3xl hidden" aria-hidden="true">📦</span>
                    </div>

                    <h1 class="tsth-brand-title text-xl sm:text-[22px] font-bold tracking-tight text-gray-900">
                        Sistem Warehouse &amp; Lab
                    </h1>
                    <p class="tsth-brand-subtitle text-xs sm:text-sm text-gray-500">
                        Manajemen Inventaris &amp; Permintaan Terintegrasi
                    </p>
                </a>
            </div>

            <div class="tsth-divider mb-5"></div>

            {{-- ALERTS --}}
            @if (session('status'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('info'))
                <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg text-sm flex items-start gap-2">
                    <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-start gap-2">
                    <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            {{-- JUDUL --}}
            <div class="mb-5 text-center">
                <h2 class="text-lg sm:text-xl font-bold tracking-tight text-gray-900">
                    Masuk ke Akun
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-gray-500">
                    Silakan masuk untuk melanjutkan aktivitas gudang Anda
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="tsth-login-form space-y-4">
                @csrf

                {{-- EMAIL ATAU USERNAME --}}
                <div class="tsth-field-group">
                    <label for="login" class="block text-sm font-semibold text-gray-900" style="color: #000000 !important;">
                        Email atau Username
                    </label>
                    <div class="tsth-input-wrap">
                        <span class="tsth-input-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <input
                            id="login"
                            class="tsth-login-input tsth-has-left-icon block w-full"
                            type="text"
                            name="login"
                            value="{{ old('login', old('email')) }}"
                            placeholder="Masukkan email atau username Anda"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                    @if ($errors->has('login') || $errors->has('email'))
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $errors->first('login') ?: $errors->first('email') }}</p>
                    @endif
                </div>

                {{-- PASSWORD --}}
                <div class="tsth-field-group">
                    <label for="password" class="block text-sm font-semibold text-gray-900" style="color: #000000 !important;">
                        Password
                    </label>
                    <div class="tsth-input-wrap">
                        <span class="tsth-input-icon">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input
                            id="password"
                            class="tsth-login-input tsth-has-left-icon tsth-has-right-icon block w-full"
                            type="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            required
                            autocomplete="current-password"
                        >
                        <button
                            type="button"
                            id="togglePasswordBtn"
                            onclick="togglePasswordVisibility()"
                            class="tsth-eye-btn focus:outline-none"
                            aria-label="Tampilkan atau sembunyikan password"
                            title="Tampilkan / Sembunyikan Password"
                        >
                            <svg id="eyeIconShow" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eyeIconHide" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- REMEMBER ME & LUPA PASSWORD --}}
                <div class="tsth-row-between pt-1">
                    <label for="remember_me" class="tsth-remember-label">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 bg-white border border-gray-300 rounded text-[#054439] shadow-sm focus:ring-[#054439] focus:ring-offset-0"
                            style="accent-color: #054439;"
                        >
                        <span class="text-sm text-gray-600">Remember me</span>
                    </label>

                    @if (Route::has('password.permintaan'))
                        <a href="{{ route('password.permintaan') }}" class="tsth-link text-sm font-medium">Lupa password?</a>
                    @elseif (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="tsth-link text-sm font-medium">Lupa password?</a>
                    @endif
                </div>

                {{-- TOMBOL MASUK --}}
                <div class="pt-1.5">
                    <button type="submit" class="tsth-btn-primary">
                        <span>Masuk</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>

            <div class="tsth-divider mt-5 mb-3.5"></div>

            {{-- FOOTER --}}
            <div class="text-center space-y-1.5">
                <p class="text-xs text-gray-400">
                    © {{ date('Y') }} Sistem Warehouse &amp; Lab &bull; TSTH2 Hub
                </p>
                <a href="{{ \App\Services\TsthUrl::pengunjung('/') }}" class="tsth-link text-xs font-medium inline-flex items-center gap-1">
                    <span>&larr; Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const showIcon = document.getElementById('eyeIconShow');
            const hideIcon = document.getElementById('eyeIconHide');

            if (!passwordInput) return;

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';

            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', !isPassword);
                hideIcon.classList.toggle('hidden', isPassword);
            }
        }
    </script>
</body>
</html>
