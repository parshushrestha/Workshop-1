@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <section class="mx-auto grid w-full max-w-4xl gap-6">
        <header>
            <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Course Details</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Review the course information.</p>
        </header>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">ID</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $course->id }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Name</dt>
                    <dd class="mt-1 break-words font-semibold text-slate-900 dark:text-white">{{ $course->name }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950 sm:col-span-2">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Description</dt>
                    <dd class="mt-1 whitespace-pre-line break-words text-slate-900 dark:text-slate-100">{{ $course->description }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Duration</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $course->duration }} weeks</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Fee</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">£{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Difficulty</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $course->difficulty }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-4 dark:bg-slate-950">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Status</dt>
                    <dd class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                Edit Course
            </a>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                Back to Courses
            </a>
        </div>
    </section>
@endsection
