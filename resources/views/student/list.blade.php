@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <h1>Students</h1>

    <a href="{{ route('students.create') }}">Create Student</a>

    <div class="mb-4 mt-4">
        <label for="student-search" class="mb-1 block font-medium">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, or phone..."
            class="block w-full max-w-md rounded border border-slate-300 bg-white px-3 py-2 text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white"
        >
    </div>

    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" aria-live="polite">
            </tbody>
        </table>
    </div>

    <p id="student-status" role="status" aria-live="polite" class="mt-3"></p>

    <div
        id="student-pagination"
        data-data-url="{{ route('students.data') }}"
        class="mt-4 flex items-center gap-3"
    >
        <button
            type="button"
            id="student-previous"
            disabled
            class="rounded border border-slate-300 px-3 py-2 disabled:opacity-50 dark:border-slate-700"
        >
            Previous
        </button>

        <span id="student-page">Page 1 of 1</span>

        <button
            type="button"
            id="student-next"
            disabled
            class="rounded border border-slate-300 px-3 py-2 disabled:opacity-50 dark:border-slate-700"
        >
            Next
        </button>
    </div>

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
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr>
                    <td>${escapeHtml(student.id)}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${encodeURIComponent(student.id)}">View</a>
                        <a href="/students/${encodeURIComponent(student.id)}/edit">Edit</a>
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
                studentTableBody.innerHTML = '<tr><td colspan="5" role="alert">Unable to load students. Please try again.</td></tr>';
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
