<?php

use App\Http\Controllers\avi_dveri\admin\Api\ManufacturerController as AdminManufacturerController;
use App\Http\Controllers\avi_dveri\admin\Api\AdminProductController;
use App\Http\Controllers\avi_dveri\ManufacturerController;
use App\Http\Controllers\FilterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::post('/filter', [FilterController::class, 'filter']);
Route::post('/filter/v2', [FilterController::class, 'filterV2']);
Route::post('/manufacturers', [ManufacturerController::class, 'manufacturers']);

Route::prefix('admin')->group(function () {
    Route::get('/manufacturers', [AdminManufacturerController::class, 'index']);
    Route::post('/manufacturers', [AdminManufacturerController::class, 'store']);
    Route::get('/manufacturers/{manufacturer}', [AdminManufacturerController::class, 'show']);
    Route::put('/manufacturers/{manufacturer}', [AdminManufacturerController::class, 'update']);
    Route::delete('/manufacturers/{manufacturer}', [AdminManufacturerController::class, 'destroy']);

    Route::post('/products',    [AdminProductController::class, 'getAdminProducts']);
    Route::post('product',      [AdminProductController::class, 'getAdminProduct']);
});

Route::get('/ping', function () {
    return response()->json(['ok' => true, 'from' => 'laravel']);
});