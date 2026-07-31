<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MahasiswaApiController;
use App\Http\Controllers\Api\DosenApiController;
use App\Http\Controllers\Api\MataKuliahApiController;
use App\Http\Controllers\Api\JadwalKuliahApiController;
use App\Http\Controllers\Api\KrsApiController;
use App\Http\Controllers\Api\NilaiApiController;
use App\Http\Controllers\Api\AbsensiApiController;
use App\Http\Controllers\Api\HakAksesApiController;
use App\Http\Controllers\Api\FuzzyHasilApiController;
use App\Http\Controllers\Api\UserApiController;

Route::apiResource('users', UserApiController::class);
Route::apiResource('fuzzy-hasil', FuzzyHasilApiController::class);
Route::apiResource('hak-akses', HakAksesApiController::class);
Route::apiResource('absensi', AbsensiApiController::class);
Route::apiResource('nilai', NilaiApiController::class);
Route::apiResource('krs', KrsApiController::class);
Route::apiResource('jadwal-kuliah', JadwalKuliahApiController::class);
Route::apiResource('mata-kuliah', MataKuliahApiController::class);
Route::apiResource('dosen', DosenApiController::class);
Route::apiResource('mahasiswa', MahasiswaApiController::class);