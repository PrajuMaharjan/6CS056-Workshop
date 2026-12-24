<x-layouts.app title="Student Details">
    <header class="mb-6">
        <h1 class="text-2xl font-bold">Student details</h1>
    </header>

    <section class="max-w-2xl rounded border bg-white p-6">
        <h2 class="mb-4 text-xl font-semibold">{{ $student->name }}</h2>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><dt class="text-sm text-gray-500">Email</dt><dd class="mt-1">{{ $student->email }}</dd></div>
            <div><dt class="text-sm text-gray-500">Phone</dt><dd class="mt-1">{{ $student->phone }}</dd></div>
            <div><dt class="text-sm text-gray-500">Date of birth</dt><dd class="mt-1">{{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}</dd></div>
            <div><dt class="text-sm text-gray-500">Age</dt><dd class="mt-1">{{ $student->age ?? 'Not available' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-sm text-gray-500">Address</dt><dd class="mt-1">{{ $student->address ?: 'Not provided' }}</dd></div>
        </dl>

        <div class="mt-6 flex items-center gap-4">
            <a href="{{ route('students.edit', $student) }}" class="rounded bg-blue-600 px-4 py-2 text-white">Edit student</a>
            <a href="{{ route('students.index') }}" class="text-sm text-gray-600 underline">Back to students</a>
        </div>
    </section>
</x-layouts.app>
