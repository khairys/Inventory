<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\Material\{
    IssuedController,
    IssuedApiController,
    IssuedExportController,
    ReceivedController, 
    ReceivedApiController,
    ReceivedExportController,
    StockController
};

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['user.session'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Material Issued - Module 84 - PROTECTED
    Route::prefix('material/issued')
        ->middleware(['module.access:84'])
        ->name('material.issued.')
        ->group(function () {
            Route::get('/', [IssuedController::class, 'index'])->name('index');
            Route::get('/{docNo}', [IssuedController::class, 'show'])->name('show');
            
            // Export routes - Now handled by IssuedExportController
            Route::get('/export', [IssuedExportController::class, 'export'])->name('export');
            Route::get('/export-detail/{docNo}', [IssuedExportController::class, 'exportDetail'])->name('export-detail');
            
            // API/Lookup routes - Now handled by IssuedApiController
            Route::get('/departments', [IssuedApiController::class, 'getDepartments'])->name('departments');
            Route::get('/document-series', [IssuedApiController::class, 'getDocumentSeries'])->name('document-series');
            Route::get('/shipto', [IssuedApiController::class, 'getShipTo'])->name('shipto');
            Route::get('/vehicles', [IssuedApiController::class, 'getVehicles'])->name('vehicles');
            Route::get('/drivers', [IssuedApiController::class, 'getDrivers'])->name('drivers');
            Route::get('/search-stock', [IssuedApiController::class, 'searchStock'])->name('search-stock');
            Route::get('/stock-rm', [IssuedApiController::class, 'getStockRM'])->name('stock-rm');
            Route::post('/generate-docno', [IssuedApiController::class, 'generateDocNo'])->name('generate-docno');
            Route::get('/detail-items/{trxUid}', [IssuedApiController::class, 'getDetailItems'])->name('detail-items');
            
            // Action Routes
            Route::post('/action/print/{trxUid}', [IssuedController::class, 'printDocument'])->name('action.print');
            Route::post('/action/app-dept/{trxUid}', [IssuedController::class, 'approveDept'])->name('action.app-dept');
            
            // CRUD Routes
            Route::post('/store', [IssuedController::class, 'store'])->name('store');
            Route::put('/update/{trxUid}', [IssuedController::class, 'update'])->name('update');
            Route::delete('/destroy/{trxUid}', [IssuedController::class, 'destroy'])->name('destroy');
        });
    
    // Material Received - Module 83 - PROTECTED
    Route::prefix('material/received')
        ->middleware(['module.access:83'])
        ->name('material.received.')
        ->group(function () {
            Route::get('/', [ReceivedController::class, 'index'])->name('index');
            Route::get('/show/{docNo}', [ReceivedController::class, 'show'])->name('show');
            Route::get('/details/{trxUid}', [ReceivedController::class, 'getDetails'])->name('details');
            Route::post('/update-details', [ReceivedController::class, 'updateDetails'])->name('update-details');
            
            // Export route - Now handled by ReceivedExportController
            Route::get('/export', [ReceivedExportController::class, 'export'])->name('export');
            
            // API/Lookup routes - Now handled by ReceivedApiController
            Route::get('/departments', [ReceivedApiController::class, 'getDepartments'])->name('departments');
            Route::get('/suppliers', [ReceivedApiController::class, 'getSuppliers'])->name('suppliers');
            Route::get('/search-items', [ReceivedApiController::class, 'searchItems'])->name('search-items');
            Route::get('/get-item-popr', [ReceivedApiController::class, 'getItemPOPR'])->name('get-item-popr');
            Route::get('/periods', [ReceivedApiController::class, 'getPeriods'])->name('periods');
            Route::post('/save-period', [ReceivedApiController::class, 'savePeriod'])->name('save-period');
            
            // Document operations - Remain in ReceivedController
            Route::get('/document-series', [ReceivedController::class, 'getDocumentSeries'])->name('document-series');
            Route::get('/generate-docno', [ReceivedController::class, 'generateDocNo'])->name('generate-docno');
            Route::post('/get-next-refnumber', [ReceivedController::class, 'getNextRefNumber'])->name('get-next-refnumber');
            Route::get('/transaction-log/{trxUid}', [ReceivedController::class, 'getTransactionLog'])->name('transaction-log');
            
            // Action Routes
            Route::post('/action/print/{trxUid}', [ReceivedController::class, 'printDocument'])->name('action.print');
            Route::post('/action/app-dept/{trxUid}', [ReceivedController::class, 'approveDept'])->name('action.app-dept');
            
            // CRUD Routes
            Route::post('/store', [ReceivedController::class, 'store'])->name('store');
            Route::put('/update/{trxUid}', [ReceivedController::class, 'update'])->name('update');
            Route::delete('/destroy/{trxUid}', [ReceivedController::class, 'destroy'])->name('destroy');
        });
    
    // Material Stock - Module 85 - PROTECTED
    Route::prefix('material/stock')
        ->middleware(['module.access:85'])
        ->name('material.stock.')
        ->group(function () {
            Route::get('/', [StockController::class, 'index'])->name('index');
            Route::get('/data', [StockController::class, 'getData'])->name('data');
            Route::get('/stock-card', [StockController::class, 'getStockCard'])->name('stock-card');
            Route::get('/price-history', [StockController::class, 'getPriceHistory'])->name('price-history');
            Route::get('/export', [StockController::class, 'export'])->name('export');
        });
    
    // Generic Module Route (for modules under construction)
    Route::get('/module/{moduleId}', [ModuleController::class, 'show'])
        ->name('module.show')
        ->where('moduleId', '[0-9]+');
});
