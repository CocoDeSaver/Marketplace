<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex">

        <!-- Sidebar -->
        <div class="w-64 bg-white min-h-screen shadow-md p-4">
            <h2 class="text-xl font-bold mb-4">Admin Panel</h2>

            <ul class="space-y-2">
                <li><a href="{{ route('dashboard.admin') }}" class="block p-2 hover:bg-gray-200 rounded">Dashboard</a></li>
                <li><a href="{{ route('admin.vendors.index') }}" class="block p-2 hover:bg-gray-200 rounded">Vendors</a></li>
                <li><a href="{{ route('admin.customers.index') }}" class="block p-2 hover:bg-gray-200 rounded">Customers</a></li>
                <li><a href="{{ route('admin.categories.index') }}" class="block p-2 hover:bg-gray-200 rounded">Categories</a></li>
                <li><a href="{{ route('admin.products.index') }}" class="block p-2 hover:bg-gray-200 rounded">Products</a></li>
                <li><a href="{{ route('admin.orders.index') }}" class="block p-2 hover:bg-gray-200 rounded">Orders</a></li>
            </ul>

            <a href="/"
               class="block mt-6 p-2 text-center bg-blue-500 text-white rounded hover:bg-blue-600">
                Role Selection
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-6">
                @csrf
                <button class="w-full text-left block p-2 bg-red-500 text-white rounded hover:bg-red-600">
                    Logout
                </button>
            </form>
        </div>

        <!-- Content -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>

    </div>

</body>
</html>
