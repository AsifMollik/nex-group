<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SeeAllController;

Route::group(['middleware' => 'web'], function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::get('/see-all', [SeeAllController::class, 'index']);

    Route::get('/login', function () {
        return view('login');
    });

    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/admin', function () {
        return view('admin');
    });

    Route::get('/dashboard', [DashboardController::class, 'index']);
});
