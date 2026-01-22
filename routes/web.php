<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::controller(PortfolioController::class)->group(function () {

    // Trang chủ
    Route::get('/', 'home')->name('home');

    // Trang dự án
    Route::get('/projects', 'projects')->name('projects');

    // Trang liên hệ
    Route::get('/contact', 'contact')->name('contact');

});
