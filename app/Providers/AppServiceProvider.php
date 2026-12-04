<?php

namespace App\Providers;


use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Admin can manage all courses.
        // Normal users can manage their own courses.
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->isAdmin() || $user->id === $course->user_id;
        });

        // Only admins can view all courses.
        Gate::define('view-all-courses', function (User $user) {
            return $user->isAdmin();
        });

        // Only admins can manage all students.
        Gate::define('manage-all-students', function (User $user) {
            return $user->isAdmin();
        });
    }
}