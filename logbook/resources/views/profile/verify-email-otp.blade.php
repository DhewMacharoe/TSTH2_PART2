<x-app-layout>
    <style>
        .tsth-btn-green {
            background-color: #047857 !important;
            color: #ffffff !important;
        }
        .tsth-btn-green:hover {
            background-color: #065f46 !important;
            color: #ffffff !important;
        }
    </style>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-md mx-auto px-4">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Verifikasi Email Baru
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    Kode OTP telah dikirim ke email baru kamu:
                </p>

                <p class="text-sm font-semibold text-gray-800 mt-1">
                    {{ $email }}
                </p>

                @if (session('status'))
                    <p class="text-sm text-green-600 mt-3">
                        {{ session('status') }}
                    </p>
                @endif

                <form method="POST" action="{{ route('profile.email-otp.verify') }}" class="mt-6">
                    @csrf

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kode OTP
                    </label>

                    <input
                        type="text"
                        name="otp"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        required
                        autofocus
                        placeholder="Masukkan 6 digit OTP"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    @error('otp')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                    <button type="submit"
                        class="tsth-btn-green w-full mt-5 py-2.5 px-5 rounded-xl text-sm font-semibold transition shadow-sm cursor-pointer">
                        Verifikasi Email
                    </button>
                </form>

                <a href="{{ route('profile.edit') }}#email"
                    class="block text-center text-sm text-gray-500 mt-4 hover:text-gray-700">
                    Kembali ke Profil
                </a>
            </div>
        </div>
    </div>
</x-app-layout>