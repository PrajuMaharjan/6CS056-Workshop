@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/blade.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <x-navbar />

    <main class="mx-auto px-6 py-8 {{ request()->routeIs('login', 'register') ? 'max-w-md' : 'max-w-6xl' }}">
        <x-alert />

        @if ($errors->any() && ! request()->routeIs('login', 'register'))
            <div class="mb-4 rounded border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                Please correct the highlighted fields and try again.
            </div>
        @endif

        {{ $slot }}
    </main>

    <x-footer />
</body>


    <x-footer />
</body>
</html>