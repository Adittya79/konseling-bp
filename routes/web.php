<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruBpController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\walasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:guru_bp'])->group(function () {
    Route::get('/dashboard', [GuruBpController::class, 'dashboard'])->name('dashboard_bk');
    Route::get('/inbox', [GuruBpController::class, 'inbox'])->name('inbox');
    Route::get('/rekap', [GuruBpController::class, 'rekap'])->name('rekap_konseling');
    Route::get('/rekap/export/csv', [GuruBpController::class, 'exportRekapCsv'])
        ->name('rekap_konseling.export.csv');
    Route::get('/rekap/export/pdf', [GuruBpController::class, 'exportRekapPdf'])
        ->name('rekap_konseling.export.pdf');
    Route::get('/rekap/{id}/export/csv', [GuruBpController::class, 'exportSingleRekapCsv'])
        ->name('rekap_konseling.export.single.csv');
    Route::get('/rekap/{id}/export/pdf', [GuruBpController::class, 'exportSingleRekapPdf'])
        ->name('rekap_konseling.export.single.pdf');
    Route::get('/catatan', [GuruBpController::class, 'catatan'])->name('catatan_konseling');
    Route::post('/catatan-konseling', [GuruBpController::class, 'store'])->name('store_catatan_konseling');
    Route::patch('/bookings/{id}/status', [GuruBpController::class, 'updateStatusBook'])->name('update_status_book');
    Route::post('/referrals/{id}/status', [GuruBpController::class, 'updateStatusReferral'])->name('update_status_referral');
    Route::post('/jadwal-konseling/{id}/selesai', [GuruBpController::class, 'completeSession'])
        ->name('complete_counseling_session');
});

Route::prefix('siswa')->middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard_siswa', [SiswaController::class, 'index'])->name('dashboard_siswa');
    Route::get('/buat_konseling', [SiswaController::class, 'create'])->name('buat_konseling');
    Route::post('/buat_konseling', [SiswaController::class, 'store'])->name('store_konseling');
});

Route::prefix('walas')->name('walas.')->middleware(['auth', 'role:wali_kelas'])->group(function () {
    Route::get('/dashboard_walas', [walasController::class, 'index'])->name('dashboard_walas');
    Route::get('/daftar_siswa', [walasController::class, 'siswa'])->name('daftar_siswa');
    Route::post('/daftar_siswa', [walasController::class, 'storeSiswa'])->name('store_siswa');
    Route::patch('/daftar_siswa/{id}', [walasController::class, 'updateSiswa'])->name('update_siswa');
    Route::delete('/daftar_siswa/{id}', [walasController::class, 'destroySiswa'])->name('destroy_siswa');
    Route::post('/daftar_siswa/import', [walasController::class, 'importSiswa'])->name('import_siswa');
    Route::get('/buat_rujukan', [walasController::class, 'createRujukan'])->name('buat_rujukan');
    Route::post('/buat_rujukan', [walasController::class, 'storeRujukan'])->name('store_rujukan');
    Route::patch('/rujukan/{id}', [walasController::class, 'updateRujukan'])->name('rujukan.update');
    Route::delete('/rujukan/{id}', [walasController::class, 'destroyRujukan'])->name('rujukan.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/rekap-konseling', [AdminController::class, 'report'])->name('rekap_konseling');
    Route::get('/rekap-konseling/export', [AdminController::class, 'exportReport'])
        ->name('rekap_konseling.export');
    Route::get('/rekap-konseling/export/pdf', [AdminController::class, 'exportReportPdf'])
        ->name('rekap_konseling.export.pdf');
    Route::get('/rekap-konseling/{id}/export/csv', [AdminController::class, 'exportSingleReportCsv'])
        ->name('rekap_konseling.export.single.csv');
    Route::get('/rekap-konseling/{id}/export/pdf', [AdminController::class, 'exportSingleReportPdf'])
        ->name('rekap_konseling.export.single.pdf');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::patch('/users/{role}/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{role}/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::patch('/guru-bp/{id}', [AdminController::class, 'updateGuruBp'])->name('guru_bp.update');
});

Route::get('/dashboard_admin', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard_admin');
require __DIR__.'/auth.php';
