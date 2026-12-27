@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <section class="grid min-w-0 gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">Students</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Search and manage the student records.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-md bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900">
                Add Student
            </a>
        </header>

        <div class="min-w-0 rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6">
            <div class="mb-5 flex flex-col gap-1.5 sm:flex-row sm:items-end sm:justify-between">
                <label for="student-search" class="text-sm font-medium text-slate-700 dark:text-slate-200">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name, email, or phone..."
                    class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus:ring-blue-900 sm:max-w-md"
                >
            </div>

            <div class="min-w-0 overflow-x-auto">
                <table class="w-full min-w-[40rem] border-collapse text-left text-sm">
                    <thead class="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        <tr class="border-b border-slate-200 dark:border-slate-700">
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Email</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Phone</th>
                            <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" aria-live="polite" class="divide-y divide-slate-200 dark:divide-slate-700">
                    </tbody>
                </table>
            </div>
        </div>

        <p id="student-status" role="status" aria-live="polite" class="text-sm text-slate-600 dark:text-slate-400"></p>

        <div
            id="student-pagination"
            data-data-url="{{ route('students.data') }}"
            class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-end"
        >
            <button
                type="button"
                id="student-previous"
                disabled
                class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                Previous
            </button>

            <span id="student-page" class="text-center text-sm font-medium text-slate-600 dark:text-slate-300">Page 1 of 1</span>

            <button
                type="button"
                id="student-next"
                disabled
                class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800"
            >
                Next
            </button>
        </div>
    </section>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentStatus = document.querySelector('#student-status');
        const studentPagination = document.querySelector('#student-pagination');
        const studentDataUrl = studentPagination.dataset.dataUrl;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;',
            })[character]);
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/70">
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium">${escapeHtml(student.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="/students/${encodeURIComponent(student.id)}" class="font-medium text-blue-700 hover:underline dark:text-blue-300">View</a>
                            <a href="/students/${encodeURIComponent(student.id)}/edit" class="font-medium text-blue-700 hover:underline dark:text-blue-300">Edit</a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(page, lastPage) {
            document.querySelector('#student-previous').disabled = page === 1;
            document.querySelector('#student-next').disabled = page === lastPage;
            document.querySelector('#student-page').textContent = `Page ${page} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();

            const controller = studentController;
            const parameters = new URLSearchParams({
                search: studentSearchInput.value,
                page: String(page),
            });

            studentStatus.textContent = 'Loading students...';

            try {
                const response = await fetch(`${studentDataUrl}?${parameters}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}.`);
                }

                const data = await response.json();

                if (controller !== studentController) {
                    return;
                }

                studentTableBody.innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
                studentStatus.textContent = '';
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student request failed.', error);
                studentTableBody.innerHTML = '<tr><td colspan="5" role="alert" class="px-4 py-8 text-center text-red-600 dark:text-red-400">Unable to load students. Please try again.</td></tr>';
                studentStatus.textContent = '';
            }
        }

        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        studentSearchInput.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });
    </script>
@endsection
