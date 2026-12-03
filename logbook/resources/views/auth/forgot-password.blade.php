<x-guest-layout>

    {{-- SESSION STATUS --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />


    {{-- JUDUL --}}
    <div class="mb-6 text-center">

        <div class="flex items-center justify-center mb-3">
            <div class="p-3 bg-emerald-50 rounded-full" style="background-color: #e9f5f2;">
                <svg class="w-7 h-7 text-[#054439]" style="color: #054439;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
        </div>

        <h2 class="text-xl font-bold text-gray-800">
            Lupa Password?
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Masukkan email Anda dan kami akan mengirimkan kode OTP untuk reset password.
        </p>

    </div>


    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        {{-- EMAIL --}}
        <div>

            <x-input-label
                for="email"
                value="Alamat Email"
                class="text-gray-900 dark:text-gray-900 font-semibold"
                style="color: #000000 !important;"
            />

            <x-text-input
                id="email"
                class="tsth-login-input block mt-2 w-full"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="Masukkan email terdaftar"
                required
                autofocus
            />

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2"
            />

        </div>


        {{-- TOMBOL KIRIM --}}
        <div class="mt-6">
            <button
                type="submit"
                class="tsth-btn-primary w-full px-5 py-2.5 text-sm font-semibold cursor-pointer"
            >
                Kirim Kode OTP
            </button>
        </div>


        {{-- KEMBALI KE LOGIN --}}
        <div class="mt-5 text-center">
            <a
                href="{{ route('login') }}"
                class="tsth-link text-sm font-medium"
            >
                &larr; Kembali ke halaman login
            </a>
        </div>

    </form>

</x-guest-layout>
