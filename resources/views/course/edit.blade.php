<x-layouts.app title="Edit Course">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Edit course</h1>
        <p class="text-sm text-gray-500">Update the course details below.</p>
    </header>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="max-w-2xl rounded border bg-white p-6">
        @csrf
        @method('PUT')
        @include('course._form')

        <div class="mt-6 flex items-center gap-4">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Save changes</button>
            <a class="text-sm text-gray-600 underline" href="{{ route('courses.show', $course) }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>