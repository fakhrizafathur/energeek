<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

// Catch-all route for Vue Router
Route::get('/{path}', function () {
    return view('app');
})->where('path', '.*');
