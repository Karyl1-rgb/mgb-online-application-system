<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PositionApiController;
use App\Http\Controllers\Api\QualificationApiController;
use App\Http\Controllers\Api\RequirementApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// API Authentication
Route::post('/login', [AuthApiController::class, 'login']);

Route::post('/logout', [AuthApiController::class, 'logout'])
    ->middleware(['auth:sanctum', 'active']);

// Existing Sanctum user route
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware(['auth:sanctum', 'active']);

// Public: View available positions
Route::get('/positions', [PositionApiController::class, 'index']);

// Protected: Manage positions
Route::middleware(['auth:sanctum', 'active'])->group(function () {

    Route::apiResource('positions', PositionApiController::class)
        ->except(['index']);

});
// Public: View active qualifications
Route::get('/qualifications', [
    QualificationApiController::class,
    'index',
]);

// Protected: Manage qualifications
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::apiResource('qualifications', QualificationApiController::class)
        ->except(['index']);
});
// Public: View active requirements
Route::get('/requirements', [
    RequirementApiController::class,
    'index',
]);

// Protected: Manage requirements
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::apiResource('requirements', RequirementApiController::class)
        ->except(['index']);
});
