<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MailContentController;
use App\Http\Controllers\SendMailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->get('/csrf-token', function (Request $request) {
    return response()->json([
        'token' => csrf_token(),
    ]);
});

//Route::post('/login', [AuthController::class, 'login']);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/send-mail/create', [MailContentController::class, 'create']);

Route::post('/send-mail', [MailContentController::class, 'store']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [AuthController::class, 'user']);

    Route::post('/logout', [AuthController::class, 'logout']);
});
