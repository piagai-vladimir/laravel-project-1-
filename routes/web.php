<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\student\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students/create', function () {
    return view('student.create');
});

Route::post('/students', [StudentController::class, 'store'])->name('students.post');

