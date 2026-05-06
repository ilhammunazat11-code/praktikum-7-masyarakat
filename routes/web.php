<?php

use Illuminate\Support\Facades\Route;
use Illuminate\support\Facades\Auth;
use App\Http\Controllers\MasyarakatController;


Auth::routes();

Route::get('/', function () {
    return view('welcome');
});


Route::get('/masyarakat', [MasyarakatController::class, 'index']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('masyarakat', MasyarakatController::class)->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
