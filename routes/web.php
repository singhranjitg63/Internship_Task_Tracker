<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Task\TaskController;
use App\Http\Controllers\TaskSubmission\TaskSubmissionController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Report\ReportController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\TaskComment\TaskCommentController;

//dashbord route
Route::middleware('auth')
    ->controller(DashboardController::class)
    ->group(function () {
        Route::get('/', 'index')->name('dashboard');
    });

//logout route
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

//login route 
Route::middleware('guest')
    ->controller(AuthController::class)
    ->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.submit');
    });

//interns route
Route::prefix('interns')
    ->middleware('auth')
    ->controller(UserController::class)
    ->group(function () {
        Route::get('/', 'index')->name('internsListing');
        Route::get('/create', 'create')->name('addInterns');
        Route::post('/store', 'store')->name('interns.store');
        Route::get('/edit/{id}', 'edit')->name('interns.edit');
        Route::put('/update/{id}', 'update')->name('interns.update');
        Route::delete('/delete/{id}', 'destroy')->name('interns.delete');
        Route::get('/view/{id}', 'viewIntern')->name('interns.view');
    });

//tasks route 
Route::prefix('tasks')
    ->middleware('auth')
    ->controller(TaskController::class)
    ->group(function () {
        Route::get('/', 'index')->name('tasks.index');
        Route::get('/create', 'create')->name('tasks.create');
        Route::post('/store', 'store')->name('tasks.store');
        Route::get('/edit/{id}', 'edit')->name('tasks.edit');
        Route::put('/update/{id}', 'update')->name('tasks.update');
        Route::delete('/delete/{id}', 'destroy')->name('tasks.delete');
        Route::get('/view/{id}', 'viewTask')->name('tasks.view');
        Route::get('/review/{id}', 'review')->name('tasks.review');
        Route::post('/review/{id}', 'submitReview')->name('tasks.review.submit');
        Route::get('/{task}/start', 'startTask')->name('tasks.start');
        Route::get('/my-tasks', 'myTasks')->name('tasks.myTasks');
        Route::get('/my-tasks/{id}', 'showMyTask')->name('showMyTask');
        Route::get('/download/{task}','download')->name('tasks.download');
    });

//submission route  
Route::prefix('submissions')
    ->middleware('auth')
    ->controller(TaskSubmissionController::class)
    ->group(function () {
        Route::get('/', 'index')->name('submissions.index');
        Route::get('/create/{task}', 'create')->name('submissions.create');
        Route::post('/store/{task}', 'store')->name('submissions.store');
        Route::get('/view/{submission}', 'show')->name('submissions.show');
        Route::get('/download/{submission}','download')->name('submissions.download');
    });

//profile route 
Route::prefix('profile')
    ->middleware('auth')
    ->controller(UserController::class,)
    ->name('profile.')
    ->group(function () {
        Route::get('/', 'profile')->name('index');
        Route::put('/update',  'updateProfile')->name('update');
        Route::put('/password',  'changePassword')->name('password');
    });

//reports route
Route::prefix('reports')
    ->name('reports.')
    ->controller(ReportController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
    });

//comment route
Route::middleware('auth')
    ->controller(TaskCommentController::class)
    ->group(function () {
        Route::get('/tasks/{task}/comments', 'index')->name('comments.index');
        Route::post('/tasks/{task}/comments', 'store')->name('comments.store');
    });

