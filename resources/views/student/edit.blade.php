<x-layouts.app title="Edit Student">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Edit student</h1>
        <p class="text-sm text-gray-500">Update {{ $student->name }}'s details.</p>
    </header>

    <form action="{{ route('students.update', $student) }}" method="POST" class="max-w-2xl rounded border bg-white p-6">
        @csrf
        @method('PUT')
        <x-students.form :student="$student" />

        <div class="mt-6 flex items-center gap-4">
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-white">Save changes</button>
            <a class="text-sm text-gray-600 underline" href="{{ route('students.show', $student) }}">Cancel</a>
        </div>
    </form>
</x-layouts.app>
