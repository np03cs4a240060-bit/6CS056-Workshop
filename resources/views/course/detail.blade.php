<x-layouts.app>
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Course Details</h1>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('courses.edit', $course) }}"
                class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                Edit
            </a>
            <a
                href="{{ route('courses.index') }}"
                class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                Back
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <dt class="text-sm text-gray-500">Course Title</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->title }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Course Code</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->code }}</dd>
            </div>

            <div>
                <dt class="text-sm text-gray-500">Duration</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->duration ?? 'N/A' }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Description</dt>
                <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->description ?? 'No description provided.' }}</dd>
            </div>
        </dl>
    </div>
</x-layouts.app>>