<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoFiscalController;

Route::prefix('demo')->group(function () {
    Route::post('fiscal-batch', [DemoFiscalController::class, 'run']);
    Route::get('pdfs', [DemoFiscalController::class, 'listPdfs']);
    Route::get('pdfs/{filename}', [DemoFiscalController::class, 'download']);
});

