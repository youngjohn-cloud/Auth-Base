<?php

use Illuminate\Support\Facades\Route;

Route::prefix('user')->middleware('auth:api')->group(function () {
    Route::get('/', [App\Http\Controllers\UserController::class, 'index']);
    Route::get('/{id}', [App\Http\Controllers\UserController::class, 'show'])->middleware('check.permission:user.view');
    Route::patch('/{id}', [App\Http\Controllers\UserController::class, 'update']);
    Route::delete('/{id}', [App\Http\Controllers\UserController::class, 'destroy']);
});
Route::prefix('role')->middleware('auth:api')->group(function () {
    Route::get('/', [App\Http\Controllers\RoleController::class, 'index']);
    Route::get('/{id}', [App\Http\Controllers\RoleController::class, 'show']);
    Route::post('/', [App\Http\Controllers\RoleController::class, 'store'])->middleware('check.permission:role.create');
    Route::patch('/{id}', [App\Http\Controllers\RoleController::class, 'update']);
    Route::delete('/{id}', [App\Http\Controllers\RoleController::class, 'destroy']);
    Route::post('/{id}/assign-permissions', [App\Http\Controllers\RoleController::class, 'assignPermissions']);
    Route::post('/{id}/assign-role', [App\Http\Controllers\RoleController::class, 'assignRoleToUser']);
});
Route::prefix('permission')->middleware(['auth:api', 'check.permission:permission.manage'])->group(function () {
    Route::get('/', [App\Http\Controllers\PermissionController::class, 'index']);
    Route::get('/{id}', [App\Http\Controllers\PermissionController::class, 'show']);
    Route::post('/', [App\Http\Controllers\PermissionController::class, 'store']);
    Route::patch('/{id}', [App\Http\Controllers\PermissionController::class, 'update']);
    Route::delete('/{id}', [App\Http\Controllers\PermissionController::class, 'destroy']);
});
Route::post('/register', [App\Http\Controllers\UserController::class, 'store']);
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth:api');
Route::get('/fetch-external-users', [App\Http\Controllers\FectchExternalUsers::class, 'fetchUsers'])->middleware(['auth:api', 'check.permission:user.fetch_external']);
