
<x-layouts.app title="Students">

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="text-sm text-gray-500">Manage the students enrolled at the institute.</p>
        </div>

        <a href="{{ route('students.create') }}" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
            Create Student
        </a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 p-4">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>

            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-hidden sm:max-w-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="table w-full min-w-[600px] text-left">
                <thead class="bg-gray-100 text-xs font-semibold uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex items-center justify-between gap-3 border-t border-gray-200 px-4 py-3">
            <button type="button" id="student-previous" disabled class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                Previous
            </button>

            <span id="student-page" class="text-sm text-gray-500">
                Page 1
            </span>

            <button type="button" id="student-next" class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
                Next
            </button>
        </div>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        // Get one page of students from the server and show it
        async function loadStudents(page = 1) {
            const search = document.querySelector('#student-search').value;
            const studentTableBody = document.querySelector('#student-table-body');

            // Cancel the previous request
            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams();

            if (search) {
                params.set('search', search);
            }

            params.set('page', page);

            try {
                const response = await fetch(`/students/data?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                studentTableBody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">Could not load students. Please try again.</td></tr>';
            }
        }

        // Show the text as it is, not as HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Convert the student data into table rows
        function renderStudents(data) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            let studentTableRows = '';

            if (data.students.length === 0) {
                studentTableRows = `
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                `;

                return studentTableRows;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">${student.id}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="/students/${student.id}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">View</a>
                                <a href="/students/${student.id}/edit" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="cursor-pointer rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-sm font-medium text-red-700 hover:bg-red-100">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Enable or disable the buttons and show the page number
        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on the first page.
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on the last page.
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display the current page.
            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        // Load the first page when the page is opened
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document
            .querySelector('#student-next')
            .addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

        // Previous button
        document
            .querySelector('#student-previous')
            .addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

        // Search from page 1 after the user stops typing
        document
            .querySelector('#student-search')
            .addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);

                studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
            });
    </script>

</x-layouts.app>
