<?php

use Illuminate\Support\Facades\Route;

// Landing page redirect to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Login Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    // TODO: Implement login logic
    return redirect()->route('dashboard');
})->name('login.post');

Route::get('/logout', function () {
    // TODO: Implement logout logic
    return redirect()->route('login');
})->name('logout');

// Dashboard Route
Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->name('dashboard');

// Material Issued Route
Route::get('/material-issued', function () {
    return view('pages.material-issued');
})->name('material-issued');

// Test Database Connection
require __DIR__.'/test-db.php';
