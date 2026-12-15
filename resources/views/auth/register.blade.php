<x-layouts.app>
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-xl font-semibold text-gray-900 mb-6">Register</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <x-form-input name="name" type="text" label="Name" required autofocus />
            <x-form-input name="email" type="email" label="Email" required />
            <x-form-input name="password" type="password" label="Password" required />
            <x-form-input name="password_confirmation" type="password" label="Confirm Password" required />

            <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
                <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:underline">
                    Already registered? Login
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Register
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>