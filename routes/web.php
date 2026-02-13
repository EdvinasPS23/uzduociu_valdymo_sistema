<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskCommentController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {

    /*
    | Dashboard
    */
    Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

    /*
    | Profile (Breeze)
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    | Tasks
    */
    Route::get('/tasks', [TaskController::class, 'index'])
        ->name('tasks.index');

    Route::post('/tasks', [TaskController::class, 'store'])  //priima „Create task“ užklausą
        ->name('tasks.store');

    // UŽDUOTIES DETALĖS
    Route::get('/tasks/{task}', [TaskController::class, 'show'])
        ->name('tasks.show');

    // STATUSAS (todo / doing / done)
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
        ->name('tasks.status');

    // REDAGAVIMAS
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])
        ->name('tasks.update');

    // TRYNIMAS (soft delete)
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy');

    /*
    | KOMENTARAI PRIE UŽDUOČIŲ
    */
    Route::post('/tasks/{task}/comments', [TaskController::class, 'storeComment'])
        ->name('tasks.comments.store');

    //  KOMENTARO TRYNIMAS (be teisių – kol kas)
    Route::delete('/comments/{comment}', [TaskCommentController::class, 'destroy'])
        ->name('comments.destroy');
});

require __DIR__ . '/auth.php';
