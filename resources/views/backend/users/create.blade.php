@extends('backend.layout.inner-app')
@section('title', 'Customer')
@section('proxima')

@section('content')
<div class="container">
    <h2>Create User</h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mb-3">← Back to list</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Email <span class="text-danger">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Confirm Password <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Role <span class="text-danger">*</span></label>
                <select name="role_id" class="form-select" required>
                    <option value="">-- Select Role --</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>Tenant <span class="text-danger">*</span></label>
                <select name="tenant_id" class="form-select" required>
                    <option value="">-- Select Tenant --</option>
                    @foreach ($tenants as $tenant)
                        <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>Subscription Plan</label>
                <select name="plan_id" class="form-select">
                    <option value="">-- None --</option>
                    @foreach ($plans as $plan)
                        <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Create</button>
    </form>
</div>
@endsection
