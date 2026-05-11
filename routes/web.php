<?php

use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/RuangController', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

//News Controlling
Route::get('news', [NewsController::class, 'index'])->name('news');
Route::get('categories', [CategoriesController::class, 'index'])->name('categories');

Route::get('categories/create', [CategoriesController::class, 'create'])->name('categories.create');
Route::post('categories/store', [CategoriesController::class, 'store'])->name('categories.store');

Route::get('categories/edit/{id}', [CategoriesController::class, 'edit'])->name('categories.edit');
Route::put('categories/update/{id}', [CategoriesController::class, 'update'])->name('categories.update');

Route::delete('categories/destroy/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

Route::get('categories/restore/{id}', [CategoriesController::class, 'restore'])->name('categories.restore');
Route::get('categories/force-delete/{id}', [CategoriesController::class, 'forceDelete'])->name('categories.force-delete');
Route::delete('categories/force-delete/{id}', [CategoriesController::class, 'forceDelete'])->name('categories.force-delete');


Route::get('categories/force-delete-all', [CategoriesController::class, 'forceDeleteAll'])->name('categories.force-delete-all');
Route::get('categories/restore-all', [CategoriesController::class, 'restoreAll'])->name('categories.restore-all');
