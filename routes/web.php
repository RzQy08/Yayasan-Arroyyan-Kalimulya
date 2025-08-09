
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\StatisticController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\SditController;
use App\Http\Controllers\KbitController;
use App\Http\Controllers\TkitController;
use App\Http\Controllers\TpqController;
use App\Http\Controllers\RtaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SistemController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\SistemLanjutanController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ManajemenBeritaController;
use App\Http\Controllers\FasdanPesController;
use App\Http\Controllers\NavigationController;
use App\Http\Controllers\Content\LokasiController;
use App\Http\Controllers\WhatsAppSettingsController;
use App\Http\Controllers\AdminProfilController;

Route::get('/', [HomeController::class, 'index'])->name('#');

Route::resource('announcements', AnnouncementController::class);
Route::resource('features', FeatureController::class);
Route::resource('statistics', StatisticController::class);

// Route untuk halaman tentang kami
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');

// API Routes untuk data tentang kami
Route::prefix('api/tentang')->group(function () {
    Route::get('/sejarah', [TentangController::class, 'getSejarah']);
    Route::get('/dokumentasi', [TentangController::class, 'getDokumentasi']);
});

Route::get('/struktur', [StrukturController::class, 'index'])->name('struktur');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/gallery/{slug}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('/gallery/{id}', [GalleryController::class, 'show'])->name('detail_aktivitas');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita');

Route::get('/sdit', [SditController::class, 'index'])->name('sdit');

Route::get('/kbit', [KbitController::class, 'index'])->name('kbit');

Route::get('/tkit', [TkitController::class, 'index'])->name('tkit');

Route::get('/tpq', [TpqController::class, 'index'])->name('tpq');

Route::get('/rta', [RtaController::class, 'index'])->name('rta');

// PPDB
Route::get('/ppdb', [HomeController::class, 'ppdbindex'])->name('ppdb.index');
Route::get('/ppdb/login', [HomeController::class, 'ppdblogin'])->name('ppdb.login');
Route::get('/ppdb/sdit', function () {
    return view('ppdb_sdit');
});
Route::get('/ppdb/tkit', function () {
    return view('ppdb_tkit');
});
Route::get('/ppdb/kbit', function () {
    return view('ppdb_kbit');
});

