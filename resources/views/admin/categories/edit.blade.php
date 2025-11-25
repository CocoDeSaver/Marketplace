@extends('layouts.admin')

@section('content')
<h1 class="text-xl font-bold mb-4">Edit Category</h1>

<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-white p-6 rounded shadow w-full md:w-1/2">
    @csrf
    @method('PUT')

    <label>Name</label>
    <input type="text" name="name" class="border w-full p-2" value="{{ $category->name }}" required>

    <label class="mt-4 block">Parent Category</label>
    <select name="parent_id" class="border w-full p-2">
        <option value="">None</option>

        @foreach($parents as $p)
            <option value="{{ $p->id }}" @selected($category->parent_id == $p->id)>
                {{ $p->name }}
            </option>
        @endforeach
    </select>

    <button class="mt-6 bg-yellow-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
