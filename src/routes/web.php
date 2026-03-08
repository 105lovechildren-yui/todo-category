<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\CategoryController;

Route::middleware(['auth'])->group(function () {
	// Todo関連
	Route::get('/', [TodoController::class, 'index'])->name('todo.index');
	Route::post('/todos', [TodoController::class, 'store'])->name('todo.store');
	Route::get('/todos/search', [TodoController::class, 'search'])->name('todo.search');
	Route::patch('/todos/{todo}', [TodoController::class, 'update'])->name('todo.update');
	Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todo.destroy');

	// カテゴリ関連
	Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');
	Route::post('/categories', [CategoryController::class, 'store'])->name('category.store');
	Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('category.update');
	Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
});
