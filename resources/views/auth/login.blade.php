<x-layouts.app title="Sign in">
    <div class="flex min-h-[calc(100vh-4rem)] items-center justify-center bg-slate-50 px-4 py-12">
        <section class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Sign in</h1>
                <p class="mt-1 text-sm text-slate-500">Access your courses and student records.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                        autofocus
                        @class([
                            'mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition outline-none focus:ring-2',
                            'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has('email'),
                            'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' => ! $errors->has('email'),
                        ])
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        @class([
                            'mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition outline-none focus:ring-2',
                            'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has('password'),
                            'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' => ! $errors->has('password'),
                        ])
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 active:bg-indigo-800"
                >
                    Sign in
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                New here?
                <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500 hover:underline">
                    Create an account
                </a>
            </p>
        </section>
    </div>
</x-layouts.app>