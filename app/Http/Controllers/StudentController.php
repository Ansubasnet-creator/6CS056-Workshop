<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Validation rules (DRY)
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }

    // Only returns the page; students are loaded later with Fetch
    public function index()
    {
        return view('students.index');
    }

    // Returns one page of students as JSON (supports search)
    public function data(Request $request)
    {
        // Search term and requested page
        $search = trim($request->query('search', ''));
        $page = max((int) $request->query('page', 1), 1);
        $perPage = 10;

        $query = Student::query();

        // Apply the search condition if a term exists
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Count BEFORE skip/take so last_page is correct
        $total = $query->count();

        $students = $query->latest()
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => max((int) ceil($total / $perPage), 1),
        ]);
    }

    // Display registration form
    public function create()
    {
        return view('students.create');
    }

    // Save a new student
    public function store(Request $request)
    {
        $validatedData = $request->validate($this->rules());

        $student = Student::create($validatedData);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    // Display one student
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    // Display edit form
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Update student information
    public function update(Request $request, Student $student)
    {
        $validatedData = $request->validate($this->rules($student));

        $student->update($validatedData);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}