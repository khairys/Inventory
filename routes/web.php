<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\Material\{IssuedController, ReceivedController, StockController};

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
            Route::get('/export', [IssuedController::class, 'export'])->name('export');
            Route::get('/export-detail/{docNo}', [IssuedController::class, 'exportDetail'])->name('export-detail');
            Route::get('/departments', [IssuedController::class, 'getDepartments'])->name('departments');
            Route::get('/document-series', [IssuedController::class, 'getDocumentSeries'])->name('document-series');
            Route::get('/shipto', [IssuedController::class, 'getShipTo'])->name('shipto');
            Route::get('/vehicles', [IssuedController::class, 'getVehicles'])->name('vehicles');
            Route::get('/drivers', [IssuedController::class, 'getDrivers'])->name('drivers');
            Route::get('/search-stock', [IssuedController::class, 'searchStock'])->name('search-stock');
            Route::get('/stock-rm', [IssuedController::class, 'getStockRM'])->name('stock-rm');
            Route::post('/generate-docno', [IssuedController::class, 'generateDocNo'])->name('generate-docno');
            Route::get('/detail-items/{trxUid}', [IssuedController::class, 'getDetailItems'])->name('detail-items');
            Route::get('/units', [IssuedController::class, 'getUnits'])->name('units');
            Route::get('/{docNo}', [IssuedController::class, 'show'])->name('show');
            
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
            Route::get('/export', [ReceivedController::class, 'export'])->name('export');
            Route::get('/departments', [ReceivedController::class, 'getDepartments'])->name('departments');
            Route::get('/document-series', [ReceivedController::class, 'getDocumentSeries'])->name('document-series');
            Route::get('/search-items', [ReceivedController::class, 'searchItems'])->name('search-items');
            Route::get('/generate-docno', [ReceivedController::class, 'generateDocNo'])->name('generate-docno');
            Route::post('/get-next-refnumber', [ReceivedController::class, 'getNextRefNumber'])->name('get-next-refnumber');
            Route::get('/suppliers', [ReceivedController::class, 'getSuppliers'])->name('suppliers');
            Route::get('/get-item-popr', [ReceivedController::class, 'getItemPOPR'])->name('get-item-popr');
            Route::get('/periods', [ReceivedController::class, 'getPeriods'])->name('periods');
            Route::post('/save-period', [ReceivedController::class, 'savePeriod'])->name('save-period');
            Route::get('/transaction-log/{trxUid}', [ReceivedController::class, 'getTransactionLog'])->name('transaction-log');
            
            // Dynamic Actions & Approval Routes
            Route::get('/available-actions', [ReceivedController::class, 'getAvailableActions'])->name('available-actions');
            Route::post('/approve/{trxUid}', [ReceivedController::class, 'approve'])->name('approve');
            Route::get('/approval-history/{trxUid}', [ReceivedController::class, 'getApprovalHistory'])->name('approval-history');
            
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
            
            // New action routes with privilege checking
            Route::get('/available-actions', [StockController::class, 'getAvailableActions'])->name('available-actions');
            Route::get('/view-detail', [StockController::class, 'viewDetail'])->name('view-detail');
            Route::get('/view-history', [StockController::class, 'viewHistory'])->name('view-history');
            Route::get('/export-advanced', [StockController::class, 'exportStockAdvanced'])->name('export-advanced');
        });
    
    // Generic Module Route (for modules under construction)
    Route::get('/module/{moduleId}', [ModuleController::class, 'show'])
        ->name('module.show')
        ->where('moduleId', '[0-9]+');
});
