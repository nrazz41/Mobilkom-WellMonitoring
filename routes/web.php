<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PmcowController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\VisitLogController;
use App\Http\Controllers\WellDataController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\WellReportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

// Well Data Routes
Route::get('/report', [WellDataController::class, 'index'])->name('welldata.index');
Route::post('/report/import', [WellDataController::class, 'import'])->name('welldata.import');
Route::get('/well-reports/check', [WellReportController::class, 'check'])->name('wellreports.check');
Route::post('/welldata/download', [WellDataController::class, 'download'])->name('welldata.download');
Route::get('/report/history', [WellDataController::class, 'history'])->name('welldata.history');
Route::get('/welldata/historical-ajax', [WellDataController::class, 'getHistoricalAjax'])->name('welldata.historical.ajax');
Route::delete('/welldata/delete-date', [WellDataController::class, 'deleteDate'])->name('welldata.delete.date');

// =========================================================================
// RUTE ASSIGNMENT REPORTS - VERSI DIPERBAIKI
// =========================================================================
Route::prefix('assignment')->group(function () {

    // ==================== CRUD LAPORAN UTAMA ====================
    Route::get('/', [AssignmentController::class, 'index'])->name('assignment.index');
    Route::get('/create', [AssignmentController::class, 'create'])->name('assignment.create');
    Route::post('/', [AssignmentController::class, 'store'])->name('assignment.store');
    Route::get('/{report}', [AssignmentController::class, 'show'])->name('assignment.show');
    Route::get('/{report}/edit', [AssignmentController::class, 'edit'])->name('assignment.edit');
    Route::put('/{report}', [AssignmentController::class, 'update'])->name('assignment.update'); // UPDATE data lapangan

    // Hapus laporan utama - PASTIKAN INI MENGGUNAKAN POST dan nama yang berbeda
    Route::post('/{report}/delete-report', [AssignmentController::class, 'destroyReport'])->name('assignment.destroy-report');
    // Rute DELETE untuk menghapus seluruh laporan utama
// Ganti dari POST ke DELETE
Route::delete('/{report}/delete-report', [AssignmentController::class, 'destroyReport'])->name('assignment.destroy-report');    Route::get('/{report}/add-wells', [AssignmentController::class, 'addWells'])->name('assignment.add-wells');
    Route::post('/{report}/store-wells', [AssignmentController::class, 'storeWells'])->name('assignment.store-wells');
    Route::post('/quick-add-well/{report}', [AssignmentController::class, 'quickAddWell'])->name('assignment.quick-add-well');

    // Hapus individual well dari laporan - GUNAKAN DELETE dengan path yang berbeda
// Hapus individual well dari laporan - GUNAKAN DELETE
    Route::delete('wells/{detailId}', [App\Http\Controllers\AssignmentController::class, 'destroyDetail'])
        ->name('assignment.destroy-well'); // Ganti nama jika perlu, saya pakai destroy-well agar sesuai fungsinya 
    Route::delete('/assignment/wells/{detailId}', [AssignmentController::class, 'destroyDetail'])
        ->name('assignment.destroy-detail');


    // ==================== WELLS AD-HOC (SESSION) ====================
    Route::post('/add-manual-well', [AssignmentController::class, 'addManualWell'])->name('assignment.add-manual-well');
    Route::post('/remove-manual-well', [AssignmentController::class, 'removeManualWell'])->name('assignment.remove-manual-well');
    Route::post('/clear-manual-wells', [AssignmentController::class, 'clearManualWells'])->name('assignment.clear-manual-wells');

    // ==================== EXPORT LAPORAN ====================
    Route::post('/export', [AssignmentController::class, 'export'])->name('assignment.export');
    Route::post('/export-comprehensive', [AssignmentController::class, 'exportComprehensive'])->name('assignment.export-comprehensive');
});

// =========================================================================
// RUTE API MASTER DATA (DROPDOWN VALUES)
// =========================================================================
Route::prefix('api')->group(function () {
    // PMCOW Management
    Route::post('/pmcows/store', [AssignmentController::class, 'storePmcow'])->name('api.pmcow.store');
    Route::post('/pmcows/delete', [AssignmentController::class, 'deletePmcow'])->name('api.pmcow.delete');

    // Vehicle Code Management  
    Route::post('/vehicle-codes/store', [AssignmentController::class, 'storeVehicleCode'])->name('api.vehicle-code.store');
    Route::post('/vehicle-codes/delete', [AssignmentController::class, 'deleteVehicleCode'])->name('api.vehicle-code.delete');

    // Master Data Management (Remarks, Finding, Action, Result)
    Route::post('/master-data', [AssignmentController::class, 'addMasterData'])->name('assignment.add-master-data');
    Route::delete('/delete-manual-data/{id}', [AssignmentController::class, 'deleteManualData'])->name('assignment.delete-manual-data');

    Route::post('/api/fod-code/store', [AssignmentController::class, 'storeFodCode'])->name('api.fod-code.store');
    Route::post('/api/fod-code/delete', [AssignmentController::class, 'deleteFodCode'])->name('api.fod-code.delete');
});

