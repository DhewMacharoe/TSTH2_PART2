@extends('layouts.dasbor')

@section('title', 'Buku Besar & Log Aktivitas Warehouse - TSTH2')

@section('header_title')
    <div class="flex items-center gap-2">
        <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-lg border border-emerald-200/50">Kartu Stok &amp; Audit</span>
        <span class="text-xs text-gray-400">/</span>
        <span class="text-xs font-medium text-gray-500">Keluar-Masuk &amp; Historis Gudang</span>
    </div>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-gray-900 tracking-tight mb-1">
                Buku Besar Keluar-Masuk &amp; Historis Gudang
            </h1>
            <p class="text-sm text-gray-500 font-medium">
                @if($selectedBarang)
                    Menampilkan kartu stok khusus untuk <span class="font-bold text-gray-900">#{{ $selectedBarang->kode_barang }} — {{ $selectedBarang->nama_barang }}</span>
                    @if($selectedBarang->merk) ({{ $selectedBarang->merk }}) @endif
                @else
                    Catatan mutasi stok fisik (`Masuk` / `Keluar`) dengan saldo sebelum &amp; sesudah, kode barang, batch, dan referensi transaksi
                @endif
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('gudang.aktivitas.export', request()->query()) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-emerald-300 text-emerald-800 font-bold rounded-xl hover:bg-emerald-50 transition-all text-sm shadow-sm">
                <span class="material-symbols-rounded" style="font-size:18px;">download</span>
                <span>Export CSV</span>
            </a>
            <a href="{{ route('gudang') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all text-sm shadow-sm">
                <span class="material-symbols-rounded" style="font-size:18px;">arrow_back</span>
                <span>Data Barang</span>
            </a>
            <a href="{{ route('permintaan.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-800 text-white font-bold rounded-xl hover:bg-emerald-900 transition-all text-sm shadow-md">
                <span class="material-symbols-rounded" style="font-size:18px;">shopping_cart</span>
                <span>Permintaan</span>
            </a>
        </div>
    </div>

    <!-- Daily Pulse & Aggregate Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-rounded">today</span>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Transaksi Hari Ini</p>
                <div class="flex items-baseline gap-2">
                    <h3 class="text-2xl font-black text-gray-900">{{ number_format($stats['total_hari_ini'] ?? 0) }}</h3>
                    <span class="text-[11px] font-bold text-emerald-700">+{{ number_format($stats['masuk_hari_ini'] ?? 0) }}</span>
                    <span class="text-[11px] font-bold text-rose-700">-{{ number_format($stats['keluar_hari_ini'] ?? 0) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-emerald-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-rounded">arrow_downward</span>
            </div>
            <div>
                <p class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Mutasi Masuk (+)</p>
                <h3 class="text-2xl font-black text-emerald-800">{{ number_format($stats['masuk'] ?? 0) }}</h3>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-rose-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-rounded">arrow_upward</span>
            </div>
            <div>
                <p class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Mutasi Keluar (-)</p>
                <h3 class="text-2xl font-black text-rose-800">{{ number_format($stats['keluar'] ?? 0) }}</h3>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-700 flex items-center justify-center shrink-0">
                <span class="material-symbols-rounded">receipt_long</span>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Log Non-Stok / Admin</p>
                <h3 class="text-2xl font-black text-gray-900">{{ number_format($stats['netral'] ?? 0) }}</h3>
            </div>
        </div>
    </div>

    <!-- Mode Switcher Tabs (Separates Physical Stock Ledger vs Workflow Chatter) -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div class="inline-flex p-1 bg-white rounded-xl border border-gray-200 shadow-sm">
            <a href="{{ route('gudang.aktivitas', array_merge(request()->except(['page', 'mode', 'tipe_mutasi']), ['mode' => 'mutasi'])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-extrabold transition-all {{ $mode === 'mutasi' ? 'bg-emerald-800 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-rounded" style="font-size:16px;">swap_vert</span>
                <span>Mutasi Stok Fisik (+/-)</span>
                <span class="px-1.5 py-0.5 rounded text-[10px] {{ $mode === 'mutasi' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">{{ number_format($stats['mutasi_total']) }}</span>
            </a>
            <a href="{{ route('gudang.aktivitas', array_merge(request()->except(['page', 'mode', 'tipe_mutasi']), ['mode' => 'administrasi'])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-extrabold transition-all {{ $mode === 'administrasi' ? 'bg-gray-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-rounded" style="font-size:16px;">fact_check</span>
                <span>Approval &amp; Admin</span>
                <span class="px-1.5 py-0.5 rounded text-[10px] {{ $mode === 'administrasi' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">{{ number_format($stats['netral']) }}</span>
            </a>
            <a href="{{ route('gudang.aktivitas', array_merge(request()->except(['page', 'mode', 'tipe_mutasi']), ['mode' => 'semua'])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-extrabold transition-all {{ $mode === 'semua' ? 'bg-blue-700 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="material-symbols-rounded" style="font-size:16px;">history</span>
                <span>Semua Catatan</span>
                <span class="px-1.5 py-0.5 rounded text-[10px] {{ $mode === 'semua' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600' }}">{{ number_format($stats['total']) }}</span>
            </a>
        </div>

        <!-- Quick Date Presets -->
        <div class="flex flex-wrap items-center gap-1.5">
            @php $activePreset = request('periode'); @endphp
            <a href="{{ route('gudang.aktivitas', array_merge(request()->except(['page', 'periode', 'tanggal_dari', 'tanggal_sampai']), ['periode' => 'hari_ini'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all {{ $activePreset === 'hari_ini' ? 'bg-emerald-50 border-emerald-400 text-emerald-800' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Hari Ini
            </a>
            <a href="{{ route('gudang.aktivitas', array_merge(request()->except(['page', 'periode', 'tanggal_dari', 'tanggal_sampai']), ['periode' => '7_hari'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all {{ $activePreset === '7_hari' ? 'bg-emerald-50 border-emerald-400 text-emerald-800' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                7 Hari
            </a>
            <a href="{{ route('gudang.aktivitas', array_merge(request()->except(['page', 'periode', 'tanggal_dari', 'tanggal_sampai']), ['periode' => 'bulan_ini'])) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-bold border transition-all {{ $activePreset === 'bulan_ini' ? 'bg-emerald-50 border-emerald-400 text-emerald-800' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                Bulan Ini
            </a>
            @if(request()->hasAny(['periode', 'tanggal_dari', 'tanggal_sampai']))
                <a href="{{ route('gudang.aktivitas', request()->except(['page', 'periode', 'tanggal_dari', 'tanggal_sampai'])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold bg-gray-100 text-gray-600 hover:bg-gray-200">
                    Semua Tanggal
                </a>
            @endif
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-6">
        <form method="GET" action="{{ route('gudang.aktivitas') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-3.5">
            <input type="hidden" name="mode" value="{{ $mode }}">

            <!-- Search -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1">Cari Kode / REQ / Pelaku</label>
                <div class="relative">
                    <span class="material-symbols-rounded absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" style="font-size:18px;">search</span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: #1111, REQ #4, Budi..."
                           class="w-full pl-9 pr-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                </div>
            </div>

            <!-- Item Dropdown (by Kode Barang + Nama) -->
            <div class="lg:col-span-3">
                <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1">Barang (#Kode)</label>
                <select name="barang_id" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    <option value="">Semua Barang</option>
                    @foreach($barangList as $b)
                        <option value="{{ $b->id }}" {{ (string) request('barang_id') === (string) $b->id ? 'selected' : '' }}>
                            #{{ $b->kode_barang }} — {{ $b->nama_barang }} {{ $b->merk ? "({$b->merk})" : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tipe Mutasi -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1">Arah Mutasi</label>
                <select name="tipe_mutasi" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    <option value="">Semua</option>
                    <option value="masuk" {{ request('tipe_mutasi') == 'masuk' ? 'selected' : '' }}>Masuk (+ Hijau)</option>
                    <option value="keluar" {{ request('tipe_mutasi') == 'keluar' ? 'selected' : '' }}>Keluar (- Merah)</option>
                    <option value="netral" {{ request('tipe_mutasi') == 'netral' ? 'selected' : '' }}>Non-Stok / Info</option>
                </select>
            </div>

            <!-- Tanggal Dari -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                       class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
            </div>

            <!-- Tanggal Sampai -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-gray-600 uppercase tracking-wider mb-1">Sampai Tanggal</label>
                <div class="flex items-center gap-1.5">
                    <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                           class="w-full min-w-0 px-2.5 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    <button type="submit" class="px-3.5 py-2 bg-emerald-800 hover:bg-emerald-900 text-white font-bold rounded-xl text-sm transition-all shadow-sm shrink-0">
                        Cari
                    </button>
                    @if(request()->hasAny(['search', 'barang_id', 'modul', 'aksi', 'tipe_mutasi', 'tanggal_dari', 'tanggal_sampai', 'periode']))
                        <a href="{{ route('gudang.aktivitas', ['mode' => $mode]) }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition-all shrink-0" title="Reset Filter">
                            <span class="material-symbols-rounded" style="font-size:18px;">restart_alt</span>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- High-Volume Ledger Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 bg-gray-50/60">
            <div>
                <h3 class="font-extrabold text-gray-900 text-base">
                    @if($mode === 'mutasi')
                        Kartu Stok Mutasi Fisik (Masuk / Keluar Barang)
                    @elseif($mode === 'administrasi')
                        Log Aktivitas Approval &amp; Administrasi Sistem
                    @else
                        Seluruh Catatan Audit Trail Gudang
                    @endif
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Menampilkan 50 baris per halaman dengan urutan transaksi terbaru terlebih dahulu</p>
            </div>
            <span class="text-xs font-bold px-3 py-1 bg-white border border-gray-200 text-gray-700 rounded-full shadow-xs">
                {{ number_format($aktivitas->total()) }} Catatan Ditemukan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-[11px] font-black uppercase text-gray-500 tracking-wider">
                        <th class="py-3.5 px-5">Waktu &amp; Ref</th>
                        <th class="py-3.5 px-5">Kode &amp; Nama Barang</th>
                        <th class="py-3.5 px-5">Mutasi (+/-)</th>
                        <th class="py-3.5 px-5">Saldo (Sebelum &rarr; Sesudah)</th>
                        <th class="py-3.5 px-5">Pelaku &amp; Aksi</th>
                        <th class="py-3.5 px-5">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($aktivitas as $log)
                        @php
                            $rowAccent = match($log->tipe_mutasi) {
                                'masuk'  => 'border-l-4 border-l-emerald-500 bg-emerald-50/15 hover:bg-emerald-50/35',
                                'keluar' => 'border-l-4 border-l-rose-500 bg-rose-50/15 hover:bg-rose-50/35',
                                default  => 'hover:bg-gray-50/70',
                            };
                            $kodeItem = $log->kode_barang ?? $log->barang?->kode_barang;
                        @endphp
                        <tr class="transition-colors {{ $rowAccent }}">
                            <!-- Waktu & Referensi -->
                            <td class="py-3.5 px-5 whitespace-nowrap align-top">
                                <div class="font-bold text-gray-900 text-xs">{{ $log->created_at->format('d M Y') }}</div>
                                <div class="text-[11px] text-gray-500 font-mono mt-0.5">{{ $log->created_at->format('H:i:s') }}</div>
                                @if(!empty($log->referensi))
                                    <span class="inline-block mt-1.5 text-[10px] font-extrabold font-mono px-2 py-0.5 rounded bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $log->referensi }}
                                    </span>
                                @endif
                            </td>

                            <!-- Kode, Barang & Batch -->
                            <td class="py-3.5 px-5 align-top min-w-[210px]">
                                @if($kodeItem)
                                    <div class="flex items-center gap-1.5 mb-1">
                                        @if($log->barang_id)
                                            <a href="{{ route('gudang.show', $log->barang_id) }}" class="px-2 py-0.5 bg-gray-900 hover:bg-emerald-800 text-white font-mono text-[10px] font-black rounded transition-colors">
                                                #{{ $kodeItem }}
                                            </a>
                                        @else
                                            <span class="px-2 py-0.5 bg-gray-700 text-white font-mono text-[10px] font-black rounded">
                                                #{{ $kodeItem }}
                                            </span>
                                        @endif
                                        @if(!empty($log->batch_no))
                                            <span class="px-1.5 py-0.5 bg-amber-50 text-amber-800 border border-amber-200 font-mono text-[10px] font-bold rounded">
                                                Batch {{ ltrim((string) $log->batch_no, '#') }}
                                            </span>
                                        @endif
                                    </div>
                                @elseif(!empty($log->batch_no))
                                    <div class="mb-1">
                                        <span class="px-1.5 py-0.5 bg-amber-50 text-amber-800 border border-amber-200 font-mono text-[10px] font-bold rounded">
                                            Batch {{ ltrim((string) $log->batch_no, '#') }}
                                        </span>
                                    </div>
                                @endif

                                @if($log->nama_barang)
                                    <div class="font-bold text-gray-900 text-xs">
                                        @if($log->barang_id)
                                            <a href="{{ route('gudang.aktivitas', ['mode' => $mode, 'barang_id' => $log->barang_id]) }}" class="hover:text-emerald-800 hover:underline" title="Filter kartu stok barang ini">
                                                {{ $log->nama_barang }}
                                            </a>
                                        @else
                                            {{ $log->nama_barang }}
                                        @endif
                                    </div>
                                    @if($log->barang?->merk)
                                        <div class="text-[11px] text-gray-400">{{ $log->barang->merk }}</div>
                                    @endif
                                @else
                                    <span class="text-xs text-gray-400 italic">Sistem / Master</span>
                                @endif
                            </td>

                            <!-- Mutasi (+/-) -->
                            <td class="py-3.5 px-5 whitespace-nowrap align-top">
                                @if($log->tipe_mutasi === 'masuk')
                                    <span class="inline-flex items-center gap-1 text-xs font-black px-2.5 py-1 bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-lg font-mono">
                                        <span class="material-symbols-rounded" style="font-size:14px;">add</span>
                                        @if((float) $log->jumlah > 0)
                                            {{ \App\Services\StockFormatter::formatDecimal($log->jumlah) }} {{ strtoupper($log->satuan ?? 'unit') }}
                                        @else
                                            MASUK
                                        @endif
                                    </span>
                                @elseif($log->tipe_mutasi === 'keluar')
                                    <span class="inline-flex items-center gap-1 text-xs font-black px-2.5 py-1 bg-rose-100 text-rose-800 border border-rose-200 rounded-lg font-mono">
                                        <span class="material-symbols-rounded" style="font-size:14px;">remove</span>
                                        @if((float) $log->jumlah > 0)
                                            {{ \App\Services\StockFormatter::formatDecimal($log->jumlah) }} {{ strtoupper($log->satuan ?? 'unit') }}
                                        @else
                                            KELUAR
                                        @endif
                                    </span>
                                @else
                                    <span class="inline-flex items-center text-[11px] font-semibold px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg">
                                        Info Sistem
                                    </span>
                                    @if((float) $log->jumlah > 0)
                                        <div class="text-[11px] font-mono text-gray-500 mt-1">
                                            ({{ \App\Services\StockFormatter::formatDecimal($log->jumlah) }} {{ strtoupper($log->satuan ?? 'unit') }})
                                        </div>
                                    @endif
                                @endif
                            </td>

                            <!-- Saldo Running Balance (Sebelum -> Sesudah) -->
                            <td class="py-3.5 px-5 whitespace-nowrap align-top">
                                @if($log->stok_sebelum !== null && $log->stok_sesudah !== null)
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 font-mono text-xs">
                                        <span class="text-gray-500">{{ \App\Services\StockFormatter::formatDecimal($log->stok_sebelum) }}</span>
                                        <span class="text-gray-400">&rarr;</span>
                                        <span class="font-black {{ $log->tipe_mutasi === 'masuk' ? 'text-emerald-700' : ($log->tipe_mutasi === 'keluar' ? 'text-rose-700' : 'text-gray-900') }}">
                                            {{ \App\Services\StockFormatter::formatDecimal($log->stok_sesudah) }}
                                        </span>
                                        @if($log->satuan)
                                            <span class="text-[10px] font-bold text-gray-500 uppercase">{{ $log->satuan }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-gray-300 font-mono">—</span>
                                @endif
                            </td>

                            <!-- Pelaku & Aksi -->
                            <td class="py-3.5 px-5 align-top whitespace-nowrap">
                                @php
                                    $aksiBadge = match($log->aksi) {
                                        'tambah', 'restock'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'edit', 'reschedule'     => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'hapus', 'hapus_batch'   => 'bg-red-50 text-red-700 border-red-200',
                                        'ajukan'                 => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'approve'                => 'bg-teal-50 text-teal-700 border-teal-200',
                                        'tolak', 'tolak_kembali' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'eskalasi'               => 'bg-amber-100 text-amber-900 border-amber-300',
                                        'pengambilan'            => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'verifikasi_kembali'     => 'bg-emerald-50 text-emerald-800 border-emerald-300',
                                        default                  => 'bg-gray-50 text-gray-700 border-gray-200'
                                    };
                                    $roleName = match($log->user_role) {
                                        'kepala_divisi'     => 'Kepala Divisi',
                                        'kepala_departemen' => 'Kepala Departemen',
                                        'pic_gudang'        => 'PIC Gudang',
                                        'pic_lab'           => 'PIC Lab',
                                        'web_admin'         => 'Web Admin',
                                        'pimpinan'          => 'Pimpinan',
                                        'agronom'           => 'Agronom',
                                        'employee', 'karyawan' => 'Karyawan',
                                        default             => ucfirst(str_replace('_', ' ', $log->user_role ?? 'Sistem'))
                                    };
                                @endphp
                                <span class="inline-flex items-center text-[11px] font-bold px-2 py-0.5 rounded-md border {{ $aksiBadge }}">
                                    {{ $log->aksi_label }}
                                </span>
                                <div class="text-xs font-bold text-gray-800 mt-1">{{ $log->user_name }}</div>
                                <div class="text-[10px] text-gray-400 font-semibold uppercase">{{ $roleName }}</div>
                            </td>

                            <!-- Keterangan -->
                            <td class="py-3.5 px-5 align-top min-w-[260px]">
                                <p class="text-xs text-gray-700 leading-relaxed">{{ $log->keterangan }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <span class="material-symbols-rounded block mb-2" style="font-size:36px; color:#cbd5e1;">manage_search</span>
                                <p class="font-bold text-gray-600">Tidak ada catatan yang cocok dengan filter ini.</p>
                                <p class="text-xs text-gray-400 mt-1">Coba ubah tab mode atau rentang tanggal di atas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($aktivitas->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                {{ $aktivitas->links() }}
            </div>
        @endif
    </div>
@endsection
