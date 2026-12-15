<?php

use App\Http\Controllers\DelayController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [UserController::class, 'LoginPage'])->name('login');
Route::post('/login', [UserController::class, 'store']);
Route::post('/logout', [UserController::class, 'destroy'])->middleware('auth');
Route::get('/schedule', [ScheduleController::class, 'index'])->middleware('auth')->name('schedule');
Route::get('/grade', [GradeController::class, 'create'])->middleware('auth')->name('grades.create');
Route::post('/grade', [GradeController::class, 'store'])->middleware('auth')->name('grades.store');
Route::get('/delay', [DelayController::class, 'create'])->middleware('auth')->name('delays.create');
Route::post('/delay', [DelayController::class, 'store'])->middleware('auth')->name('delays.store');
