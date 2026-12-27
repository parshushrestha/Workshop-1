@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <section class="mx-auto w-full max-w-2xl">
        <header class="mb-5">
            <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Create Student</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Add a student to the institute records.</p>
        </header>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            @include('partials.errors')

            <form action="{{ route('students.store') }}" method="POST" class="grid gap-5">
                @csrf

                <x-form-input label="Name" name="name" />

                <x-form-input label="Email" name="email" type="email" />

                <x-form-input label="Phone" name="phone" />

                <x-form-textarea label="Address" name="address" />

                <x-form-input label="Date of Birth" name="date_of_birth" type="date" />

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-between">
                    <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                        Back to Students
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                        Create Student
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
