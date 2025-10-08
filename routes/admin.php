<?php

use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BankController;
use App\Http\Controllers\Api\DealController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ComplainController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\AuthAdminController;
use App\Http\Controllers\Api\RealEstateController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\DefaultSubscriptionController;

Route::post('/login', [AuthAdminController::class, 'login']);
Route::post('/register', [AuthAdminController::class, 'register']);
Route::post('/verify-otp', [AuthAdminController::class, 'verifyOTP'])->name('verify-otp');
Route::post('/forget-password', [AuthAdminController::class, 'forgetPassword'])->name('forget-password');
Route::post('/reset-password', [AuthAdminController::class, 'changePassword']);
Route::post('/resend-code', [AuthAdminController::class, 'resetCode']);
// -----------------------Auth----------------------------

Route::middleware(EnsureAdmin::class)->group(function () {
    Route::post('/logout', [AuthAdminController::class, 'logout']);
    Route::get('/profile', [AuthAdminController::class, 'profile']);
    Route::put('/profile', [AuthAdminController::class, 'updateProfile']);

    // -----------------------Category----------------------------
    Route::apiResource('categories', CategoryController::class);

    // -----------------------Deals----------------------------
    Route::apiResource('deals', DealController::class);
    Route::get('/deals/user/{user}', [DealController::class, 'dealsUser']);

    // -----------------------Customers----------------------------
    Route::get('customers', [CustomerController::class, 'index']);
    Route::get('customers/{user}', [CustomerController::class, 'show']);

    // -----------------------DefaultSubscription----------------------------
    Route::apiResource('default-subscriptions', DefaultSubscriptionController::class);

    // -----------------------Subscription----------------------------
    Route::get('/subscriptions', [SubscriptionController::class, 'index']);
    Route::get('/bank/users/subscriptions/{bank}', [SubscriptionController::class, 'bankUsers']);


    // -----------------------Complains----------------------------
    Route::get('/complains', [ComplainController::class, 'index']);
    Route::put('/complains/{complain}', [ComplainController::class, 'reply']);

    // -----------------------Bank----------------------------
    Route::get('/banks', [BankController::class, 'index']);
    Route::get('/banks/{bank}', [BankController::class, 'show']);
    Route::post('/banks', [BankController::class, 'store']);
    Route::put('/banks/{bank}', [BankController::class, 'update']);


        Route::put('/real-estate/{realEstate}', [RealEstateController::class, 'update']);


});
