<x-layouts.app>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse and manage training institute courses.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 whitespace-nowrap"
        >
            Add Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-gray-100 text-gray-700 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 whitespace-nowrap">Code</th>
                        <th class="px-4 py-3 whitespace-nowrap">Title</th>
                        <th class="px-4 py-3 whitespace-nowrap">Duration</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ $course->code }}</td>
                            <td class="px-4 py-3 text-gray-900 whitespace-nowrap">{{ $course->title }}</td>
                            <td class="px-4 py-3 text-gray-600 whitespace-nowrap">{{ $course->duration }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    <a
                                        href="{{ route('courses.show', $course) }}"
                                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        View
                                    </a>
                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50"
                                    >
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('courses.destroy', $course) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center rounded-md border border-red-300 bg-white px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 cursor-pointer"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($courses, 'links'))
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>>