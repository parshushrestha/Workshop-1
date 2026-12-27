@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <section class="grid min-w-0 gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Courses</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Search and manage the available courses.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                Create Course
            </a>
        </header>

        <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            <div class="mb-5 flex flex-col gap-1.5 sm:flex-row sm:items-end sm:justify-between">
                <label for="course-search" class="text-sm font-medium text-slate-700 dark:text-slate-200">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    data-search-url="{{ route('courses.search') }}"
                    placeholder="Search by course name..."
                    class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-blue-900 sm:max-w-md"
                >
            </div>

            <div class="min-w-0 overflow-x-auto">
                <table class="w-full min-w-[48rem] border-collapse text-left text-sm">
                    <thead class="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        <tr class="border-b border-slate-200 dark:border-slate-700">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Duration (weeks)</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Difficulty</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Status</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" aria-live="polite" class="divide-y divide-slate-200 dark:divide-slate-700">
                        @forelse($courses as $course)
                            <tr class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/70">
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3 font-medium">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-700 hover:underline dark:text-blue-300">View</a>
                                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-700 hover:underline dark:text-blue-300">Edit</a>

                                        <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md px-2 py-1 text-sm font-medium text-red-700 transition hover:bg-red-50 hover:text-red-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 dark:text-red-300 dark:hover:bg-red-950">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let courseSearchTimeout;
        let courseSearchController = null;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);
        }

        function buildTableRow(course) {
            const courseId = encodeURIComponent(course.id);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

            return `
                <tr class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/70">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)}</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="/courses/${courseId}" class="font-medium text-blue-700 hover:underline dark:text-blue-300">View</a>
                            <a href="/courses/${courseId}/edit" class="font-medium text-blue-700 hover:underline dark:text-blue-300">Edit</a>
                            <form action="/courses/${courseId}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="rounded-md px-2 py-1 text-sm font-medium text-red-700 transition hover:bg-red-50 hover:text-red-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 dark:text-red-300 dark:hover:bg-red-950">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            courseSearchController?.abort();
            courseSearchController = new AbortController();

            const controller = courseSearchController;
            const parameters = new URLSearchParams({ search });

            try {
                const response = await fetch(`${courseSearchInput.dataset.searchUrl}?${parameters}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}.`);
                }

                const data = await response.json();

                if (controller !== courseSearchController) {
                    return;
                }

                courseResults.innerHTML = data.courses.length
                    ? data.courses.map(buildTableRow).join('')
                    : '<tr><td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search failed.', error);
                courseResults.innerHTML = '<tr><td colspan="7" role="alert" class="px-4 py-8 text-center text-red-600 dark:text-red-400">Unable to search courses. Please try again.</td></tr>';
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);
            courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
@endsection
