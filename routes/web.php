<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/events');
Route::view('/events', 'events.index');
