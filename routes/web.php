<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// Send visitors on the home page straight to the catalog.
Route::redirect('/', '/courses');

// Task 1: list of courses
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

// Task 1: one course, picked by the {id} route parameter
Route::get('/courses/{id}', [CourseController::class, 'show'])
    ->whereNumber('id')
    ->name('courses.show');
