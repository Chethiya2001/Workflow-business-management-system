<?php

use App\Http\Controllers\Api\BusinessRecordApiController;
use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Api\WorkflowApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user()->load('role', 'company');
});

Route::middleware(['auth:sanctum', 'tenant'])->group(function () {
    Route::apiResource('records', BusinessRecordApiController::class);
    Route::apiResource('tasks', TaskApiController::class);

    Route::get('workflows', [WorkflowApiController::class, 'index']);
    Route::get('workflows/{workflow}', [WorkflowApiController::class, 'show']);
    Route::post('workflows/{workflow}/start', [WorkflowApiController::class, 'start']);
    Route::post('workflow-instances/{instance}/transition', [WorkflowApiController::class, 'transition']);
});
