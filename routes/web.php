<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/posts', [PostController::class, 'index']);
Route::get('/create', [PostController::class, 'create']);
Route::post('/store', [PostController::class, 'store'])->name('store');
Route::get('/message', [PostController::class, 'message'])->name('message');

Route::get('/', function () {
    return view('home');
});


Route::get('/home', function () {
    return view('sub/index');
});

// Login Routes
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [PostController::class, 'login'])->name('login.authenticate');

Route::post('/logout', [PostController::class, 'logout'])->name('logout');
