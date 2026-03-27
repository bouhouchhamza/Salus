<?php

use App\Http\Controllers\AiAdvicesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\SymptomController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::apiResource("/symptoms", SymptomController::class);
    Route::get("/doctors/search", [DoctorController::class, "search"]);
    Route::apiResource("/doctors", DoctorController::class)->only(["index", 'show']);
    Route::apiResource("/appointements", AppointmentController::class);

    Route::post("/ai_advice", [AiAdvicesController::class, "store"]);
    Route::get("/ai_advice", [AiAdvicesController::class, "index"]);
});
