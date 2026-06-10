<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\Controllers\AuthController;
use App\Http\Controllers\Auth\Controllers\LoginController;
use App\Http\Controllers\Auth\Controllers\LogoutController;
use App\Http\Controllers\Orders\Controllers\ApiOrderController;
use App\Http\Controllers\Branches\Controllers\ApiBranchController;
use App\Http\Controllers\Products\Controllers\ApiProductController;
use App\Http\Controllers\Companies\Controllers\ApiCompanyController;
use App\Http\Controllers\Customers\Controllers\ApiCustomerController;
use App\Http\Controllers\Categories\Controllers\ApiCategoryController;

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

Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LogoutController::class, 'logout']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();

    Route::resource('branch', ApiBranchController::class);
    Route::resource('category', ApiCategoryController::class);
    Route::resource('company', ApiCompanyController::class);
    Route::resource('order', ApiOrderController::class);
    Route::resource('product', ApiProductController::class);
});

Route::middleware('auth:sanctum')->post('/company/switch', [CompanyContextController::class,'switch']);
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:sactum')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});