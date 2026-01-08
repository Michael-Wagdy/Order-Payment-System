<?php

use App\Actions\AuthenticateUser;
use App\Actions\RegisterUser;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', function (RegisterRequest $request, RegisterUser $action) {
    return response()->json($action->execute($request->validated()), 201);
});

Route::post('/login', function (LoginRequest $request, AuthenticateUser $action) {
    return response()->json($action->execute($request->validated()));
});



/*
|--------------------------------------------------------------------------
| Protected Routes (JWT)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Order Management
    Route::apiResource('orders', OrderController::class);

    // Payment Management
    Route::get('payments', [PaymentController::class, 'index']);
    Route::post('orders/{order}/pay', [PaymentController::class, 'process']);

    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    });
});
