@extends('layouts.admin')

@section('title', 'Edit Vendor')

@section('content')

<h2 class="mb-4">Edit Vendor</h2>

<form action="{{ route('admin.vendors.update', $vendor->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input name="name" class="form-control" value="{{ $vendor->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Store Name</label>
        <input name="store_name" class="form-control" value="{{ $vendor->store_name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" value="{{ $vendor->email }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">New Password (optional)</label>
        <input name="password" type="password" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" class="form-control" value="{{ $vendor->phone }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control">{{ $vendor->address }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection
