<?php

use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    Artisan::call('storage:link');
    return 'Storage linked successfully!';
});

Route::get('callback', [SubscriptionController::class, 'callback'])->name('myfatoorah.callback');


