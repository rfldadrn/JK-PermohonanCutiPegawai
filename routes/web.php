<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Auth routes
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('change-password', [AuthController::class, 'showChangePasswordForm'])->middleware('auth')->name('change-password');
Route::post('change-password', [AuthController::class, 'changePassword'])->middleware('auth')->name('change-password.update');

// Dashboard routes (per role)
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Notifikasi routes
    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/', [App\Http\Controllers\NotifikasiController::class, 'index'])->name('index');
        Route::post('/{id}/read', [App\Http\Controllers\NotifikasiController::class, 'markAsRead'])->name('markAsRead');
        Route::post('/read-all', [App\Http\Controllers\NotifikasiController::class, 'markAllAsRead'])->name('markAllAsRead');
    });
    
    // Cuti routes
    Route::resource('cuti', App\Http\Controllers\CutiController::class)->except(['edit', 'update', 'destroy']);
    Route::get('cuti/{id}/dokumen', [App\Http\Controllers\CutiController::class, 'downloadDokumen'])->name('cuti.downloadDokumen');
    Route::put('cuti/{id}/cancel', [App\Http\Controllers\CutiController::class, 'cancel'])->name('cuti.cancel');
    Route::get('cuti/{id}/surat-pdf', [App\Http\Controllers\LaporanController::class, 'exportSuratCutiPdf'])->name('cuti.surat-pdf');
    
    // Admin routes
    Route::middleware(['role:admin|super-admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('pegawai', App\Http\Controllers\PegawaiController::class);
        
        // Jenis Cuti
        Route::get('jenis-cuti', [App\Http\Controllers\AdminController::class, 'jenisCutiIndex'])->name('jenis-cuti.index');
        Route::get('jenis-cuti/create', [App\Http\Controllers\AdminController::class, 'jenisCutiCreate'])->name('jenis-cuti.create');
        Route::post('jenis-cuti', [App\Http\Controllers\AdminController::class, 'jenisCutiStore'])->name('jenis-cuti.store');
        Route::get('jenis-cuti/{id}/edit', [App\Http\Controllers\AdminController::class, 'jenisCutiEdit'])->name('jenis-cuti.edit');
        Route::put('jenis-cuti/{id}', [App\Http\Controllers\AdminController::class, 'jenisCutiUpdate'])->name('jenis-cuti.update');
        Route::delete('jenis-cuti/{id}', [App\Http\Controllers\AdminController::class, 'jenisCutiDestroy'])->name('jenis-cuti.destroy');
        
        // Quota Cuti
        Route::get('quota-cuti', [App\Http\Controllers\AdminController::class, 'quotaIndex'])->name('quota-cuti.index');
        Route::get('quota-cuti/create', [App\Http\Controllers\AdminController::class, 'quotaCreate'])->name('quota-cuti.create');
        Route::post('quota-cuti', [App\Http\Controllers\AdminController::class, 'quotaStore'])->name('quota-cuti.store');
        Route::get('quota-cuti/{id}/edit', [App\Http\Controllers\AdminController::class, 'quotaEdit'])->name('quota-cuti.edit');
        Route::put('quota-cuti/{id}', [App\Http\Controllers\AdminController::class, 'quotaUpdate'])->name('quota-cuti.update');
        Route::delete('quota-cuti/{id}', [App\Http\Controllers\AdminController::class, 'quotaDestroy'])->name('quota-cuti.destroy');
        
        // Hari Libur
        Route::get('hari-libur', [App\Http\Controllers\AdminController::class, 'hariLiburIndex'])->name('hari-libur.index');
        Route::get('hari-libur/create', [App\Http\Controllers\AdminController::class, 'hariLiburCreate'])->name('hari-libur.create');
        Route::post('hari-libur', [App\Http\Controllers\AdminController::class, 'hariLiburStore'])->name('hari-libur.store');
        Route::get('hari-libur/{id}/edit', [App\Http\Controllers\AdminController::class, 'hariLiburEdit'])->name('hari-libur.edit');
        Route::put('hari-libur/{id}', [App\Http\Controllers\AdminController::class, 'hariLiburUpdate'])->name('hari-libur.update');
        Route::delete('hari-libur/{id}', [App\Http\Controllers\AdminController::class, 'hariLiburDestroy'])->name('hari-libur.destroy');
    });
    
    // Laporan routes
    Route::middleware(['role:admin|super-admin'])->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [App\Http\Controllers\LaporanController::class, 'index'])->name('index');
        
        // LAP-01: Rekap Cuti Per Pegawai
        Route::get('/lap-01', [App\Http\Controllers\LaporanController::class, 'rekapCutiPerPegawai'])->name('lap-01');
        Route::get('/lap-01/export-excel', [App\Http\Controllers\LaporanController::class, 'exportLap01Excel'])->name('lap-01.export-excel');
        Route::get('/lap-01/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap01Pdf'])->name('lap-01.export-pdf');
        
        // LAP-02: Rekap Cuti Per Unit Kerja
        Route::get('/lap-02', [App\Http\Controllers\LaporanController::class, 'rekapCutiPerUnitKerja'])->name('lap-02');
        Route::get('/lap-02/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap02Pdf'])->name('lap-02.export-pdf');
        
        // LAP-03: Rekap Cuti Per Jenis Cuti
        Route::get('/lap-03', [App\Http\Controllers\LaporanController::class, 'rekapCutiPerJenis'])->name('lap-03');
        Route::get('/lap-03/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap03Pdf'])->name('lap-03.export-pdf');
        
        // LAP-04: Rekap Cuti Per OPD
        Route::get('/lap-04', [App\Http\Controllers\LaporanController::class, 'rekapCutiPerOpd'])->name('lap-04');
        Route::get('/lap-04/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap04Pdf'])->name('lap-04.export-pdf');
        
        // LAP-05: Pegawai Sedang Cuti Hari Ini
        Route::get('/lap-05', [App\Http\Controllers\LaporanController::class, 'pegawaiSedangCutiHariIni'])->name('lap-05');
        Route::get('/lap-05/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap05Pdf'])->name('lap-05.export-pdf');
        
        // LAP-06: Sisa Hak Cuti Seluruh Pegawai
        Route::get('/lap-06', [App\Http\Controllers\LaporanController::class, 'sisaHakCutiPegawai'])->name('lap-06');
        Route::get('/lap-06/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap06Pdf'])->name('lap-06.export-pdf');
        
        // LAP-07: Histori Permohonan Cuti
        Route::get('/lap-07', [App\Http\Controllers\LaporanController::class, 'historiPermohonan'])->name('lap-07');
        Route::get('/lap-07/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap07Pdf'])->name('lap-07.export-pdf');
        
        // LAP-08: Surat Cuti PDF
        Route::get('/surat-cuti/{id}/pdf', [App\Http\Controllers\LaporanController::class, 'exportSuratCutiPdf'])->name('surat-cuti.pdf');
        
        // LAP-09: Master Data Pegawai
        Route::get('/lap-09', [App\Http\Controllers\LaporanController::class, 'laporanDataPegawai'])->name('lap-09');
        Route::get('/lap-09/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap09Pdf'])->name('lap-09.export-pdf');
        
        // LAP-10: Laporan Pengajuan Cuti
        Route::get('/lap-10', [App\Http\Controllers\LaporanController::class, 'laporanPengajuanCuti'])->name('lap-10');
        Route::get('/lap-10/export-pdf', [App\Http\Controllers\LaporanController::class, 'exportLap10Pdf'])->name('lap-10.export-pdf');
    });
    
    // Approval routes
    Route::middleware(['role:atasan|pejabat'])->prefix('approval')->name('approval.')->group(function () {
        Route::get('/', [App\Http\Controllers\ApprovalController::class, 'index'])->name('index');
        Route::get('/{id}', [App\Http\Controllers\ApprovalController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [App\Http\Controllers\ApprovalController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [App\Http\Controllers\ApprovalController::class, 'reject'])->name('reject');
    });
});

