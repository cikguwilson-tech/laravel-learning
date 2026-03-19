<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/home', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);