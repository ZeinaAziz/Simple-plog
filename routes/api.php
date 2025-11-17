<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\CategoryController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


Route::prefix('auth')->group(function () {

    Route::post('/register',  [AuthController::class, 'register'])->middleware('throttle:register');
    Route::post('/login',     [AuthController::class, 'login'])->name('login')->middleware('throttle:login');

    Route::middleware(['auth:sanctum','throttle:api'])->group(function () {
        Route::get('/user',   [AuthController::class, 'user']);
        Route::post('/logout',[AuthController::class, 'logout']);
    });

});

Route::middleware(['auth:sanctum','throttle:api'])->group(function () {

    Route::apiResource('categories',  CategoryController::class);

    Route::delete('/posts/forceDelete/{id}',[PostController::class,'forceDelete']);
    Route::post('/posts/restore/{id}',[PostController::class,'restore']);
    Route::apiResource('/posts',PostController::class);

    Route::post('/comments/commentApproval/{comment}',[CommentController::class,'commentApproval']);
    Route::post('/comments/commentRegected/{comment}',[CommentController::class,'commentRegected']);
    Route::post('/comments/commentPending/{comment}',[CommentController::class,'commentPending']);
    Route::apiResource('/comments',CommentController::class);

    Route::apiResource('/users',UserController::class);

});












// Route::get('categories/{category:slug}', [CategoryController::class, 'show']);