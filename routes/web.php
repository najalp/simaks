<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

// ============================================
// 1. IMPORT SEMUA CONTROLLER
// ============================================

// Frontend / Public
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController as WebAboutController;
use App\Http\Controllers\Web\PelatihController as WebPelatihController;
use App\Http\Controllers\Web\ArticleController as WebArticleController;
use App\Http\Controllers\Web\AtletController as WebAtletController;
use App\Http\Controllers\Web\CaborController as WebCaborController;
use App\Http\Controllers\Web\EventController as WebEventController;

// Auth & Profile
use App\Http\Controllers\ProfileController;

// Admin Utama
use App\Http\Controllers\Admin\DashboardController;

// Controller Admin Lainnya
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PemprovController;
use App\Http\Controllers\Admin\CaborController;
use App\Http\Controllers\Admin\CaborNomorController;
use App\Http\Controllers\Admin\CaborSpesialisController;

// Controller Atlet
use App\Http\Controllers\Admin\AtletController;
use App\Http\Controllers\Admin\AtletDocumentController;
use App\Http\Controllers\Admin\AtletHasilTesController; 
use App\Http\Controllers\Admin\AtletPrestasiController;
use App\Http\Controllers\Admin\AtletGrafikController;
use App\Http\Controllers\Admin\AtletFisikUmumController; 
use App\Http\Controllers\Admin\AtletKesehatanController;
use App\Http\Controllers\Admin\AtletPsikologiController; 
use App\Http\Controllers\Admin\AtletKategoriController;
use App\Http\Controllers\Admin\AtletKeterampilanController;

// Controller Kompetitor
use App\Http\Controllers\Admin\KompetitorController;
use App\Http\Controllers\Admin\KompetitorDocumentController;
use App\Http\Controllers\Admin\KompetitorHasilTesController;
use App\Http\Controllers\Admin\KompetitorPrestasiController;
use App\Http\Controllers\Admin\KompetitorGrafikController;
use App\Http\Controllers\Admin\KompetitorFisikUmumController;
use App\Http\Controllers\Admin\KompetitorFisikCaborController;
use App\Http\Controllers\Admin\KompetitorKeterampilanController;
use App\Http\Controllers\Admin\KompetitorKesehatanController;
use App\Http\Controllers\Admin\KompetitorPsikologiController;

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventCaborController;
use App\Http\Controllers\Admin\EventCaborNomorController;
use App\Http\Controllers\Admin\EventCaborNomorSpesialisController;
use App\Http\Controllers\Admin\EventCaborNomorSpesialisAtletController; 
use App\Http\Controllers\Admin\PelatihController;
use App\Http\Controllers\Admin\PelatihDokumenController;
use App\Http\Controllers\Admin\WasitController;
use App\Http\Controllers\Admin\TesController;
use App\Http\Controllers\Admin\TesKategoriController;
use App\Http\Controllers\Admin\TesKategoriJenisController;
use App\Http\Controllers\Admin\TesKeterampilanController;
use App\Http\Controllers\Admin\TesKategoriJenisItemController;
use App\Http\Controllers\Admin\RekamJejakKejuaraanController;
use App\Http\Controllers\Admin\RekamJejakJenisController;
use App\Http\Controllers\Admin\TesFisikCaborController;
use App\Http\Controllers\Admin\TesFisikUmumController;
use App\Http\Controllers\Admin\TesFisikUmumItemController;
use App\Http\Controllers\Admin\KategoriTesController;
use App\Http\Controllers\Admin\TenagaPendukungController;
use App\Http\Controllers\Admin\TenagaPendukungDokumenController;
use App\Http\Controllers\Admin\WasitDokumenController;

use App\Http\Controllers\Admin\MasterPeranPendukungController; 
use App\Http\Controllers\Admin\MasterLisensiController;
use App\Http\Controllers\Admin\MasterLisensiWasitController;

use App\Http\Controllers\Admin\ParameterTestController;
use App\Http\Controllers\Admin\HasilTestController;
use App\Http\Controllers\Admin\HasilTestRekapController;
use App\Http\Controllers\Admin\AtletCaborController;
use App\Http\Controllers\Admin\KategoriTesCaborController;

use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\FeaturedServiceController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AboutFeatureController;
use App\Http\Controllers\Admin\CallToActionController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ArticleController;

// Import LaporanController & AtletDashboard
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\AtletDashboardController;
use App\Http\Controllers\Admin\PengurusPbController;
use App\Http\Controllers\Admin\AccountToggleController;

// API & Models
use App\Http\Controllers\Api\WilayahController;
use App\Models\CaborNomor;
use App\Models\CaborSpesialis;

