<?php

use App\Models\ProfilMasjid;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\KritikController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\DonasiUserController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\ProfilMasjidController;
use App\Http\Controllers\PengurusMasjidController;

Route::get('/', [HomeController::class, 'index']);
Route::post('/kirim-masukan', [HomeController::class, 'simpan'])->name('masukan.simpan');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::get('/pengumuman-admin/search', [PengumumanController::class, 'search'])->name('pengumuman.search');
Route::middleware('auth')->group(function () {
    Route::resource('profile-masjid-admin', ProfilMasjidController::class);
    Route::resource('pengurus', PengurusMasjidController::class);
    Route::resource('pengumuman-admin', PengumumanController::class);
    Route::resource('kegiatan-admin', KegiatanController::class);
    Route::resource('book-admin', BookController::class);
    Route::resource('article-admin', ArticleController::class);
    Route::resource('video-admin', VideoController::class);
    Route::resource('gallery-admin', GalleryController::class);
    Route::resource('donasi-admin', DonasiController::class);
    Route::resource('keuangan-admin', KeuanganController::class);
    Route::post('/import-pemasukan', [KeuanganController::class, 'upload'])->name('pemasukan.import');
    Route::post('/import-pengeluaran', [KeuanganController::class, 'uploadPengeluaran'])->name('pengeluaran.import');
    Route::resource('kritik-admin', KritikController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/profil-masjid', [ProfilMasjidController::class, 'profil'])->name('profil.masjid.user');
Route::get('/kegiatan', [KegiatanController::class, 'kegiatan'])->name('kegiatan.user');
Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');

Route::prefix('pendidikan')->group(function () {
    Route::get('/perpustakaan', [EducationController::class, 'books'])->name('perpustakaan');
    Route::post('/perpustakaan', [EducationController::class, 'storeBook'])->name('perpustakaan.store');
    Route::get('/artikel', [EducationController::class, 'articles'])->name('artikel');
    Route::get('/artikel/{slug}', [EducationController::class, 'showArticle'])->name('artikel.show');
    Route::get('/kajian', [EducationController::class, 'videos'])->name('kajian');
});
Route::get('/donasi', [DonasiUserController::class, 'index'])->name('donasi.show');
Route::post('/donasi', [DonasiUserController::class, 'store'])->name('donasi.store');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');

require __DIR__.'/auth.php';
