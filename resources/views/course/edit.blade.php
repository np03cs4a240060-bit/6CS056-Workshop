<x-layouts.app>
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-500">Update course details and schedule information.</p>
        </div>

        <form method="POST" action="{{ route('courses.update', $course) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input name="title" label="Course Title" :value="$course->title" required />
            <x-form-input name="code" label="Course Code" :value="$course->code" required />
            <x-form-input name="duration" label="Duration" :value="$course->duration" />
            <x-form-textarea name="description" label="Description" :value="$course->description" rows="4" />

            <div class="flex flex-wrap items-center gap-2 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Update Course
                </button>
                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>>