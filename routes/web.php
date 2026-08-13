<?php

use App\Http\Controllers\DigitalMenuController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin/kachin-kitchen');
});

// Language Switcher Route
Route::get('/lang/{lang}', [LanguageController::class, 'switch'])->name('lang.switch');

// Customer Public Digital Menu & Tracking
Route::get('/{tenant}/menu', [DigitalMenuController::class, 'menu'])->middleware(App\Http\Middleware\SetLocale::class)->name('digital-menu');
Route::get('/{tenant}/order/{orderNumber}/track', [DigitalMenuController::class, 'track'])->middleware(App\Http\Middleware\SetLocale::class)->name('order-track');
