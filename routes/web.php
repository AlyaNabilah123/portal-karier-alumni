<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Public\AlumniController;
use App\Http\Controllers\Public\JobVacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/lowongan', [JobVacancyController::class, 'index'])->name('jobs.index');
Route::get('/lowongan/{jobVacancy}', [JobVacancyController::class, 'show'])->name('jobs.show');
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
