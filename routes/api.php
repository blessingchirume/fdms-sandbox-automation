<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoFiscalController;
use App\Http\Controllers\Admin\FiscalBatchController;

Route::prefix('demo')->group(function () {
    Route::post('fiscal-batch', [DemoFiscalController::class, 'run']);
    Route::get('pdfs', [DemoFiscalController::class, 'listPdfs']);
    Route::get('pdfs/{filename}', [DemoFiscalController::class, 'download']);
});

// Admin tenant-scoped APIs (no auth, tenant resolved by middleware)
Route::middleware(['resolve.tenant'])->prefix('admin/tenants/{tenant}')->group(function () {
    Route::post('/fiscal-batch', [FiscalBatchController::class, 'run']);
    Route::get('/pdfs', [FiscalBatchController::class, 'listPdfs']);
    Route::get('/pdfs/{filename}', [FiscalBatchController::class, 'download']);
    Route::post('/pdfs/rebuild', [FiscalBatchController::class, 'rebuildPdfs']);
});
