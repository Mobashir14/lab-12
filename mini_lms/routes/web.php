<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');;

// Teacher Routes
Route::resource('teachers', TeacherController::class)->only(['index', 'create', 'store']);

// Student Routes
Route::resource('students', StudentController::class)->only(['index', 'create', 'store']);