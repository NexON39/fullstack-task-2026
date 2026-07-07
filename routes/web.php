<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdvertisementController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', [AdvertisementController::class, 'dashboard']);
