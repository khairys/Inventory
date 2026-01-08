<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\MaterialIssuedController;
use App\Http\Controllers\ItemReceivedController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['user.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Material Received (RMIN) - Raw Material IN
    Route::get('/material-received', [ItemReceivedController::class, 'index'])->name('material-received');
    Route::get('/material-received/details/{trxUid}', [ItemReceivedController::class, 'getDetails'])->name('material-received.details');
    Route::get('/material-received/export', [ItemReceivedController::class, 'export'])->name('material-received.export');
    
    // Material Issued (RMOUT) - Raw Material OUT
    Route::get('/material-issued', [MaterialIssuedController::class, 'index'])->name('material-issued');
    Route::get('/material-issued/export', [MaterialIssuedController::class, 'export'])->name('material-issued.export');
    Route::get('/material-issued/departments', [MaterialIssuedController::class, 'getDepartments'])->name('material-issued.departments');
    Route::get('/material-issued/shipto', [MaterialIssuedController::class, 'getShipTo'])->name('material-issued.shipto');
    Route::get('/material-issued/vehicles', [MaterialIssuedController::class, 'getVehicles'])->name('material-issued.vehicles');
    Route::get('/material-issued/drivers', [MaterialIssuedController::class, 'getDrivers'])->name('material-issued.drivers');
    Route::get('/material-issued/search-stock', [MaterialIssuedController::class, 'searchStock'])->name('material-issued.search-stock');
    Route::get('/material-issued/generate-docno', [MaterialIssuedController::class, 'generateDocNo'])->name('material-issued.generate-docno');
    Route::get('/material-issued/detail-items/{trxUid}', [MaterialIssuedController::class, 'getDetailItems'])->name('material-issued.detail-items');
    Route::get('/material-issued/{docNo}', [MaterialIssuedController::class, 'show'])->name('material-issued.show');
    
    // Material Monitoring Stock (Position Stock)
    Route::get('/material-stock', [RawMaterialController::class, 'stock'])->name('material-stock');
    Route::get('/material-stock/data', [RawMaterialController::class, 'stockData'])->name('material-stock.data');
    Route::get('/material-stock/export', [RawMaterialController::class, 'exportStock'])->name('material-stock.export');
});
