@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')

<h2 class="mb-4">Edit Customer</h2>

<form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" class="form-control" value="{{ $customer->name }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" type="email" class="form-control" value="{{ $customer->email }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">New Password (optional)</label>
        <input name="password" type="password" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" class="form-control" value="{{ $customer->phone }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" class="form-control">{{ $customer->address }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>

</form>

@endsection
