<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Ticket\TicketController;
use App\Http\Controllers\Ticket\TicketReplyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth Group
Route::group(['prefix' => 'auth'], function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);

    // With middleware
    Route::group(['middleware' => ['auth:sanctum']], function () {
        Route::get('/user', [AuthController::class, 'getUser']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// Ticket Group
Route::group(['prefix' => 'tickets', 'middleware' => ['auth:sanctum']], function () {
    Route::get('/', [TicketController::class, 'index']);
    Route::post('/', [TicketController::class, 'store']);
    Route::get('/{code}', [TicketController::class, 'show']);
});

// Ticket Reply Group
Route::group(['prefix' => 'ticket-reply/{code}', 'middleware' => ['auth:sanctum']], function () {
    Route::post('/', [TicketReplyController::class, 'store']);
});

// Dashboard Group
Route::group(['prefix' => 'dashboard', 'middleware' => ['auth:sanctum']], function () {
    Route::get('/stats', [DashboardController::class, 'getStatistic']);
});