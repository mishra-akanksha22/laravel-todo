<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\todosController;

Route::get('/', [todosController::class,'index'])->name("todo.home");

Route::get('/create', function () {
    return view('layouts.create');
})->name("todo.create");

Route::get('/edit/{id}', [todosController::class,'edit'])->name("todo.edit");

Route::post('/create',[todosController::class,'store'])->name("todo.store");

Route::post('/delete/{id}',[todosController::class,'delete'])->name("todo.delete");

// ✅ Updated route for update
Route::put('/update/{id}', [todosController::class,'update'])->name("todo.update");