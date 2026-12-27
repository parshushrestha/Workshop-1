<nav class="bg-slate-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
        <a href="/" class="text-xl font-bold tracking-tight text-white">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-1">
            @guest
                <a
                    href="{{ route('register') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-white/10',
                        'bg-white/15 text-white' => request()->routeIs('register'),
                        'text-slate-200' => !request()->routeIs('register'),
                    ])
                >
                    Register
                </a>
                <a
                    href="{{ route('login') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-white/10',
                        'bg-white/15 text-white' => request()->routeIs('login'),
                        'text-slate-200' => !request()->routeIs('login'),
                    ])
                >
                    Login
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('courses.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-white/10',
                        'bg-white/15 text-white' => request()->routeIs('courses.*'),
                        'text-slate-200' => !request()->routeIs('courses.*'),
                    ])
                >
                    Courses
                </a>
                <a
                    href="{{ route('students.index') }}"
                    @class([
                        'rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-white/10',
                        'bg-white/15 text-white' => request()->routeIs('students.*'),
                        'text-slate-200' => !request()->routeIs('students.*'),
                    ])
                >
                    Students
                </a>
                <span class="px-3 py-2 text-sm text-slate-300">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-md px-3 py-2 text-sm font-medium text-slate-200 transition-colors hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
