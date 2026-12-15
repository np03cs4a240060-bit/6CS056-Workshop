<nav class="bg-gray-900 text-white">
    <div class="mx-auto max-w-6xl flex flex-col gap-3 px-4 py-3 sm:px-6 lg:px-8 md:flex-row md:items-center md:justify-between">
        <a href="{{ route('courses.index') }}" class="text-lg font-bold tracking-tight text-white">
            {{ config('app.name', 'Training Institute') }}
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @auth
                <a
                    href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-md text-sm transition {{ request()->routeIs('courses.*') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Courses
                </a>

                <a
                    href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-md text-sm transition {{ request()->routeIs('students.*') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="px-3 py-2 rounded-md text-sm text-gray-300 hover:bg-gray-800 hover:text-white cursor-pointer transition"
                    >
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="px-3 py-2 rounded-md text-sm transition {{ request()->routeIs('login') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>

                @if (Route::has('register'))
                    <a
                        href="{{ route('register') }}"
                        class="px-3 py-2 rounded-md text-sm transition {{ request()->routeIs('register') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    >
                        Register
                    </a>
                @endif
            @endguest
        </div>
    </div>
</nav>