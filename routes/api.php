<?php

use App\Http\Controllers\Api\V1\Auth\AuthenticationController;
use App\Http\Controllers\Api\V1\Permissions\PermissionController;
use App\Http\Controllers\Api\V1\Roles\RoleController;
use App\Http\Controllers\Api\V1\Users\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




//Authentication Route
Route::post('/login',[AuthenticationController::class,'login']);
Route::post('/register',[AuthenticationController::class,'register']);
Route::middleware('auth:sanctum')->group(function () {

    // Profile Routes
    Route::delete('/logout', [AuthenticationController::class, 'logout']);
    Route::get('/me', [AuthenticationController::class, 'me']);

    // User Management
    Route::controller(UserController::class)->group(function () {
        Route::get('/users', 'index')->middleware('hasPermissions:view_users');
        Route::get('/users/{user}', 'show')->middleware('hasPermissions:view_user');
        Route::post('/users', 'store')->middleware('hasPermissions:create_user');
        Route::put('/users/{user}', 'update')->middleware('hasPermissions:update_user');
        Route::delete('/users/{user}', 'destroy')->middleware('hasPermissions:delete_user');
    });

    // Roles Management
    Route::controller(RoleController::class)->group(function () {
        Route::get('/roles', 'index')->middleware('hasPermissions:view_roles');
        Route::get('/roles/{role}', 'show')->middleware('hasPermissions:view_role');
        Route::post('/roles', 'store')->middleware('hasPermissions:create_role');
        Route::put('/roles/{role}', 'update')->middleware('hasPermissions:update_role');
        Route::delete('/roles/{role}', 'destroy')->middleware('hasPermissions:delete_role');
    });

    //  Assign & Remove Permissions from Roles
    Route::post('/roles/{role}/permissions', [RoleController::class, 'assignPermissions'])
        ->middleware('hasPermissions:update_role');
    Route::delete('/roles/{role}/permissions', [RoleController::class, 'removePermissions'])
        ->middleware('hasPermissions:update_role');

    //  Permissions Listing
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware('hasPermissions:view_permission');
});

