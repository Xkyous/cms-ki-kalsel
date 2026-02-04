<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\Frontend\KontakController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Frontend\CommissionerController as FrontendCommissionerController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ================================================
// RUTE PUBLIK (FRONTEND)
// ================================================

// Rute Halaman Utama
Route::get('/', [HalamanController::class, 'beranda'])->name('beranda');

// Rute Pencarian Global (Header)
Route::get('/pencarian', [HalamanController::class, 'pencarian'])->name('pencarian');

// Rute Detail Berita (Slug)
Route::get('/berita/{slug}', [HalamanController::class, 'detailBerita'])->name('berita.detail');

// 👇 PERBAIKAN: SATU RUTE UNTUK SEMUA BERITA (INDEX + FILTER + SEARCH) 👇
Route::get('/berita', [HalamanController::class, 'beritaIndex'])->name('berita.index');

// Tambahkan rute ini untuk halaman Kontak
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// === GRUP RUTE UNTUK MENU PROFIL ===
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/profil-komisioner', [HalamanController::class, 'profilKomisioner'])->name('profil-komisioner');
    Route::get('/struktur-komisioner', [HalamanController::class, 'strukturKomisioner'])->name('struktur-komisioner');
    Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
    Route::get('/visi-misi', [HalamanController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/struktur-sekretariat', [HalamanController::class, 'strukturSekretariat'])->name('struktur-sekretariat');
    Route::get('/tugas-fungsi', [HalamanController::class, 'tugasFungsi'])->name('tugas-fungsi');
    Route::get('/daftar-pejabat', [HalamanController::class, 'daftarPejabat'])->name('daftar-pejabat');
});

// === GRUP RUTE UNTUK MENU AGENDA ===
Route::prefix('agenda')->name('agenda.')->group(function () {
    Route::get('/agenda-komisioner', [HalamanController::class, 'agendaKomisioner'])->name('agenda-komisioner');
    Route::get('/jadwal-sidang', [HalamanController::class, 'jadwalSidang'])->name('jadwal-sidang');
});


// === GRUP RUTE UNTUK MENU LAPORAN ===
Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/laporan-kinerja', [HalamanController::class, 'laporanKinerja'])->name('laporan-kinerja');
    Route::get('/laporan-evaluasi-KIP', [HalamanController::class, 'laporanEvaluasiKIP'])->name('laporan-evaluasi-KIP');
    Route::get('/laporan-KIP', [HalamanController::class, 'laporanKIP'])->name('laporan-KIP');
});

// === GRUP RUTE UNTUK MENU REGULASI ===
Route::prefix('regulasi')->name('regulasi.')->group(function () {
    Route::get('/undang-undang', [HalamanController::class, 'undangUndang'])->name('undang-undang');
    Route::get('/peraturan-pemerintahan', [HalamanController::class, 'peraturanPemerintahan'])->name('peraturan-pemerintahan');
    Route::get('/peraturan-daerah', [HalamanController::class, 'peraturanDaerah'])->name('peraturan-daerah');
    Route::get('/peraturan-presiden', [HalamanController::class, 'peraturanPresiden'])->name('peraturan-presiden');
    Route::get('/peraturan-ma', [HalamanController::class, 'peraturanMA'])->name('peraturan-ma');
    Route::get('/peraturan-menteri', [HalamanController::class, 'peraturanMenteri'])->name('peraturan-menteri');
    Route::get('/pengaturan-ki', [HalamanController::class, 'pengaturanKI'])->name('pengaturan-ki');
    Route::get('/surat-keputusan', [HalamanController::class, 'suratKeputusan'])->name('surat-keputusan');
    Route::get('/surat-edaran', [HalamanController::class, 'suratEdaran'])->name('surat-edaran');
    Route::get('/mou', [HalamanController::class, 'mou'])->name('mou');
});

