<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Middleware\Member;     

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['namespace' => 'api'], function() {
    Route::post('/member/register', [MemberController::class, 'register']);
    Route::post('/member/login', [MemberController::class, 'login']);
    Route::put('/account', [MemberController::class, 'update']);

    Route::get('/blog', [BlogController::class, 'index']);

    Route::get('/product', [ProductController::class, 'index']);
    Route::get('/product/detail/{id}', [ProductController::class, 'detail']);
    Route::post('/product/add', [ProductController::class, 'store']);
    Route::post('/product/edit/{id}', [ProductController::class, 'update']);
    Route::delete('/product/delete/{id}', [ProductController::class, 'destroy']);
});