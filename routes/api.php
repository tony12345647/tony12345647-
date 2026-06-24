<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CmsBackend\SystemApiConfigController;
use App\Http\Controllers\Api\CmsBackend\AuthController;
use App\Http\Controllers\Api\CmsBackend\OrderController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::prefix('orders')->group(function () {
//入座點餐
Route::post('start', [OrderController::class, 'start']);
//記錄點餐
Route::post('items', [OrderController::class, 'items']);
//送餐狀態
Route::post('serve', [OrderController::class, 'serve']);
//結算盤數
Route::post('checkout', [OrderController::class, 'checkout']);
//櫃台收錢
Route::post('payment', [OrderController::class, 'payment']);
});

//廚房用
Route::prefix('kitchen')->group(function () {
    Route::get('orders', [OrderController::class, 'kitchen']);
    });

//收銀台用
Route::prefix('cashier')->group(function () {
    Route::get('orders', [OrderController::class, 'cashier']);
});

//菜單（給前端點餐畫面用）
Route::get('menu', [OrderController::class, 'menu']);