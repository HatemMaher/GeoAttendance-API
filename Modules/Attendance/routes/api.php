<?php

use Illuminate\Support\Facades\Route;
use Modules\Attendance\Presentation\Controllers\AttendanceController;

Route::prefix('api/v1/attendance')
    ->middleware('auth:sanctum')
    ->group(function () {

        Route::post('/check-in', [AttendanceController::class, 'checkIn']);
        Route::post('/check-out', [AttendanceController::class, 'checkOut']);
    });
