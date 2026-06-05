<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('dashbosrd');
})->name('dashbosrd');



Route::prefix('interns')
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


Route::prefix('tasks')
    ->controller(TaskController::class)
    ->group(function () {
        Route::get('/', 'index')->name('tasks.index');
        Route::get('/create', 'create')->name('tasks.create');
        Route::post('/store', 'store')->name('tasks.store');
        Route::get('/edit/{id}', 'edit')->name('tasks.edit');
        Route::put('/update/{id}', 'update')->name('tasks.update');
        Route::delete('/delete/{id}', 'destroy')->name('tasks.delete');
        Route::get('/view/{id}', 'viewTask')->name('tasks.view');
    });
