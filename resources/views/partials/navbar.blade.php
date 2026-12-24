<div class="flex items-center gap-2 text-sm">
    <a href="{{ route('students.index') }}"
        class="rounded px-3 py-1.5 {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        Students
    </a>
    <a href="{{ route('courses.index') }}"
        class="rounded px-3 py-1.5 {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
        Courses
    </a>
</div>