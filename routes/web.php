<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskSubmissionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskCommentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('dashbosrd');
})->name('dashbosrd');


Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::middleware('auth')->group(function () {

    Route::get('/interns', function () {
        return view('index');
    })->name('internsListing');

});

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
        Route::get('/review/{id}', 'review')->name('tasks.review');
        Route::post('/review/{id}', 'submitReview')->name('tasks.review.submit');
    });
    Route::get('/my-tasks', [TaskController::class, 'myTasks'])
    ->name('tasks.myTasks');
    Route::get('/my-tasks/{id}', [TaskController::class, 'showMyTask'])
            ->name('showMyTask');
    
    

Route::prefix('submissions')
    ->controller(TaskSubmissionController::class)
    ->group(function () {
        Route::get('/', 'index')
            ->name('submissions.index');
        // Show submit task form
        Route::get('/create/{task}', 'create')
            ->name('submissions.create');

        // Store submission
        Route::post('/store/{task}', 'store')
            ->name('submissions.store');

        // View submission details
        Route::get('/view/{submission}', 'show')
            ->name('submissions.show');
    });


Route::get('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/login');

})->name('logout');

//profile route 
Route::middleware('auth')
    ->prefix('profile')
    ->name('profile.')
    ->group(function () {

        Route::get('/', [UserController::class, 'profile'])
            ->name('index');

        Route::put('/update', [UserController::class, 'updateProfile'])
            ->name('update');

        Route::put('/password', [UserController::class, 'changePassword'])
            ->name('password');
    });

Route::prefix('comments')
    ->controller(TaskCommentController::class)
    ->group(function () {

        Route::get('/{task}', 'index')
            ->name('comments.index');

        Route::post('/store/{task}', 'store')
            ->name('comments.store');
    });
