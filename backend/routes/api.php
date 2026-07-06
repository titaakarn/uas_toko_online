<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// --- PUBLIC API ROUTES ---
Route::post('/login', [AuthController::class, 'apiLogin']);
Route::post('/register', [AuthController::class, 'apiRegister']);
Route::get('/categories', [ShopController::class, 'apiCategories']);
Route::get('/products', [ShopController::class, 'apiProducts']);
Route::get('/products/{id}', [ShopController::class, 'apiProductDetail']);

// --- PROTECTED API ROUTES ---
Route::middleware('auth:sanctum')->group(function () {
    
    // User Profile
    Route::get('/user', function (Request $request) {
        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
                'role' => $request->user()->role,
            ]
        ]);
    });

    // Orders Endpoints
    Route::get('/orders', [OrderController::class, 'apiIndex']);
    Route::post('/orders', [OrderController::class, 'apiStore']);
    Route::get('/orders/{id}', [OrderController::class, 'apiShow']);
    Route::patch('/orders/{id}/cancel', [OrderController::class, 'apiCancel']);

    // Logout
    Route::post('/logout', [AuthController::class, 'apiLogout']);
});
