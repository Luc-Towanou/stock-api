<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StoreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);


    //


    Route::apiResource('stores', StoreController::class)->only(['index', 'store']);
    Route::apiResource('articles', ArticleController::class)->only(['index', 'store']);
    Route::apiResource('sellers', SellerController::class)->only(['index', 'store']);

    Route::get('stores/{store}/stocks', [StockController::class, 'index']);
    Route::get('low-stock', [StockController::class, 'lowStock']);
    Route::patch('stores/{store}/articles/{article}/threshold', [StockController::class, 'updateThreshold']);
    Route::get('stores/{store}/articles/{article}/movements', [StockController::class, 'movements']);

    Route::post('stores/{store}/supplies', [OperationController::class, 'supply']);
    Route::post('stores/{store}/sales', [OperationController::class, 'sale']);
    Route::post('transfers', [OperationController::class, 'transfer']);


    
});