<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TenantController;

Route::get('/', function () {
    return view('welcome');
});

// API routes moved to routes/api.php (no CSRF)

// Admin Tenant CRUD (no auth)
Route::prefix('admin')->group(function () {
    Route::get('/tenants', [TenantController::class, 'index'])->name('admin.tenants.index');
    Route::get('/tenants/create', [TenantController::class, 'create'])->name('admin.tenants.create');
    Route::post('/tenants', [TenantController::class, 'store'])->name('admin.tenants.store');
    Route::get('/tenants/{tenant}/edit', [TenantController::class, 'edit'])->name('admin.tenants.edit');
    Route::put('/tenants/{tenant}', [TenantController::class, 'update'])->name('admin.tenants.update');
    Route::post('/tenants/{tenant}/provision', [TenantController::class, 'provision'])->name('admin.tenants.provision');
});
