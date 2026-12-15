<?php

use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminPlantController;
use App\Http\Controllers\Admin\DasborController;
use App\Http\Controllers\Admin\GudangBatchController;
use App\Http\Controllers\Admin\GudangController;
use App\Http\Controllers\Admin\KategoriBarangController;
use App\Http\Controllers\Admin\LokasiBarangController;
use App\Http\Controllers\Admin\AktivitasGudangController;
use App\Http\Controllers\Admin\PermintaanChatController;
use App\Http\Controllers\Admin\PermintaanController;
use App\Http\Controllers\Admin\PermintaanStatusController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\SatuanController;
use App\Http\Controllers\Admin\WebController;
use App\Http\Controllers\Admin\WebCrudController;
use App\Http\Controllers\Pengunjung\BeritaController;
use App\Http\Controllers\Pengunjung\PublicController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

// Rute Autentikasi SSO Terpadu dari Portal Hub 
Route::get('/hub-auth', function (\Illuminate\Http\Request $request) {
    $email = $request->query('email');
    $ts = $request->query('ts');
    $target = $request->query('target', '/dasbor');
    $sig = $request->query('sig');

    $secret = 'tsth2_shared_secret_hub_auth_2024';
    $expected = hash_hmac('sha256', "{$email}|{$ts}|{$target}", $secret);

    if (abs(time() - (int)$ts) > 300 || !hash_equals($expected, (string)$sig)) {
        return redirect()->route('login')->with('error', 'Sesi autentikasi SSO kadaluarsa atau tidak valid.');
    }

    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) {
        try {
            $cred = \App\Models\UserCredential::where('email', $email)->orWhere('username', $email)->first();
            if ($cred && $cred->user_id) {
                $user = \App\Models\User::find($cred->user_id);
            }
        } catch (\Throwable $e) {
        }
    }
    if (!$user) {
        return redirect()->route('login')->with('error', 'Akun tidak ditemukan di Warehouse.');
    }

    \Illuminate\Support\Facades\Auth::login($user, false);
    $request->session()->regenerate();
    $request->session()->put('auth_last_activity_at', time());

    return redirect($target);
})->name('hub.auth');

Route::get('/sso-jump', function (\Illuminate\Http\Request $request) {
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login');
    }
    $portal = $request->query('portal', 'pengunjung');
    $target = $request->query('target', '/');
    $secret = 'tsth2_shared_secret_hub_auth_2024';
    $ts = time();
    $sig = hash_hmac('sha256', "{$user->email}|{$ts}|{$target}", $secret);
    $query = http_build_query([
        'email'  => $user->email,
        'ts'     => $ts,
        'target' => $target,
        'sig'    => $sig,
    ]);

    $baseUrl = match($portal) {
        'logbook'    => \App\Services\TsthUrl::logbook(),
        'warehouse'  => \App\Services\TsthUrl::gudang(),
        'katalog'    => \App\Services\TsthUrl::katalog(),
        'pengunjung' => \App\Services\TsthUrl::pengunjung(),
        default      => url('/'),
    };

    return redirect()->away($baseUrl . '/hub-auth?' . $query);
})->middleware('auth')->name('sso.jump');

// Pengaturan Bahasa
Route::get('/lang/{locale}', [PublicController::class, 'switchLanguage'])->name('lang.switch');

// Halaman Utama Sistem Warehouse
Route::get('/', function () {
    return auth()->check() ? redirect()->route('gudang') : redirect()->route('login');
})->name('home');

