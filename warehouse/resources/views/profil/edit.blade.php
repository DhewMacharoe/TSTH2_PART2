@extends('layouts.dasbor')

@section('title', 'Pengaturan Profil - TSTH2 Hub')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Pengaturan Profil</h1>
            <p class="text-sm sm:text-base text-gray-500 font-medium mt-1">Foto profil &amp; informasi akun tersinkronisasi di seluruh ekosistem TSTH2 Hub.</p>
        </div>
        <a href="{{ route('sso.jump', ['portal' => 'logbook', 'target' => '/profile/edit']) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-bold transition-colors shrink-0">
            <span class="material-symbols-rounded text-base">badge</span>
            <span>Kelola Biodata Lengkap (Logbook Hub)</span>
        </a>
    </div>

    @if(session('status') === 'profil-updated' || session('status') === 'password-updated')
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center gap-3 text-sm font-semibold shadow-sm animate-fade-in">
            <span class="material-symbols-rounded text-emerald-600 text-lg">check_circle</span>
            <span>Profil berhasil diperbarui.</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Update Profile Info Card -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-xl font-bold">
                        <span class="material-symbols-rounded text-xl">person</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 leading-tight">Informasi Akun</h2>
                        <p class="text-xs text-gray-400">Data identitas pengguna sistem</p>
                    </div>
                </div>

                <form method="post" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('patch')

                    <!-- Foto Profil Tersinkronisasi -->
                    <div class="flex items-center gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <div class="w-16 h-16 rounded-full overflow-hidden bg-gradient-to-br from-primary-800 to-primary-950 flex items-center justify-center text-white font-extrabold text-xl shadow-sm shrink-0 border-2 border-white">
                            @if($user->profile_photo_url)
                                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->display_name }}" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span style="display:none;" class="w-full h-full items-center justify-center">{{ $user->display_initial }}</span>
                            @else
                                <span>{{ $user->display_initial }}</span>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Foto Profil Akun</label>
                            <input type="file" name="profile_photo" accept="image/png,image/jpeg,image/webp" class="block w-full text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer">
                            @if($user->profile_photo)
                                <label class="inline-flex items-center gap-1.5 mt-2 text-xs text-red-600 font-semibold cursor-pointer">
                                    <input type="checkbox" name="remove_profile_photo" value="1" class="rounded border-gray-300 text-red-600">
                                    <span>Hapus foto profil saat ini</span>
                                </label>
                            @endif
                            @error('profile_photo')
                                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    @if($user->username)
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Username</label>
                        <input type="text" disabled class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 text-sm font-mono font-semibold cursor-not-allowed" value="{{ $user->username }}">
                    </div>
                    @endif
                    
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-transparent text-sm font-medium transition" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Alamat Email</label>
                        <input type="email" name="email" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-primary focus:border-transparent text-sm font-medium transition" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Peran / Role</label>
                        <input type="text" disabled class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 text-sm font-semibold capitalize cursor-not-allowed" value="{{ str_replace('_', ' ', $user->role) }}">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-primary hover:bg-primary-light text-white rounded-xl text-sm font-bold shadow-sm transition-all">
                            Simpan Informasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Update Password Card -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                    <div class="w-10 h-10 rounded-xl bg-accent/15 text-accent-dark flex items-center justify-center text-xl font-bold">
                        <span class="material-symbols-rounded text-xl">lock</span>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 leading-tight">Ubah Kata Sandi</h2>
                        <p class="text-xs text-gray-400">Pastikan akun menggunakan sandi yang kuat</p>
                    </div>
                </div>

                <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('put')
                    
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Sandi Saat Ini</label>
                        <input type="password" name="current_password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-accent focus:border-transparent text-sm transition" required>
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Sandi Baru</label>
                        <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-accent focus:border-transparent text-sm transition" required>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">Konfirmasi Sandi Baru</label>
                        <input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-accent focus:border-transparent text-sm transition" required>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-accent hover:bg-accent-dark text-white rounded-xl text-sm font-bold shadow-sm transition-all">
                            Perbarui Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