// === GRUP RUTE UNTUK MENU INFORMASI PUBLIK ===
Route::prefix('informasi-publik')->name('informasi-publik.')->group(function () {
    Route::get('/putusan', [HalamanController::class, 'putusan'])->name('putusan');
    Route::get('/informasi-berkala', [HalamanController::class, 'informasiBerkala'])->name('informasi-berkala');
    Route::get('/informasi-setiap-saat', [HalamanController::class, 'informasiSetiapSaat'])->name('informasi-setiap-saat');
    Route::get('/informasi-serta-merta', [HalamanController::class, 'informasiSertaMerta'])->name('informasi-serta-merta');
    Route::get('/dipa', [HalamanController::class, 'dipa'])->name('dipa');
    Route::get('/form-permohonan-psi', [HalamanController::class, 'formPermohonanPsi'])->name('form-permohonan-psi');
});

// Rute Galeri
Route::get('/galeri', [HalamanController::class, 'galeri'])->name('galeri.index');

// daftar komisioner
Route::get('/profil/komisioner', [FrontendCommissionerController::class, 'index'])
    ->name('commissioner.index');

// detail komisioner
Route::get('/profil/komisioner/{slug}', 
    [FrontendCommissionerController::class, 'show']
)->name('commissioner.detail');

// ================================================
// RUTE ADMIN (BACKEND)
// ================================================
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    Route::resource('pages', \App\Http\Controllers\PageController::class);
    // Rute Khusus Ganti Banner
    Route::get('/pages/{page}/hero', [\App\Http\Controllers\PageController::class, 'editHero'])->name('pages.hero.edit');
    Route::put('/pages/{page}/hero', [\App\Http\Controllers\PageController::class, 'updateHero'])->name('pages.hero.update');

    Route::resource('documents', \App\Http\Controllers\DocumentController::class);
    Route::resource('agendas', \App\Http\Controllers\AgendaController::class);
    Route::resource('commissioners', \App\Http\Controllers\CommissionerController::class);
    Route::resource('news', \App\Http\Controllers\NewsController::class);
    Route::resource('galleries', \App\Http\Controllers\GalleryController::class);

    Route::post('/upload-image', [ImageUploadController::class, 'store'])->name('upload.image');

});

// Rute Bawaan Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/kontak', function () {
    return view('frontend.kontak'); // Ganti 'frontend.kontak' dengan path view Kontak Anda
})->name('kontak');
require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('pages', \App\Http\Controllers\PageController::class);

        Route::get('/pages/{page}/hero', 
            [\App\Http\Controllers\PageController::class, 'editHero']
        )->name('pages.hero.edit');

        Route::put('/pages/{page}/hero', 
            [\App\Http\Controllers\PageController::class, 'updateHero']
        )->name('pages.hero.update');

        Route::resource('documents', \App\Http\Controllers\DocumentController::class);
        Route::resource('agendas', \App\Http\Controllers\AgendaController::class);
        Route::resource('commissioners', \App\Http\Controllers\CommissionerController::class);
        Route::resource('news', \App\Http\Controllers\NewsController::class);
        Route::resource('galleries', \App\Http\Controllers\GalleryController::class);

        Route::post('/upload-image', 
            [ImageUploadController::class, 'store']
        )->name('upload.image');

        // ================= EXPORT PDF =================
        Route::get(
            'agendas-export/pdf',
            [AgendaController::class, 'exportPdf']
        )->name('agendas.export.pdf');

        Route::get(
            'news-export/pdf',
            [\App\Http\Controllers\NewsController::class, 'exportPdf']
        )->name('news.export.pdf');

    });



// Letakkan ini di baris terakhir file routes/web.php
Route::get('/halaman/{slug}', 
    [HalamanController::class, 'renderDinamis']
)->name('halaman.custom');

Route::get('/{slug}', [HalamanController::class, 'showPage'])
    ->where('slug', '^(?!profil|admin|agenda|laporan).*$')
    ->name('halaman.dinamis');

