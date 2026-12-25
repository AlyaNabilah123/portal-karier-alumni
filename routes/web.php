<?php

use App\Http\Controllers\Admin\AlumniController as AdminAlumniController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\JobVacancyController as AdminJobVacancyController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Public\AlumniController;
use App\Http\Controllers\Public\JobVacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/lowongan', [JobVacancyController::class, 'index'])->name('jobs.index');
Route::get('/lowongan/{jobVacancy}', [JobVacancyController::class, 'show'])->name('jobs.show');
Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('lowongan', AdminJobVacancyController::class)
        ->parameters(['lowongan' => 'jobVacancy'])
        ->names('jobs')
        ->except(['show']);
    Route::resource('alumni', AdminAlumniController::class)
        ->parameters(['alumni' => 'alumni'])
        ->names('alumni')
        ->except(['show']);
    Route::resource('berita', AdminPostController::class)
        ->parameters(['berita' => 'post'])
        ->names('posts')
        ->except(['show']);
    Route::resource('program-studi', AdminStudyProgramController::class)
        ->parameters(['program-studi' => 'studyProgram'])
        ->names('study-programs')
        ->except(['show']);
    Route::resource('fasilitas', AdminFacilityController::class)
        ->parameters(['fasilitas' => 'facility'])
        ->names('facilities')
        ->except(['show']);
    Route::get('/halaman', [AdminPageController::class, 'edit'])->name('pages.edit');
    Route::put('/halaman', [AdminPageController::class, 'update'])->name('pages.update');
});
