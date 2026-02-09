<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CabinetController;
use App\Http\Controllers\Api\PageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1')->group(function () {
    // Organization Info
    Route::get('/organization', [OrganizationController::class, 'index']);
    
    // Posts (News & Events)
    Route::get('/posts', [PostController::class, 'index']);
    Route::get('/posts/{slug}', [PostController::class, 'show']);
    
    // Cabinets
    Route::get('/cabinets', [CabinetController::class, 'index']);
    Route::get('/cabinets/active', [CabinetController::class, 'active']);
    Route::get('/cabinets/{id}', [CabinetController::class, 'show']);
    
    // Pages
    Route::get('/pages/{slug}', [PageController::class, 'show']);
});
