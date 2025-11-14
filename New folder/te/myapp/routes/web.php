<?php


use Illuminate\Support\Facades\Route; 

use App\Http\Controllers\UserdataController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/hello', [App\Http\Controllers\HomeController::class, 'hello'])->name('hello');
Route::get('/user', [App\Http\Controllers\HomeController::class, 'user'])->name('user');
Route::get('/laravell', [App\Http\Controllers\HomeController::class, 'laravell'])->name('laravell');
Route::post('/submit', [App\Http\Controllers\HomeController::class, 'submit'])->name('submit');
Route::resource('userdata',UserdataController::class);
