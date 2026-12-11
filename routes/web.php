<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Skip the welcome page: go straight to the app
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Dashboard: admin sees system-wide stats, normal users see their own courses
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->isAdmin()) {
        $stats = [
            'Total Courses'  => Course::count(),
            'Active Courses' => Course::where('is_active', true)->count(),
            'Total Students' => Student::count(),
            'Total Users'    => User::count(),
        ];
        $recentCourses = Course::latest()->take(5)->get();
    } else {
        $stats = [
            'My Courses'     => $user->courses()->count(),
            'Active Courses' => $user->courses()->where('is_active', true)->count(),
        ];
        $recentCourses = $user->courses()->latest()->take(5)->get();
    }

    return view('dashboard', [
        'isAdmin'       => $user->isAdmin(),
        'stats'         => $stats,
        'recentCourses' => $recentCourses,
    ]);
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