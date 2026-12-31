<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/events');
Route::resource('events', EventController::class);
Route::resource('categories', CategoryController::class)->except('show');