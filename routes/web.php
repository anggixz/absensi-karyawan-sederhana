<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
Route::post('/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clock-in');
Route::post('/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clock-out');


// Made with <3 by Anggixz