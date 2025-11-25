@extends('layouts.admin')

@section('title', 'Customers')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Customers</h2>
    <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">+ Add Customer</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th width="150">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($customers as $customer)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->address }}</td>

            <td>
                <a href="{{ route('admin.customers.edit', $customer->id) }}" 
                    class="px-2 py-1 bg-yellow-400 rounded">Edit</a>

                <form action="{{ route('admin.customers.destroy', $customer->id) }}" 
                      class="d-inline" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="px-2 py-1 bg-red-600 text-white rounded"
                        onclick="return confirm('Delete this customer?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $customers->links() }}

@endsection