// Admin
Route::prefix('admin')->group(function () {
    // Login Routes
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::get('/login', function () {
        return view('admin.login');
    })->name('admin.login');

    // Logout Route
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Protected Routes
    Route::middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('content.dashboard');
        Route::get('/pendaftar', [ContentController::class, 'pendaftar'])->name('content.pendaftar');
        Route::get('/pendaftar/{id}', [ContentController::class, 'show'])->name('content.pendaftar.show');
        Route::get('/pendaftar/{id}/edit', [ContentController::class, 'edit'])->name('content.pendaftar.edit');
        Route::put('/pendaftar/{id}', [ContentController::class, 'update'])->name('content.pendaftar.update');
        Route::delete('/pendaftar/{id}', [ContentController::class, 'destroy'])->name('content.pendaftar.destroy');
        Route::get('/pendaftar/export', [ContentController::class, 'export'])->name('content.pendaftar.export');
        Route::get('/jadwal', [ScheduleController::class, 'index'])->name('content.jadwal');
        Route::get('/jadwal/create', [ScheduleController::class, 'create'])->name('content.jadwal.create');
        Route::post('/jadwal', [ScheduleController::class, 'store'])->name('content.jadwal.store');
        Route::get('/jadwal/{id}/edit', [ScheduleController::class, 'edit'])->name('content.jadwal.edit');
        Route::put('/jadwal/{id}', [ScheduleController::class, 'update'])->name('content.jadwal.update');
        Route::delete('/jadwal/{id}', [ScheduleController::class, 'destroy'])->name('content.jadwal.destroy');
        Route::get('/jadwal/export', [ScheduleController::class, 'export'])->name('content.jadwal.export');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('content.laporan');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('content.laporan.export');
        Route::get('/laporan/download/{id}', [LaporanController::class, 'download'])->name('content.laporan.download');

        // Sistem Routes
        Route::get('/sistem', [SistemController::class, 'index'])->name('content.sistem');

        // Dynamic Tentang Routes
        Route::get('/sistem/tentang/{program}/create', [SistemController::class, 'createTentang'])->name('content.sistem.tentang.create');
        Route::post('/sistem/tentang/{program}', [SistemController::class, 'storeTentang'])->name('content.sistem.tentang.store');
        Route::get('/sistem/tentang/{program}/{id}/edit', [SistemController::class, 'editTentang'])->name('content.sistem.tentang.edit');
        Route::put('/sistem/tentang/{program}/{id}', [SistemController::class, 'updateTentang'])->name('content.sistem.tentang.update');
        Route::delete('/sistem/tentang/{program}/{id}', [SistemController::class, 'destroyTentang'])->name('content.sistem.tentang.destroy');

        // Gallery Routes
        Route::get('/sistem/gallery/create', [SistemController::class, 'createGallery'])->name('content.sistem.gallery.create');
        Route::post('/sistem/gallery', [SistemController::class, 'store'])->name('content.sistem.gallery.store');
        Route::get('/sistem/gallery/{id_galeri}/edit', [SistemController::class, 'editGallery'])->name('content.sistem.gallery.edit');
        Route::put('/sistem/gallery/{id_galeri}', [SistemController::class, 'updateGallery'])->name('content.sistem.gallery.update');
        Route::delete('/sistem/gallery/{id_galeri}', [SistemController::class, 'destroyGallery'])->name('content.sistem.gallery.destroy');
        Route::delete('/sistem/gallery/foto/{id_foto}', [SistemController::class, 'destroyGalleryFoto'])->name('content.sistem.gallery.foto.destroy');

        // Yayasan Profil Routes
        Route::get('/profil/create', [SistemController::class, 'createProfil'])->name('content.sistem.profil.create');
        Route::post('/profil', [SistemController::class, 'updateProfil'])->name('content.sistem.profil.store'); // Using updateProfil for both create and update
        Route::get('/profil/edit', [SistemController::class, 'editProfil'])->name('content.sistem.profil.edit');
        Route::put('/profil', [SistemController::class, 'updateProfil'])->name('content.sistem.profil.update');

        // Yayasan Sejarah Routes
        Route::get('/sejarah/create', [SistemController::class, 'createSejarah'])->name('content.sistem.sejarah.create');
        Route::post('/sejarah', [SistemController::class, 'storeSejarah'])->name('content.sistem.sejarah.store');
        Route::get('/sejarah/{id}/edit', [SistemController::class, 'editSejarah'])->name('content.sistem.sejarah.edit');
        Route::put('/sejarah/{id}', [SistemController::class, 'updateSejarah'])->name('content.sistem.sejarah.update');
        Route::delete('/sejarah/{id}', [SistemController::class, 'destroySejarah'])->name('content.sistem.sejarah.destroy');

        // Yayasan Misi Routes
        Route::get('/misi/create', [SistemController::class, 'createMisi'])->name('content.sistem.misi.create');
        Route::post('/misi', [SistemController::class, 'storeMisi'])->name('content.sistem.misi.store');
        Route::get('/misi/{id}/edit', [SistemController::class, 'editMisi'])->name('content.sistem.misi.edit');
        Route::put('/misi/{id}', [SistemController::class, 'updateMisi'])->name('content.sistem.misi.update');
        Route::delete('/misi/{id}', [SistemController::class, 'destroyMisi'])->name('content.sistem.misi.destroy');

        // Yayasan Tujuan Routes
        Route::get('/tujuan/create', [SistemController::class, 'createTujuan'])->name('content.sistem.tujuan.create');
        Route::post('/tujuan', [SistemController::class, 'storeTujuan'])->name('content.sistem.tujuan.store');
        Route::get('/tujuan/{id}/edit', [SistemController::class, 'editTujuan'])->name('content.sistem.tujuan.edit');
        Route::put('/tujuan/{id}', [SistemController::class, 'updateTujuan'])->name('content.sistem.tujuan.update');
        Route::delete('/tujuan/{id}', [SistemController::class, 'destroyTujuan'])->name('content.sistem.tujuan.destroy');

        // Yayasan Strategi Routes
        Route::get('/strategi/create', [SistemController::class, 'createStrategi'])->name('content.sistem.strategi.create');
        Route::post('/strategi', [SistemController::class, 'storeStrategi'])->name('content.sistem.strategi.store');
        Route::get('/strategi/{id}/edit', [SistemController::class, 'editStrategi'])->name('content.sistem.strategi.edit');
        Route::put('/strategi/{id}', [SistemController::class, 'updateStrategi'])->name('content.sistem.strategi.update');
        Route::delete('/strategi/{id}', [SistemController::class, 'destroyStrategi'])->name('content.sistem.strategi.destroy');

        // Yayasan Pengurus Routes
        Route::get('/pengurus/create', [SistemController::class, 'createPengurus'])->name('content.sistem.pengurus.create');
        Route::post('/pengurus', [SistemController::class, 'storePengurus'])->name('content.sistem.pengurus.store');
        Route::get('/pengurus/{id}/edit', [SistemController::class, 'editPengurus'])->name('content.sistem.pengurus.edit');
        Route::put('/pengurus/{id}', [SistemController::class, 'updatePengurus'])->name('content.sistem.pengurus.update');
        Route::delete('/pengurus/{id}', [SistemController::class, 'destroyPengurus'])->name('content.sistem.pengurus.destroy');

        // Yayasan Pendiri Routes
        Route::get('/pendiri/create', [SistemController::class, 'createPendiri'])->name('content.sistem.pendiri.create');
        Route::post('/pendiri', [SistemController::class, 'storePendiri'])->name('content.sistem.pendiri.store');
        Route::get('/pendiri/{id}/edit', [SistemController::class, 'editPendiri'])->name('content.sistem.pendiri.edit');
        Route::put('/pendiri/{id}', [SistemController::class, 'updatePendiri'])->name('content.sistem.pendiri.update');
        Route::delete('/pendiri/{id}', [SistemController::class, 'destroyPendiri'])->name('content.sistem.pendiri.destroy');


        // Manajemen Berita Routes
        Route::get('/content/berita', [ManajemenBeritaController::class, 'index'])->name('content.berita');
        Route::get('/content/berita/create', [ManajemenBeritaController::class, 'create'])->name('content.berita.create');
        Route::post('/content/berita', [ManajemenBeritaController::class, 'store'])->name('content.berita.store');
        Route::get('/content/berita/{id_berita}/edit', [ManajemenBeritaController::class, 'edit'])->name('content.berita.edit');
        Route::put('/content/berita/{id_berita}', [ManajemenBeritaController::class, 'update'])->name('content.berita.update');
        Route::delete('/content/berita/{id_berita}', [ManajemenBeritaController::class, 'destroy'])->name('content.berita.destroy');
        Route::delete('/content/berita/galeri/{id_galeri}', [ManajemenBeritaController::class, 'destroyGaleri'])->name('content.berita.galeri.destroy');

        // Fasilitas dan Pesan Routes
        Route::get('/content/fasilitasdanpesan', [FasdanPesController::class, 'index'])->name('content.fasilitasdanpesan');
        Route::post('/content/fasilitas', [FasdanPesController::class, 'storeFasilitas'])->name('content.fasilitas.store');
        Route::put('/content/fasilitas/{id}', [FasdanPesController::class, 'updateFasilitas'])->name('content.fasilitas.update');
        Route::delete('/content/fasilitas/{id}', [FasdanPesController::class, 'destroyFasilitas'])->name('content.fasilitas.destroy');
        Route::get('/content/fasilitas/{id}', [FasdanPesController::class, 'getFasilitas'])->name('content.fasilitas.get');
        Route::post('/content/pesan', [FasdanPesController::class, 'storeMessage'])->name('content.pesan.store');
        Route::put('/content/pesan/{id}', [FasdanPesController::class, 'updateMessage'])->name('content.pesan.update');
        Route::delete('/content/pesan/{id}', [FasdanPesController::class, 'destroyMessage'])->name('content.pesan.destroy');
        Route::get('/content/pesan/{id}', [FasdanPesController::class, 'getMessage'])->name('content.pesan.get');

        Route::get('/content/sistemlanjutan', [SistemLanjutanController::class, 'index'])->name('content.sistemlanjutan');
        Route::get('/content/sistem/create', [SistemLanjutanController::class, 'create'])->name('content.sistem.create');
        Route::post('/content/sistem', [SistemLanjutanController::class, 'store'])->name('content.sistem.store');
        Route::get('/content/sistem/{id}/edit', [SistemLanjutanController::class, 'edit'])->name('content.sistem.edit');
        Route::put('/content/sistem/{id}', [SistemLanjutanController::class, 'update'])->name('content.sistem.update');
        Route::delete('/content/sistem/{id}', [SistemLanjutanController::class, 'destroy'])->name('content.sistem.destroy');
        Route::post('/content/sistem/{id}/change-card-type', [SistemLanjutanController::class, 'changeCardType'])->name('content.sistem.change-card-type');
        Route::post('/content/sistem/update-order', [SistemLanjutanController::class, 'updateOrder'])->name('content.sistem.update-order');

        Route::get('/navigasi', [NavigationController::class, 'index'])->name('content.navigasi');
        Route::put('/navigasi/brand', [NavigationController::class, 'updateBrand'])->name('content.navigasi.updateBrand');
        Route::post('/navigasi/menu', [NavigationController::class, 'createMenuItem'])->name('content.navigasi.createMenuItem');
        Route::put('/navigasi/menu/{id}', [NavigationController::class, 'updateMenuItem'])->name('content.navigasi.updateMenuItem');
        Route::delete('/navigasi/menu/{id}', [NavigationController::class, 'deleteMenuItem'])->name('content.navigasi.deleteMenuItem');
        Route::post('/navigasi/program', [NavigationController::class, 'createProgram'])->name('content.navigasi.createProgram');
        Route::put('/navigasi/program/{id}', [NavigationController::class, 'updateProgram'])->name('content.navigasi.updateProgram');
        Route::delete('/navigasi/program/{id}', [NavigationController::class, 'deleteProgram'])->name('content.navigasi.deleteProgram');

        // Lokasi Routes
        Route::get('/content/lokasimanajemen', [LokasiController::class, 'index'])->name('content.lokasi');
        Route::post('/content/lokasimanajemen', [LokasiController::class, 'store'])->name('content.lokasi.store');
        Route::put('/content/lokasimanajemen/{id}', [LokasiController::class, 'update'])->name('content.lokasi.update');
        Route::delete('/content/lokasimanajemen/{id}', [LokasiController::class, 'destroy'])->name('content.lokasi.destroy');

        Route::get('/admin/whatsapp-settings', [WhatsAppSettingsController::class, 'index'])->name('content.whatsapp_settings');
        Route::put('/admin/whatsapp-settings', [WhatsAppSettingsController::class, 'update'])->name('whatsapp.settings.update');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('content.pengaturan');
        Route::post('/pengaturan', [PengaturanController::class, 'store'])->name('content.pengaturan.store');
        Route::get('/pengaturan/{id}/edit', [PengaturanController::class, 'edit'])->name('content.pengaturan.edit');
        Route::put('/pengaturan/{id}', [PengaturanController::class, 'update'])->name('content.pengaturan.update');
        Route::delete('/pengaturan/{id}', [PengaturanController::class, 'destroy'])->name('content.pengaturan.destroy');
        Route::get('/pengaturan/{id}/set-active', [PengaturanController::class, 'setActive'])->name('content.pengaturan.setActive');

        Route::get('/admin/profil', [AdminProfilController::class, 'index'])->name('content.profiladmin');
        Route::put('/admin/profil', [AdminProfilController::class, 'update'])->name('content.profiladmin.update');
    });
});