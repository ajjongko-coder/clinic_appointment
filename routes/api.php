<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\SpecialtyController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\PrescriptionController;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    // Public auth routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // Public read-only endpoints
    Route::get('specialties', [SpecialtyController::class, 'index']);
    Route::get('specialties/{specialty}', [SpecialtyController::class, 'show']);
    Route::get('doctors', [DoctorController::class, 'index']);
    Route::get('doctors/{doctor}', [DoctorController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);

        Route::apiResource('patients', PatientController::class);
        Route::apiResource('specialties', SpecialtyController::class)->except(['index', 'show']);
        Route::apiResource('doctors', DoctorController::class)->except(['index', 'show']);
        Route::apiResource('appointments', AppointmentController::class);
        Route::apiResource('prescriptions', PrescriptionController::class);
    });
});


