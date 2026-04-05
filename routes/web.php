<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::prefix('cms/admin/')->group(
    function () {
        // Route::view('', 'cms.parent')->name('parent');
        Route::view('', 'cms.temp')->name('parent');
        Route::resource('tasks', TaskController::class);
        Route::post('tasks_update/{id}', [TaskController::class, 'update'])->name('tasks_update');
        Route::get('tasks_trashed', [TaskController::class, 'trashed'])->name('tasks_trashed');
        Route::get('tasks_restore/{id}', [TaskController::class, 'restore'])->name('tasks_restored');
        Route::get('tasks_force/{id}', [TaskController::class, 'force'])->name('tasks_force');
        Route::get('tasks_forceAll', [TaskController::class, 'forceAll'])->name('tasks_forceAll');

    }
);
