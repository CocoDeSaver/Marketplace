@extends('layouts.admin')

@section('content')

<div class="flex justify-between mb-4">
    <h1 class="text-xl font-bold">Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded">Add Category</a>
</div>

<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3">Name</th>
            <th class="p-3">Parent</th>
            <th class="p-3 w-32">Actions</th>
        </tr>
    </thead>

    <tbody>
    @foreach($categories as $cat)
        <tr class="border-b">
            <td class="p-3">{{ $cat->name }}</td>
            <td class="p-3">{{ $cat->parent->name ?? '-' }}</td>
            <td class="p-3 flex gap-2">
                <a href="{{ route('admin.categories.edit', $cat) }}" class="px-2 py-1 bg-yellow-400 rounded">Edit</a>

                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Delete category?')" class="px-2 py-1 bg-red-600 text-white rounded">Del</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $categories->links() }}
</div>

@endsection
