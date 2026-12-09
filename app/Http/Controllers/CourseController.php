<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Reusable validation rules (DRY)
    private function rules(?Course $course = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('courses', 'name')->ignore($course?->id),
            ],

            'description' => 'required|string|max:1000',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'required|boolean',
        ];
    }

    // Check whether the logged-in user is allowed to manage the course
    private function checkOwnership(Course $course): void
    {
        Gate::authorize('manage-course', $course);
    }

    // Display courses
    // Admin sees all courses; normal users see only their own courses
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            $courses = Course::latest()->get();
        } else {
            $courses = auth()->user()->courses()->latest()->get();
        }

        return view('courses.index', compact('courses'));
    }

    // Search courses by name (returns JSON)
    // Admin searches all courses; normal users search only their own
    public function search(Request $request)
    {
        // Extract the search parameter
        $search = trim($request->query('search', ''));

        // Start from a query already limited by the user's role
        $query = auth()->user()->isAdmin()
            ? Course::query()
            : auth()->user()->courses();

        // Only filter when a search term was supplied
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        return response()->json($query->latest()->get());
    }

    // Display course creation form
    public function create()
    {
        return view('courses.create');
    }

    // Store a new course under the logged-in user
    public function store(Request $request)
    {
        $validatedData = $request->validate($this->rules());

        auth()->user()->courses()->create($validatedData);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Display one course
    public function show(Course $course)
    {
        $this->checkOwnership($course);

        return view('courses.show', compact('course'));
    }

    // Display edit form
    public function edit(Course $course)
    {
        $this->checkOwnership($course);

        return view('courses.edit', compact('course'));
    }

    // Update course
    public function update(Request $request, Course $course)
    {
        $this->checkOwnership($course);

        $validatedData = $request->validate($this->rules($course));

        $course->update($validatedData);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        $this->checkOwnership($course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}