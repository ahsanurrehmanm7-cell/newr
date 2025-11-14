<?php

use Illuminate\Support\Facades\Route;

Route::get('/page', function () {
    return view('page');
});
Route::get('/', function () {
    return view('welcome');
});
Route::get('/hello', function () {
    return view('hello');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\homeController::class,'index']);

