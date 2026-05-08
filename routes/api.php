<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\XAuthController;

Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::post('/xregister', [XAuthController::class, 'register']);
Route::post('/xlogin', [XAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('products', ProductController::class)->only(['index', 'show']);

    // Route untuk XAuthController
    Route::post('/xlogout', [XAuthController::class, 'logout']);
    Route::apiResource('xproducts', ProductController::class);
    Route::apiResource('xusers', UserController::class);
    Route::post('/xproducts/{id}/restore', [ProductController::class, 'restore']);
    Route::post('/xusers/{id}/restore', [UserController::class, 'restore']);
    Route::get('/xadmin/dashboard', [AdminController::class, 'adminDashboard']);
    Route::get('/xmember', [UserController::class, 'memberList']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('users', UserController::class);
    Route::apiResource('products', ProductController::class)->except(['index', 'show']);
    Route::post('/products/{id}/restore', [ProductController::class, 'restore']);
    Route::post('/users/{id}/restore', [UserController::class, 'restore']);
    Route::get('/admin/dashboard', [AdminController::class, 'adminDashboard']);
});

Route::middleware(['auth:sanctum', 'role:member|admin'])->group(function () {
    Route::get('/member', [UserController::class, 'memberList']);
});
