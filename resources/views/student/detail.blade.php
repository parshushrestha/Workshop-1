@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <section class="mx-auto grid w-full max-w-4xl gap-6">
        <header>
            <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Student Details</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Review the student information.</p>
        </header>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">ID</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $student->id }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Name</dt>
                    <dd class="mt-1 break-words font-semibold text-slate-900 dark:text-white">{{ $student->name }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Email</dt>
                    <dd class="mt-1 break-all font-semibold text-slate-900 dark:text-white">{{ $student->email }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Phone</dt>
                    <dd class="mt-1 break-words font-semibold text-slate-900 dark:text-white">{{ $student->phone }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950 sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Address</dt>
                    <dd class="mt-1 whitespace-pre-line break-words text-slate-900 dark:text-slate-100">{{ $student->address }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Date of Birth</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $student->date_of_birth?->format('d M Y') }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400"><strong>Age:</strong></dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $student->age ?? 'Not available' }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                Back to Students
            </a>
        </div>
    </section>
@endsection
