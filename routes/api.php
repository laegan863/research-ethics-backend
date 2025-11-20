<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Middleware\MiddlewareGuard;

Route::middleware(MiddlewareGuard::class)->group(function () {
    Route::apiResource('users', UserController::class);
});