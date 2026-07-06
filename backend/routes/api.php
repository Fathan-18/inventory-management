<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DepartmentController;
use App\Http\Controllers\Api\V1\MemberController;
use App\Http\Controllers\Api\V1\PositionController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\InventoryStatusController;
use App\Http\Controllers\Api\V1\InventoryController;
use App\Http\Controllers\Api\V1\InventoryImageController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);
        
        Route::get('dashboard/summary', [DashboardController::class, 'summary']);
        
        Route::get('reports/inventory/export/excel', [ReportController::class, 'exportExcel']);
        Route::get('reports/inventory/export/pdf', [ReportController::class, 'exportPdf']);
        Route::get('reports/inventory', [ReportController::class, 'inventory']);

        Route::apiResource('departments', DepartmentController::class);
        Route::apiResource('positions', PositionController::class);
        Route::apiResource('members', MemberController::class);
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('inventory-statuses', InventoryStatusController::class);
        Route::apiResource('inventories', InventoryController::class);
        Route::delete('inventories/{inventory}/images/{image}', [InventoryImageController::class, 'destroy']);
    });
});
