<?php

use App\Http\Controllers\AdminSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api/admin')->controller(AdminSessionController::class)->group(function () {
    Route::get('/csrf', fn () => response()->json(['token' => csrf_token()])->header('Cache-Control', 'no-store'));
    Route::post('/login', 'login')->middleware('throttle:5,1');
    Route::get('/account', 'account')->middleware(['auth', 'can:access-admin']);
    Route::get('/dashboard', 'dashboard')->middleware(['auth', 'can:access-admin']);
    Route::post('/logout', 'logout')->middleware('auth');
});
