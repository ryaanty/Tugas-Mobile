<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\KrsController;
use App\Http\Controllers\JadwalKuliahController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\HakAksesController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FuzzyHasilController;


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| SEMUA HALAMAN SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // ================= DASHBOARD PER ROLE =================
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/operator', fn () => view('operator.dashboard'))->name('operator.dashboard');
    Route::get('/dosen', fn () => view('dosen.dashboard'))->name('dosen.dashboard');
    Route::get('/mahasiswa', fn () => view('mahasiswa.dashboard'))->name('mahasiswa.dashboard');

    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | DOSEN
    |--------------------------------------------------------------------------
    */

    Route::get('/data-dosen', [DosenController::class, 'index'])->name('data-dosen');
    Route::get('/dosen/create', [DosenController::class, 'create'])->name('create-dosen');
    Route::post('/dosen/store', [DosenController::class, 'store'])->name('store-dosen');
    Route::get('/dosen/edit/{id}', [DosenController::class, 'edit'])->name('edit-dosen');
    Route::put('/dosen/update/{id}', [DosenController::class, 'update'])->name('update-dosen');
    Route::delete('/dosen/delete/{id}', [DosenController::class, 'destroy'])->name('delete-dosen');

    /*
    |--------------------------------------------------------------------------
    | MAHASISWA
    |--------------------------------------------------------------------------
    */

    Route::get('/data-mahasiswa', [MahasiswaController::class, 'index'])->name('data-mahasiswa');
    Route::get('/mahasiswa/create', [MahasiswaController::class, 'create'])->name('create-mahasiswa');
    Route::post('/mahasiswa/store', [MahasiswaController::class, 'store'])->name('store-mahasiswa');
    Route::get('/mahasiswa/edit/{id}', [MahasiswaController::class, 'edit'])->name('edit-mahasiswa');
    Route::put('/mahasiswa/update/{id}', [MahasiswaController::class, 'update'])->name('update-mahasiswa');
    Route::delete('/mahasiswa/delete/{id}', [MahasiswaController::class, 'destroy'])->name('delete-mahasiswa');

    /*
    |--------------------------------------------------------------------------
    | MATA KULIAH
    |--------------------------------------------------------------------------
    */

    Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])->name('mata-kuliah');
    Route::get('/mata-kuliah/create', [MataKuliahController::class, 'create'])->name('create-mata-kuliah');
    Route::post('/mata-kuliah/store', [MataKuliahController::class, 'store'])->name('store-mata-kuliah');
    Route::get('/mata-kuliah/edit/{id}', [MataKuliahController::class, 'edit'])->name('edit-mata-kuliah');
    Route::put('/mata-kuliah/update/{id}', [MataKuliahController::class, 'update'])->name('update-mata-kuliah');
    Route::delete('/mata-kuliah/delete/{id}', [MataKuliahController::class, 'destroy'])->name('delete-mata-kuliah');

    /*
    |--------------------------------------------------------------------------
    | JADWAL KULIAH
    |--------------------------------------------------------------------------
    */

    Route::get('/jadwal-kuliah', [JadwalKuliahController::class, 'index'])->name('jadwal-kuliah');
    Route::get('/jadwal-kuliah/create', [JadwalKuliahController::class, 'create'])->name('create-jadwal-kuliah');
    Route::post('/jadwal-kuliah/store', [JadwalKuliahController::class, 'store'])->name('store-jadwal-kuliah');
    Route::get('/jadwal-kuliah/edit/{id}', [JadwalKuliahController::class, 'edit'])->name('edit-jadwal-kuliah');
    Route::put('/jadwal-kuliah/update/{id}', [JadwalKuliahController::class, 'update'])->name('update-jadwal-kuliah');
    Route::delete('/jadwal-kuliah/delete/{id}', [JadwalKuliahController::class, 'destroy'])->name('delete-jadwal-kuliah');

    /*
    |--------------------------------------------------------------------------
    | KRS
    |--------------------------------------------------------------------------
    */

    Route::get('/krs', [KrsController::class, 'index'])->name('krs');
    Route::get('/create-krs', [KrsController::class, 'create'])->name('create-krs');
    Route::post('/store-krs', [KrsController::class, 'store'])->name('store-krs');
    Route::get('/edit-krs/{id}', [KrsController::class, 'edit'])->name('edit-krs');
    Route::put('/update-krs/{id}', [KrsController::class, 'update'])->name('update-krs');
    Route::delete('/delete-krs/{id}', [KrsController::class, 'destroy'])->name('delete-krs');

    /*
    |--------------------------------------------------------------------------
    | ABSENSI
    |--------------------------------------------------------------------------
    */

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi');
    Route::get('/absensi/create', [AbsensiController::class, 'create'])->name('create-absensi');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('store-absensi');
    Route::get('/absensi/edit/{id}', [AbsensiController::class, 'edit'])->name('edit-absensi');
    Route::put('/absensi/update/{id}', [AbsensiController::class, 'update'])->name('update-absensi');
    Route::delete('/absensi/delete/{id}', [AbsensiController::class, 'destroy'])->name('delete-absensi');

    /*
    |--------------------------------------------------------------------------
    | NILAI
    |--------------------------------------------------------------------------
    */

    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai');
    Route::get('/nilai/create', [NilaiController::class, 'create'])->name('create-nilai');
    Route::post('/nilai/store', [NilaiController::class, 'store'])->name('store-nilai');
    Route::get('/nilai/edit/{id}', [NilaiController::class, 'edit'])->name('edit-nilai');
    Route::put('/nilai/update/{id}', [NilaiController::class, 'update'])->name('update-nilai');
    Route::delete('/nilai/delete/{id}', [NilaiController::class, 'destroy'])->name('delete-nilai');

    /*
    |--------------------------------------------------------------------------
    | HAK AKSES
    |--------------------------------------------------------------------------
    */

    Route::get('/hak-akses', [HakAksesController::class, 'index'])->name('hak-akses');
    Route::get('/create-hak-akses', [HakAksesController::class, 'create'])->name('create-hak-akses');
    Route::post('/store-hak-akses', [HakAksesController::class, 'store'])->name('store-hak-akses');
    Route::get('/edit-hak-akses/{id}', [HakAksesController::class, 'edit'])->name('edit-hak-akses');
    Route::put('/update-hak-akses/{id}', [HakAksesController::class, 'update'])->name('update-hak-akses');
    Route::delete('/delete-hak-akses/{id}', [HakAksesController::class, 'destroy'])->name('delete-hak-akses');

    /*
    |--------------------------------------------------------------------------
    | FUZZY MAMDANI (Analisis Kelulusan/Evaluasi Kinerja Mahasiswa)
    | Hanya bisa diakses oleh admin & dosen.
    |--------------------------------------------------------------------------
    */

    Route::middleware('hak.akses:admin,dosen')->group(function () {
        Route::get('/fuzzy-hasil', [FuzzyHasilController::class, 'index'])->name('fuzzy-hasil.index');
        Route::get('/fuzzy-hasil/create', [FuzzyHasilController::class, 'create'])->name('fuzzy-hasil.create');
        Route::post('/fuzzy-hasil', [FuzzyHasilController::class, 'store'])->name('fuzzy-hasil.store');
        Route::post('/fuzzy-hasil/proses-semua', [FuzzyHasilController::class, 'prosesSemua'])->name('fuzzy-hasil.proses-semua');
        Route::get('/fuzzy-hasil/{fuzzyHasil}', [FuzzyHasilController::class, 'show'])->name('fuzzy-hasil.show');
        Route::delete('/fuzzy-hasil/{fuzzyHasil}', [FuzzyHasilController::class, 'destroy'])->name('fuzzy-hasil.destroy');
    });

});
