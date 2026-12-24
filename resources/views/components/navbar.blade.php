<nav class="flex items-center justify-between border-b bg-white px-6 py-3">
    <a href="{{ url('/') }}" class="font-bold">Training Institute</a>
    <div class="flex items-center gap-4 text-sm">
        @guest
            <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'font-bold underline' : '' }}">Register</a>
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'font-bold underline' : '' }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'font-bold underline' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'font-bold underline' : '' }}">Students</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="rounded border px-3 py-1">Log Out</button>
            </form>
        @endauth
    </div>
</nav>