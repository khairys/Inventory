<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Material\{IssuedController, ReceivedController, StockController};

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['user.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Halaman Material Issued (RMOUT)
    Route::prefix('material/issued')->name('material.issued.')->group(function () {
        Route::get('/', [IssuedController::class, 'index'])->name('index');
        Route::get('/export', [IssuedController::class, 'export'])->name('export');
        Route::get('/departments', [IssuedController::class, 'getDepartments'])->name('departments');
        Route::get('/shipto', [IssuedController::class, 'getShipTo'])->name('shipto');
        Route::get('/vehicles', [IssuedController::class, 'getVehicles'])->name('vehicles');
        Route::get('/drivers', [IssuedController::class, 'getDrivers'])->name('drivers');
        Route::get('/search-stock', [IssuedController::class, 'searchStock'])->name('search-stock');
        Route::get('/generate-docno', [IssuedController::class, 'generateDocNo'])->name('generate-docno');
        Route::get('/detail-items/{trxUid}', [IssuedController::class, 'getDetailItems'])->name('detail-items');
        Route::get('/{docNo}', [IssuedController::class, 'show'])->name('show');
    });
    
    // Halaman Material Received (RMIN)
    Route::prefix('material/received')->name('material.received.')->group(function () {
        Route::get('/', [ReceivedController::class, 'index'])->name('index');
        Route::get('/details/{trxUid}', [ReceivedController::class, 'getDetails'])->name('details');
        Route::get('/export', [ReceivedController::class, 'export'])->name('export');
    });
    
    // Halaman Material Stock
    Route::prefix('material/stock')->name('material.stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/data', [StockController::class, 'getData'])->name('data');
        Route::get('/stock-card', [StockController::class, 'getStockCard'])->name('stock-card');
        Route::get('/price-history', [StockController::class, 'getPriceHistory'])->name('price-history');
        Route::get('/export', [StockController::class, 'export'])->name('export');
    });
});
