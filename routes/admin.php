<?php

use Illuminate\Http\Request;
use GPBMetadata\Google\Api\Auth;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DealController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AuthAdminController;
use App\Http\Controllers\Api\SubscriptionController;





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
    Route::get('/deals/owners', [DealController::class, 'owners']);
    Route::get('/deals/companies', [DealController::class, 'companies']);
    Route::post('/deals/{user}', [DealController::class, 'store']);
    Route::delete('/deals/{deal}', [DealController::class, 'destroy']);
    Route::get('/deals/user/{user}', [DealController::class, 'dealsUser']);
    Route::get('/deals/commissions/{user}', [DealController::class, 'commissions']);
    Route::put('/deals/commissions/{user}', [DealController::class, 'UpdateCommission']);



    // -----------------------Subscription----------------------------
    Route::get('/subscriptions/office', [SubscriptionController::class, 'offices']);
    Route::get('/subscriptions/marketers', [SubscriptionController::class, 'marketers']);
    Route::get('/subscriptions/bank-employees ', [SubscriptionController::class, 'bankEmployees']);
    Route::post('/subscriptions', [SubscriptionController::class, 'store']);
    Route::get('/subscriptions', [SubscriptionController::class, 'subscriptions']);
    Route::put('/subscriptions/{defaultSubscription}', [SubscriptionController::class, 'update']);
});