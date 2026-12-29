<?php

use App\Http\Controllers\Api\SeohubPostController;
use App\Http\Middleware\VerifySeohubApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('seohub')
    ->middleware(VerifySeohubApiKey::class)
    ->group(function () {
        Route::get('/ping', [SeohubPostController::class, 'ping']);
        Route::post('/articles', [SeohubPostController::class, 'storeOrUpdate']);
        Route::delete('/articles/{post}', [SeohubPostController::class, 'destroy']);
    });