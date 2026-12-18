<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto py-4 sm:py-8">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold text-gray-900">Create Account</h1>
                <p class="mt-1 text-sm text-gray-600">Register to manage courses and students.</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <x-form-input name="name" label="Full Name" required autofocus />
                <x-form-input name="email" label="Email Address" type="email" required />
                <x-form-input name="password" label="Password" type="password" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

                <button type="submit"
                        class="w-full inline-flex justify-center items-center px-4 py-2 rounded-md text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 cursor-pointer transition">
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">
                    Login
                </a>
            </p>
        </div>
    </div>
</x-layouts.app>