<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\TransactionController;
use App\Http\Controllers\API\MerchantController;
use App\Http\Controllers\API\AccountController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // Route utilisateur existante
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Routes des transactions
    Route::prefix('transactions')->group(function () {
        Route::post('/transfer', [TransactionController::class, 'transfer']);
        Route::post('/payment', [TransactionController::class, 'payment']);
        Route::get('/', [TransactionController::class, 'index']);
        Route::get('/{id}', [TransactionController::class, 'show']);
    });

    // Routes des marchands
    Route::prefix('merchants')->group(function () {
        Route::get('/', [MerchantController::class, 'index']);
        Route::post('/', [MerchantController::class, 'store']);
        Route::get('/{id}', [MerchantController::class, 'show']);
        Route::put('/{id}', [MerchantController::class, 'update']);
        Route::delete('/{id}', [MerchantController::class, 'destroy']);
    });

    // Routes des comptes
    Route::prefix('accounts')->group(function () {
        Route::get('/', [AccountController::class, 'index']);
        Route::post('/', [AccountController::class, 'store']);
        Route::get('/{id}', [AccountController::class, 'show']);
        Route::get('/{id}/balance', [AccountController::class, 'balance']);
    });
});
