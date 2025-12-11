<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==============================
// Guest
// ==============================
Route::get('/', function () {
    return view('auth.login');
})->name('login.page');

// ==============================
// Auth & Verified
// ==============================
Route::middleware(['auth', 'verified'])->group(function () {

    // ==============================
    // DASHBOARD
    // ==============================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ==============================
    // PROFILE
    // ==============================
    Route::prefix('profile')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('profile.settings');
        Route::post('/update', [AccountController::class, 'updateProfile'])->name('profile.update');
        Route::post('/update-password', [AccountController::class, 'updatePassword'])->name('profile.updatePassword');
        Route::delete('/delete-account', [AccountController::class, 'destroy'])->name('profile.delete');
    });

    // ==============================
    // WORK ORDERS
    // ==============================
    Route::prefix('workorders')->group(function () {

        // --- LIST UNTUK TEKNISI ---
        Route::get('/technician', [WorkOrderController::class, 'indexForTechnician'])
            ->name('technician.workorders');

        // --- HISTORY ---
        Route::get('/history', [WorkOrderController::class, 'history'])
            ->name('workorders.history');

        // --- EXPORT HISTORY ---
        Route::get('/workorders/history/export', [WorkOrderController::class, 'exportHistory'])
            ->name('workorders.history.export');

        // --- EXPORT SINGLE WORK ORDER ---
        Route::get('/export/{id}', [WorkOrderController::class, 'export'])
            ->name('workorders.export');

        // --- FINISH WORK ORDER ---
        Route::patch('/finish/{id}', [WorkOrderController::class, 'finish'])
            ->name('workorders.finish');

        // --- ROUTE UTAMA ---
        Route::get('/', [WorkOrderController::class, 'index'])->name('workorders.index');
        Route::get('/create', [WorkOrderController::class, 'create'])->name('workorders.create');
        Route::post('/', [WorkOrderController::class, 'store'])->name('workorders.store');

        // Edit
        Route::get('/edit/{workOrder}', [WorkOrderController::class, 'edit'])
            ->name('workorders.edit');

        // ==============================
        // ROUTE DINAMIS (HARUS PALING BAWAH!)
        // ==============================
        Route::get('/{id}', [WorkOrderController::class, 'show'])->name('workorders.show');
        Route::put('/{id}', [WorkOrderController::class, 'update'])->name('workorders.update');
        Route::patch('/status/{id}', [WorkOrderController::class, 'updateStatus'])->name('workorders.updateStatus');
        Route::delete('/{id}', [WorkOrderController::class, 'destroy'])->name('workorders.destroy');

        // Technician Request Status
        Route::patch('/request-status/{id}', [WorkOrderController::class, 'requestStatus'])
            ->name('workorders.requestStatus');

        // Admin Approval
        Route::patch('/approve-status/{id}', [WorkOrderController::class, 'approveStatus'])
            ->name('admin.workorders.approve');

        Route::patch('/reject-status/{id}', [WorkOrderController::class, 'rejectStatus'])
            ->name('admin.workorders.reject');
    });

    // ==============================
    // SETTINGS
    // ==============================
    Route::prefix('settings')->group(function () {

        Route::get('/', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/', [SettingController::class, 'store'])
            ->name('settings.store');

        Route::get('/edit/{setting}', [SettingController::class, 'edit'])
            ->name('settings.edit');

        Route::put('/{setting}', [SettingController::class, 'update'])
            ->name('settings.update');

        Route::delete('/{setting}', [SettingController::class, 'destroy'])
            ->name('settings.destroy');

        Route::post('/general/update', [SettingController::class, 'updateGeneralSettings'])
            ->name('settings.general.update');
    });
});

require __DIR__ . '/auth.php';
