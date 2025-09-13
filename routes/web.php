<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;


Route::get('/',[CourseController::class,'create']);
Route::post('/courses',[CourseController::class,'store'])->name('courses.store');
Route::get('/show',[CourseController::class,'show'])->name('courses.show');

