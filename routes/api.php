<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OfferController;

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

Route::post('/register', [UserController::class, 'register']);

Route::post('/login', [UserController::class, 'login'])->name('login');

Route::middleware('auth:api')->group(function () {

    Route::resources([
        'categories' => CategoryController::class,
        'products' => ProductController::class,
        'favorites' => FavoriteController::class,
        'orders' => OrderController::class,
        'cart' => CartController::class,
        'offer' => OfferController::class,
    ]);

    Route::post('/logout', [UserController::class, 'logout']);
});
