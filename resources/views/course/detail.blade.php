<x-layouts.app title="Course Details">
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $course->title }}</h1>
                <p class="mt-1 text-sm text-gray-600">Course details and overview.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition">
                    Back
                </a>
                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 transition">
                    Edit
                </a>
                <x-delete-form :action="route('courses.destroy', $course)" />
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Course Code</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->code }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Credits</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->credits }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Title</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $course->title }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Description</dt>
                    <dd class="mt-1 text-sm text-gray-900 leading-relaxed">
                        {{ $course->description ?: 'No description provided.' }}
                    </dd>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>