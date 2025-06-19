<?php

use Illuminate\Support\Facades\Route;

// Define the main route for the application
Route::get('/', function () {
    return view('welcome');
});

// Define routes for error handling
Route::fallback(function () {
    return redirect('/');
});

// Additional routes can be defined here as needed
