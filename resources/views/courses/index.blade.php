<x-layouts.app title="Courses">
    <div class="card">
        <h1>Course Management System</h1>

        <p>Manage all available courses here.</p>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            + Add New Course
        </a>

        <div class="form-group">
            <label for="course-search">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
            >
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="course-results">
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} Weeks</td>
                        <td>Rs. {{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </td>
                        <td>
                            <a href="{{ route('courses.show', $course) }}"
                               class="btn btn-primary">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="btn btn-success">
                                Edit
                            </a>

                            <x-delete-form
                                :action="route('courses.destroy', $course)"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const csrfToken = '{{ csrf_token() }}';

        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function searchCourses(search) {
            // Abort the previous request so old responses can't overwrite new ones
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML =
                        '<tr><td colspan="7">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                // A cancelled request is expected, not a real failure
                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML =
                    '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';
            }
        }

        // Debounce: wait until the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} Weeks</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td>
                        <a href="/courses/${course.id}" class="btn btn-primary">View</a>
                        <a href="/courses/${course.id}/edit" class="btn btn-success">Edit</a>
                        <form action="/courses/${course.id}" method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>