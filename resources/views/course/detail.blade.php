<x-layouts.app title="Course Details">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Course details</h1>
    </header>

    <section class="max-w-2xl rounded border bg-white p-6">
        <h2 class="mb-4 text-xl font-semibold">{{ $course->name }}</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Description</dt><dd class="mt-1">{{ $course->description ?: 'No description provided.' }}</dd></div>
            <div><dt class="text-sm text-gray-500">Duration</dt><dd class="mt-1">{{ $course->duration }} weeks</dd></div>
            <div><dt class="text-sm text-gray-500">Fee</dt><dd class="mt-1">{{ number_format($course->fee, 2) }}</dd></div>
            <div><dt class="text-sm text-gray-500">Difficulty</dt><dd class="mt-1">{{ $course->difficulty }}</dd></div>
            <div><dt class="text-sm text-gray-500">Status</dt><dd class="mt-1">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd></div>
        </dl>

        <div class="mt-6 flex items-center gap-4">
            <a href="{{ route('courses.edit', $course) }}" class="rounded bg-blue-600 px-4 py-2 text-white">Edit course</a>
            <a href="{{ route('courses.index') }}" class="text-sm text-gray-600 underline">Back to courses</a>
        </div>
    </section>
</x-layouts.app>