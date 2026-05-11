<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\API\ApiCategoriController;
use Illuminate\Support\Facades\Route;


Route::get('/categories', [ApiCategoriController::class, 'index'])->name('api.categories');
