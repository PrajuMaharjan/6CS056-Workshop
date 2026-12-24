<x-layouts.app title="Create Course">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Create course</h1>
        <p class="text-sm text-gray-500">Add a course to your collection.</p>
    </header>

    <form action="{{ route('courses.store') }}" method="POST" class="max-w-2xl rounded border bg-white p-6">
        @csrf
        @include('course._form')

        <div class="mt-6 flex items-center gap-4">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Create course</button>
            <a class="text-sm text-gray-600 underline" href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>