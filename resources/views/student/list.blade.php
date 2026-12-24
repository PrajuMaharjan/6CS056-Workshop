<x-layouts.app title="Students">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Students</h1>
            <p class="text-sm text-gray-500">Keep student contact details in one place.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div>
                <label for="student-search" class="block text-sm">Search students</label>
                <input type="search" id="student-search" placeholder="Search students..." class="mt-1 rounded border px-3 py-2 text-sm">
            </div>
            <a href="{{ route('students.create') }}" class="rounded bg-blue-600 px-4 py-2 text-sm text-white">+ Add student</a>
        </div>
    </header>

    <div class="overflow-x-auto rounded border bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Name</th>
                    <th class="px-4 py-3 font-medium">Email</th>
                    <th class="px-4 py-3 font-medium">Phone</th>
                    <th class="px-4 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body" class="divide-y divide-gray-200">
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-between text-sm">
        <button
            type="button"
            id="student-previous"
            disabled
            class="rounded border bg-white px-3 py-1.5 disabled:opacity-50"
        >
            Previous
        </button>

        <span id="student-page" class="text-gray-600">Page 1</span>

        <button
            type="button"
            id="student-next"
            class="rounded border bg-white px-3 py-1.5 disabled:opacity-50"
        >
            Next
        </button>
    </div>
</x-layouts.app>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    async function loadStudents(page = 1) {
        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const search = document.querySelector('#student-search').value;

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        try {
            const response = await fetch(`/students/data?${params}`, {
                signal: studentController.signal
            });

            if (!response.ok) {
                throw new Error('Failed to load students');
            }

            const data = await response.json();

            document.querySelector('#student-table-body').innerHTML =
                renderStudents(data);

            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(currentStudentPage, lastStudentPage);

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            document.querySelector('#student-table-body').innerHTML = `
                <tr>
                    <td colspan="5" class="px-4 py-3 text-red-600">Something went wrong. Please try again.</td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {
        let studentTableRows = '';
        const csrfToken = @json(csrf_token());

        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5" class="px-4 py-3 text-gray-500">No students found.</td>
                </tr>
            `;
        }

        data.students.forEach(student => {
            studentTableRows += `
                <tr>
                    <td class="px-4 py-3">${student.id}</td>
                    <td class="px-4 py-3">${student.name}</td>
                    <td class="px-4 py-3">${student.email}</td>
                    <td class="px-4 py-3">${student.phone}</td>
                    <td class="flex items-center gap-2 px-4 py-3">
                        <a class="rounded border px-2.5 py-1 text-sm" href="/students/${student.id}">View</a>
                        <a class="rounded border px-2.5 py-1 text-sm" href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Delete this student?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="rounded bg-red-600 px-3 py-1.5 text-sm text-white">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        previousButton.disabled = currentStudentPage === 1;
        nextButton.disabled = currentStudentPage === lastStudentPage;

        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next')
        .addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

    document.querySelector('#student-previous')
        .addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

    document.querySelector('#student-search')
        .addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 500);
        });
</script>