// ============================================
// 2. RUTE PUBLIC (GUEST)
// ============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [WebAboutController::class, 'index'])->name('about');
Route::get('/pelatih', [WebPelatihController::class, 'index'])->name('pelatihs');
Route::get('/pelatih/{id}/atlet', [WebPelatihController::class, 'showAtlet'])->name('pelatih.atlet');
Route::get('/atlet', [WebAtletController::class, 'index'])->name('atlet.index');
Route::get('/atlet/{id}', [WebAtletController::class, 'show'])->name('atlet.show');
Route::get('/cabor', [WebCaborController::class, 'index'])->name('cabor.index');
Route::get('/cabor/{id}', [WebCaborController::class, 'show'])->name('cabor.show')->where('id', '[0-9]+');
Route::get('/events', [WebEventController::class, 'index'])->name('events.index');
Route::get('/events/rekap', [WebEventController::class, 'show'])->name('events.show');
Route::get('/events/{id}/report', [WebEventController::class, 'report'])->name('events.report');
Route::get('/artikel', [WebArticleController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [WebArticleController::class, 'show'])->name('artikel.show');

// ============================================
// 3. AUTENTIKASI (BREEZE)
// ============================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/media', [ProfileController::class, 'updateMedia'])->name('profile.media.update');
});

require __DIR__.'/auth.php';

// ============================================
// 4. RUTE "SATU PINTU" (ADMIN PANEL)
// ============================================

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

