<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DonationController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SliderController;

Route::get('/user', function (Request $request) {
return $request->user();
})->middleware('auth:api');

Route::post("/register", [AuthController::class, 'register']);
Route::post("/login", [AuthController::class, 'login']);

Route::group(["middleware" => "auth:api"], function(){
    Route::post("logout", [AuthController::class, 'logout']);

    Route::get("categories", [CategoryController::class, 'index']);
    Route::get("categories/{slug}", [CategoryController::class, 'show']);
    Route::get("categories-home", [CategoryController::class, 'categoryHome']);

    Route::get("campaigns", [CampaignController::class, 'index']);
    Route::get("campaigns/{slug}", [CampaignController::class, 'show']);

    Route::get("sliders", SliderController::class);

    Route::get("profile", [ProfileController::class, 'index']);
    Route::post("profile", [ProfileController::class, 'update']);
    Route::post("profile/password", [ProfileController::class, 'updatePassword']);

    Route::get("donations", [DonationController::class, 'index']);
    Route::post("donations", [DonationController::class, 'store']);
    Route::post("donations/notifications", [DonationController::class, 'notificationHandler']);
});


