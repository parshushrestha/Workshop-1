@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <section class="my-auto mx-auto w-full max-w-md rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
        <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Create your account</h1>
        <p class="mt-1 mb-6 text-sm text-slate-600 dark:text-slate-300">Register as a staff member to manage courses and students.</p>

        @include('partials.errors')

        <form action="{{ route('register.store') }}" method="POST" class="grid gap-4">
            @csrf

            <div class="grid gap-1.5">
                <label for="name" class="text-sm font-medium">Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                    class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-blue-900"
                >
            </div>

            <div class="grid gap-1.5">
                <label for="email" class="text-sm font-medium">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-blue-900"
                >
            </div>

            <div class="grid gap-1.5">
                <label for="password" class="text-sm font-medium">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-blue-900"
                >
            </div>

            <div class="grid gap-1.5">
                <label for="password_confirmation" class="text-sm font-medium">Confirm password</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                    class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-blue-900"
                >
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 font-semibold text-white shadow-sm transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                Register
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600 dark:text-slate-300">
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-blue-700 underline-offset-4 hover:underline dark:text-blue-300">Sign in</a>
        </p>
    </section>
@endsection
