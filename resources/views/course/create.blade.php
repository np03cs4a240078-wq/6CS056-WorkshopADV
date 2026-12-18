<x-layouts.app title="Create Course">
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Create Course</h1>
            <p class="mt-1 text-sm text-gray-600">Add a new course to the training catalog.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <form action="{{ route('courses.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input name="code" label="Course Code" required autofocus />
                <x-form-input name="title" label="Title" required />
                <x-form-input name="credits" label="Credits" type="number" required />
                <x-form-textarea name="description" label="Description" rows="4" />

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 cursor-pointer transition">
                        Create Course
                    </button>
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>