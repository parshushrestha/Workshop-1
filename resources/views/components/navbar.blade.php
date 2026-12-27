<nav class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <a href="/" class="text-lg font-semibold text-slate-900 dark:text-white">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-4">
            @guest
                <a href="{{ route('register') }}" class="text-sm font-medium text-slate-700 hover:text-indigo-700 dark:text-slate-200 dark:hover:text-indigo-300">
                    Register
                </a>
                <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-indigo-700 dark:text-slate-200 dark:hover:text-indigo-300">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}" class="text-sm font-medium text-slate-700 hover:text-indigo-700 dark:text-slate-200 dark:hover:text-indigo-300">
                    Courses
                </a>
                <a href="{{ route('students.index') }}" class="text-sm font-medium text-slate-700 hover:text-indigo-700 dark:text-slate-200 dark:hover:text-indigo-300">
                    Students
                </a>
                <span class="text-sm text-slate-500 dark:text-slate-400">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-md bg-slate-800 px-3 py-2 text-sm font-medium text-white hover:bg-slate-700 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
