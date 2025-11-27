<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Home redirect to students list
Route::get('/', function () {
    return redirect()->route('students.index');
});

// RESTful CRUD routes
Route::resource('students', StudentController::class);
