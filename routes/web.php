<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrcodeController;
use App\Http\Controllers\PaymentController;

Route::get('/', [QrcodeController::class, 'index']);
Route::post('/generate', [QrcodeController::class, 'generate']);
Route::post('/pay', [PaymentController::class, 'pay']);

Route::get('/payment', function () {
    return view('payment');
});