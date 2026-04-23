<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Named route for login redirects (for authentication errors)
Route::get('/login', function () {
    return redirect('/');
})->name('login');
