<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\DonaturController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('auth.login');
});

Route::prefix("admin")->as("admin.")->group(function(){
    Route::group(["middleware" => "auth"], function(){
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        Route::resource("category", CategoryController::class);
        Route::resource("campaign", CampaignController::class);

        Route::get("donatur", [DonaturController::class, 'index'])->name('donatur.index');

        Route::get("donation", [DonationController::class, 'index'])->name('donation.index');
        Route::get("donation/filter", [DonationController::class, 'filter'])->name('donation.filter');

        Route::get("profile", [ProfileController::class, 'index'])->name('profile.index');

        Route::resource("slider", SliderController::class)->only(["index", "store", "destroy"]);
    });
});
