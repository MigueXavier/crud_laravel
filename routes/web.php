<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Models\Task;

Route::get('/', function () {
    return view('welcome');
});

//Route::resource('tasks', TaskController::class);

Route::get('/tasks', function()  {
    $tasks = Task::all();
    return view("tasks.index", compact("tasks"));
}) ->name('tasks.index');


Route::get('/tasks/create', function()  {

    return view("tasks.create");
})->name('tasks.create');

Route::post('/tasks', [TaskController::class, 'store']) -> name('tasks.store');


/*
Route::get('/tasks', [TaskController::class], 'index') ->name('tasks.index');


Route::get('/tasks/create', [TaskController::class], 'create')->name('tasks.create');


Route::post('/tasks', [TaskController::class], 'store') ->name('tasks.store');*/