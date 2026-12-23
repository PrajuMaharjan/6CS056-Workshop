<x-layouts.app title="Create account">
    <div class="flex min-h-[calc(100vh-4rem)] items-center justify-center bg-slate-50 px-4 py-12">
        <section class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Create account</h1>
                <p class="mt-1 text-sm text-slate-500">Sign up to manage your courses and students.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                        autofocus
                        @class([
                            'mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition outline-none focus:ring-2',
                            'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has('name'),
                            'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' => ! $errors->has('name'),
                        ])
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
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
                        autocomplete="new-password"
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

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        @class([
                            'mt-1.5 block w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 shadow-xs transition outline-none focus:ring-2',
                            'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has('password_confirmation'),
                            'border-slate-300 focus:border-indigo-600 focus:ring-indigo-600/20' => ! $errors->has('password_confirmation'),
                        ])
                    >
                    @error('password_confirmation')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 active:bg-indigo-800"
                >
                    Create account
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500 hover:underline">
                    Sign in
                </a>
            </p>
        </section>
    </div>
</x-layouts.app>