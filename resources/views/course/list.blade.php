<x-layouts.app title="Courses">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="text-sm text-gray-500">Browse and manage available courses.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div>
                <label for="course-search" class="block text-sm">Search courses</label>
                <input type="search" id="course-search" placeholder="Search by course name..." class="mt-1 rounded border px-3 py-2 text-sm">
            </div>
            <a href="{{ route('courses.create') }}" class="rounded bg-blue-600 px-4 py-2 text-sm text-white">+ Create course</a>
        </div>
    </header>

    <div class="overflow-x-auto rounded border bg-white">
        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-medium">ID</th>
                    <th class="px-4 py-3 font-medium">Name</th>
                    <th class="px-4 py-3 font-medium">Duration</th>
                    <th class="px-4 py-3 font-medium">Fee</th>
                    <th class="px-4 py-3 font-medium">Difficulty</th>
                    <th class="px-4 py-3 font-medium">Active</th>
                    <th class="px-4 py-3 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results" class="divide-y divide-gray-200">
                @forelse($courses as $course)
                    <tr>
                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration }} weeks</td>
                        <td class="px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="flex items-center gap-2 px-4 py-3">
                            <a class="rounded border px-2.5 py-1 text-sm" href="{{ route('courses.show', $course) }}">View</a>
                            <a class="rounded border px-2.5 py-1 text-sm" href="{{ route('courses.edit', $course) }}">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
let searchController = null;
async function searchCourses(search) {
    if (searchController) {
        searchController.abort();
    }
    searchController = new AbortController();
    const params = new URLSearchParams({
        search: search
    });

    try {
        const response = await fetch(`/courses/search?${params}`, {
            signal: searchController.signal
        });
        if (!response.ok) {
            throw new Error('Failed to fetch courses');
        }
        const courses = await response.json();

        courseResults.innerHTML = '';

        if (courses.length === 0) {
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-3 text-gray-500">No courses found.</td>
                </tr>
            `;
            return;
        }
        courses.forEach(course => {
            courseResults.innerHTML += buildTableRow(course);
        });
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }
        console.error(error);
        courseResults.innerHTML = `
            <tr>
                <td colspan="7" class="px-4 py-3 text-red-600">Something went wrong.</td>
            </tr>
        `;
    }
}
// searchInput.addEventListener('input', function() {
// searchCourses(this.value);
// });

// debouncing
let searchTimeout;

searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value);
    }, 500);
});

function buildTableRow(course) {
   const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        return `
            <tr>
                <td class="px-4 py-3">${course.id}</td>
                <td class="px-4 py-3">${course.name}</td>
                <td class="px-4 py-3">${course.duration}</td>
                <td class="px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3">${course.difficulty}</td>
                <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="flex items-center gap-2 px-4 py-3">
                    <a class="rounded border px-2.5 py-1 text-sm" href="/courses/${course.id}">View</a>
                    <a class="rounded border px-2.5 py-1 text-sm" href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="rounded bg-red-600 px-3 py-1.5 text-sm text-white">Delete</button>
                    </form>
                </td>
            </tr>
        `
}
</script>