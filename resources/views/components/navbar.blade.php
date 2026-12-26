<nav class="bg-gray-900 text-white shadow-sm">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200 transition">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-2">
            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Students
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-800 hover:text-white cursor-pointer transition">
                        Log Out
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
