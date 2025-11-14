<?php


use Illuminate\Support\Facades\Route; 

use App\Http\Controllers\UserdataController;

Route::get('/', function () {
    return view('welcome');
});

Route::auth();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/hello', [App\Http\Controllers\HomeController::class, 'hello'])->name('hello');
Route::get('/user', [App\Http\Controllers\HomeController::class, 'user'])->name('user');
Route::get('/laravell', [App\Http\Controllers\HomeController::class, 'laravell'])->name('laravell');
Route::post('/submit', [App\Http\Controllers\HomeController::class, 'submit'])->name('submit');
// Route::resource('userdata',[App\Http\Controllers\UserdataController::class]);
Route::resource('userdata', App\Http\Controllers\UserdataController::class);
// Route::resource('userdata',UserdataController::class);

use App\Http\Controllers\StudentController;

Route::get('/', [StudentController::class, 'index']);
Route::get('/table', [StudentController::class, 'table']);
Route::post('/student', [StudentController::class, 'store'])->name('students.store');
Route::resource('userdata',App\Http\Controllers\userdataController::class);
Route::resource('usermodel',App\Http\Controllers\dataController::class);
use App\Http\Controllers\DataController;

//Route::get('/user/edit/{id}', [dataController::class, 'edit'])->name('user.edit');
///Route::post('/user/update/{id}', [dataController::class, 'update'])->name('user.update');

Route::resource('/student',App\Http\Controllers\studentController::class);






