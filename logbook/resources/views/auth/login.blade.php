<x-guest-layout>

    {{-- SESSION STATUS --}}
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    @if(session('info'))
        <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg text-sm flex items-start gap-2">
            <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>{{ session('info') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-start gap-2">
            <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div>{{ session('error') }}</div>
        </div>
    @endif


    {{-- JUDUL --}}
    <div class="mb-6 text-center">

        <h2 class="text-lg sm:text-xl font-bold tracking-tight text-gray-900">
            Masuk ke Akun
        </h2>

        <p class="mt-1 text-xs sm:text-sm text-gray-500">
            Silakan masuk untuk melanjutkan aktivitas kerja Anda
        </p>

    </div>


    <form method="POST" action="{{ route('login') }}" class="space-y-5">

        @csrf


        {{-- EMAIL ATAU USERNAME --}}
        <div class="tsth-field-group">

            <x-input-label
                for="login"
                value="Email atau Username"
                class="text-gray-900 dark:text-gray-900 font-semibold"
                style="color: #000000 !important;"
            />

            <div class="relative mt-2">
                <span class="tsth-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>

                <input
                    id="login"
                    class="tsth-login-input tsth-has-left-icon block w-full pl-11 pr-4"
                    type="text"
                    name="login"
                    value="{{ old('login', old('email')) }}"
                    placeholder="Masukkan email atau username Anda"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>

            <x-input-error
                :messages="$errors->get('login') ?: $errors->get('email')"
                class="mt-2"
            />

        </div>


        {{-- PASSWORD --}}
        <div class="tsth-field-group">

            <x-input-label
                for="password"
                value="Password"
                class="text-gray-900 dark:text-gray-900 font-semibold"
                style="color: #000000 !important;"
            />

            <div class="relative mt-2">
                <span class="tsth-input-icon pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>

                <input
                    id="password"
                    class="tsth-login-input tsth-has-left-icon tsth-has-right-icon block w-full pl-11 pr-11"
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
                    class="tsth-eye-btn absolute inset-y-0 right-0 flex items-center pr-3.5 focus:outline-none"
                    aria-label="Tampilkan atau sembunyikan password"
                    title="Tampilkan / Sembunyikan Password"
                >
                    <svg id="eyeIconShow" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg id="eyeIconHide" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2"
            />

        </div>


        {{-- REMEMBER ME & LUPA PASSWORD --}}
        <div class="flex items-center justify-between gap-3 pt-0.5">

            <label
                for="remember_me"
                class="inline-flex items-center cursor-pointer select-none"
            >

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="w-4 h-4 bg-white border border-gray-300 rounded text-[#054439] shadow-sm focus:ring-[#054439] focus:ring-offset-0"
                    style="accent-color: #054439;"
                >

                <span class="ms-2 text-sm text-gray-600">
                    Remember me
                </span>

            </label>

            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="tsth-link text-sm font-medium"
                >
                    Lupa password?
                </a>

            @endif

        </div>


        {{-- TOMBOL MASUK --}}
        <div class="pt-1">

            <button
                type="submit"
                class="tsth-btn-primary w-full inline-flex items-center justify-center gap-2 px-5 py-3 text-sm sm:text-base font-semibold tracking-wide cursor-pointer"
            >
                <span>Masuk</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>

        </div>

    </form>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const showIcon = document.getElementById('eyeIconShow');
            const hideIcon = document.getElementById('eyeIconHide');

            if (!passwordInput) return;

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';

            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', isPassword);
                hideIcon.classList.toggle('hidden', !isPassword);
            }
        }
    </script>

</x-guest-layout>