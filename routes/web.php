<?php

use App\Http\Controllers\BelanjaController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
});

// routes/web.php
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/belanja/detail', [BelanjaController::class, 'index'])
    ->name('belanja.detail');
