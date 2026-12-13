@extends('layouts.dasbor')

@section('title', 'Master Satuan Barang - TSTH2')

@section('content')
    {{-- Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('gudang') }}" class="inline-flex items-center text-sm font-semibold text-gray-500 hover:text-primary transition-colors">
                    <span class="material-symbols-rounded text-lg mr-1">arrow_back</span>
                    Inventory Gudang
                </a>
                <span class="text-gray-300">/</span>
                <span class="text-sm font-bold text-gray-700">Master Satuan</span>
            </div>
            @if(auth()->user()->isPicGudang())
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 mb-1.5">
                    <span class="material-symbols-rounded text-sm">warehouse</span>
                    Departemen General Affair (GA)
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Master Satuan — Gudang GA</h1>
                <p class="text-gray-500 font-medium text-sm mt-0.5">Kelola satuan dan rumus konversi barang operasional, pupuk, bibit, dan kebutuhan umum</p>
            @elseif(auth()->user()->isPicLab())
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-800 border border-purple-200 mb-1.5">
                    <span class="material-symbols-rounded text-sm">science</span>
                    Departemen Riset dan Inovasi (RdI)
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Master Satuan — Lab RdI</h1>
                <p class="text-gray-500 font-medium text-sm mt-0.5">Kelola satuan dan rumus konversi reagen, bahan kimia, botani, dan instrumen laboratorium</p>
            @else
                <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-bold bg-primary/10 text-primary border border-primary/20 mb-1.5">
                    <span class="material-symbols-rounded text-sm">domain</span>
                    Sistem Warehouse Terpadu
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Master Satuan & Konversi</h1>
                <p class="text-gray-500 font-medium text-sm mt-0.5">Kelola satuan peruntukan Warehouse Gudang (GA) dan Warehouse Laboratorium (RdI)</p>
            @endif
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('gudang') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 rounded-xl font-bold text-sm shadow-sm transition-colors">
                <span class="material-symbols-rounded text-lg">inventory_2</span>
                Lihat Stok Barang
            </a>
        </div>
    </div>

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="mb-5 flex items-center gap-3 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl font-semibold shadow-sm" id="flash-success">
            <span class="material-symbols-rounded text-xl text-emerald-600">check_circle</span>
            <span class="text-sm">{{ session('success') }}</span>
            <button class="ml-auto text-emerald-400 hover:text-emerald-600 inline-flex items-center" onclick="this.closest('#flash-success').remove()">
                <span class="material-symbols-rounded text-base">close</span>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 flex items-center gap-3 px-5 py-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl font-semibold shadow-sm" id="flash-error">
            <span class="material-symbols-rounded text-xl text-red-600">error</span>
            <span class="text-sm">{{ session('error') }}</span>
            <button class="ml-auto text-red-400 hover:text-red-600 inline-flex items-center" onclick="this.closest('#flash-error').remove()">
                <span class="material-symbols-rounded text-base">close</span>
            </button>
        </div>
    @endif

    {{-- Overview Stats --}}
    <div class="mb-5 p-3.5 rounded-xl bg-blue-50/70 border border-blue-200/80 text-xs text-blue-900 flex items-start gap-2.5">
        <span class="material-symbols-rounded text-blue-600 text-lg shrink-0 mt-0.5">help</span>
        <div>
            <span class="font-bold">Panduan Singkat:</span>
            <span class="text-blue-800"><strong>Daftar Satuan</strong> adalah unit ukuran barang (contoh: Karung, Kilogram, Botol, Liter). <strong>Aturan Konversi</strong> dipakai agar sistem otomatis menghitung kesetaraan stok (contoh: <em>1 Karung = 50 Kilogram</em>).</span>
        </div>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @if(auth()->user()->isPicGudang())
            <div class="bg-white p-5 rounded-xl border border-primary ring-1 ring-primary bg-primary/[0.02] shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Satuan Gudang GA</span>
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">straighten</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalSatuanLapangan ?? 0) }}
                </div>
                <p class="text-xs text-amber-700 font-semibold mt-1">{{ $totalKategoriLapangan ?? 0 }} Kategori aktif</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori Barang</span>
                    <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">category</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalKategoriLapangan ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">Kategori barang Gudang</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Aturan Konversi GA</span>
                    <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">sync_alt</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalKonversiLapangan ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">Rumus konversi terdaftar</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Departemen</span>
                    <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">domain</span>
                    </span>
                </div>
                <div class="text-lg font-bold text-gray-900 tracking-tight">
                    General Affair
                </div>
                <p class="text-xs text-gray-400 mt-1">1 PIC terdedikasi</p>
            </div>

        @elseif(auth()->user()->isPicLab())
            <div class="bg-white p-5 rounded-xl border border-primary ring-1 ring-primary bg-primary/[0.02] shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Satuan Lab RdI</span>
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">straighten</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalSatuanLab ?? 0) }}
                </div>
                <p class="text-xs text-purple-700 font-semibold mt-1">{{ $totalKategoriLab ?? 0 }} Kategori aktif</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori Lab</span>
                    <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">category</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalKategoriLab ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">Kategori barang Lab</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Aturan Konversi Lab</span>
                    <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">sync_alt</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalKonversiLab ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">Rumus konversi terdaftar</p>
            </div>

            <div class="bg-white p-5 rounded-xl border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Departemen</span>
                    <span class="w-8 h-8 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">biotech</span>
                    </span>
                </div>
                <div class="text-lg font-bold text-gray-900 tracking-tight">
                    Riset & Inovasi
                </div>
                <p class="text-xs text-gray-400 mt-1">1 PIC terdedikasi</p>
            </div>

        @else
            {{-- Web Admin Stats --}}
            <a href="{{ route('satuan.index', ['jenis' => 'all']) }}" 
               class="bg-white p-5 rounded-xl border transition-all duration-150 cursor-pointer group {{ ($selectedJenis ?? 'all') === 'all' ? 'border-primary ring-1 ring-primary bg-primary/[0.02] shadow-sm' : 'border-gray-200 hover:border-gray-300 hover:shadow-sm' }}"
               title="Tampilkan semua satuan">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Semua Satuan</span>
                    <span class="w-8 h-8 rounded-lg {{ ($selectedJenis ?? 'all') === 'all' ? 'bg-primary/10 text-primary' : 'bg-gray-100 text-gray-500 group-hover:text-gray-700' }} flex items-center justify-center transition-colors">
                        <span class="material-symbols-rounded text-lg">straighten</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalSatuan ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ ($totalKategoriLapangan ?? 0) + ($totalKategoriLab ?? 0) }} Kategori</p>
            </a>

            <a href="{{ route('satuan.index', ['jenis' => 'lapangan']) }}" 
               class="bg-white p-5 rounded-xl border transition-all duration-150 cursor-pointer group {{ ($selectedJenis ?? 'all') === 'lapangan' ? 'border-primary ring-1 ring-primary bg-primary/[0.02] shadow-sm' : 'border-gray-200 hover:border-gray-300 hover:shadow-sm' }}"
               title="Filter satuan Gudang GA">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Satuan Gudang (GA)</span>
                    <span class="w-8 h-8 rounded-lg {{ ($selectedJenis ?? 'all') === 'lapangan' ? 'bg-primary/10 text-primary' : 'bg-gray-100 text-gray-500 group-hover:text-gray-700' }} flex items-center justify-center transition-colors">
                        <span class="material-symbols-rounded text-lg">warehouse</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalSatuanLapangan ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ $totalKategoriLapangan ?? 0 }} Kategori GA</p>
            </a>

            <a href="{{ route('satuan.index', ['jenis' => 'lab']) }}" 
               class="bg-white p-5 rounded-xl border transition-all duration-150 cursor-pointer group {{ ($selectedJenis ?? 'all') === 'lab' ? 'border-primary ring-1 ring-primary bg-primary/[0.02] shadow-sm' : 'border-gray-200 hover:border-gray-300 hover:shadow-sm' }}"
               title="Filter satuan Lab RdI">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Satuan Lab (RdI)</span>
                    <span class="w-8 h-8 rounded-lg {{ ($selectedJenis ?? 'all') === 'lab' ? 'bg-primary/10 text-primary' : 'bg-gray-100 text-gray-500 group-hover:text-gray-700' }} flex items-center justify-center transition-colors">
                        <span class="material-symbols-rounded text-lg">science</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalSatuanLab ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ $totalKategoriLab ?? 0 }} Kategori RdI</p>
            </a>

            <a href="#section-konversi" 
               class="bg-white p-5 rounded-xl border border-gray-200 hover:border-gray-300 hover:shadow-sm transition-all duration-150 cursor-pointer group"
               title="Lihat aturan konversi satuan">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Aturan Konversi</span>
                    <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-500 group-hover:text-gray-700 flex items-center justify-center transition-colors">
                        <span class="material-symbols-rounded text-lg">sync_alt</span>
                    </span>
                </div>
                <div class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ number_format($totalKonversi ?? 0) }}
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ $totalKonversiLapangan ?? 0 }} GA / {{ $totalKonversiLab ?? 0 }} Lab</p>
            </a>
        @endif
    </div>

    {{-- Tabs Switcher Utama: Daftar Satuan vs Aturan Konversi --}}
    <div x-data="{ mainTab: '{{ session('active_tab', 'satuan') }}' }">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 p-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex p-1 bg-gray-100 rounded-lg border border-gray-200/80">
                <button type="button" @click="mainTab = 'satuan'"
                    :class="mainTab === 'satuan' ? 'bg-white text-gray-900 shadow-sm font-bold' : 'text-gray-600 hover:text-gray-900 font-semibold'"
                    class="px-3.5 py-1.5 rounded-md text-xs transition-colors inline-flex items-center gap-1.5">
                    <span class="material-symbols-rounded text-base text-primary">straighten</span>
                    <span>1. Daftar Satuan</span>
                </button>
                <button type="button" @click="mainTab = 'konversi'"
                    :class="mainTab === 'konversi' ? 'bg-white text-gray-900 shadow-sm font-bold' : 'text-gray-600 hover:text-gray-900 font-semibold'"
                    class="px-3.5 py-1.5 rounded-md text-xs transition-colors inline-flex items-center gap-1.5">
                    <span class="material-symbols-rounded text-base text-primary">sync_alt</span>
                    <span>2. Aturan Konversi ({{ $konversis->count() }})</span>
                </button>
            </div>

            @if(!auth()->user()->isPicGudang() && !auth()->user()->isPicLab())
            <div class="inline-flex p-1 bg-gray-100 rounded-lg border border-gray-200/80">
                <a href="{{ route('satuan.index', ['jenis' => 'all']) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-semibold transition-colors {{ ($selectedJenis ?? 'all') === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Semua ({{ $totalSatuan }})
                </a>
                <a href="{{ route('satuan.index', ['jenis' => 'lapangan']) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-semibold transition-colors {{ ($selectedJenis ?? 'all') === 'lapangan' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Gudang GA ({{ $totalSatuanLapangan }})
                </a>
                <a href="{{ route('satuan.index', ['jenis' => 'lab']) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-semibold transition-colors {{ ($selectedJenis ?? 'all') === 'lab' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Lab RdI ({{ $totalSatuanLab }})
                </a>
            </div>
            @endif
        </div>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <button type="button" onclick="document.getElementById('modalTambahKategori').classList.remove('hidden')" class="px-3.5 py-1.5 bg-primary hover:bg-primary-light text-white rounded-lg text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 shrink-0">
                <span class="material-symbols-rounded text-base">create_new_folder</span>
                <span>+ Tambah Kategori</span>
            </button>
            <div x-show="mainTab === 'satuan'" class="relative min-w-[200px] flex-1 sm:flex-initial">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <span class="material-symbols-rounded text-base">search</span>
                </span>
                <input type="text" id="quickSearchInput" placeholder="Cari satuan / kategori..."
                       class="w-full pl-9 pr-3 py-1.5 bg-white border border-gray-200 rounded-lg text-xs font-medium focus:ring-1 focus:ring-primary focus:border-primary text-gray-800 placeholder-gray-400 transition-colors">
            </div>
        </div>
    </div>

    {{-- TAB 1: DAFTAR SATUAN --}}
    <div x-show="mainTab === 'satuan'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT COLUMN: Form Tambah Satuan --}}
        <div class="lg:col-span-1 space-y-6">

            {{-- Card Form 1: Tambah Satuan Baru --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50/70 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">add_circle</span>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Tambah Satuan Baru</h2>
                        <p class="text-xs text-gray-500">Pilih kategori lalu ketik nama satuannya</p>
                    </div>
                </div>

                <form action="{{ route('satuan.store') }}" method="POST" class="p-5 space-y-4">
                    @csrf


                    {{-- Kategori Barang (Dropdown jelas) --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1" for="kategori_satuan">
                            Kategori Barang <span class="text-red-500">*</span>
                        </label>
                        <select name="kategori" id="kategori_satuan"
                                class="w-full bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary p-2.5 font-medium text-sm transition-all cursor-pointer"
                                required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nama Satuan --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1" for="nama_satuan">
                            Nama Satuan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_satuan" id="nama_satuan"
                               placeholder="Contoh: Kilogram, Karung, Botol, Liter"
                               class="w-full bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary/20 focus:border-primary p-2.5 font-medium text-sm transition-all"
                               value="{{ old('nama_satuan') }}" required>
                        @error('nama_satuan')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-primary text-white rounded-xl font-bold hover:bg-primary-light transition-colors shadow-md shadow-primary/20 text-sm flex items-center justify-center gap-1.5">
                        <span class="material-symbols-rounded text-lg">add</span>
                        Simpan Satuan
                    </button>
                </form>
            </div>
        </div>

        {{-- RIGHT COLUMN: Data List --}}
        <div class="lg:col-span-2 space-y-6">

            @php
                // Pisahkan grup kategori menjadi Lapangan & Lab
                $groupedLapangan = $grouped->filter(function($items) {
                    return $items->first()?->jenis_barang === 'lapangan';
                });
                $groupedLab = $grouped->filter(function($items) {
                    return $items->first()?->jenis_barang === 'lab';
                });
            @endphp

            {{-- ═══ SECTION: BARANG LAPANGAN ═══ --}}
            @if(($selectedJenis === 'all' || $selectedJenis === 'lapangan') && $groupedLapangan->isNotEmpty())
                <div class="space-y-3 section-category-lapangan">
                    <div class="flex items-center justify-between pb-2.5 border-b border-gray-200">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-emerald-50 text-emerald-700 flex items-center justify-center">
                                <span class="material-symbols-rounded text-sm">agriculture</span>
                            </span>
                            <h3 class="text-sm font-bold text-gray-900">Satuan Barang Lapangan</h3>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-700">{{ $groupedLapangan->flatten()->count() }}</span>
                        </div>
                        <span class="text-xs text-gray-400">Pupuk, Bibit, Alat, dll</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        @foreach($groupedLapangan as $kategoriName => $items)
                            @php
                                $kategoriModelLapangan = ($kategoriLapanganModels ?? collect())->firstWhere('nama_kategori', $kategoriName);
                            @endphp
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:border-gray-300 transition-all category-card" data-category="{{ strtolower($kategoriName) }}">
                                <div class="px-3.5 py-2.5 bg-gray-50/80 border-b border-gray-100 flex items-center justify-between">
                                    <h4 class="font-bold text-gray-800 text-xs">{{ $kategoriName }}</h4>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[10px] font-semibold text-gray-500 bg-white border border-gray-200 px-2 py-0.5 rounded-full">{{ $items->count() }} satuan</span>
                                        @if($kategoriModelLapangan && strtolower(trim($kategoriName)) !== 'lainnya')
                                        <form action="{{ route('gudang.kategori.destroy', $kategoriModelLapangan->id) }}" method="POST"
                                              onsubmit="return konfirmasiHapusKategori(event, this, '{{ addslashes($kategoriName) }}', {{ $kategoriModelLapangan->barangs_count }})">
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="pindahkan_ke_lainnya" value="0">
                                            <button type="submit" title="Hapus Kategori"
                                                    class="w-5 h-5 flex items-center justify-center text-gray-300 hover:text-red-600 hover:bg-red-50 rounded transition-all">
                                                <span class="material-symbols-rounded text-xs">delete</span>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                <div class="p-3 flex flex-wrap gap-1.5">
                                    @foreach($items as $satuan)
                                        <div class="group flex items-center gap-1.5 px-2.5 py-1 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-lg transition-all satuan-chip" data-name="{{ strtolower($satuan->nama_satuan) }}">
                                            <div>
                                                <span class="font-bold text-xs text-gray-800 uppercase font-mono">{{ $satuan->nama_satuan }}</span>
                                                @if($satuan->creator)
                                                    <span class="block text-[9px] text-gray-400">oleh: {{ Str::limit($satuan->creator->name, 12) }}</span>
                                                @endif
                                            </div>
                                            <form action="{{ route('satuan.destroy', $satuan->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus satuan \'{{ $satuan->nama_satuan }}\' dari kategori {{ $kategoriName }}?');" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Hapus satuan ini"
                                                        class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-all">
                                                    <span class="material-symbols-rounded text-xs">close</span>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ═══ SECTION: BARANG LABORATORIUM ═══ --}}
            @if(($selectedJenis === 'all' || $selectedJenis === 'lab') && $groupedLab->isNotEmpty())
                <div class="space-y-3 section-category-lab {{ ($selectedJenis === 'all' && $groupedLapangan->isNotEmpty()) ? 'pt-4' : '' }}">
                    <div class="flex items-center justify-between pb-2.5 border-b border-gray-200">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-blue-50 text-blue-700 flex items-center justify-center">
                                <span class="material-symbols-rounded text-sm">science</span>
                            </span>
                            <h3 class="text-sm font-bold text-gray-900">Satuan Barang Laboratorium</h3>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-700">{{ $groupedLab->flatten()->count() }}</span>
                        </div>
                        <span class="text-xs text-gray-400">Kimia, Reagen, Alat Lab, dll</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        @foreach($groupedLab as $kategoriName => $items)
                            @php
                                $kategoriModelLab = ($kategoriLabModels ?? collect())->firstWhere('nama_kategori', $kategoriName);
                            @endphp
                            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:border-gray-300 transition-all category-card" data-category="{{ strtolower($kategoriName) }}">
                                <div class="px-3.5 py-2.5 bg-gray-50/80 border-b border-gray-100 flex items-center justify-between">
                                    <h4 class="font-bold text-gray-800 text-xs">{{ $kategoriName }}</h4>
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-[10px] font-semibold text-gray-500 bg-white border border-gray-200 px-2 py-0.5 rounded-full">{{ $items->count() }} satuan</span>
                                        @if($kategoriModelLab && strtolower(trim($kategoriName)) !== 'lainnya')
                                        <form action="{{ route('gudang.kategori.destroy', $kategoriModelLab->id) }}" method="POST"
                                              onsubmit="return konfirmasiHapusKategori(event, this, '{{ addslashes($kategoriName) }}', {{ $kategoriModelLab->barangs_count }})">
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="pindahkan_ke_lainnya" value="0">
                                            <button type="submit" title="Hapus Kategori"
                                                    class="w-5 h-5 flex items-center justify-center text-gray-300 hover:text-red-600 hover:bg-red-50 rounded transition-all">
                                                <span class="material-symbols-rounded text-xs">delete</span>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                <div class="p-3 flex flex-wrap gap-1.5">
                                    @foreach($items as $satuan)
                                        <div class="group flex items-center gap-1.5 px-2.5 py-1 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-lg transition-all satuan-chip" data-name="{{ strtolower($satuan->nama_satuan) }}">
                                            <div>
                                                <span class="font-bold text-xs text-gray-800 uppercase font-mono">{{ $satuan->nama_satuan }}</span>
                                                @if($satuan->creator)
                                                    <span class="block text-[9px] text-gray-400">oleh: {{ Str::limit($satuan->creator->name, 12) }}</span>
                                                @endif
                                            </div>
                                            <form action="{{ route('satuan.destroy', $satuan->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus satuan \'{{ $satuan->nama_satuan }}\' dari kategori {{ $kategoriName }}?');" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Hapus satuan ini"
                                                        class="w-5 h-5 flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 rounded transition-all">
                                                    <span class="material-symbols-rounded text-xs">close</span>
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Empty State if no satuan found --}}
            @if($satuans->isEmpty())
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                    <span class="material-symbols-rounded text-5xl text-gray-300 block mb-2">straighten</span>
                    <h4 class="font-bold text-gray-800 mb-1">Belum Ada Satuan</h4>
                    <p class="text-sm text-gray-500">Gunakan form di sebelah kiri untuk menambahkan satuan pertama.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- TAB 2: ATURAN KONVERSI --}}
    <div x-show="mainTab === 'konversi'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- LEFT: Form Buat Rumus Konversi --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50/70 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">sync_alt</span>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Buat Aturan Konversi</h2>
                        <p class="text-xs text-gray-500">Contoh: 1 Karung = 50 Kilogram</p>
                    </div>
                </div>

                <form action="{{ route('satuan.konversi.store') }}" method="POST" class="p-5 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1" for="konversi_kategori">
                            1. Pilih Kategori Barang <span class="text-red-500">*</span>
                        </label>
                        <select name="kategori" id="konversi_kategori"
                                class="w-full bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-1 focus:ring-primary focus:border-primary p-2.5 font-medium text-sm transition-all cursor-pointer"
                                required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1" for="dari_satuan">
                            2. Satuan Besar (1 unit) <span class="text-red-500">*</span>
                        </label>
                        <select name="dari_satuan" id="dari_satuan"
                                class="w-full bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-1 focus:ring-primary focus:border-primary p-2.5 font-bold text-sm transition-all cursor-pointer"
                                required>
                            <option value="" disabled selected>-- Pilih Kategori Dulu --</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1" for="multiplier">
                                3. Isinya Berapa? <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="decimal" name="multiplier" id="multiplier"
                                   placeholder="Contoh: 1000, 0,0001, 1/4"
                                   class="w-full bg-gray-50/70 border border-gray-200 rounded-xl p-2.5 text-sm font-bold text-center focus:ring-primary focus:border-primary"
                                   required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1" for="ke_satuan">
                                4. Satuan Kecil <span class="text-red-500">*</span>
                            </label>
                            <select name="ke_satuan" id="ke_satuan"
                                    class="w-full bg-gray-50/70 border border-gray-200 rounded-xl focus:ring-1 focus:ring-primary focus:border-primary p-2.5 font-bold text-sm transition-all cursor-pointer"
                                    required>
                                <option value="" disabled selected>-- Pilih Kategori Dulu --</option>
                            </select>
                        </div>
                    </div>

                    <div id="konversi-preview" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 font-semibold">
                        Artinya: <span id="konversi-preview-text" class="font-bold"></span>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 bg-primary text-white rounded-xl font-bold hover:bg-primary-light transition-colors shadow-sm text-sm flex items-center justify-center gap-1.5">
                        <span class="material-symbols-rounded text-lg">check</span>
                        Simpan Aturan Konversi
                    </button>
                </form>
            </div>

            {{-- CARD PRESET 1-KLIK RANTAI SI (UNTUK DATA KOSONG) --}}
            <div class="mt-5 bg-white rounded-xl shadow-sm border border-emerald-200 overflow-hidden">
                <div class="p-4 border-b border-emerald-100 bg-emerald-50/60 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-emerald-700 text-white flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">bolt</span>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">1-Klik Rantai Standar SI</h2>
                        <p class="text-[11px] text-emerald-800">Hubungkan Ton s/d &micro;g/ng atau kL s/d &micro;L/nL otomatis</p>
                    </div>
                </div>
                <form action="{{ route('satuan.preset.si') }}" method="POST" class="p-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Barang (bisa ketik baru)</label>
                        <input type="text" name="kategori" list="kategori_all_datalist" placeholder="Contoh: Bahan Kimia / Pupuk"
                               class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2 text-xs font-semibold focus:ring-primary focus:border-primary" required>
                    </div>
                    @if(!auth()->user()->isPicGudang() && !auth()->user()->isPicLab())
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Peruntukan Warehouse</label>
                            <select name="jenis_barang" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2 text-xs font-semibold">
                                <option value="lab">Lab RdI (Laboratorium)</option>
                                <option value="lapangan">Gudang GA (Lapangan)</option>
                            </select>
                        </div>
                    @endif
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Pilih Rantai</label>
                        <select name="preset" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2 text-xs font-semibold">
                            <option value="keduanya">Massa (Ton &rarr; ng) + Volume (kL &rarr; nL)</option>
                            <option value="massa">Massa Saja (Ton &rarr; kuintal &rarr; kg &rarr; gram &rarr; mg &rarr; ug &rarr; ng)</option>
                            <option value="volume">Volume Saja (kL &rarr; liter &rarr; dl &rarr; cl &rarr; ml &rarr; ul &rarr; nl)</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2 px-3 bg-emerald-800 hover:bg-emerald-900 text-white rounded-xl font-bold text-xs transition-colors flex items-center justify-center gap-1.5">
                        <span class="material-symbols-rounded text-base">auto_fix_high</span>
                        <span>Generate Rantai SI Sekarang</span>
                    </button>
                </form>
            </div>

            {{-- CARD IMPOR MASSAL / RANTAI 1.000+ SATUAN --}}
            <div class="mt-5 bg-white rounded-xl shadow-sm border border-blue-200 overflow-hidden">
                <div class="p-4 border-b border-blue-100 bg-blue-50/60 flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-blue-700 text-white flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">upload_file</span>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Impor Massal (1.000+ Satuan)</h2>
                        <p class="text-[11px] text-blue-800">Cukup tulis N-1 rantai, sistem otomatis hubungkan A&harr;Z</p>
                    </div>
                </div>
                <form action="{{ route('satuan.konversi.bulk') }}" method="POST" enctype="multipart/form-data" class="p-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Default</label>
                        <input type="text" name="kategori" list="kategori_all_datalist" placeholder="Contoh: Reagen & Larutan"
                               class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2 text-xs font-semibold focus:ring-primary focus:border-primary" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tempel Rantai / Daftar Konversi</label>
                        <textarea name="bulk_lines" rows="4"
                                  placeholder="Contoh rantai / mikro:&#10;1 tabung_c = 0,0001 ml = 0,1 ul&#10;1 karung = 10 kg = 10000 gram = 10000000 mg&#10;vial_a, ml, 2.7"
                                  class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs font-mono focus:ring-primary focus:border-primary"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Atau Upload File CSV / TXT</label>
                        <input type="file" name="bulk_file" accept=".csv,.txt"
                               class="w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <button type="submit" class="w-full py-2 px-3 bg-blue-700 hover:bg-blue-800 text-white rounded-xl font-bold text-xs transition-colors flex items-center justify-center gap-1.5">
                        <span class="material-symbols-rounded text-base">hub</span>
                        <span>Hubungkan Semua Satuan Sekaligus</span>
                    </button>
                </form>
            </div>
            <datalist id="kategori_all_datalist">
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat }}">
                @endforeach
            </datalist>
        </div>

        {{-- RIGHT: Daftar Aturan Konversi Aktif --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- ═══ SECTION: ATURAN KONVERSI SATUAN ═══ --}}
            <div id="section-konversi" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden scroll-mt-24">
                <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between bg-gray-50/70">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-gray-100 text-gray-700 flex items-center justify-center">
                            <span class="material-symbols-rounded text-lg">sync</span>
                        </span>
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm">Aturan Konversi Satuan Aktif</h3>
                            <p class="text-xs text-gray-500">Rumus otomatis saat requester meminta satuan berbeda</p>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-gray-600 bg-gray-100 border border-gray-200 px-2.5 py-0.5 rounded-full">{{ $konversis->count() }} Aturan</span>
                </div>

                <div class="p-4">
                    @if($konversis->isEmpty())
                        <div class="text-center py-6 px-4">
                            <span class="material-symbols-rounded text-3xl text-gray-300 block mb-1">swap_horiz</span>
                            <p class="text-gray-600 text-xs font-bold mb-0.5">Belum Ada Aturan Konversi</p>
                            <p class="text-gray-400 text-xs max-w-md mx-auto leading-relaxed">
                                Fitur konversi memungkinkan sistem memecah kemasan besar secara otomatis (misal: 1 Sack dipecah menjadi 25 Kg).
                            </p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($konversis as $konversi)
                                @php
                                    $isLab = $konversi->jenis_barang === 'lab';
                                @endphp
                                <div class="flex items-center justify-between p-3 bg-gray-50/80 border border-gray-200 rounded-xl hover:bg-white hover:shadow-xs transition-all">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            @if($isLab)
                                                <span class="text-[10px] font-semibold text-gray-700 bg-gray-100 border border-gray-200 px-1.5 py-0.2 rounded">Laboratorium</span>
                                            @else
                                                <span class="text-[10px] font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 px-1.5 py-0.2 rounded">Lapangan</span>
                                            @endif
                                            <span class="text-xs font-semibold text-gray-600">{{ $konversi->kategori }}</span>
                                        </div>
                                        <div class="font-bold text-gray-800 text-xs flex items-center gap-1.5">
                                            <span class="bg-white px-2 py-0.5 rounded border border-gray-200 font-mono">1 {{ strtoupper($konversi->dari_satuan) }}</span>
                                            <span class="text-gray-400 font-bold">=</span>
                                            <span class="bg-white px-2 py-0.5 rounded border border-emerald-200 text-emerald-700 font-mono font-bold">
                                                {{ \App\Services\StockFormatter::formatDecimal($konversi->multiplier, 16) }} {{ strtoupper($konversi->ke_satuan) }}
                                            </span>
                                        </div>
                                    </div>
                                    <form action="{{ route('satuan.konversi.destroy', $konversi->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus aturan konversi 1 {{ $konversi->dari_satuan }} = {{ \App\Services\StockFormatter::formatDecimal($konversi->multiplier, 16) }} {{ $konversi->ke_satuan }}?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" title="Hapus rumus ini"
                                                class="w-7 h-7 flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                            <span class="material-symbols-rounded text-base">delete</span>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Info Notice Box --}}
            <div class="p-3.5 bg-gray-50 border border-gray-200 rounded-xl flex items-start gap-3">
                <span class="material-symbols-rounded text-gray-500 text-lg mt-0.5">info</span>
                <div class="text-xs text-gray-600 leading-relaxed">
                    <strong class="text-gray-800">Panduan Master Satuan:</strong>
                    <ul class="list-disc list-inside mt-0.5 space-y-0.5 text-gray-500">
                        <li>Pastikan satuan baku digunakan secara konsisten (misal: gunakan <code>kg</code>).</li>
                        <li>Kondisi barang (Tersegel, Terbuka, Rusak) sudah diatur otomatis per kategori.</li>
                        <li>Hindari menghapus satuan yang masih digunakan oleh barang aktif di gudang.</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>
    </div>

    {{-- Modal Tambah Kategori --}}
    <div id="modalTambahKategori" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm animate-fadeIn">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-gray-100 transform transition-all">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/70">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-rounded text-lg">create_new_folder</span>
                    </span>
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm">Tambah Kategori Baru</h3>
                        <p class="text-[11px] text-gray-500">Kelompokkan barang dan satuan gudang</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')" class="w-7 h-7 flex items-center justify-center text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
                    <span class="material-symbols-rounded text-base">close</span>
                </button>
            </div>

            <form action="{{ route('gudang.kategori.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                
                {{-- Peruntukan Warehouse --}}
                @if(auth()->user()->isWebAdmin())
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                            Peruntukan Warehouse <span class="text-red-500">*</span>
                        </label>
                        <select name="jenis_barang" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs font-semibold focus:ring-1 focus:ring-primary focus:border-primary text-gray-800" required>
                            <option value="lapangan">🌾 Gudang GA (Lapangan)</option>
                            <option value="lab">🔬 Lab RdI (Laboratorium)</option>
                        </select>
                    </div>
                @else
                    <input type="hidden" name="jenis_barang" value="{{ auth()->user()->isPicLab() ? 'lab' : 'lapangan' }}">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">
                            Peruntukan Warehouse
                        </label>
                        <div class="flex items-center gap-2 p-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-bold text-gray-700">
                            <span class="material-symbols-rounded text-base text-primary">{{ auth()->user()->isPicLab() ? 'science' : 'warehouse' }}</span>
                            <span>{{ auth()->user()->isPicLab() ? 'Lab RdI (Laboratorium)' : 'Gudang GA (Lapangan)' }}</span>
                        </div>
                    </div>
                @endif

                {{-- Nama Kategori --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1" for="modal_nama_kategori">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_kategori" id="modal_nama_kategori"
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs font-medium focus:ring-1 focus:ring-primary focus:border-primary text-gray-800"
                           placeholder="Contoh: Alat Proteksi Tanaman, Kimia Analitik" required>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1" for="modal_deskripsi_kategori">
                        Deskripsi (Opsional)
                    </label>
                    <textarea name="deskripsi" id="modal_deskripsi_kategori" rows="2"
                              class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-xs font-medium focus:ring-1 focus:ring-primary focus:border-primary text-gray-800"
                              placeholder="Deskripsi singkat peruntukan kategori ini"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                    <button type="button" onclick="document.getElementById('modalTambahKategori').classList.add('hidden')"
                            class="px-4 py-2 border border-gray-200 text-gray-600 rounded-xl text-xs font-bold hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-primary hover:bg-primary-light text-white rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5">
                        <span class="material-symbols-rounded text-base">save</span>
                        <span>Simpan Kategori</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function konfirmasiHapusKategori(e, form, namaKategori, barangsCount) {
        if (barangsCount > 0) {
            const tanya = confirm(
                `Kategori '${namaKategori}' saat ini masih digunakan oleh ${barangsCount} data barang aktif di warehouse!\n\n` +
                `Apakah Anda ingin memindahkan ${barangsCount} barang tersebut ke kategori 'Lainnya' dan menghapus kategori '${namaKategori}'?`
            );
            if (tanya) {
                form.querySelector('input[name="pindahkan_ke_lainnya"]').value = "1";
                return true;
            }
            return false;
        } else {
            return confirm(`Yakin ingin menghapus kategori '${namaKategori}'? Semua satuannya juga akan dihapus.`);
        }
    }

    const kategoriLapangan = @json($kategoriLapangan ?? []);
    const kategoriLab = @json($kategoriLab ?? []);
    const groupedSatuans = @json($grouped ?? []);

    function switchFormType(type) {
        const labelLapangan = document.getElementById('label-jenis-lapangan');
        const labelLab = document.getElementById('label-jenis-lab');
        const kategoriSelect = document.getElementById('kategori_satuan');

        const list = (type === 'lapangan') ? kategoriLapangan : kategoriLab;

        if (labelLapangan && labelLab) {
            if (type === 'lapangan') {
                labelLapangan.className = 'flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition-colors border-primary bg-primary/[0.04] text-gray-900';
                labelLab.className = 'flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition-colors border-gray-200 hover:border-gray-300 bg-white text-gray-700';
            } else {
                labelLab.className = 'flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition-colors border-primary bg-primary/[0.04] text-gray-900';
                labelLapangan.className = 'flex items-center gap-2 p-3 border rounded-xl cursor-pointer transition-colors border-gray-200 hover:border-gray-300 bg-white text-gray-700';
            }
        }

        if (kategoriSelect) {
            const currentVal = kategoriSelect.value;
            kategoriSelect.innerHTML = '<option value="" disabled selected>-- Pilih Kategori --</option>';
            list.forEach(kat => {
                const opt = document.createElement('option');
                opt.value = kat;
                opt.textContent = kat;
                if (kat === currentVal) opt.selected = true;
                kategoriSelect.appendChild(opt);
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const konversiKategori = document.getElementById('konversi_kategori');
        const dariSelect = document.getElementById('dari_satuan');
        const keSelect = document.getElementById('ke_satuan');
        const multiplierInput = document.getElementById('multiplier');
        const previewBox = document.getElementById('konversi-preview');
        const previewText = document.getElementById('konversi-preview-text');

        function updateKonversiUnits() {
            const selected = konversiKategori.value;
            const units = (selected && groupedSatuans[selected]) ? groupedSatuans[selected] : [];

            [dariSelect, keSelect].forEach((sel, idx) => {
                if (!sel) return;
                if (units.length === 0) {
                    sel.innerHTML = '<option value="" disabled selected>-- Belum ada satuan di kategori ini --</option>';
                    return;
                }
                sel.innerHTML = `<option value="" disabled selected>-- Pilih ${idx === 0 ? 'Satuan Besar' : 'Satuan Kecil'} --</option>`;
                units.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.nama_satuan;
                    opt.textContent = item.nama_satuan.toUpperCase();
                    sel.appendChild(opt);
                });
            });
            updateKonversiPreview();
        }

        function updateKonversiPreview() {
            if (!previewBox || !previewText || !dariSelect || !keSelect || !multiplierInput) return;
            const dari = dariSelect.value;
            const ke = keSelect.value;
            const qty = multiplierInput.value;
            if (dari && ke && qty) {
                previewText.textContent = `1 ${dari.toUpperCase()} = ${qty} ${ke.toUpperCase()}`;
                previewBox.classList.remove('hidden');
            } else {
                previewBox.classList.add('hidden');
            }
        }

        if (konversiKategori) konversiKategori.addEventListener('change', updateKonversiUnits);
        if (dariSelect) dariSelect.addEventListener('change', updateKonversiPreview);
        if (keSelect) keSelect.addEventListener('change', updateKonversiPreview);
        if (multiplierInput) multiplierInput.addEventListener('input', updateKonversiPreview);

        // Initialize form type
        @if(auth()->user()->isPicLab())
            switchFormType('lab');
        @else
            switchFormType('lapangan');
        @endif

        // Quick Search Filter in Page
        const searchInput = document.getElementById('quickSearchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase().trim();
                const cards = document.querySelectorAll('.category-card');

                cards.forEach(card => {
                    const category = card.getAttribute('data-category') || '';
                    const chips = card.querySelectorAll('.satuan-chip');
                    let anyChipMatches = false;

                    chips.forEach(chip => {
                        const name = chip.getAttribute('data-name') || '';
                        if (name.includes(term) || category.includes(term)) {
                            chip.style.display = '';
                            anyChipMatches = true;
                        } else {
                            chip.style.display = 'none';
                        }
                    });

                    if (category.includes(term) || anyChipMatches || term === '') {
                        card.style.display = '';
                        if (category.includes(term)) {
                            chips.forEach(chip => chip.style.display = '');
                        }
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
@endpush
