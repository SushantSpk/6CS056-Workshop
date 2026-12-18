
<x-layouts.app title="Courses">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-500">Manage the courses offered by the institute.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
            Create Course
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-hidden sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="table w-full min-w-[600px] text-left">
                <thead class="bg-gray-100 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>

                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>

                            <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>

                            <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ number_format($course->fee, 2) }}</td>

                            <td class="px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>

                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $course->is_active ? 'Yes' : 'No' }}
                            </td>

                            <td class="px-4 py-3 text-sm whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">
                                        Edit
                                    </a>

                                    <x-delete-form
                                        :action="route('courses.destroy', $course)"
                                    />
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        // Get the matching courses from the server and show them in the table
        async function searchCourses(search) {
            // Cancel the previous request
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`/courses/search?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-sm text-red-600">Could not load courses. Please try again.</td></tr>';
            }
        }

        // Search only after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        // Show the text as it is, not as HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Build one table row for a course
        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">${course.id}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">${course.duration} weeks</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">${Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2 })}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.difficulty}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="px-4 py-3 text-sm whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                            <a href="/courses/${course.id}/edit" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-sm font-medium text-red-700 hover:bg-red-100">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }
    </script>

</x-layouts.app>
