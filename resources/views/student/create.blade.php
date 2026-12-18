<x-layouts.app title="Create Student">
    <div class="w-full max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Create Student</h1>
            <p class="mt-1 text-sm text-gray-600">Register a new student in the system.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input name="name" label="Name" required autofocus />
                <x-form-input name="email" label="Email" type="email" required />
                <x-form-input name="phone" label="Phone" required />
                <x-form-textarea name="address" label="Address" rows="3" />
                <x-form-input name="date_of_birth" label="Date of Birth" type="date" />

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="submit"
                            class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 cursor-pointer transition">
                        Create Student
                    </button>
                    <a href="{{ route('students.index') }}"
                       class="inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>