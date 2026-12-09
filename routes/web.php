<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes accessible only to logged-in users
Route::middleware('auth')->group(function () {

    // Student data (JSON) - must be BEFORE the resource route
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student CRUD
    Route::resource('students', StudentController::class);

    // Course search - must be BEFORE the resource route
    Route::get('courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course CRUD
    Route::resource('courses', CourseController::class);

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Authentication routes
require __DIR__.'/auth.php';