// Pengalihan Halaman Publik Pengunjung ke Portal Utama 
Route::get('/profil-tsth2', fn() => redirect()->away(rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/') . '/profil-tsth2'))->name('profil-public');
Route::get('/layanan', fn() => redirect()->away(rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/') . '/layanan'))->name('layanan');
Route::get('/penelitian', fn() => redirect()->away(rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/') . '/penelitian'))->name('penelitian');
Route::get('/penelitian/{id}', fn($id) => redirect()->away(rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/') . '/penelitian/' . $id))->name('penelitian.show');
Route::get('/berita', fn() => redirect()->away(rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/') . '/berita'))->name('berita');
Route::get('/berita/{slug}', fn($slug) => redirect()->away(rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/') . '/berita/' . $slug))->name('berita.show');
Route::get('/galeri', fn() => redirect()->away(rtrim(config('app.url_pengunjung', env('URL_PENGUNJUNG', 'http://localhost:8000')), '/') . '/galeri'))->name('galeri');

// Katalog Tanaman (Publik) -> Terintegrasi ke Subdomain Katalog (:8003)
Route::get('/katalog-tanaman', function () {
    return redirect()->away(rtrim(config('app.url_katalog', env('URL_KATALOG', 'http://localhost:8003')), '/'));
})->name('katalog');

Route::get('/katalog-tanaman/koleksi', function () {
    return redirect()->away(rtrim(config('app.url_katalog', env('URL_KATALOG', 'http://localhost:8003')), '/') . '/collection');
})->name('collection');

Route::get('/katalog-tanaman/tanaman/{slug}', function ($slug) {
    return redirect()->away(rtrim(config('app.url_katalog', env('URL_KATALOG', 'http://localhost:8003')), '/') . '/plant/' . $slug);
})->name('plant.show');

// Dashboard Utama
Route::get('/dasbor', [DasborController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dasbor');

// Manajemen Web (Admin & Web Admin)
Route::middleware(['auth', 'role:web_admin|admin'])->group(function () {
    Route::get('/web-management/home',       [WebController::class, 'home'])->name('web.management.home');
    Route::get('/web-management/penelitian', [WebController::class, 'penelitian'])->name('web.management.penelitian');
    Route::get('/web-management/katalog',    [WebController::class, 'katalog'])->name('web.management.katalog');
    Route::get('/web-management/berita',     [WebController::class, 'berita'])->name('web.management.berita');
    Route::get('/web-management/galeri',     [WebController::class, 'galeri'])->name('web.management.galeri');
    Route::get('/web-management/layout',     [WebController::class, 'layout'])->name('web.management.layout');
    Route::put('/web-management',            [WebController::class, 'update'])->name('web.management.update');

    Route::resource('admin/plants', AdminPlantController::class)->except(['show'])->names('admin.plants');
    Route::resource('admin/categories', AdminCategoryController::class)->except(['create', 'show', 'destroy'])->names('admin.categories');

    Route::post('/web-management/home-backgrounds',            [WebCrudController::class, 'storeLatarBeranda'])->name('web.management.home_bg.store');
    Route::delete('/web-management/home-backgrounds/{id}',     [WebCrudController::class, 'destroyLatarBeranda'])->name('web.management.home_bg.destroy');
    Route::post('/web-management/about-bullets',               [WebCrudController::class, 'storePoinTentang'])->name('web.management.about.store');
    Route::delete('/web-management/about-bullets/{id}',        [WebCrudController::class, 'destroyPoinTentang'])->name('web.management.about.destroy');
    Route::post('/web-management/penelitian',                  [WebCrudController::class, 'storePenelitian'])->name('web.management.penelitian.store');
    Route::put('/web-management/penelitian/{id}',              [WebCrudController::class, 'updatePenelitian'])->name('web.management.penelitian.update');
    Route::delete('/web-management/penelitian/{id}',           [WebCrudController::class, 'destroyPenelitian'])->name('web.management.penelitian.destroy');
    Route::post('/web-management/berita',                      [WebCrudController::class, 'storeBerita'])->name('web.management.berita.store');
    Route::put('/web-management/berita/{id}',                  [WebCrudController::class, 'updateBerita'])->name('web.management.berita.update');
    Route::delete('/web-management/berita/{id}',               [WebCrudController::class, 'destroyBerita'])->name('web.management.berita.destroy');
    Route::post('/web-management/galeri',                      [WebCrudController::class, 'storeGaleri'])->name('web.management.galeri.store');
    Route::put('/web-management/galeri/{id}',                  [WebCrudController::class, 'updateGaleri'])->name('web.management.galeri.update');
    Route::delete('/web-management/galeri/{id}',               [WebCrudController::class, 'destroyGaleri'])->name('web.management.galeri.destroy');
    Route::delete('/web-management/galeri/{id}/photo/{index}', [WebCrudController::class, 'destroyPhoto'])->name('web.management.galeri.destroyPhoto');
});

// Gudang (Hanya PIC Warehouse Gudang GA & PIC Lab RdI)
Route::middleware(['auth', 'role:pic_gudang|pic_lab'])->group(function () {
    Route::post('/gudang/kategori',              [KategoriBarangController::class, 'store'])->name('gudang.kategori.store');
    Route::delete('/gudang/kategori/{id}',       [KategoriBarangController::class, 'destroy'])->name('gudang.kategori.destroy');

    Route::post('/gudang/lokasi',                [LokasiBarangController::class, 'store'])->name('gudang.lokasi.store');
    Route::delete('/gudang/lokasi/{id}',         [LokasiBarangController::class, 'destroy'])->name('gudang.lokasi.destroy');

    Route::get('/gudang/satuan',                 [SatuanController::class, 'index'])->name('satuan.index');
    Route::post('/gudang/satuan',                [SatuanController::class, 'store'])->name('satuan.store');
    Route::delete('/gudang/satuan/{id}',         [SatuanController::class, 'destroy'])->name('satuan.destroy');

    Route::post('/gudang/satuan/konversi',       [SatuanController::class, 'storeKonversi'])->name('satuan.konversi.store');
    Route::post('/gudang/satuan/preset-si',      [SatuanController::class, 'presetSi'])->name('satuan.preset.si');
    Route::post('/gudang/satuan/bulk-konversi',  [SatuanController::class, 'bulkStoreKonversi'])->name('satuan.konversi.bulk');
    Route::delete('/gudang/satuan/konversi/{id}',[SatuanController::class, 'destroyKonversi'])->name('satuan.konversi.destroy');

    Route::get('/gudang/create',                 [GudangController::class, 'create'])->name('gudang.create');
    Route::post('/gudang',                       [GudangController::class, 'store'])->name('gudang.store');
    Route::get('/gudang/{id}/edit',              [GudangController::class, 'edit'])->name('gudang.edit');
    Route::put('/gudang/{id}',                   [GudangController::class, 'update'])->name('gudang.update');
    Route::delete('/gudang/{id}',                [GudangController::class, 'destroy'])->name('gudang.destroy');

    Route::post('/gudang/{id}/batch',            [GudangBatchController::class, 'addBatch'])->name('gudang.batch.store');
    Route::post('/gudang/batch/{batch_no}/item', [GudangBatchController::class, 'addItemToBatch'])->name('gudang.batch.item.store');
    Route::delete('/gudang/batch/{batch_id}',    [GudangBatchController::class, 'destroyBatch'])->name('gudang.batch.destroy');
    Route::delete('/gudang/batch-item/{item_id}',[GudangBatchController::class, 'destroyBatchItem'])->name('gudang.batch.item.destroy');
});

// Gudang (Semua Pengguna Terautentikasi - Lihat Saja)
Route::middleware(['auth'])->group(function () {
    Route::get('/gudang',                    [GudangController::class, 'index'])->name('gudang');
    Route::get('/gudang/aktivitas',          [AktivitasGudangController::class, 'index'])->name('gudang.aktivitas');
    Route::get('/gudang/aktivitas/export',   [AktivitasGudangController::class, 'export'])->name('gudang.aktivitas.export');
    Route::get('/gudang/export',             [GudangController::class, 'export'])->name('gudang.export');
    Route::get('/api/satuan/{kategori}',     [SatuanController::class, 'byKategori'])->name('satuan.by.kategori');
    Route::get('/gudang/{id}',               [GudangController::class, 'show'])->name('gudang.show');
});

// Permintaan Barang
Route::middleware(['auth'])->group(function () {
    Route::get('/permintaan',             [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::get('/permintaan/create',      [PermintaanController::class, 'create'])->name('permintaan.create');
    Route::post('/permintaan',            [PermintaanController::class, 'store'])->name('permintaan.store');
    Route::put('/permintaan/{id}/status', [PermintaanStatusController::class, 'updateStatus'])->name('permintaan.status.update');
    Route::get('/permintaan/{id}/chat',   [PermintaanChatController::class, 'getChat'])->name('permintaan.chat.get');
    Route::post('/permintaan/{id}/chat',  [PermintaanChatController::class, 'storeChat'])->name('permintaan.chat.store');
    Route::get('/csrf-token',             fn () => response()->json(['token' => csrf_token()]))->name('csrf.token');
});

// Pintasan & Integrasi Layanan Terpisah
Route::redirect('/admin', '/dasbor')->name('admin.shortcut');
Route::redirect('/admin/login', '/login')->name('admin.login.shortcut');
Route::redirect('/gudang/login', '/login')->name('gudang.login.shortcut');

Route::middleware(['auth'])->group(function () {
    Route::get('/catatan', [DasborController::class, 'logbook'])->name('catatan');
});

// Profil Akun & Notifikasi Terhubung Lintas Portal
Route::middleware('auth')->group(function () {
    Route::get('/profil',    [ProfilController::class, 'edit'])->name('profil.edit');
    Route::patch('/profil',  [ProfilController::class, 'update'])->name('profil.update');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');

    Route::get('/notifications/summary',     [NotificationController::class, 'summary'])->name('notifications.summary');
    Route::post('/notifications/read-key',   [NotificationController::class, 'markKeyAsRead'])->name('notifications.read-key');
    Route::post('/notifications/read-all',   [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read',  [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

require __DIR__.'/auth.php';