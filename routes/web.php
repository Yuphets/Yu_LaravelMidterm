<?php

use App\Http\Controllers\ClassroomsController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('posts', ClassroomsController::class);
Route::resource('tags', TeacherController::class);

