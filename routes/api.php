<?php

use Illuminate\Http\Request;
use App\Http\Middleware\EnsureUser;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthUserController;
use App\Http\Controllers\Api\ComplainController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Middleware\checkSubscriptionStatus;
use App\Http\Controllers\Api\RealEstateController;
use App\Http\Controllers\Api\SubscriptionController;

Route::post('/register', [AuthUserController::class, 'register']);
Route::post('/login', [AuthUserController::class, 'login']);
Route::post('/verify-otp', [AuthUserController::class, 'verifyOTP'])->name('verify-otp');
Route::post('/forget-password', [AuthUserController::class, 'forgetPassword'])->name('forget-password');
Route::post('/reset-password', [AuthUserController::class, 'changePassword']);
Route::post('/resend-code', [AuthUserController::class, 'resetCode']);
// -----------------------Auth----------------------------

Route::middleware(EnsureUser::class)->group(function () {
    // -----------------------Auth----------------------------
    Route::post('/logout', [AuthUserController::class, 'logout']);
    Route::get('/profile', [AuthUserController::class, 'profile']);
    Route::put('/profile', [AuthUserController::class, 'updateProfile']);


    // -----------------------Real-Estate----------------------------
    Route::get('/real-estate/{realEstate}', [RealEstateController::class, 'show']);
    Route::get('/home', [RealEstateController::class, 'home']);
    Route::get('/real-estates/filter', [RealEstateController::class, 'filter']);
    Route::post('/real-estates/save-filter', [RealEstateController::class, 'saveFilter']);
    Route::get('/user/filters', [RealEstateController::class, 'getSavedFilters']);
    Route::delete('/user/filters/{filterId}', [RealEstateController::class, 'deleteSavedFilter']);


    // -----------------------Subscription----------------------------
    Route::post('subscribe-renew', [SubscriptionController::class, 'checkOrCreateSubscription']);
    Route::get('/my-subscriptions', [SubscriptionController::class, 'mySubscription']);


    Route::middleware(checkSubscriptionStatus::class)->group(function () {

        // -----------------------Add Real-Estate----------------------------
        Route::post('/real-estate', [RealEstateController::class, 'store']);
        //------------------- accept advance payment for bank employee-------
        // Route::put('/accept-advance-payment/{realEstate}', [RealEstateController::class, 'acceptAdvancePayment']);
    });

    Route::post('complains', [ComplainController::class, 'store']);

    Route::apiResource('favorites', FavoriteController::class);
});
