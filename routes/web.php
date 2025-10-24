<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

// Route::get('/', function () {
//     return view('index');
// });

Route::resource('cars', CarController::class);

// Route::get('/', [WelcomeController::class, 'index']); // optional future route
