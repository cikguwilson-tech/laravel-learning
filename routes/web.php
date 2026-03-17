<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/greeting', function () {
    return view('greeting', ['name' => 'Agus']);
});

Route::get('/home', function () {
    return view('home');
});