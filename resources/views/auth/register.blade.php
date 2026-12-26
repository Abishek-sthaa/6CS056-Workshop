<x-layouts.app title="Register">
    <div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Register</h1>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form-input name="name" label="Name" />

            <x-form-input name="email" label="Email" type="email" />

            <x-form-input name="password" label="Password" type="password" />

            <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

            <button type="submit"
                    class="w-full mt-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md cursor-pointer transition">
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                Login
            </a>
        </p>
    </div>
</x-layouts.app>
