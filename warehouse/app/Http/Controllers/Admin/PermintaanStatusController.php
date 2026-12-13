<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasGudang;
use App\Models\Barang;
use App\Models\BarangBatch;
use App\Models\PermintaanBarang;
use App\Models\SatuanKonversi;
use App\Services\AktivitasLogger;
use App\Services\PermintaanFifoService;
use App\Services\StockFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PermintaanStatusController extends Controller
{
    protected $fifoService;

    public function __construct(PermintaanFifoService $fifoService)
    {
        $this->fifoService = $fifoService;
    }

    public function updateStatus(Request $request, $id)
    {
        $permintaan = PermintaanBarang::with(['user', 'barang'])->findOrFail($id);
        $user       = Auth::user();
        $action     = $request->action;

        // Pihak pengelola gudang / pejabat approver (PIC Gudang, PIC Lab, Pimpinan)
        $isStaffOrApprover = in_array($user->role, [
            'pic_gudang', 'pic_lab', 'pimpinan'
        ]);

        if ($isStaffOrApprover) {
            return $this->handleApproverActions($request, $permintaan, $action, $user);
        }

        if ($user->id === $permintaan->user_id) {
            return $this->handleRequesterActions($request, $permintaan, $action);
        }

        return redirect()->route('permintaan.index')->with('error', 'Aksi tidak diizinkan.');
    }

    // ─── Aksi untuk pihak yang berwenang menyetujui / PIC Warehouse ──────────
    private function handleApproverActions(Request $request, PermintaanBarang $permintaan, $action, $user)
    {
        // Validasi hak akses PIC sesuai warehouse
        if ($user->role === 'pic_gudang' && $permintaan->jenis_barang === 'lab') {
            return back()->with('error', 'Persetujuan barang laboratorium adalah wewenang PIC Lab (Riset & Inovasi).');
        }

        if ($user->role === 'pic_lab' && $permintaan->jenis_barang !== 'lab') {
            return back()->with('error', 'Persetujuan barang gudang general/lapangan adalah wewenang PIC Gudang (General Affair).');
        }

        if ($action === 'approve') {
            $request->validate([
                'jadwal_pengambilan' => 'required|date|after_or_equal:today',
                'catatan_pic'        => 'required|string|max:1000',
            ], ['catatan_pic.required' => 'Catatan persetujuan wajib diisi.']);

            PermintaanBarang::ensureTrackingSchema();
            AktivitasGudang::ensureLedgerSchema();

            return DB::transaction(function () use ($request, $permintaan, $user) {
                $locked = PermintaanBarang::with('barang')
                    ->where('id', $permintaan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($locked->status !== PermintaanBarang::STATUS_MENUNGGU_APPROVAL) {
                    return redirect()->route('permintaan.index')->with('error', "Permintaan #{$locked->id} sudah diproses sebelumnya (status saat ini: {$locked->status}).");
                }

                $barang          = $locked->barang;
                $requestedSatuan = strtolower(trim((string) $locked->satuan_diminta));
                $requestedQty    = (float) $locked->jumlah;

                // Cek ketersediaan stok fisik & komitmen permintaan lain secara atomik agar 100 antrean tidak over-book
                if ($barang) {
                    $batches = BarangBatch::with('barang')
                        ->where('barang_id', $barang->id)
                        ->lockForUpdate()
                        ->get();

                    $physicalAvailable = 0.0;
                    foreach ($batches as $batch) {
                        $physicalAvailable += $batch->getAvailableStokBySatuan($requestedSatuan);
                    }

                    $otherCommitted = 0.0;
                    $otherPickups = PermintaanBarang::where('barang_id', $barang->id)
                        ->where('id', '!=', $locked->id)
                        ->where('status', PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN)
                        ->lockForUpdate()
                        ->get();

                    foreach ($otherPickups as $other) {
                        $mult = SatuanKonversi::getMultiplier($barang->kategori, $other->satuan_diminta, $requestedSatuan);
                        if ($mult !== null && $mult > 0) {
                            $otherCommitted += (float) $other->jumlah * $mult;
                        }
                    }

                    $remainingForApproval = round(max(0.0, $physicalAvailable - $otherCommitted), 12);
                    if ($requestedQty > $remainingForApproval + 1e-12) {
                        return back()->with('error', 'Stok tersedia tidak mencukupi untuk disetujui (sisa bebas: ' . StockFormatter::formatDecimal($remainingForApproval) . ' ' . strtoupper($requestedSatuan) . '). Tolak atau tunggu pengembalian stok terlebih dahulu.');
                    }
                }

                $locked->update([
                    'status'             => PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN,
                    'jadwal_pengambilan' => $request->jadwal_pengambilan,
                    'catatan_pic'        => $request->catatan_pic,
                    'pic_id'             => $user->id,
                    'approved_by'        => $user->id,
                    'approved_at'        => now(),
                    'approval_level'     => $user->role,
                ]);

                AktivitasLogger::catat(
                    AktivitasGudang::MODUL_PERMINTAAN,
                    'approve',
                    "Permintaan #{$locked->id} ({$barang?->nama_barang}) disetujui oleh {$user->name} (" . ($user->role_label ?? $user->role) . "). Jadwal pengambilan: " . $request->jadwal_pengambilan . '.',
                    AktivitasGudang::MUTASI_NETRAL,
                    $locked->barang_id,
                    $barang?->nama_barang,
                    $locked->jumlah,
                    $locked->satuan_diminta,
                    $barang?->kode_barang,
                    null,
                    null,
                    null,
                    "REQ #{$locked->id}"
                );

                return redirect()->route('permintaan.index')->with('success', 'Permintaan disetujui oleh ' . $user->name . ' (' . ($user->role_label ?? $user->role) . '). Jadwal pengambilan berhasil ditetapkan.');
            });
        }

        if ($action === 'reject') {
            if ($permintaan->status !== PermintaanBarang::STATUS_MENUNGGU_APPROVAL) {
                return redirect()->route('permintaan.index')->with('error', "Permintaan #{$permintaan->id} sudah diproses sebelumnya (status saat ini: {$permintaan->status}).");
            }

            $permintaan->update([
                'status'            => PermintaanBarang::STATUS_DITOLAK,
                'catatan_pic'       => $request->catatan_pic,
                'catatan_penolakan' => $request->catatan_pic,
                'pic_id'            => $user->id,
                'rejected_by'       => $user->id,
                'rejected_at'       => now(),
                'closed_at'         => now(),
                'forum_ends_at'     => now()->addDays(3),
            ]);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'tolak',
                "Permintaan #{$permintaan->id} ({$permintaan->barang?->nama_barang}) ditolak oleh {$user->name} (" . ($user->role_label ?? $user->role) . "). Alasan: " . ($request->catatan_pic ?: '-') . '.',
                AktivitasGudang::MUTASI_NETRAL,
                $permintaan->barang_id,
                $permintaan->barang?->nama_barang,
                $permintaan->jumlah,
                $permintaan->satuan_diminta,
                $permintaan->barang?->kode_barang,
                null,
                null,
                null,
                "REQ #{$permintaan->id}"
            );

            return redirect()->route('permintaan.index')->with('success', 'Permintaan berhasil ditolak.');
        }

        if ($action === 'reschedule') {
            if ($permintaan->status !== PermintaanBarang::STATUS_PENDING) {
                return redirect()->route('permintaan.index')->with('error', "Hanya permintaan Pending yang bisa dijadwalkan ulang (status saat ini: {$permintaan->status}).");
            }
            $request->validate([
                'jadwal_pengambilan' => 'required|date|after_or_equal:today',
                'catatan_pic'        => 'nullable|string|max:1000',
            ]);

            $permintaan->update([
                'status'             => PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN,
                'jadwal_pengambilan' => $request->jadwal_pengambilan,
                'catatan_pic'        => $request->catatan_pic ?? $permintaan->catatan_pic,
                'pic_id'             => $user->id,
                'pending_at'         => null,
            ]);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'reschedule',
                "Permintaan #{$permintaan->id} dijadwalkan ulang oleh {$user->name} (" . ($user->role_label ?? $user->role) . "). Jadwal baru: " . $request->jadwal_pengambilan . '.',
                AktivitasGudang::MUTASI_NETRAL,
                $permintaan->barang_id,
                $permintaan->barang?->nama_barang,
                null,
                null,
                $permintaan->barang?->kode_barang,
                null,
                null,
                null,
                "REQ #{$permintaan->id}"
            );

            return redirect()->route('permintaan.index')->with('success', 'Jadwal pengambilan telah diperbarui.');
        }

        if ($action === 'cancel' && in_array($permintaan->status, [
            PermintaanBarang::STATUS_MENUNGGU_APPROVAL,
            PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN,
            PermintaanBarang::STATUS_PENDING,
        ])) {
            $permintaan->update([
                'status'        => PermintaanBarang::STATUS_DIBATALKAN,
                'catatan_pic'   => ($permintaan->catatan_pic ? $permintaan->catatan_pic . "\n" : '') .
                    '[' . ($user->role_label ?? $user->role) . '] ' . ($request->catatan_pic ?? 'Permintaan dibatalkan.'),
                'closed_at'     => now(),
                'forum_ends_at' => now()->addDays(3),
            ]);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'batalkan',
                "Permintaan #{$permintaan->id} dibatalkan oleh {$user->name} (" . ($user->role_label ?? $user->role) . ").",
                AktivitasGudang::MUTASI_NETRAL,
                $permintaan->barang_id,
                $permintaan->barang?->nama_barang,
                null,
                null,
                $permintaan->barang?->kode_barang,
                null,
                null,
                null,
                "REQ #{$permintaan->id}"
            );

            return redirect()->route('permintaan.index')->with('success', 'Permintaan berhasil dibatalkan.');
        }

        if ($action === 'verify_return') {
            return $this->fifoService->handleVerifyReturn($permintaan, $user->id);
        }

        if ($action === 'reject_return') {
            $request->validate([
                'alasan_penolakan_pengembalian' => 'required|string|max:1000',
            ], [
                'alasan_penolakan_pengembalian.required' => 'Alasan penolakan bukti pengembalian wajib diisi.',
            ]);

            PermintaanBarang::ensureTrackingSchema();
            AktivitasGudang::ensureLedgerSchema();

            return DB::transaction(function () use ($request, $permintaan, $user) {
                $locked = PermintaanBarang::with('barang')
                    ->where('id', $permintaan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($locked->status !== PermintaanBarang::STATUS_VERIFIKASI_PENGEMBALIAN) {
                    return redirect()->route('permintaan.index')->with('error', "Bukti pengembalian permintaan #{$locked->id} tidak dapat ditolak karena status saat ini adalah '{$locked->status}'.");
                }

                $alasan = trim((string) $request->alasan_penolakan_pengembalian);

                $rejectUpdate = [
                    'status'                    => PermintaanBarang::STATUS_BARANG_DIAMBIL,
                    'catatan_pic'               => ($locked->catatan_pic ? $locked->catatan_pic . "\n" : '') .
                        "[Bukti Pengembalian Ditolak oleh {$user->name}]: {$alasan}",
                    'foto_pengembalian'         => null,
                    'jumlah_dikembalikan'       => null,
                    'kondisi_pengembalian'      => null,
                    'is_habis_pakai_saat_lapor' => false,
                    'verified_by'               => $user->id,
                    'verified_at'               => now(),
                ];
                if (Schema::connection('mysql')->hasColumn('permintaan_barangs', 'alasan_penolakan_pengembalian')) {
                    $rejectUpdate['alasan_penolakan_pengembalian'] = $alasan;
                }
                if (Schema::connection('mysql')->hasColumn('permintaan_barangs', 'satuan_dikembalikan')) {
                    $rejectUpdate['satuan_dikembalikan'] = null;
                }
                $locked->update($rejectUpdate);

                AktivitasLogger::catat(
                    AktivitasGudang::MODUL_PERMINTAAN,
                    'tolak_kembali',
                    "Permintaan #{$locked->id}: Bukti pengembalian '{$locked->barang?->nama_barang}' ditolak oleh {$user->name} (" . ($user->role_label ?? $user->role) . "). Alasan: {$alasan}. Pemohon diminta mengirim ulang bukti yang sesuai.",
                    AktivitasGudang::MUTASI_NETRAL,
                    $locked->barang_id,
                    $locked->barang?->nama_barang,
                    null,
                    null,
                    $locked->barang?->kode_barang,
                    null,
                    null,
                    null,
                    "REQ #{$locked->id}"
                );

                return redirect()->route('permintaan.index')
                    ->with('success', 'Bukti pengembalian ditolak. Status dikembalikan ke "Barang Diambil" agar pemohon mengirim ulang bukti yang sesuai.');
            });
        }

        if ($action === 'close') {
            if ($permintaan->status !== PermintaanBarang::STATUS_BARANG_DIKEMBALIKAN) {
                return redirect()->route('permintaan.index')->with('error', "Permintaan #{$permintaan->id} hanya dapat diselesaikan setelah barang dikembalikan (status saat ini: {$permintaan->status}).");
            }
            $permintaan->closeRequest();

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'selesai',
                "Permintaan #{$permintaan->id} ditutup/diselesaikan oleh {$user->name} (" . ($user->role_label ?? $user->role) . ").",
                AktivitasGudang::MUTASI_NETRAL,
                $permintaan->barang_id,
                $permintaan->barang?->nama_barang,
                null,
                null,
                $permintaan->barang?->kode_barang,
                null,
                null,
                null,
                "REQ #{$permintaan->id}"
            );

            return redirect()->route('permintaan.index')->with('success', 'Permintaan selesai. Forum diskusi akan berakhir dalam 3 hari.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }

    // ─── Aksi untuk pemohon (requester) ──────────────────────────────────────
    private function handleRequesterActions(Request $request, PermintaanBarang $permintaan, $action)
    {
        if ($action === 'cancel' && in_array($permintaan->status, [
            PermintaanBarang::STATUS_MENUNGGU_APPROVAL,
            PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN,
            PermintaanBarang::STATUS_PENDING,
        ])) {
            $permintaan->update([
                'status'        => PermintaanBarang::STATUS_DIBATALKAN,
                'closed_at'     => now(),
                'forum_ends_at' => now()->addDays(3),
            ]);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'batalkan',
                "Permintaan #{$permintaan->id} dibatalkan sendiri oleh pemohon " . Auth::user()->name . '.',
                AktivitasGudang::MUTASI_NETRAL,
                $permintaan->barang_id,
                $permintaan->barang?->nama_barang,
                null,
                null,
                $permintaan->barang?->kode_barang,
                null,
                null,
                null,
                "REQ #{$permintaan->id}"
            );

            return redirect()->route('permintaan.index')->with('success', 'Permintaan dibatalkan.');
        }

        if ($action === 'pickup') {
            if ($permintaan->status !== PermintaanBarang::STATUS_MENUNGGU_PENGAMBILAN) {
                return redirect()->route('permintaan.index')->with('error', "Pengambilan untuk permintaan #{$permintaan->id} sudah diproses sebelumnya (status saat ini: {$permintaan->status}).");
            }

            if ($permintaan->jadwal_pengambilan && \Carbon\Carbon::parse($permintaan->jadwal_pengambilan)->endOfDay()->isPast()) {
                $permintaan->update([
                    'status'      => PermintaanBarang::STATUS_PENDING,
                    'pending_at'  => now(),
                    'catatan_pic' => ($permintaan->catatan_pic ? $permintaan->catatan_pic . "\n" : '') .
                        '[Sistem] Pengambilan melewati jadwal. Menunggu penjadwalan ulang dari PIC.',
                ]);
                return redirect()->route('permintaan.index')
                    ->with('error', 'Jadwal pengambilan sudah terlewat. Permintaan masuk status Pending, hubungi PIC untuk jadwal ulang.');
            }

            $request->validate(['foto_pengambilan' => 'required|image|mimes:jpeg,png,jpg|max:5120']);
            $fotoPath = $request->file('foto_pengambilan')->store('pengambilan', 'public');

            return $this->fifoService->handleVerifyPickup($permintaan, $fotoPath);
        }

        if ($action === 'return') {
            if ($permintaan->status !== PermintaanBarang::STATUS_BARANG_DIAMBIL) {
                return redirect()->route('permintaan.index')->with('error', "Laporan pengembalian permintaan #{$permintaan->id} tidak valid untuk status '{$permintaan->status}'.");
            }

            $isHabis = $request->boolean('is_habis_pakai_saat_lapor');
            $rules   = ['foto_pengembalian' => 'required|image|mimes:jpeg,png,jpg|max:5120'];

            $jumlahDikembalikan  = null;
            $satuanDikembalikan  = null;

            if (!$isHabis) {
                $parsedReturn = StockFormatter::parseNumberInput($request->input('jumlah_dikembalikan'));
                if ($parsedReturn !== null) {
                    $request->merge(['jumlah_dikembalikan' => $parsedReturn]);
                }
                $rules['kondisi_pengembalian'] = 'required|string|max:100';
                $rules['jumlah_dikembalikan']  = 'required|numeric|gt:0';
                $rules['satuan_dikembalikan']  = 'nullable|string|max:50';
            }

            $request->validate($rules);

            if (!$isHabis) {
                $jumlahDikembalikan = round((float) $request->jumlah_dikembalikan, 12);
                $satuanDikembalikan = strtolower(trim((string) ($request->satuan_dikembalikan ?: $permintaan->satuan_diminta)));
                $dimintaSatuan      = strtolower(trim((string) $permintaan->satuan_diminta));

                $mult = SatuanKonversi::getMultiplier($permintaan->barang?->kategori, $satuanDikembalikan, $dimintaSatuan);
                if ($mult === null || $mult <= 0) {
                    return back()->with('error', 'Satuan pengembalian (' . strtoupper($satuanDikembalikan) . ') belum memiliki aturan konversi ke ' . strtoupper($dimintaSatuan) . '.');
                }

                $equivalentInDiminta = round($jumlahDikembalikan * $mult, 12);
                if ($equivalentInDiminta > (float) $permintaan->jumlah + 1e-11) {
                    $maxInReturnUnit = StockFormatter::formatDecimal((float) $permintaan->jumlah / $mult);
                    return back()->with('error', 'Jumlah dikembalikan melebihi jumlah yang diambil (maksimal ' . $maxInReturnUnit . ' ' . strtoupper($satuanDikembalikan) . ').');
                }
            }

            PermintaanBarang::ensureTrackingSchema();
            $fotoPath = $request->file('foto_pengembalian')->store('pengembalian', 'public');

            $returnUpdate = [
                'status'                    => PermintaanBarang::STATUS_VERIFIKASI_PENGEMBALIAN,
                'foto_pengembalian'         => $fotoPath,
                'is_habis_pakai_saat_lapor' => $isHabis,
                'kondisi_pengembalian'      => $isHabis ? 'Habis Terpakai' : $request->kondisi_pengembalian,
                'jumlah_dikembalikan'       => $isHabis ? 0 : $jumlahDikembalikan,
            ];
            if (Schema::connection('mysql')->hasColumn('permintaan_barangs', 'satuan_dikembalikan')) {
                $returnUpdate['satuan_dikembalikan'] = $isHabis ? null : $satuanDikembalikan;
            }
            if (Schema::connection('mysql')->hasColumn('permintaan_barangs', 'alasan_penolakan_pengembalian')) {
                $returnUpdate['alasan_penolakan_pengembalian'] = null;
            }
            $permintaan->update($returnUpdate);

            $returnLabel = $isHabis
                ? 'Habis Total'
                : (StockFormatter::formatDecimal($jumlahDikembalikan) . ' ' . strtoupper($satuanDikembalikan) . ' — ' . $request->kondisi_pengembalian);

            AktivitasLogger::catat(
                AktivitasGudang::MODUL_PERMINTAAN,
                'lapor_kembali',
                "Permintaan #{$permintaan->id}: Pemohon " . Auth::user()->name . " melaporkan pengembalian ({$returnLabel}). Menunggu verifikasi PIC.",
                AktivitasGudang::MUTASI_NETRAL,
                $permintaan->barang_id,
                $permintaan->barang?->nama_barang,
                $isHabis ? 0 : $jumlahDikembalikan,
                $isHabis ? $permintaan->satuan_diminta : $satuanDikembalikan,
                $permintaan->barang?->kode_barang,
                null,
                null,
                null,
                "REQ #{$permintaan->id}"
            );

            return redirect()->route('permintaan.index')
                ->with('success', 'Laporan pengembalian dikirim! Menunggu verifikasi PIC.');
        }

        return back()->with('error', 'Aksi tidak valid.');
    }
}
