<?php

use App\Http\Controllers\DigitalMenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin/kachin-kitchen');
});

// Customer Public Digital Menu & Tracking
Route::get('/{tenant}/menu', [DigitalMenuController::class, 'menu'])->name('digital-menu');
Route::get('/{tenant}/order/{orderNumber}/track', [DigitalMenuController::class, 'track'])->name('order-track');
