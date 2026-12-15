<x-layouts.app>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-500">Search, view, and manage student records.</p>
        </div>

        <a
            href="{{ route('students.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 whitespace-nowrap"
        >
            Add Student
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200">
            <input
                type="search"
                id="student-search"
                placeholder="Search students by name, email, or phone..."
                class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-gray-100 text-gray-700 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="student-pagination" class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 border-t border-gray-200 text-sm">
            <span id="student-page" class="font-medium text-gray-600">Page 1 of 1</span>
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    id="prev-page"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 cursor-pointer hover:bg-gray-50 disabled:opacity-45 disabled:cursor-not-allowed"
                >
                    Previous
                </button>
                <button
                    type="button"
                    id="next-page"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 cursor-pointer hover:bg-gray-50 disabled:opacity-45 disabled:cursor-not-allowed"
                >
                    Next
                </button>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const searchInput = document.getElementById('student-search');
            const tableBody = document.getElementById('student-table-body');
            const pageLabel = document.getElementById('student-page');
            const prevBtn = document.getElementById('prev-page');
            const nextBtn = document.getElementById('next-page');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            const dataUrl = @json(\Illuminate\Support\Facades\Route::has('students.data') ? route('students.data') : url('/students/data'));

            let currentPage = 1;
            let lastPage = 1;
            let searchTimer = null;

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderRows(students) {
                if (!Array.isArray(students) || students.length === 0) {
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                No students found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                tableBody.innerHTML = students.map((student) => {
                    const id = encodeURIComponent(student.id);
                    const name = escapeHtml(student.name);
                    const email = escapeHtml(student.email);
                    const phone = escapeHtml(student.phone);

                    return `
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">${name}</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${email}</td>
                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${phone}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <a
                                        href="/students/${id}"
                                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="/students/${id}/edit"
                                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        Edit
                                    </a>
                                    <form method="POST" action="/students/${id}" class="inline" onsubmit="return confirm('Delete this student?');">
                                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white cursor-pointer hover:bg-red-700"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            async function loadStudents(page = 1) {
                currentPage = Math.max(1, page);
                const params = new URLSearchParams({
                    page: String(currentPage),
                    search: searchInput ? searchInput.value.trim() : '',
                });

                try {
                    const response = await fetch(`${dataUrl}?${params.toString()}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Request failed with status ${response.status}`);
                    }

                    const payload = await response.json();
                    const students = payload.students ?? payload.data ?? [];
                    currentPage = Number(payload.current_page ?? 1);
                    lastPage = Number(payload.last_page ?? 1);

                    renderRows(students);

                    if (pageLabel) {
                        pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
                    }
                    if (prevBtn) {
                        prevBtn.disabled = currentPage <= 1;
                    }
                    if (nextBtn) {
                        nextBtn.disabled = currentPage >= lastPage;
                    }
                } catch (error) {
                    console.error('Failed to load students:', error);
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-red-600">
                                Unable to load students. Please try again.
                            </td>
                        </tr>
                    `;
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => loadStudents(1), 250);
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    if (currentPage > 1) {
                        loadStudents(currentPage - 1);
                    }
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    if (currentPage < lastPage) {
                        loadStudents(currentPage + 1);
                    }
                });
            }

            loadStudents(1);
        })();
    </script>
</x-layouts.app>