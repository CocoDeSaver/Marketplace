@extends('layouts.admin')

@section('title', 'Add Vendor')

@section('content')

<h2 class="mb-4">Add Vendor</h2>

<form action="{{ route('admin.vendors.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Store Name</label>
        <input name="store_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Save</button>
</form>

@endsection
