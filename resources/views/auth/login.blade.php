<x-layouts.app>
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-xl font-semibold text-gray-900 mb-6">Login</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <x-form-input name="email" type="email" label="Email" required autofocus />
            <x-form-input name="password" type="password" label="Password" required />

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-gray-700">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <span>Remember me</span>
                </label>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">
                        Need an account? Register
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Log in
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>>