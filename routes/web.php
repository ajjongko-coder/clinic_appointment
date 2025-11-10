<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Swagger UI
Route::get('/docs', function () {
    return redirect('/api/documentation');
});
