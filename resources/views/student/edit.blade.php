<x-layouts.app>
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-4 sm:p-6">
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-900">Edit Student</h1>
            <p class="mt-1 text-sm text-gray-500">Update student contact details or course enrollment.</p>
        </div>

        <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input name="name" label="Full Name" :value="$student->name" required />
            <x-form-input name="email" type="email" label="Email Address" :value="$student->email" required />
            <x-form-input name="phone" label="Phone Number" :value="$student->phone" />
            <x-form-select
                name="course_id"
                label="Course"
                placeholder="Select a course"
                :options="$courses->pluck('title', 'id')"
                :selected="$student->course_id"
            />

            <div class="flex flex-wrap items-center gap-2 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Update Student
                </button>
                <a
                    href="{{ route('students.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 cursor-pointer hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>>