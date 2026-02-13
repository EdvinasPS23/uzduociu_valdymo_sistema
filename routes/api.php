<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskApiController;
use App\Http\Controllers\Api\TaskCommentApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Šitos route automatiškai turi prefixą: /api
| Pvz: /api/tasks
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    /*
    | AUTH
    */
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login',    [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/auth/logout', [AuthController::class, 'logout']);

        /*
        | TASKS (API)
        | IMPORTANT: pridedam name('api.')
        | Kad nesikirstų su web route vardais
        */
        Route::apiResource('tasks', TaskApiController::class)
            ->names('api.tasks');

        /*
        | COMMENTS
        */
        Route::post(
            '/tasks/{task}/comments',
            [TaskCommentApiController::class, 'store']
        )->name('api.tasks.comments.store');

        Route::delete(
            '/comments/{comment}',
            [TaskCommentApiController::class, 'destroy']
        )->name('api.comments.destroy');

        /*
        | XML EXPORT
        */
        Route::get(
            '/tasks-export/xml',
            [TaskApiController::class, 'exportXml']
        )->name('api.tasks.export.xml');

    });
});
