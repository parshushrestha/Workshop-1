@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <section class="mx-auto max-w-md rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
        <h1 class="mb-2 text-2xl font-semibold">Sign in</h1>
        <p class="mb-6 text-sm text-slate-600 dark:text-slate-300">Access your courses and shared student records.</p>

        @include('partials.errors')

        <form action="{{ route('login.submit') }}" method="POST" class="grid gap-4">
            @csrf

            <div class="grid gap-1.5">
                <label for="email" class="text-sm font-medium">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                    class="rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-indigo-900"
                >
            </div>

            <div class="grid gap-1.5">
                <label for="password" class="text-sm font-medium">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-indigo-900"
                >
            </div>

            <button type="submit" class="rounded-md bg-indigo-700 px-4 py-2.5 font-medium text-white hover:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2">
                Login
            </button>
        </form>
    </section>
@endsection
