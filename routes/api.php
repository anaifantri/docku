<?php

use App\Http\Controllers\Api\PasswordResetController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DocumentationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Auth Routes
Route::post('/login', LoginController::class);
Route::post('/logout', LogoutController::class)->middleware('auth:sanctum');

// Guest API Routes for Password Reset
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);

Route::get('/email/verify/{id}/{hash}', [UserController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/email/verification-notification', [UserController::class, 'resend'])
        ->middleware('throttle:6,1');
    //User Routes
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);
    Route::post('/users/register', [UserController::class, 'store']);
    Route::post('/users/destroy/{id}', [UserController::class, 'destroy']);
    Route::post('/users/{id}/update', [UserController::class, 'update']);
    Route::get('/user', function (Request $request) {
            return $request->user();
    });
    Route::middleware('verified')->group(function () {
        //Merchant Routes
        Route::get('/merchants', [MerchantController::class, 'index']);
        Route::get('/merchants/{id}', [MerchantController::class, 'show']);
        Route::post('/merchants', [MerchantController::class, 'store']);
        Route::post('/merchants/delete/{id}', [MerchantController::class, 'destroy']);
        Route::post('/merchants/{id}/edit', [MerchantController::class, 'update']);

        //Documentation Routes
        Route::get('/documentations', [DocumentationController::class, 'index']);
        Route::get('/documentations/{id}', [DocumentationController::class, 'show']);
        Route::get('/documentations/tracking/{number}', [DocumentationController::class, 'tracking']);
        Route::post('/documentations', [DocumentationController::class, 'store']);
        Route::post('/documentations/delete/{id}', [DocumentationController::class, 'destroy']);
        Route::post('/documentations/{id}/edit', [DocumentationController::class, 'update']);

        //Complaint Routes
        Route::get('/complaints', [ComplaintController::class, 'index']);
        Route::get('/complaints/{id}', [ComplaintController::class, 'show']);
        Route::post('/complaints', [ComplaintController::class, 'store']);
        Route::post('/complaints/delete/{id}', [ComplaintController::class, 'destroy']);
        Route::post('/complaints/{id}/edit', [ComplaintController::class, 'update']);
    });
});

