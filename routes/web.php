<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternController;

Route::get('/', function () {
    return view('dashbosrd');
})->name('dashbosrd');
Route::get('/intern', function () {
    return view('intern');
});


Route::prefix('interns')
    ->controller(InternController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('internsListing');

        Route::get('/create', 'create')
            ->name('addInterns');

        Route::post('/store', 'store')
            ->name('interns.store');

        Route::get('/edit/{id}', 'edit')
            ->name('interns.edit');

        Route::put('/update/{id}', 'update')
            ->name('interns.update');

        Route::delete('/delete/{id}', 'destroy')
            ->name('interns.delete');

    });
    Route::get('/task', function () {
        return view('tasksListing');
    })->name('tasksListing');