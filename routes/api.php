<?php

use App\Http\Controllers\AdvertisementController;
use Illuminate\Support\Facades\Route;

Route::post('/advertisements', [AdvertisementController::class, 'store']);
Route::post('/advertisements/{advertisement}/impression', [AdvertisementController::class, 'trackImpression']);
Route::post('/advertisements/{advertisement}/click', [AdvertisementController::class, 'trackClick']);