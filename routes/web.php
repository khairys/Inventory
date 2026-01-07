<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['user.session'])->group(function () {
    Route::get('/dashboard', function () {
        $user = session('user');
        return view('pages.dashboard', compact('user'));
    })->name('dashboard');

    Route::get('/material-issued', function () {
        $user = session('user');
        return view('pages.material-issued', compact('user'));
    })->name('material-issued');
});

require __DIR__.'/test-db.php';
