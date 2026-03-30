<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lat1Controller;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk Exercise 1
Route::get('/lat1', [Lat1Controller::class, 'index']);

// Route untuk Exercise 2
Route::get('/lat1/m2', [App\Http\Controllers\Lat1Controller::class, 'method2']);