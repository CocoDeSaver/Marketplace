<x-guest-layout>

    <div class="max-w-md mx-auto mt-12">
        <p class="mb-4">Login sebagai: <strong>{{ ucfirst($role) }}</strong></p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <input type="hidden" name="role" value="{{ $role }}">

            <div>
                <label>Email</label>
                <input class="border w-full" name="email" type="email" required>
            </div>

            <div class="mt-4">
                <label>Password</label>
                <input class="border w-full" name="password" type="password" required>
            </div>

            <div class="mt-4">
                <label>
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
            </div>

            <button class="mt-6 w-full bg-blue-600 text-white p-2">
                Login
            </button>
        </form>
    </div>

</x-guest-layout>
