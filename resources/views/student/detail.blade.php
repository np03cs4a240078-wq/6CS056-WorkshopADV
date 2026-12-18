<x-layouts.app title="Student Details">
    <div class="w-full max-w-3xl mx-auto">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $student->name }}</h1>
                <p class="mt-1 text-sm text-gray-600">Student profile and contact information.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition">
                    Back
                </a>
                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center px-3 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 transition">
                    Edit
                </a>
                <x-delete-form :action="route('students.destroy', $student)" />
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Full Name</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Email</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Phone</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 text-base font-medium text-gray-900">{{ $student->date_of_birth ?: 'Not provided' }}</dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500">Address</dt>
                    <dd class="mt-1 text-sm text-gray-900 leading-relaxed">
                        {{ $student->address ?: 'No address provided.' }}
                    </dd>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>