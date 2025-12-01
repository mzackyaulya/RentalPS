<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsoleController;

Route::get('/', function () {
    return view('layout.main');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ROUTE CONSOLE
Route::get('/console', [ConsoleController::class, 'index'])->name('console.index');
Route::get('/console/create', [ConsoleController::class, 'create'])->name('console.create');
Route::post('/console/store', [ConsoleController::class, 'store'])->name('console.store');
Route::get('/console/{console}/edit', [ConsoleController::class, 'edit'])->name('console.edit');
Route::put('/console/{console}/update', [ConsoleController::class, 'update'])->name('console.update');
Route::delete('/console/{console}/delete', [ConsoleController::class, 'destroy'])->name('console.delete');
