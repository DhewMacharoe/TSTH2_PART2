<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Masuk - TSTH2</title>

    @include('partials.pwa-head')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700,800|inter:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-950 via-[#054439] to-[#02231d] flex flex-col items-center justify-center p-4 sm:p-6 antialiased">

    <div class="w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-6">
            <a href="{{ config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')) }}" class="inline-flex flex-col items-center gap-2.5 group">
                <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 flex items-center justify-center p-2.5 shadow-lg">
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo TSTH2" class="w-full h-full object-contain filter brightness-0 invert">
                </div>
                <div>
                    <span class="text-2xl font-extrabold text-white tracking-tight block">TSTH2</span>
                    <span class="text-xs font-medium text-white/70 block">Taman Sains Teknologi Herbal dan Hortikultura</span>
                </div>
            </a>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl border border-white/20 p-6 sm:p-8">
            <div class="mb-6">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-bold text-emerald-800 mb-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                    SSO Terpadu · TSTH2 Hub
                </span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight">Masuk ke Akun Anda</h1>
                <p class="text-gray-500 mt-1 text-sm">Gunakan <strong>email atau username</strong> untuk mengakses Warehouse, Logbook, Portal Web, dan Katalog.</p>
            </div>

            @if (session('status'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-2.5">
                    <span class="material-symbols-rounded text-emerald-600 text-lg">check_circle</span>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-start gap-2.5" role="alert">
                    <span class="material-symbols-rounded text-red-600 text-lg shrink-0 mt-0.5">error</span>
                    <div>
                        <p class="font-bold">Gagal Masuk</p>
                        <p class="text-xs text-red-700 mt-0.5">{{ $errors->first('login') ?: ($errors->first('email') ?: 'Email/username atau kata sandi tidak sesuai. Silakan periksa kembali.') }}</p>
                    </div>
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email atau Username -->
                <div>
                    <label for="login" class="block text-sm font-bold text-gray-700 mb-1.5">Email atau Username</label>
                    <div class="relative">
                        <span class="material-symbols-rounded absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" style="font-size: 20px;">person</span>
                        <input id="login" type="text" name="login" value="{{ old('login', old('email')) }}" required autofocus autocomplete="username"
                            class="w-full py-3 rounded-xl border border-gray-300 text-gray-900 font-medium bg-gray-50 focus:bg-white focus:outline-none focus:border-emerald-800 focus:ring-4 focus:ring-emerald-700/15 transition-all @if($errors->has('login') || $errors->has('email')) border-red-500 bg-red-50/40 @endif"
                            style="padding-left: 2.75rem; padding-right: 1rem;"
                            placeholder="Masukkan email atau username Anda">
                    </div>
                    @if($errors->has('login') || $errors->has('email'))
                        <p class="mt-1.5 text-xs text-red-600 font-semibold">{{ $errors->first('login') ?: $errors->first('email') }}</p>
                    @endif
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-bold text-gray-700">Kata Sandi</label>
                        @if (Route::has('password.permintaan'))
                            <a href="{{ route('password.permintaan') }}" class="text-xs font-bold text-emerald-800 hover:underline">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="material-symbols-rounded absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" style="font-size: 20px;">lock</span>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="w-full py-3 rounded-xl border border-gray-300 text-gray-900 font-medium bg-gray-50 focus:bg-white focus:outline-none focus:border-emerald-800 focus:ring-4 focus:ring-emerald-700/15 transition-all @error('password') border-red-500 bg-red-50/40 @enderror"
                            style="padding-left: 2.75rem; padding-right: 3rem;"
                            placeholder="Masukkan kata sandi">
                        <button type="button" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors" tabindex="-1">
                            <span class="material-symbols-rounded" id="pwd-eye" style="font-size:20px;">visibility</span>
                        </button>
                    </div>
                    <p id="capslock-warning" class="hidden mt-1.5 text-xs text-amber-700 font-semibold flex items-center gap-1">
                        <span class="material-symbols-rounded" style="font-size:15px;">warning</span>
                        Tombol Caps Lock sedang aktif
                    </p>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember -->
                <div class="flex items-center pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300" style="accent-color: #054439;">
                        <span class="text-sm font-medium text-gray-600">Tetap masuk di perangkat ini</span>
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit" id="loginSubmitBtn"
                    class="w-full py-3.5 px-4 text-white rounded-xl font-bold text-base shadow-lg transition-all hover:opacity-95 active:scale-[0.99] flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed"
                    style="background: linear-gradient(135deg, #054439, #02231d); box-shadow: 0 4px 14px rgba(5,68,57,0.28);">
                    <span class="material-symbols-rounded" id="loginBtnIcon" style="font-size: 20px;">login</span>
                    <span id="loginBtnText">Masuk</span>
                </button>
            </form>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')) }}" class="text-xs font-semibold text-white/75 hover:text-white transition-colors inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const eye = document.getElementById('pwd-eye');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                eye.textContent = 'visibility_off';
            } else {
                pwd.type = 'password';
                eye.textContent = 'visibility';
            }
        }

        const pwdInput = document.getElementById('password');
        const capsWarn = document.getElementById('capslock-warning');
        if (pwdInput && capsWarn) {
            const checkCaps = (e) => {
                if (e.getModifierState && e.getModifierState('CapsLock')) {
                    capsWarn.classList.remove('hidden');
                } else {
                    capsWarn.classList.add('hidden');
                }
            };
            pwdInput.addEventListener('keyup', checkCaps);
            pwdInput.addEventListener('keydown', checkCaps);
        }

        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function () {
                const btn = document.getElementById('loginSubmitBtn');
                const icon = document.getElementById('loginBtnIcon');
                const text = document.getElementById('loginBtnText');
                if (btn && text && icon) {
                    btn.disabled = true;
                    icon.textContent = 'progress_activity';
                    icon.classList.add('animate-spin');
                    text.textContent = 'Memproses...';
                }
            });
        }
    </script>
</body>
</html>
