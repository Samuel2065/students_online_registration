<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes d'authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées nécessitant une authentification
Route::middleware('auth:sanctum')->group(function () {
    // Routes pour l'inscription des étudiants
    Route::prefix('student')->group(function () {
        Route::post('/register1', [StudentApiController::class, 'register1']);
        Route::post('/register2', [StudentApiController::class, 'register2']);
        Route::post('/register3', [StudentApiController::class, 'register3']);
        Route::post('/register4', [StudentApiController::class, 'register4']);
        Route::post('/register5', [StudentApiController::class, 'register5']);
        Route::post('/register6', [StudentApiController::class, 'register6']);
    });

    // Route pour obtenir les informations de l'utilisateur connecté
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);
});
