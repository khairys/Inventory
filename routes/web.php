<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ItemReceivedController;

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

    // Raw Material Routes (following webExecution pattern)
    Route::get('/raw-material/receive', [RawMaterialController::class, 'receive'])->name('raw-material.receive');
    Route::get('/raw-material/issued', [RawMaterialController::class, 'issued'])->name('raw-material.stock');
    Route::get('/raw-material/{docNo}', [RawMaterialController::class, 'show'])->name('raw-material.show');
    Route::get('/raw-material/export', [RawMaterialController::class, 'export'])->name('raw-material.export');

    // Material Issued (Finished Goods)
    Route::get('/material-issued', function () {
        $user = session('user');
        return view('pages.material-issued', compact('user'));
    })->name('material-issued');
});
