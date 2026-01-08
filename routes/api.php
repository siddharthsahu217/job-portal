<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\JobController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\CandidateApplicationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/
Route::middleware('api')->group(function () {

    /*
    | Health
    */
    Route::get('/ping', fn () => response()->json([
        'message' => 'API working'
    ]));

    /*
    | Auth
    */
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/google', [AuthController::class, 'google']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/select-role', [AuthController::class, 'selectRole']);
        });
    });

    /*
    | Public Jobs
    */
    Route::get('/jobs', [JobController::class, 'index']);
    Route::get('/jobs/{job}', [JobController::class, 'show']);

    /*
    | Employer Routes
    */
    Route::middleware(['auth:sanctum', 'role:employer'])->group(function () {
        Route::post('/jobs', [JobController::class, 'store']);
        Route::get('/jobs/{job}/applications', [ApplicationController::class, 'index']);
        Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus']);
    });

    /*
    | Candidate Routes
    */
    Route::middleware(['auth:sanctum', 'role:candidate'])->group(function () {
        Route::post('/jobs/{job}/apply', [ApplicationController::class, 'apply']);
        Route::get('/candidate/applications', [CandidateApplicationController::class, 'index']);
    });

});
