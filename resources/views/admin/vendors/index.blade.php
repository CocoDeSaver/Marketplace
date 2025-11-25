@extends('layouts.admin')

@section('title', 'Vendors')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Vendors</h2>
    <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary">+ Add Vendor</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Store Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th width="150">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($vendors as $vendor)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $vendor->name }}</td>
            <td>{{ $vendor->store_name }}</td>
            <td>{{ $vendor->email }}</td>
            <td>{{ $vendor->phone }}</td>

            <td>
                <a href="{{ route('admin.vendors.edit', $vendor->id) }}"
                    class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.vendors.destroy', $vendor->id) }}"
                    method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Delete this vendor?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $vendors->links() }}

@endsection
