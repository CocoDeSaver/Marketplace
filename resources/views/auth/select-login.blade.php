{{-- resources/views/auth/select-login.blade.php --}}
<x-guest-layout>
    <div class="w-full max-w-md mx-auto mt-12 bg-white p-6 rounded-lg shadow">

        <h2 class="text-2xl font-bold text-center mb-6">Pilih Login Sebagai</h2>

        {{-- Pesan error jika role belum dipilih --}}
        @if (session('error'))
            <div class="mb-4 text-red-600 text-center">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('auth.setRole') }}">
            @csrf

            <div class="space-y-4">
                <label class="flex items-center justify-between p-4 border rounded-lg cursor-pointer hover:bg-gray-100">
                    <span class="text-lg">Admin</span>
                    <input type="radio" name="role" value="admin" class="form-radio">
                </label>

                <label class="flex items-center justify-between p-4 border rounded-lg cursor-pointer hover:bg-gray-100">
                    <span class="text-lg">Vendor</span>
                    <input type="radio" name="role" value="vendor" class="form-radio">
                </label>

                <label class="flex items-center justify-between p-4 border rounded-lg cursor-pointer hover:bg-gray-100">
                    <span class="text-lg">Customer</span>
                    <input type="radio" name="role" value="customer" class="form-radio">
                </label>
            </div>

            <button
                class="mt-6 w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                Lanjutkan ke Login
            </button>
        </form>
    </div>
</x-guest-layout>
