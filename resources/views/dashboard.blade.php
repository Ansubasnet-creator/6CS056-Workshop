<x-layouts.app title="Dashboard">
    <div class="card">
        <h1>Welcome, {{ auth()->user()->name }}</h1>

        <p>
            {{ $isAdmin
                ? 'Here is an overview of the whole system.'
                : 'Here is an overview of your courses.' }}
        </p>

        <div style="display:flex; gap:16px; flex-wrap:wrap; margin:20px 0;">
            @foreach ($stats as $label => $value)
                <div style="flex:1; min-width:160px; padding:16px; border:1px solid #ddd; border-radius:8px;">
                    <div style="font-size:14px; opacity:0.7;">{{ $label }}</div>
                    <div style="font-size:32px; font-weight:bold;">{{ $value }}</div>
                </div>
            @endforeach
        </div>

        <h2>{{ $isAdmin ? 'Recently Added Courses' : 'My Recent Courses' }}</h2>

        @if ($recentCourses->isEmpty())
            <p>No courses yet.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Course Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentCourses as $course)
                        <tr>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->duration }} Weeks</td>
                            <td>Rs. {{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                            <td>
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-primary">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <p style="margin-top:20px;">
            <a href="{{ route('courses.index') }}" class="btn btn-primary">All Courses</a>
            <a href="{{ route('students.index') }}" class="btn btn-success">All Students</a>
        </p>
    </div>
</x-layouts.app>