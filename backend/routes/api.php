<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CraftProjectController;
use App\Http\Controllers\Api\ProjectMaterialController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    Route::apiResource('projects', CraftProjectController::class);

    Route::get(
        '/projects/{project}/materials',
        [ProjectMaterialController::class, 'index']
    )->whereNumber('project');

    Route::post(
        '/projects/{project}/materials',
        [ProjectMaterialController::class, 'store']
    )->whereNumber('project');
});
