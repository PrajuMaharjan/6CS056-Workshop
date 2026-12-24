<x-layouts.app title="Create Student">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Add student</h1>
        <p class="text-sm text-gray-500">Create a student record for the shared directory.</p>
    </header>

    <form action="{{ route('students.store') }}" method="POST" class="max-w-2xl rounded border bg-white p-6">
        @csrf
        <x-students.form :student="new \App\Models\Student()" />

        <div class="mt-6 flex items-center gap-4">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Add student</button>
            <a class="text-sm text-gray-600 underline" href="{{ route('students.index') }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>
