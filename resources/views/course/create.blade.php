@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <section class="mx-auto w-full max-w-2xl">
        <header class="mb-5">
            <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Create Course</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Add a course to the training catalogue.</p>
        </header>

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            @include('partials.errors')

            <form action="{{ route('courses.store') }}" method="POST" class="grid gap-5">
                @csrf

                <x-form-input label="Name" name="name" required />

                <x-form-textarea label="Description" name="description" required />

                <x-form-input label="Duration (weeks)" name="duration" type="number" min="1" required />

                <x-form-input label="Fee" name="fee" type="number" min="0" step="0.01" required />

                <x-form-select label="Difficulty" name="difficulty" required>
                    <option value="">Select difficulty</option>
                    @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
                        <option value="{{ $difficulty }}" @selected(old('difficulty') === $difficulty)>{{ $difficulty }}</option>
                    @endforeach
                </x-form-select>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', true))
                        class="size-4 rounded border-slate-300 accent-blue-700 focus:ring-2 focus:ring-blue-500 dark:border-slate-700"
                    >
                    <label for="is_active" class="text-sm font-medium text-slate-700 dark:text-slate-200">Active</label>
                </div>

                <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-between">
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                        Back to Courses
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                        Create Course
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