Route::middleware(['auth', 'verified']) 
    ->prefix('admin')                      
    ->name('admin.')                       
    ->group(function () {

    // --- B. MANAJEMEN SISTEM (KHUSUS ADMIN) ---
    Route::middleware(['role:admin'])->group(function() {
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
        Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage.index');
        Route::put('/homepage', [HomepageController::class, 'update'])->name('homepage.update');
        Route::resource('featured-services', FeaturedServiceController::class);
        Route::get('/about', [AboutController::class, 'index'])->name('about.index');
        Route::put('/about', [AboutController::class, 'update'])->name('about.update');
        Route::resource('about-features', AboutFeatureController::class)->only(['store', 'update', 'destroy']);
        Route::get('/cta', [CallToActionController::class, 'index'])->name('cta.index');
        Route::put('/cta', [CallToActionController::class, 'update'])->name('cta.update');
        Route::resource('features', FeatureController::class);
        Route::resource('pricing', PricingController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('faqs', FaqController::class);
        Route::resource('artikel', ArticleController::class);
        Route::post('artikel/{id}/toggle', [ArticleController::class, 'toggleStatus'])->name('artikel.toggle');
        Route::post('pengurus-pb/{id}/generate-account', [PengurusPbController::class, 'generateAccount'])->name('pengurus-pb.generate-account');
        Route::post('account/toggle/{type}', [AccountToggleController::class, 'toggle'])->name('account.toggle');
        Route::resource('menus', App\Http\Controllers\Admin\MenuController::class);
        Route::post('/verifikasi/{type}/{id}', [App\Http\Controllers\Admin\VerificationController::class, 'update'])->name('verifikasi.update');
    });

    // --- C. MANAJEMEN OPERASIONAL LAMA (Admin, Pemprov, Cabor) ---
    Route::middleware(['permission:akses_data_operasional'])->group(function () {
        Route::resource('pengurus-pb', PengurusPbController::class);
        Route::resource('cabor', CaborController::class);
        Route::get('/pemprov', [PemprovController::class, 'profile'])->name('pemprov.profile');
        Route::get('/pemprov/edit', [PemprovController::class, 'editProfile'])->name('pemprov.profile.edit');
        Route::patch('/pemprov/update', [PemprovController::class, 'updateProfile'])->name('pemprov.profile.update');
        Route::get('/pemprov/by-provinsi/{kodeProv}', [PemprovController::class, 'getByProvinsi'])->name('pemprov.byProvinsi');
        
        // Wilayah (API Helper)
        Route::get('/provinsi', [WilayahController::class, 'provinsi'])->name('wilayah.provinsi');
        Route::get('/kabupaten/{kodeKab}', [WilayahController::class, 'kabupaten'])->name('wilayah.kabupaten');
        Route::get('/kecamatan/{kodeKab}', [WilayahController::class, 'kecamatan'])->name('wilayah.kecamatan');
        Route::get('/desa/{kodeKec}', [WilayahController::class, 'desa'])->name('wilayah.desa');

        // Detail Cabor
        Route::post('/cabor/{cabor}/nomor', [CaborNomorController::class, 'store'])->name('cabor.nomor.store');
        Route::get('/nomor/{nomor}/edit', [CaborNomorController::class, 'edit'])->name('cabor.nomor.edit');
        Route::put('/nomor/{nomor}', [CaborNomorController::class, 'update'])->name('cabor.nomor.update');
        Route::delete('/nomor/{nomor}', [CaborNomorController::class, 'destroy'])->name('cabor.nomor.destroy');
        Route::post('/nomor/{nomor}/spesialis', [CaborSpesialisController::class, 'store'])->name('cabor.spesialis.store');
        Route::get('/spesialis/{spesialis}/edit', [CaborSpesialisController::class, 'edit'])->name('cabor.spesialis.edit');
        Route::put('/spesialis/{spesialis}', [CaborSpesialisController::class, 'update'])->name('cabor.spesialis.update');
        Route::delete('/spesialis/{spesialis}', [CaborSpesialisController::class, 'destroy'])->name('cabor.spesialis.destroy');

        // Tenaga Pendukung, Wasit
        Route::resource('tenaga-pendukung', TenagaPendukungController::class)->parameters(['tenaga-pendukung' => 'tenagaPendukung']);
        Route::resource('tenaga-pendukung.dokumen', TenagaPendukungDokumenController::class)->except(['index', 'show'])->parameters(['tenaga-pendukung' => 'tenagaPendukung','dokumen' => 'dokumen']);
        
        Route::post('master-peran-pendukung', [MasterPeranPendukungController::class, 'store'])->name('master-peran-pendukung.store');
        Route::put('master-peran-pendukung/{id}', [MasterPeranPendukungController::class, 'update'])->name('master-peran-pendukung.update');
        Route::delete('master-peran-pendukung/{id}', [MasterPeranPendukungController::class, 'destroy'])->name('master-peran-pendukung.destroy');
        
        Route::resource('wasit', WasitController::class)->parameters(['wasit' => 'wasit']);
        Route::resource('wasit.dokumen', WasitDokumenController::class)->except(['index', 'show'])->parameters(['wasit' => 'wasit','dokumen' => 'dokumen']);
        Route::resource('master-lisensi-wasit', MasterLisensiWasitController::class)->only(['store', 'update', 'destroy']);
    });

    // --- D. MANAJEMEN PELATIH (Admin, Pemprov, Cabor, Pelatih) ---
    Route::middleware(['role:admin|pemprov|cabor|pelatih'])->group(function () {
        Route::resource('pelatih', PelatihController::class);
        Route::resource('pelatih.dokumen', PelatihDokumenController::class)->except(['index', 'show'])->parameters(['dokumen' => 'dokumen']);
        Route::resource('master-lisensi', MasterLisensiController::class)->except(['create', 'show', 'edit', 'index']);
    });


    // --- MANAJEMEN KOMPETITOR ---
    Route::middleware(['role:admin|pemprov|cabor|pelatih'])->group(function () {
        Route::resource('kompetitor', KompetitorController::class);
        Route::get('/ajax/kompetitor/nomor/{cabor_id}', function ($cabor_id) {return CaborNomor::where('cabor_id', $cabor_id)->get();})->name('ajax.nomor.kompetitor');
        Route::get('/ajax/kompetitor/spesialis/{nomor_id}', function ($nomor_id) {return CaborSpesialis::where('cabor_nomor_id', $nomor_id)->get();})->name('ajax.spesialis.kompetitor');
        
        Route::prefix('kompetitor/{kompetitor}')->group(function () {
            Route::post('document', [KompetitorDocumentController::class, 'store'])->name('kompetitor.document.store');
            Route::put('document/{document}', [KompetitorDocumentController::class, 'update'])->name('kompetitor.document.update');
            Route::delete('document/{document}', [KompetitorDocumentController::class, 'destroy'])->name('kompetitor.document.destroy');
            Route::post('prestasi', [KompetitorPrestasiController::class, 'store'])->name('kompetitor.prestasi.store');
            Route::put('prestasi/{prestasi}', [KompetitorPrestasiController::class, 'update'])->name('kompetitor.prestasi.update');
            Route::delete('prestasi/{prestasi}', [KompetitorPrestasiController::class, 'destroy'])->name('kompetitor.prestasi.destroy');
            
            Route::get('grafik', [KompetitorGrafikController::class, 'index'])->name('kompetitor.grafik.index');
            
            Route::get('fisikumum', [KompetitorFisikUmumController::class, 'index'])->name('kompetitor.fisikumum.index');
            Route::post('fisikumum/periode', [KompetitorFisikUmumController::class, 'storePeriode'])->name('kompetitor.fisikumum.periode.store');
            Route::get('fisikumum/periode/{periode}', [KompetitorFisikUmumController::class, 'showPeriode'])->name('kompetitor.fisikumum.periode.show');
            Route::put('fisikumum/periode/{periode}', [KompetitorFisikUmumController::class, 'updatePeriode'])->name('kompetitor.fisikumum.periode.update');
            Route::delete('fisikumum/periode/{periode}', [KompetitorFisikUmumController::class, 'destroyPeriode'])->name('kompetitor.fisikumum.periode.destroy');
            Route::post('fisikumum/periode/{periode}/nilai', [KompetitorFisikUmumController::class, 'storeNilai'])->name('kompetitor.fisikumum.periode.storeNilai');
            Route::post('fisikumum/periode/{periode}/dokumen', [KompetitorFisikUmumController::class, 'uploadDokumen'])->name('kompetitor.fisikumum.periode.uploadDokumen');
            Route::delete('fisikumum/periode/{periode}/dokumen/{id}', [KompetitorFisikUmumController::class, 'destroyDokumen'])->name('kompetitor.fisikumum.periode.destroyDokumen');

            Route::get('fisik-cabor', [KompetitorFisikCaborController::class, 'index'])->name('kompetitor.fisik_cabor.index');
            Route::post('fisik-cabor/periode', [KompetitorFisikCaborController::class, 'storePeriode'])->name('kompetitor.fisik_cabor.storePeriode');
            Route::get('fisik-cabor/periode/{periode}', [KompetitorFisikCaborController::class, 'showPeriode'])->name('kompetitor.fisik_cabor.showPeriode');
            Route::put('fisik-cabor/periode/{periode}', [KompetitorFisikCaborController::class, 'updatePeriode'])->name('kompetitor.fisik_cabor.updatePeriode');
            Route::delete('fisik-cabor/periode/{periode}', [KompetitorFisikCaborController::class, 'destroyPeriode'])->name('kompetitor.fisik_cabor.destroyPeriode');
            Route::post('fisik-cabor/periode/{periode}/nilai', [KompetitorFisikCaborController::class, 'storeNilai'])->name('kompetitor.fisik_cabor.storeNilai');
            Route::post('fisik-cabor/periode/{periode}/dokumen', [KompetitorFisikCaborController::class, 'uploadDokumen'])->name('kompetitor.fisik_cabor.uploadDokumen');
            Route::delete('fisik-cabor/periode/{periode}/dokumen/{id}', [KompetitorFisikCaborController::class, 'destroyDokumen'])->name('kompetitor.fisik_cabor.destroyDokumen');

            Route::get('keterampilan', [KompetitorKeterampilanController::class, 'index'])->name('kompetitor.keterampilan.index');
            Route::post('keterampilan/periode', [KompetitorKeterampilanController::class, 'storePeriode'])->name('kompetitor.keterampilan.storePeriode');
            Route::get('keterampilan/periode/{periode}', [KompetitorKeterampilanController::class, 'showPeriode'])->name('kompetitor.keterampilan.showPeriode');
            Route::put('keterampilan/periode/{periode}', [KompetitorKeterampilanController::class, 'updatePeriode'])->name('kompetitor.keterampilan.updatePeriode');
            Route::delete('keterampilan/periode/{periode}', [KompetitorKeterampilanController::class, 'destroyPeriode'])->name('kompetitor.keterampilan.destroyPeriode');
            Route::post('keterampilan/periode/{periode}/nilai', [KompetitorKeterampilanController::class, 'storeNilai'])->name('kompetitor.keterampilan.storeNilai');
            Route::post('keterampilan/periode/{periode}/dokumen', [KompetitorKeterampilanController::class, 'uploadDokumen'])->name('kompetitor.keterampilan.uploadDokumen');
            Route::delete('keterampilan/periode/{periode}/dokumen/{id}', [KompetitorKeterampilanController::class, 'destroyDokumen'])->name('kompetitor.keterampilan.destroyDokumen');

            Route::post('kesehatan/periode', [KompetitorKesehatanController::class, 'storePeriode'])->name('kompetitor.kesehatan.storePeriode');
            Route::get('kesehatan/periode/{periode}', [KompetitorKesehatanController::class, 'showPeriode'])->name('kompetitor.kesehatan.showPeriode');
            Route::post('kesehatan/periode/{periode}/nilai', [KompetitorKesehatanController::class, 'storeNilai'])->name('kompetitor.kesehatan.storeNilai');
            Route::delete('kesehatan/periode/{periode}', [KompetitorKesehatanController::class, 'destroyPeriode'])->name('kompetitor.kesehatan.destroyPeriode');

            Route::post('psikologi/periode', [KompetitorPsikologiController::class, 'storePeriode'])->name('kompetitor.psikologi.storePeriode');
            Route::get('psikologi/periode/{periode}', [KompetitorPsikologiController::class, 'showPeriode'])->name('kompetitor.psikologi.show');
            Route::post('psikologi/periode/{periode}/nilai', [KompetitorPsikologiController::class, 'storeNilai'])->name('kompetitor.psikologi.storeNilai');
            Route::delete('psikologi/periode/{periode}', [KompetitorPsikologiController::class, 'destroyPeriode'])->name('kompetitor.psikologi.destroyPeriode');
        });
    });


    // --- MANAJEMEN EVENT ---
    Route::middleware(['role:admin|pemprov|cabor|pelatih|atlet'])->group(function () {
        Route::prefix('event')->name('event.')->group(function() {
            Route::controller(EventCaborController::class)->prefix('cabor')->name('cabor.')->group(function() {
                Route::get('/{event_id}', 'index')->name('index');
                Route::post('/', 'store')->name('store');
                Route::put('/{id}', 'update')->name('update');
                Route::delete('/{id}', 'destroy')->name('destroy'); 
                Route::delete('/nomor/{id}', 'destroyNomor')->name('nomor.destroy');
            });
            Route::controller(EventCaborNomorController::class)->prefix('cabor/{event_cabor_id}/nomor')->name('nomor.')->group(function() {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::delete('/{id}', 'destroy')->name('destroy');
            });
            Route::controller(EventCaborNomorSpesialisController::class)->prefix('nomor/{event_cabor_nomor_id}/spesialis')->name('spesialis.')->group(function() {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::delete('/{id}', 'destroy')->name('destroy');
            });
            Route::controller(EventCaborNomorSpesialisAtletController::class)->prefix('atlet')->name('atlet.')->group(function() {
                Route::get('/', 'index')->name('index'); 
                Route::post('/', 'store')->name('store');
                Route::put('/{id}', 'update')->name('update');
                Route::delete('/{id}', 'destroy')->name('destroy');
            });
        });
        Route::resource('event', EventController::class);
        Route::delete('/event/cabor/nomor/{id}', [App\Http\Controllers\Admin\EventCaborController::class, 'destroyNomor'])->name('event.cabor.nomor.destroy');
    });

    // --- SPORT SCIENCE & TES ---
    Route::middleware(['permission:akses_data_operasional'])->group(function () {
        Route::get('tes', [TesController::class, 'index'])->name('tes.index');
        Route::resource('tes_kategori', TesKategoriController::class)->except(['create', 'edit']);
        Route::resource('kategori-tes', KategoriTesController::class)->parameters(['kategori-tes' => 'kategoriTes']);
        Route::resource('tes_kategori_jenis', TesKategoriJenisController::class)->except(['create', 'edit']);
        Route::resource('tes_kategori_jenis_item', TesKategoriJenisItemController::class)->except(['create', 'edit']);
        
        Route::post('rekam-kejuaraan', [RekamJejakKejuaraanController::class, 'store'])->name('rekam-kejuaraan.store');
        Route::patch('rekam-kejuaraan/{id}', [RekamJejakKejuaraanController::class, 'update'])->name('rekam-kejuaraan.update');
        Route::delete('rekam-kejuaraan/{id}', [RekamJejakKejuaraanController::class, 'destroy'])->name('rekam-kejuaraan.destroy');
        Route::post('rekam-jenis', [RekamJejakJenisController::class, 'store'])->name('rekam-jenis.store');
        Route::patch('rekam-jenis/{id}', [RekamJejakJenisController::class, 'update'])->name('rekam-jenis.update');
        Route::delete('rekam-jenis/{id}', [RekamJejakJenisController::class, 'destroy'])->name('rekam-jenis.destroy');

        Route::prefix('tes')->name('tes.')->group(function () {
            Route::get('keterampilan', [TesKeterampilanController::class, 'index'])->name('keterampilan.index');
            Route::post('keterampilan', [TesKeterampilanController::class, 'store'])->name('keterampilan.store');
            Route::patch('keterampilan/{id}', [TesKeterampilanController::class, 'update'])->name('keterampilan.update');
            Route::delete('keterampilan/{id}', [TesKeterampilanController::class, 'destroy'])->name('keterampilan.destroy');
            
            Route::get('fisik-cabor', [TesFisikCaborController::class, 'index'])->name('fisik_cabor.index');
            Route::post('fisik-cabor', [TesFisikCaborController::class, 'store'])->name('fisik_cabor.store');
            Route::patch('fisik-cabor/{id}', [TesFisikCaborController::class, 'update'])->name('fisik_cabor.update');
            Route::delete('fisik-cabor/{id}', [TesFisikCaborController::class, 'destroy'])->name('fisik_cabor.destroy');
            
            Route::get('fisik-umum', [TesFisikUmumController::class, 'index'])->name('fisik_umum.index');
            Route::post('fisik-umum', [TesFisikUmumController::class, 'store'])->name('fisik_umum.store');
            Route::patch('fisik-umum/{id}', [TesFisikUmumController::class, 'update'])->name('fisik_umum.update');
            Route::delete('fisik-umum/{id}', [TesFisikUmumController::class, 'destroy'])->name('fisik_umum.destroy');
            
            Route::get('fisik-umum/item', [TesFisikUmumItemController::class, 'index'])->name('fisik_umum.item.index');
            Route::post('fisik-umum/item', [TesFisikUmumItemController::class, 'store'])->name('fisik_umum.item.store');
            Route::patch('fisik-umum/item/{id}', [TesFisikUmumItemController::class, 'update'])->name('fisik_umum.item.update');
            Route::delete('fisik-umum/item/{id}', [TesFisikUmumItemController::class, 'destroy'])->name('fisik_umum.item.destroy');

            Route::post('kesehatan', [TesController::class, 'storeKesehatan'])->name('kesehatan.store');
            Route::patch('kesehatan/{id}', [TesController::class, 'updateKesehatan'])->name('kesehatan.update');
            Route::delete('kesehatan/{id}', [TesController::class, 'destroyKesehatan'])->name('kesehatan.destroy');
            Route::post('kesehatan/item', [TesController::class, 'storeKesehatanItem'])->name('kesehatan.item.store');
            Route::patch('kesehatan/item/{id}', [TesController::class, 'updateKesehatanItem'])->name('kesehatan.item.update');
            Route::delete('kesehatan/item/{id}', [TesController::class, 'destroyKesehatanItem'])->name('kesehatan.item.destroy');

            Route::post('psikologi', [TesController::class, 'storePsikologi'])->name('psikologi.store');
            Route::patch('psikologi/{id}', [TesController::class, 'updatePsikologi'])->name('psikologi.update');
            Route::delete('psikologi/{id}', [TesController::class, 'destroyPsikologi'])->name('psikologi.destroy');
            Route::post('psikologi/item', [TesController::class, 'storePsikologiItem'])->name('psikologi.item.store');
            Route::patch('psikologi/item/{id}', [TesController::class, 'updatePsikologiItem'])->name('psikologi.item.update');
            Route::delete('psikologi/item/{id}', [TesController::class, 'destroyPsikologiItem'])->name('psikologi.item.destroy');

            Route::get('kategori-atlet', [AtletKategoriController::class, 'index'])->name('kategori_atlet.index');
            Route::post('kategori-atlet', [AtletKategoriController::class, 'store'])->name('kategori_atlet.store');
            Route::put('kategori-atlet/{id}', [AtletKategoriController::class, 'update'])->name('kategori_atlet.update');
            Route::delete('kategori-atlet/{id}', [AtletKategoriController::class, 'destroy'])->name('kategori_atlet.destroy');
        });

        Route::resource('kategori-tes-cabor', KategoriTesCaborController::class)->except(['edit', 'update']);
        Route::resource('parameter-tests', ParameterTestController::class);
        Route::get('/parameter-tests/ajax/{caborId}/{kategori}', [ParameterTestController::class, 'ajaxList'])->name('parameter-tests.ajax-list');

        Route::prefix('hasil-tests')->name('hasil-tests.')->group(function () {
            Route::get('/', [HasilTestController::class, 'index'])->name('index');
            Route::get('/create/{atlet}', [HasilTestController::class, 'create'])->name('create');
            Route::post('/store', [HasilTestController::class, 'store'])->name('store');
            Route::get('/edit/{hasilTest}', [HasilTestController::class, 'edit'])->name('edit');
            Route::put('/update-final/{hasilTest}', [HasilTestController::class, 'update'])->name('update-final');
            Route::delete('/delete/{hasilTest}', [HasilTestController::class, 'destroy'])->name('destroy');
        });
        Route::get('/hasil-tests/rekap', [HasilTestRekapController::class, 'index'])->name('hasil-tests.rekap');
    });

    // --- DATA ATLET ---
    Route::middleware(['role:admin|pemprov|cabor|atlet|pelatih'])->group(function () {
        Route::get('/atlet/template', [AtletController::class, 'template'])->name('atlet.template');
        Route::post('/atlet/import', [AtletController::class, 'import'])->name('atlet.import');
        Route::get('/atlet/prestasi/template', [AtletController::class, 'templatePrestasi'])->name('atlet.prestasi.template');
        Route::post('/atlet/prestasi/import', [AtletController::class, 'importPrestasi'])->name('atlet.prestasi.import');

        Route::resource('atlet', AtletController::class);
        Route::get('/ajax/nomor/{cabor_id}', function ($cabor_id) { return CaborNomor::where('cabor_id', $cabor_id)->get(); })->name('ajax.nomor');
        Route::get('/ajax/spesialis/{nomor_id}', function ($nomor_id) { return CaborSpesialis::where('cabor_nomor_id', $nomor_id)->get(); })->name('ajax.spesialis');
        Route::get('/ajax/pelatih/{cabor_id}', function ($cabor_id) { 
            return \App\Models\Pelatih::whereHas('cabors', function($q) use ($cabor_id) {
                $q->where('cabors.id', $cabor_id);
            })->orderBy('nama_lengkap')->get(); 
        })->name('ajax.pelatih.cabor');
        Route::get('atlet/{atlet}/grafik', [AtletGrafikController::class, 'index'])->name('atlet.grafik.index');
        Route::get('/ajax/rekam-jenis/{id}', function ($id) {
            $data = \App\Models\RekamJejakJenis::where('rekam_jejak_kejuaraan_id', $id)->orderBy('nama_jenis')->get();
            return response()->json($data);
        })->name('ajax.rekam_jenis');

        Route::post('/atlet/{atlet}/dokumen', [AtletDocumentController::class, 'store'])->name('atlet.dokumen.store');
        Route::put('/atlet/dokumen/{document}', [AtletDocumentController::class, 'update'])->name('atlet.dokumen.update');
        Route::delete('/atlet/dokumen/{document}', [AtletDocumentController::class, 'destroy'])->name('atlet.dokumen.destroy');
        Route::post('/atlet/{atlet}/prestasi', [AtletPrestasiController::class, 'store'])->name('atlet.prestasi.store');
        Route::put('/atlet/prestasi/{prestasi}', [AtletPrestasiController::class, 'update'])->name('atlet.prestasi.update');
        Route::delete('/atlet/prestasi/{prestasi}', [AtletPrestasiController::class, 'destroy'])->name('atlet.prestasi.destroy');
        
        Route::post('atlet/{atlet}/fisik/periode', [AtletFisikUmumController::class, 'storePeriode'])->name('atlet.fisik.storePeriode');
        Route::get('atlet/{atlet}/fisik/{periode}', [AtletFisikUmumController::class, 'showPeriode'])->name('atlet.fisik.showPeriode');
        Route::post('atlet/{atlet}/fisik/{periode}/nilai', [AtletFisikUmumController::class, 'storeNilai'])->name('atlet.fisik.storeNilai');
        Route::post('atlet/{atlet}/fisik/{periode}/dokumen', [AtletFisikUmumController::class, 'uploadDokumen'])->name('atlet.fisik.uploadDokumen');
        Route::delete('atlet/{atlet}/fisik/{periode}/dokumen/{id}', [AtletFisikUmumController::class, 'destroyDokumen'])->name('atlet.fisik.destroyDokumen');
        Route::put('atlet/{atlet}/fisik/periode/{periode}', [AtletFisikUmumController::class, 'updatePeriode'])->name('atlet.fisik.updatePeriode');
        Route::delete('atlet/{atlet}/fisik/periode/{periode}', [AtletFisikUmumController::class, 'destroyPeriode'])->name('atlet.fisik.destroyPeriode');
        
        Route::post('atlet/{atlet}/fisik-cabor/periode', [AtletHasilTesController::class, 'storePeriode'])->name('atlet.fisik_cabor.storePeriode');
        Route::get('atlet/{atlet}/fisik-cabor/{periode}', [AtletHasilTesController::class, 'showPeriode'])->name('atlet.fisik_cabor.showPeriode');
        Route::post('atlet/{atlet}/fisik-cabor/{periode}/nilai', [AtletHasilTesController::class, 'storeNilai'])->name('atlet.fisik_cabor.storeNilai');
        Route::post('atlet/{atlet}/fisik-cabor/{periode}/dokumen', [AtletHasilTesController::class, 'uploadDokumen'])->name('atlet.fisik_cabor.uploadDokumen');
        Route::delete('atlet/{atlet}/fisik-cabor/{periode}/dokumen/{id}', [AtletHasilTesController::class, 'destroyDokumen'])->name('atlet.fisik_cabor.destroyDokumen');
        Route::put('atlet/{atlet}/fisik-cabor/periode/{periode}', [AtletHasilTesController::class, 'updatePeriode'])->name('atlet.fisik_cabor.updatePeriode');
        Route::delete('atlet/{atlet}/fisik-cabor/periode/{periode}', [AtletHasilTesController::class, 'destroyPeriode'])->name('atlet.fisik_cabor.destroyPeriode');

        Route::prefix('atlet/{atlet}/keterampilan')->name('atlet.keterampilan.')->group(function () {
            Route::post('periode', [AtletKeterampilanController::class, 'storePeriode'])->name('storePeriode');
            Route::get('{periode}', [AtletKeterampilanController::class, 'showPeriode'])->name('showPeriode');
            Route::post('{periode}/nilai', [AtletKeterampilanController::class, 'storeNilai'])->name('storeNilai');
            Route::put('periode/{periode}', [AtletKeterampilanController::class, 'updatePeriode'])->name('updatePeriode'); 
            Route::delete('periode/{periode}', [AtletKeterampilanController::class, 'destroyPeriode'])->name('destroyPeriode');
            Route::post('{periode}/dokumen', [AtletKeterampilanController::class, 'uploadDokumen'])->name('uploadDokumen');
            Route::delete('{periode}/dokumen/{id}', [AtletKeterampilanController::class, 'destroyDokumen'])->name('destroyDokumen');
        });

        Route::get('atlet/{atlet}/hasiltes', [AtletHasilTesController::class, 'index'])->name('atlet.hasiltes.index'); 

        Route::post('atlet/{atlet}/kesehatan/periode', [AtletKesehatanController::class, 'storePeriode'])->name('atlet.kesehatan.storePeriode');
        Route::get('atlet/{atlet}/kesehatan/{periode}', [AtletKesehatanController::class, 'showPeriode'])->name('atlet.kesehatan.showPeriode');
        Route::post('atlet/{atlet}/kesehatan/{periode}/nilai', [AtletKesehatanController::class, 'storeNilai'])->name('atlet.kesehatan.storeNilai');
        Route::delete('atlet/{atlet}/kesehatan/{periode}/destroy', [AtletKesehatanController::class, 'destroyPeriode'])->name('atlet.kesehatan.destroyPeriode');

        Route::post('atlet/{atlet}/psikologi/periode', [AtletPsikologiController::class, 'storePeriode'])->name('atlet.psikologi.storePeriode');
        Route::get('atlet/{atlet}/psikologi/{periode}', [AtletPsikologiController::class, 'showPeriode'])->name('atlet.psikologi.show');
        Route::post('atlet/{atlet}/psikologi/{periode}/nilai', [AtletPsikologiController::class, 'storeNilai'])->name('atlet.psikologi.storeNilai');
        Route::delete('atlet/{atlet}/psikologi/{periode}', [AtletPsikologiController::class, 'destroyPeriode'])->name('atlet.psikologi.destroy');
    });

    // --- RUTE MODUL LAPORAN ---
    Route::middleware(['role:admin|pemprov'])->group(function () {
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/pengurus', [LaporanController::class, 'pengurus'])->name('pengurus');
            Route::get('/pengurus/template', [LaporanController::class, 'templatePengurus'])->name('pengurus.template');
            Route::post('/pengurus/import', [LaporanController::class, 'importPengurus'])->name('pengurus.import');

            Route::get('/cabor', [LaporanController::class, 'cabor'])->name('cabor');
            Route::get('/cabor/template', [LaporanController::class, 'templateCabor'])->name('cabor.template');
            Route::post('/cabor/import', [LaporanController::class, 'importCabor'])->name('cabor.import');

            Route::get('/atlet', [LaporanController::class, 'atlet'])->name('atlet');
            
            Route::get('/pelatih', [LaporanController::class, 'pelatih'])->name('pelatih');
            Route::get('/pelatih/template', [LaporanController::class, 'templatePelatih'])->name('pelatih.template'); 
            Route::post('/pelatih/import', [LaporanController::class, 'importPelatih'])->name('pelatih.import'); 

            Route::get('/tp', [LaporanController::class, 'tp'])->name('tp');
            Route::get('/tp/template', [LaporanController::class, 'templateTp'])->name('tp.template'); 
            Route::post('/tp/import', [LaporanController::class, 'importTp'])->name('tp.import'); 
            
            Route::get('/wasit', [LaporanController::class, 'wasit'])->name('wasit');
            Route::get('/wasit/template', [LaporanController::class, 'templateWasit'])->name('wasit.template');
            Route::post('/wasit/import', [LaporanController::class, 'importWasit'])->name('wasit.import');

            Route::get('/event', [LaporanController::class, 'event'])->name('event');
            Route::get('/event/template', [LaporanController::class, 'templateEvent'])->name('event.template');
            Route::post('/event/import', [LaporanController::class, 'importEvent'])->name('event.import');
        });
    });
    
    Route::middleware('role:tenaga_pendukung')->group(function () {
        Route::get('tenaga-pendukung/dashboard', function () { return view('admin.tenaga_pendukung.dashboard'); })->name('tenaga_pendukung.dashboard');
    });

}); 

// ============================================
// 6. DEBUGGING & FIXES
// ============================================
Route::get('/debug-clear', function() {
    Artisan::call('optimize:clear');
    return "Cache & Routes Cleared!";
});

