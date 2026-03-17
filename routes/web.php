<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "<h1>¡Hola Mundo! Mi primer Laravel</h1>";
});
Route::post('/crear', [TaskController::class, 'crearTarea']);
Route::get('/tareas', [TaskController::class, 'listaTareas']);
Route::get('/borrar/{id}', [TaskController::class, 'borrarTarea']);
Route::get('/completar/{id}', [TaskController::class, 'completarTarea']);

