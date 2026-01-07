<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RawMaterialController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['user.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Item Received (Raw Material IN)
    Route::get('/item-received', [ItemReceivedController::class, 'index'])->name('item-received');
    Route::get('/item-received/details/{trxUid}', [ItemReceivedController::class, 'getDetails'])->name('item-received.details');

    // Material Received (RMIN) - Raw Material IN
    Route::get('/material-received', [RawMaterialController::class, 'receive'])->name('material-received');
    
    // Material Issued (RMOUT) - Raw Material OUT
    Route::get('/material-issued', [MaterialIssuedController::class, 'index'])->name('material-issued');
    Route::get('/material-issued/{docNo}', [MaterialIssuedController::class, 'show'])->name('material-issued.show');
    Route::get('/material-issued/export', [MaterialIssuedController::class, 'export'])->name('material-issued.export');
    
    // Material Monitoring Stock
    Route::get('/material-stock', [RawMaterialController::class, 'stock'])->name('material-stock');
});
